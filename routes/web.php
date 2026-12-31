<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminGalleryController;
use App\Http\Controllers\AdminPackageController;
use App\Http\Controllers\ClientSelectionController;
use App\Models\Package;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Beranda Publik Action Wisuda
Route::get('/', function () {
    $packages = Package::where('is_active', true)->orderBy('urutan')->orderBy('id')->get();

    return view('welcome', compact('packages'));
})->name('home');

// Halaman Pemilihan Foto Edit Klien (berbasis token unik)
Route::get('/pilih/{token}', [ClientSelectionController::class, 'show'])->name('client.select');
Route::post('/pilih/{token}/verify-pin', [ClientSelectionController::class, 'verifyPin'])->name('client.verify-pin');
Route::post('/pilih/{token}/toggle/{photo}', [ClientSelectionController::class, 'togglePhoto'])->name('client.toggle');
Route::post('/pilih/{token}/extra-quota', [ClientSelectionController::class, 'updateExtraQuota'])->name('client.extra-quota');
Route::post('/pilih/{token}/note/{photo}', [ClientSelectionController::class, 'updateNote'])->name('client.note');
Route::post('/pilih/{token}/submit', [ClientSelectionController::class, 'submit'])->name('client.submit');

// Autentikasi Admin
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
});
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

// Panel Admin Action Wisuda
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminGalleryController::class, 'index'])->name('dashboard');
    Route::get('/galeri/create', [AdminGalleryController::class, 'create'])->name('galleries.create');
    Route::post('/galeri', [AdminGalleryController::class, 'store'])->name('galleries.store');
    Route::get('/galeri/{gallery}', [AdminGalleryController::class, 'show'])->name('galleries.show');
    Route::put('/galeri/{gallery}', [AdminGalleryController::class, 'update'])->name('galleries.update');
    Route::delete('/galeri/{gallery}', [AdminGalleryController::class, 'destroy'])->name('galleries.destroy');

    Route::post('/galeri/{gallery}/sync-drive', [AdminGalleryController::class, 'syncDrive'])->name('galleries.sync-drive');
    Route::post('/galeri/{gallery}/import-names', [AdminGalleryController::class, 'importNames'])->name('galleries.import-names');
    Route::post('/galeri/{gallery}/upload-photos', [AdminGalleryController::class, 'uploadPhotos'])->name('galleries.upload-photos');
    Route::post('/galeri/{gallery}/toggle-lock', [AdminGalleryController::class, 'toggleLock'])->name('galleries.toggle-lock');
    Route::get('/galeri/{gallery}/export-csv', [AdminGalleryController::class, 'exportCsv'])->name('galleries.export-csv');

    Route::get('/paket', [AdminPackageController::class, 'index'])->name('packages.index');
    Route::post('/paket', [AdminPackageController::class, 'store'])->name('packages.store');
    Route::put('/paket/{package}', [AdminPackageController::class, 'update'])->name('packages.update');
    Route::delete('/paket/{package}', [AdminPackageController::class, 'destroy'])->name('packages.destroy');
});

// Fallback akses file preview lokal untuk shared hosting tanpa dukungan symlink
Route::get('/storage/galleries/{path}', function (string $path) {
    $cleanPath = 'galleries/' . ltrim($path, '/');
    abort_if(str_contains($cleanPath, '..') || ! Storage::disk('public')->exists($cleanPath), 404);

    return Storage::disk('public')->response($cleanPath);
})->where('path', '.*');
