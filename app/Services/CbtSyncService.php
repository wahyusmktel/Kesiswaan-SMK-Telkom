<?php

namespace App\Services;

use App\Models\CbtCategory;
use App\Models\CbtQuiz;
use App\Models\CbtQuizResult;
use App\Models\CbtSyncSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class CbtSyncService
{
    public function normalizeBaseUrl(string $rawHost): string
    {
        $url = trim($rawHost);
        if ($url === '') {
            throw new RuntimeException('IP / Host server CBT tidak boleh kosong.');
        }

        if (! preg_match('#^https?://#i', $url)) {
            $url = 'http://' . $url;
        }

        $parts = parse_url($url);
        if (! $parts || empty($parts['host'])) {
            throw new RuntimeException('Format IP / URL server CBT tidak valid.');
        }

        $scheme = $parts['scheme'] ?? 'http';
        $host = $parts['host'];
        $port = isset($parts['port']) ? ':' . $parts['port'] : '';
        $path = isset($parts['path']) ? rtrim($parts['path'], '/') : '';

        if ($path === '' || $path === '/') {
            $path = '/cbtadmin';
        }

        return "{$scheme}://{$host}{$port}{$path}";
    }

    private function resolveCredentials(?string $host = null, ?string $apiKey = null): array
    {
        $setting = CbtSyncSetting::current();
        $resolvedHost = $host !== null && trim($host) !== '' ? trim($host) : (string) $setting->server_host;
        $resolvedKey = $apiKey !== null && trim($apiKey) !== ''
            ? trim($apiKey)
            : (string) ($setting->api_key ?: CbtSyncSetting::DEFAULT_API_KEY);

        return [$this->normalizeBaseUrl($resolvedHost), $resolvedKey, $setting];
    }

    public function ping(?string $host = null, ?string $apiKey = null): array
    {
        [$baseUrl, $key] = $this->resolveCredentials($host, $apiKey);

        $response = Http::timeout(12)
            ->acceptJson()
            ->withHeaders(['X-CBT-API-KEY' => $key])
            ->get("{$baseUrl}/api_hasil/ping");

        if (! $response->successful()) {
            $msg = $response->json('message') ?: "Server CBT merespons HTTP {$response->status()}";
            throw new RuntimeException($msg);
        }

        $data = $response->json();
        if (empty($data['ok'])) {
            throw new RuntimeException($data['message'] ?? 'Respon server CBT tidak valid.');
        }

        return $data;
    }

    public function fetchCatalog(?string $host = null, ?string $apiKey = null, ?int $categoryId = null): array
    {
        [$baseUrl, $key] = $this->resolveCredentials($host, $apiKey);

        $query = $categoryId ? ['category_id' => $categoryId] : [];
        $response = Http::timeout(20)
            ->acceptJson()
            ->withHeaders(['X-CBT-API-KEY' => $key])
            ->get("{$baseUrl}/api_hasil/catalog", $query);

        if (! $response->successful()) {
            $msg = $response->json('message') ?: "Gagal mengambil katalog ujian (HTTP {$response->status()})";
            throw new RuntimeException($msg);
        }

        $data = $response->json();
        if (empty($data['ok'])) {
            throw new RuntimeException($data['message'] ?? 'Katalog ujian tidak valid.');
        }

        return $data;
    }

    public function syncQuiz(int $moodleQuizId, int $userId, ?string $host = null, ?string $apiKey = null): CbtQuiz
    {
        [$baseUrl, $key, $setting] = $this->resolveCredentials($host, $apiKey);

        $response = Http::timeout(45)
            ->acceptJson()
            ->withHeaders(['X-CBT-API-KEY' => $key])
            ->get("{$baseUrl}/api_hasil/quiz/{$moodleQuizId}");

        if (! $response->successful()) {
            $msg = $response->json('message') ?: "Gagal menarik data quiz #{$moodleQuizId} (HTTP {$response->status()})";
            throw new RuntimeException($msg);
        }

        $payload = $response->json();
        if (empty($payload['ok']) || empty($payload['quiz'])) {
            throw new RuntimeException($payload['message'] ?? "Payload quiz #{$moodleQuizId} tidak valid.");
        }

        $quizData = $payload['quiz'];
        $questions = $payload['questions'] ?? [];
        $participants = $payload['participants'] ?? [];
        $now = now();

        return DB::transaction(function () use ($quizData, $questions, $participants, $userId, $now, $setting) {
            $category = CbtCategory::updateOrCreate(
                ['moodle_category_id' => (int) $quizData['category_id']],
                [
                    'name' => $quizData['category_name'],
                    'last_synced_at' => $now,
                ]
            );

            $quiz = CbtQuiz::updateOrCreate(
                ['moodle_quiz_id' => (int) $quizData['quiz_id']],
                [
                    'cbt_category_id' => $category->id,
                    'moodle_course_id' => (int) $quizData['course_id'],
                    'shortname' => (string) $quizData['shortname'],
                    'fullname' => (string) $quizData['fullname'],
                    'max_grade' => (float) ($quizData['max_grade'] ?? 100),
                    'sumgrades' => (float) ($quizData['sumgrades'] ?? 0),
                    'timelimit' => (int) ($quizData['timelimit'] ?? 0),
                    'timeopen' => ! empty($quizData['timeopen']) ? Carbon::parse($quizData['timeopen']) : null,
                    'question_count' => (int) ($quizData['question_count'] ?? count($questions)),
                    'enrolled_count' => (int) ($quizData['enrolled_count'] ?? count($participants)),
                    'finished_count' => (int) ($quizData['finished_count'] ?? 0),
                    'questions_json' => $questions,
                    'last_synced_at' => $now,
                    'last_synced_by' => $userId,
                ]
            );

            $activeUserIds = [];
            $upsertRows = [];
            foreach ($participants as $pt) {
                $uid = (int) $pt['moodle_user_id'];
                $activeUserIds[] = $uid;
                $upsertRows[] = [
                    'cbt_quiz_id' => $quiz->id,
                    'moodle_user_id' => $uid,
                    'username' => (string) $pt['username'],
                    'nama_lengkap' => (string) $pt['nama_lengkap'],
                    'rombel' => (string) ($pt['rombel'] !== '' ? $pt['rombel'] : '-'),
                    'ruang' => $pt['ruang'] !== '' ? (string) $pt['ruang'] : null,
                    'status' => (string) $pt['status'],
                    'started_at' => ! empty($pt['timestart']) ? Carbon::parse($pt['timestart'])->format('Y-m-d H:i:s') : null,
                    'finished_at' => ! empty($pt['timefinish']) ? Carbon::parse($pt['timefinish'])->format('Y-m-d H:i:s') : null,
                    'duration_minutes' => $pt['duration_minutes'],
                    'raw_score' => $pt['raw_score'],
                    'final_score' => $pt['final_score'],
                    'answers_letters' => json_encode($pt['answers_letters'] ?? [], JSON_UNESCAPED_UNICODE),
                    'answers_scores' => json_encode($pt['answers_scores'] ?? []),
                    'created_at' => $now->format('Y-m-d H:i:s'),
                    'updated_at' => $now->format('Y-m-d H:i:s'),
                ];
            }

            foreach (array_chunk($upsertRows, 200) as $chunk) {
                CbtQuizResult::upsert(
                    $chunk,
                    ['cbt_quiz_id', 'moodle_user_id'],
                    [
                        'username',
                        'nama_lengkap',
                        'rombel',
                        'ruang',
                        'status',
                        'started_at',
                        'finished_at',
                        'duration_minutes',
                        'raw_score',
                        'final_score',
                        'answers_letters',
                        'answers_scores',
                        'updated_at',
                    ]
                );
            }

            if (! empty($activeUserIds)) {
                CbtQuizResult::where('cbt_quiz_id', $quiz->id)
                    ->whereNotIn('moodle_user_id', $activeUserIds)
                    ->delete();
            } else {
                CbtQuizResult::where('cbt_quiz_id', $quiz->id)->delete();
            }

            $setting->update([
                'last_synced_at' => $now,
                'last_synced_by' => $userId,
                'last_sync_summary' => [
                    'total_quizzes' => CbtQuiz::count(),
                    'total_results' => CbtQuizResult::count(),
                    'last_quiz_name' => $quiz->fullname,
                ],
            ]);

            return $quiz->fresh(['category']);
        });
    }
}
