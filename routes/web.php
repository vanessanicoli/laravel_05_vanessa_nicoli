<?php

use App\Http\Controllers\PublicController;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');

// Contact Us
Route::get('/contact-us', [PublicController::class, 'contactUs'])->name('contactUs');
Route::post('/contact-us/submit', [PublicController::class, 'submit'])->name('contactUs.submit');

// Thank you page
Route::get('/thank-you', [PublicController::class, 'thankYou'])->name('thankYou');