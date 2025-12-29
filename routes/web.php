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
Route::view('/admin/blank', 'backend.blank')->name('backend.blank');
Route::view('/admin/404', 'backend.errors.404')->name('backend.404');
Route::view('/admin/buttons', 'backend.components.buttons')->name('backend.buttons');
Route::view('/admin/cards', 'backend.components.cards')->name('backend.cards');
Route::view('/admin/charts', 'backend.charts')->name('backend.charts');
Route::view('/admin/tables', 'backend.tables')->name('backend.tables');
Route::view('/admin/utilities/colors', 'backend.utilities.colors')->name('backend.utilities.colors');
Route::view('/admin/utilities/borders', 'backend.utilities.borders')->name('backend.utilities.borders');
Route::view('/admin/utilities/animations', 'backend.utilities.animations')->name('backend.utilities.animations');
Route::view('/admin/utilities/other', 'backend.utilities.other')->name('backend.utilities.other');
Route::view('/admin/forgot-password', 'backend.auth.forgot-password')->name('backend.forgot');
