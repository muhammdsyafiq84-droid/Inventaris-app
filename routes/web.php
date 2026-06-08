<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // CRUD Barang
    Route::resource('barang', BarangController::class);

    // CRUD Supplier
    Route::resource('supplier', SupplierController::class);

});

require __DIR__.'/auth.php';