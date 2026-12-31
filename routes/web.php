<?php

use App\Http\Controllers\Admin\AssetSyncController;
use App\Http\Controllers\Public\OsisPublicController;
use App\Http\Controllers\Public\PilketosBoothController;
use App\Http\Controllers\Osis\OsisDashboardController;
use App\Http\Controllers\Osis\OsisProfileController;
use App\Http\Controllers\Osis\OsisPengurusController;
use App\Http\Controllers\Osis\OsisAgendaController;
use App\Http\Controllers\Osis\PilketosManagementController;
use App\Http\Controllers\Osis\PilketosKandidatController;
use App\Http\Controllers\Osis\PilketosDptController;
use App\Http\Controllers\Osis\PilketosRekapitulasiController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\LandingPopupController;
use App\Http\Controllers\Admin\PermissionManagementController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SuperAdminController;
use App\Http\Controllers\Admin\SystemUpdateController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\SecurityLoginController;
use App\Http\Controllers\Auth\SsoLoginController;
use App\Http\Controllers\BK\BKPembinaanTerlambatController;
use App\Http\Controllers\BK\DashboardController as BKDashboardController;
use App\Http\Controllers\BK\MonitoringController as BKMonitoringController;
use App\Http\Controllers\Dispensasi\PengajuanDispensasiController;
use App\Http\Controllers\Erapor\AssignmentController as EraporAssignmentController;
use App\Http\Controllers\Erapor\ConfigurationController as EraporConfigurationController;
use App\Http\Controllers\Erapor\LandingController as EraporLandingController;
use App\Http\Controllers\Erapor\ReferenceController as EraporReferenceController;
use App\Http\Controllers\GuruKelas\DashboardController as GuruKelasDashboardController;
use App\Http\Controllers\GuruKelas\CbtHasilUjianController as GuruKelasCbtHasilUjianController;
use App\Http\Controllers\GuruKelas\EffectiveWeekAnalysisController;
use App\Http\Controllers\GuruKelas\LessonPlanController;
use App\Http\Controllers\GuruKelas\PersetujuanIzinKeluarController;
use App\Http\Controllers\GuruKelas\TeachingModuleController;
use App\Http\Controllers\GuruKelas\VerifikasiTerlambatController as GuruKelasVerifikasiTerlambatController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\Kesiswaan\AnalisaKeterlambatanController;
use App\Http\Controllers\Kesiswaan\DashboardController;
use App\Http\Controllers\Kesiswaan\LegerNilaiController;
use App\Http\Controllers\Kesiswaan\MonitoringIzinController;
use App\Http\Controllers\Kesiswaan\PersetujuanDispensasiController;
use App\Http\Controllers\Kesiswaan\UjianSemesterController;
use App\Http\Controllers\Kurikulum\AnalisaKurikulumController;
use App\Http\Controllers\Kurikulum\CbtHasilUjianController as KurikulumCbtHasilUjianController;
use App\Http\Controllers\Kurikulum\DashboardController as KurikulumDashboardController;
use App\Http\Controllers\Kurikulum\DistribusiMapelController;
use App\Http\Controllers\Kurikulum\EraporLegerController;
use App\Http\Controllers\Kurikulum\JadwalPelajaranController;
use App\Http\Controllers\Kurikulum\JamPelajaranController;
use App\Http\Controllers\Kurikulum\MasterGuruController;
use App\Http\Controllers\Kurikulum\MataPelajaranController;
use App\Http\Controllers\Kurikulum\PengumumanKelulusanController as KurikulumPengumumanKelulusanController;
use App\Http\Controllers\MasterData\AlumniController;
use App\Http\Controllers\MasterData\ClassPromotionController;
use App\Http\Controllers\MasterData\DapodikSiswaController;
use App\Http\Controllers\MasterData\MasterSiswaController;
use App\Http\Controllers\MasterData\RombelController;
use App\Http\Controllers\MasterData\StudentRegistrationController;
use App\Http\Controllers\MasterData\TahunPelajaranController;
use App\Http\Controllers\Operator\DapodikManagementController;
use App\Http\Controllers\Operator\DashboardController as OperatorDashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\Piket\DashboardController as PiketDashboardController;
use App\Http\Controllers\Piket\MonitoringController as PiketMonitoringController;
use App\Http\Controllers\Piket\PenangananTerlambatController;
use App\Http\Controllers\Piket\PersetujuanIzinKeluarController as PiketPersetujuanIzinKeluarController;
use App\Http\Controllers\Piket\VerifikasiTerlambatController;
use App\Http\Controllers\Prakerin\IndustriController;
use App\Http\Controllers\Prakerin\JurnalSiswaController;
use App\Http\Controllers\Prakerin\MonitoringPembimbingController;
use App\Http\Controllers\Prakerin\PenempatanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicStudentRegistrationController;
use App\Http\Controllers\PublicVerifikasiController;
use App\Http\Controllers\SDM\AbsensiMonitoringController;
use App\Http\Controllers\SDM\AbsensiSettingController;
use App\Http\Controllers\SDM\NdeReferensiController;
use App\Http\Controllers\Security\GateTerminalController;
use App\Http\Controllers\Security\PendataanTerlambatController;
use App\Http\Controllers\Security\VerifikasiController as SecurityVerifikasiController;
use App\Http\Controllers\Shared\AbsensiSayaController;
use App\Http\Controllers\Shared\AssetController as SharedAssetController;
use App\Http\Controllers\Shared\CoachingAnalyticsController;
use App\Http\Controllers\Shared\NotaDinasController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\IzinMeninggalkanKelasController;
use App\Http\Controllers\Siswa\PengumumanKelulusanController as SiswaPengumumanKelulusanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VerifikasiController;
use App\Http\Controllers\WaliKelas\DashboardController as WaliKelasDashboardController;
use App\Http\Controllers\WaliKelas\PerizinanController as WaliKelasPerizinanController;
use App\Http\Controllers\WaliKelas\PilketosMonitoringController as WaliKelasPilketosMonitoringController;
use App\Http\Controllers\WaliKelas\StudentMasterBookController;
use App\Http\Controllers\WaliKelas\WaliKelasMentoringController;
use Illuminate\Support\Facades\Route;

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
Route::get('auth/sso/redirect', [SsoLoginController::class, 'redirect'])->name('auth.sso.redirect');
Route::get('auth/sso/callback', [SsoLoginController::class, 'callback'])->name('auth.sso.callback');

