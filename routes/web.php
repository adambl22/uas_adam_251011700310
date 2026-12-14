<?php

use App\Http\Controllers\AlatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// ===== PUBLIC =====
Route::get('/',          [PublicController::class, 'home'])->name('public.home');
Route::get('/product',   [PublicController::class, 'product'])->name('public.product');
Route::get('/product/{alat}', [PublicController::class, 'productDetail'])->name('public.product.show');
Route::get('/about',     [PublicController::class, 'about'])->name('public.about');
Route::get('/contact',   [PublicController::class, 'contact'])->name('public.contact');
Route::post('/contact',  [PublicController::class, 'contactSend'])->name('public.contact.send');

// ===== AUTH =====
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===== ADMIN =====
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', fn () => redirect()->route('alat.index'))->name('admin.home');
    Route::get('/alat/export/pdf', [AlatController::class, 'exportPdf'])->name('alat.pdf');
    Route::resource('alat', AlatController::class);
});