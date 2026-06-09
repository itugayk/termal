<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/termal-wellness', [SiteController::class, 'thermal'])->name('thermal');
Route::get('/odalar', [SiteController::class, 'rooms'])->name('rooms');
Route::get('/saglik-programlari', [SiteController::class, 'programs'])->name('programs');
Route::get('/olanaklar', [SiteController::class, 'amenities'])->name('amenities');
Route::get('/galeri', [SiteController::class, 'gallery'])->name('gallery');
Route::get('/rezervasyon', [SiteController::class, 'reservation'])->name('reservation');
Route::get('/iletisim', [SiteController::class, 'contact'])->name('contact');