Route::domain(config('sso.domain'))->group(function () {
    Route::get('/masuk', [\App\Http\Controllers\Auth\SsoProviderLoginController::class, 'create'])->name('sso.login');
    Route::post('/masuk', [\App\Http\Controllers\Auth\SsoProviderLoginController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('sso.login.store');
    Route::get('/auth/google', [\App\Http\Controllers\Auth\SsoProviderLoginController::class, 'redirectToGoogle'])->name('sso.google.redirect');
    Route::get('/auth/google/callback', [\App\Http\Controllers\Auth\SsoProviderLoginController::class, 'handleGoogleCallback'])->name('sso.google.callback');
    Route::post('/keluar', [\App\Http\Controllers\Auth\SsoProviderLoginController::class, 'destroy'])->name('sso.logout');
});

Route::get('/verifikasi/surat/{uuid}', [VerifikasiController::class, 'show'])->name('verifikasi.surat');
Route::get('/verifikasi/kartu/{nis}', [VerifikasiController::class, 'kartuPelajar'])->name('verifikasi.kartu');

Route::get('/registrasi-siswa-baru', [PublicStudentRegistrationController::class, 'create'])
    ->name('student-registration.create');
Route::post('/registrasi-siswa-baru', [PublicStudentRegistrationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('student-registration.store');
Route::get('/registrasi-siswa-baru/status/{token}', [PublicStudentRegistrationController::class, 'status'])
    ->middleware('throttle:30,1')
    ->name('student-registration.status');

// Legal Pages
Route::get('/privacy', function () {
    return view('pages.legal.privacy');
})->name('privacy');
Route::get('/terms', function () {
    return view('pages.legal.terms');
})->name('terms');
Route::get('/security', function () {
    return view('pages.legal.security');
})->name('security');

// Direct link publik/LAN untuk bahan praktikum repository.
Route::get('/repository/{repositoryFile}/download', \App\Http\Controllers\RepositoryDownloadController::class)
    ->name('repository.download');

// ==================================
//     BATAS ROUTE PUBLIK
// ==================================

// ==================================================
//      ROUTE UNTUK HALAMAN VERIFIKASI PUBLIK
// ==================================================
Route::get('/verifikasi/surat-terlambat/{uuid}', [PublicVerifikasiController::class, 'showSuratTerlambat'])
    ->name('verifikasi.surat-terlambat');

Route::get('/verifikasi/dispensasi/{dispensasi}', [PublicVerifikasiController::class, 'showDispensasi'])
    ->name('verifikasi.dispensasi');

Route::get('/verifikasi/skl/{token}', [PublicVerifikasiController::class, 'showSKL'])
    ->name('verifikasi.skl');

// Route Pengaduan Orang Tua (Publik)
Route::get('/pengaduan', [PengaduanController::class, 'create'])->name('pengaduan.create');
Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');

// Smart TV Jadwal Pelajaran (Publik — tanpa login)
Route::get('/tv/jadwal', [\App\Http\Controllers\Public\SmartTvJadwalController::class, 'index'])->name('tv.jadwal');
Route::get('/tv/jadwal/status', [\App\Http\Controllers\Public\SmartTvJadwalController::class, 'status'])->name('tv.jadwal.status');

// DigiReligi — Platform Al-Qur'an Digital & Jadwal Sholat (Publik)
Route::get('/digireligi', [\App\Http\Controllers\Public\DigiReligiController::class, 'index'])->name('digireligi');

Route::get('/galeri-photo', [\App\Http\Controllers\Public\GalleryPhotoController::class, 'index'])->name('gallery-photo.index');
Route::get('/galeri-photo/{photo}/download', [\App\Http\Controllers\Public\GalleryPhotoController::class, 'download'])->name('gallery-photo.download');
Route::middleware(['auth', 'role:Guru Kelas|Operator|Super Admin|Siswa|Guru Piket'])->group(function () {
    Route::post('/galeri-photo', [\App\Http\Controllers\Public\GalleryPhotoController::class, 'store'])->name('gallery-photo.store');
    Route::post('/galeri-photo/{photo}/love', [\App\Http\Controllers\Public\GalleryPhotoController::class, 'toggleLove'])->name('gallery-photo.love');
    Route::post('/galeri-photo/{photo}/comments', [\App\Http\Controllers\Public\GalleryPhotoController::class, 'storeComment'])->name('gallery-photo.comments.store');
    Route::delete('/galeri-photo/comments/{comment}', [\App\Http\Controllers\Public\GalleryPhotoController::class, 'destroyComment'])->name('gallery-photo.comments.destroy');
    Route::delete('/galeri-photo/{photo}', [\App\Http\Controllers\Public\GalleryPhotoController::class, 'destroy'])->name('gallery-photo.destroy');
});

// Forum Stella (landing publik, forum untuk seluruh pengguna yang login)
Route::get('/forum-stella', [App\Http\Controllers\ForumStellaController::class, 'index'])->name('forum-stella.index');
Route::get('/forum-stella/masuk', [App\Http\Controllers\ForumStellaController::class, 'enter'])->name('forum-stella.enter');
Route::post('/forum-stella/posts', [App\Http\Controllers\ForumStellaController::class, 'store'])
    ->middleware('auth')
    ->name('forum-stella.posts.store');

// NOTTED Social Media Routes
Route::get('/notted', [App\Http\Controllers\NottedController::class, 'index'])->name('notted.landing');

Route::middleware(['auth'])->prefix('notted')->name('notted.')->group(function () {
    Route::get('/app', [App\Http\Controllers\NottedController::class, 'app'])->name('app');
    Route::post('/posts', [App\Http\Controllers\NottedController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}', [App\Http\Controllers\NottedController::class, 'show'])->name('posts.show');
    Route::post('/posts/{post}/comment', [App\Http\Controllers\NottedController::class, 'storeComment'])->name('posts.comment');
    Route::post('/toggle-like', [App\Http\Controllers\NottedController::class, 'toggleLike'])->name('toggle-like');
    Route::get('/profile/{user?}', [App\Http\Controllers\NottedController::class, 'profile'])->name('profile');
    Route::get('/games', [App\Http\Controllers\NottedController::class, 'games'])->name('games');
    Route::get('/typing-test', [App\Http\Controllers\NottedController::class, 'typingTest'])->name('typing-test');
    Route::post('/typing-test', [App\Http\Controllers\NottedController::class, 'storeTypingResult'])->name('typing-test.store');
    Route::get('/snake-ladder', [App\Http\Controllers\NottedController::class, 'snakeLadder'])->name('snake-ladder');
    Route::get('/uno', [App\Http\Controllers\NottedController::class, 'uno'])->name('uno');
    Route::get('/uno/rooms', [App\Http\Controllers\NottedUnoController::class, 'rooms'])->name('uno.rooms');
    Route::post('/uno/rooms', [App\Http\Controllers\NottedUnoController::class, 'create'])->name('uno.rooms.create');
    Route::post('/uno/rooms/{room}/join', [App\Http\Controllers\NottedUnoController::class, 'join'])->name('uno.rooms.join');
    Route::get('/uno/rooms/{room}/state', [App\Http\Controllers\NottedUnoController::class, 'state'])->name('uno.rooms.state');
    Route::post('/uno/rooms/{room}/action', [App\Http\Controllers\NottedUnoController::class, 'action'])->name('uno.rooms.action');
    Route::get('/scrabble', [App\Http\Controllers\NottedController::class, 'scrabble'])->name('scrabble');
    Route::get('/scrabble/rooms', [App\Http\Controllers\NottedScrabbleController::class, 'rooms'])->name('scrabble.rooms');
    Route::post('/scrabble/rooms', [App\Http\Controllers\NottedScrabbleController::class, 'create'])->name('scrabble.rooms.create');
    Route::post('/scrabble/rooms/{room}/join', [App\Http\Controllers\NottedScrabbleController::class, 'join'])->name('scrabble.rooms.join');
    Route::get('/scrabble/rooms/{room}/state', [App\Http\Controllers\NottedScrabbleController::class, 'state'])->name('scrabble.rooms.state');
    Route::post('/scrabble/rooms/{room}/action', [App\Http\Controllers\NottedScrabbleController::class, 'action'])->name('scrabble.rooms.action');

    // Reels Routes
    Route::get('/reels', [App\Http\Controllers\NottedController::class, 'reels'])->name('reels');
    Route::post('/reels', [App\Http\Controllers\NottedController::class, 'storeReel'])->name('reels.store');
    Route::get('/reels/{reel}', [App\Http\Controllers\NottedController::class, 'showReel'])->name('reels.show');
    Route::post('/reels/{reel}/comment', [App\Http\Controllers\NottedController::class, 'storeReelComment'])->name('reels.comment');
    Route::post('/reels/{reel}/repost', [App\Http\Controllers\NottedController::class, 'repostReel'])->name('reels.repost');

    // Millionaire Game Routes
    Route::get('/millionaire', [App\Http\Controllers\MillionaireGameController::class, 'index'])->name('millionaire.index');
    Route::get('/millionaire/play/{set}', [App\Http\Controllers\MillionaireGameController::class, 'play'])->name('millionaire.play');
    Route::get('/millionaire/questions/{set}', [App\Http\Controllers\MillionaireGameController::class, 'getQuestions'])->name('millionaire.questions');

    // Management (Guru Kelas only)
    Route::middleware(['role:Guru Kelas'])->prefix('millionaire/manage')->name('millionaire.manage.')->group(function () {
        Route::get('/', [App\Http\Controllers\MillionaireGameController::class, 'manage'])->name('index');
        Route::post('/set', [App\Http\Controllers\MillionaireGameController::class, 'storeSet'])->name('set.store');
        Route::put('/set/{set}', [App\Http\Controllers\MillionaireGameController::class, 'updateSet'])->name('set.update');
        Route::delete('/set/{set}', [App\Http\Controllers\MillionaireGameController::class, 'destroySet'])->name('set.destroy');
        Route::post('/question', [App\Http\Controllers\MillionaireGameController::class, 'storeQuestion'])->name('question.store');
        Route::put('/question/{question}', [App\Http\Controllers\MillionaireGameController::class, 'updateQuestion'])->name('question.update');
        Route::delete('/question/{question}', [App\Http\Controllers\MillionaireGameController::class, 'destroyQuestion'])->name('question.destroy');
    });
});

Route::get('/', [\App\Http\Controllers\Public\LandingPageController::class, 'index'])->name('welcome');

// Public Student Showcase Directory
Route::prefix('showcase')->name('public.showcase.')->group(function () {
    Route::get('/', [\App\Http\Controllers\PublicShowcaseController::class, 'index'])->name('index');
    Route::get('/{id}', [\App\Http\Controllers\PublicShowcaseController::class, 'show'])->name('show');
});

// Dynamic XML Sitemap for Google Search Indexing
Route::get('/sitemap.xml', [\App\Http\Controllers\Public\SitemapController::class, 'index'])->name('sitemap');

// Public Teacher & Employee Directory & Portfolio (SEO Optimized)
Route::prefix('pegawai')->name('pegawai.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Public\PublicTeacherDirectoryController::class, 'index'])->name('index');
    Route::get('/{slug}', [\App\Http\Controllers\Public\PublicTeacherDirectoryController::class, 'show'])->name('show');
});
// Teacher & Pegawai Portfolio Self-Service Direct Routes
Route::middleware('auth')->group(function () {
    Route::get('/teacher/portfolio', [\App\Http\Controllers\Teacher\TeacherPortfolioManagementController::class, 'edit'])->name('teacher.portfolio');
    Route::get('/pegawai/kelola-profil', [\App\Http\Controllers\Teacher\TeacherPortfolioManagementController::class, 'edit'])->name('pegawai.portfolio');
    Route::get('/guru/portfolio', [\App\Http\Controllers\Teacher\TeacherPortfolioManagementController::class, 'edit']);
});

// English URL Aliases for Employee Directory
Route::get('/employee', fn () => redirect()->route('pegawai.index', request()->query()));
Route::get('/employees', fn () => redirect()->route('pegawai.index', request()->query()));
Route::get('/employee/{slug}', fn ($slug) => redirect()->route('pegawai.show', $slug));

// ============================================================
// OSIS & PEMILIHAN KETUA OSIS (PILKETOS) - PUBLIC ROUTES
// ============================================================
Route::prefix('osis')->group(function () {
    Route::get('/', [OsisPublicController::class, 'index'])->name('public.osis.index');
    Route::get('/live-count', [OsisPublicController::class, 'liveCount'])->name('public.osis.live-count');
    Route::get('/live-count-alias', [OsisPublicController::class, 'liveCount'])->name('osis.live-count');
    Route::get('/api/live-count-data', [OsisPublicController::class, 'liveCountData'])->name('api.osis.live-count-data');

    // Bilik Suara E-Voting (Barcode Scanner Access - Wajib Registrasi PC)
    Route::get('/bilik-suara', [PilketosBoothController::class, 'index'])->name('pilketos.booth');
    Route::post('/bilik-suara/register', [PilketosBoothController::class, 'registerDevice'])->name('pilketos.booth.register');
    Route::post('/bilik-suara/scan', [PilketosBoothController::class, 'scanBarcode'])->name('pilketos.booth.scan');
    Route::post('/bilik-suara/submit', [PilketosBoothController::class, 'submitBallot'])->name('pilketos.booth.submit');
    Route::post('/bilik-suara/cancel', [PilketosBoothController::class, 'cancelSession'])->name('pilketos.booth.cancel');

    // Bilik Online Mandiri (Untuk Siswa yang Berhalangan Hadir di Sekolah)
    Route::get('/voting-online', [\App\Http\Controllers\Public\PilketosOnlineVotingController::class, 'index'])->name('pilketos.online');
    Route::post('/voting-online/verify', [\App\Http\Controllers\Public\PilketosOnlineVotingController::class, 'verify'])->name('pilketos.online.verify');
    Route::post('/voting-online/submit', [\App\Http\Controllers\Public\PilketosOnlineVotingController::class, 'submit'])->name('pilketos.online.submit');
});

// Alias singkat /pilketos
Route::get('/pilketos', fn () => redirect()->route('public.osis.index'));
Route::get('/pilketos/live-count', fn () => redirect()->route('public.osis.live-count'));
Route::get('/pilketos/bilik', fn () => redirect()->route('pilketos.booth'));

// ============================================================
// OSIS ADMIN MANAGEMENT (Role: OSIS | Super Admin | Waka Kesiswaan)
// ============================================================
Route::middleware(['auth', 'role:OSIS|Super Admin|Waka Kesiswaan'])->prefix('panel-osis')->name('osis.')->group(function () {
    Route::get('/dashboard', [OsisDashboardController::class, 'index'])->name('dashboard.index');

    // Profil & Pengaturan OSIS
    Route::get('/profil', [OsisProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [OsisProfileController::class, 'update'])->name('profile.update');

    // Pengurus OSIS
    Route::resource('pengurus', OsisPengurusController::class);

    // Agenda OSIS
    Route::resource('agenda', OsisAgendaController::class);

    // Pilketos: Periode & Timeline
    Route::get('/pilketos/periode', [PilketosManagementController::class, 'index'])->name('pilketos.periode.index');
    Route::put('/pilketos/periode/{periode}', [PilketosManagementController::class, 'updatePeriode'])->name('pilketos.periode.update');
    Route::post('/pilketos/periode/{periode}/timeline', [PilketosManagementController::class, 'storeTimeline'])->name('pilketos.timeline.store');
    Route::put('/pilketos/timeline/{timeline}', [PilketosManagementController::class, 'updateTimeline'])->name('pilketos.timeline.update');
    Route::delete('/pilketos/timeline/{timeline}', [PilketosManagementController::class, 'destroyTimeline'])->name('pilketos.timeline.destroy');

    // Pilketos: Kandidat Paslon
    Route::resource('pilketos/kandidat', PilketosKandidatController::class)->names('pilketos.kandidat');

    // Pilketos: DPT & Cetak Barcode
    Route::get('/pilketos/dpt', [PilketosDptController::class, 'index'])->name('pilketos.dpt.index');
    Route::post('/pilketos/dpt/generate', [PilketosDptController::class, 'generateFromSiswa'])->name('pilketos.dpt.generate');
    Route::post('/pilketos/dpt/manual', [PilketosDptController::class, 'storeManual'])->name('pilketos.dpt.store-manual');
    Route::post('/pilketos/dpt/optimize-tokens', [PilketosDptController::class, 'optimizeTokens'])->name('pilketos.dpt.optimize-tokens');
    Route::get('/pilketos/dpt/print-cards', [PilketosDptController::class, 'printCards'])->name('pilketos.dpt.print-cards');
    Route::get('/pilketos/dpt/print', [PilketosDptController::class, 'printCards'])->name('pilketos.dpt.print');
    Route::get('/pilketos/dpt/export', [PilketosDptController::class, 'exportExcel'])->name('pilketos.dpt.export');
    Route::patch('/pilketos/dpt/{dpt}/reset', [PilketosDptController::class, 'resetStatus'])->name('pilketos.dpt.reset');
    Route::delete('/pilketos/dpt/{dpt}', [PilketosDptController::class, 'destroy'])->name('pilketos.dpt.destroy');

    // Pilketos: Rekapitulasi & Berita Acara
    Route::get('/pilketos/rekapitulasi', [PilketosRekapitulasiController::class, 'index'])->name('pilketos.rekapitulasi.index');
    Route::get('/pilketos/rekapitulasi/print', [PilketosRekapitulasiController::class, 'printBeritaAcara'])->name('pilketos.rekapitulasi.print');
    Route::get('/pilketos/rekapitulasi/berita-acara', [PilketosRekapitulasiController::class, 'printBeritaAcara'])->name('pilketos.rekapitulasi.berita-acara');
    Route::get('/pilketos/rekapitulasi/export', [PilketosRekapitulasiController::class, 'exportExcel'])->name('pilketos.rekapitulasi.export');
    Route::post('/pilketos/rekapitulasi/reset-votes', [PilketosRekapitulasiController::class, 'resetVotes'])->name('pilketos.rekapitulasi.reset-votes');
    Route::post('/pilketos/rekapitulasi/reset', [PilketosRekapitulasiController::class, 'resetVotes'])->name('pilketos.rekapitulasi.reset');

    // Pilketos: Manajemen Bilik Suara & Akses PC
    Route::get('/pilketos/bilik', [\App\Http\Controllers\Osis\PilketosBilikController::class, 'index'])->name('pilketos.bilik.index');
    Route::post('/pilketos/bilik', [\App\Http\Controllers\Osis\PilketosBilikController::class, 'store'])->name('pilketos.bilik.store');
    Route::post('/pilketos/bilik/generate-batch', [\App\Http\Controllers\Osis\PilketosBilikController::class, 'generateBatch'])->name('pilketos.bilik.generate-batch');
    Route::patch('/pilketos/bilik/{bilik}/revoke', [\App\Http\Controllers\Osis\PilketosBilikController::class, 'revoke'])->name('pilketos.bilik.revoke');
    Route::patch('/pilketos/bilik/{bilik}/activate', [\App\Http\Controllers\Osis\PilketosBilikController::class, 'activate'])->name('pilketos.bilik.activate');
    Route::patch('/pilketos/bilik/{bilik}/reset-device', [\App\Http\Controllers\Osis\PilketosBilikController::class, 'resetDevice'])->name('pilketos.bilik.reset-device');
    Route::delete('/pilketos/bilik/{bilik}', [\App\Http\Controllers\Osis\PilketosBilikController::class, 'destroy'])->name('pilketos.bilik.destroy');
    Route::patch('/pilketos/bilik/online/toggle', [\App\Http\Controllers\Osis\PilketosBilikController::class, 'toggleOnlineVoting'])->name('pilketos.bilik.online.toggle');
    Route::post('/pilketos/bilik/online/regenerate', [\App\Http\Controllers\Osis\PilketosBilikController::class, 'regenerateOnlineCode'])->name('pilketos.bilik.online.regenerate');
    Route::get('/pilketos/bilik/online/unvoted-pdf', [\App\Http\Controllers\Osis\PilketosBilikController::class, 'downloadUnvotedPdf'])->name('pilketos.bilik.online.unvoted-pdf');
});
// Happiness Meter (Public API)
Route::prefix('api/happiness')->name('happiness.')->group(function () {
    Route::post('/check', [App\Http\Controllers\HappinessMetricController::class, 'checkStatus'])->name('check');
    Route::post('/store', [App\Http\Controllers\HappinessMetricController::class, 'store'])->name('store');
    Route::get('/stats', [App\Http\Controllers\HappinessMetricController::class, 'getStats'])->name('stats');
});

// Berita API (Public)
Route::get('/api/berita/latest', [BeritaController::class, 'latestApi'])->name('api.berita.latest');

// Documentation Routes (Public)
Route::group(['prefix' => 'panduan', 'as' => 'docs.'], function () {
    Route::get('/', [App\Http\Controllers\DocumentationController::class, 'index'])->name('index');
    Route::get('/guru-piket', [App\Http\Controllers\DocumentationController::class, 'piket'])->name('piket');
});

Route::get('/dashboard', function () {
    $routeName = \App\Support\DashboardRedirector::routeNameForUser(auth()->user());

    if ($routeName) {
        return redirect()->route($routeName);
    }

    return redirect()->route('profile.edit')
        ->with('error', 'Dashboard untuk role aktif belum tersedia. Silakan lengkapi profil atau hubungi admin.');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:Waka Kesiswaan|Super Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('roles', RoleController::class)->middleware('permission:view roles')->except(['create', 'edit', 'show']);
});

Route::middleware(['auth', 'verified'])->group(function () {
    // ... route dashboard dan profile dari Breeze

    Route::get('/e-rapor', EraporLandingController::class)
        ->middleware('permission:view erapor')
        ->name('erapor.index');

    Route::middleware('permission:configure erapor')
        ->prefix('e-rapor')
        ->name('erapor.')
        ->group(function () {
            Route::get('/konfigurasi', [EraporConfigurationController::class, 'index'])
                ->name('configuration.index');
            Route::patch('/konfigurasi/periode', [EraporConfigurationController::class, 'updatePeriod'])
                ->name('configuration.period.update');
            Route::get('/konfigurasi/kurikulum-options', [EraporConfigurationController::class, 'curriculumOptions'])
                ->name('configuration.curriculum-options');
            Route::post('/konfigurasi/kurikulum-rombel', [EraporConfigurationController::class, 'storeRombelCurriculum'])
                ->name('configuration.rombel-curricula.store');
            Route::delete('/konfigurasi/kurikulum-rombel/{rombelCurriculum}', [EraporConfigurationController::class, 'destroyRombelCurriculum'])
                ->name('configuration.rombel-curricula.destroy');
            Route::get('/referensi', [EraporReferenceController::class, 'index'])
                ->name('references.index');
            Route::get('/referensi/mapel-options', [EraporReferenceController::class, 'subjectOptions'])
                ->name('references.subject-options');
            Route::post('/referensi/pemetaan', [EraporReferenceController::class, 'storeMapping'])
                ->name('mappings.store');
            Route::delete('/referensi/pemetaan/{mapping}', [EraporReferenceController::class, 'destroyMapping'])
                ->name('mappings.destroy');
            Route::get('/penugasan', [EraporAssignmentController::class, 'index'])
                ->name('assignments.index');
            Route::post('/penugasan/sinkronisasi', [EraporAssignmentController::class, 'sync'])
                ->name('assignments.sync');
            Route::patch('/penugasan/{assignment}', [EraporAssignmentController::class, 'update'])
                ->name('assignments.update');
        });

    // Penyimpanan Cloud (Semua Role)
    Route::prefix('cloud-files')->name('cloud-files.')->group(function () {
        Route::get('/', [\App\Http\Controllers\CloudFileController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\CloudFileController::class, 'store'])->name('store');
        Route::get('/google-drive/connect', [\App\Http\Controllers\CloudGoogleDriveController::class, 'connect'])->name('google-drive.connect');
        Route::get('/google-drive/callback', [\App\Http\Controllers\CloudGoogleDriveController::class, 'callback'])->name('google-drive.callback');
        Route::delete('/google-drive/disconnect', [\App\Http\Controllers\CloudGoogleDriveController::class, 'disconnect'])->name('google-drive.disconnect');
        Route::post('/google-drive/{fileId}/share', [\App\Http\Controllers\CloudGoogleDriveController::class, 'share'])->name('google-drive.share');
        Route::get('/google-drive/{fileId}/download', [\App\Http\Controllers\CloudGoogleDriveController::class, 'download'])->name('google-drive.download');
        Route::delete('/google-drive/{fileId}', [\App\Http\Controllers\CloudGoogleDriveController::class, 'destroy'])->name('google-drive.destroy');
        Route::get('/{cloudFile}/download', [\App\Http\Controllers\CloudFileController::class, 'download'])->name('download');
        Route::delete('/{cloudFile}', [\App\Http\Controllers\CloudFileController::class, 'destroy'])->name('destroy');
    });

    // Shortener URL (Semua Role)
    Route::prefix('shortener')->name('shortener.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ShortUrlController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\ShortUrlController::class, 'store'])->name('store');
        Route::delete('/{shortUrl}', [\App\Http\Controllers\ShortUrlController::class, 'destroy'])->name('destroy');
    });

    // Tes IQ (Semua Role)
    Route::prefix('tes-iq')->name('tes-iq.')->group(function () {
        Route::get('/', [\App\Http\Controllers\IqTestController::class, 'index'])->name('start');
        Route::get('/pertanyaan', [\App\Http\Controllers\IqTestController::class, 'test'])->name('test');
        Route::post('/submit', [\App\Http\Controllers\IqTestController::class, 'submit'])->name('submit');
        Route::get('/hasil/{result}', [\App\Http\Controllers\IqTestController::class, 'result'])->name('result');
        Route::get('/sertifikat/{result}', [\App\Http\Controllers\IqTestController::class, 'downloadCertificate'])->name('certificate');
    });

    // Absensi Saya (Semua Role)
    Route::prefix('absensi-saya')->name('absensi-saya.')->group(function () {
        Route::get('/', [AbsensiSayaController::class, 'index'])->name('index');
        Route::post('/checkin', [AbsensiSayaController::class, 'checkin'])->name('checkin');
        Route::post('/checkout', [AbsensiSayaController::class, 'checkout'])->name('checkout');
    });

    // Nota Dinas Elektronik
    Route::prefix('nde')->name('shared.nde.')->group(function () {
        Route::get('/', [NotaDinasController::class, 'index'])->name('index');
        Route::get('/create', [NotaDinasController::class, 'create'])->name('create');
        Route::post('/', [NotaDinasController::class, 'store'])->name('store');
        Route::get('/{id}', [NotaDinasController::class, 'show'])->name('show');
        Route::get('/{id}/download', [NotaDinasController::class, 'download'])->name('download');
    });

    // Grup untuk route yang memerlukan peran Waka Kesiswaan atau Super Admin
    Route::middleware(['role:Waka Kesiswaan|Super Admin'])->group(function () {
        Route::get('users/export-excel', [UserController::class, 'exportExcel'])->name('users.export-excel');
        Route::get('users/export-pdf', [UserController::class, 'exportPdf'])->name('users.export-pdf');
        Route::resource('users', UserController::class)->middleware('permission:view users');
    });

    // Route untuk Perizinan
    Route::get('/izin', [IzinController::class, 'index'])->name('izin.index');
    Route::post('/izin', [IzinController::class, 'store'])->name('izin.store');
    Route::get('/izin/{perizinan}/dokumen', [IzinController::class, 'showDokumen'])->name('izin.dokumen');
    Route::put('/izin/{perizinan}', [IzinController::class, 'update'])->name('izin.update');
    Route::delete('/izin/{perizinan}', [IzinController::class, 'destroy'])->name('izin.destroy');

    // Buku Induk Siswa Terpadu (Waka Kesiswaan, Guru BK, Wali Kelas, Super Admin)
    Route::middleware(['role:Super Admin|Waka Kesiswaan|Guru BK|Wali Kelas'])
        ->prefix('buku-induk')
        ->name('buku-induk.')
        ->group(function () {
            Route::get('/', [StudentMasterBookController::class, 'index'])->name('index');
            Route::post('/kelas/{rombel}/sync-sisfo', [StudentMasterBookController::class, 'syncClassFromSisfo'])->name('sync-class');
            Route::get('/kelas/{rombel}/cetak', [StudentMasterBookController::class, 'printClass'])->name('print-class');
            Route::get('/{student}/edit', [StudentMasterBookController::class, 'edit'])->name('edit');
            Route::put('/{student}/identitas', [StudentMasterBookController::class, 'updateIdentity'])->name('update-identity');
            Route::put('/{student}', [StudentMasterBookController::class, 'update'])->name('update');
            Route::post('/{student}/sync-sisfo', [StudentMasterBookController::class, 'syncFromSisfo'])->name('sync-sisfo');
            Route::post('/{student}/semester', [StudentMasterBookController::class, 'storePeriod'])->name('periods.store');
            Route::delete('/{student}/semester/{period}', [StudentMasterBookController::class, 'destroyPeriod'])->name('periods.destroy');
            Route::post('/{student}/lampiran', [StudentMasterBookController::class, 'storeAttachment'])->name('attachments.store');
            Route::get('/{student}/lampiran/{attachment}', [StudentMasterBookController::class, 'downloadAttachment'])->name('attachments.download');
            Route::delete('/{student}/lampiran/{attachment}', [StudentMasterBookController::class, 'destroyAttachment'])->name('attachments.destroy');
            Route::get('/{student}/cetak', [StudentMasterBookController::class, 'printStudent'])->name('print-student');
        });

    // Grup Route untuk Wali Kelas
    Route::middleware(['role:Wali Kelas', 'permission:view wali kelas dashboard'])->prefix('wali-kelas')->name('wali-kelas.')->group(function () {
        Route::get('/dashboard', [WaliKelasDashboardController::class, 'index'])->name('dashboard.index');
        Route::prefix('buku-induk')->name('buku-induk.')->group(function () {
            Route::get('/', [StudentMasterBookController::class, 'index'])->name('index');
            Route::post('/kelas/{rombel}/sync-sisfo', [StudentMasterBookController::class, 'syncClassFromSisfo'])->name('sync-class');
            Route::get('/kelas/{rombel}/cetak', [StudentMasterBookController::class, 'printClass'])->name('print-class');
            Route::get('/{student}/edit', [StudentMasterBookController::class, 'edit'])->name('edit');
            Route::put('/{student}/identitas', [StudentMasterBookController::class, 'updateIdentity'])->name('update-identity');
            Route::put('/{student}', [StudentMasterBookController::class, 'update'])->name('update');
            Route::post('/{student}/sync-sisfo', [StudentMasterBookController::class, 'syncFromSisfo'])->name('sync-sisfo');
            Route::post('/{student}/semester', [StudentMasterBookController::class, 'storePeriod'])->name('periods.store');
            Route::delete('/{student}/semester/{period}', [StudentMasterBookController::class, 'destroyPeriod'])->name('periods.destroy');
            Route::post('/{student}/lampiran', [StudentMasterBookController::class, 'storeAttachment'])->name('attachments.store');
            Route::get('/{student}/lampiran/{attachment}', [StudentMasterBookController::class, 'downloadAttachment'])->name('attachments.download');
            Route::delete('/{student}/lampiran/{attachment}', [StudentMasterBookController::class, 'destroyAttachment'])->name('attachments.destroy');
            Route::get('/{student}/cetak', [StudentMasterBookController::class, 'printStudent'])->name('print-student');
        });
        Route::get('/perizinan', [WaliKelasPerizinanController::class, 'index'])->middleware('permission:manage perizinan wali kelas')->name('perizinan.index');
        Route::patch('/perizinan/{perizinan}/approve', [WaliKelasPerizinanController::class, 'approve'])->middleware('permission:manage perizinan wali kelas')->name('perizinan.approve');
        Route::patch('/perizinan/{perizinan}/reject', [WaliKelasPerizinanController::class, 'reject'])->middleware('permission:manage perizinan wali kelas')->name('perizinan.reject');
        Route::post('/keterlambatan/{keterlambatan}/mentoring', [WaliKelasMentoringController::class, 'store'])->middleware('permission:manage mentoring wali kelas')->name('keterlambatan.mentoring');

        // Monitoring & Broadcast Pilketos Kelas Binaan
        Route::get('/pilketos', [WaliKelasPilketosMonitoringController::class, 'index'])->name('pilketos.index');
        Route::get('/pilketos/unvoted-pdf', [WaliKelasPilketosMonitoringController::class, 'downloadUnvotedPdf'])->name('pilketos.unvoted-pdf');
    });

    // Route bersama untuk coaching & analisa (Wali Kelas, BK, Waka Kesiswaan)
    Route::middleware(['auth', 'permission:view coaching analytics'])->group(function () {
        Route::get('/coaching-analytics', [CoachingAnalyticsController::class, 'index'])->name('coaching-analytics.index');
        Route::get('/wali-kelas/keterlambatan/{keterlambatan}/coaching-pdf', [WaliKelasMentoringController::class, 'downloadCoaching'])->name('wali-kelas.keterlambatan.coaching-pdf');
        Route::get('/bk/keterlambatan/{keterlambatan}/coaching-pdf', [BKPembinaanTerlambatController::class, 'downloadCoaching'])->name('bk.keterlambatan.coaching-pdf');
    });

    // Grup untuk Data Master, bisa diakses oleh Waka Kesiswaan/Operator
    Route::middleware(['role:Waka Kesiswaan|Operator|Super Admin'])->prefix('master-data')->name('master-data.')->group(function () {
        Route::resource('kelas', KelasController::class)->middleware('permission:manage kelas');

        Route::post('siswa/generate-akun-masal', [MasterSiswaController::class, 'generateAkunMasal'])->name('siswa.generate-akun-masal'); // <-- Route Generate Masal
        Route::post('siswa/{master_siswa}/generate-akun', [MasterSiswaController::class, 'generateAkun'])->name('siswa.generate-akun');
        Route::post('siswa/{master_siswa}/reset-password', [MasterSiswaController::class, 'resetPassword'])->name('siswa.reset-password'); // <-- Route Reset Password
        Route::patch('siswa/{id}/restore', [MasterSiswaController::class, 'restore'])->name('siswa.restore');
        Route::resource('siswa', MasterSiswaController::class)->middleware('permission:manage siswa');

        // Dapodik Siswa Routes
        Route::get('siswa/{siswa}/dapodik', [DapodikSiswaController::class, 'show'])->name('siswa.dapodik.show');
        Route::get('siswa/{siswa}/dapodik/edit', [DapodikSiswaController::class, 'edit'])->name('siswa.dapodik.edit');
        Route::put('siswa/{siswa}/dapodik', [DapodikSiswaController::class, 'update'])->name('siswa.dapodik.update');

        Route::post('rombel/{rombel}/add-siswa', [RombelController::class, 'addSiswa'])->name('rombel.add-siswa');
        Route::delete('rombel/{rombel}/remove-siswa/{siswa}', [RombelController::class, 'removeSiswa'])->name('rombel.remove-siswa');
        Route::get('rombel-kenaikan-kelas', [ClassPromotionController::class, 'index'])->name('rombel.promotion.index');
        Route::post('rombel-kenaikan-kelas', [ClassPromotionController::class, 'store'])->name('rombel.promotion.store');
        Route::get('rombel/download-accounts', [RombelController::class, 'downloadAccountsZip'])->name('rombel.download-accounts')->middleware('permission:manage rombel');
        Route::get('rombel/{rombel}/download-account-pdf', [RombelController::class, 'downloadAccountPdf'])->name('rombel.download-account-pdf')->middleware('permission:manage rombel');
        Route::resource('rombel', RombelController::class)->middleware('permission:manage rombel');
        Route::post('/siswa/import', [MasterSiswaController::class, 'import'])->name('siswa.import');

        Route::middleware('role:Waka Kesiswaan|Operator')->group(function () {
            Route::get('alumni', [AlumniController::class, 'index'])->name('alumni.index');
            Route::put('alumni/{alumnus}', [AlumniController::class, 'update'])->name('alumni.update');
            Route::patch('alumni/{alumnus}/reactivate', [AlumniController::class, 'reactivate'])->name('alumni.reactivate');

            Route::get('registrasi-siswa-baru', [StudentRegistrationController::class, 'index'])->name('student-registration.index');
            Route::get('registrasi-siswa-baru/sekolah-asal', [StudentRegistrationController::class, 'schoolOrigins'])->name('student-registration.school-origins');
            Route::post('registrasi-siswa-baru/sekolah-asal/update', [StudentRegistrationController::class, 'updateSchoolOrigin'])->name('student-registration.update-school-origins');
            Route::post('registrasi-siswa-baru', [StudentRegistrationController::class, 'store'])->name('student-registration.store');
            Route::post('registrasi-siswa-baru/approve-massal', [StudentRegistrationController::class, 'bulkApprove'])->name('student-registration.bulk-approve');
            Route::get('registrasi-siswa-baru/pakta-integritas/{pact}', [StudentRegistrationController::class, 'downloadApprovalPact'])->name('student-registration.pacts.download');
            Route::patch('registrasi-siswa-baru/{registration}/approve', [StudentRegistrationController::class, 'approve'])->name('student-registration.approve');
            Route::patch('registrasi-siswa-baru/{registration}/reject', [StudentRegistrationController::class, 'reject'])->name('student-registration.reject');
            Route::get('registrasi-siswa-baru/dapodik/search', [StudentRegistrationController::class, 'searchDapodik'])->name('student-registration.dapodik.search');
            Route::get('registrasi-siswa-baru/dapodik/bulk-match-preview', [StudentRegistrationController::class, 'bulkMatchPreview'])->name('student-registration.dapodik.bulk-match-preview');
            Route::post('registrasi-siswa-baru/dapodik/bulk-map', [StudentRegistrationController::class, 'bulkMap'])->name('student-registration.dapodik.bulk-map');
            Route::delete('registrasi-siswa-baru/bulk-destroy', [StudentRegistrationController::class, 'bulkDestroy'])->name('student-registration.bulk-destroy');
            Route::delete('registrasi-siswa-baru/{registration}', [StudentRegistrationController::class, 'destroy'])->name('student-registration.destroy');
            Route::post('registrasi-siswa-baru/{registration}/map', [StudentRegistrationController::class, 'map'])->name('student-registration.map');
            Route::get('registrasi-siswa-baru/{registration}/biodata', [StudentRegistrationController::class, 'biodata'])->name('student-registration.biodata');
        });

        // Route Tahun Pelajaran
        Route::resource('tahun-pelajaran', TahunPelajaranController::class)->middleware('permission:manage tahun pelajaran')->except(['create', 'edit', 'show']);
        Route::patch('tahun-pelajaran/{tahunPelajaran}/activate', [TahunPelajaranController::class, 'activate'])->name('tahun-pelajaran.activate');
    });

    // Grup Route untuk Operator
    Route::middleware(['role:Operator', 'permission:view operator dashboard'])->prefix('operator')->name('operator.')->group(function () {
        Route::get('/dashboard', [OperatorDashboardController::class, 'index'])->name('dashboard.index');
        Route::get('/dapodik', [DapodikManagementController::class, 'index'])->middleware('permission:manage dapodik')->name('dapodik.index');
        Route::post('/dapodik/import', [DapodikManagementController::class, 'import'])->middleware('permission:manage dapodik')->name('dapodik.import');
        Route::post('/dapodik/sync', [DapodikManagementController::class, 'sync'])->middleware('permission:manage dapodik')->name('dapodik.sync');
        Route::get('/dapodik/template', [DapodikManagementController::class, 'downloadTemplate'])->middleware('permission:manage dapodik')->name('dapodik.template');

        // Dapodik Submissions Siswa (Operator Approval)
        Route::get('/dapodik/submissions', [\App\Http\Controllers\Operator\DapodikSubmissionController::class, 'index'])->middleware('permission:manage dapodik')->name('dapodik.submissions.index');
        Route::get('/dapodik/submissions/{submission}', [\App\Http\Controllers\Operator\DapodikSubmissionController::class, 'show'])->middleware('permission:manage dapodik')->name('dapodik.submissions.show');
        Route::patch('/dapodik/submissions/{submission}/approve', [\App\Http\Controllers\Operator\DapodikSubmissionController::class, 'approve'])->middleware('permission:manage dapodik')->name('dapodik.submissions.approve');
        Route::patch('/dapodik/submissions/{submission}/reject', [\App\Http\Controllers\Operator\DapodikSubmissionController::class, 'reject'])->middleware('permission:manage dapodik')->name('dapodik.submissions.reject');

        // Dapodik Guru Submissions (Operator Approval only — NOT KAUR SDM)
        Route::prefix('dapodik-guru/submissions')->name('dapodik-guru.submissions.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Operator\DapodikGuruSubmissionController::class, 'index'])->name('index');
            Route::get('/{submission}', [\App\Http\Controllers\Operator\DapodikGuruSubmissionController::class, 'show'])->name('show');
            Route::patch('/{submission}/approve', [\App\Http\Controllers\Operator\DapodikGuruSubmissionController::class, 'approve'])->name('approve');
            Route::patch('/{submission}/reject', [\App\Http\Controllers\Operator\DapodikGuruSubmissionController::class, 'reject'])->name('reject');
        });

        Route::prefix('transkrip')->name('transcript.')->group(function () {
            Route::resource('mapel', \App\Http\Controllers\Operator\TranscriptSubjectController::class)
                ->parameters(['mapel' => 'subject'])
                ->except(['show', 'create', 'edit']);
            Route::get('nomor-ijazah', [\App\Http\Controllers\Operator\TranscriptDiplomaNumberController::class, 'index'])->name('diploma-numbers.index');
            Route::put('nomor-ijazah/{student}', [\App\Http\Controllers\Operator\TranscriptDiplomaNumberController::class, 'update'])->name('diploma-numbers.update');
            Route::delete('nomor-ijazah/{student}', [\App\Http\Controllers\Operator\TranscriptDiplomaNumberController::class, 'destroy'])->name('diploma-numbers.destroy');
            Route::get('nomor-ijazah-template', [\App\Http\Controllers\Operator\TranscriptDiplomaNumberController::class, 'template'])->name('diploma-numbers.template');
            Route::post('nomor-ijazah-import', [\App\Http\Controllers\Operator\TranscriptDiplomaNumberController::class, 'import'])->name('diploma-numbers.import');
            Route::get('nilai', [\App\Http\Controllers\Operator\TranscriptGradeController::class, 'index'])->name('grades.index');
            Route::get('nilai-template', [\App\Http\Controllers\Operator\TranscriptGradeController::class, 'template'])->name('grades.template');
            Route::post('nilai-import', [\App\Http\Controllers\Operator\TranscriptGradeController::class, 'import'])->name('grades.import');
            Route::get('cetak', [\App\Http\Controllers\Operator\TranscriptPrintController::class, 'index'])->name('print.index');
            Route::get('cetak/siswa/{student}', [\App\Http\Controllers\Operator\TranscriptPrintController::class, 'student'])->name('print.student');
            Route::get('cetak/kelas', [\App\Http\Controllers\Operator\TranscriptPrintController::class, 'classroom'])->name('print.classroom');
            Route::get('cetak/kelas/zip', [\App\Http\Controllers\Operator\TranscriptPrintController::class, 'classroomZip'])->name('print.classroom.zip');
            Route::put('cetak-ulang/siswa/{student}/koreksi', [\App\Http\Controllers\Operator\TranscriptReprintCorrectionController::class, 'update'])->name('print.corrections.update');
            Route::get('config', [\App\Http\Controllers\Operator\TranscriptConfigController::class, 'index'])->name('config.index');
            Route::put('config', [\App\Http\Controllers\Operator\TranscriptConfigController::class, 'update'])->name('config.update');
        });

        // Kartu Pelajar
        Route::prefix('kartu-pelajar')->name('kartu-pelajar.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Operator\KartuPelajarController::class, 'index'])->name('index');
            Route::get('/preview/{siswa}', [\App\Http\Controllers\Operator\KartuPelajarController::class, 'preview'])->name('preview');
            Route::get('/download-jpg/{siswa}', [\App\Http\Controllers\Operator\KartuPelajarController::class, 'downloadJpg'])->name('download-jpg');
            Route::get('/cetak/{siswa}', [\App\Http\Controllers\Operator\KartuPelajarController::class, 'cetak'])->name('cetak');
            Route::get('/cetak-kelas', [\App\Http\Controllers\Operator\KartuPelajarController::class, 'cetakKelas'])->name('cetak-kelas');
            Route::get('/export-zip', [\App\Http\Controllers\Operator\KartuPelajarController::class, 'exportZip'])->name('export-zip');
            Route::post('/upload-foto-masal', [\App\Http\Controllers\Operator\KartuPelajarController::class, 'uploadFotoMasal'])->name('upload-foto-masal');
        });
    });

    // Grup Route untuk Kesiswaan
    Route::prefix('kesiswaan')->name('kesiswaan.')->group(function () {
        // Shared routes for Waka Kesiswaan and Guru BK
        Route::middleware(['role:Waka Kesiswaan|Guru BK'])->group(function () {
            Route::post('poin-peraturan/category', [\App\Http\Controllers\Kesiswaan\PoinPeraturanController::class, 'storeCategory'])->middleware('permission:manage poin pelanggaran')->name('poin-peraturan.storeCategory');
            Route::resource('poin-peraturan', \App\Http\Controllers\Kesiswaan\PoinPeraturanController::class)->middleware([
                'index' => 'permission:manage poin pelanggaran',
                'create' => 'permission:manage poin pelanggaran',
                'store' => 'permission:manage poin pelanggaran',
                'edit' => 'permission:manage poin pelanggaran',
                'update' => 'permission:manage poin pelanggaran',
                'destroy' => 'permission:manage poin pelanggaran',
            ]);
            Route::resource('input-pelanggaran', \App\Http\Controllers\Kesiswaan\PelanggaranSiswaController::class)->middleware(['permission:manage poin pelanggaran']);
            Route::resource('input-prestasi', \App\Http\Controllers\Kesiswaan\PrestasiSiswaController::class)->middleware(['permission:manage poin prestasi']);
            Route::resource('input-pemutihan', \App\Http\Controllers\Kesiswaan\PemutihanPoinController::class)->middleware(['permission:manage pemutihan poin']);
            Route::patch('input-pemutihan/{pemutihan}/approve', [\App\Http\Controllers\Kesiswaan\PemutihanPoinController::class, 'approve'])->middleware('permission:manage pemutihan poin')->name('input-pemutihan.approve');
            Route::patch('input-pemutihan/{pemutihan}/reject', [\App\Http\Controllers\Kesiswaan\PemutihanPoinController::class, 'reject'])->middleware('permission:manage pemutihan poin')->name('input-pemutihan.reject');
        });

        // Accessible by all authenticated users (students can print their own)
        Route::get('input-pemutihan/{pemutihan}/print', [\App\Http\Controllers\Kesiswaan\PemutihanPoinController::class, 'printPdf'])->name('input-pemutihan.print');

        // Waka Kesiswaan & Super Admin specific routes
        Route::middleware(['role:Waka Kesiswaan|Super Admin'])->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('permission:view kesiswaan dashboard')->name('dashboard.index');
            Route::get('/monitoring-izin', [MonitoringIzinController::class, 'index'])->middleware('permission:monitoring izin')->name('monitoring-izin.index');
            Route::get('/analisa-keterlambatan', [AnalisaKeterlambatanController::class, 'index'])->middleware('permission:monitoring izin')->name('analisa-keterlambatan.index');
            Route::get('/riwayat-izin-keluar', [MonitoringIzinController::class, 'riwayatIzinKeluar'])->middleware('permission:monitoring izin')->name('riwayat-izin-keluar.index');
            Route::get('/ujian-semester', [UjianSemesterController::class, 'index'])->name('ujian-semester.index');
            Route::post('/ujian-semester', [UjianSemesterController::class, 'store'])->name('ujian-semester.store');
            Route::post('/ujian-semester/{ujianSemester}/mapel', [UjianSemesterController::class, 'storeMapel'])->name('ujian-semester.mapel.store');
            Route::post('/ujian-semester/import', [UjianSemesterController::class, 'import'])->name('ujian-semester.import');
            Route::get('/ujian-semester/export', [UjianSemesterController::class, 'export'])->name('ujian-semester.export');
            Route::get('/ujian-semester/report-pdf', [UjianSemesterController::class, 'reportPdf'])->name('ujian-semester.report-pdf');
            Route::delete('/ujian-semester/{ujianSemester}', [UjianSemesterController::class, 'destroy'])->name('ujian-semester.destroy');
            Route::get('/leger-nilai', [LegerNilaiController::class, 'index'])->name('leger-nilai.index');
            Route::get('/leger-nilai/siswa/{siswa}', [LegerNilaiController::class, 'show'])->name('leger-nilai.show');
            Route::get('/leger-nilai/siswa/{siswa}/export', [LegerNilaiController::class, 'exportStudent'])->name('leger-nilai.siswa.export');
            Route::get('/leger-nilai/siswa/{siswa}/pdf', [LegerNilaiController::class, 'studentPdf'])->name('leger-nilai.siswa.pdf');

            // Route untuk Persetujuan Dispensasi
            Route::get('/persetujuan-dispensasi', [PersetujuanDispensasiController::class, 'index'])->middleware('permission:manage dispensasi')->name('persetujuan-dispensasi.index');
            Route::get('/persetujuan-dispensasi/{dispensasi}', [PersetujuanDispensasiController::class, 'show'])->middleware('permission:manage dispensasi')->name('persetujuan-dispensasi.show');
            Route::patch('/persetujuan-dispensasi/{dispensasi}/approve', [PersetujuanDispensasiController::class, 'approve'])->middleware('permission:manage dispensasi')->name('persetujuan-dispensasi.approve');
            Route::patch('/persetujuan-dispensasi/{dispensasi}/reject', [PersetujuanDispensasiController::class, 'reject'])->middleware('permission:manage dispensasi')->name('persetujuan-dispensasi.reject');
            Route::get('/persetujuan-dispensasi/{dispensasi}/print', [PersetujuanDispensasiController::class, 'printPdf'])->middleware('permission:manage dispensasi')->name('persetujuan-dispensasi.print');

            // Route Pengaduan untuk Admin Kesiswaan
            Route::get('/pengaduan', [PengaduanController::class, 'index'])->middleware('permission:manage panggilan ortu')->name('pengaduan.index');
            Route::patch('/pengaduan/{pengaduan}/status', [PengaduanController::class, 'updateStatus'])->middleware('permission:manage panggilan ortu')->name('pengaduan.update-status');

            // Route Panggilan Orang Tua (Approval & Management)
            Route::get('panggilan-ortu', [\App\Http\Controllers\Kesiswaan\PanggilanOrangTuaController::class, 'index'])->middleware('permission:manage panggilan ortu')->name('panggilan-ortu.index');
            Route::post('panggilan-ortu', [\App\Http\Controllers\Kesiswaan\PanggilanOrangTuaController::class, 'store'])->middleware('permission:manage panggilan ortu')->name('panggilan-ortu.store');
            Route::patch('panggilan-ortu/{panggilan}/status', [\App\Http\Controllers\Kesiswaan\PanggilanOrangTuaController::class, 'updateStatus'])->middleware('permission:manage panggilan ortu')->name('panggilan-ortu.update-status');
            Route::patch('panggilan-ortu/{panggilan}/approve', [\App\Http\Controllers\Kesiswaan\PanggilanOrangTuaController::class, 'approve'])->middleware('permission:manage panggilan ortu')->name('panggilan-ortu.approve');
            Route::patch('panggilan-ortu/{panggilan}/reject', [\App\Http\Controllers\Kesiswaan\PanggilanOrangTuaController::class, 'reject'])->middleware('permission:manage panggilan ortu')->name('panggilan-ortu.reject');
            Route::delete('panggilan-ortu/{panggilan}', [\App\Http\Controllers\Kesiswaan\PanggilanOrangTuaController::class, 'destroy'])->middleware('permission:manage panggilan ortu')->name('panggilan-ortu.destroy');

            // Monitoring BK untuk Waka Kesiswaan
            Route::get('monitoring-bk/pembinaan', [\App\Http\Controllers\BK\PembinaanRutinController::class, 'index'])->middleware('permission:manage pembinaan rutin')->name('monitoring-bk.pembinaan');
            Route::get('monitoring-bk/konsultasi', [\App\Http\Controllers\BK\KonsultasiJadwalController::class, 'index'])->middleware('permission:manage jadwal konsultasi')->name('monitoring-bk.konsultasi');

            // Route Stella Access Card
            Route::get('/kartu-akses', [\App\Http\Controllers\Kesiswaan\KartuAksesController::class, 'index'])->middleware('permission:manage kartu akses')->name('kartu-akses.index');
            Route::post('/kartu-akses/set-kepala-sekolah', [\App\Http\Controllers\Kesiswaan\KartuAksesController::class, 'setKepalaSekolah'])->middleware('permission:manage kartu akses')->name('kartu-akses.set-kepala-sekolah');
            Route::get('/kartu-akses/{siswa}', [\App\Http\Controllers\Kesiswaan\KartuAksesController::class, 'show'])->middleware('permission:manage kartu akses')->name('kartu-akses.show');
            Route::get('/kartu-akses/{siswa}/cetak', [\App\Http\Controllers\Kesiswaan\KartuAksesController::class, 'cetak'])->middleware('permission:manage kartu akses')->name('kartu-akses.cetak');
            Route::post('/kartu-akses/cetak-masal', [\App\Http\Controllers\Kesiswaan\KartuAksesController::class, 'cetakMasal'])->middleware('permission:manage kartu akses')->name('kartu-akses.cetak-masal');

            // Route Database Maintenance (Strictly Super Admin Only)
            Route::get('/database', [\App\Http\Controllers\Kesiswaan\DatabaseController::class, 'index'])->middleware(['role:Super Admin', 'permission:manage database maintenance'])->name('database.index');
            Route::post('/database/backup', [\App\Http\Controllers\Kesiswaan\DatabaseController::class, 'backup'])->middleware(['role:Super Admin', 'permission:manage database maintenance'])->name('database.backup');
            Route::post('/database/restore', [\App\Http\Controllers\Kesiswaan\DatabaseController::class, 'restore'])->middleware(['role:Super Admin', 'permission:manage database maintenance'])->name('database.restore');
            Route::get('/database/download/{filename}', [\App\Http\Controllers\Kesiswaan\DatabaseController::class, 'download'])->middleware(['role:Super Admin', 'permission:manage database maintenance'])->name('database.download');
            Route::delete('/database/{filename}', [\App\Http\Controllers\Kesiswaan\DatabaseController::class, 'destroy'])->middleware(['role:Super Admin', 'permission:manage database maintenance'])->name('database.destroy');
        });
    });

    // Route Panggilan yang bisa diakses Siswa (Hanya Cetak)
    Route::get('kesiswaan/panggilan-ortu/{panggilan}/print', [\App\Http\Controllers\Kesiswaan\PanggilanOrangTuaController::class, 'printPdf'])
        ->middleware(['auth'])
        ->name('kesiswaan.panggilan-ortu.print');

    // Grup Route untuk Siswa
    Route::middleware(['role:Siswa|siswa'])->prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard.index');
        Route::post('/dashboard/pembimbing-industri', [SiswaDashboardController::class, 'updatePembimbingIndustri'])->name('dashboard.pembimbing-industri');

        // Route untuk Izin Meninggalkan Kelas
        Route::get('/izin-keluar-kelas', [IzinMeninggalkanKelasController::class, 'index'])->name('izin-keluar-kelas.index');
        Route::post('/izin-keluar-kelas', [IzinMeninggalkanKelasController::class, 'store'])->name('izin-keluar-kelas.store');
        Route::get('/izin-keluar-kelas/{izin}/print', [IzinMeninggalkanKelasController::class, 'printPdf'])->name('izin-keluar-kelas.print');

        // Route Riwayat Catatan (Pelanggaran & Keterlambatan)
        Route::get('/riwayat-catatan', [\App\Http\Controllers\Siswa\RiwayatCatatanController::class, 'index'])->name('riwayat-catatan.index');

        // Route Riwayat Keterlambatan Khusus
        Route::get('/riwayat-keterlambatan', [\App\Http\Controllers\Siswa\RiwayatKeterlambatanController::class, 'index'])->name('riwayat-keterlambatan.index');
        Route::get('/riwayat-keterlambatan/{keterlambatan}/print', [\App\Http\Controllers\Siswa\RiwayatKeterlambatanController::class, 'printPdf'])->name('riwayat-keterlambatan.print');

        // Route untuk Jurnal Prakerin
        Route::get('/jurnal-prakerin', [JurnalSiswaController::class, 'index'])->name('jurnal-prakerin.index');
        Route::get('/jurnal-prakerin/tambah', [JurnalSiswaController::class, 'create'])->name('jurnal-prakerin.create');
        Route::post('/jurnal-prakerin', [JurnalSiswaController::class, 'store'])->name('jurnal-prakerin.store');
        Route::get('/jurnal-prakerin/pdf', [JurnalSiswaController::class, 'jurnalPdf'])->name('jurnal-prakerin.pdf');
        Route::get('/jurnal-prakerin/absensi', [JurnalSiswaController::class, 'absensiHistory'])->name('jurnal-prakerin.absensi');
        Route::get('/jurnal-prakerin/absensi/pdf', [JurnalSiswaController::class, 'absensiPdf'])->name('jurnal-prakerin.absensi.pdf');
        Route::post('/jurnal-prakerin/check-in', [JurnalSiswaController::class, 'checkIn'])->name('jurnal-prakerin.check-in');
        Route::post('/jurnal-prakerin/check-out', [JurnalSiswaController::class, 'checkOut'])->name('jurnal-prakerin.check-out');
        Route::get('/prakerin-konsultasi', [\App\Http\Controllers\Prakerin\KonsultasiController::class, 'index'])->name('prakerin-konsultasi.index');
        Route::post('/prakerin-konsultasi', [\App\Http\Controllers\Prakerin\KonsultasiController::class, 'store'])->name('prakerin-konsultasi.store');
        Route::get('/prakerin-laporan', [\App\Http\Controllers\Prakerin\LaporanBimbinganController::class, 'index'])->name('prakerin-laporan.index');
        Route::post('/prakerin-laporan', [\App\Http\Controllers\Prakerin\LaporanBimbinganController::class, 'store'])->name('prakerin-laporan.store');
        Route::get('/prakerin-laporan/{laporan}/file', [\App\Http\Controllers\Prakerin\LaporanBimbinganController::class, 'file'])->name('prakerin-laporan.file');

        // Route Bimbingan Laporan Prakerin Baru (Tahapan, Viewer & Berita Acara QR)
        Route::prefix('bimbingan-laporan')->name('bimbingan-laporan.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Siswa\BimbinganLaporanController::class, 'index'])->name('index');
            Route::post('/ajukan-judul', [\App\Http\Controllers\Siswa\BimbinganLaporanController::class, 'ajukanJudul'])->name('ajukan-judul');
            Route::post('/tahap', [\App\Http\Controllers\Siswa\BimbinganLaporanController::class, 'tambahTahap'])->name('tambah-tahap');
            Route::delete('/tahap/{tahap}', [\App\Http\Controllers\Siswa\BimbinganLaporanController::class, 'hapusTahap'])->name('hapus-tahap');
            Route::post('/tahap/{tahap}/upload', [\App\Http\Controllers\Siswa\BimbinganLaporanController::class, 'uploadDokumen'])->name('upload-dokumen');
            Route::get('/tahap/{tahap}/viewer', [\App\Http\Controllers\Siswa\BimbinganLaporanController::class, 'reviewViewer'])->name('viewer');
            Route::get('/tahap/{tahap}/berita-acara', [\App\Http\Controllers\Siswa\BimbinganLaporanController::class, 'unduhBeritaAcara'])->name('berita-acara');
            Route::get('/berita-acara-item/{beritaAcara}', [\App\Http\Controllers\Siswa\BimbinganLaporanController::class, 'unduhBeritaAcaraItem'])->name('berita-acara.item');
            Route::get('/judul/{judul}/berita-acara', [\App\Http\Controllers\Siswa\BimbinganLaporanController::class, 'unduhBeritaAcaraJudul'])->name('berita-acara-judul');
            Route::get('/riwayat-pdf', [\App\Http\Controllers\Siswa\BimbinganLaporanController::class, 'unduhRiwayatPdf'])->name('riwayat-pdf');
        });

        // Route BK Siswa
        Route::get('/bk', [\App\Http\Controllers\Siswa\BKController::class, 'index'])->name('bk.index');
        Route::post('/bk/jadwal', [\App\Http\Controllers\Siswa\BKController::class, 'storeJadwal'])->name('bk.jadwal.store');

        // Route Sertifikat Siswa
        Route::resource('certificates', \App\Http\Controllers\SiswaCertificateController::class)->except(['show']);

        // Route Pameran Karya & Keahlian Siswa (Showcase)
        Route::prefix('showcase')->name('showcase.')->group(function () {
            Route::get('/', [\App\Http\Controllers\SiswaShowcaseController::class, 'index'])->name('index');

            // Skills
            Route::get('/skill/create', [\App\Http\Controllers\SiswaShowcaseController::class, 'createSkill'])->name('skill.create');
            Route::post('/skill', [\App\Http\Controllers\SiswaShowcaseController::class, 'storeSkill'])->name('skill.store');
            Route::get('/skill/{skill}/edit', [\App\Http\Controllers\SiswaShowcaseController::class, 'editSkill'])->name('skill.edit');
            Route::put('/skill/{skill}', [\App\Http\Controllers\SiswaShowcaseController::class, 'updateSkill'])->name('skill.update');
            Route::delete('/skill/{skill}', [\App\Http\Controllers\SiswaShowcaseController::class, 'destroySkill'])->name('skill.destroy');

            // Projects
            Route::get('/project/create', [\App\Http\Controllers\SiswaShowcaseController::class, 'createProject'])->name('project.create');
            Route::post('/project', [\App\Http\Controllers\SiswaShowcaseController::class, 'storeProject'])->name('project.store');
            Route::get('/project/{project}/edit', [\App\Http\Controllers\SiswaShowcaseController::class, 'editProject'])->name('project.edit');
            Route::put('/project/{project}', [\App\Http\Controllers\SiswaShowcaseController::class, 'updateProject'])->name('project.update');
            Route::delete('/project/{project}', [\App\Http\Controllers\SiswaShowcaseController::class, 'destroyProject'])->name('project.destroy');
        });

        // Chat
        Route::get('/chat', [\App\Http\Controllers\BK\ChatController::class, 'index'])->name('chat.index');
        Route::get('/chat/start/{guru}', [\App\Http\Controllers\BK\ChatController::class, 'startChat'])->name('chat.start');

        // ISO Docs
        Route::get('/bk/konsultasi/{jadwal}/print-jadwal', [\App\Http\Controllers\BK\ConsultationDocController::class, 'printSchedule'])->name('bk.konsultasi.print-jadwal');
        Route::get('/bk/konsultasi/{jadwal}/print-report', [\App\Http\Controllers\BK\ConsultationDocController::class, 'printReport'])->name('bk.konsultasi.print-report');

        // Kartu Pelajar Digital
        Route::get('/kartu-pelajar', [\App\Http\Controllers\Siswa\KartuPelajarController::class, 'index'])->name('kartu-pelajar.index');
        Route::get('/kartu-pelajar/cetak', [\App\Http\Controllers\Siswa\KartuPelajarController::class, 'cetak'])->name('kartu-pelajar.cetak');

        // Data Dapodik
        Route::get('/dapodik', [\App\Http\Controllers\Siswa\DapodikSiswaController::class, 'index'])->name('dapodik.index');
        Route::get('/dapodik/edit', [\App\Http\Controllers\Siswa\DapodikSiswaController::class, 'edit'])->name('dapodik.edit');
        Route::post('/dapodik/submission', [\App\Http\Controllers\Siswa\DapodikSiswaController::class, 'storeSubmission'])->name('dapodik.store-submission');
        Route::get('/dapodik/submissions', [\App\Http\Controllers\Siswa\DapodikSiswaController::class, 'submissions'])->name('dapodik.submissions');

        // LMS Routes
        Route::prefix('lms')->name('lms.')->group(function () {
            Route::get('/', [App\Http\Controllers\Siswa\LmsController::class, 'index'])->name('index');
            Route::get('/course/{mapel}', [App\Http\Controllers\Siswa\LmsController::class, 'show'])->name('course.show');
            Route::get('/assignment/{assignment}', [App\Http\Controllers\Siswa\LmsController::class, 'showAssignment'])->name('assignment.show');
            Route::post('/assignment/{assignment}/submit', [App\Http\Controllers\Siswa\LmsController::class, 'storeSubmission'])->name('assignment.submit');
        });

        // Pengumuman Kelulusan Siswa
        Route::get('/pengumuman-kelulusan', [SiswaPengumumanKelulusanController::class, 'index'])->name('pengumuman-kelulusan.index');
        Route::get('/pengumuman-kelulusan/download-skl', [SiswaPengumumanKelulusanController::class, 'downloadSKL'])->name('pengumuman-kelulusan.download-skl');
        Route::get('/pengumuman-kelulusan/kartu', [SiswaPengumumanKelulusanController::class, 'kartuKelulusan'])->name('pengumuman-kelulusan.kartu');

        // Ujian UKK Siswa (Pengerjaan Soal Esai Pengetahuan)
        Route::prefix('ukk')->name('ukk.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Siswa\UkkSiswaController::class, 'index'])->name('index');
            Route::get('/{ujian}', [\App\Http\Controllers\Siswa\UkkSiswaController::class, 'show'])->name('show');
            Route::post('/{ujian}/simpan', [\App\Http\Controllers\Siswa\UkkSiswaController::class, 'simpanJawaban'])->name('simpan');
        });
    });

    // Monitoring Pelanggaran & Keterlambatan (Shared BK & Waka)
    Route::middleware(['auth', 'role:Guru BK|Waka Kesiswaan|Super Admin'])->prefix('bk')->name('bk.')->group(function () {
        Route::get('/monitoring-catatan', [\App\Http\Controllers\BK\MonitoringCatatanController::class, 'index'])->name('monitoring-catatan.index');
        Route::get('/monitoring-catatan/{siswa}', [\App\Http\Controllers\BK\MonitoringCatatanController::class, 'show'])->name('monitoring-catatan.show');
    });

    // Grup Route untuk Guru BK
    Route::middleware(['role:Guru BK', 'permission:view bk dashboard'])->prefix('bk')->name('bk.')->group(function () {
        Route::get('/dashboard', [BKDashboardController::class, 'index'])->name('dashboard.index');
        Route::get('/monitoring-izin', [BKMonitoringController::class, 'index'])->name('monitoring.index');

        // Pembinaan Rutin
        Route::get('/pembinaan', [\App\Http\Controllers\BK\PembinaanRutinController::class, 'index'])->middleware('permission:manage pembinaan rutin')->name('pembinaan.index');
        Route::post('/pembinaan', [\App\Http\Controllers\BK\PembinaanRutinController::class, 'store'])->middleware('permission:manage pembinaan rutin')->name('pembinaan.store');
        Route::delete('/pembinaan/{pembinaan}', [\App\Http\Controllers\BK\PembinaanRutinController::class, 'destroy'])->middleware('permission:manage pembinaan rutin')->name('pembinaan.destroy');

        // Jadwal Konsultasi
        Route::get('/konsultasi', [\App\Http\Controllers\BK\KonsultasiJadwalController::class, 'index'])->middleware('permission:manage jadwal konsultasi')->name('konsultasi.index');
        Route::post('/konsultasi/store-bk', [\App\Http\Controllers\BK\KonsultasiJadwalController::class, 'storeByBK'])->middleware('permission:manage jadwal konsultasi')->name('konsultasi.store-bk');
        Route::patch('/konsultasi/{jadwal}/status', [\App\Http\Controllers\BK\KonsultasiJadwalController::class, 'updateStatus'])->middleware('permission:manage jadwal konsultasi')->name('konsultasi.update-status');

        // Chat
        Route::get('/chat', [\App\Http\Controllers\BK\ChatController::class, 'index'])->middleware('permission:view chat bk')->name('chat.index');

        // ISO Docs
        Route::get('/konsultasi/{jadwal}/print-jadwal', [\App\Http\Controllers\BK\ConsultationDocController::class, 'printSchedule'])->name('konsultasi.print-jadwal');
        Route::get('/konsultasi/{jadwal}/print-report', [\App\Http\Controllers\BK\ConsultationDocController::class, 'printReport'])->name('konsultasi.print-report');

        Route::post('/keterlambatan/{keterlambatan}/pembinaan', [BKPembinaanTerlambatController::class, 'store'])->name('keterlambatan.pembinaan');
        Route::post('/panggilan-proposal', [\App\Http\Controllers\BK\PanggilanProposalController::class, 'store'])->name('panggilan-proposal.store');
    });

    // API Chat (Shared)
    Route::middleware(['auth'])->prefix('api/chat')->name('api.chat.')->group(function () {
        Route::get('/unread-count', [\App\Http\Controllers\BK\ChatController::class, 'getUnreadCount'])->name('unread-count');
        Route::get('/rooms/{room}', [\App\Http\Controllers\BK\ChatController::class, 'show'])->name('show');
        Route::post('/rooms/{room}/send', [\App\Http\Controllers\BK\ChatController::class, 'sendMessage'])->name('send');
    });

    // Grup Route untuk Guru Piket
    Route::middleware(['role:Guru Piket', 'permission:view piket dashboard'])->prefix('piket')->name('piket.')->group(function () {
        Route::get('/dashboard', [PiketDashboardController::class, 'index'])->name('dashboard.index');
        Route::get('/monitoring-izin', [PiketMonitoringController::class, 'index'])->name('monitoring.index');

        // Route untuk Persetujuan Izin Meninggalkan Kelas
        Route::get('/persetujuan-izin-keluar', [PiketPersetujuanIzinKeluarController::class, 'index'])->middleware('permission:manage perizinan siswa')->name('persetujuan-izin-keluar.index');
        Route::get('/persetujuan-izin-keluar/create', [PiketPersetujuanIzinKeluarController::class, 'create'])->middleware('permission:manage perizinan siswa')->name('persetujuan-izin-keluar.create');
        Route::post('/persetujuan-izin-keluar', [PiketPersetujuanIzinKeluarController::class, 'store'])->middleware('permission:manage perizinan siswa')->name('persetujuan-izin-keluar.store');
        Route::get('/api/siswa/{siswa}/schedule', [PiketPersetujuanIzinKeluarController::class, 'getStudentSchedule'])->name('persetujuan-izin-keluar.student-schedule');
        Route::get('/riwayat-izin-keluar', [PiketPersetujuanIzinKeluarController::class, 'riwayat'])->name('persetujuan-izin-keluar.riwayat');
        Route::patch('/persetujuan-izin-keluar/{izin}/approve', [PiketPersetujuanIzinKeluarController::class, 'approve'])->middleware('permission:manage perizinan siswa')->name('persetujuan-izin-keluar.approve');
        Route::patch('/persetujuan-izin-keluar/{izin}/reject', [PiketPersetujuanIzinKeluarController::class, 'reject'])->middleware('permission:manage perizinan siswa')->name('persetujuan-izin-keluar.reject');
        Route::get('/persetujuan-izin-keluar/{izin}/print', [PiketPersetujuanIzinKeluarController::class, 'printPdf'])->name('persetujuan-izin-keluar.print');

        // Route untuk Penanganan Keterlambatan
        Route::get('/penanganan-terlambat', [PenangananTerlambatController::class, 'index'])->middleware('permission:manage penanganan terlambat')->name('penanganan-terlambat.index');
        Route::post('/penanganan-terlambat', [PenangananTerlambatController::class, 'store'])->middleware('permission:manage penanganan terlambat')->name('penanganan-terlambat.store');
        Route::get('/penanganan-terlambat/{keterlambatan}/print', [PenangananTerlambatController::class, 'printPdf'])->name('penanganan-terlambat.print');

        // Route untuk Verifikasi Keterlambatan
        Route::get('/verifikasi-terlambat', [VerifikasiTerlambatController::class, 'index'])->middleware('permission:manage penanganan terlambat')->name('verifikasi-terlambat.index');
        Route::post('/verifikasi-terlambat/verify-all', [VerifikasiTerlambatController::class, 'verifyAll'])->middleware('permission:manage penanganan terlambat')->name('verifikasi-terlambat.verify-all');
        Route::get('/verifikasi-terlambat/{keterlambatan}', [VerifikasiTerlambatController::class, 'show'])->name('verifikasi-terlambat.show');
        Route::put('/verifikasi-terlambat/{keterlambatan}', [VerifikasiTerlambatController::class, 'update'])->middleware('permission:manage penanganan terlambat')->name('verifikasi-terlambat.update');

        // Route untuk Absensi Guru
        Route::get('/absensi-guru', [\App\Http\Controllers\Piket\AbsensiGuruController::class, 'index'])->middleware('permission:manage absensi guru')->name('absensi-guru.index');
        Route::post('/absensi-guru', [\App\Http\Controllers\Piket\AbsensiGuruController::class, 'store'])->middleware('permission:manage absensi guru')->name('absensi-guru.store');
        Route::patch('/absensi-guru/{id}', [\App\Http\Controllers\Piket\AbsensiGuruController::class, 'update'])->middleware('permission:manage absensi guru')->name('absensi-guru.update');

        // Route untuk Monitoring Izin Guru
        Route::get('/monitoring-izin-guru', [\App\Http\Controllers\Piket\MonitoringIzinGuruController::class, 'index'])->name('monitoring-izin-guru.index');

        // Info Running Text (Smart TV Ticker)
        Route::post('/info-ticker', [\App\Http\Controllers\Piket\InfoTickerController::class, 'store'])->name('info-ticker.store');
        Route::patch('/info-ticker/{ticker}/toggle', [\App\Http\Controllers\Piket\InfoTickerController::class, 'toggle'])->name('info-ticker.toggle');
        Route::delete('/info-ticker/{ticker}', [\App\Http\Controllers\Piket\InfoTickerController::class, 'destroy'])->name('info-ticker.destroy');
    });

    // CMS Smart TV (Media Display, Jadwal Tayang QR/Mading & Running Text)
    // Bisa dikelola oleh Waka Kesiswaan, Guru Piket, Kurikulum, dan Super Admin
    Route::middleware(['role:Waka Kesiswaan|Guru Piket|Kurikulum|Super Admin'])->prefix('smart-tv')->name('smart-tv.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\SmartTvMediaController::class, 'index'])->name('index');
        Route::post('/media', [\App\Http\Controllers\Admin\SmartTvMediaController::class, 'storeMedia'])->name('media.store');
        Route::put('/media/{media}', [\App\Http\Controllers\Admin\SmartTvMediaController::class, 'updateMedia'])->name('media.update');
        Route::patch('/media/{media}/toggle', [\App\Http\Controllers\Admin\SmartTvMediaController::class, 'toggleMedia'])->name('media.toggle');
        Route::delete('/media/{media}', [\App\Http\Controllers\Admin\SmartTvMediaController::class, 'destroyMedia'])->name('media.destroy');
        Route::post('/ticker', [\App\Http\Controllers\Admin\SmartTvMediaController::class, 'storeTicker'])->name('ticker.store');
        Route::patch('/ticker/{ticker}/toggle', [\App\Http\Controllers\Admin\SmartTvMediaController::class, 'toggleTicker'])->name('ticker.toggle');
        Route::delete('/ticker/{ticker}', [\App\Http\Controllers\Admin\SmartTvMediaController::class, 'destroyTicker'])->name('ticker.destroy');
    });

    // Route ini kita namakan 'api.siswa.search' sesuai panggilan di JavaScript
    Route::get('/api/siswa/search', [PenangananTerlambatController::class, 'search'])
        ->middleware(['auth']) // Pastikan hanya user login yang bisa akses
        ->name('api.siswa.search');

    // Unggah & Manajemen Leger Nilai e-Rapor untuk Buku Induk (Waka Kurikulum & Super Admin)
    Route::middleware(['role:Kurikulum|Super Admin'])
        ->prefix('kurikulum/leger-buku-induk')
        ->name('kurikulum.leger-buku-induk.')
        ->group(function () {
            Route::get('/', [EraporLegerController::class, 'index'])->name('index');
            Route::post('/import', [EraporLegerController::class, 'import'])->name('import');
            Route::get('/{batch}', [EraporLegerController::class, 'show'])->name('show');
            Route::post('/{batch}/relink', [EraporLegerController::class, 'relink'])->name('relink');
            Route::post('/{batch}/entries/{entry}/link', [EraporLegerController::class, 'linkEntry'])->name('entries.link');
            Route::delete('/{batch}', [EraporLegerController::class, 'destroy'])->name('destroy');
        });

    // Grup Route untuk Kurikulum
    Route::middleware(['role:Kurikulum', 'permission:view kurikulum dashboard'])->prefix('kurikulum')->name('kurikulum.')->group(function () {
        Route::get('/dashboard', [KurikulumDashboardController::class, 'index'])->name('dashboard.index');
        Route::resource('mata-pelajaran', MataPelajaranController::class)->middleware('permission:manage mata pelajaran');
        Route::post('master-guru/{master_guru}/generate-akun', [MasterGuruController::class, 'generateAkun'])->middleware('permission:manage guru')->name('master-guru.generate-akun');
        Route::resource('master-guru', MasterGuruController::class)->middleware('permission:manage guru');

        // Monitoring Absensi Guru
        Route::get('/monitoring-absensi-guru', [\App\Http\Controllers\Kurikulum\MonitoringAbsensiGuruController::class, 'index'])->middleware('permission:manage monitoring absensi guru')->name('monitoring-absensi-guru.index');
        Route::get('/monitoring-absensi-guru/export', [\App\Http\Controllers\Kurikulum\MonitoringAbsensiGuruController::class, 'export'])->middleware('permission:manage monitoring absensi guru')->name('monitoring-absensi-guru.export');

        // Monitoring Absensi Per Kelas
        Route::get('/monitoring-absensi-per-kelas', [\App\Http\Controllers\Kurikulum\MonitoringAbsensiPerKelasController::class, 'index'])->middleware('permission:manage monitoring absensi guru')->name('monitoring-absensi-per-kelas.index');
        Route::get('/monitoring-absensi-per-kelas/export', [\App\Http\Controllers\Kurikulum\MonitoringAbsensiPerKelasController::class, 'export'])->middleware('permission:manage monitoring absensi guru')->name('monitoring-absensi-per-kelas.export');
        Route::get('jadwal-pelajaran', [JadwalPelajaranController::class, 'index'])->middleware('permission:manage jadwal pelajaran')->name('jadwal-pelajaran.index');
        Route::get('jadwal-pelajaran/export-pdf', [JadwalPelajaranController::class, 'exportPdf'])->middleware('permission:manage jadwal pelajaran')->name('jadwal-pelajaran.export-pdf');
        Route::get('jadwal-pelajaran/{rombel}', [JadwalPelajaranController::class, 'show'])->middleware('permission:manage jadwal pelajaran')->name('jadwal-pelajaran.show');
        Route::post('jadwal-pelajaran/{rombel}', [JadwalPelajaranController::class, 'store'])->middleware('permission:manage jadwal pelajaran')->name('jadwal-pelajaran.store');

        // Route untuk Jam Pelajaran
        Route::resource('jam-pelajaran', JamPelajaranController::class)->middleware('permission:manage jam pelajaran');

        Route::post('mata-pelajaran/import', [MataPelajaranController::class, 'import'])->middleware('permission:manage mata pelajaran')->name('mata-pelajaran.import');
        Route::post('master-guru/import', [MasterGuruController::class, 'import'])->middleware('permission:manage guru')->name('master-guru.import');
        Route::get('distribusi-mapel', [DistribusiMapelController::class, 'index'])->middleware('permission:manage distribusi mapel')->name('distribusi-mapel.index');
        Route::get('analisa-semester', [AnalisaKurikulumController::class, 'index'])->middleware('permission:view analisa kurikulum')->name('analisa-semester.index');
        Route::get('analisa-semester/export', [AnalisaKurikulumController::class, 'export'])->middleware('permission:view analisa kurikulum')->name('analisa-semester.export');
        Route::get('analisa-semester/pdf', [AnalisaKurikulumController::class, 'exportPdf'])->middleware('permission:view analisa kurikulum')->name('analisa-semester.pdf');

        // Pengumuman Kelulusan
        Route::get('pengumuman-kelulusan', [KurikulumPengumumanKelulusanController::class, 'index'])->name('pengumuman-kelulusan.index');
        Route::post('pengumuman-kelulusan/store', [KurikulumPengumumanKelulusanController::class, 'storePengumuman'])->name('pengumuman-kelulusan.store');
        Route::post('pengumuman-kelulusan/update-status', [KurikulumPengumumanKelulusanController::class, 'updateStatus'])->name('pengumuman-kelulusan.update-status');
        Route::post('pengumuman-kelulusan/bulk-status', [KurikulumPengumumanKelulusanController::class, 'updateStatusBulk'])->name('pengumuman-kelulusan.bulk-status');
        Route::get('pengumuman-kelulusan/{pengumuman}/siswa/{siswa}/skl', [KurikulumPengumumanKelulusanController::class, 'downloadSKL'])->name('pengumuman-kelulusan.download-skl');

        // Sinkronisasi & Hasil Ujian CBT
        Route::prefix('cbt-hasil')->name('cbt-hasil.')->group(function () {
            Route::get('/', [KurikulumCbtHasilUjianController::class, 'index'])->name('index');
            Route::post('/test-connection', [KurikulumCbtHasilUjianController::class, 'testConnection'])->name('test-connection');
            Route::post('/sync-quiz', [KurikulumCbtHasilUjianController::class, 'syncQuiz'])->name('sync-quiz');
            Route::get('/{quiz}/export-nilai', [KurikulumCbtHasilUjianController::class, 'exportNilai'])->name('export-nilai');
            Route::get('/{quiz}/export-analisis', [KurikulumCbtHasilUjianController::class, 'exportAnalisis'])->name('export-analisis');
        });
    });

    // Grup Route untuk Guru Kelas
    Route::middleware(['role:Guru Kelas'])->prefix('guru-kelas')->name('guru-kelas.')->group(function () {
        Route::get('/dashboard', [GuruKelasDashboardController::class, 'index'])->name('dashboard.index');

        // Route untuk Rencana Pembelajaran Guru
        Route::prefix('rencana-pembelajaran')->name('lesson-plan.')->group(function () {
            Route::get('/', [LessonPlanController::class, 'index'])->name('index');
            Route::get('/buat', [LessonPlanController::class, 'create'])->name('create');
            Route::post('/', [LessonPlanController::class, 'store'])->name('store');
            Route::get('/kalender', [LessonPlanController::class, 'calendar'])->name('calendar');
            Route::get('/{id}', [LessonPlanController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [LessonPlanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [LessonPlanController::class, 'update'])->name('update');
            Route::delete('/{id}', [LessonPlanController::class, 'destroy'])->name('destroy');
            Route::get('/{id}/pdf', [LessonPlanController::class, 'downloadPdf'])->name('pdf');
            Route::post('/{id}/refleksi', [LessonPlanController::class, 'reflect'])->name('reflect');
            Route::post('/todo/{todoId}/toggle', [LessonPlanController::class, 'toggleTodo'])->name('todo.toggle');
        });

        // Perangkat Pembelajaran dan Modul Ajar
        Route::prefix('perangkat-pembelajaran')->name('teaching-module.')->group(function () {
            Route::get('/', [TeachingModuleController::class, 'index'])->name('index');
            Route::get('/analisis-pekan-efektif', [EffectiveWeekAnalysisController::class, 'index'])->name('effective-week.index');
            Route::get('/analisis-pekan-efektif/pdf', [EffectiveWeekAnalysisController::class, 'pdf'])->name('effective-week.pdf');
            Route::get('/buat', [TeachingModuleController::class, 'create'])->name('create');
            Route::post('/', [TeachingModuleController::class, 'store'])->name('store');
            Route::get('/{teachingModule}/isi', [TeachingModuleController::class, 'editContent'])->name('content.edit');
            Route::put('/{teachingModule}/isi', [TeachingModuleController::class, 'updateContent'])->name('content.update');
            Route::post('/{teachingModule}/hasilkan-dengan-ai', [TeachingModuleController::class, 'generateContent'])->name('content.ai-generate');
            Route::get('/{teachingModule}/edit', [TeachingModuleController::class, 'editMetadata'])->name('edit');
            Route::get('/{teachingModule}/pdf', [TeachingModuleController::class, 'previewPdf'])->name('pdf.preview');
            Route::get('/{teachingModule}/unduh', [TeachingModuleController::class, 'downloadPdf'])->name('pdf.download');
            Route::put('/{teachingModule}', [TeachingModuleController::class, 'updateMetadata'])->name('update');
            Route::delete('/{teachingModule}', [TeachingModuleController::class, 'destroy'])->name('destroy');
        });

        // Route untuk Persetujuan Izin Meninggalkan Kelas
        Route::get('/persetujuan-izin-keluar', [PersetujuanIzinKeluarController::class, 'index'])->name('persetujuan-izin-keluar.index');
        Route::get('/riwayat-izin-keluar', [PersetujuanIzinKeluarController::class, 'riwayat'])->name('persetujuan-izin-keluar.riwayat');
        Route::patch('/persetujuan-izin-keluar/{izin}/approve', [PersetujuanIzinKeluarController::class, 'approve'])->name('persetujuan-izin-keluar.approve');
        Route::patch('/persetujuan-izin-keluar/{izin}/reject', [PersetujuanIzinKeluarController::class, 'reject'])->name('persetujuan-izin-keluar.reject');

        // Route baru untuk verifikasi keterlambatan via scan
        Route::get('/verifikasi-terlambat/scan/{uuid}', [GuruKelasVerifikasiTerlambatController::class, 'scanAndVerify'])->name('verifikasi-terlambat.scan');

        // Penilaian UKK (khusus guru yang menjadi penguji)
        Route::get('/penilaian-ukk', [\App\Http\Controllers\GuruKelas\PenilaianUkkController::class, 'index'])->name('penilaian-ukk.index');
        Route::get('/penilaian-ukk/{ujian}', [\App\Http\Controllers\GuruKelas\PenilaianUkkController::class, 'show'])->name('penilaian-ukk.show');
        Route::get('/penilaian-ukk/{ujian}/{siswa}', [\App\Http\Controllers\GuruKelas\PenilaianUkkController::class, 'penilaian'])->name('penilaian-ukk.penilaian');
        Route::post('/penilaian-ukk/{ujian}/{siswa}', [\App\Http\Controllers\GuruKelas\PenilaianUkkController::class, 'simpan'])->name('penilaian-ukk.simpan');
        Route::get('/penilaian-ukk/{ujian}/{siswa}/pdf', [\App\Http\Controllers\GuruKelas\PenilaianUkkController::class, 'cetakPdf'])->name('penilaian-ukk.pdf');

        // Hasil Ujian & Analisis Butir Soal CBT
        Route::prefix('cbt-hasil')->name('cbt-hasil.')->group(function () {
            Route::get('/', [GuruKelasCbtHasilUjianController::class, 'index'])->name('index');
            Route::get('/{quiz}', [GuruKelasCbtHasilUjianController::class, 'show'])->name('show');
            Route::get('/{quiz}/export-nilai', [GuruKelasCbtHasilUjianController::class, 'exportNilai'])->name('export-nilai');
            Route::get('/{quiz}/export-analisis', [GuruKelasCbtHasilUjianController::class, 'exportAnalisis'])->name('export-analisis');
        });
    });

    // Pengajuan izin pegawai: Guru Kelas, TPA, dan KAUR SDM dapat mengajukan untuk dirinya sendiri.
    Route::middleware(['role:Guru Kelas|TPA|KAUR SDM'])->prefix('guru')->name('guru.')->group(function () {
        Route::get('/izin', [\App\Http\Controllers\Guru\IzinGuruController::class, 'index'])->name('izin.index');
        Route::get('/izin/create', [\App\Http\Controllers\Guru\IzinGuruController::class, 'create'])->name('izin.create');
        Route::post('/izin', [\App\Http\Controllers\Guru\IzinGuruController::class, 'store'])->name('izin.store');
        Route::get('/izin/schedules', [\App\Http\Controllers\Guru\IzinGuruController::class, 'getSchedules'])->name('izin.schedules');
        Route::get('/izin/lms-resources/{schedule}', [\App\Http\Controllers\Guru\IzinGuruController::class, 'getLmsResources'])->name('izin.lms-resources');

        // Absensi Kehadiran Piket SPMB Pegawai & Pengelolaan Lapangan
        Route::get('/piket-spmb/absensi', [\App\Http\Controllers\Guru\SpmbPiketAbsensiController::class, 'index'])->name('spmb-piket.absensi.index');
        Route::post('/piket-spmb/absensi', [\App\Http\Controllers\Guru\SpmbPiketAbsensiController::class, 'store'])->name('spmb-piket.absensi.store');
        Route::patch('/piket-spmb/peserta-kehadiran/{pesertaSeleksi}', [\App\Http\Controllers\Guru\SpmbPiketAbsensiController::class, 'updateKehadiranPeserta'])->name('spmb-piket.peserta-kehadiran');
        Route::post('/piket-spmb/laporan-eviden', [\App\Http\Controllers\Guru\SpmbPiketAbsensiController::class, 'storeLaporanEviden'])->name('spmb-piket.laporan-eviden');
        Route::get('/piket-spmb/cetak-hadir-siswa', [\App\Http\Controllers\KaurSpmb\PesertaSeleksiController::class, 'cetakHadirSiswa'])->name('spmb-piket.cetak-hadir-siswa');
        Route::get('/piket-spmb/cetak-hadir-ortu', [\App\Http\Controllers\KaurSpmb\PesertaSeleksiController::class, 'cetakHadirOrtu'])->name('spmb-piket.cetak-hadir-ortu');
        Route::get('/piket-spmb/wawancara/siswa/{pesertaSeleksi}', [\App\Http\Controllers\Guru\SpmbPiketWawancaraController::class, 'formSiswa'])->name('spmb-piket.wawancara.siswa');
        Route::post('/piket-spmb/wawancara/siswa/{pesertaSeleksi}', [\App\Http\Controllers\Guru\SpmbPiketWawancaraController::class, 'storeSiswa'])->name('spmb-piket.wawancara.siswa.store');
        Route::get('/piket-spmb/wawancara/ortu/{pesertaSeleksi}', [\App\Http\Controllers\Guru\SpmbPiketWawancaraController::class, 'formOrtu'])->name('spmb-piket.wawancara.ortu');
        Route::post('/piket-spmb/wawancara/ortu/{pesertaSeleksi}', [\App\Http\Controllers\Guru\SpmbPiketWawancaraController::class, 'storeOrtu'])->name('spmb-piket.wawancara.ortu.store');
    });

    // Grup Route untuk Guru (Submission)
    Route::middleware(['role:Guru Kelas'])->prefix('guru')->name('guru.')->group(function () {
        // Dapodik Guru
        Route::get('/dapodik', [\App\Http\Controllers\Guru\DapodikController::class, 'index'])->name('dapodik.index');
        Route::get('/dapodik/edit', [\App\Http\Controllers\Guru\DapodikController::class, 'edit'])->name('dapodik.edit');
        Route::post('/dapodik/submission', [\App\Http\Controllers\Guru\DapodikController::class, 'storeSubmission'])->name('dapodik.store-submission');
        Route::get('/dapodik/history', [\App\Http\Controllers\Guru\DapodikController::class, 'history'])->name('dapodik.history');

        Route::get('/jadwal-saya', [\App\Http\Controllers\Guru\JadwalSayaController::class, 'index'])->name('jadwal-saya');

        // LMS Routes
        Route::prefix('lms')->name('lms.')->group(function () {
            Route::get('/', [App\Http\Controllers\Guru\LmsController::class, 'index'])->name('index');
            Route::get('/course/{rombel}/{mapel}', [App\Http\Controllers\Guru\LmsController::class, 'show'])->name('course.show');

            // Material
            Route::get('/material/create/{rombel}/{mapel}', [App\Http\Controllers\Guru\LmsController::class, 'createMaterial'])->name('material.create');
            Route::post('/material/store/{rombel}/{mapel}', [App\Http\Controllers\Guru\LmsController::class, 'storeMaterial'])->name('material.store');

            // Assignment
            Route::get('/assignment/create/{rombel}/{mapel}', [App\Http\Controllers\Guru\LmsController::class, 'createAssignment'])->name('assignment.create');
            Route::post('/assignment/store/{rombel}/{mapel}', [App\Http\Controllers\Guru\LmsController::class, 'storeAssignment'])->name('assignment.store');
            Route::get('/assignment/{assignment}', [App\Http\Controllers\Guru\LmsController::class, 'showAssignment'])->name('assignment.show');

            // Submission Grading
            Route::get('/submission/{submission}', [App\Http\Controllers\Guru\LmsController::class, 'showSubmission'])->name('submission.show');
            Route::patch('/submission/{submission}/grade', [App\Http\Controllers\Guru\LmsController::class, 'gradeSubmission'])->name('submission.grade');
        });
    });

    // Grup Route untuk Piket (Approval Stage 1)
    Route::middleware(['role:Guru Piket'])->prefix('piket')->name('piket.')->group(function () {
        Route::get('/persetujuan-izin-guru', [\App\Http\Controllers\Piket\PersetujuanIzinGuruController::class, 'index'])->name('persetujuan-izin-guru.index');
        Route::patch('/persetujuan-izin-guru/{izin}/approve', [\App\Http\Controllers\Piket\PersetujuanIzinGuruController::class, 'approve'])->name('persetujuan-izin-guru.approve');
        Route::patch('/persetujuan-izin-guru/{izin}/reject', [\App\Http\Controllers\Piket\PersetujuanIzinGuruController::class, 'reject'])->name('persetujuan-izin-guru.reject');
    });

    // Grup Route untuk Kurikulum (Approval Stage 2)
    Route::middleware(['role:Kurikulum'])->prefix('kurikulum')->name('kurikulum.')->group(function () {
        Route::get('/persetujuan-izin-guru', [\App\Http\Controllers\Kurikulum\PersetujuanIzinGuruController::class, 'index'])->name('persetujuan-izin-guru.index');
        Route::patch('/persetujuan-izin-guru/{izin}/approve', [\App\Http\Controllers\Kurikulum\PersetujuanIzinGuruController::class, 'approve'])->name('persetujuan-izin-guru.approve');
        Route::patch('/persetujuan-izin-guru/{izin}/reject', [\App\Http\Controllers\Kurikulum\PersetujuanIzinGuruController::class, 'reject'])->name('persetujuan-izin-guru.reject');
    });

    // Grup Route untuk SDM (Approval Stage 3 - Final)
    Route::middleware(['role:KAUR SDM', 'permission:view sdm dashboard'])->prefix('sdm')->name('sdm.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\SDM\DashboardController::class, 'index'])->name('dashboard.index');
        Route::get('/calendar', [\App\Http\Controllers\SDM\WorkCalendarController::class, 'index'])->name('calendar.index');
        Route::post('/calendar', [\App\Http\Controllers\SDM\WorkCalendarController::class, 'store'])->name('calendar.store');
        Route::post('/calendar/import', [\App\Http\Controllers\SDM\WorkCalendarController::class, 'import'])->name('calendar.import');
        Route::put('/calendar/{calendar}', [\App\Http\Controllers\SDM\WorkCalendarController::class, 'update'])->name('calendar.update');
        Route::delete('/calendar/{calendar}', [\App\Http\Controllers\SDM\WorkCalendarController::class, 'destroy'])->name('calendar.destroy');
        Route::get('/persetujuan-izin-guru', [\App\Http\Controllers\SDM\PersetujuanIzinGuruController::class, 'index'])->middleware('permission:manage perizinan guru')->name('persetujuan-izin-guru.index');
        Route::patch('/persetujuan-izin-guru/{izin}/approve', [\App\Http\Controllers\SDM\PersetujuanIzinGuruController::class, 'approve'])->middleware('permission:manage perizinan guru')->name('persetujuan-izin-guru.approve');
        Route::patch('/persetujuan-izin-guru/{izin}/reject', [\App\Http\Controllers\SDM\PersetujuanIzinGuruController::class, 'reject'])->middleware('permission:manage perizinan guru')->name('persetujuan-izin-guru.reject');

        // Monitoring & Rekapitulasi (legacy)
        Route::get('/monitoring', [\App\Http\Controllers\SDM\DashboardController::class, 'monitoring'])->middleware('permission:view rekapitulasi sdm')->name('monitoring.index');
        Route::get('/rekapitulasi', [\App\Http\Controllers\SDM\RekapitulasiController::class, 'index'])->middleware('permission:view rekapitulasi sdm')->name('rekapitulasi.index');
        Route::get('/rekapitulasi/export-excel', [\App\Http\Controllers\SDM\RekapitulasiController::class, 'exportExcel'])->middleware('permission:view rekapitulasi sdm')->name('rekapitulasi.export-excel');
        Route::get('/rekapitulasi/export-pdf', [\App\Http\Controllers\SDM\RekapitulasiController::class, 'exportPdf'])->middleware('permission:view rekapitulasi sdm')->name('rekapitulasi.export-pdf');

        // NDE Referensi
        Route::resource('nde-referensi', NdeReferensiController::class)->middleware('permission:manage nde referensi')->except(['create', 'edit', 'show']);

        // ======= Absensi Pegawai Management (KAUR SDM) =======
        // Pengaturan Absensi
        Route::get('/absensi-settings', [AbsensiSettingController::class, 'index'])->name('absensi-settings.index');
        Route::put('/absensi-settings', [AbsensiSettingController::class, 'update'])->name('absensi-settings.update');

        // Monitoring & Laporan
        Route::get('/absensi/monitoring-harian', [AbsensiMonitoringController::class, 'harian'])->name('absensi.harian');
        Route::get('/absensi/laporan-bulanan', [AbsensiMonitoringController::class, 'bulanan'])->name('absensi.bulanan');
        Route::get('/absensi/rekapitulasi-pegawai', [AbsensiMonitoringController::class, 'rekapitulasi'])->name('absensi.rekapitulasi');
        Route::get('/absensi/export', [AbsensiMonitoringController::class, 'exportExcel'])->name('absensi.export');
    });

    // Public/Shared print route for approved permits
    Route::get('/sdm/persetujuan-izin-guru/{izin}/print', [\App\Http\Controllers\SDM\PersetujuanIzinGuruController::class, 'printPdf'])
        ->middleware(['role:KAUR SDM|Guru Kelas|TPA'])
        ->name('sdm.persetujuan-izin-guru.print');

    // Grup Route untuk Security
    Route::middleware(['role:Security', 'permission:view security dashboard'])->prefix('security')->name('security.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Security\DashboardController::class, 'index'])->name('dashboard.index');
        Route::get('/verifikasi-izin', [SecurityVerifikasiController::class, 'index'])->middleware('permission:manage verifikasi izin')->name('verifikasi.index');
        Route::get('/riwayat-izin', [SecurityVerifikasiController::class, 'riwayat'])->middleware('permission:manage verifikasi izin')->name('verifikasi.riwayat');
        Route::get('/scan-qr', [SecurityVerifikasiController::class, 'scanQr'])->middleware('permission:manage verifikasi izin')->name('verifikasi.scan');
        Route::get('/verifikasi-via-scan/{uuid}', [SecurityVerifikasiController::class, 'showScanResult'])->middleware('permission:manage verifikasi izin')->name('verifikasi.show-scan');

        // Route baru untuk aksi verifikasi keluar & cetak otomatis
        Route::get('/verifikasi-via-scan/{uuid}/process', [SecurityVerifikasiController::class, 'processScanAction'])->middleware('permission:manage verifikasi izin')->name('verifikasi.process-scan');

        Route::patch('/verifikasi-izin/{izin}/keluar', [SecurityVerifikasiController::class, 'verifyKeluar'])->middleware('permission:manage verifikasi izin')->name('verifikasi.keluar');
        Route::patch('/verifikasi-izin/{izin}/kembali', [SecurityVerifikasiController::class, 'verifyKembali'])->middleware('permission:manage verifikasi izin')->name('verifikasi.kembali');
        Route::get('/verifikasi-izin/{izin}/print', [SecurityVerifikasiController::class, 'printPdf'])->name('verifikasi.print');

        // Route untuk Pendataan Keterlambatan
        Route::get('/pendataan-terlambat', [PendataanTerlambatController::class, 'index'])->middleware('permission:manage pendataan terlambat')->name('pendataan-terlambat.index');
        Route::post('/pendataan-terlambat', [PendataanTerlambatController::class, 'store'])->middleware('permission:manage pendataan terlambat')->name('pendataan-terlambat.store');

        // Gate Terminal Routes (ATM Style)
        Route::prefix('terminal')->name('terminal.')->group(function () {
            Route::get('/', [GateTerminalController::class, 'index'])->middleware('permission:manage gate terminal')->name('index');
            Route::get('/lateness', [GateTerminalController::class, 'lateness'])->middleware('permission:manage gate terminal')->name('lateness');
            Route::get('/permit', [GateTerminalController::class, 'permit'])->middleware('permission:manage gate terminal')->name('permit');
            Route::post('/process-lateness', [GateTerminalController::class, 'processLateness'])->middleware('permission:manage gate terminal')->name('process-lateness');
            Route::post('/process-permit', [GateTerminalController::class, 'processPermit'])->middleware('permission:manage gate terminal')->name('process-permit');
        });
    });

    // Specialized Security Login Routes (Inside Auth but accessible by Security)
    Route::get('/security/login', [SecurityLoginController::class, 'showLoginForm'])->name('security.login')->withoutMiddleware(['auth', 'verified']);
    Route::post('/security/login', [SecurityLoginController::class, 'login'])->name('security.login.submit')->withoutMiddleware(['auth', 'verified']);
    Route::post('/security/logout', [SecurityLoginController::class, 'logout'])->name('security.logout');

    // Grup Route untuk Pengajuan Dispensasi (bisa diakses beberapa peran)
    Route::middleware(['auth'])->prefix('dispensasi')->name('dispensasi.')->group(function () {
        Route::get('/pengajuan', [PengajuanDispensasiController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/create', [PengajuanDispensasiController::class, 'create'])->name('pengajuan.create');
        Route::post('/pengajuan', [PengajuanDispensasiController::class, 'store'])->name('pengajuan.store');
    });

    // Grup Route untuk Prakerin
    Route::middleware(['role:Koordinator Prakerin', 'permission:manage prakerin'])->prefix('prakerin')->name('prakerin.')->group(function () {
        Route::get('wilayah/{level}/{code?}', [IndustriController::class, 'wilayah'])->where('code', '[0-9.]+')->name('wilayah');
        Route::resource('industri', IndustriController::class);
        Route::resource('pembimbing', \App\Http\Controllers\Prakerin\PembimbingController::class)->except(['show', 'create', 'edit']);
        Route::resource('rombel-pkl', \App\Http\Controllers\Prakerin\RombelPklController::class)->except(['show', 'create', 'edit'])->parameters(['rombel-pkl' => 'rombel']);
        Route::get('rombel-pkl/{rombel}/mapping', [\App\Http\Controllers\Prakerin\RombelPklController::class, 'mapping'])->name('rombel-pkl.mapping');
        Route::post('rombel-pkl/{rombel}/mapping', [\App\Http\Controllers\Prakerin\RombelPklController::class, 'storeMapping'])->name('rombel-pkl.mapping.store');
        Route::delete('rombel-pkl/{rombel}/mapping/{penempatan}', [\App\Http\Controllers\Prakerin\RombelPklController::class, 'removeMapping'])->name('rombel-pkl.mapping.destroy');
        Route::get('setting', [\App\Http\Controllers\Prakerin\SettingController::class, 'index'])->name('setting.index');
        Route::put('setting', [\App\Http\Controllers\Prakerin\SettingController::class, 'update'])->name('setting.update');
        Route::get('absensi', [\App\Http\Controllers\Prakerin\AbsensiController::class, 'index'])->name('absensi.index');
        Route::get('jurnal', [\App\Http\Controllers\Prakerin\KoordinatorJurnalController::class, 'index'])->name('jurnal.index');
        Route::get('jurnal/analisis', [\App\Http\Controllers\Prakerin\KoordinatorJurnalController::class, 'analytics'])->name('jurnal.analytics');
        Route::resource('penempatan', PenempatanController::class)->only(['index', 'create', 'store']);
    });

    // Grup Route untuk Hubin Sinergi UP dan Alumni & Super Admin
    Route::middleware(['auth', 'role:Hubin Sinergi UP dan Alumni|Super Admin|adminup'])->prefix('hubin')->name('hubin.')->group(function () {
        Route::get('industri/export', [\App\Http\Controllers\Hubin\IndustriKerjasamaController::class, 'exportExcel'])->name('industri.export');
        Route::resource('industri', \App\Http\Controllers\Hubin\IndustriKerjasamaController::class)->except(['create', 'show', 'edit']);
        Route::get('industri/{industri}/mou-download', [\App\Http\Controllers\Hubin\IndustriKerjasamaController::class, 'downloadMou'])->name('industri.download-mou');

        // Rombel PKL & Mapping Siswa Kelas XII
        Route::post('rombel-pkl/import', [\App\Http\Controllers\Hubin\RombelPklController::class, 'import'])->name('rombel-pkl.import');
        Route::get('rombel-pkl/export', [\App\Http\Controllers\Hubin\RombelPklController::class, 'exportExcel'])->name('rombel-pkl.export');
        Route::get('rombel-pkl/template-download', [\App\Http\Controllers\Hubin\RombelPklController::class, 'downloadTemplate'])->name('rombel-pkl.template');
        Route::resource('rombel-pkl', \App\Http\Controllers\Hubin\RombelPklController::class)
            ->except(['create', 'show', 'edit'])
            ->parameters(['rombel-pkl' => 'rombel']);
        Route::get('rombel-pkl/{rombel}/mapping', [\App\Http\Controllers\Hubin\RombelPklController::class, 'mapping'])->name('rombel-pkl.mapping');
        Route::post('rombel-pkl/{rombel}/mapping', [\App\Http\Controllers\Hubin\RombelPklController::class, 'storeMapping'])->name('rombel-pkl.mapping.store');
        Route::delete('rombel-pkl/{rombel}/mapping/{penempatan}', [\App\Http\Controllers\Hubin\RombelPklController::class, 'removeMapping'])->name('rombel-pkl.mapping.destroy');

        // Rapor PKL (Standar e-Rapor SMK)
        Route::prefix('rapor-pkl')->name('rapor-pkl.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Hubin\RaporPklController::class, 'index'])->name('index');
            Route::post('/apply-bulk-meta', [\App\Http\Controllers\Hubin\RaporPklController::class, 'applyBulkMeta'])->name('apply-bulk-meta');
            Route::get('/cetak-gabungan', [\App\Http\Controllers\Hubin\RaporPklController::class, 'bulkPdf'])->name('bulk-pdf');
            Route::get('/{siswa}/edit', [\App\Http\Controllers\Hubin\RaporPklController::class, 'edit'])->name('edit');
            Route::put('/{siswa}', [\App\Http\Controllers\Hubin\RaporPklController::class, 'update'])->name('update');
            Route::post('/{siswa}/sync', [\App\Http\Controllers\Hubin\RaporPklController::class, 'syncMetadata'])->name('sync');
            Route::get('/{siswa}/pdf', [\App\Http\Controllers\Hubin\RaporPklController::class, 'pdf'])->name('pdf');
        });
    });

    // Grup Route untuk Guru Pembimbing (bisa diakses Guru Kelas)
    Route::prefix('pembimbing-prakerin')->name('pembimbing-prakerin.')->group(function () {
        Route::get('/monitoring', [MonitoringPembimbingController::class, 'index'])->name('monitoring.index');
        Route::get('/monitoring/{penempatan}', [MonitoringPembimbingController::class, 'show'])->name('monitoring.show');
        Route::patch('/monitoring/jurnal/{jurnal}', [MonitoringPembimbingController::class, 'updateJurnal'])->name('monitoring.updateJurnal');
        Route::get('/konsultasi', [\App\Http\Controllers\Prakerin\KonsultasiController::class, 'index'])->name('konsultasi.index');
        Route::post('/konsultasi', [\App\Http\Controllers\Prakerin\KonsultasiController::class, 'store'])->name('konsultasi.store');
        Route::get('/laporan', [\App\Http\Controllers\Prakerin\LaporanBimbinganController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{laporan}/file', [\App\Http\Controllers\Prakerin\LaporanBimbinganController::class, 'file'])->name('laporan.file');
        Route::patch('/laporan/{laporan}', [\App\Http\Controllers\Prakerin\LaporanBimbinganController::class, 'update'])->name('laporan.update');

        // Bimbingan Laporan Prakerin Baru (Pembimbing: Validasi TTD Digital, Editor Anotasi, Berita Acara QR, ACC Final)
        Route::prefix('bimbingan-laporan')->name('bimbingan-laporan.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'index'])->name('index');
            Route::get('/detail/{laporan}', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'detailSiswa'])->name('detail');
            Route::post('/review-judul/{laporan}', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'reviewJudul'])->name('review-judul');
            Route::post('/batalkan-acc-judul/{laporan}', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'batalkanAccJudul'])->name('batalkan-acc-judul');
            Route::post('/tahap/{laporan}', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'tambahTahap'])->name('tambah-tahap');
            Route::delete('/tahap/{tahap}', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'hapusTahap'])->name('hapus-tahap');
            Route::post('/tahap/{tahap}/batalkan-acc', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'batalkanAccTahap'])->name('batalkan-acc-tahap');
            Route::get('/tahap/{tahap}/annotator', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'editorAnotasi'])->name('annotator');
            Route::post('/tahap/{tahap}/anotasi', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'simpanAnotasi'])->name('simpan-anotasi');
            Route::post('/tahap/{tahap}/ai-koreksi', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'aiKoreksi'])->name('ai-koreksi');
            Route::delete('/anotasi/{anotasi}', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'hapusAnotasi'])->name('hapus-anotasi');
            Route::post('/tahap/{tahap}/selesaikan-review', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'selesaikanReview'])->name('selesaikan-review');
            Route::post('/acc-final/{laporan}', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'accFinal'])->name('acc-final');
            Route::get('/tahap/{tahap}/berita-acara', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'unduhBeritaAcara'])->name('berita-acara');
            Route::get('/berita-acara-item/{beritaAcara}', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'unduhBeritaAcaraItem'])->name('berita-acara.item');
            Route::get('/judul/{judul}/berita-acara', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'unduhBeritaAcaraJudul'])->name('berita-acara-judul');
            Route::get('/riwayat-pdf/{laporan}', [\App\Http\Controllers\Pembimbing\BimbinganLaporanController::class, 'unduhRiwayatPdf'])->name('riwayat-pdf');
        });
    });

    // Grup Route Monitoring Bimbingan Laporan Prakerin (Hubin, Super Admin, Operator, Wali Kelas, Kepala Sekolah, Kurikulum)
    Route::middleware(['auth', 'role:Hubin Sinergi UP dan Alumni|Super Admin|Operator|Wali Kelas|Kepala Sekolah|Kurikulum'])
        ->prefix('monitoring/bimbingan-laporan')
        ->name('monitoring.bimbingan-laporan.')
        ->group(function () {
            Route::get('/', [\App\Http\Controllers\Monitoring\BimbinganLaporanMonitoringController::class, 'index'])->name('index');
            Route::get('/review-terakhir/{laporan}', [\App\Http\Controllers\Monitoring\BimbinganLaporanMonitoringController::class, 'lihatReviewTerakhir'])->name('review-terakhir');
            Route::get('/riwayat-pdf/{laporan}', [\App\Http\Controllers\Monitoring\BimbinganLaporanMonitoringController::class, 'unduhRiwayatPdf'])->name('riwayat-pdf');
        });

    // Grup Route untuk Super Admin
    Route::middleware(['role:Super Admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
        Route::get('/aplikasi-sso', [\App\Http\Controllers\Admin\SsoApplicationController::class, 'index'])->name('sso-applications.index');
        Route::post('/aplikasi-sso', [\App\Http\Controllers\Admin\SsoApplicationController::class, 'store'])->name('sso-applications.store');
        Route::put('/aplikasi-sso/{ssoApplication}', [\App\Http\Controllers\Admin\SsoApplicationController::class, 'update'])->name('sso-applications.update');
        Route::patch('/aplikasi-sso/{ssoApplication}/status', [\App\Http\Controllers\Admin\SsoApplicationController::class, 'toggle'])->name('sso-applications.toggle');
        Route::post('/aplikasi-sso/{ssoApplication}/secret', [\App\Http\Controllers\Admin\SsoApplicationController::class, 'regenerateSecret'])->name('sso-applications.secret');
        Route::delete('/aplikasi-sso/{ssoApplication}', [\App\Http\Controllers\Admin\SsoApplicationController::class, 'destroy'])->name('sso-applications.destroy');

        // Google Workspace for Education Integration
        Route::get('/google-workspace', [\App\Http\Controllers\Admin\GoogleWorkspaceController::class, 'index'])->name('google-workspace.index');
        Route::post('/google-workspace/settings', [\App\Http\Controllers\Admin\GoogleWorkspaceController::class, 'saveSettings'])->name('google-workspace.settings.save');
        Route::post('/google-workspace/test-connection', [\App\Http\Controllers\Admin\GoogleWorkspaceController::class, 'testConnection'])->name('google-workspace.test');
        Route::post('/google-workspace/refresh-directory', [\App\Http\Controllers\Admin\GoogleWorkspaceController::class, 'refreshDirectory'])->name('google-workspace.refresh');
        Route::post('/google-workspace/users', [\App\Http\Controllers\Admin\GoogleWorkspaceController::class, 'createAccount'])->name('google-workspace.users.store');
        Route::post('/google-workspace/users/reset-password', [\App\Http\Controllers\Admin\GoogleWorkspaceController::class, 'resetPassword'])->name('google-workspace.users.reset-password');
        Route::post('/google-workspace/users/toggle-suspend', [\App\Http\Controllers\Admin\GoogleWorkspaceController::class, 'toggleSuspend'])->name('google-workspace.users.toggle-suspend');
        Route::get('/dashboard', [\App\Http\Controllers\Admin\SuperAdminDashboardController::class, 'index'])->name('dashboard.index');
        Route::get('/settings', [SuperAdminController::class, 'settings'])->name('settings');
        Route::get('/settings/login-preview', [SuperAdminController::class, 'previewLogin'])->name('settings.login-preview');
        Route::post('/settings', [SuperAdminController::class, 'updateSettings'])->name('settings.update');
        Route::post('/roles/kaur-sarpra/provision', \App\Http\Controllers\Admin\KaurSarpraRoleProvisioningController::class)
            ->name('roles.kaur-sarpra.provision');
        Route::get('/landing-popup', [LandingPopupController::class, 'edit'])->name('landing-popup.edit');
        Route::put('/landing-popup', [LandingPopupController::class, 'update'])->name('landing-popup.update');
        Route::get('/spmb/biaya', [\App\Http\Controllers\Admin\SpmbFeeController::class, 'index'])->name('spmb-fees.index');
        Route::put('/spmb/biaya/pengaturan', [\App\Http\Controllers\Admin\SpmbFeeController::class, 'updateSettings'])->name('spmb-fees.settings.update');
        Route::post('/spmb/biaya', [\App\Http\Controllers\Admin\SpmbFeeController::class, 'store'])->name('spmb-fees.store');
        Route::put('/spmb/biaya/{spmbFee}', [\App\Http\Controllers\Admin\SpmbFeeController::class, 'update'])->name('spmb-fees.update');
        Route::delete('/spmb/biaya/{spmbFee}', [\App\Http\Controllers\Admin\SpmbFeeController::class, 'destroy'])->name('spmb-fees.destroy');
        Route::get('/landing-page', [\App\Http\Controllers\Admin\LandingPageManagementController::class, 'index'])->name('landing-page.index');
        Route::post('/landing-page/slides', [\App\Http\Controllers\Admin\LandingPageManagementController::class, 'storeSlide'])->name('landing-page.slides.store');
        Route::put('/landing-page/slides/{slide}', [\App\Http\Controllers\Admin\LandingPageManagementController::class, 'updateSlide'])->name('landing-page.slides.update');
        Route::delete('/landing-page/slides/{slide}', [\App\Http\Controllers\Admin\LandingPageManagementController::class, 'destroySlide'])->name('landing-page.slides.destroy');
        Route::post('/landing-page/tickers', [\App\Http\Controllers\Admin\LandingPageManagementController::class, 'storeTicker'])->name('landing-page.tickers.store');
        Route::put('/landing-page/tickers/{ticker}', [\App\Http\Controllers\Admin\LandingPageManagementController::class, 'updateTicker'])->name('landing-page.tickers.update');
        Route::delete('/landing-page/tickers/{ticker}', [\App\Http\Controllers\Admin\LandingPageManagementController::class, 'destroyTicker'])->name('landing-page.tickers.destroy');

        // Permission Management
        Route::get('/permissions', [PermissionManagementController::class, 'index'])->name('permissions.index');
        Route::post('/permissions', [PermissionManagementController::class, 'store'])->name('permissions.store');
        Route::delete('/permissions/{permission}', [PermissionManagementController::class, 'destroy'])->name('permissions.destroy');
        Route::get('/permissions/{role}', [PermissionManagementController::class, 'getRolePermissions'])->name('permissions.get');
        Route::post('/permissions/{role}', [PermissionManagementController::class, 'syncPermissions'])->name('permissions.sync');

        // Pengaturan tampilan dan urutan menu per role
        Route::get('/pengaturan-menu', [\App\Http\Controllers\Admin\RoleMenuController::class, 'index'])->name('role-menus.index');
        Route::put('/pengaturan-menu/{role}', [\App\Http\Controllers\Admin\RoleMenuController::class, 'update'])->name('role-menus.update');
        Route::delete('/pengaturan-menu/{role}', [\App\Http\Controllers\Admin\RoleMenuController::class, 'reset'])->name('role-menus.reset');

        // System Update
        Route::get('/system-update', [SystemUpdateController::class, 'index'])->name('system-update.index');
        Route::post('/system-update/deploy', [SystemUpdateController::class, 'deploy'])->name('system-update.deploy');

        // Repository bahan praktikum
        Route::get('/repository', [\App\Http\Controllers\Admin\RepositoryController::class, 'index'])->name('repository.index');
        Route::put('/repository/settings', [\App\Http\Controllers\Admin\RepositoryController::class, 'updateSettings'])->name('repository.settings.update');
        Route::post('/repository/uploads', [\App\Http\Controllers\Admin\RepositoryUploadController::class, 'initialize'])->name('repository.uploads.initialize');
        Route::put('/repository/uploads/{upload}/chunks/{index}', [\App\Http\Controllers\Admin\RepositoryUploadController::class, 'chunk'])->whereNumber('index')->name('repository.uploads.chunk');
        Route::post('/repository/uploads/{upload}/complete', [\App\Http\Controllers\Admin\RepositoryUploadController::class, 'complete'])->name('repository.uploads.complete');
        Route::delete('/repository/uploads/{upload}', [\App\Http\Controllers\Admin\RepositoryUploadController::class, 'cancel'])->name('repository.uploads.cancel');
        Route::patch('/repository/files/{repositoryFile}', [\App\Http\Controllers\Admin\RepositoryController::class, 'update'])->name('repository.files.update');
        Route::delete('/repository/files/{repositoryFile}', [\App\Http\Controllers\Admin\RepositoryController::class, 'destroy'])->name('repository.files.destroy');

        // Sinkronisasi Aset
        Route::get('/asset-sync', [AssetSyncController::class, 'index'])->name('asset-sync.index');
        Route::post('/asset-sync', [AssetSyncController::class, 'sync'])->name('asset-sync.process');

        // Manajemen Berita
        Route::post('/berita/extract-social', [BeritaController::class, 'extractSocialUrl'])->name('berita.extract-social');
        Route::post('/berita/generate-ai', [BeritaController::class, 'generateWithAi'])->name('berita.generate-ai');
        Route::resource('berita', BeritaController::class)
            ->parameters(['berita' => 'berita'])
            ->except(['show']);
        Route::get('/berita-comments', [\App\Http\Controllers\Admin\BeritaCommentController::class, 'index'])->name('berita-comments.index');
        Route::patch('/berita-comments/{comment}/moderate', [\App\Http\Controllers\Admin\BeritaCommentController::class, 'moderate'])->name('berita-comments.moderate');
        Route::delete('/berita-comments/{comment}', [\App\Http\Controllers\Admin\BeritaCommentController::class, 'destroy'])->name('berita-comments.destroy');

        // Stella AI Settings
        Route::get('/stella-ai-settings', [\App\Http\Controllers\StellaAiController::class, 'aiSettings'])->name('stella-ai.settings');
        Route::post('/stella-ai-settings', [\App\Http\Controllers\StellaAiController::class, 'updateAiSettings'])->name('stella-ai.settings.update');
        Route::post('/stella-ai-test', [\App\Http\Controllers\StellaAiController::class, 'testConnection'])->name('stella-ai.test');
        Route::post('/stella-ai-image-test', [\App\Http\Controllers\StellaAiController::class, 'testImageConnection'])->name('stella-ai.image.test');
        Route::post('/stella-ai-models', [\App\Http\Controllers\StellaAiController::class, 'discoverModels'])->name('stella-ai.models');

        // WhatsApp Gateway Management
        Route::get('/whatsapp-gateway', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'index'])->name('whatsapp-gateway.index');
        Route::get('/whatsapp-gateway/devices-data', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'getDevicesData'])->name('whatsapp-gateway.devices-data');
        Route::post('/whatsapp-gateway/device', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'storeDevice'])->name('whatsapp-gateway.device.store');
        Route::put('/whatsapp-gateway/device/{device}', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'updateDevice'])->name('whatsapp-gateway.device.update');
        Route::delete('/whatsapp-gateway/device/{device}', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'destroyDevice'])->name('whatsapp-gateway.device.destroy');
        Route::post('/whatsapp-gateway/device/{device}/qr', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'generateQrCode'])->name('whatsapp-gateway.device.qr');
        Route::post('/whatsapp-gateway/device/{device}/connect', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'connect'])->name('whatsapp-gateway.device.connect');
        Route::post('/whatsapp-gateway/device/{device}/disconnect', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'disconnect'])->name('whatsapp-gateway.device.disconnect');
        Route::post('/whatsapp-gateway/send-test', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'sendTestMessage'])->name('whatsapp-gateway.send-test');
        Route::get('/whatsapp-gateway/logs', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'getLogs'])->name('whatsapp-gateway.logs');
        Route::post('/whatsapp-gateway/logs/{log}/resend', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'resendLog'])->name('whatsapp-gateway.logs.resend');
        Route::delete('/whatsapp-gateway/logs/clear', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'clearLogs'])->name('whatsapp-gateway.logs.clear');
        Route::post('/whatsapp-gateway/templates', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'saveTemplates'])->name('whatsapp-gateway.templates.save');
        Route::put('/whatsapp-gateway/fingerprint-notifications', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'saveFingerprintNotificationSettings'])->name('whatsapp-gateway.fingerprint-notifications.update');
        Route::post('/whatsapp-gateway/fingerprint-notifications/send-now', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'sendFingerprintNotificationsNow'])->name('whatsapp-gateway.fingerprint-notifications.send-now');
        Route::resource('/telegram-bots', \App\Http\Controllers\Admin\TelegramBotController::class)->parameters(['telegram-bots' => 'telegramBot'])->only(['index', 'store', 'update', 'destroy']);
        Route::post('/telegram-bots/{telegramBot}/verify', [\App\Http\Controllers\Admin\TelegramBotController::class, 'verify'])->name('telegram-bots.verify');
        Route::get('/telegram-links/export', [\App\Http\Controllers\Admin\TelegramBotController::class, 'exportExcel'])->name('telegram-links.export');
        Route::post('/telegram-links/{telegramUserLink}/test', [\App\Http\Controllers\Admin\TelegramBotController::class, 'sendTest'])->name('telegram-links.test');
        Route::delete('/telegram-links/{telegramUserLink}', [\App\Http\Controllers\Admin\TelegramBotController::class, 'unlink'])->name('telegram-links.destroy');

        // CCTV internal sekolah
        Route::get('/cctv', [\App\Http\Controllers\Admin\CctvCameraController::class, 'index'])->name('cctv.index');
        Route::post('/cctv', [\App\Http\Controllers\Admin\CctvCameraController::class, 'store'])->name('cctv.store');
        Route::put('/cctv/{camera}', [\App\Http\Controllers\Admin\CctvCameraController::class, 'update'])->name('cctv.update');
        Route::delete('/cctv/{camera}', [\App\Http\Controllers\Admin\CctvCameraController::class, 'destroy'])->name('cctv.destroy');
        Route::post('/cctv/{camera}/sync', [\App\Http\Controllers\Admin\CctvCameraController::class, 'sync'])->name('cctv.sync');
        Route::post('/cctv-sync-all', [\App\Http\Controllers\Admin\CctvCameraController::class, 'syncAll'])->name('cctv.sync-all');

    });

    // QR dan laporan aset: Super Admin serta KAUR SARPRA
    Route::middleware(['role:Super Admin|KAUR SARPRA'])->prefix('super-admin')->name('super-admin.')->group(function () {
        Route::get('/qr-laporan-aset', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'index'])->name('asset-report-qrs.index');
        Route::get('/laporan-aset', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'index'])->name('asset-reports.index');
        Route::post('/gedung-laporan-aset', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'storeBuilding'])->name('asset-report-buildings.store');
        Route::put('/gedung-laporan-aset/{building}', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'updateBuilding'])->name('asset-report-buildings.update');
        Route::delete('/gedung-laporan-aset/{building}', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'destroyBuilding'])->name('asset-report-buildings.destroy');
        Route::post('/ruangan-laporan-aset', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'storeLocation'])->name('asset-report-locations.store');
        Route::put('/ruangan-laporan-aset/{location}', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'updateLocation'])->name('asset-report-locations.update');
        Route::delete('/ruangan-laporan-aset/{location}', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'destroyLocation'])->name('asset-report-locations.destroy');
        Route::get('/qr-laporan-aset-cetak', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'printQr'])->name('asset-report-qrs.print');
        Route::get('/laporan-aset-ekspor/excel', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'exportExcel'])->name('asset-reports.export.excel');
        Route::get('/laporan-aset-ekspor/pdf', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'exportPdf'])->name('asset-reports.export.pdf');
        Route::patch('/laporan-aset/{report}', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'updateReport'])->name('asset-reports.update');
        Route::get('/laporan-aset/{report}/foto', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'photo'])->name('asset-reports.photo');
        Route::get('/laporan-aset/{report}/berita-acara', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'downloadBeritaAcara'])->name('asset-reports.berita-acara');
        Route::put('/laporan-aset/config-ttd', [\App\Http\Controllers\Admin\AssetReportManagementController::class, 'updateSignatureConfig'])->name('asset-reports.signature-config.update');
    });
});

