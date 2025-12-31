<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
	public function index(): View
    {
		$orders = Order::with('user')->latest()->paginate(10);
		return view('backend.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
	public function create(): View
    {
		$users = User::orderBy('name')->get();
		return view('backend.orders.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
	public function store(StoreOrderRequest $request): RedirectResponse
    {
		$data = $request->validated();
		Order::create($data);

		return redirect()
			->route('backend.orders.index')
			->with('success', 'Order berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
	public function show(Order $order): View
    {
		$order->load('user');
		return view('backend.orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
	public function edit(Order $order): View
    {
		$users = User::orderBy('name')->get();
		return view('backend.orders.edit', compact('order', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
	public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
		$order->update($request->validated());

		return redirect()
			->route('backend.orders.index')
			->with('success', 'Order berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
	public function destroy(Order $order): RedirectResponse
    {
		$order->delete();

		return redirect()
			->route('backend.orders.index')
			->with('success', 'Order berhasil dihapus.');
    }
}
