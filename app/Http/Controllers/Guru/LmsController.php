<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\LmsAssignment;
use App\Models\LmsMaterial;
use App\Models\LmsSubmission;
use App\Models\MataPelajaran;
use App\Models\Rombel;
use App\Models\TahunPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LmsController extends Controller
{
    /**
     * Display a listing of the resource.
     * Shows list of classes/subjects taught by the logged-in teacher.
     */
    public function index()
    {
        $guru = Auth::user()->masterGuru;

        if (!$guru) {
            return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
        }

        $todayMap = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
        ];
        $todayName = $todayMap[now()->format('l')] ?? '';
        $activeTahunPelajaran = TahunPelajaran::where('is_active', true)->first();

        $schedules = JadwalPelajaran::where('master_guru_id', $guru->id)
            ->inActiveAcademicPeriod()
            ->with(['rombel.kelas', 'rombel.tahunPelajaran', 'mataPelajaran'])
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        $grouped = $schedules->groupBy(fn ($item) => $item->rombel_id . '-' . $item->mata_pelajaran_id);
        $activeRombelIds = $schedules->pluck('rombel_id')->unique()->values();

        $materialsCounts = LmsMaterial::where('master_guru_id', $guru->id)
            ->whereIn('rombel_id', $activeRombelIds)
            ->selectRaw('rombel_id, mata_pelajaran_id, count(*) as total')
            ->groupBy('rombel_id', 'mata_pelajaran_id')
            ->get()
            ->keyBy(fn ($r) => $r->rombel_id . '-' . $r->mata_pelajaran_id);

        $assignments = LmsAssignment::where('master_guru_id', $guru->id)
            ->whereIn('rombel_id', $activeRombelIds)
            ->with('submissions')
            ->get()
            ->groupBy(fn ($a) => $a->rombel_id . '-' . $a->mata_pelajaran_id);

        $courses = collect();
        $totalMaterials = 0;
        $totalAssignments = 0;
        $totalUngraded = 0;

        foreach ($grouped as $key => $courseSchedules) {
            $first = $courseSchedules->first();
            $rombel = $first->rombel;
            $mapel = $first->mataPelajaran;

            if (!$rombel || !$mapel) {
                continue;
            }

            $schedulesByDay = $courseSchedules->groupBy('hari')->map(function ($daySchedules, $day) {
                $sorted = $daySchedules->sortBy('jam_mulai');
                $start = substr($sorted->first()->jam_mulai, 0, 5);
                $end = substr($sorted->last()->jam_selesai, 0, 5);
                $jamKeList = $sorted->pluck('jam_ke')->filter()->values();
                $jamKeStr = $jamKeList->isNotEmpty()
                    ? ($jamKeList->count() > 1 ? 'Jam ' . $jamKeList->first() . '-' . $jamKeList->last() : 'Jam ' . $jamKeList->first())
                    : '';

                return (object) [
                    'hari' => $day,
                    'jam_mulai' => $start,
                    'jam_selesai' => $end,
                    'time_range' => "{$start} - {$end}",
                    'jam_ke' => $jamKeStr,
                ];
            });

            $hasScheduleToday = $schedulesByDay->has($todayName);
            $matCount = (int) ($materialsCounts->get($key)?->total ?? 0);
            $courseAssignments = $assignments->get($key, collect());
            $asgCount = $courseAssignments->count();
            $ungradedCount = $courseAssignments->sum(fn ($a) => $a->submissions->whereNull('grade')->count());

            $totalMaterials += $matCount;
            $totalAssignments += $asgCount;
            $totalUngraded += $ungradedCount;

            $courses->push((object) [
                'rombel' => $rombel,
                'mapel' => $mapel,
                'schedules' => $schedulesByDay,
                'has_schedule_today' => $hasScheduleToday,
                'materials_count' => $matCount,
                'assignments_count' => $asgCount,
                'ungraded_count' => $ungradedCount,
            ]);
        }

        // Urutkan jadwal hari ini di atas
        $courses = $courses->sortByDesc('has_schedule_today')->values();

        return view('pages.guru.lms.index', compact(
            'guru',
            'activeTahunPelajaran',
            'courses',
            'todayName',
            'totalMaterials',
            'totalAssignments',
            'totalUngraded'
        ));
    }

    /**
     * Show the course page (stream of materials and assignments).
     */
    public function show(Rombel $rombel, MataPelajaran $mapel)
    {
        $guru = Auth::user()->masterGuru;
        $rombel->loadMissing('kelas');

        $courseSchedules = JadwalPelajaran::where('rombel_id', $rombel->id)
            ->where('mata_pelajaran_id', $mapel->id)
            ->when($guru, fn ($q) => $q->where('master_guru_id', $guru->id))
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        $schedulesByDay = $courseSchedules->groupBy('hari')->map(function ($daySchedules, $day) {
            $sorted = $daySchedules->sortBy('jam_mulai');
            $start = substr($sorted->first()->jam_mulai, 0, 5);
            $end = substr($sorted->last()->jam_selesai, 0, 5);
            return (object) [
                'hari' => $day,
                'time_range' => "{$start} - {$end}",
            ];
        });

        $materials = LmsMaterial::where('rombel_id', $rombel->id)
            ->where('mata_pelajaran_id', $mapel->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $assignments = LmsAssignment::where('rombel_id', $rombel->id)
            ->where('mata_pelajaran_id', $mapel->id)
            ->with('submissions')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalSubmissions = $assignments->sum(fn ($a) => $a->submissions->count());
        $ungradedCount = $assignments->sum(fn ($a) => $a->submissions->whereNull('grade')->count());
        $studentsCount = $rombel->siswa()->count();

        return view('pages.guru.lms.course', compact(
            'rombel',
            'mapel',
            'schedulesByDay',
            'materials',
            'assignments',
            'totalSubmissions',
            'ungradedCount',
            'studentsCount'
        ));
    }

    public function createMaterial(Rombel $rombel, MataPelajaran $mapel)
    {
        return view('pages.guru.lms.material.create', compact('rombel', 'mapel'));
    }

    public function storeMaterial(Request $request, Rombel $rombel, MataPelajaran $mapel)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'file' => 'nullable|file|max:10240', // 10MB
        ]);

        $path = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('lms/materials', 'public');
        }

        LmsMaterial::create([
            'mata_pelajaran_id' => $mapel->id,
            'master_guru_id' => Auth::user()->masterGuru->id,
            'rombel_id' => $rombel->id,
            'title' => $request->title,
            'content' => $request->content,
            'file_path' => $path,
        ]);

        return redirect()->route('guru.lms.course.show', ['rombel' => $rombel->id, 'mapel' => $mapel->id])
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    public function createAssignment(Rombel $rombel, MataPelajaran $mapel)
    {
        return view('pages.guru.lms.assignment.create', compact('rombel', 'mapel'));
    }

    public function storeAssignment(Request $request, Rombel $rombel, MataPelajaran $mapel)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'points' => 'required|integer|min:0|max:100',
            'file' => 'nullable|file|max:10240',
        ]);

        $path = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('lms/assignments', 'public');
        }

        LmsAssignment::create([
            'mata_pelajaran_id' => $mapel->id,
            'master_guru_id' => Auth::user()->masterGuru->id,
            'rombel_id' => $rombel->id,
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $path,
            'due_date' => $request->due_date,
            'points' => $request->points,
        ]);

        return redirect()->route('guru.lms.course.show', ['rombel' => $rombel->id, 'mapel' => $mapel->id])
            ->with('success', 'Tugas berhasil dibuat.');
    }

    public function showAssignment(LmsAssignment $assignment)
    {
        $assignment->load(['submissions.siswa']);
        return view('pages.guru.lms.assignment.show', compact('assignment'));
    }

    public function showSubmission(LmsSubmission $submission)
    {
        return view('pages.guru.lms.submission.show', compact('submission'));
    }

    public function gradeSubmission(Request $request, LmsSubmission $submission)
    {
        $request->validate([
            'grade' => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'grade' => $request->grade,
            'feedback' => $request->feedback,
        ]);

        return redirect()->route('guru.lms.assignment.show', $submission->lms_assignment_id)
            ->with('success', 'Nilai berhasil disimpan.');
    }
}
