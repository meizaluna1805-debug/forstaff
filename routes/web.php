<?php

use App\Models\HrSolution;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    $hrSolutions = HrSolution::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    return view('pages.home', [
        'hrSolutions' => $hrSolutions,
    ]);
})->name('home');

Route::view('/tentang-kami', 'pages.about')->name('about');

Route::get('/fitur', function () {
    $mainFeaturesFromDb = \App\Models\Feature::query()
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

// Tampilan autentikasi
Route::view('/register', 'pages.auth.register')->name('register');

Route::view('/login', 'pages.auth.login')->name('login');