<?php

use App\Http\Controllers\Pantau\AdminController as PantauAdminController;
use App\Http\Controllers\Pantau\ApiController as PantauApiController;
use App\Http\Controllers\Pantau\DashboardController as PantauDashboardController;
use App\Http\Controllers\Pantau\SatkerController as PantauSatkerController;
use App\Http\Controllers\Pantau\TematikController as PantauTematikController;
use App\Http\Controllers\Pantau\TkdController as PantauTkdController;

use App\Livewire\Admin\DaftarUser;
use App\Livewire\Admin\LogAktivitas;
use App\Livewire\Admin\DetailUser;
use App\Livewire\Admin\KanwilKppn;
use App\Livewire\Admin\KelolaLatarLogin;
use App\Livewire\Admin\KelolaVersi;
use App\Livewire\Admin\KelolaLogo;
use App\Livewire\Admin\KelolaLogoPeta;
use App\Livewire\Admin\KelolaSlide;
use App\Livewire\Admin\PanelTiket;
use App\Livewire\Admin\PengaturanMenu;
use App\Livewire\Admin\ManajemenAvatar;
use App\Livewire\Admin\PendingRegistrations;
use App\Livewire\Admin\TambahUser;

use App\Livewire\Auth\AuthPage;
use App\Livewire\Auth\FirstLoginAvatar;
use App\Livewire\Auth\FirstLoginPassword;
use App\Livewire\Auth\TokenDisplay;

use App\Livewire\Dashboard;
use App\Livewire\Profil;

use App\Livewire\Mtl\IndexMtl;
use App\Livewire\Mtl\CreateMtl;
use App\Livewire\Mtl\DetailMtl;
use App\Livewire\Mtl\EditMtl;
use App\Livewire\Mtl\DashboardMtl;
use App\Livewire\Mtl\MyMtl;
use App\Livewire\Disposisi\IndexDisposisi;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// ── SIPANTAS Executive Monitoring (Terbuka untuk Pantau Anggaran) ────────────
Route::get('/', [PantauDashboardController::class, 'index'])
    ->name('pantau.dashboard');

Route::get('/realisasi', [PantauSatkerController::class, 'index'])
    ->name('satker.index');
Route::get('/realisasi/export', [PantauSatkerController::class, 'exportCsv'])
    ->name('satker.export');

Route::prefix('tematik')->name('tematik.')->group(function () {
    Route::get('/prioritas', [PantauTematikController::class, 'prioritas'])->name('prioritas');
    Route::get('/prioritas/export', [PantauTematikController::class, 'exportPrioritasCsv'])->name('prioritas.export');
    Route::get('/strategis', [PantauTematikController::class, 'strategis'])->name('strategis');
    Route::get('/strategis/export', [PantauTematikController::class, 'exportStrategisCsv'])->name('strategis.export');
    Route::get('/bencana', [PantauTematikController::class, 'bencana'])->name('bencana');
    Route::get('/bencana/export', [PantauTematikController::class, 'exportBencanaCsv'])->name('bencana.export');
    Route::get('/jalan', [PantauTematikController::class, 'jalan'])->name('jalan');
    Route::get('/jalan/export', [PantauTematikController::class, 'exportJalanCsv'])->name('jalan.export');
    Route::get('/bansos', [PantauTematikController::class, 'bansos'])->name('bansos');
    Route::get('/bansos/export', [PantauTematikController::class, 'exportBansosCsv'])->name('bansos.export');
});

Route::get('/tkd', [PantauTkdController::class, 'index'])
    ->name('tkd.index');
Route::get('/tkd/export', [PantauTkdController::class, 'exportCsv'])
    ->name('tkd.export');

Route::prefix('api')->name('api.')->group(function () {
    Route::get('/filter-bun', [PantauApiController::class, 'filterBunWilayah'])->name('filter.bun');
});


// ── Guest (Auth Portal SKKI) ─────────────────────────────────────────────────
Route::middleware('guest')->group(function () {

    Route::get('/login', AuthPage::class)
        ->name('login');

    Route::get('/daftar', AuthPage::class)
        ->name('register');

    Route::get('/cek-pendaftaran', AuthPage::class)
        ->name('cek-pendaftaran');

    Route::get('/daftar/token', TokenDisplay::class)
        ->name('register.token');

});


