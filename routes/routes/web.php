<?php

use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/instructor', [PageController::class, 'instructor'])->name('instructor');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])
    ->middleware('throttle:5,1,contact')
    ->name('contact.submit');
Route::post('/review', [PageController::class, 'submitReview'])
    ->middleware('throttle:5,1,review')
    ->name('review.submit');
Route::get('/pay/{plan}', [PaymentController::class, 'create'])->name('payment.create');
Route::post('/pay/{plan}', [PaymentController::class, 'store'])
    ->middleware('throttle:5,1,payment')
    ->name('payment.store');
