<?php

namespace App\Http\Controllers\Kurikulum;

use App\Http\Controllers\Controller;
use App\Models\CbtCategory;
use App\Models\CbtQuiz;
use App\Models\CbtQuizResult;
use App\Models\CbtSyncSetting;
use App\Services\CbtExcelExportService;
use App\Services\CbtSyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class CbtHasilUjianController extends Controller
{
    public function __construct(
        private readonly CbtSyncService $syncService,
        private readonly CbtExcelExportService $excelService
    ) {
    }

    public function index(Request $request)
    {
        $setting = CbtSyncSetting::current()->loadMissing('lastSyncedByUser');
        $categories = CbtCategory::orderByDesc('moodle_category_id')->get();

        $query = CbtQuiz::with(['category', 'lastSyncedByUser'])
            ->orderByDesc('cbt_category_id')
            ->orderBy('fullname');

        if ($request->filled('category_id')) {
            $query->where('cbt_category_id', (int) $request->input('category_id'));
        }
        if ($request->filled('search')) {
            $s = trim((string) $request->input('search'));
            $query->where(function ($q) use ($s) {
                $q->where('fullname', 'like', "%{$s}%")
                    ->orWhere('shortname', 'like', "%{$s}%");
            });
        }

        $quizzes = $query->get();
        $totalResults = CbtQuizResult::count();
        $totalQuizzes = CbtQuiz::count();

        return view('pages.kurikulum.cbt-hasil.index', compact(
            'setting',
            'categories',
            'quizzes',
            'totalResults',
            'totalQuizzes'
        ));
    }

    public function testConnection(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'server_host' => ['required', 'string', 'max:255'],
            'api_key' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $setting = CbtSyncSetting::current();
            $host = trim($validated['server_host']);
            $key = isset($validated['api_key']) && trim($validated['api_key']) !== ''
                ? trim($validated['api_key'])
                : ($setting->api_key ?: CbtSyncSetting::DEFAULT_API_KEY);

            $ping = $this->syncService->ping($host, $key);
            $catalog = $this->syncService->fetchCatalog($host, $key);

            $setting->update([
                'server_host' => $host,
                'api_key' => $key,
            ]);

            $existingByMoodleId = CbtQuiz::all()->keyBy('moodle_quiz_id');
            $remoteQuizzes = array_map(function ($qz) use ($existingByMoodleId) {
                $local = $existingByMoodleId->get((int) $qz['quiz_id']);
                $qz['local_synced_at'] = $local?->last_synced_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i:s');
                $qz['local_finished_count'] = $local?->finished_count;
                return $qz;
            }, $catalog['quizzes'] ?? []);

            return response()->json([
                'ok' => true,
                'normalized_url' => $this->syncService->normalizeBaseUrl($host),
                'ping' => $ping,
                'categories' => $catalog['categories'] ?? [],
                'quizzes' => $remoteQuizzes,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function syncQuiz(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'moodle_quiz_id' => ['required', 'integer', 'min:1'],
            'server_host' => ['nullable', 'string', 'max:255'],
            'api_key' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $setting = CbtSyncSetting::current();
            $host = ! empty($validated['server_host']) ? trim($validated['server_host']) : $setting->server_host;
            $key = ! empty($validated['api_key']) ? trim($validated['api_key']) : ($setting->api_key ?: CbtSyncSetting::DEFAULT_API_KEY);

            if (! empty($validated['server_host'])) {
                $setting->update(['server_host' => $host]);
            }

            $quiz = $this->syncService->syncQuiz(
                (int) $validated['moodle_quiz_id'],
                (int) $request->user()->id,
                $host,
                $key
            );

            return response()->json([
                'ok' => true,
                'quiz' => [
                    'id' => $quiz->id,
                    'moodle_quiz_id' => $quiz->moodle_quiz_id,
                    'fullname' => $quiz->fullname,
                    'shortname' => $quiz->shortname,
                    'category_name' => $quiz->category?->name,
                    'question_count' => $quiz->question_count,
                    'enrolled_count' => $quiz->enrolled_count,
                    'finished_count' => $quiz->finished_count,
                    'last_synced_at' => $quiz->last_synced_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i:s'),
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function exportNilai(CbtQuiz $quiz, Request $request)
    {
        $kkm = (float) $request->input('kkm', 75);
        $kkm = ($kkm > 0 && $kkm <= 100) ? $kkm : 75.0;
        $rombel = $request->input('rombel');

        return $this->excelService->exportNilai($quiz, $rombel, $kkm);
    }

    public function exportAnalisis(CbtQuiz $quiz, Request $request)
    {
        $kkm = (float) $request->input('kkm', 75);
        $kkm = ($kkm > 0 && $kkm <= 100) ? $kkm : 75.0;
        $rombel = $request->input('rombel');

        return $this->excelService->exportAnalisisButirSoal($quiz, $rombel, $kkm);
    }
}
