<?php

use App\Models\ClientLogo;
use App\Models\HrSolution;
use App\Models\Feature;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    $hrSolutions = HrSolution::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    $clientLogos = ClientLogo::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    return view('pages.home', [
        'hrSolutions' => $hrSolutions,
        'clientLogos' => $clientLogos,
    ]);
})->name('home');

Route::view('/tentang-kami', 'pages.about')->name('about');

Route::get('/fitur', function () {
    $mainFeaturesFromDb = Feature::query()
        ->where('type', 'main')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    return view('pages.fitur', [
        'mainFeaturesFromDb' => $mainFeaturesFromDb,
    ]);
})->name('features');

Route::view('/harga', 'pages.harga')->name('pricing');

Route::view('/portofolio', 'pages.portofolio')
    ->name('portfolio.index');

Route::view('/kontak', 'pages.kontak')->name('contact');

// Blog
Route::view('/blog', 'pages.blog')->name('blog.index');

Route::get('/blog/{slug}', function ($slug) {
    return view('pages.blog-detail', compact('slug'));
})->name('blog.show');

// Autentikasi
Route::view('/register', 'pages.auth.register')->name('register');

Route::view('/login', 'pages.auth.login')->name('login');