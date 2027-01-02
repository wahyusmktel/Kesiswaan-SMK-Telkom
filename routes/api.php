<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BKController;
use App\Http\Controllers\Api\DigitalSignatureApiController;
use App\Http\Controllers\Api\ExitPermitController;
use App\Http\Controllers\Api\GeneralController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SecurityController;
use App\Http\Controllers\Api\SiswaController;
use App\Http\Controllers\Api\TeacherController;
use App\Http\Controllers\Api\UkkMobileController;
use App\Http\Controllers\Api\CctvGatewayAuthController;
use App\Http\Controllers\Api\SsoUserInfoController;
use App\Http\Controllers\Api\SpmbFeeApiController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/general/master-data', [GeneralController::class, 'getMasterData']);
Route::get('/spmb/fees', SpmbFeeApiController::class)
    ->middleware('throttle:120,1')
    ->name('api.spmb.fees');
Route::post('/cctv/gateway/auth', CctvGatewayAuthController::class)
    ->middleware('throttle:300,1')
    ->name('api.cctv.gateway.auth');

Route::get('/sso/user', SsoUserInfoController::class)
    ->middleware('auth:api')
    ->name('api.sso.user');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::prefix('security')->group(function () {
        Route::get('/dashboard', [SecurityController::class, 'dashboard']);
        Route::get('/students/search', [SecurityController::class, 'searchStudents']);
        Route::post('/students/scan', [SecurityController::class, 'scanStudent']);
        Route::post('/lateness', [SecurityController::class, 'storeLateness']);
        Route::get('/lateness/today', [SecurityController::class, 'todayHistory']);
    });

    // UKK Mobile Routes (Penilaian Penguji)
    Route::prefix('ukk')->group(function () {
        Route::get('/ujians', [UkkMobileController::class, 'ujians']);
        Route::get('/ujians/{ujian}/siswas', [UkkMobileController::class, 'siswas']);
        Route::get('/ujians/{ujian}/siswas/{siswa}', [UkkMobileController::class, 'showSiswa']);
        Route::post('/ujians/{ujian}/siswas/{siswa}', [UkkMobileController::class, 'simpanPenilaian']);
    });

    // Profile Routes
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'getProfile']);
        Route::post('/update', [ProfileController::class, 'updateProfile']);
        Route::post('/update-password', [ProfileController::class, 'updatePassword']);
        Route::post('/update-avatar', [ProfileController::class, 'updateAvatar']);
    });

    // Siswa Routes
    Route::prefix('siswa')->group(function () {
        Route::get('/stats', [SiswaController::class, 'getStats']);
        Route::get('/riwayat', [SiswaController::class, 'getRiwayat']);
        Route::post('/izin', [SiswaController::class, 'requestIzin']);

        // Izin Meninggalkan Kelas (Siswa)
        Route::get('/exit-permits', [ExitPermitController::class, 'getMyHistory']);
        Route::post('/exit-permits', [ExitPermitController::class, 'request']);

        // BK (Siswa)
        Route::get('/bk/history', [BKController::class, 'getHistory']);
    });

    // Guru Routes
    Route::prefix('guru')->group(function () {
        Route::get('/pending-approvals', [TeacherController::class, 'getPendingApprovals']);
        Route::post('/approve/{id}', [TeacherController::class, 'approveIzin']);
        Route::get('/history', [TeacherController::class, 'getHistory']);

        // Izin Meninggalkan Kelas (Guru)
        Route::get('/exit-permits/pending', [ExitPermitController::class, 'getPendingForTeacher']);
        Route::post('/exit-permits/approve/{id}', [ExitPermitController::class, 'approveByTeacher']);
    });

    // BK Chat (Universal)
    Route::prefix('chat')->group(function () {
        Route::get('/rooms', [BKController::class, 'getChatRooms']);
        Route::get('/messages/{roomId}', [BKController::class, 'getMessages']);
        Route::post('/messages/{roomId}', [BKController::class, 'sendMessage']);
    });

    // Tanda Tangan Digital — diakses SARPRA untuk impor gambar TTD
    Route::get('/signature/my-image', [DigitalSignatureApiController::class, 'myImage']);
});


// Webhook WhatsApp Gateway
Route::post('/whatsapp/webhook/{sessionId}', [\App\Http\Controllers\Admin\WhatsappGatewayController::class, 'handleWebhook'])->name('whatsapp.webhook');
Route::post('/telegram/webhook/{telegramBot:slug}', \App\Http\Controllers\Api\TelegramWebhookController::class)
    ->middleware('throttle:120,1')
    ->name('telegram.webhook');

// External Master Data API (consumed by LMS Tekaje & Stella Cloud via X-API-Key)
Route::prefix('external/master')->group(function () {
    Route::get('/academic-years', [\App\Http\Controllers\Api\ExternalMasterApiController::class, 'academicYears']);
    Route::get('/rombels', [\App\Http\Controllers\Api\ExternalMasterApiController::class, 'rombels']);
    Route::get('/students', [\App\Http\Controllers\Api\ExternalMasterApiController::class, 'students']);
    Route::get('/teachers', [\App\Http\Controllers\Api\ExternalMasterApiController::class, 'teachers']);
});
