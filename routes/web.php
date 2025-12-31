<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaundryPackageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderDetailController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\MemberPointController;
use App\Http\Controllers\MemberPointHistoryController;
use App\Http\Controllers\DashboardController;

Route::view('/', 'frontend.home')->name('frontend.home');
Route::view('/about', 'frontend.about')->name('frontend.about');
Route::view('/services', 'frontend.services')->name('frontend.services');
Route::view('/blog', 'frontend.blog')->name('frontend.blog');
Route::view('/blog/details', 'frontend.blog_details')->name('frontend.blog.details');
Route::view('/contact', 'frontend.contact')->name('frontend.contact');
Route::view('/elements', 'frontend.elements')->name('frontend.elements');

// Locale switcher
Route::get('/lang/{locale}', function (string $locale) {
	$available = ['en', 'id'];
	if (in_array($locale, $available, true)) {
		session(['locale' => $locale]);
	}
	return back();
})->name('locale.switch');

// Backend routes (dashboard)
Route::get('/admin', [DashboardController::class, 'index'])->name('backend.dashboard');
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

// Backend resource routes (CRUD)
Route::prefix('admin')->name('backend.')->group(function () {
	Route::resource('laundry-packages', LaundryPackageController::class)->names('laundry-packages');
	Route::resource('orders', OrderController::class)->names('orders');
	Route::resource('order-details', OrderDetailController::class)->names('order-details');
	Route::resource('transactions', TransactionController::class)->names('transactions');
	Route::resource('member-points', MemberPointController::class)->names('member-points');
	Route::resource('member-point-histories', MemberPointHistoryController::class)->names('member-point-histories');
});
