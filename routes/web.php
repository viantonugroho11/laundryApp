<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'frontend.home')->name('frontend.home');
Route::view('/about', 'frontend.about')->name('frontend.about');
Route::view('/services', 'frontend.services')->name('frontend.services');
Route::view('/blog', 'frontend.blog')->name('frontend.blog');
Route::view('/blog/details', 'frontend.blog_details')->name('frontend.blog.details');
Route::view('/contact', 'frontend.contact')->name('frontend.contact');
Route::view('/elements', 'frontend.elements')->name('frontend.elements');

// Backend routes (views only for now)
Route::view('/admin', 'backend.dashboard')->name('backend.dashboard');
Route::view('/admin/login', 'backend.auth.login')->name('backend.login');
Route::view('/admin/register', 'backend.auth.register')->name('backend.register');
