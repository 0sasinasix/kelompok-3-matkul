<?php

use App\Http\Controllers\Auth\MockSsoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QueuePoliController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [MockSsoController::class, 'create'])->name('login');
    Route::post('/login', [MockSsoController::class, 'store'])->name('login.store');
});

Route::post('/logout', [MockSsoController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::view('/display', 'display.placeholder')->name('display');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:registration')->group(function (): void {
        Route::get('/dashboard/pendaftaran', [QueuePoliController::class, 'registrationDashboard'])
            ->name('dashboard.registration');
        Route::post('/dashboard/pendaftaran/kunjungan', [QueuePoliController::class, 'storeVisit'])
            ->name('queue.registration.visits.store');
        Route::post('/dashboard/pendaftaran/kunjungan/{kunjunganRef}/terbitkan-nomor', [QueuePoliController::class, 'issueNumber'])
            ->name('queue.registration.visits.issue');
        Route::post('/dashboard/pendaftaran/kunjungan/{visit}/masukan-lagi', [QueuePoliController::class, 'reinsertMissed'])
            ->name('queue.registration.visits.reinsert');
        Route::get('/dashboard/pendaftaran/struk/{ticket}', [QueuePoliController::class, 'showTicket'])
            ->name('queue.ticket.show');
        Route::post('/dashboard/pendaftaran/struk/{ticket}/cetak', [QueuePoliController::class, 'printTicket'])
            ->name('queue.ticket.print');
    });

    Route::middleware('role:doctor')->group(function (): void {
        Route::get('/dashboard/dokter', [QueuePoliController::class, 'doctorDashboard'])
            ->name('dashboard.doctor');
        Route::post('/dashboard/dokter/panggil', [QueuePoliController::class, 'callNextOrRepeat'])
            ->name('queue.doctor.call');
        Route::post('/dashboard/dokter/lewati', [QueuePoliController::class, 'skipCurrent'])
            ->name('queue.doctor.skip');
        Route::post('/dashboard/dokter/sinyal-rekam-medis', [QueuePoliController::class, 'receiveExaminationSignal'])
            ->name('queue.doctor.examination-signal');
        Route::post('/dashboard/dokter/selesai', [QueuePoliController::class, 'completeCurrent'])
            ->name('queue.doctor.complete');
    });

    Route::view('/dashboard/farmasi', 'dashboard.placeholder', [
        'title' => 'Dashboard Farmasi',
        'description' => 'Kerangka dashboard farmasi. Fitur antrean obat akan ditambahkan pada Tahap 5.',
    ])->middleware('role:pharmacy')->name('dashboard.pharmacy');

    Route::view('/dashboard/admin', 'dashboard.placeholder', [
        'title' => 'Konfigurasi Antrean',
        'description' => 'Kerangka konfigurasi admin. Pengelolaan parameter akan ditambahkan pada tahap modul terkait.',
    ])->middleware('role:admin')->name('dashboard.admin');
});