Route::middleware(['auth', 'verified', 'non.student'])
    ->prefix('cctv-live')
    ->name('cctv-live.')
    ->group(function () {
        Route::get('/', [\App\Http\Controllers\CctvLiveController::class, 'index'])->name('index');
        Route::post('/{camera}/token', [\App\Http\Controllers\CctvLiveController::class, 'token'])
            ->middleware('throttle:30,1')
            ->name('token');
    });

// =========================================================
// STELLA AI (Semua Role)
// =========================================================
Route::middleware('auth')->prefix('stella-ai')->name('stella-ai.')->group(function () {
    Route::get('/', [\App\Http\Controllers\StellaAiController::class, 'index'])->name('index');
    Route::post('/conversations', [\App\Http\Controllers\StellaAiController::class, 'createConversation'])->name('conversations.create');
    Route::get('/conversations/{conversationId}/messages', [\App\Http\Controllers\StellaAiController::class, 'getMessages'])->name('conversations.messages');
    Route::patch('/conversations/{conversationId}/model', [\App\Http\Controllers\StellaAiController::class, 'updateConversationModel'])->name('conversations.model');
    Route::post('/send', [\App\Http\Controllers\StellaAiController::class, 'sendMessage'])->name('send');
    Route::delete('/conversations/{conversationId}', [\App\Http\Controllers\StellaAiController::class, 'deleteConversation'])->name('conversations.delete');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::patch('/profile/face', [ProfileController::class, 'updateFaceId'])->name('profile.face.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Teacher Public Portfolio Self-Service Management
    Route::get('/profile/portfolio', [\App\Http\Controllers\Teacher\TeacherPortfolioManagementController::class, 'edit'])->name('teacher.portfolio.edit');
    Route::put('/profile/portfolio', [\App\Http\Controllers\Teacher\TeacherPortfolioManagementController::class, 'updateProfile'])->name('teacher.portfolio.update');
    Route::put('/profile/portfolio/profile', [\App\Http\Controllers\Teacher\TeacherPortfolioManagementController::class, 'updateProfile'])->name('teacher.portfolio.profile.update');
    Route::post('/profile/portfolio/items', [\App\Http\Controllers\Teacher\TeacherPortfolioManagementController::class, 'storePortfolio'])->name('teacher.portfolio.items.store');
    Route::post('/profile/portfolio/projects', [\App\Http\Controllers\Teacher\TeacherPortfolioManagementController::class, 'storePortfolio'])->name('teacher.portfolio.project.store');
    Route::delete('/profile/portfolio/items/{portfolio}', [\App\Http\Controllers\Teacher\TeacherPortfolioManagementController::class, 'destroyPortfolio'])->name('teacher.portfolio.items.destroy');
    Route::delete('/profile/portfolio/projects/{portfolio}', [\App\Http\Controllers\Teacher\TeacherPortfolioManagementController::class, 'destroyPortfolio'])->name('teacher.portfolio.project.destroy');

    // Manajemen Pegawai (Operator & KAUR SDM)
    Route::middleware(['role:Operator|KAUR SDM'])->group(function () {
        Route::get('/manajemen-pegawai', [\App\Http\Controllers\Shared\ManajemenPegawaiController::class, 'index'])->name('manajemen-pegawai.index');
        Route::post('/manajemen-pegawai', [\App\Http\Controllers\Shared\ManajemenPegawaiController::class, 'store'])->name('manajemen-pegawai.store');
        Route::put('/manajemen-pegawai/{user}', [\App\Http\Controllers\Shared\ManajemenPegawaiController::class, 'update'])->name('manajemen-pegawai.update');
        Route::delete('/manajemen-pegawai/{user}', [\App\Http\Controllers\Shared\ManajemenPegawaiController::class, 'destroy'])->name('manajemen-pegawai.destroy');
        Route::get('/manajemen-pegawai/download-template', [\App\Http\Controllers\Shared\ManajemenPegawaiController::class, 'downloadTemplate'])->name('manajemen-pegawai.download-template');
        Route::post('/manajemen-pegawai/import-update', [\App\Http\Controllers\Shared\ManajemenPegawaiController::class, 'importUpdate'])->name('manajemen-pegawai.import-update');
    });

    // Dapodik Guru (Operator & KAUR SDM)
    Route::middleware(['role:Operator|KAUR SDM'])->group(function () {
        Route::post('/dapodik-guru/import', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'import'])->name('dapodik-guru.import');
        Route::get('/dapodik-guru', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'index'])->name('dapodik-guru.index');
        Route::get('/dapodik-guru/create', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'create'])->name('dapodik-guru.create');
        Route::post('/dapodik-guru', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'store'])->name('dapodik-guru.store');
        Route::patch('/dapodik-guru/{dapodikGuru}/mapping', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'updateMapping'])->name('dapodik-guru.mapping.update');
        Route::get('/dapodik-guru/{dapodikGuru}', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'show'])->name('dapodik-guru.show');
        Route::get('/dapodik-guru/{dapodikGuru}/edit', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'edit'])->name('dapodik-guru.edit');
        Route::put('/dapodik-guru/{dapodikGuru}', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'update'])->name('dapodik-guru.update');

        Route::post('/dapodik-tpa/import', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'import'])->name('dapodik-tpa.import');
        Route::post('/dapodik-tpa/sinkronkan-akun', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'syncTpaAccounts'])->name('dapodik-tpa.accounts.sync');
        Route::get('/dapodik-tpa', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'index'])->name('dapodik-tpa.index');
        Route::get('/dapodik-tpa/create', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'create'])->name('dapodik-tpa.create');
        Route::post('/dapodik-tpa', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'store'])->name('dapodik-tpa.store');
        Route::patch('/dapodik-tpa/{dapodikGuru}/mapping', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'updateMapping'])->name('dapodik-tpa.mapping.update');
        Route::patch('/dapodik-tpa/{dapodikGuru}/account', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'reconcileTpaAccount'])->name('dapodik-tpa.account.reconcile');
        Route::post('/dapodik-tpa/{dapodikGuru}/account', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'createTpaAccount'])->name('dapodik-tpa.account.create');
        Route::delete('/dapodik-tpa/{dapodikGuru}', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'destroyTpa'])->name('dapodik-tpa.destroy');
        Route::get('/dapodik-tpa/{dapodikGuru}', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'show'])->name('dapodik-tpa.show');
        Route::get('/dapodik-tpa/{dapodikGuru}/edit', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'edit'])->name('dapodik-tpa.edit');
        Route::put('/dapodik-tpa/{dapodikGuru}', [\App\Http\Controllers\Shared\DapodikGuruController::class, 'update'])->name('dapodik-tpa.update');
    });

    Route::middleware('role:Super Admin|KAUR SDM')->group(function () {
        Route::get('/jadwal-guru-piket', [\App\Http\Controllers\Shared\GuruPiketScheduleController::class, 'index'])
            ->name('guru-piket-schedules.index');
        Route::put('/jadwal-guru-piket', [\App\Http\Controllers\Shared\GuruPiketScheduleController::class, 'update'])
            ->name('guru-piket-schedules.update');
    });

    Route::middleware('role:Super Admin|KAUR SDM')->prefix('teacher-activity')->name('teacher-activity.')->group(function () {
        Route::get('/', [\App\Http\Controllers\SDM\TeacherActivityController::class, 'index'])->name('index');
        Route::patch('/{teacher}/employment', [\App\Http\Controllers\SDM\TeacherActivityController::class, 'updateEmployment'])->name('employment.update');
        Route::patch('/{teacher}/category', [\App\Http\Controllers\SDM\TeacherActivityController::class, 'updateCategory'])->name('category.update');
        Route::patch('/{teacher}/phone', [\App\Http\Controllers\SDM\TeacherActivityController::class, 'updatePhone'])
            ->middleware('role:Super Admin')
            ->name('phone.update');
        Route::patch('/{teacher}', [\App\Http\Controllers\SDM\TeacherActivityController::class, 'update'])->name('update');
    });

    // Fingerprint GF1600 / ZKTeco (Super Admin, Operator, KAUR SDM)
    Route::middleware(['role:Super Admin|Operator|KAUR SDM'])->prefix('fingerprint')->name('fingerprint.')->group(function () {
        Route::get('/', [\App\Http\Controllers\FingerprintController::class, 'index'])->name('index');
        Route::middleware(['role:Super Admin'])->group(function () {
            Route::get('/create', [\App\Http\Controllers\FingerprintController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\FingerprintController::class, 'store'])->name('store');
        });
        Route::get('/time-settings', [\App\Http\Controllers\FingerprintController::class, 'timeSettings'])->name('time-settings');
        Route::put('/time-settings', [\App\Http\Controllers\FingerprintController::class, 'updateTimeSettings'])->name('time-settings.update');
        Route::put('/auto-sync-settings', [\App\Http\Controllers\FingerprintController::class, 'updateAutoSyncSettings'])
            ->middleware('role:Super Admin|KAUR SDM')
            ->name('auto-sync-settings.update');
        Route::put('/security-shift-settings', [\App\Http\Controllers\FingerprintController::class, 'updateSecurityShiftSettings'])->name('security-shift-settings.update');
        Route::get('/mappings', [\App\Http\Controllers\FingerprintController::class, 'mappings'])->name('mappings');
        Route::get('/logs', [\App\Http\Controllers\FingerprintController::class, 'logs'])->name('logs');
        Route::get('/monitoring', [\App\Http\Controllers\FingerprintController::class, 'monitoring'])->name('monitoring');
        Route::get('/monitoring/export', [\App\Http\Controllers\FingerprintController::class, 'exportMonitoring'])->name('monitoring.export');
        Route::get('/analysis', [\App\Http\Controllers\FingerprintController::class, 'attendanceAnalysis'])->name('analysis');
        Route::get('/analysis/{user}/pdf', [\App\Http\Controllers\FingerprintController::class, 'attendanceAnalysisPdf'])->name('analysis.pdf');
        Route::middleware('role:Super Admin|KAUR SDM')->prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [\App\Http\Controllers\FingerprintAttendanceReportController::class, 'index'])->name('index');
            Route::get('/monthly', [\App\Http\Controllers\FingerprintAttendanceReportController::class, 'monthly'])->name('monthly');
            Route::get('/daily', [\App\Http\Controllers\FingerprintAttendanceReportController::class, 'daily'])->name('daily');
        });
        Route::middleware(['role:Super Admin'])->group(function () {
            Route::get('/manual-attendances', [\App\Http\Controllers\FingerprintController::class, 'manualAttendances'])->name('manual-attendances');
            Route::post('/manual-attendances', [\App\Http\Controllers\FingerprintController::class, 'storeManualAttendance'])->name('manual-attendances.store');
            Route::patch('/manual-attendances/{attendance}', [\App\Http\Controllers\FingerprintController::class, 'updateManualAttendance'])->name('manual-attendances.update');
        });
        Route::get('/logs/{user}', [\App\Http\Controllers\FingerprintController::class, 'attendanceDetail'])->name('logs.detail');
        Route::patch('/mappings/{fingerprintUser}', [\App\Http\Controllers\FingerprintController::class, 'updateMapping'])->name('mappings.update');
        Route::middleware(['role:Super Admin'])->group(function () {
            Route::get('/{fingerprint}/edit', [\App\Http\Controllers\FingerprintController::class, 'edit'])->whereNumber('fingerprint')->name('edit');
            Route::put('/{fingerprint}', [\App\Http\Controllers\FingerprintController::class, 'update'])->whereNumber('fingerprint')->name('update');
            Route::delete('/{fingerprint}', [\App\Http\Controllers\FingerprintController::class, 'destroy'])->whereNumber('fingerprint')->name('destroy');
        });
        Route::post('/{id}/test-connection', [\App\Http\Controllers\FingerprintController::class, 'testConnection'])->name('test-connection');
        Route::post('/{id}/sync-users', [\App\Http\Controllers\FingerprintController::class, 'syncUsers'])->name('sync-users');
        Route::post('/{id}/sync-attendances', [\App\Http\Controllers\FingerprintController::class, 'syncAttendances'])->name('sync-attendances');
        Route::get('/sync-progress/{progressId}', [\App\Http\Controllers\FingerprintController::class, 'syncProgress'])->name('sync-progress');
    });

    Route::middleware(['role:Petugas UKS', 'permission:view uks dashboard'])->prefix('uks')->name('uks.')->group(function () {
        Route::get('/rekam-medis/laporan', [\App\Http\Controllers\Uks\UksMedicalRecordController::class, 'report'])->middleware('permission:view uks reports')->name('records.report');
        Route::get('/rekam-medis/{record}/surat-sakit', [\App\Http\Controllers\Uks\UksMedicalRecordController::class, 'sickNote'])->middleware('permission:manage uks medical records')->name('records.sick-note');
        Route::get('/rekam-medis/{record}/rujukan', [\App\Http\Controllers\Uks\UksMedicalRecordController::class, 'referral'])->middleware('permission:manage uks medical records')->name('records.referral');
        Route::post('/rekam-medis/{record}/rujukan', [\App\Http\Controllers\Uks\UksMedicalRecordController::class, 'convertToReferral'])->middleware('permission:manage uks medical records')->name('records.convert-referral');
        Route::post('/rekam-medis/{record}/dipulangkan', [\App\Http\Controllers\Uks\UksMedicalRecordController::class, 'convertToHome'])->middleware('permission:manage uks medical records')->name('records.convert-home');
        Route::post('/rekam-medis/{record}/sign', [\App\Http\Controllers\Uks\UksMedicalRecordController::class, 'sign'])->middleware('permission:manage uks medical records')->name('records.sign');
        Route::resource('rekam-medis', \App\Http\Controllers\Uks\UksMedicalRecordController::class)
            ->parameters(['rekam-medis' => 'record'])
            ->names('records')
            ->except(['create', 'edit'])
            ->middleware('permission:manage uks medical records');
        Route::get('/tes-mata/{eyeExam}/resume', [\App\Http\Controllers\Uks\UksEyeExamController::class, 'resume'])->middleware('permission:manage uks medical records')->name('eye-exams.resume');
        Route::post('/tes-mata/{eyeExam}/sign', [\App\Http\Controllers\Uks\UksEyeExamController::class, 'sign'])->middleware('permission:manage uks medical records')->name('eye-exams.sign');
        Route::resource('tes-mata', \App\Http\Controllers\Uks\UksEyeExamController::class)
            ->parameters(['tes-mata' => 'eyeExam'])
            ->names('eye-exams')
            ->only(['index', 'store', 'show'])
            ->middleware('permission:manage uks medical records');
    });

    // Monitoring Keterlambatan Shared
    Route::get('/monitoring-keterlambatan', [\App\Http\Controllers\Shared\MonitoringKeterlambatanController::class, 'index'])
        ->name('monitoring-keterlambatan.index');
    Route::get('/monitoring-keterlambatan/export', [\App\Http\Controllers\Shared\MonitoringKeterlambatanController::class, 'export'])
        ->name('monitoring-keterlambatan.export');
    Route::get('/monitoring-keterlambatan/{keterlambatan}', [\App\Http\Controllers\Shared\MonitoringKeterlambatanController::class, 'show'])
        ->name('monitoring-keterlambatan.show');
    Route::get('/monitoring-keterlambatan/{keterlambatan}/print-slip', [\App\Http\Controllers\Shared\MonitoringKeterlambatanController::class, 'printSlip'])
        ->name('monitoring-keterlambatan.print-slip');

    // Change Log
    Route::get('/changelog', [\App\Http\Controllers\Shared\ChangeLogController::class, 'index'])->name('changelog.index');

    // Notifications
    Route::prefix('notifications')->name('shared.notifications.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Shared\NotificationController::class, 'index'])->name('index');
        Route::get('/{id}/read', [\App\Http\Controllers\Shared\NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/mark-all-as-read', [\App\Http\Controllers\Shared\NotificationController::class, 'markAllAsRead'])->name('mark-all');
    });

    // Survey Questionnaire Features
    Route::prefix('surveys')->name('surveys.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Survey\SurveyController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Survey\SurveyController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Survey\SurveyController::class, 'store'])->name('store');
        Route::get('/{survey}/edit', [\App\Http\Controllers\Survey\SurveyController::class, 'edit'])->name('edit');
        Route::put('/{survey}', [\App\Http\Controllers\Survey\SurveyController::class, 'update'])->name('update');
        Route::delete('/{survey}', [\App\Http\Controllers\Survey\SurveyController::class, 'destroy'])->name('destroy');
        Route::post('/{survey}/duplicate', [\App\Http\Controllers\Survey\SurveyController::class, 'duplicate'])->name('duplicate');

        // Survey Responding
        Route::get('/{survey}/take', [\App\Http\Controllers\Survey\SurveyController::class, 'show'])->name('show');
        Route::post('/{survey}/respond', [\App\Http\Controllers\Survey\SurveyController::class, 'submitResponse'])->name('submit');

        // Survey Results & Analytics
        Route::get('/{survey}/results', [\App\Http\Controllers\Survey\SurveyController::class, 'results'])->name('results');
        Route::get('/{survey}/export/excel', [\App\Http\Controllers\Survey\SurveyController::class, 'exportExcel'])->name('export.excel');
        Route::get('/{survey}/export/pdf', [\App\Http\Controllers\Survey\SurveyController::class, 'exportPdf'])->name('export.pdf');

        // Survey Collaboration / Share
        Route::get('/{survey}/shares', [\App\Http\Controllers\Survey\SurveyShareController::class, 'index'])->name('shares.index');
        Route::post('/{survey}/shares', [\App\Http\Controllers\Survey\SurveyShareController::class, 'store'])->name('shares.store');
        Route::patch('/{survey}/shares/{user}', [\App\Http\Controllers\Survey\SurveyShareController::class, 'update'])->name('shares.update');
        Route::delete('/{survey}/shares/{user}', [\App\Http\Controllers\Survey\SurveyShareController::class, 'destroy'])->name('shares.destroy');
    });

    // Penilaian Kinerja / Kuesioner Semester
    Route::prefix('penilaian')->name('penilaian.')->group(function () {
        Route::get('/', [\App\Http\Controllers\AssessmentController::class, 'index'])->name('index');
        Route::get('/isi/{instrument}/{targetType}/{targetId}', [\App\Http\Controllers\AssessmentController::class, 'take'])->name('take');
        Route::post('/isi/{instrument}/{targetType}/{targetId}', [\App\Http\Controllers\AssessmentController::class, 'submit'])->name('submit');

        Route::middleware('role:Operator|Super Admin|KAUR SDM')->group(function () {
            Route::get('/settings/periode', [\App\Http\Controllers\AssessmentController::class, 'settings'])->name('settings');
            Route::post('/settings/periode', [\App\Http\Controllers\AssessmentController::class, 'storePeriod'])->name('periods.store');
            Route::put('/settings/periode/{period}', [\App\Http\Controllers\AssessmentController::class, 'updatePeriod'])->name('periods.update');
            Route::post('/settings/periode/{period}/notify', [\App\Http\Controllers\AssessmentController::class, 'notifyPeriod'])->name('periods.notify');

            Route::get('/settings/instrumen', [\App\Http\Controllers\AssessmentController::class, 'instruments'])->name('instruments');
            Route::post('/settings/instrumen', [\App\Http\Controllers\AssessmentController::class, 'storeInstrument'])->name('instruments.store');
            Route::post('/settings/instrumen/{instrument}/questions', [\App\Http\Controllers\AssessmentController::class, 'storeQuestion'])->name('questions.store');
            Route::delete('/settings/questions/{question}', [\App\Http\Controllers\AssessmentController::class, 'deleteQuestion'])->name('questions.destroy');
            Route::post('/settings/instrumen/{instrument}/import', [\App\Http\Controllers\AssessmentController::class, 'importQuestions'])->name('questions.import');

            Route::get('/report', [\App\Http\Controllers\AssessmentController::class, 'report'])->name('report');
            Route::get('/report/pdf', [\App\Http\Controllers\AssessmentController::class, 'reportPdf'])->name('report.pdf');
            Route::get('/sertifikat/{period}/{targetKind}/{targetId}', [\App\Http\Controllers\AssessmentController::class, 'certificate'])->name('certificate');
        });
    });
});

