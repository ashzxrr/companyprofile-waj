<?php

use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::view('/', 'pages.home')->name('home');
Route::view('/tentang', 'pages.about')->name('tentang');
Route::view('/produk', 'pages.services')->name('produk');
Route::view('/kontak', 'pages.contact')->name('kontak');
Route::view('/lowongan', 'pages.lowongan')->name('lowongan');
Route::view('/login', 'pages.login')->name('login');

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

Route::get('locale/{locale}', function($locale){
    dd($locale);
    app()->setlocale($locale);
    session()->put('locale',$locale);
    return redirect()->back();
})->name('locale');