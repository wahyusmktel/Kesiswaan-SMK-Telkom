<?php

namespace App\Http\Controllers\Kurikulum;

use App\Http\Controllers\Controller;
use App\Models\EraporLegerBatch;
use App\Models\EraporLegerEntry;
use App\Models\MasterSiswa;
use App\Models\TahunPelajaran;
use App\Services\EraporLegerImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Throwable;

class EraporLegerController extends Controller
{
    public function index(Request $request)
    {
        $schoolYears = EraporLegerBatch::query()
            ->select('school_year')
            ->distinct()
            ->orderByDesc('school_year')
            ->pluck('school_year');

        $tahunPelajarans = TahunPelajaran::orderByDesc('is_active')->orderByDesc('tahun')->get();

        $query = EraporLegerBatch::query()
            ->with(['rombel.kelas', 'uploader'])
            ->when($request->filled('school_year'), fn ($q) => $q->where('school_year', $request->string('school_year')))
            ->when($request->filled('semester'), fn ($q) => $q->where('semester', $request->string('semester')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = trim((string) $request->input('search'));
                $q->where(function ($sub) use ($s) {
                    $sub->where('class_name', 'like', "%{$s}%")
                        ->orWhere('original_filename', 'like', "%{$s}%")
                        ->orWhere('school_year', 'like', "%{$s}%");
                });
            })
            ->orderByDesc('school_year')
            ->orderByRaw("CASE WHEN semester = 'Genap' THEN 2 ELSE 1 END DESC")
            ->orderBy('class_name');

        $stats = [
            'batches' => EraporLegerBatch::count(),
            'total_rows' => (int) EraporLegerBatch::sum('total_rows'),
            'matched_rows' => (int) EraporLegerBatch::sum('matched_rows'),
            'unmatched_rows' => (int) EraporLegerBatch::sum('unmatched_rows'),
        ];

        $batches = $query->paginate(20)->withQueryString();

        return view('pages.kurikulum.leger-buku-induk.index', compact(
            'batches',
            'schoolYears',
            'tahunPelajarans',
            'stats'
        ));
    }

    public function import(Request $request, EraporLegerImportService $service)
    {
        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:35'],
            'files.*' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240'],
            'override_school_year' => ['nullable', 'string', 'max:30'],
            'override_semester' => ['nullable', Rule::in(['', 'Ganjil', 'Genap'])],
            'sync_master_book' => ['nullable', 'boolean'],
        ]);

        $overrideYear = filled($validated['override_school_year'] ?? null) ? trim($validated['override_school_year']) : null;
        $overrideSemester = filled($validated['override_semester'] ?? null) ? $validated['override_semester'] : null;
        $syncMasterBook = $request->boolean('sync_master_book', true);

        $importedBatches = [];
        $totalStudents = 0;
        $totalMatched = 0;
        $errors = [];

        foreach ($request->file('files', []) as $file) {
            $originalName = $file->getClientOriginalName();
            try {
                $batch = $service->importFile(
                    $file->getRealPath(),
                    $originalName,
                    Auth::id(),
                    $overrideYear,
                    $overrideSemester,
                    $syncMasterBook
                );
                $importedBatches[] = "{$batch->class_name} ({$batch->school_year} {$batch->semester})";
                $totalStudents += $batch->total_rows;
                $totalMatched += $batch->matched_rows;
            } catch (Throwable $e) {
                $errors[] = "{$originalName}: {$e->getMessage()}";
            }
        }

        if (empty($importedBatches) && ! empty($errors)) {
            return back()->withErrors(['files' => implode(' | ', $errors)]);
        }

        $msg = sprintf(
            'Berhasil mengunggah %d leger kelas (%s) — %d dari %d siswa otomatis terhubung ke Buku Induk.',
            count($importedBatches),
            implode(', ', array_slice($importedBatches, 0, 5)) . (count($importedBatches) > 5 ? ', dst.' : ''),
            $totalMatched,
            $totalStudents
        );

        if (! empty($errors)) {
            return redirect()
                ->route('kurikulum.leger-buku-induk.index')
                ->with('success', $msg)
                ->withErrors(['files' => 'Sebagian berkas gagal diproses: ' . implode(' | ', $errors)]);
        }

        if (count($importedBatches) === 1 && isset($batch)) {
            return redirect()
                ->route('kurikulum.leger-buku-induk.show', $batch)
                ->with('success', $msg);
        }

        return redirect()
            ->route('kurikulum.leger-buku-induk.index')
            ->with('success', $msg);
    }

    public function show(EraporLegerBatch $batch)
    {
        $batch->load(['entries.student.dapodik', 'rombel.kelas', 'uploader']);

        // Daftar kandidat siswa untuk pemetaan manual apabila ada baris yang belum cocok otomatis
        $candidateStudents = collect();
        if ($batch->unmatched_rows > 0) {
            $candidateStudents = MasterSiswa::query()
                ->with('dapodik:id,master_siswa_id,nisn,rombel_saat_ini')
                ->orderBy('nama_lengkap')
                ->get(['id', 'nis', 'nama_lengkap']);
        }

        return view('pages.kurikulum.leger-buku-induk.show', compact('batch', 'candidateStudents'));
    }

    public function relink(EraporLegerBatch $batch, EraporLegerImportService $service)
    {
        $newlyMatched = $service->relinkUnmatchedEntries($batch, Auth::id());

        $msg = $newlyMatched > 0
            ? "Berhasil menghubungkan {$newlyMatched} siswa tambahan ke Buku Induk secara otomatis."
            : 'Tidak ada siswa tambahan yang cocok secara otomatis. Gunakan pemetaan manual pada baris yang belum terhubung.';

        return back()->with('success', $msg);
    }

    public function linkEntry(
        Request $request,
        EraporLegerBatch $batch,
        EraporLegerEntry $entry,
        EraporLegerImportService $service
    ) {
        abort_unless($entry->erapor_leger_batch_id === $batch->id, 404);

        $validated = $request->validate([
            'master_siswa_id' => ['required', 'exists:master_siswa,id'],
        ]);

        $student = MasterSiswa::with('dapodik')->findOrFail($validated['master_siswa_id']);

        $entry->update([
            'master_siswa_id' => $student->id,
            'nis' => $entry->nis ?: $student->nis,
        ]);

        $batch->refreshCounts();
        $service->syncEntryToStudentMasterBook($student, $batch, $entry->fresh()->toArray(), Auth::id());

        return back()->with('success', "Baris nilai '{$entry->student_name}' berhasil dihubungkan ke Buku Induk {$student->nama_lengkap} (NIS {$student->nis}).");
    }

    public function destroy(EraporLegerBatch $batch)
    {
        $label = "{$batch->class_name} ({$batch->school_year} {$batch->semester})";
        $batch->delete();

        return redirect()
            ->route('kurikulum.leger-buku-induk.index')
            ->with('success', "Data Leger Nilai {$label} berhasil dihapus.");
    }
}
