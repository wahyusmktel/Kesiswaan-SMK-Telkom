<?php

namespace App\Http\Controllers;

use App\Exports\FingerprintAttendanceMonitoringExport;
use App\Jobs\SyncFingerprintAttendancesJob;
use App\Models\FingerprintAttendance;
use App\Models\FingerprintAttendanceSetting;
use App\Models\FingerprintAutoSyncSetting;
use App\Models\FingerprintDevice;
use App\Models\FingerprintSecurityShift;
use App\Models\FingerprintSecurityShiftAssignment;
use App\Models\FingerprintUser;
use App\Models\GuruIzin;
use App\Models\JadwalPelajaran;
use App\Models\User;
use App\Models\WorkCalendarEvent;
use App\Support\AttendanceDuration;
use App\Support\EmploymentStatus;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Rats\Zkteco\Lib\ZKTeco;
use Throwable;

class FingerprintController extends Controller
{
    private array $approvedLeaveCache = [];

    public function index(Request $request)
    {
        $isSuperAdmin = $this->isSuperAdminDeviceManager($request);
        $accessibleDevices = FingerprintDevice::accessibleTo($request->user(), session('active_role'));

        $devices = (clone $accessibleDevices)
            ->withCount(['fingerprintUsers', 'attendances'])
            ->latest()
            ->paginate(10);

        $allDevices = (clone $accessibleDevices)->orderBy('name')->get();
        $allowedDeviceIds = $allDevices->pluck('id')->all();

        $fingerprintUserCount = $isSuperAdmin
            ? FingerprintUser::count()
            : FingerprintUser::whereIn('fingerprint_device_id', $allowedDeviceIds)->count();
        $attendanceCount = $isSuperAdmin
            ? FingerprintAttendance::count()
            : FingerprintAttendance::whereIn('fingerprint_device_id', $allowedDeviceIds)->count();

        $fingerprintUsers = $this->fingerprintUserQuery($request)->paginate(20)->withQueryString();
        $autoSyncSetting = FingerprintAutoSyncSetting::getSetting();

        return view('pages.fingerprint.index', compact(
            'devices',
            'fingerprintUsers',
            'allDevices',
            'autoSyncSetting',
            'isSuperAdmin',
            'fingerprintUserCount',
            'attendanceCount'
        ));
    }

    public function create(Request $request)
    {
        $this->authorizeSuperAdminDeviceManagement($request);

        $device = new FingerprintDevice([
            'name' => 'GF1600',
            'ip_address' => '192.168.135.2',
            'port' => 4370,
            'is_active' => true,
            'allowed_roles' => [],
        ]);
        $availableRoles = FingerprintDevice::ACCESSIBLE_ROLES;

        return view('pages.fingerprint.form', compact('device', 'availableRoles'));
    }

    public function store(Request $request)
    {
        $this->authorizeSuperAdminDeviceManagement($request);

        FingerprintDevice::create($this->validatedDevice($request));

        return $this->redirectWithSuccess('fingerprint.index', 'Mesin fingerprint berhasil ditambahkan.');
    }

    public function edit(Request $request, FingerprintDevice $fingerprint)
    {
        $this->authorizeSuperAdminDeviceManagement($request);

        $device = $fingerprint;
        $availableRoles = FingerprintDevice::ACCESSIBLE_ROLES;

        return view('pages.fingerprint.form', compact('device', 'availableRoles'));
    }

    public function timeSettings()
    {
        $setting = FingerprintAttendanceSetting::getSetting();
        $securityShifts = FingerprintSecurityShift::orderBy('starts_at')->get();
        $securityEmployees = User::with(['masterGuru.dapodikGuru', 'securityShiftAssignment'])
            ->whereHas('masterGuru.dapodikGuru', fn ($query) => $query->where('status_kepegawaian', EmploymentStatus::SECURITY))
            ->orderBy('name')
            ->get();

        return view('pages.fingerprint.time-settings', compact('setting', 'securityShifts', 'securityEmployees'));
    }

    public function updateTimeSettings(Request $request)
    {
        $data = $request->validate([
            'checkin_start' => ['required', 'date_format:H:i'],
            'checkin_end' => ['required', 'date_format:H:i', 'after:checkin_start'],
            'checkout_start' => ['required', 'date_format:H:i'],
            'checkout_end' => ['required', 'date_format:H:i', 'after:checkout_start'],
        ], [
            'checkin_end.after' => 'Jam akhir datang harus lebih besar dari jam mulai datang.',
            'checkout_end.after' => 'Jam akhir checkout harus lebih besar dari jam mulai checkout.',
        ]);

        FingerprintAttendanceSetting::getSetting()->update([
            'checkin_start' => $data['checkin_start'].':00',
            'checkin_end' => $data['checkin_end'].':00',
            'checkout_start' => $data['checkout_start'].':00',
            'checkout_end' => $data['checkout_end'].':00',
        ]);

        return back()->with('success', 'Seting waktu absensi fingerprint berhasil diperbarui.');
    }

    public function updateSecurityShiftSettings(Request $request)
    {
        $data = $request->validate([
            'shifts' => ['required', 'array'],
            'shifts.*.starts_at' => ['required', 'date_format:H:i'],
            'shifts.*.ends_at' => ['required', 'date_format:H:i'],
            'assignments' => ['nullable', 'array'],
            'assignments.*' => ['nullable', 'exists:fingerprint_security_shifts,id'],
        ]);

        foreach ($data['shifts'] as $shiftId => $shiftData) {
            $shift = FingerprintSecurityShift::find($shiftId);
            if (! $shift) {
                continue;
            }

            $shift->update([
                'starts_at' => $shiftData['starts_at'].':00',
                'ends_at' => $shiftData['ends_at'].':00',
                'is_overnight' => $shiftData['ends_at'] <= $shiftData['starts_at'],
            ]);
        }

        foreach (($data['assignments'] ?? []) as $userId => $shiftId) {
            if ($shiftId) {
                FingerprintSecurityShiftAssignment::updateOrCreate(
                    ['app_user_id' => $userId],
                    ['fingerprint_security_shift_id' => $shiftId]
                );
            } else {
                FingerprintSecurityShiftAssignment::where('app_user_id', $userId)->delete();
            }
        }

        return back()->with('success', 'Seting shift security berhasil diperbarui.');
    }