Route::post('/switch-role', [\App\Http\Controllers\RoleSwitchController::class, 'switch'])
    ->name('role.switch')
    ->middleware('auth');

// Stella Access Card Login Routes
Route::get('/stella-login', [\App\Http\Controllers\Auth\StellaLoginController::class, 'showScanPage'])->name('stella-login');
Route::post('/stella-login', [\App\Http\Controllers\Auth\StellaLoginController::class, 'login'])->name('stella-login.submit');

// Face ID Login Routes
Route::post('/face-login', [\App\Http\Controllers\Auth\FaceLoginController::class, 'login'])->name('face-login.submit');

// Group Route for Tata Usaha
Route::middleware(['auth', 'role:Tata Usaha', 'permission:view tu dashboard'])->prefix('tu')->name('tu.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\TU\CorrespondenceController::class, 'dashboard'])->name('dashboard.index');

    // Incoming Letters
    Route::get('/incoming', [\App\Http\Controllers\TU\CorrespondenceController::class, 'incomingIndex'])->name('incoming.index');

    // Outgoing Letters
    Route::get('/outgoing', [\App\Http\Controllers\TU\CorrespondenceController::class, 'outgoingIndex'])->name('outgoing.index');
    Route::post('/outgoing', [\App\Http\Controllers\TU\CorrespondenceController::class, 'storeOutgoing'])->name('outgoing.store');

    // Letter Requests (Management)
    Route::get('/requests', [\App\Http\Controllers\TU\LetterRequestController::class, 'index'])->name('requests.index');
    Route::post('/requests/{letterRequest}/approve', [\App\Http\Controllers\TU\LetterRequestController::class, 'approve'])->name('requests.approve');
    Route::post('/requests/{letterRequest}/reject', [\App\Http\Controllers\TU\LetterRequestController::class, 'reject'])->name('requests.reject');
    Route::get('/requests/{letterRequest}/download', [\App\Http\Controllers\TU\LetterRequestController::class, 'download'])->name('requests.download');
    Route::get('/requests/{letterRequest}/print', [\App\Http\Controllers\TU\LetterRequestController::class, 'print'])->name('requests.print');
});

