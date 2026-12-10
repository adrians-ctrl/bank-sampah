
<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\PenarikanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiwayatSetoranController;
use App\Http\Controllers\SetoranController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin: jenis sampah dan nasabah
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::resource('jenis-sampah', JenisSampahController::class)
            ->parameters(['jenis-sampah' => 'jenisSampah'])
            ->except('show');

        Route::resource('nasabah', NasabahController::class)
            ->parameters(['nasabah' => 'nasabah'])
            ->except('show');
    });

// Admin dan petugas: setoran
Route::middleware(['auth', 'role:admin,petugas'])
    ->prefix('petugas')->name('petugas.')->group(function () {
        Route::resource('setoran', SetoranController::class)
            ->parameters(['setoran' => 'setoran'])
            ->only(['index', 'create', 'store', 'show']);
    });

// Admin dan petugas: mengelola penarikan
Route::middleware(['auth', 'role:admin,petugas'])
    ->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/penarikan', [PenarikanController::class, 'adminIndex'])
            ->name('penarikan.index');

        Route::patch('/penarikan/{penarikan}/setujui', [PenarikanController::class, 'setujui'])
            ->name('penarikan.setujui');

        Route::patch('/penarikan/{penarikan}/tolak', [PenarikanController::class, 'tolak'])
            ->name('penarikan.tolak');
    });

// Laporan: admin dan petugas
Route::middleware(['auth', 'role:admin,petugas'])
    ->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/setoran', [LaporanController::class, 'setoran'])
            ->name('setoran');

        Route::get('/penarikan', [LaporanController::class, 'penarikan'])
            ->name('penarikan');
    });

// Nasabah: penarikan dan riwayat setoran
Route::middleware(['auth', 'role:nasabah'])
    ->prefix('nasabah')->name('nasabah.')->group(function () {
        Route::resource('penarikan', PenarikanController::class)
            ->only(['index', 'create', 'store']);

        Route::get('/setoran', [RiwayatSetoranController::class, 'index'])
            ->name('setoran.index');
    });

require __DIR__ . '/auth.php';
