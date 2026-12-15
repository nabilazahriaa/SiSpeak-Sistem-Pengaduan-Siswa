<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TanggapanController;
use App\Http\Controllers\UserController;
use App\Models\pengaduan;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $route = auth()->user()->role === 'admin' ? 'admin.dashboard' : 'pengaduan.index';
        return redirect()->route($route, request()->query());
    })->name('dashboard');

    //logout
    Route::post('/logout', function () {
        auth()->logout();
        return redirect()->route('login');
    })->name('logout');

    //pengaduan
    Route::get('/pengaduan-saya', [PengaduanController::class, 'myReports'])
            ->middleware('role:siswa')
            ->name('pengaduan.mine');
    Route::resource('pengaduan', PengaduanController::class);
    Route::patch('/pengaduan/{id}/status', [PengaduanController::class, 'UpdateStatus'])->name('pengaduan.updatestatus');

    //komentar
    Route::post('/komentar', [KomentarController::class, 'store'])->name('komentar.store');
    Route::delete('/komentar/{id}', [KomentarController::class, 'destroy'])->name('komentar.destroy');

    //profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');

    //informasi
    Route::view('/tentang', 'informasi.tentang')->name('informasi.tentang');
    Route::view('/kontak', 'informasi.kontak')->name('informasi.kontak');
    Route::view('/bantuan', 'informasi.bantuan')->name('informasi.bantuan');

    //admin routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        //dashboard admin
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('kategori', KategoriController::class);
        Route::post('/tanggapan', [TanggapanController::class, 'store'])->name('tanggapan.store');
        Route::delete('/tanggapan/{id}', [TanggapanController::class, 'destroy'])->name('tanggapan.destroy');
        Route::resource('user', UserController::class);
    });


});

require __DIR__.'/auth.php';
