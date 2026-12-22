<?php

use App\Http\Controllers\AlatUkurController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CekAlatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KalibrasiController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\LaporanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('alat', AlatUkurController::class)->parameters(['alat' => 'alat']);
    Route::resource('alat.kalibrasi', KalibrasiController::class)->except(['index', 'show'])
        ->parameters(['alat' => 'alat', 'kalibrasi' => 'riwayat']);
    Route::get('/laporan', LaporanController::class)->name('laporan');
    Route::get('/label', LabelController::class)->name('label');
});

// Dibuka dari scan QR, jadi tanpa login (ADR-008).
Route::get('/cek/{alat:kode}', CekAlatController::class)->middleware('throttle:60,1')->name('cek');

// Katalog komponen UI (T-02). Hanya didaftarkan di APP_ENV=local, jadi tidak ada di demo produksi maupun test.
if (app()->isLocal()) {
    Route::match(['get', 'post', 'patch', 'delete'], '/contoh-komponen', function (Request $request) {
        if (! $request->isMethod('get')) {
            return redirect('/contoh-komponen')->with('success', 'Aksi contoh terkirim. Tidak ada data yang diubah.');
        }

        session()->now('error', 'Data gagal disimpan. Coba lagi.');
        View::share('errors', (new ViewErrorBag)->put('default', new MessageBag([
            'kode_salah' => 'Kode AU-004 sudah dipakai alat lain.',
        ])));

        return view('contoh-komponen');
    });
}
