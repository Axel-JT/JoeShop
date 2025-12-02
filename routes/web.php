<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/product', [ProductController::class, 'index'])->name('product.index');
Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/panier', [PanierController::class, 'index'])->name('panier.index');
    Route::post('/panier/add/{product}', [PanierController::class, 'add'])->name('panier.add');
    Route::post('/panier/update/{item}', [PanierController::class, 'update'])->name('panier.update');
    Route::delete('/panier/remove/{item}', [PanierController::class, 'remove'])->name('panier.remove');
});

require __DIR__.'/auth.php';
