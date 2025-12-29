<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'frontend.home')->name('frontend.home');

// Backend routes (views only for now)
Route::view('/admin', 'backend.dashboard')->name('backend.dashboard');
Route::view('/admin/login', 'backend.auth.login')->name('backend.login');
Route::view('/admin/register', 'backend.auth.register')->name('backend.register');
