<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Ambil semua produk dan grupkan berdasarkan kategori ('meubel', 'elektronik')
    $groupedProducts = Product::all()->groupBy('category');

    // Kirim data ke view welcome
    return view('welcome', [
        'groupedProducts' => $groupedProducts
    ]);
});

// INI ADALAH RUTE DASHBOARD BAWAAN BREEZE
// Kita ubah agar redirect ke halaman 'products.index'
Route::get('/dashboard', function () {
    return redirect()->route('products.index'); // <-- DIUBAH
})->middleware(['auth', 'verified'])->name('dashboard');


// INI ADALAH GRUP RUTE YANG PERLU LOGIN (BAWAAN BREEZE)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // !!! TAMBAHKAN RUTE PRODUK ANDA DI SINI !!!
    // Pastikan ini ada di dalam group middleware 'auth'
    Route::resource('products', ProductController::class)
        ->middleware('verified'); // 'verified' adalah opsional tapi bagus (memastikan email terverifikasi)

});

require __DIR__.'/auth.php';
