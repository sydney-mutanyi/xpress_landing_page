<?php

use App\Http\Controllers\DemoRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('marketing.home');
})->name('home');

// Explains signup, then hands over to the billing app, where accounts live.
Route::get('/get-started', function () {
    return filled(config('site.app_url'))
        ? view('marketing.get-started')
        : redirect()->to(route('home').'#request-demo');
})->name('get-started');

Route::view('/privacy', 'legal.privacy')->name('privacy');
Route::view('/terms', 'legal.terms')->name('terms');

Route::post('/demo-request', [DemoRequestController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('demo-request.store');

Route::get('/sitemap.xml', function () {
    return response()
        ->view('marketing.sitemap')
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

Route::get('/robots.txt', function () {
    return response(
        "User-agent: *\nAllow: /\n\nSitemap: ".route('sitemap')."\n",
        200,
        ['Content-Type' => 'text/plain'],
    );
})->name('robots');
