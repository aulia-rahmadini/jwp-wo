<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\Admin\PemesananController as AdminPemesananController;

Route::get('/', [CatalogController::class, 'showHome']);

Route::get('/form/{id}', function ($id) {
    $katalog = \App\Models\Catalog::findOrFail($id);
    return view('form', compact('katalog'));
})->name('form.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('catalog', CatalogController::class);
    Route::get('pemesanan', [AdminPemesananController::class, 'index'])->name('pemesanan.index');
    Route::post('pemesanan/{id}/approve', [AdminPemesananController::class, 'approve'])->name('pemesanan.approve');
});

Route::get('/form/{id}', [PemesananController::class, 'create'])->name('form.show');
Route::post('/form', [PemesananController::class, 'store'])->name('form.store');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
