<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LandingPageController;

// Memanggil controller invokable khusus Landing Page
Route::get('/', LandingPageController::class)->name('landingpage');
