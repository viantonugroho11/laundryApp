<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderDetailRequest;
use App\Http\Requests\UpdateOrderDetailRequest;
use App\Models\OrderDetail;
use App\Models\Order;
use App\Models\LaundryPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
	public function index(): View
    {
		$orderDetails = OrderDetail::with(['order', 'laundryPackage'])->latest()->paginate(10);
		return view('backend.order_details.index', compact('orderDetails'));
    }

    /**
     * Show the form for creating a new resource.
     */
	public function create(): View
    {
		$orders = Order::latest()->get();
		$laundryPackages = LaundryPackage::orderBy('name')->get();
		return view('backend.order_details.create', compact('orders', 'laundryPackages'));
    }

    /**
     * Store a newly created resource in storage.
     */
	public function store(StoreOrderDetailRequest $request): RedirectResponse
    {
		OrderDetail::create($request->validated());

		return redirect()
			->route('backend.order-details.index')
			->with('success', 'Order detail berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
	public function show(OrderDetail $orderDetail): View
    {
		$orderDetail->load(['order', 'laundryPackage']);
		return view('backend.order_details.show', compact('orderDetail'));
    }

    /**
     * Show the form for editing the specified resource.
     */
	public function edit(OrderDetail $orderDetail): View
    {
		$orders = Order::latest()->get();
		$laundryPackages = LaundryPackage::orderBy('name')->get();
		return view('backend.order_details.edit', compact('orderDetail', 'orders', 'laundryPackages'));
    }

    /**
     * Update the specified resource in storage.
     */
	public function update(UpdateOrderDetailRequest $request, OrderDetail $orderDetail): RedirectResponse
    {
		$orderDetail->update($request->validated());

		return redirect()
			->route('backend.order-details.index')
			->with('success', 'Order detail berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
	public function destroy(OrderDetail $orderDetail): RedirectResponse
    {
		$orderDetail->delete();

		return redirect()
			->route('backend.order-details.index')
			->with('success', 'Order detail berhasil dihapus.');
    }
}