// ── Auth ─────────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {


    // ── First Login Flow ─────────────────────────────────────────
    Route::get('/first-login/avatar', FirstLoginAvatar::class)
        ->name('first-login.avatar');

    Route::get('/first-login/password', FirstLoginPassword::class)
        ->name('first-login.password');


    // ── Logout ───────────────────────────────────────────────────
    Route::post('/logout', function () {

        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('pantau.dashboard');

    })->name('logout');



    // ── Aplikasi Utama ───────────────────────────────────────────
    // hanya user yang selesai first login
    Route::middleware('first.login.complete')->group(function () {


        // Dashboard
        Route::get('/dashboard', Dashboard::class)
            ->name('dashboard');


        // Profil User
        Route::get('/profil', Profil::class)
            ->name('profil');

// ==========================================================
// MODUL 4 - MATRIKS TINDAK LANJUT (MTL)
// ==========================================================


Route::get('/mtl', IndexMtl::class)
    ->name('mtl.index');


// Dashboard MTL
Route::get('/mtl/dashboard', DashboardMtl::class)
    ->name('mtl.dashboard');


// Create MTL
Route::get('/mtl/create', CreateMtl::class)
    ->name('mtl.create');


// Edit MTL
Route::get('/mtl/{id}/edit', EditMtl::class)
    ->name('mtl.edit');

Route::get('/mtl/saya', MyMtl::class)
    ->name('mtl.saya');

// Detail MTL
Route::get('/mtl/{id}', DetailMtl::class)
    ->name('mtl.detail');

// ==========================================================
// MODUL 5 - DISPOSISI DIGITAL
// ==========================================================
Route::get('/disposisi', IndexDisposisi::class)
    ->name('disposisi.index');


        // ── Admin Area ───────────────────────────────────────────
        Route::middleware('role:any_admin')
            ->prefix('admin')
            ->group(function () {



                // ==================================================
                // Manajemen User
                // ==================================================

                // HARUS sebelum /user/{user}
                Route::get('/user', DaftarUser::class)
                    ->name('admin.users.index');


                Route::get('/user/pending', PendingRegistrations::class)
                    ->name('admin.users.pending');


                Route::get('/user/tambah', TambahUser::class)
                    ->name('admin.users.tambah');


                Route::get('/user/{user}', DetailUser::class)
                    ->name('admin.users.detail');



                // ==================================================
                // Avatar
                // ==================================================

                Route::get('/avatar', ManajemenAvatar::class)
                    ->name('admin.avatar');



                // ==================================================
                // Log Aktivitas
                // ==================================================

                Route::get('/log', LogAktivitas::class)
                    ->name('admin.log');



                // ==================================================
                // Panel Tiket
                // ==================================================

                Route::get('/tiket', PanelTiket::class)
                    ->name('admin.tiket.index');


                // ==================================================
                // Sinkronisasi Dataset SINTESA (SIPANTAS)
                // ==================================================

                Route::get('/sync', [PantauAdminController::class, 'index'])
                    ->name('admin.sync');
                Route::post('/sync/process', [PantauAdminController::class, 'processSync'])
                    ->name('admin.sync.process');
                Route::post('/sync/upload', [PantauAdminController::class, 'uploadCsv'])
                    ->name('admin.sync.upload');




                // ==================================================
                // Superadmin Only
                // ==================================================

                Route::middleware('role:superadmin')
                    ->prefix('pengaturan')
                    ->group(function () {


                        Route::get('/kanwil', KanwilKppn::class)
                            ->name('admin.pengaturan.kanwil');


                        Route::get('/menu', PengaturanMenu::class)
                            ->name('admin.menu');


                        Route::get('/slide', KelolaSlide::class)
                            ->name('admin.pengaturan.slide');


                        Route::get('/logo', KelolaLogo::class)
                            ->name('admin.pengaturan.logo');


                        Route::get('/logo-peta', KelolaLogoPeta::class)
                            ->name('admin.pengaturan.logo-peta');


                        Route::get('/latar-login', KelolaLatarLogin::class)
                            ->name('admin.pengaturan.latar-login');


                        Route::get('/versi', KelolaVersi::class)
                            ->name('admin.pengaturan.versi');


                    });


            });


    });


});