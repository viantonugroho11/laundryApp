<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaundryPackageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderDetailController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Frontend\UserOrderController;
use App\Http\Controllers\MemberPointController;
use App\Http\Controllers\MemberPointHistoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Models\SessionActivity;

Route::view('/', 'frontend.home')->name('frontend.home');
Route::view('/about', 'frontend.about')->name('frontend.about');
Route::view('/services', 'frontend.services')->name('frontend.services');
Route::view('/blog', 'frontend.blog')->name('frontend.blog');
Route::view('/blog/details', 'frontend.blog_details')->name('frontend.blog.details');
Route::view('/contact', 'frontend.contact')->name('frontend.contact');
Route::view('/elements', 'frontend.elements')->name('frontend.elements');

// Frontend Auth
Route::get('/login', [AuthController::class, 'showUserLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'loginUser'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Locale switcher
Route::get('/lang/{locale}', function (string $locale) {
	$available = ['en', 'id'];
	if (in_array($locale, $available, true)) {
		session(['locale' => $locale]);
	}
	return back();
})->name('locale.switch');

// Frontend user area (authenticated, role user)
Route::middleware(['auth', \App\Http\Middleware\EnsureUserHasRole::class . ':user'])->group(function () {
	Route::view('/my-profile', 'frontend.profile')->name('frontend.profile');
	Route::get('/my-orders', function () {
		$orders = \App\Models\Order::with('details')
			->where('user_id', auth()->id())
			->latest()
			->paginate(10);
		return view('frontend.orders', compact('orders'));
	})->name('frontend.orders');
	Route::get('/my-orders/new', [UserOrderController::class, 'create'])->name('frontend.orders.create');
	Route::post('/my-orders', [UserOrderController::class, 'store'])->name('frontend.orders.store');
	Route::get('/my-orders/{order}', [UserOrderController::class, 'show'])->name('frontend.orders.show');
	Route::post('/my-orders/{order}/transactions', [UserOrderController::class, 'storeTransaction'])->name('frontend.orders.transaction.store');
});

// Backend routes (dashboard)
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('backend.login');
Route::post('/admin/login', [AuthController::class, 'loginAdmin'])->name('backend.login.post');
// Optional admin register view (non-functional by default)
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
Route::middleware(['auth', 'admin:admin', \App\Http\Middleware\ActionSessionLogger::class])->prefix('admin')->name('backend.')->group(function () {
	Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
	Route::resource('laundry-packages', LaundryPackageController::class)->names('laundry-packages');
	Route::resource('orders', OrderController::class)->names('orders');
	// Route::resource('order-details', OrderDetailController::class)->names('order-details');
	Route::resource('transactions', TransactionController::class)->names('transactions');
	Route::resource('member-points', MemberPointController::class)->names('member-points');
	Route::resource('member-point-histories', MemberPointHistoryController::class)->names('member-point-histories');

	// Session actions viewer (JSON)
	Route::get('session-details', function () {
		$sessionId = session()->getId();
		$actions = SessionActivity::where('session_id', $sessionId)
			->latest()
			->limit(100)
			->get();

		return response()->json([
			'session_id' => $sessionId,
			'count' => $actions->count(),
			'actions' => $actions,
		], 200, [], JSON_PRETTY_PRINT);
	})->name('session-details');
});
