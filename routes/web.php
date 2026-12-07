
<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KasKeluarController;
use App\Http\Controllers\BukubesarController;
use App\Http\Controllers\KasMasukController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi
Auth::routes([
    'reset' => false,
    'verify' => false,
]);

// Route yang memerlukan login
Route::middleware('auth')->group(function () {

    // Halaman Home
    Route::get('/home', [HomeController::class, 'index'])
        ->name('home');

    // Halaman Profil
    Route::get('/profil', [ProfilController::class, 'edit'])
        ->name('profil.edit');

    Route::put('/profil', [ProfilController::class, 'update'])
        ->name('profil.update');

    // Halaman Contoh
    Route::get('/contoh/{nomor}', function (int $nomor) {
        abort_unless($nomor >= 1 && $nomor <= 4, 404);

        return view('contoh', compact('nomor'));
    })
        ->where('nomor', '[1-4]')
        ->name('contoh');

    // Pertemuan 10 - Pengolahan Data User
    Route::get('/user/hapus/{kode}', [UserController::class, 'destroy']);
    Route::resource('/user', UserController::class);

    // Pertemuan 10 - Pengolahan Data Akun
    Route::get('/akun/hapus/{kode}', [AkunController::class, 'destroy']);
    Route::resource('/akun', AkunController::class);

});
Route::middleware('auth')->group(function () {
    Route::resource('kaskeluar', KasKeluarController::class)
        ->only(['index', 'create', 'store', 'show', 'destroy']);

    Route::get('/bukubesar', [BukubesarController::class, 'index'])
        ->name('bukubesar.index');

    Route::resource('kasmasuk', KasMasukController::class)
        ->only(['index', 'create', 'store', 'show', 'destroy']);
});
