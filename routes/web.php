<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\Admin\PemesananController as AdminPemesananController;

Route::get('/', [CatalogController::class, 'showHome']);

Route::get('/form/{id}', function ($id) {
    $katalog = \App\Models\Catalog::findOrFail($id);
    return view('form', compact('katalog'));
})->name('form.show');

Route::prefix('admin')->group(function () {
    Route::resource('catalog', CatalogController::class);
    
    // pemesanan admin
    Route::get('pemesanan', [AdminPemesananController::class, 'index'])->name('admin.pemesanan.index');
    Route::post('pemesanan/{id}/approve', [AdminPemesananController::class, 'approve'])->name('admin.pemesanan.approve');

});

Route::get('/form/{id}', [PemesananController::class, 'create'])->name('form.show');
Route::post('/form', [PemesananController::class, 'store'])->name('form.store');

// Route::get('/about', function () {
//     return view('about');
// });

// Route::get('/catalogue', function () {
//     return view('catalogue');
// });

// Route::get('/form', function () {
//     return view('form');
// });

// Route::get('/admin/profile', function () {
//     return view('admin/profile');
// });

// Route::get('/admin/catalogue-admin', function () {
//     return view('admin/catalogue-admin');
// });

// Route::get('/admin/orders', function () {
//     return view('admin/orders');
// });

// Route::get('/', function () {
//     return view('homepage');
// });


