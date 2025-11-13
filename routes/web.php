<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Admin Controllers
use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\ObatController;

// Dokter Controllers
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Dokter\PeriksaController;
use App\Http\Controllers\Dokter\DetailPeriksaController;

// Pasien Controllers
use App\Http\Controllers\Pasien\DaftarPoliController;


/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        /*
        |------------------------------------------------------------------
        | CRUD POLI (Modul 6)
        |------------------------------------------------------------------
        */
        Route::get('/poli', [PoliController::class, 'index'])->name('poli.index');
        Route::get('/poli/create', [PoliController::class, 'create'])->name('poli.create');
        Route::post('/poli/store', [PoliController::class, 'store'])->name('poli.store');
        Route::get('/poli/{poli}/edit', [PoliController::class, 'edit'])->name('poli.edit');
        Route::post('/poli/{poli}/update', [PoliController::class, 'update'])->name('poli.update');


        Route::get('/obat', [ObatController::class, 'index'])->name('obat.index');
        Route::get('/obat/create', [ObatController::class, 'create'])->name('obat.create');
        Route::post('/obat/store', [ObatController::class, 'store'])->name('obat.store');
        Route::get('/obat/{obat}/edit', [ObatController::class, 'edit'])->name('obat.edit');
        Route::post('/obat/{obat}/update', [ObatController::class, 'update'])->name('obat.update');


        /*
        |------------------------------------------------------------------
        | CRUD DOKTER (Modul 7 - Bagian Admin)
        |------------------------------------------------------------------
        */
        Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.index');
        Route::get('/dokter/create', [DokterController::class, 'create'])->name('dokter.create');
        Route::post('/dokter/store', [DokterController::class, 'store'])->name('dokter.store');
        Route::get('/dokter/{dokter}/edit', [DokterController::class, 'edit'])->name('dokter.edit');
        Route::post('/dokter/{dokter}/update', [DokterController::class, 'update'])->name('dokter.update');
        
        
        Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
        Route::get('/pasien/create', [PasienController::class, 'create'])->name('pasien.create');
        Route::post('/pasien/store', [PasienController::class, 'store'])->name('pasien.store');
        Route::get('/pasien/{pasien}/edit', [PasienController::class, 'edit'])->name('pasien.edit');
        Route::post('/pasien/{pasien}/update', [PasienController::class, 'update'])->name('pasien.update');
    });


/*
|--------------------------------------------------------------------------
| Dokter Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:dokter'])
    ->prefix('dokter')
    ->name('dokter.')
    ->group(function () {

        // Dashboard Dokter
        Route::get('/dashboard', function () {
            return view('dokter.dashboard');
        })->name('dashboard');

        /*
        |------------------------------------------------------------------
        | Jadwal Periksa (Modul 7 - Bagian Dokter)
        |------------------------------------------------------------------
        */
        Route::get('/jadwal', [JadwalPeriksaController::class, 'index'])->name('jadwal.index');
        Route::get('/jadwal/create', [JadwalPeriksaController::class, 'create'])->name('jadwal.create');
        Route::post('/jadwal/store', [JadwalPeriksaController::class, 'store'])->name('jadwal.store');
        Route::get('/periksa', [PeriksaController::class, 'index'])->name('periksa.index');
        Route::get('/periksa/{id}/create', [PeriksaController::class, 'create'])->name('periksa.create');
        Route::post('/periksa/{id}/store', [PeriksaController::class, 'store'])->name('periksa.store');
        Route::get('/detail-periksa/{id}', [DetailPeriksaController::class, 'index'])
            ->name('detail_periksa.index');
        Route::post('/detail-periksa/{id}/store', [DetailPeriksaController::class, 'store'])
            ->name('detail_periksa.store');
    });


/*
|--------------------------------------------------------------------------
| Pasien Routes (nanti untuk Modul 8-12)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pasien'])
    ->prefix('pasien')
    ->name('pasien.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('pasien.dashboard');
        })->name('dashboard');

        

        Route::get('/daftar-poli', [DaftarPoliController::class, 'index'])->name('daftar_poli.index');
        Route::get('/daftar-poli/pilih-dokter/{id}', [DaftarPoliController::class, 'pilihDokter'])->name('daftar_poli.pilih_dokter');
        Route::get('/daftar-poli/daftar/{id}', [DaftarPoliController::class, 'daftar'])->name('daftar_poli.daftar');
        Route::post('/daftar-poli/store/{id}', [DaftarPoliController::class, 'store'])->name('daftar_poli.store');

        // (Modul 8-12 akan ditambahkan setelah ini)
    });


/*
|--------------------------------------------------------------------------
| Default Redirect
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});
