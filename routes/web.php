<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController as PublicPostController;
use App\Http\Controllers\Admin\VillageProfileController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ApparatusController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Halaman Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Berita
Route::get('/berita', [HomeController::class, 'berita'])->name('berita.index');
Route::get('/berita/{post:slug}', [PublicPostController::class, '__invoke'])->name('berita.show');

// Halaman Profil (Visi Misi, Sejarah, dll)
Route::get('/profil', [HomeController::class, 'profil'])->name('profil');

// Halaman Pemerintahan
Route::get('/pemerintahan', [HomeController::class, 'pemerintahan'])->name('pemerintahan');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Village Profile (karena cuma satu, kita buat sederhana)
    Route::get('/village-profile', [VillageProfileController::class, 'edit'])->name('village-profile.edit');
    Route::put('/village-profile', [VillageProfileController::class, 'update'])->name('village-profile.update');

    // Posts (Berita)
    Route::resource('/posts', PostController::class);

    // Apparatuses (Aparatur)
    Route::resource('/apparatuses', ApparatusController::class);
});

require __DIR__.'/auth.php';
