<?php

use App\Http\Controllers\ShortLinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShortLinkController::class, 'index'])->name('home');
Route::post('/shorten', [ShortLinkController::class, 'store'])->name('short-link.store');
Route::get('/{code}', [ShortLinkController::class, 'redirect'])->name('short-link.redirect');
