<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use App\Models\LaundryPackage;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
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
		$packages = LaundryPackage::orderBy('name')->get();
		return view('backend.orders.create', compact('users', 'packages'));
    }

    /**
     * Store a newly created resource in storage.
     */
	public function store(StoreOrderRequest $request): RedirectResponse
    {
		$validated = $request->validated();

		DB::transaction(function () use ($validated) {
			// Generate unique order number: ORD-YYYYMMDD-XXXXXX
			do {
				$orderNumber = 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
			} while (Order::where('order_number', $orderNumber)->exists());

			// Create order with initial total 0 and default status
			$order = Order::create([
				'user_id' => $validated['user_id'],
				'status' => 'pending',
				'total_amount' => 0,
				'order_number' => $orderNumber,
			]);

			// Prepare package price map
			$packageIds = collect($validated['details'])->pluck('laundry_package_id')->all();
			$packages = LaundryPackage::whereIn('id', $packageIds)->get()->keyBy('id');

			$totalAmount = 0;

			foreach ($validated['details'] as $detail) {
				$package = $packages[$detail['laundry_package_id']] ?? null;
				if (!$package) {
					continue;
				}
				$quantity = (int) $detail['quantity'];
				$price = (float) $package->price;
				$lineTotal = $price * $quantity;

				$order->details()->create([
					'laundry_package_id' => $package->id,
					'quantity' => $quantity,
					'price' => $price,
					'total_amount' => $lineTotal,
				]);

				$totalAmount += $lineTotal;
			}

			$order->update(['total_amount' => $totalAmount]);
		});

		return redirect()
			->route('backend.orders.index')
			->with('success', 'Order berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
	public function show(Order $order): View
    {
		$order->load(['user', 'details.laundryPackage']);
		return view('backend.orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
	public function edit(Order $order): View
    {
		$users = User::orderBy('name')->get();
		$packages = LaundryPackage::orderBy('name')->get();
		$order->load('details.laundryPackage');
		return view('backend.orders.edit', compact('order', 'users', 'packages'));
    }

    /**
     * Update the specified resource in storage.
     */
	public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
		$validated = $request->validated();

		DB::transaction(function () use ($validated, $order) {
			// Update basic order info
			$order->update([
				'user_id' => $validated['user_id'],
			]);

			// Rebuild details
			$order->details()->delete();

			$packageIds = collect($validated['details'])->pluck('laundry_package_id')->all();
			$packages = LaundryPackage::whereIn('id', $packageIds)->get()->keyBy('id');

			$totalAmount = 0;

			foreach ($validated['details'] as $detail) {
				$package = $packages[$detail['laundry_package_id']] ?? null;
				if (!$package) {
					continue;
				}
				$quantity = (int) $detail['quantity'];
				$price = (float) $package->price;
				$lineTotal = $price * $quantity;

				$order->details()->create([
					'laundry_package_id' => $package->id,
					'quantity' => $quantity,
					'price' => $price,
					'total_amount' => $lineTotal,
				]);

				$totalAmount += $lineTotal;
			}

			$order->update(['total_amount' => $totalAmount]);
		});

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
