<?php

namespace App\Http\Controllers\GuruKelas;

use App\Http\Controllers\Controller;
use App\Models\CbtCategory;
use App\Models\CbtQuiz;
use App\Models\CbtQuizResult;
use App\Models\CbtSyncSetting;
use App\Services\CbtExcelExportService;
use Illuminate\Http\Request;

class CbtHasilUjianController extends Controller
{
    public function __construct(private readonly CbtExcelExportService $excelService)
    {
    }

    public function index(Request $request)
    {
        $setting = CbtSyncSetting::current()->loadMissing('lastSyncedByUser');
        $categories = CbtCategory::orderByDesc('moodle_category_id')->get();
        $rombels = CbtQuizResult::query()
            ->where('rombel', '!=', '-')
            ->distinct()
            ->orderBy('rombel')
            ->pluck('rombel');

        $selectedCategory = $request->input('category_id');
        $selectedRombel = $request->input('rombel');
        $search = trim((string) $request->input('search', ''));

        $query = CbtQuiz::with('category')
            ->orderByDesc('cbt_category_id')
            ->orderBy('fullname');

        if ($selectedCategory !== null && $selectedCategory !== '') {
            $query->where('cbt_category_id', (int) $selectedCategory);
        }

        if ($selectedRombel !== null && $selectedRombel !== '' && $selectedRombel !== 'ALL') {
            $query->whereHas('results', fn($q) => $q->where('rombel', $selectedRombel));
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                    ->orWhere('shortname', 'like', "%{$search}%");
            });
        }

        $quizzes = $query->get();

        // Attach per-quiz rombel list and average score efficiently
        $quizIds = $quizzes->pluck('id')->all();
        $rombelByQuiz = [];
        $avgByQuiz = [];
        if (! empty($quizIds)) {
            $rombelRows = CbtQuizResult::query()
                ->select('cbt_quiz_id', 'rombel')
                ->whereIn('cbt_quiz_id', $quizIds)
                ->distinct()
                ->orderBy('rombel')
                ->get();
            foreach ($rombelRows as $rr) {
                $rombelByQuiz[$rr->cbt_quiz_id][] = $rr->rombel;
            }

            $avgQuery = CbtQuizResult::query()
                ->selectRaw('cbt_quiz_id, COUNT(*) as total_cnt, SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as fin_cnt, AVG(CASE WHEN status = ? THEN final_score ELSE NULL END) as avg_score', ['Selesai', 'Selesai'])
                ->whereIn('cbt_quiz_id', $quizIds)
                ->groupBy('cbt_quiz_id');
            if ($selectedRombel !== null && $selectedRombel !== '' && $selectedRombel !== 'ALL') {
                $avgQuery->where('rombel', $selectedRombel);
            }
            foreach ($avgQuery->get() as $ar) {
                $avgByQuiz[$ar->cbt_quiz_id] = [
                    'total' => (int) $ar->total_cnt,
                    'finished' => (int) $ar->fin_cnt,
                    'avg' => $ar->avg_score !== null ? round((float) $ar->avg_score, 2) : null,
                ];
            }
        }

        return view('pages.guru-kelas.cbt-hasil.index', compact(
            'setting',
            'categories',
            'rombels',
            'quizzes',
            'rombelByQuiz',
            'avgByQuiz',
            'selectedCategory',
            'selectedRombel',
            'search'
        ));
    }

    public function show(CbtQuiz $quiz, Request $request)
    {
        $quiz->loadMissing('category');
        $selectedRombel = $request->input('rombel', 'ALL');
        $kkm = (float) $request->input('kkm', 75);
        $kkm = ($kkm > 0 && $kkm <= 100) ? $kkm : 75.0;

        $rombels = $quiz->results()->distinct()->orderBy('rombel')->pluck('rombel');

        $resultsQuery = $quiz->results()
            ->orderBy('rombel')
            ->orderBy('nama_lengkap');
        if ($selectedRombel && $selectedRombel !== 'ALL') {
            $resultsQuery->where('rombel', $selectedRombel);
        }
        $results = $resultsQuery->get();

        $finishedScores = $results->where('status', 'Selesai')->pluck('final_score')->filter(fn($v) => $v !== null);
        $stats = [
            'total' => $results->count(),
            'finished' => $finishedScores->count(),
            'avg' => $finishedScores->count() > 0 ? round($finishedScores->avg(), 2) : 0,
            'max' => $finishedScores->count() > 0 ? round($finishedScores->max(), 2) : 0,
            'min' => $finishedScores->count() > 0 ? round($finishedScores->min(), 2) : 0,
            'tuntas' => $finishedScores->filter(fn($v) => $v >= $kkm)->count(),
        ];

        return view('pages.guru-kelas.cbt-hasil.show', compact(
            'quiz',
            'rombels',
            'selectedRombel',
            'kkm',
            'results',
            'stats'
        ));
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