    public function manualAttendances(Request $request)
    {
        $fingerprintUsers = FingerprintUser::with(['device', 'appUser.masterGuru'])
            ->whereNotNull('app_user_id')
            ->orderBy('name')
            ->get();

        $attendances = FingerprintAttendance::with(['device', 'appUser.masterGuru', 'correctedBy'])
            ->whereNotNull('app_user_id')
            ->when($request->filled('date'), fn ($query) => $query->whereDate('timestamp', $request->date))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($sub) use ($search) {
                    $sub->where('user_id', 'like', "%{$search}%")
                        ->orWhereHas('appUser', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('appUser.masterGuru', fn ($guruQuery) => $guruQuery->where('nama_lengkap', 'like', "%{$search}%"));
                });
            })
            ->latest('timestamp')
            ->paginate(30)
            ->withQueryString();

        return view('pages.fingerprint.manual-attendances', compact('fingerprintUsers', 'attendances'));
    }

    public function storeManualAttendance(Request $request)
    {
        $data = $request->validate([
            'fingerprint_user_id' => ['required', 'exists:fingerprint_users,id'],
            'attendance_date' => ['required', 'date'],
            'attendance_time' => ['required', 'date_format:H:i'],
            'punch' => ['required', 'in:checkin,checkout'],
            'correction_note' => ['required', 'string', 'max:1000'],
        ]);

        $fingerprintUser = FingerprintUser::whereNotNull('app_user_id')->findOrFail($data['fingerprint_user_id']);
        $timestamp = Carbon::parse($data['attendance_date'].' '.$data['attendance_time']);

        $exists = FingerprintAttendance::where('fingerprint_device_id', $fingerprintUser->fingerprint_device_id)
            ->where('user_id', $fingerprintUser->user_id)
            ->where('timestamp', $timestamp)
            ->exists();

        if ($exists) {
            return back()->withInput()->with('error', 'Log dengan pegawai dan waktu yang sama sudah ada.');
        }

        FingerprintAttendance::create([
            'fingerprint_device_id' => $fingerprintUser->fingerprint_device_id,
            'uid' => null,
            'user_id' => $fingerprintUser->user_id,
            'app_user_id' => $fingerprintUser->app_user_id,
            'timestamp' => $timestamp,
            'status' => 'manual',
            'punch' => $data['punch'],
            'entry_source' => 'manual',
            'corrected_by' => auth()->id(),
            'correction_note' => $data['correction_note'],
        ]);

        return back()->with('success', 'Absensi manual berhasil ditambahkan.');
    }

    public function updateManualAttendance(Request $request, FingerprintAttendance $attendance)
    {
        $data = $request->validate([
            'attendance_date' => ['required', 'date'],
            'attendance_time' => ['required', 'date_format:H:i'],
            'punch' => ['nullable', 'string', 'max:50'],
            'correction_note' => ['required', 'string', 'max:1000'],
        ]);

        $timestamp = Carbon::parse($data['attendance_date'].' '.$data['attendance_time']);
        $conflict = FingerprintAttendance::where('fingerprint_device_id', $attendance->fingerprint_device_id)
            ->where('user_id', $attendance->user_id)
            ->where('timestamp', $timestamp)
            ->whereKeyNot($attendance->id)
            ->exists();

        if ($conflict) {
            return back()->withInput()->with('error', 'Perubahan gagal karena sudah ada log lain pada waktu tersebut.');
        }

        $attendance->update([
            'timestamp' => $timestamp,
            'punch' => $data['punch'] ?: $attendance->punch,
            'entry_source' => $attendance->entry_source === 'manual' ? 'manual' : 'corrected',
            'original_timestamp' => $attendance->original_timestamp ?? $attendance->getOriginal('timestamp'),
            'corrected_by' => auth()->id(),
            'correction_note' => $data['correction_note'],
        ]);

        return back()->with('success', 'Waktu absensi berhasil dikoreksi.');
    }

    public function update(Request $request, FingerprintDevice $fingerprint)
    {
        $this->authorizeSuperAdminDeviceManagement($request);

        $fingerprint->update($this->validatedDevice($request));

        return $this->redirectWithSuccess('fingerprint.index', 'Mesin fingerprint berhasil diperbarui.');
    }

    public function destroy(Request $request, FingerprintDevice $fingerprint)
    {
        $this->authorizeSuperAdminDeviceManagement($request);

        $fingerprint->delete();

        return $this->redirectWithSuccess('fingerprint.index', 'Mesin fingerprint berhasil dihapus.');
    }

    public function logs(Request $request)
    {
        [$dateFrom, $dateTo] = $this->resolveLogDateRange($request);
        $summaryQuery = FingerprintAttendance::query()
            ->select([
                'app_user_id',
                DB::raw('COUNT(*) as total_logs'),
                DB::raw('COUNT(DISTINCT DATE(timestamp)) as total_days'),
                DB::raw('MIN(timestamp) as first_scan'),
                DB::raw('MAX(timestamp) as last_scan'),
            ])
            ->with('appUser.masterGuru')
            ->whereNotNull('app_user_id')
            ->when($dateFrom, fn ($query) => $query->whereDate('timestamp', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('timestamp', '<=', $dateTo))
            ->when($request->filled('device_id'), fn ($query) => $query->where('fingerprint_device_id', $request->device_id))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->whereHas('appUser', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('masterGuru', fn ($guruQuery) => $guruQuery->where('nama_lengkap', 'like', "%{$search}%"));
                });
            })
            ->groupBy('app_user_id')
            ->orderByDesc(DB::raw('MAX(timestamp)'));

        $summaries = $summaryQuery->paginate(25)->withQueryString();
        $allDevices = FingerprintDevice::orderBy('name')->get();

        return view('pages.fingerprint.logs', compact('summaries', 'allDevices', 'dateFrom', 'dateTo'));
    }

    public function attendanceDetail(Request $request, User $user)
    {
        $this->approvedLeaveCache = [];
        [$dateFrom, $dateTo] = $this->resolveDetailDateRange($request);

        $attendances = FingerprintAttendance::with(['device', 'appUser.masterGuru.dapodikGuru', 'appUser.securityShiftAssignment.shift'])
            ->where('app_user_id', $user->id)
            ->when($dateFrom, fn ($query) => $query->whereDate('timestamp', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('timestamp', '<=', $dateTo))
            ->orderByDesc('timestamp')
            ->paginate(50)
            ->withQueryString();

        $dailyRecaps = FingerprintAttendance::query()
            ->select([
                DB::raw('DATE(timestamp) as tanggal'),
                DB::raw('MIN(timestamp) as scan_masuk'),
                DB::raw('MAX(timestamp) as scan_keluar'),
                DB::raw('COUNT(*) as total_scan'),
            ])
            ->where('app_user_id', $user->id)
            ->when($dateFrom, fn ($query) => $query->whereDate('timestamp', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('timestamp', '<=', $dateTo))
            ->groupBy(DB::raw('DATE(timestamp)'))
            ->orderByDesc(DB::raw('DATE(timestamp)'))
            ->get();

        $user->load(['masterGuru.dapodikGuru', 'securityShiftAssignment.shift']);
        $setting = FingerprintAttendanceSetting::getSetting();
        $dailyRecaps->each(function ($recap) use ($user, $setting) {
            $row = new FingerprintUser([
                'fingerprint_device_id' => null,
                'user_id' => null,
                'app_user_id' => $user->id,
                'name' => $user->name,
            ]);
            $row->setRelation('appUser', $user);
            $row->setAttribute('first_scan', $recap->scan_masuk);
            $row->setAttribute('last_scan', $recap->scan_keluar);
            $row->setAttribute('total_scan', $recap->total_scan);

            $this->applyMonitoringRule($row, (string) $recap->tanggal, $setting);

            $recap->monitoring_status_text = $row->monitoring_status_text;
            $recap->monitoring_status_class = $row->monitoring_status_class;
            $recap->monitoring_notes = $row->monitoring_notes;
            $recap->monitoring_late_minutes = $row->monitoring_late_minutes;
            $recap->monitoring_early_minutes = $row->monitoring_early_minutes;
            $recap->monitoring_required = $row->monitoring_required;
            $recap->monitoring_rule_label = $row->monitoring_rule_label;
        });

        [$chartDateFrom, $chartDateTo, $chartRange] = $this->resolveAttendanceChartRange($request);
        $chartRecaps = FingerprintAttendance::query()
            ->select([
                DB::raw('DATE(timestamp) as tanggal'),
                DB::raw('MIN(timestamp) as scan_masuk'),
                DB::raw('MAX(timestamp) as scan_keluar'),
            ])
            ->where('app_user_id', $user->id)
            ->when($chartDateFrom, fn ($query) => $query->whereDate('timestamp', '>=', $chartDateFrom))
            ->when($chartDateTo, fn ($query) => $query->whereDate('timestamp', '<=', $chartDateTo))
            ->groupBy(DB::raw('DATE(timestamp)'))
            ->orderBy(DB::raw('DATE(timestamp)'))
            ->get();

        $chartData = [
            'labels' => $chartRecaps->map(fn ($recap) => Carbon::parse($recap->tanggal)->format('d M'))->all(),
            'checkinTimes' => $chartRecaps->map(fn ($recap) => $this->timeToChartMinutes($recap->scan_masuk))->all(),
            'checkoutTimes' => $chartRecaps->map(fn ($recap) => $this->timeToChartMinutes($recap->scan_keluar))->all(),
        ];

        $workingRecaps = $dailyRecaps->filter(fn ($recap) => (bool) $recap->monitoring_required);
        $lateDays = $workingRecaps->filter(fn ($recap) => (int) $recap->monitoring_late_minutes > 0)->count();
        $earlyDays = $workingRecaps->filter(fn ($recap) => (int) $recap->monitoring_early_minutes > 0)->count();
        $disciplineDays = $workingRecaps->filter(fn ($recap) => (int) $recap->monitoring_late_minutes === 0 && (int) $recap->monitoring_early_minutes === 0)->count();
        $totalRecapDays = max($workingRecaps->count(), 1);
        $disciplineRate = (int) round(($disciplineDays / $totalRecapDays) * 100);
        $appreciation = $this->attendanceAppreciation($disciplineRate, $lateDays, $earlyDays);

        return view('pages.fingerprint.attendance-detail', compact('user', 'attendances', 'dailyRecaps', 'dateFrom', 'dateTo', 'chartData', 'chartRange', 'appreciation', 'disciplineRate', 'lateDays', 'earlyDays'));
    }

    public function monitoring(Request $request)
    {
        $this->approvedLeaveCache = [];
        $date = $request->filled('date') ? Carbon::parse($request->date)->toDateString() : now()->toDateString();
        $rows = $this->monitoringRows($request, $date)->paginate(30)->withQueryString();
        $allDevices = FingerprintDevice::orderBy('name')->get();
        $setting = FingerprintAttendanceSetting::getSetting();
        $this->applyMonitoringRules($rows->getCollection(), $date, $setting);
        $statsRows = $this->monitoringRows($request, $date)->get();
        $this->applyMonitoringRules($statsRows, $date, $setting);
        $completeRows = $statsRows->filter(fn ($row) => $row->first_scan && $row->last_scan && ! Carbon::parse($row->first_scan)->equalTo(Carbon::parse($row->last_scan)));

        $stats = [
            'total' => $statsRows->count(),
            'present' => $statsRows->filter(fn ($row) => $row->first_scan)->count(),
            'complete' => $completeRows->count(),
            'incomplete' => $statsRows->filter(fn ($row) => $row->first_scan && ! $completeRows->containsStrict($row))->count(),
            'absent' => $statsRows->where('monitoring_status_text', 'Tidak Hadir')->count(),
            'pending' => $statsRows->where('monitoring_status_text', 'Menunggu Absensi')->count(),
            'leave' => $statsRows->where('monitoring_status_text', 'Izin')->count(),
            'late' => $statsRows->filter(fn ($row) => (int) $row->monitoring_late_minutes > 0)->count(),
            'early' => $statsRows->filter(fn ($row) => (int) $row->monitoring_early_minutes > 0)->count(),
        ];

        $analysisData = $this->monitoringAnalysisData($statsRows, $stats);
        $topDisciplinedEmployees = $this->topDisciplinedEmployees($statsRows);

        return view('pages.fingerprint.monitoring', compact('rows', 'allDevices', 'date', 'stats', 'setting', 'analysisData', 'topDisciplinedEmployees'));
    }

    public function exportMonitoring(Request $request)
    {
        $this->approvedLeaveCache = [];
        $date = $request->filled('date') ? Carbon::parse($request->date)->toDateString() : now()->toDateString();
        $rows = $this->monitoringRows($request, $date)->get();
        $setting = FingerprintAttendanceSetting::getSetting();
        $this->applyMonitoringRules($rows, $date, $setting);
        $fileName = 'monitoring-absensi-fingerprint-'.Carbon::parse($date)->format('Y-m-d').'.xlsx';

        return Excel::download(new FingerprintAttendanceMonitoringExport($rows, $date, $request->only(['search', 'device_id']), $setting), $fileName);
    }

    public function attendanceAnalysis(Request $request)
    {
        $this->approvedLeaveCache = [];
        [$dateFrom, $dateTo] = $this->resolveAnalysisDateRange($request);
        $analysis = $this->buildAttendanceAnalysis($request, $dateFrom, $dateTo);
        $allDevices = FingerprintDevice::orderBy('name')->get();

        return view('pages.fingerprint.analysis', [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'allDevices' => $allDevices,
            ...$analysis,
        ]);
    }

    public function attendanceAnalysisPdf(Request $request, User $user)
    {
        $this->approvedLeaveCache = [];
        [$dateFrom, $dateTo] = $this->resolveAnalysisDateRange($request);
        $analysis = $this->buildAttendanceAnalysis($request, $dateFrom, $dateTo);
        $employee = $analysis['rankings']->firstWhere('user_id', $user->id);

        abort_if(! $employee, 404, 'Data analisa pegawai tidak ditemukan pada filter ini.');

        $isCertificate = (int) $employee['rank'] <= 10;
        $view = $isCertificate ? 'pdf.fingerprint-attendance-certificate' : 'pdf.fingerprint-attendance-evaluation';
        $fileName = ($isCertificate ? 'Sertifikat-Apresiasi-' : 'Evaluasi-Kehadiran-')
            .str($employee['name'])->slug('-')
            .'-'.$dateFrom->format('Ymd').'-'.$dateTo->format('Ymd').'.pdf';

        $pdf = Pdf::loadView($view, [
            'employee' => $employee,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'summary' => $analysis['summary'],
            'generatedAt' => now(),
        ])->setPaper('a4', $isCertificate ? 'landscape' : 'portrait');

        return $pdf->download($fileName);
    }

    public function mappings(Request $request)
    {
        $fingerprintUsers = $this->fingerprintUserQuery($request)
            ->orderByRaw('app_user_id is null desc')
            ->paginate(25)
            ->withQueryString();

        $employees = User::with('masterGuru')
            ->whereDoesntHave('roles', fn ($query) => $query->whereIn('name', ['Siswa', 'siswa', 'Kantin']))
            ->orderBy('name')
            ->get();

        $allDevices = FingerprintDevice::orderBy('name')->get();

        return view('pages.fingerprint.mappings', compact('fingerprintUsers', 'employees', 'allDevices'));
    }

    public function updateMapping(Request $request, FingerprintUser $fingerprintUser)
    {
        $data = $request->validate([
            'app_user_id' => ['nullable', 'exists:users,id'],
        ]);

        $targetAppUserId = $data['app_user_id'] ?? null;

        // Satu mapping pegawai lintas mesin untuk PIN/user_id yang sama
        $samePinUsers = FingerprintUser::where('user_id', $fingerprintUser->user_id)->get();
        $syncedDevicesCount = 0;

        foreach ($samePinUsers as $fpUser) {
            if ($fpUser->id === $fingerprintUser->id || $fpUser->app_user_id === null || $targetAppUserId === null) {
                $fpUser->update(['app_user_id' => $targetAppUserId]);

                FingerprintAttendance::where('fingerprint_device_id', $fpUser->fingerprint_device_id)
                    ->where('user_id', $fpUser->user_id)
                    ->update(['app_user_id' => $targetAppUserId]);

                $syncedDevicesCount++;
            }
        }

        $msg = $syncedDevicesCount > 1
            ? "Mapping pegawai berhasil diperbarui dan disinkronkan ke {$syncedDevicesCount} mesin dengan PIN yang sama."
            : 'Mapping pegawai berhasil diperbarui.';

        return back()->with('success', $msg);
    }

    public function testConnection(Request $request, $id)
    {
        $device = FingerprintDevice::findOrFail($id);
        $this->authorizeDeviceAccess($request, $device);

        try {
            [$zk, $connected] = $this->connectDevice($device);
            if (! $connected) {
                return back()->with('error', "Mesin {$device->name} tidak merespons.");
            }

            $serialNumber = trim((string) ($zk->serialNumber() ?: ''));
            if ($serialNumber !== '' && $serialNumber !== $device->serial_number) {
                $device->update(['serial_number' => $serialNumber]);
            }
            $zk->disconnect();

            return back()->with('success', 'Koneksi berhasil. Serial: '.($serialNumber ?: '-'));
        } catch (Throwable $e) {
            Log::warning('Fingerprint test connection failed', ['device_id' => $device->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Gagal konek ke mesin: '.$e->getMessage());
        }
    }

    public function syncUsers(Request $request, $id)
    {
        $device = FingerprintDevice::findOrFail($id);
        $this->authorizeDeviceAccess($request, $device);

        try {
            [$zk, $connected] = $this->connectDevice($device);
            if (! $connected) {
                return back()->with('error', "Mesin {$device->name} tidak bisa dikoneksikan.");
            }

            $users = $zk->getUser();
            $synced = 0;
            $autoMapped = 0;

            // Peta mapping yang sudah ada di mesin lain berdasarkan PIN/user_id agar 1 PIN otomatis 1 mapping pegawai
            $existingPinMap = FingerprintUser::whereNotNull('app_user_id')
                ->where('fingerprint_device_id', '!=', $device->id)
                ->pluck('app_user_id', 'user_id');

            foreach ($users as $row) {
                $fingerprintUserId = trim((string) ($row['userid'] ?? ''));
                if ($fingerprintUserId === '') {
                    continue;
                }

                $name = trim((string) ($row['name'] ?? ''));
                $fpUser = FingerprintUser::updateOrCreate(
                    [
                        'fingerprint_device_id' => $device->id,
                        'user_id' => $fingerprintUserId,
                    ],
                    [
                        'uid' => $row['uid'] ?? null,
                        'name' => $name ?: $fingerprintUserId,
                        'role' => isset($row['role']) ? (string) $row['role'] : null,
                        'password' => $row['password'] ?? null,
                        'cardno' => isset($row['cardno']) ? trim((string) $row['cardno']) : null,
                        'machine_registered_at' => $this->parseTimestamp($row['created_at'] ?? $row['register_time'] ?? $row['registered_at'] ?? null),
                        'last_synced_at' => now(),
                    ]
                );

                // Warisi app_user_id dari mesin lain jika user_id (PIN) sama dan belum termapping di mesin ini
                if (! $fpUser->app_user_id && $existingPinMap->has($fingerprintUserId)) {
                    $inheritedUserId = $existingPinMap->get($fingerprintUserId);
                    $fpUser->update(['app_user_id' => $inheritedUserId]);

                    FingerprintAttendance::where('fingerprint_device_id', $device->id)
                        ->where('user_id', $fingerprintUserId)
                        ->whereNull('app_user_id')
                        ->update(['app_user_id' => $inheritedUserId]);

                    $autoMapped++;
                }

                $synced++;
            }

            $zk->disconnect();

            $msg = "Tarik data user selesai. {$synced} user tersimpan/diperbarui"
                . ($autoMapped > 0 ? " ({$autoMapped} otomatis terhubung ke mapping pegawai yang sudah ada)." : '.');

            return back()->with('success', $msg);
        } catch (Throwable $e) {
            Log::error('Fingerprint sync users failed', ['device_id' => $device->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Gagal tarik data user: '.$e->getMessage());
        }
    }

    public function syncAttendances(Request $request, $id)
    {
        $device = FingerprintDevice::findOrFail($id);
        $this->authorizeDeviceAccess($request, $device);
        [$dateFrom, $dateTo, $rangeLabel] = $this->resolveSyncRange($request);

        if (! FingerprintUser::where('fingerprint_device_id', $device->id)->whereNotNull('app_user_id')->exists()) {
            $message = 'Belum ada user mesin yang dimapping ke pegawai. Lakukan mapping manual terlebih dahulu.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->with('error', $message);
        }

        $progressId = (string) Str::uuid();
        $initialPayload = [
            'status' => 'queued',
            'percent' => 0,
            'message' => 'Job tarik log masuk antrean worker.',
            'character' => 'Stella menunggu giliran',
            'processed' => 0,
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
        ];

        Cache::put($this->progressCacheKey($progressId), $initialPayload, now()->addHours(2));

        SyncFingerprintAttendancesJob::dispatch(
            $device->id,
            $progressId,
            $dateFrom?->toDateString(),
            $dateTo?->toDateString(),
            $rangeLabel,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'progress_id' => $progressId,
                'status_url' => route('fingerprint.sync-progress', $progressId),
                'message' => 'Tarik log berjalan di background.',
            ]);
        }

        return back()->with('success', 'Tarik log berjalan di background. Pastikan queue worker aktif.');
    }

    public function updateAutoSyncSettings(Request $request)
    {
        $data = $request->validate([
            'is_enabled' => ['nullable', 'boolean'],
            'run_time' => ['required', 'date_format:H:i'],
            'second_run_time' => ['nullable', 'date_format:H:i', 'after:run_time'],
            'range_type' => ['required', 'in:1_day,2_days,1_month,2_months,all'],
            'device_ids' => ['nullable', 'array'],
            'device_ids.*' => ['integer', 'exists:fingerprint_devices,id'],
        ]);

        $selectedIds = array_values(array_map('intval', array_filter($data['device_ids'] ?? [])));

        if (! $this->isSuperAdminDeviceManager($request)) {
            $allowedDeviceIds = FingerprintDevice::accessibleTo($request->user(), session('active_role'))
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            abort_if(
                ! empty(array_diff($selectedIds, $allowedDeviceIds)),
                403,
                'Anda memilih mesin fingerprint yang tidak diizinkan untuk role Anda.'
            );

            // Jika dikosongkan oleh non-Super Admin, batasi otomatis ke mesin yang diizinkan untuk rolenya
            if (empty($selectedIds)) {
                $selectedIds = $allowedDeviceIds;
            }
        }

        FingerprintAutoSyncSetting::getSetting()->update([
            'is_enabled' => $request->boolean('is_enabled'),
            'run_time' => $data['run_time'].':00',
            'second_run_time' => ! empty($data['second_run_time']) ? $data['second_run_time'].':00' : null,
            'range_type' => $data['range_type'],
            'device_ids' => $selectedIds,
        ]);

        return back()->with('success', 'Seting tarik log otomatis berhasil disimpan.');
    }

    public function syncProgress(string $progressId)
    {
        return response()->json(Cache::get($this->progressCacheKey($progressId), [
            'status' => 'missing',
            'percent' => 0,
            'message' => 'Progress tidak ditemukan atau sudah kedaluwarsa.',
            'character' => 'Data progress tidak tersedia',
            'processed' => 0,
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
        ]));
    }

    private function validatedDevice(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'ip_address' => ['required', 'ip', 'max:45'],
            'port' => ['required', 'numeric', 'min:1', 'max:65535'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'allowed_roles' => ['nullable', 'array'],
            'allowed_roles.*' => ['string', \Illuminate\Validation\Rule::in(FingerprintDevice::ACCESSIBLE_ROLES)],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['allowed_roles'] = array_values(array_unique($data['allowed_roles'] ?? []));

        return $data;
    }

    private function isSuperAdminDeviceManager(Request $request): bool
    {
        return FingerprintDevice::userIsSuperAdmin($request->user(), session('active_role'));
    }

    private function authorizeSuperAdminDeviceManagement(Request $request): void
    {
        abort_unless(
            $this->isSuperAdminDeviceManager($request),
            403,
            'Hanya Super Admin yang dapat menambah, mengubah, atau menghapus mesin fingerprint.'
        );
    }

    private function authorizeDeviceAccess(Request $request, FingerprintDevice $device): void
    {
        abort_unless(
            $device->isAccessibleBy($request->user(), session('active_role')),
            403,
            'Anda tidak memiliki izin akses untuk mesin fingerprint ini.'
        );
    }

    private function connectDevice(FingerprintDevice $device): array
    {
        $zk = new ZKTeco($device->ip_address, (int) $device->port);
        $connected = (bool) $zk->connect();

        return [$zk, $connected];
    }

    private function parseTimestamp($value): ?Carbon
    {
        if (! $value) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (Throwable) {
            return null;
        }
    }

    private function fingerprintUserQuery(Request $request)
    {
        $isSuperAdmin = $this->isSuperAdminDeviceManager($request);
        $allowedDeviceIds = $isSuperAdmin
            ? null
            : FingerprintDevice::accessibleTo($request->user(), session('active_role'))->pluck('id')->all();

        return FingerprintUser::with(['device', 'appUser.masterGuru'])
            ->when($allowedDeviceIds !== null, fn ($query) => $query->whereIn('fingerprint_device_id', $allowedDeviceIds))
            ->when($request->filled('device_id'), fn ($query) => $query->where('fingerprint_device_id', $request->device_id))
            ->when($request->filled('mapping_status'), function ($query) use ($request) {
                $request->mapping_status === 'mapped'
                    ? $query->whereNotNull('app_user_id')
                    : $query->whereNull('app_user_id');
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($sub) use ($search) {
                    $sub->where('user_id', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhereHas('appUser', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('appUser.masterGuru', fn ($guruQuery) => $guruQuery->where('nama_lengkap', 'like', "%{$search}%"));
                });
            })
            ->latest('last_synced_at')
            ->latest();
    }

    private function resolveSyncRange(Request $request): array
    {
        $data = $request->validate([
            'range_type' => ['nullable', 'in:1_day,2_days,1_month,2_months,custom,all'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
        ]);

        $type = $data['range_type'] ?? '1_month';
        $today = now();

        return match ($type) {
            '1_day' => [$today->copy()->startOfDay(), $today->copy()->endOfDay(), 'hari ini'],
            '2_days' => [$today->copy()->subDay()->startOfDay(), $today->copy()->endOfDay(), '2 hari terakhir'],
            '2_months' => [$today->copy()->subMonthsNoOverflow(2)->startOfDay(), $today->copy()->endOfDay(), '2 bulan terakhir'],
            'custom' => [
                ! empty($data['date_from']) ? Carbon::parse($data['date_from'])->startOfDay() : null,
                ! empty($data['date_to']) ? Carbon::parse($data['date_to'])->endOfDay() : null,
                'rentang kustom',
            ],
            'all' => [null, null, 'semua data'],
            default => [$today->copy()->subMonthNoOverflow()->startOfDay(), $today->copy()->endOfDay(), '1 bulan terakhir'],
        };
    }

    private function resolveLogDateRange(Request $request): array
    {
        $dateFrom = $request->filled('date_from') ? Carbon::parse($request->date_from)->startOfDay() : now()->subMonthNoOverflow()->startOfDay();
        $dateTo = $request->filled('date_to') ? Carbon::parse($request->date_to)->endOfDay() : now()->endOfDay();

        return [$dateFrom, $dateTo];
    }

    private function resolveAnalysisDateRange(Request $request): array
    {
        $dateFrom = $request->filled('date_from')
            ? Carbon::parse($request->date_from)->startOfDay()
            : now()->startOfMonth();
        $dateTo = $request->filled('date_to')
            ? Carbon::parse($request->date_to)->endOfDay()
            : now()->endOfDay();

        if ($dateTo->lt($dateFrom)) {
            [$dateFrom, $dateTo] = [$dateTo->copy()->startOfDay(), $dateFrom->copy()->endOfDay()];
        }

        return [$dateFrom, $dateTo];
    }

    private function resolveDetailDateRange(Request $request): array
    {
        $mode = $request->input('range', '1_month');

        if ($mode === 'all') {
            return [null, null];
        }

        if ($mode === 'day' && $request->filled('date')) {
            $date = Carbon::parse($request->date);

            return [$date->copy()->startOfDay(), $date->copy()->endOfDay()];
        }

        return [now()->subMonthNoOverflow()->startOfDay(), now()->endOfDay()];
    }

    private function resolveAttendanceChartRange(Request $request): array
    {
        $range = $request->input('chart_range', '1_month');

        return match ($range) {
            '1_week' => [now()->subWeek()->startOfDay(), now()->endOfDay(), '1_week'],
            'all' => [null, null, 'all'],
            default => [now()->subMonthNoOverflow()->startOfDay(), now()->endOfDay(), '1_month'],
        };
    }

    private function timeToChartMinutes($timestamp): ?int
    {
        if (! $timestamp) {
            return null;
        }

        $time = Carbon::parse($timestamp);

        return ($time->hour * 60) + $time->minute;
    }

    private function attendanceQuery(Request $request)
    {
        return FingerprintAttendance::with(['device', 'appUser.masterGuru'])
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('timestamp', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('timestamp', '<=', $request->date_to))
            ->when($request->filled('device_id'), fn ($query) => $query->where('fingerprint_device_id', $request->device_id))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($sub) use ($search) {
                    $sub->where('user_id', 'like', "%{$search}%")
                        ->orWhereHas('appUser', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('appUser.masterGuru', fn ($guruQuery) => $guruQuery->where('nama_lengkap', 'like', "%{$search}%"));
                });
            })
            ->latest('timestamp');
    }

    private function monitoringRows(Request $request, string $date)
    {
        $selectedDeviceId = $request->filled('device_id') ? $request->integer('device_id') : null;

        // Agregasi per app_user_id agar scan masuk di Mesin A & scan pulang di Mesin B tergabung jadi 1 baris pegawai
        $daily = FingerprintAttendance::query()
            ->select([
                'app_user_id',
                DB::raw('MIN(timestamp) as first_scan'),
                DB::raw('MAX(timestamp) as last_scan'),
                DB::raw('COUNT(*) as total_scan'),
            ])
            ->whereDate('timestamp', $date)
            ->whereNotNull('app_user_id')
            ->when($selectedDeviceId, fn ($query) => $query->where('fingerprint_device_id', $selectedDeviceId))
            ->groupBy('app_user_id');

        // Ambil 1 baris representatif FingerprintUser per app_user_id agar pegawai tidak muncul ganda saat terdaftar di 2+ mesin
        $representativeIds = FingerprintUser::query()
            ->select(DB::raw('MIN(id) as id'))
            ->whereNotNull('app_user_id')
            ->when($selectedDeviceId, fn ($query) => $query->where('fingerprint_device_id', $selectedDeviceId))
            ->groupBy('app_user_id');

        return FingerprintUser::query()
            ->with(['device', 'appUser.masterGuru.dapodikGuru', 'appUser.securityShiftAssignment.shift'])
            ->whereIn('fingerprint_users.id', $representativeIds)
            ->leftJoinSub($daily, 'daily', function ($join) {
                $join->on('fingerprint_users.app_user_id', '=', 'daily.app_user_id');
            })
            ->select([
                'fingerprint_users.*',
                'daily.first_scan',
                'daily.last_scan',
                'daily.total_scan',
            ])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($sub) use ($search) {
                    $sub->where('fingerprint_users.user_id', 'like', "%{$search}%")
                        ->orWhere('fingerprint_users.name', 'like', "%{$search}%")
                        ->orWhereHas('appUser', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                        ->orWhereHas('appUser.masterGuru', fn ($guruQuery) => $guruQuery->where('nama_lengkap', 'like', "%{$search}%")->orWhere('kode_guru', 'like', "%{$search}%"));
                });
            })
            ->orderByRaw('daily.first_scan is null asc')
            ->orderBy('daily.first_scan')
            ->orderBy('fingerprint_users.name');
    }

    private function applyMonitoringRules($rows, string $date, FingerprintAttendanceSetting $setting): void
    {
        foreach ($rows as $row) {
            $this->applyMonitoringRule($row, $date, $setting);
        }
    }

    private function monitoringAnalysisData($rows, array $stats): array
    {
        $requiredRows = $rows->filter(fn ($row) => (bool) $row->monitoring_required);
        $requiredTotal = max($requiredRows->count(), 1);
        $present = (int) $stats['present'];
        $complete = (int) $stats['complete'];
        $absent = (int) $stats['absent'];
        $late = (int) $stats['late'];
        $early = (int) $stats['early'];
        $onTime = $requiredRows
            ->filter(fn ($row) => $row->first_scan && (int) $row->monitoring_late_minutes === 0)
            ->count();
        $discipline = $requiredRows
            ->filter(fn ($row) => $row->first_scan && (int) $row->monitoring_late_minutes === 0 && (int) $row->monitoring_early_minutes === 0)
            ->count();

        return [
            'required_total' => $requiredRows->count(),
            'attendance_rate' => (int) round(($present / max((int) $stats['total'], 1)) * 100),
            'discipline_rate' => (int) round(($discipline / $requiredTotal) * 100),
            'segments' => [
                [
                    'label' => 'Hadir Lengkap',
                    'value' => $complete,
                    'percent' => (int) round(($complete / max((int) $stats['total'], 1)) * 100),
                    'class' => 'bg-emerald-500',
                ],
                [
                    'label' => 'Belum Pulang',
                    'value' => (int) $stats['incomplete'],
                    'percent' => (int) round(((int) $stats['incomplete'] / max((int) $stats['total'], 1)) * 100),
                    'class' => 'bg-amber-400',
                ],
                [
                    'label' => 'Tidak Hadir',
                    'value' => $absent,
                    'percent' => (int) round(($absent / max((int) $stats['total'], 1)) * 100),
                    'class' => 'bg-red-500',
                ],
            ],
            'bars' => [
                [
                    'label' => 'Tepat Waktu',
                    'value' => $onTime,
                    'percent' => (int) round(($onTime / $requiredTotal) * 100),
                    'class' => 'from-emerald-500 to-teal-400',
                ],
                [
                    'label' => 'Terlambat',
                    'value' => $late,
                    'percent' => (int) round(($late / $requiredTotal) * 100),
                    'class' => 'from-amber-500 to-yellow-400',
                ],
                [
                    'label' => 'Pulang Cepat',
                    'value' => $early,
                    'percent' => (int) round(($early / $requiredTotal) * 100),
                    'class' => 'from-orange-500 to-red-400',
                ],
            ],
        ];
    }

    private function buildAttendanceAnalysis(Request $request, Carbon $dateFrom, Carbon $dateTo): array
    {
        $setting = FingerprintAttendanceSetting::getSetting();
        $dates = collect();
        $cursor = $dateFrom->copy()->startOfDay();

        while ($cursor->lte($dateTo)) {
            $dates->push($cursor->copy()->toDateString());
            $cursor->addDay();
        }

        $users = User::with(['masterGuru.dapodikGuru', 'securityShiftAssignment.shift', 'fingerprintUsers.device'])
            ->whereHas('fingerprintUsers', function ($query) use ($request) {
                $query->whereNotNull('app_user_id')
                    ->when($request->filled('device_id'), fn ($sub) => $sub->where('fingerprint_device_id', $request->device_id));
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('masterGuru', fn ($guruQuery) => $guruQuery->where('nama_lengkap', 'like', "%{$search}%")->orWhere('kode_guru', 'like', "%{$search}%"));
                });
            })
            ->orderBy('name')
            ->get();

        $dailyLogs = FingerprintAttendance::query()
            ->select([
                'app_user_id',
                DB::raw('DATE(timestamp) as attendance_date'),
                DB::raw('MIN(timestamp) as first_scan'),
                DB::raw('MAX(timestamp) as last_scan'),
                DB::raw('COUNT(*) as total_scan'),
            ])
            ->whereNotNull('app_user_id')
            ->whereBetween('timestamp', [$dateFrom, $dateTo])
            ->when($request->filled('device_id'), fn ($query) => $query->where('fingerprint_device_id', $request->device_id))
            ->groupBy('app_user_id', DB::raw('DATE(timestamp)'))
            ->get()
            ->groupBy(fn ($row) => $row->app_user_id.'|'.$row->attendance_date);

        $trend = $dates->mapWithKeys(fn ($date) => [$date => [
            'date' => $date,
            'present' => 0,
            'late' => 0,
            'absent' => 0,
            'discipline' => 0,
            'required' => 0,
        ]])->all();

        $rankings = $users->map(function (User $user) use ($dates, $dailyLogs, $setting, &$trend) {
            $metrics = [
                'required_days' => 0,
                'required_present_days' => 0,
                'present_days' => 0,
                'complete_days' => 0,
                'absent_days' => 0,
                'late_days' => 0,
                'early_days' => 0,
                'discipline_days' => 0,
                'optional_present_days' => 0,
                'total_late_minutes' => 0,
                'total_early_minutes' => 0,
                'total_scan' => 0,
            ];

            foreach ($dates as $date) {
                $log = $dailyLogs->get($user->id.'|'.$date)?->first();
                $row = new FingerprintUser([
                    'app_user_id' => $user->id,
                    'name' => $user->name,
                ]);
                $row->setRelation('appUser', $user);
                $row->setAttribute('first_scan', $log?->first_scan);
                $row->setAttribute('last_scan', $log?->last_scan);
                $row->setAttribute('total_scan', (int) ($log?->total_scan ?? 0));

                $this->applyMonitoringRule($row, $date, $setting);

                $isRequired = (bool) $row->monitoring_required;
                $isPresent = (bool) $row->first_scan;
                $isComplete = $row->first_scan && $row->last_scan
                    && ! Carbon::parse($row->first_scan)->equalTo(Carbon::parse($row->last_scan));
                $isLate = (int) $row->monitoring_late_minutes > 0;
                $isEarly = (int) $row->monitoring_early_minutes > 0;
                $isDisciplined = $isRequired && $isPresent && ! $isLate && ! $isEarly;

                if ($isRequired) {
                    $metrics['required_days']++;
                    $trend[$date]['required']++;
                }

                if ($isPresent) {
                    $metrics['present_days']++;
                    $metrics['total_scan'] += (int) $row->total_scan;
                    if ($isRequired) {
                        $metrics['required_present_days']++;
                        $trend[$date]['present']++;
                    } else {
                        $metrics['optional_present_days']++;
                    }
                }

                if ($isComplete) {
                    $metrics['complete_days']++;
                }

                if ($row->monitoring_status_text === 'Tidak Hadir') {
                    $metrics['absent_days']++;
                    $trend[$date]['absent']++;
                }

                if ($isLate) {
                    $metrics['late_days']++;
                    $metrics['total_late_minutes'] += (int) $row->monitoring_late_minutes;
                    if ($isRequired) {
                        $trend[$date]['late']++;
                    }
                }

                if ($isEarly) {
                    $metrics['early_days']++;
                    $metrics['total_early_minutes'] += (int) $row->monitoring_early_minutes;
                }

                if ($isDisciplined) {
                    $metrics['discipline_days']++;
                    $trend[$date]['discipline']++;
                }
            }

            $requiredDays = max($metrics['required_days'], 1);
            $attendanceRate = (int) round(($metrics['required_present_days'] / $requiredDays) * 100);
            $disciplineRate = (int) round(($metrics['discipline_days'] / $requiredDays) * 100);
            $completeRate = (int) round(($metrics['complete_days'] / $requiredDays) * 100);
            $score = min(100, max(0, (int) round(($attendanceRate * 0.45) + ($disciplineRate * 0.40) + ($completeRate * 0.15))));

            return [
                'user_id' => $user->id,
                'name' => $user->masterGuru?->nama_lengkap ?? $user->name,
                'email' => $user->email,
                'employee_code' => $user->masterGuru?->kode_guru,
                'employment_status' => $user->masterGuru?->dapodikGuru?->status_kepegawaian ?? '-',
                ...$metrics,
                'attendance_rate' => $attendanceRate,
                'discipline_rate' => $disciplineRate,
                'complete_rate' => $completeRate,
                'score' => $score,
                'evaluation' => $this->attendanceEvaluationMessage($score, $metrics),
            ];
        })->sortByDesc('score')
            ->values()
            ->map(function (array $employee, int $index) {
                $employee['rank'] = $index + 1;

                return $employee;
            });

        $summary = [
            'employees' => $rankings->count(),
            'required_days' => $rankings->sum('required_days'),
            'present_days' => $rankings->sum('present_days'),
            'required_present_days' => $rankings->sum('required_present_days'),
            'complete_days' => $rankings->sum('complete_days'),
            'absent_days' => $rankings->sum('absent_days'),
            'late_days' => $rankings->sum('late_days'),
            'early_days' => $rankings->sum('early_days'),
            'average_score' => (int) round($rankings->avg('score') ?? 0),
            'attendance_rate' => (int) round(($rankings->sum('required_present_days') / max($rankings->sum('required_days'), 1)) * 100),
            'discipline_rate' => (int) round(($rankings->sum('discipline_days') / max($rankings->sum('required_days'), 1)) * 100),
        ];

        $chartData = [
            'labels' => collect($trend)->map(fn ($row) => Carbon::parse($row['date'])->translatedFormat('d M'))->values(),
            'present' => collect($trend)->pluck('present')->values(),
            'late' => collect($trend)->pluck('late')->values(),
            'absent' => collect($trend)->pluck('absent')->values(),
            'discipline' => collect($trend)->pluck('discipline')->values(),
        ];

        return [
            'summary' => $summary,
            'rankings' => $rankings,
            'topTen' => $rankings->take(10),
            'chartData' => $chartData,
        ];
    }

    private function attendanceEvaluationMessage(int $score, array $metrics): array
    {
        if ($score >= 95 && $metrics['late_days'] === 0 && $metrics['early_days'] === 0 && $metrics['absent_days'] === 0) {
            return [
                'title' => 'Teladan Kehadiran',
                'message' => 'Konsistensi hadir tepat waktu dan pulang sesuai jadwal sangat kuat. Pegawai layak menjadi contoh disiplin kerja.',
            ];
        }

        if ($score >= 85) {
            return [
                'title' => 'Sangat Baik',
                'message' => 'Pola kehadiran sudah stabil. Pertahankan ketepatan jam datang dan kelengkapan scan pulang.',
            ];
        }

        if ($score >= 70) {
            return [
                'title' => 'Cukup Baik',
                'message' => 'Kehadiran cukup terjaga, tetapi masih ada ruang perbaikan pada keterlambatan, scan pulang, atau konsistensi hadir.',
            ];
        }

        if ($metrics['absent_days'] > $metrics['late_days']) {
            return [
                'title' => 'Perlu Evaluasi Kehadiran',
                'message' => 'Catatan tidak hadir masih dominan. Perlu evaluasi penyebab absensi dan tindak lanjut kedisiplinan.',
            ];
        }

        return [
            'title' => 'Perlu Perbaikan Disiplin Waktu',
            'message' => 'Masih ada catatan keterlambatan atau pulang cepat. Fokus pada jam datang dan checkout akan memperbaiki skor.',
        ];
    }

    private function topDisciplinedEmployees($rows)
    {
        return $rows
            ->filter(fn ($row) => (bool) $row->monitoring_required
                && $row->first_scan
                && (int) $row->monitoring_late_minutes === 0
                && (int) $row->monitoring_early_minutes === 0)
            ->sort(function ($a, $b) {
                $completeCompare = ($b->monitoring_status_text === 'Hadir Lengkap') <=> ($a->monitoring_status_text === 'Hadir Lengkap');

                if ($completeCompare !== 0) {
                    return $completeCompare;
                }

                $timeCompare = Carbon::parse($a->first_scan)->timestamp <=> Carbon::parse($b->first_scan)->timestamp;

                return $timeCompare !== 0 ? $timeCompare : strcmp($a->name, $b->name);
            })
            ->take(10)
            ->values();
    }

    private function applyMonitoringRule(FingerprintUser $row, string $date, FingerprintAttendanceSetting $setting): void
    {
        $firstScan = $row->first_scan ? Carbon::parse($row->first_scan) : null;
        $lastScan = $row->last_scan ? Carbon::parse($row->last_scan) : null;
        $totalScan = (int) ($row->total_scan ?? 0);
        $masterGuru = $row->appUser?->masterGuru;
        $dapodik = $masterGuru?->dapodikGuru;
        $status = $masterGuru?->is_tpa
            ? EmploymentStatus::ACADEMIC_SUPPORT
            : EmploymentStatus::normalize($dapodik?->status_kepegawaian);
        $rule = $this->attendanceRuleFor($row, $date, $setting, $status);
        $approvedLeave = $this->approvedLeaveFor($row->appUser?->masterGuru?->id, $date);

        if (($rule['use_shift_window'] ?? false) && $rule['start_at'] && $rule['end_at'] && $row->app_user_id) {
            $shiftLogs = FingerprintAttendance::where('app_user_id', $row->app_user_id)
                ->when(request()->filled('device_id'), fn ($q) => $q->where('fingerprint_device_id', request()->integer('device_id')))
                ->whereBetween('timestamp', [$rule['start_at'], $rule['end_at']])
                ->orderBy('timestamp')
                ->get(['timestamp']);

            $firstScan = $shiftLogs->first()?->timestamp;
            $lastScan = $shiftLogs->last()?->timestamp;
            $totalScan = $shiftLogs->count();
        }

        $hasCheckout = $firstScan && $lastScan && ! $firstScan->equalTo($lastScan);
        $lateMinutes = 0;
        $earlyMinutes = 0;
        $notes = [];

        if ($approvedLeave) {
            $row->setAttribute('first_scan', $firstScan);
            $row->setAttribute('last_scan', $lastScan);
            $row->setAttribute('total_scan', $totalScan);
            $row->setAttribute('monitoring_status_text', 'Izin');
            $row->setAttribute('monitoring_status_class', 'bg-violet-50 text-violet-700');
            $row->setAttribute('monitoring_notes', [
                $approvedLeave->jenis_izin,
                $approvedLeave->tanggal_mulai->format('d/m H:i').'–'.$approvedLeave->tanggal_selesai->format('d/m H:i'),
            ]);
            $row->setAttribute('monitoring_late_minutes', 0);
            $row->setAttribute('monitoring_early_minutes', 0);
            $row->setAttribute('monitoring_required', false);
            $row->setAttribute('monitoring_rule_label', 'Izin disetujui SDM');

            return;
        }

        if ($rule['required']) {
            if ($firstScan && $rule['checkin_deadline'] && $firstScan->greaterThan($rule['checkin_deadline'])) {
                $lateMinutes = (int) ceil($rule['checkin_deadline']->diffInMinutes($firstScan));
                $notes[] = 'Terlambat '.AttendanceDuration::humanizeMinutes($lateMinutes);
            }

            if ($hasCheckout && $rule['checkout_minimum'] && $lastScan->lessThan($rule['checkout_minimum'])) {
                $earlyMinutes = (int) ceil($lastScan->diffInMinutes($rule['checkout_minimum']));
                $notes[] = 'Pulang cepat '.AttendanceDuration::humanizeMinutes($earlyMinutes);
            }
        } elseif (! empty($rule['note'])) {
            $notes[] = $rule['note'];
        }

        $deadlinePassed = $rule['required'] && $rule['checkin_deadline'] && now()->greaterThan($rule['checkin_deadline']);
        $statusText = match (true) {
            ! $rule['required'] && ! $firstScan => 'Tidak Wajib Hadir',
            ! $rule['required'] && (bool) $firstScan => 'Hadir Opsional',
            ! $firstScan && $deadlinePassed => 'Tidak Hadir',
            ! $firstScan => 'Menunggu Absensi',
            $lateMinutes > 0 => 'Terlambat',
            $hasCheckout => 'Hadir Lengkap',
            default => 'Belum Scan Pulang',
        };

        $statusClass = match ($statusText) {
            'Hadir Lengkap' => 'bg-emerald-50 text-emerald-700',
            'Hadir Opsional' => 'bg-blue-50 text-blue-700',
            'Tidak Wajib Hadir' => 'bg-gray-100 text-gray-600',
            'Belum Scan Pulang' => 'bg-amber-50 text-amber-700',
            'Terlambat' => 'bg-orange-100 text-orange-800',
            'Menunggu Absensi' => 'bg-sky-50 text-sky-700',
            default => 'bg-red-50 text-red-700',
        };

        $row->setAttribute('first_scan', $firstScan);
        $row->setAttribute('last_scan', $lastScan);
        $row->setAttribute('total_scan', $totalScan);
        $row->setAttribute('monitoring_status_text', $statusText);
        $row->setAttribute('monitoring_status_class', $statusClass);
        $row->setAttribute('monitoring_notes', $notes ?: ['Sesuai jadwal']);
        $row->setAttribute('monitoring_late_minutes', $lateMinutes);
        $row->setAttribute('monitoring_early_minutes', $earlyMinutes);
        $row->setAttribute('monitoring_required', $rule['required']);
        $row->setAttribute('monitoring_rule_label', $rule['label']);
    }

    private function approvedLeaveFor(?int $masterGuruId, string $date): ?GuruIzin
    {
        if (! $masterGuruId) {
            return null;
        }

        $key = $masterGuruId.'|'.$date;
        if (! array_key_exists($key, $this->approvedLeaveCache)) {
            $day = Carbon::parse($date);
            $this->approvedLeaveCache[$key] = GuruIzin::query()
                ->where('master_guru_id', $masterGuruId)
                ->where('status_sdm', 'disetujui')
                ->whereIn('status_kepala_sekolah', ['disetujui', 'tidak_diperlukan'])
                ->where('tanggal_mulai', '<=', $day->copy()->endOfDay())
                ->where('tanggal_selesai', '>=', $day->copy()->startOfDay())
                ->orderBy('tanggal_mulai')
                ->first();
        }

        return $this->approvedLeaveCache[$key];
    }

    private function attendanceRuleFor(FingerprintUser $row, string $date, FingerprintAttendanceSetting $setting, ?string $status): array
    {
        $nonWorkingRule = $this->nonWorkingDayRule($date);
        if ($nonWorkingRule) {
            return $nonWorkingRule;
        }

        if ($status === EmploymentStatus::PART_TIME) {
            return $this->partTimeAttendanceRule($row, $date);
        }

        if ($status === EmploymentStatus::SECURITY) {
            return $this->securityAttendanceRule($row, $date);
        }

        return $this->fullDayAttendanceRule($date, $setting);
    }

    private function nonWorkingDayRule(string $date): ?array
    {
        $dateObject = Carbon::parse($date);
        $calendarEvent = WorkCalendarEvent::eventFor($dateObject);

        if ($calendarEvent) {
            return [
                'required' => false,
                'checkin_deadline' => null,
                'checkout_minimum' => null,
                'start_at' => null,
                'end_at' => null,
                'use_shift_window' => false,
                'label' => $calendarEvent->type_label,
                'note' => $calendarEvent->type_label.': '.$calendarEvent->title,
            ];
        }

        if ($dateObject->isWeekend()) {
            return [
                'required' => false,
                'checkin_deadline' => null,
                'checkout_minimum' => null,
                'start_at' => null,
                'end_at' => null,
                'use_shift_window' => false,
                'label' => 'Akhir pekan',
                'note' => 'Tidak wajib hadir Sabtu/Minggu',
            ];
        }

        return null;
    }

    private function fullDayAttendanceRule(string $date, FingerprintAttendanceSetting $setting): array
    {
        $day = Carbon::parse($date)->dayOfWeekIso;
        $required = $day >= 1 && $day <= 5;

        return [
            'required' => $required,
            'checkin_deadline' => $required ? Carbon::parse($date.' '.$setting->checkin_end) : null,
            'checkout_minimum' => $required ? Carbon::parse($date.' '.$setting->checkout_start) : null,
            'start_at' => $required ? Carbon::parse($date.' '.$setting->checkin_start) : null,
            'end_at' => $required ? Carbon::parse($date.' '.$setting->checkout_end) : null,
            'use_shift_window' => false,
            'label' => 'Full day',
            'note' => $required ? null : 'Tidak wajib hadir akhir pekan',
        ];
    }

    private function partTimeAttendanceRule(FingerprintUser $row, string $date): array
    {
        $masterGuruId = $row->appUser?->masterGuru?->id;
        $dayName = $this->indonesianDayName(Carbon::parse($date));

        if (! $masterGuruId) {
            return [
                'required' => false,
                'checkin_deadline' => null,
                'checkout_minimum' => null,
                'start_at' => null,
                'end_at' => null,
                'use_shift_window' => false,
                'label' => 'Part time',
                'note' => 'Data guru belum terhubung',
            ];
        }

        $schedule = JadwalPelajaran::where('master_guru_id', $masterGuruId)
            ->inActiveAcademicPeriod()
            ->where('hari', $dayName)
            ->selectRaw('MIN(jam_mulai) as starts_at, MAX(jam_selesai) as ends_at, COUNT(*) as total')
            ->first();

        if (! $schedule || (int) $schedule->total === 0) {
            return [
                'required' => false,
                'checkin_deadline' => null,
                'checkout_minimum' => null,
                'start_at' => null,
                'end_at' => null,
                'use_shift_window' => false,
                'label' => 'Part time',
                'note' => 'Tidak ada jadwal mengajar',
            ];
        }

        return [
            'required' => true,
            'checkin_deadline' => Carbon::parse($date.' '.$schedule->starts_at),
            'checkout_minimum' => Carbon::parse($date.' '.$schedule->ends_at),
            'start_at' => Carbon::parse($date.' '.$schedule->starts_at),
            'end_at' => Carbon::parse($date.' '.$schedule->ends_at),
            'use_shift_window' => false,
            'label' => 'Part time '.substr($schedule->starts_at, 0, 5).'-'.substr($schedule->ends_at, 0, 5),
            'note' => null,
        ];
    }

    private function securityAttendanceRule(FingerprintUser $row, string $date): array
    {
        $shift = $row->appUser?->securityShiftAssignment?->shift;

        if (! $shift) {
            return [
                'required' => false,
                'checkin_deadline' => null,
                'checkout_minimum' => null,
                'start_at' => null,
                'end_at' => null,
                'use_shift_window' => false,
                'label' => 'Security',
                'note' => 'Shift security belum diset',
            ];
        }

        $startAt = Carbon::parse($date.' '.$shift->starts_at);
        $endAt = Carbon::parse($date.' '.$shift->ends_at);
        if ($shift->is_overnight || $endAt->lessThanOrEqualTo($startAt)) {
            $endAt->addDay();
        }

        return [
            'required' => true,
            'checkin_deadline' => $startAt,
            'checkout_minimum' => $endAt,
            'start_at' => $startAt,
            'end_at' => $endAt,
            'use_shift_window' => true,
            'label' => $shift->name.' '.$startAt->format('H:i').'-'.$endAt->format('H:i'),
            'note' => null,
        ];
    }

    private function indonesianDayName(Carbon $date): string
    {
        return [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ][$date->dayOfWeekIso];
    }

    private function attendanceAppreciation(int $disciplineRate, int $lateDays, int $earlyDays): array
    {
        if ($disciplineRate >= 95 && $lateDays === 0 && $earlyDays === 0) {
            return [
                'tone' => 'emerald',
                'title' => 'Teladan Disiplin',
                'message' => 'Konsistensi hadir dan pulang sesuai jadwal sangat baik. Ritme kerja seperti ini layak dipertahankan.',
            ];
        }

        if ($disciplineRate >= 80) {
            return [
                'tone' => 'blue',
                'title' => 'Disiplin Stabil',
                'message' => 'Kehadiran sudah solid. Sedikit perbaikan pada hari yang terlambat akan membuat rekap semakin bersih.',
            ];
        }

        if ($lateDays > $earlyDays) {
            return [
                'tone' => 'amber',
                'title' => 'Perlu Perbaikan Jam Datang',
                'message' => 'Beberapa hari masih tercatat terlambat. Fokus memperbaiki jam datang akan langsung menaikkan kualitas absensi.',
            ];
        }

        if ($earlyDays > 0) {
            return [
                'tone' => 'amber',
                'title' => 'Perhatikan Jam Pulang',
                'message' => 'Ada catatan pulang lebih cepat. Pastikan checkout dilakukan sesuai rentang waktu kerja yang berlaku.',
            ];
        }

        return [
            'tone' => 'gray',
            'title' => 'Data Masih Terbatas',
            'message' => 'Belum banyak data untuk menilai pola disiplin. Rekap akan lebih informatif setelah log absensi bertambah.',
        ];
    }

    private function redirectWithSuccess(string $route, string $message)
    {
        if (function_exists('toast')) {
            toast($message, 'success');
        }

        return redirect()->route($route)->with('success', $message);
    }

    private function progressCacheKey(string $progressId): string
    {
        return "fingerprint:sync-progress:{$progressId}";
    }
}
