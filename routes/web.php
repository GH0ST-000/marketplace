<?php

use App\Http\Controllers\MagicLinkController;
use App\Livewire\DemoPage;
use App\Livewire\PublicOrderPage;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/demo', DemoPage::class)->name('demo');

// Magic Link Authentication
Route::get('/login', [MagicLinkController::class, 'showLoginForm'])->name('login');
Route::post('/login', [MagicLinkController::class, 'sendMagicLink'])->name('magic-link.send');
Route::get('/magic-link/{token}', [MagicLinkController::class, 'verifyMagicLink'])->name('magic-link.verify');
Route::post('/logout', [MagicLinkController::class, 'logout'])->name('logout')->middleware('auth');

// Public Order Page
Route::get('/public/{shop:slug}', PublicOrderPage::class)->name('public.shop');
Route::get('/public/{shop:slug}/product/{product:slug}', \App\Livewire\PublicProductPage::class)->name('public.product');
