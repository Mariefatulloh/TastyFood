<?php

use Illuminate\Support\Facades\Route;

// FRONTEND CONTROLLERS
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ContactController;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\LocationController as AdminLocationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// ✅ TAMBAHKAN INI - ROUTE LOGIN DEFAULT UNTUK MIDDLEWARE LARAVEL
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

// ============================================================
// ROUTE UNTUK PENGGUNA BIASA (FRONTEND)
// ============================================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [AboutController::class, 'index'])->name('about');
Route::get('/berita', [NewsController::class, 'index'])->name('news');
Route::get('/berita/{id}', [NewsController::class, 'show'])->name('news.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

// Debug routes (opsional)
Route::get('/debug/images', [HomeController::class, 'debugImages']);
Route::get('/debug/gallery', [GalleryController::class, 'debugImages']);
Route::get('/debug/news', [NewsController::class, 'debugImages']);

// ============================================================
// ROUTE UNTUK ADMIN - LOGIN (TANPA MIDDLEWARE)
// ============================================================
Route::prefix('admin')->name('admin.')->group(function () {

    // ROUTE LOGIN - BISA DIAKSES TANPA LOGIN
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // ROUTE LOGOUT - BISA DIAKSES DARI MANA SAJA
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ============================================================
    // ROUTE YANG PERLU LOGIN (PROTECTED)
    // ============================================================
    Route::middleware(['auth'])->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Management Berita
        Route::get('/news', [AdminNewsController::class, 'index'])->name('news');
        Route::get('/news/create', [AdminNewsController::class, 'create'])->name('news.create');
        Route::post('/news', [AdminNewsController::class, 'store'])->name('news.store');
        Route::get('/news/{id}/edit', [AdminNewsController::class, 'edit'])->name('news.edit');
        Route::put('/news/{id}', [AdminNewsController::class, 'update'])->name('news.update');
        Route::delete('/news/{id}', [AdminNewsController::class, 'destroy'])->name('news.destroy');

        // Management Galeri
        Route::get('/gallery', [AdminGalleryController::class, 'index'])->name('gallery');
        Route::get('/gallery/create', [AdminGalleryController::class, 'create'])->name('gallery.create');
        Route::post('/gallery', [AdminGalleryController::class, 'store'])->name('gallery.store');
        Route::get('/gallery/{id}/edit', [AdminGalleryController::class, 'edit'])->name('gallery.edit');
        Route::put('/gallery/{id}', [AdminGalleryController::class, 'update'])->name('gallery.update');
        Route::delete('/gallery/{id}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');

        // Management Kontak
        Route::get('/contact', [AdminContactController::class, 'index'])->name('contact');
        Route::get('/contact/{id}', [AdminContactController::class, 'show'])->name('contact.show');
        Route::put('/contact/{id}/replied', [AdminContactController::class, 'markAsReplied'])->name('contact.replied');
        Route::put('/contact/{id}/notes', [AdminContactController::class, 'updateNotes'])->name('contact.notes');
        Route::delete('/contact/{id}', [AdminContactController::class, 'destroy'])->name('contact.destroy');

        // Management Lokasi
        Route::get('/location/edit', [AdminLocationController::class, 'edit'])->name('location.edit');
        Route::put('/location/update', [AdminLocationController::class, 'update'])->name('location.update');
    });
});
