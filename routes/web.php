<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Mail;
use App\Mail\BukuBaruMail;
use App\Models\Buku;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/buku', [BukuController::class, 'index']);
Route::get('/buku/create',[BukuController::class, 'create'])->name('create');
Route::post('/buku',[BukuController::class, 'store'])->name('buku.store');
Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');
Route::get('/buku/edit/{id}', [BukuController::class, 'edit'])->name('buku.edit');
Route::put('/buku/update/{id}', [BukuController::class, 'update'])->name('buku.update');

// Route untuk test email
Route::get('/test-email', function () {
    $buku = Buku::first();
    
    if (!$buku) {
        return 'Tidak ada data buku di database!';
    }
    
    // Kirim email ke alamat test
    Mail::to('test@example.com')->send(new BukuBaruMail($buku));
    
    return 'Email berhasil dikirim! Cek log di storage/logs/laravel.log';
});