// Letter Request Route for Teachers/Staff
Route::middleware(['auth', 'permission:manage tu letter requests'])->group(function () {
    Route::get('/layanan-persuratan/request', [\App\Http\Controllers\TU\LetterRequestController::class, 'create'])->name('correspondence.request');
    Route::post('/layanan-persuratan/request', [\App\Http\Controllers\TU\LetterRequestController::class, 'store'])->name('correspondence.request.store');
});

// ============================================================
// FOOD ORDER SYSTEM (Untuk Semua Role, tapi biasanya bukan Kantin)
// ============================================================
Route::middleware(['auth'])->prefix('pesan-makanan')->name('food-order.')->group(function () {
    Route::get('/', [\App\Http\Controllers\FoodOrderController::class, 'index'])->name('index');
    Route::get('/kantin/{id}', [\App\Http\Controllers\FoodOrderController::class, 'kantin'])->name('kantin');
    Route::post('/checkout', [\App\Http\Controllers\FoodOrderController::class, 'checkout'])->name('checkout');
    Route::get('/success/{order}', [\App\Http\Controllers\FoodOrderController::class, 'success'])->name('success');
    Route::get('/history', [\App\Http\Controllers\FoodOrderController::class, 'history'])->name('history');
});

// Group Route for Kantin
Route::middleware(['auth', 'role:Kantin', 'permission:view kantin dashboard'])->prefix('kantin')->name('kantin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Kantin\DashboardController::class, 'index'])->name('dashboard.index');
    Route::resource('menu', \App\Http\Controllers\KantinMenuController::class)->except(['show']);

    // Kantin Settings
    Route::get('/settings', [\App\Http\Controllers\KantinProfileController::class, 'edit'])->name('settings.index');
    Route::patch('/settings', [\App\Http\Controllers\KantinProfileController::class, 'update'])->name('settings.update');

    // Kantin Orders
    Route::get('/orders', [\App\Http\Controllers\KantinOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [\App\Http\Controllers\KantinOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('/orders/{order}/receipt', [\App\Http\Controllers\KantinOrderController::class, 'printReceipt'])->name('orders.receipt');

    // API for notification
    Route::get('/api/orders/pending-count', [\App\Http\Controllers\KantinOrderController::class, 'pendingCount'])->name('api.orders.pending-count');
});

require __DIR__.'/auth.php';

// ============================================================
// KAPRODI
// ============================================================
Route::middleware(['auth', 'role:Kaprodi'])->prefix('kaprodi')->name('kaprodi.')->group(function () {
    Route::prefix('ukk')->name('ukk.')->group(function () {
        // Set UKK
        Route::get('/set-ukk', [\App\Http\Controllers\Kaprodi\UkkController::class, 'index'])->name('index');
        Route::post('/set-ukk', [\App\Http\Controllers\Kaprodi\UkkController::class, 'store'])->name('store');
        Route::put('/set-ukk/{ujian}', [\App\Http\Controllers\Kaprodi\UkkController::class, 'update'])->name('update');
        Route::delete('/set-ukk/{ujian}', [\App\Http\Controllers\Kaprodi\UkkController::class, 'destroy'])->name('destroy');
        Route::get('/rombel-by-jurusan', [\App\Http\Controllers\Kaprodi\UkkController::class, 'getRombel'])->name('rombel-by-jurusan');

        // Set Instrumen Penilaian
        Route::get('/instrumen', [\App\Http\Controllers\Kaprodi\InstrumenController::class, 'index'])->name('instrumen.index');
        Route::get('/instrumen/create', [\App\Http\Controllers\Kaprodi\InstrumenController::class, 'create'])->name('instrumen.create');
        Route::get('/instrumen/template-soal', [\App\Http\Controllers\Kaprodi\InstrumenController::class, 'downloadTemplateSoal'])->name('instrumen.template-soal');
        Route::get('/instrumen/template-indikator', [\App\Http\Controllers\Kaprodi\InstrumenController::class, 'downloadTemplateIndikator'])->name('instrumen.template-indikator');
        Route::post('/instrumen', [\App\Http\Controllers\Kaprodi\InstrumenController::class, 'store'])->name('instrumen.store');
        Route::post('/instrumen/import-soal', [\App\Http\Controllers\Kaprodi\InstrumenController::class, 'importSoal'])->name('instrumen.import-soal');
        Route::post('/instrumen/import-indikator', [\App\Http\Controllers\Kaprodi\InstrumenController::class, 'importIndikator'])->name('instrumen.import-indikator');
        Route::get('/instrumen/{instrumen}/edit', [\App\Http\Controllers\Kaprodi\InstrumenController::class, 'edit'])->name('instrumen.edit');
        Route::put('/instrumen/{instrumen}', [\App\Http\Controllers\Kaprodi\InstrumenController::class, 'update'])->name('instrumen.update');
        Route::delete('/instrumen/{instrumen}', [\App\Http\Controllers\Kaprodi\InstrumenController::class, 'destroy'])->name('instrumen.destroy');

        // Set Penguji & Jadwal
        Route::get('/penguji', [\App\Http\Controllers\Kaprodi\PengujiController::class, 'index'])->name('penguji.index');
        Route::post('/penguji/{ujian}', [\App\Http\Controllers\Kaprodi\PengujiController::class, 'store'])->name('penguji.store');
        Route::put('/penguji/{ujian}/jadwal/{rombel}', [\App\Http\Controllers\Kaprodi\PengujiController::class, 'updateJadwal'])->name('penguji.update-jadwal');
        Route::put('/penguji/{ujian}/{user}', [\App\Http\Controllers\Kaprodi\PengujiController::class, 'updatePeran'])->name('penguji.update-peran');
        Route::delete('/penguji/{ujian}/{user}', [\App\Http\Controllers\Kaprodi\PengujiController::class, 'destroy'])->name('penguji.destroy');

        // Rekapitulasi Nilai UKK (Kaprodi + Kurikulum)
        Route::get('/rekap-nilai', [\App\Http\Controllers\Kaprodi\RekapNilaiUkkController::class, 'index'])->name('rekap-nilai.index');
        Route::get('/rekap-nilai/export', [\App\Http\Controllers\Kaprodi\RekapNilaiUkkController::class, 'export'])->name('rekap-nilai.export');
        Route::get('/rekap-nilai/{ujian}/{siswa}', [\App\Http\Controllers\Kaprodi\RekapNilaiUkkController::class, 'showEdit'])->name('rekap-nilai.edit-data');
        Route::put('/rekap-nilai/{ujian}/{siswa}', [\App\Http\Controllers\Kaprodi\RekapNilaiUkkController::class, 'updateNilai'])->name('rekap-nilai.update');

        // Monitoring Aktivitas & Progres Penguji UKK
        Route::get('/monitoring-penguji', [\App\Http\Controllers\Kaprodi\MonitoringPengujiUkkController::class, 'index'])->name('monitoring-penguji.index');
        Route::get('/monitoring-penguji/export', [\App\Http\Controllers\Kaprodi\MonitoringPengujiUkkController::class, 'export'])->name('monitoring-penguji.export');
    });
});

// Rekapitulasi & Monitoring UKK untuk Kurikulum
Route::middleware(['auth', 'role:Kurikulum'])->prefix('kurikulum/ukk')->name('kurikulum.ukk.')->group(function () {
    Route::get('/rekap-nilai', [\App\Http\Controllers\Kaprodi\RekapNilaiUkkController::class, 'index'])->name('rekap-nilai.index');
    Route::get('/rekap-nilai/export', [\App\Http\Controllers\Kaprodi\RekapNilaiUkkController::class, 'export'])->name('rekap-nilai.export');
    Route::get('/monitoring-penguji', [\App\Http\Controllers\Kaprodi\MonitoringPengujiUkkController::class, 'index'])->name('monitoring-penguji.index');
    Route::get('/monitoring-penguji/export', [\App\Http\Controllers\Kaprodi\MonitoringPengujiUkkController::class, 'export'])->name('monitoring-penguji.export');
});

// Rekapitulasi & Monitoring UKK untuk Kepala Sekolah
Route::middleware(['auth', 'role:Kepala Sekolah'])->prefix('kepala-sekolah/ukk')->name('kepala-sekolah.ukk.')->group(function () {
    Route::get('/monitoring-penguji', [\App\Http\Controllers\Kaprodi\MonitoringPengujiUkkController::class, 'index'])->name('monitoring-penguji.index');
    Route::get('/monitoring-penguji/export', [\App\Http\Controllers\Kaprodi\MonitoringPengujiUkkController::class, 'export'])->name('monitoring-penguji.export');
    Route::get('/rekap-nilai', [\App\Http\Controllers\Kaprodi\RekapNilaiUkkController::class, 'index'])->name('rekap-nilai.index');
    Route::get('/rekap-nilai/export', [\App\Http\Controllers\Kaprodi\RekapNilaiUkkController::class, 'export'])->name('rekap-nilai.export');
});

// Hasil Ujian & Analisis Butir Soal CBT untuk Kepala Sekolah
Route::middleware(['auth', 'role:Kepala Sekolah'])->prefix('kepala-sekolah/cbt-hasil')->name('kepala-sekolah.cbt-hasil.')->group(function () {
    Route::get('/', [GuruKelasCbtHasilUjianController::class, 'index'])->name('index');
    Route::get('/{quiz}', [GuruKelasCbtHasilUjianController::class, 'show'])->name('show');
    Route::get('/{quiz}/export-nilai', [GuruKelasCbtHasilUjianController::class, 'exportNilai'])->name('export-nilai');
    Route::get('/{quiz}/export-analisis', [GuruKelasCbtHasilUjianController::class, 'exportAnalisis'])->name('export-analisis');
});

// KAUR SPMB
Route::middleware(['auth', 'role:Kaur SPMB|KAUR SPMB|Super Admin'])->prefix('kaur-spmb')->name('kaur-spmb.')->group(function () {
    Route::prefix('jadwal-piket')->name('jadwal-piket.')->group(function () {
        Route::get('/', [\App\Http\Controllers\KaurSpmb\JadwalPiketController::class, 'index'])->name('index');
        Route::post('/kelompok', [\App\Http\Controllers\KaurSpmb\JadwalPiketController::class, 'storeKelompok'])->name('kelompok.store');
        Route::put('/kelompok/{kelompok}', [\App\Http\Controllers\KaurSpmb\JadwalPiketController::class, 'updateKelompok'])->name('kelompok.update');
        Route::delete('/kelompok/{kelompok}', [\App\Http\Controllers\KaurSpmb\JadwalPiketController::class, 'destroyKelompok'])->name('kelompok.destroy');

        Route::post('/kelompok/{kelompok}/petugas', [\App\Http\Controllers\KaurSpmb\JadwalPiketController::class, 'storePetugas'])->name('petugas.store');
        Route::delete('/petugas/{petugas}', [\App\Http\Controllers\KaurSpmb\JadwalPiketController::class, 'destroyPetugas'])->name('petugas.destroy');

        Route::post('/kelompok/{kelompok}/tanggal', [\App\Http\Controllers\KaurSpmb\JadwalPiketController::class, 'storeTanggal'])->name('tanggal.store');
        Route::delete('/tanggal/{tanggal}', [\App\Http\Controllers\KaurSpmb\JadwalPiketController::class, 'destroyTanggal'])->name('tanggal.destroy');
        Route::patch('/tanggal/{tanggal}/status', [\App\Http\Controllers\KaurSpmb\JadwalPiketController::class, 'updateStatusTanggal'])->name('tanggal.status');

        Route::post('/generate-rotating-dates', [\App\Http\Controllers\KaurSpmb\JadwalPiketController::class, 'generateRotatingDates'])->name('generate-dates');
        Route::get('/print', [\App\Http\Controllers\KaurSpmb\JadwalPiketController::class, 'print'])->name('print');
        Route::get('/surat-tugas', [\App\Http\Controllers\KaurSpmb\JadwalPiketController::class, 'suratTugas'])->name('surat-tugas');
        Route::post('/pengganti', [\App\Http\Controllers\KaurSpmb\JadwalPiketController::class, 'storeOrUpdatePengganti'])->name('pengganti.store');
        Route::delete('/pengganti/{pengganti}', [\App\Http\Controllers\KaurSpmb\JadwalPiketController::class, 'destroyPengganti'])->name('pengganti.destroy');
    });

    Route::prefix('absensi')->name('absensi.')->group(function () {
        Route::get('/', [\App\Http\Controllers\KaurSpmb\AbsensiPiketController::class, 'index'])->name('index');
        Route::post('/manual', [\App\Http\Controllers\KaurSpmb\AbsensiPiketController::class, 'storeManual'])->name('store-manual');
        Route::delete('/{absensi}', [\App\Http\Controllers\KaurSpmb\AbsensiPiketController::class, 'destroy'])->name('destroy');
        Route::get('/export', [\App\Http\Controllers\KaurSpmb\AbsensiPiketController::class, 'exportExcel'])->name('export');
    });

    Route::prefix('administrasi')->name('administrasi.')->group(function () {
        // Redirect shortcut /administrasi ke Berita Acara
        Route::get('/', fn () => redirect()->route('kaur-spmb.administrasi.berita-acara.index'))->name('index');

        // Submenu 1: Berita Acara Piket
        Route::prefix('berita-acara')->name('berita-acara.')->group(function () {
            Route::get('/', [\App\Http\Controllers\KaurSpmb\AdministrasiController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\KaurSpmb\AdministrasiController::class, 'store'])->name('store');
            Route::put('/{administrasi}', [\App\Http\Controllers\KaurSpmb\AdministrasiController::class, 'update'])->name('update');
            Route::delete('/{administrasi}', [\App\Http\Controllers\KaurSpmb\AdministrasiController::class, 'destroy'])->name('destroy');
            Route::get('/{administrasi}/print', [\App\Http\Controllers\KaurSpmb\AdministrasiController::class, 'print'])->name('print');
        });

        // Submenu 2: Daftar Seleksi Peserta
        Route::prefix('peserta-seleksi')->name('peserta-seleksi.')->group(function () {
            Route::get('/', [\App\Http\Controllers\KaurSpmb\PesertaSeleksiController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\KaurSpmb\PesertaSeleksiController::class, 'store'])->name('store');
            Route::put('/{pesertaSeleksi}', [\App\Http\Controllers\KaurSpmb\PesertaSeleksiController::class, 'update'])->name('update');
            Route::delete('/{pesertaSeleksi}', [\App\Http\Controllers\KaurSpmb\PesertaSeleksiController::class, 'destroy'])->name('destroy');
            Route::patch('/{pesertaSeleksi}/kehadiran', [\App\Http\Controllers\KaurSpmb\PesertaSeleksiController::class, 'updateKehadiran'])->name('kehadiran');
            Route::get('/cetak-hadir-siswa', [\App\Http\Controllers\KaurSpmb\PesertaSeleksiController::class, 'cetakHadirSiswa'])->name('cetak-hadir-siswa');
            Route::get('/cetak-hadir-ortu', [\App\Http\Controllers\KaurSpmb\PesertaSeleksiController::class, 'cetakHadirOrtu'])->name('cetak-hadir-ortu');
        });

        // Submenu 3: Setting Instrumen Wawancara
        Route::prefix('instrumen-wawancara')->name('instrumen-wawancara.')->group(function () {
            Route::get('/', [\App\Http\Controllers\KaurSpmb\InstrumenWawancaraController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\KaurSpmb\InstrumenWawancaraController::class, 'store'])->name('store');
            Route::put('/{pertanyaan}', [\App\Http\Controllers\KaurSpmb\InstrumenWawancaraController::class, 'update'])->name('update');
            Route::delete('/{pertanyaan}', [\App\Http\Controllers\KaurSpmb\InstrumenWawancaraController::class, 'destroy'])->name('destroy');
            Route::patch('/{pertanyaan}/toggle', [\App\Http\Controllers\KaurSpmb\InstrumenWawancaraController::class, 'toggle'])->name('toggle');
            Route::post('/reorder', [\App\Http\Controllers\KaurSpmb\InstrumenWawancaraController::class, 'reorder'])->name('reorder');
        });

        // Submenu 4: Setting Instrumen Tes Buta Warna
        Route::prefix('instrumen-buta-warna')->name('instrumen-buta-warna.')->group(function () {
            Route::get('/', [\App\Http\Controllers\KaurSpmb\InstrumenTesButaWarnaController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\KaurSpmb\InstrumenTesButaWarnaController::class, 'store'])->name('store');
            Route::put('/{soal}', [\App\Http\Controllers\KaurSpmb\InstrumenTesButaWarnaController::class, 'update'])->name('update');
            Route::delete('/{soal}', [\App\Http\Controllers\KaurSpmb\InstrumenTesButaWarnaController::class, 'destroy'])->name('destroy');
            Route::patch('/{soal}/toggle', [\App\Http\Controllers\KaurSpmb\InstrumenTesButaWarnaController::class, 'toggle'])->name('toggle');
            Route::post('/reorder', [\App\Http\Controllers\KaurSpmb\InstrumenTesButaWarnaController::class, 'reorder'])->name('reorder');
        });

        // Submenu 5: Setting Instrumen Tes Baca Al-Qur'an
        Route::prefix('instrumen-baca-quran')->name('instrumen-baca-quran.')->group(function () {
            Route::get('/', [\App\Http\Controllers\KaurSpmb\InstrumenTesBacaQuranController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\KaurSpmb\InstrumenTesBacaQuranController::class, 'store'])->name('store');
            Route::put('/{rubrik}', [\App\Http\Controllers\KaurSpmb\InstrumenTesBacaQuranController::class, 'update'])->name('update');
            Route::delete('/{rubrik}', [\App\Http\Controllers\KaurSpmb\InstrumenTesBacaQuranController::class, 'destroy'])->name('destroy');
            Route::patch('/{rubrik}/toggle', [\App\Http\Controllers\KaurSpmb\InstrumenTesBacaQuranController::class, 'toggle'])->name('toggle');
            Route::post('/reorder', [\App\Http\Controllers\KaurSpmb\InstrumenTesBacaQuranController::class, 'reorder'])->name('reorder');
        });

        // Submenu 6: Setting Instrumen Tes Potensi Akademik (TPA)
        Route::prefix('instrumen-tpa')->name('instrumen-tpa.')->group(function () {
            Route::get('/', [\App\Http\Controllers\KaurSpmb\InstrumenTpaController::class, 'index'])->name('index');
            Route::post('/soal', [\App\Http\Controllers\KaurSpmb\InstrumenTpaController::class, 'storeSoal'])->name('soal.store');
            Route::put('/soal/{soal}', [\App\Http\Controllers\KaurSpmb\InstrumenTpaController::class, 'updateSoal'])->name('soal.update');
            Route::delete('/soal/{soal}', [\App\Http\Controllers\KaurSpmb\InstrumenTpaController::class, 'destroySoal'])->name('soal.destroy');
            Route::patch('/soal/{soal}/toggle', [\App\Http\Controllers\KaurSpmb\InstrumenTpaController::class, 'toggleSoal'])->name('soal.toggle');
            Route::put('/kategori/{kategori}', [\App\Http\Controllers\KaurSpmb\InstrumenTpaController::class, 'updateKategori'])->name('kategori.update');
            Route::post('/reset-seeder', [\App\Http\Controllers\KaurSpmb\InstrumenTpaController::class, 'resetSeeder'])->name('reset-seeder');
            Route::post('/import-moodle', [\App\Http\Controllers\KaurSpmb\InstrumenTpaController::class, 'importMoodleXml'])->name('import-moodle');
            Route::post('/import-local-moodle', [\App\Http\Controllers\KaurSpmb\InstrumenTpaController::class, 'importLocalMoodleXml'])->name('import-local-moodle');
        });

        // Submenu 6: Hasil & Rekapitulasi Wawancara
        Route::prefix('hasil-wawancara')->name('hasil-wawancara.')->group(function () {
            Route::get('/', [\App\Http\Controllers\KaurSpmb\HasilWawancaraController::class, 'index'])->name('index');
            Route::get('/{pesertaSeleksi}', [\App\Http\Controllers\KaurSpmb\HasilWawancaraController::class, 'show'])->name('show');
            Route::patch('/{pesertaSeleksi}/rekomendasi', [\App\Http\Controllers\KaurSpmb\HasilWawancaraController::class, 'updateRekomendasi'])->name('rekomendasi');
            Route::get('/{pesertaSeleksi}/print', [\App\Http\Controllers\KaurSpmb\HasilWawancaraController::class, 'print'])->name('print');
        });

        // Akses Langsung Lembar Wawancara untuk Kaur SPMB
        Route::prefix('wawancara')->name('wawancara.')->group(function () {
            Route::get('/siswa/{pesertaSeleksi}', [\App\Http\Controllers\Guru\SpmbPiketWawancaraController::class, 'formSiswa'])->name('siswa');
            Route::post('/siswa/{pesertaSeleksi}', [\App\Http\Controllers\Guru\SpmbPiketWawancaraController::class, 'storeSiswa'])->name('siswa.store');
            Route::get('/ortu/{pesertaSeleksi}', [\App\Http\Controllers\Guru\SpmbPiketWawancaraController::class, 'formOrtu'])->name('ortu');
            Route::post('/ortu/{pesertaSeleksi}', [\App\Http\Controllers\Guru\SpmbPiketWawancaraController::class, 'storeOrtu'])->name('ortu.store');
        });
    });
});

// Dashboard eksekutif lintas unit (read-only)
Route::middleware(['auth', 'verified', 'role:Kepala Sekolah', 'permission:view executive dashboard'])
    ->prefix('kepala-sekolah')
    ->name('kepala-sekolah.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\KepalaSekolah\DashboardController::class, 'index'])
            ->name('dashboard.index');
        Route::get('/fingerprint/laporan', [\App\Http\Controllers\KepalaSekolah\FingerprintReportController::class, 'index'])->name('fingerprint-report.index');
        Route::get('/persetujuan-izin-guru', [\App\Http\Controllers\KepalaSekolah\TeacherLeaveApprovalController::class, 'index'])->name('persetujuan-izin-guru.index');
        Route::patch('/persetujuan-izin-guru/{izin}/approve', [\App\Http\Controllers\KepalaSekolah\TeacherLeaveApprovalController::class, 'approve'])->name('persetujuan-izin-guru.approve');
        Route::patch('/persetujuan-izin-guru/{izin}/reject', [\App\Http\Controllers\KepalaSekolah\TeacherLeaveApprovalController::class, 'reject'])->name('persetujuan-izin-guru.reject');
        Route::get('/monitoring/{section}', [\App\Http\Controllers\KepalaSekolah\MonitoringController::class, 'index'])
            ->whereIn('section', array_keys(\App\Http\Controllers\KepalaSekolah\MonitoringController::SECTIONS))
            ->name('monitoring.index');
        Route::get('/monitoring-penguji', fn () => redirect()->route('kepala-sekolah.ukk.monitoring-penguji.index'));
        Route::get('/rekap-nilai', fn () => redirect()->route('kepala-sekolah.ukk.rekap-nilai.index'));
        Route::post('/fingerprint/tarik-hari-ini', [\App\Http\Controllers\KepalaSekolah\FingerprintSyncController::class, 'store'])
            ->middleware('throttle:1,2')->name('fingerprint-sync.store');
        Route::get('/fingerprint/progres/{batch}', [\App\Http\Controllers\KepalaSekolah\FingerprintSyncController::class, 'show'])
            ->whereUuid('batch')->name('fingerprint-sync.show');
    });

// ============================================================
// Integrasi Inventaris Aset (termasuk layanan pribadi Kepala Sekolah)
// ============================================================
Route::middleware(['auth', 'role:Super Admin|Kepala Sekolah|Waka Kesiswaan|Guru BK|Guru Piket|Kurikulum|Wali Kelas|Tata Usaha|Security|KAUR SDM|Operator|Koordinator Prakerin|Guru Kelas'])
    ->prefix('inventaris-aset')
    ->name('inventaris-aset.')
    ->group(function () {
        Route::get('/', [SharedAssetController::class, 'index'])->name('index');
        Route::get('/riwayat-peminjaman', [SharedAssetController::class, 'borrowHistory'])->name('borrow-history');
        Route::get('/{id}/pinjam', [SharedAssetController::class, 'showBorrowForm'])->name('borrow-form');
        Route::post('/{id}/pinjam', [SharedAssetController::class, 'requestBorrow'])->name('borrow');
        Route::get('/{id}', [SharedAssetController::class, 'show'])->name('show');
    });

Route::middleware(['auth', 'role:Super Admin|Waka Kesiswaan|Guru BK|Guru Piket|Kurikulum|Wali Kelas|Tata Usaha|Security|KAUR SDM|Operator|Koordinator Prakerin|Guru Kelas|TPA'])
    ->get('/fingerprint-saya', [\App\Http\Controllers\Shared\MyFingerprintAttendanceController::class, 'index'])
    ->name('fingerprint-saya.index');

// ============================================================
// MANAJEMEN OKR SEKOLAH (semua role kecuali siswa)
// ============================================================
Route::middleware(['auth', 'non.student'])->prefix('okr-sekolah')->name('okr.')->group(function () {
    Route::get('/', [\App\Http\Controllers\OkrController::class, 'index'])->name('index');
    Route::get('/laporan-pekanan', [\App\Http\Controllers\OkrWeeklyReportController::class, 'index'])->name('weekly.index');
    Route::post('/laporan-pekanan/rencana', [\App\Http\Controllers\OkrWeeklyReportController::class, 'savePlanning'])->name('weekly.planning');
    Route::post('/laporan-pekanan/salin-sebelumnya', [\App\Http\Controllers\OkrWeeklyReportController::class, 'copyPrevious'])->name('weekly.copy-previous');
    Route::post('/laporan-pekanan/{weeklyReport}/evaluasi', [\App\Http\Controllers\OkrWeeklyReportController::class, 'submitEvaluation'])->name('weekly.evaluation');
    Route::post('/laporan-pekanan/{weeklyReport}/progres-pekan', [\App\Http\Controllers\OkrWeeklyReportController::class, 'updateWeeklyProgress'])->name('weekly.progress');
    Route::get('/laporan-pekanan/{weeklyReport}/pdf', [\App\Http\Controllers\OkrWeeklyReportController::class, 'downloadPdf'])->name('weekly.pdf');
    Route::post('/laporan-pekanan/{weeklyReport}/presentasi', [\App\Http\Controllers\OkrWeeklyReportController::class, 'downloadPresentation'])->name('weekly.presentation');
    Route::post('/laporan-pekanan/{weeklyReport}/tinjau', [\App\Http\Controllers\OkrWeeklyReportController::class, 'review'])->name('weekly.review');
    Route::post('/laporan-pekanan/{weeklyReport}/batalkan-tinjau', [\App\Http\Controllers\OkrWeeklyReportController::class, 'unreview'])->name('weekly.unreview');
    Route::post('/laporan-pekanan/{weeklyReport}/tautkan-komitmen', [\App\Http\Controllers\OkrWeeklyReportController::class, 'linkCommitments'])->name('weekly.link-commitments');
    Route::post('/laporan-pekanan/tautkan-semua-komitmen', [\App\Http\Controllers\OkrWeeklyReportController::class, 'linkAllCommitments'])->name('weekly.link-all-commitments');
    Route::post('/laporan-pekanan/{weeklyReport}/perbarui-progres', [\App\Http\Controllers\OkrWeeklyReportController::class, 'applyProgress'])->name('weekly.apply-progress');
    Route::post('/periods', [\App\Http\Controllers\OkrController::class, 'storePeriod'])->name('periods.store');
    Route::patch('/periods/{period}', [\App\Http\Controllers\OkrController::class, 'updatePeriod'])->name('periods.update');
    Route::post('/objectives', [\App\Http\Controllers\OkrController::class, 'storeObjective'])->name('objectives.store');
    Route::patch('/objectives/{objective}', [\App\Http\Controllers\OkrController::class, 'updateObjective'])->name('objectives.update');
    Route::delete('/objectives/{objective}', [\App\Http\Controllers\OkrController::class, 'destroyObjective'])->name('objectives.destroy');
    Route::post('/key-results', [\App\Http\Controllers\OkrController::class, 'storeKeyResult'])->name('key-results.store');
    Route::patch('/key-results/{keyResult}', [\App\Http\Controllers\OkrController::class, 'updateKeyResult'])->name('key-results.update');
    Route::delete('/key-results/{keyResult}', [\App\Http\Controllers\OkrController::class, 'destroyKeyResult'])->name('key-results.destroy');
    Route::post('/plans', [\App\Http\Controllers\OkrController::class, 'storePlan'])->name('plans.store');
    Route::patch('/plans/{plan}', [\App\Http\Controllers\OkrController::class, 'updatePlan'])->name('plans.update');
    Route::delete('/plans/{plan}', [\App\Http\Controllers\OkrController::class, 'destroyPlan'])->name('plans.destroy');
    Route::post('/plans/{plan}/progress', [\App\Http\Controllers\OkrController::class, 'updateProgress'])->name('plans.progress');
    Route::post('/ai/suggest', [\App\Http\Controllers\OkrController::class, 'aiSuggest'])->name('ai.suggest');
    Route::get('/periods/{period}/report', [\App\Http\Controllers\OkrController::class, 'report'])->name('report');
});

// ============================================================
// RENCANA ANGGARAN BIAYA / RAB (Semua role kecuali siswa)
// ============================================================
Route::middleware(['auth', 'non.student'])->prefix('rab')->name('rab.')->group(function () {
    Route::get('/', [\App\Http\Controllers\RabController::class, 'index'])->name('index');
    Route::get('/buat', [\App\Http\Controllers\RabController::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\RabController::class, 'store'])->name('store');
    Route::post('/ai-generate', [\App\Http\Controllers\RabController::class, 'aiGenerate'])->name('ai-generate');
    Route::get('/{rab}', [\App\Http\Controllers\RabController::class, 'show'])->name('show');
    Route::get('/{rab}/edit', [\App\Http\Controllers\RabController::class, 'edit'])->name('edit');
    Route::put('/{rab}', [\App\Http\Controllers\RabController::class, 'update'])->name('update');
    Route::delete('/{rab}', [\App\Http\Controllers\RabController::class, 'destroy'])->name('destroy');
    Route::get('/{rab}/pdf', [\App\Http\Controllers\RabController::class, 'exportPdf'])->name('pdf');
    Route::get('/{rab}/print', [\App\Http\Controllers\RabController::class, 'printView'])->name('print');
    Route::patch('/{rab}/status', [\App\Http\Controllers\RabController::class, 'updateStatus'])->name('status');

    // Laporan Realisasi Penggunaan Anggaran (Khusus jenis RAB)
    Route::get('/{rab}/realisasi', [\App\Http\Controllers\RabRealisasiController::class, 'show'])->name('realisasi');
    Route::prefix('{rab}/realisasi')->name('realisasi.')->group(function () {
        Route::get('/', [\App\Http\Controllers\RabRealisasiController::class, 'show'])->name('show');
        Route::get('/kelola', [\App\Http\Controllers\RabRealisasiController::class, 'edit'])->name('edit');
        Route::put('/', [\App\Http\Controllers\RabRealisasiController::class, 'update'])->name('update');
        Route::post('/evidences', [\App\Http\Controllers\RabRealisasiController::class, 'storeEvidence'])->name('evidence.store');
        Route::delete('/evidences/{evidence}', [\App\Http\Controllers\RabRealisasiController::class, 'destroyEvidence'])->name('evidence.destroy');
        Route::get('/pdf', [\App\Http\Controllers\RabRealisasiController::class, 'exportPdf'])->name('pdf');
        Route::get('/print', [\App\Http\Controllers\RabRealisasiController::class, 'printView'])->name('print');
        Route::patch('/status', [\App\Http\Controllers\RabRealisasiController::class, 'updateStatus'])->name('status');
    });
});

// ============================================================
// PORTAL KEUANGAN & AUDIT ANGGARAN
// ============================================================
Route::middleware(['auth', 'non.student'])->prefix('keuangan')->name('keuangan.')->group(function () {
    Route::get('/verifikasi-anggaran', [\App\Http\Controllers\KeuanganRabController::class, 'index'])->name('rab.index');
    Route::patch('/rab/{rab}/status', [\App\Http\Controllers\KeuanganRabController::class, 'updateRabStatus'])->name('rab.status');
    Route::patch('/realisasi/{realisasi}/status', [\App\Http\Controllers\KeuanganRabController::class, 'updateRealisasiStatus'])->name('realisasi.status');
});

// ============================================================
// TANDA TANGAN DIGITAL (Guru, Waka Kurikulum, Waka Kesiswaan, Kaur SDM)
// ============================================================
Route::middleware(['auth', 'role:Guru Kelas|Guru Piket|Wali Kelas|Waka Kesiswaan|Kurikulum|KAUR SDM|KAUR SARPRA|Kepala Sekolah|Super Admin|Petugas UKS'])
    ->prefix('tanda-tangan-digital')
    ->name('tanda-tangan.')
    ->group(function () {
        Route::get('/', [\App\Http\Controllers\DigitalSignatureController::class, 'index'])->name('index');
        Route::post('/setup', [\App\Http\Controllers\DigitalSignatureController::class, 'setup'])->name('setup');
        Route::get('/manual', [\App\Http\Controllers\ManualDigitalSignatureController::class, 'index'])->name('manual.index');
        Route::post('/manual', [\App\Http\Controllers\ManualDigitalSignatureController::class, 'store'])->name('manual.store');
        Route::post('/manual/{manualDocument}/continue', [\App\Http\Controllers\ManualDigitalSignatureController::class, 'continueSign'])->name('manual.continue');
        Route::get('/manual/{manualDocument}/preview', [\App\Http\Controllers\ManualDigitalSignatureController::class, 'preview'])->name('manual.preview');
        Route::get('/manual/{manualDocument}/download', [\App\Http\Controllers\ManualDigitalSignatureController::class, 'download'])->name('manual.download');
        Route::post('/sign', [\App\Http\Controllers\DigitalSignatureController::class, 'sign'])->name('sign');
        Route::post('/sign-bulk', [\App\Http\Controllers\DigitalSignatureController::class, 'signBulk'])->name('sign-bulk');
        Route::post('/revoke', [\App\Http\Controllers\DigitalSignatureController::class, 'revoke'])->name('revoke');
        Route::post('/revoke-selected', [\App\Http\Controllers\DigitalSignatureController::class, 'revokeSelected'])->name('revoke-selected');
        Route::post('/revoke-all', [\App\Http\Controllers\DigitalSignatureController::class, 'revokeAll'])->name('revoke-all');
    });

// ============================================================
// PUBLIC VERIFICATION FOR DIGITAL DOCUMENTS
// ============================================================
Route::get('/verifikasi/bimbingan-prakerin/{data}', [\App\Http\Controllers\VerifikasiDokumenController::class, 'bimbinganPrakerin'])
    ->name('verifikasi.bimbingan-prakerin');
Route::get('/verifikasi/riwayat-bimbingan/{data}', [\App\Http\Controllers\VerifikasiDokumenController::class, 'riwayatBimbingan'])
    ->name('verifikasi.riwayat-bimbingan');

Route::get('/verifikasi/{token}', [\App\Http\Controllers\VerifikasiDokumenController::class, 'show'])
    ->name('verifikasi.dokumen')
    ->where('token', '[0-9a-f\-]{36}');

// ============================================================
// PUBLIC VERIFICATION FOR IQ TEST CERTIFICATE
// ============================================================
Route::get('/verifikasi-iq/{code}', [\App\Http\Controllers\IqVerificationController::class, 'verify'])->name('tes-iq.verify');

// ============================================================
// PUBLIC BERITA DETAIL PAGE
// ============================================================
Route::get('/lapor-aset/{location}', [\App\Http\Controllers\PublicAssetReportController::class, 'create'])
    ->name('asset-report.public.create');
Route::post('/lapor-aset/{location}', [\App\Http\Controllers\PublicAssetReportController::class, 'store'])
    ->middleware('throttle:5,10')
    ->name('asset-report.public.store');
Route::get('/lapor-aset/{location}/berhasil/{ticket}', [\App\Http\Controllers\PublicAssetReportController::class, 'success'])
    ->name('asset-report.public.success');

Route::post('/berita/{berita:slug}/komentar', [\App\Http\Controllers\Public\BeritaCommentController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('berita.comments.store');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

// ============================================================
// STORAGE FALLBACK ROUTE (Mencegah 404 jika symlink /storage belum terpasang atau file di private)
// ============================================================
Route::get('/storage/{path}', function ($path) {
    $cleanPath = preg_replace('#^public/#', '', $path);
    $candidatePaths = [
        storage_path('app/public/' . $cleanPath),
        storage_path('app/public/' . $path),
        storage_path('app/private/' . $path),
        storage_path('app/private/' . $cleanPath),
        storage_path('app/private/public/' . $cleanPath),
        storage_path('app/' . $path),
        storage_path('app/' . $cleanPath),
    ];

    foreach ($candidatePaths as $fullPath) {
        if (file_exists($fullPath) && is_file($fullPath)) {
            $mime = mime_content_type($fullPath) ?: 'application/octet-stream';
            return response()->file($fullPath, [
                'Content-Type' => $mime,
                'Content-Disposition' => 'inline; filename="' . basename($fullPath) . '"',
            ]);
        }
    }

    return response('
        <div style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; background: #f8fafc; margin: 0; padding: 20px; box-sizing: border-box;">
            <div style="background: white; border-radius: 12px; padding: 32px; max-width: 480px; width: 100%; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1); border: 1px solid #e2e8f0;">
                <div style="width: 56px; height: 56px; background: #fee2e2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <svg style="width: 28px; height: 28px; color: #dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h2 style="color: #0f172a; margin: 0 0 8px 0; font-size: 20px; font-weight: 700;">Berkas Tidak Ditemukan</h2>
                <p style="color: #64748b; font-size: 14px; line-height: 1.5; margin: 0 0 20px 0;">Berkas di penyimpanan server (<code>' . htmlspecialchars($cleanPath) . '</code>) tidak ditemukan.</p>
                <button onclick="window.close()" style="background: #2563eb; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;">Tutup Jendela</button>
            </div>
        </div>', 404, ['Content-Type' => 'text/html']);
})->where('path', '.*')->name('storage.fallback');

// ============================================================
// PORTAL CBT SELEKSI CALON SISWA BARU (SPMB)
// ============================================================
Route::prefix('seleksi')->name('seleksi.')->group(function () {
    Route::get('/login', [\App\Http\Controllers\Spmb\SeleksiCasisController::class, 'loginView'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Spmb\SeleksiCasisController::class, 'loginSubmit'])->name('login.submit');
    Route::post('/logout', [\App\Http\Controllers\Spmb\SeleksiCasisController::class, 'logout'])->name('logout');

    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Spmb\SeleksiCasisController::class, 'dashboard'])->name('dashboard');
        Route::get('/buta-warna', [\App\Http\Controllers\Spmb\SeleksiCasisController::class, 'butaWarnaView'])->name('buta-warna');
        Route::post('/buta-warna/submit', [\App\Http\Controllers\Spmb\SeleksiCasisController::class, 'butaWarnaSubmit'])->name('buta-warna.submit');
        Route::get('/tpa/{mapel}', [\App\Http\Controllers\Spmb\SeleksiCasisController::class, 'tpaView'])->name('tpa');
        Route::post('/tpa/{mapel}/submit', [\App\Http\Controllers\Spmb\SeleksiCasisController::class, 'tpaSubmit'])->name('tpa.submit');
        Route::get('/selesai', [\App\Http\Controllers\Spmb\SeleksiCasisController::class, 'selesaiView'])->name('selesai');
    });
});

// ============================================================
// REDIRECT SHORTENER URL (CATCH-ALL)
// ============================================================
Route::get('/{code}', [\App\Http\Controllers\ShortUrlController::class, 'redirect'])
    ->name('shortener.redirect')
    ->where('code', '^(?!storage\/).*$');
