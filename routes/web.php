<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/portfolio', [SiteController::class, 'portfolio'])->name('portfolio');
Route::get('/portfolio/{slug}', [SiteController::class, 'caseStudy'])->name('case-study');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');

Route::post('/contact', [SiteController::class, 'submitContact'])->name('contact.submit');
Route::post('/quotation', [SiteController::class, 'submitQuotation'])->name('quotation.submit');
