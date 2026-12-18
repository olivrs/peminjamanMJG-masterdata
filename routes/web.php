<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login/proses', [AuthController::class, 'login'])->name('login.process');

Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/ketersediaan-ruangan', [DashboardController::class, 'roomAvailability'])->name('rooms.availability');
    Route::get('/daftar-ruangan', [DashboardController::class, 'roomsList'])->name('rooms.list');
    Route::get('/panduan', [DashboardController::class, 'guide'])->name('guide');

    Route::get('/data-peminjaman', [DashboardController::class, 'bookingsIndex'])->name('bookings.index');
    Route::post('/pinjam-ruang', [DashboardController::class, 'bookingsStore'])->name('bookings.store');
    Route::post('/perbarui-peminjaman', [DashboardController::class, 'bookingsUpdate'])->name('bookings.update');
    Route::post('/batalkan-peminjaman', [DashboardController::class, 'bookingsCancel'])->name('bookings.cancel');

    Route::get('/proses-checkin/{id}', [DashboardController::class, 'processCheckIn'])->name('bookings.checkin');
    Route::get('/scan-qr/{roomKey}', [DashboardController::class, 'scanQr'])->name('rooms.scan_qr');
    Route::get('/qr-ruangan/{roomKey}', [DashboardController::class, 'showRoomQr'])->name('rooms.qr');

    Route::get('/kalender-google/{id}', [DashboardController::class, 'googleCalendar'])->name('bookings.calendar.google');
    Route::get('/kalender-ics/{id}', [DashboardController::class, 'icsCalendar'])->name('bookings.calendar.ics');
    Route::get('/ekspor-excel', [DashboardController::class, 'exportExcel'])->name('bookings.export');
    Route::get('/cetak-laporan', [DashboardController::class, 'printReport'])->name('bookings.print');

    Route::middleware('role:Admin,Resepsionis')->group(function () {
        Route::get('/notifikasi-pengajuan', [DashboardController::class, 'pendingNotifications'])->name('notifications.pending');
        Route::post('/setujui-peminjaman', [DashboardController::class, 'bookingsApprove'])->name('bookings.approve');
        Route::post('/selesaikan-peminjaman', [DashboardController::class, 'bookingsComplete'])->name('bookings.complete');
        Route::get('/akses-ruangan', [DashboardController::class, 'accessHistory'])->name('access.index');
        Route::get('/unduh-akses-ruangan', [DashboardController::class, 'downloadAccessHistory'])->name('access.download');
    });

    Route::middleware('role:Admin')->group(function () {
        Route::get('/data-ruangan', [DashboardController::class, 'roomsIndex'])->name('rooms.index');
        Route::post('/buat-ruangan', [DashboardController::class, 'roomsStore'])->name('rooms.store');
        Route::post('/perbarui-ruangan', [DashboardController::class, 'roomsUpdate'])->name('rooms.update');
        Route::post('/hapus-ruangan', [DashboardController::class, 'roomsDestroy'])->name('rooms.destroy');

        Route::get('/akun-pengguna', [DashboardController::class, 'usersIndex'])->name('users.index');
        Route::post('/buat-user', [DashboardController::class, 'usersStore'])->name('users.store');
        Route::post('/perbarui-user', [DashboardController::class, 'usersUpdate'])->name('users.update');
        Route::post('/hapus-user', [DashboardController::class, 'usersDestroy'])->name('users.destroy');

        Route::post('/hapus-peminjaman', [DashboardController::class, 'bookingsDestroy'])->name('bookings.destroy');
        Route::post('/laporan-peminjaman', [DashboardController::class, 'reportFilter'])->name('reports.filter');
        Route::post('/unduh-laporan-peminjaman', [DashboardController::class, 'downloadReport'])->name('reports.download');
    });
});
