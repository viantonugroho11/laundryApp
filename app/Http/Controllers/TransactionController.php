<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Transaction;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
	public function index(): View
    {
		$transactions = Transaction::with(['order', 'user'])->latest()->paginate(10);
		return view('backend.transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
	public function create(): View
    {
		$orders = Order::latest()->get();
		$users = User::orderBy('name')->get();
		return view('backend.transactions.create', compact('orders', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
	public function store(StoreTransactionRequest $request): RedirectResponse
    {
		Transaction::create($request->validated());

		return redirect()
			->route('backend.transactions.index')
			->with('success', 'Transaksi berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
	public function show(Transaction $transaction): View
    {
		$transaction->load(['order', 'user']);
		return view('backend.transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
	public function edit(Transaction $transaction): View
    {
		$orders = Order::latest()->get();
		$users = User::orderBy('name')->get();
		return view('backend.transactions.edit', compact('transaction', 'orders', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
	public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
		$transaction->update($request->validated());

		return redirect()
			->route('backend.transactions.index')
			->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
	public function destroy(Transaction $transaction): RedirectResponse
    {
		$transaction->delete();

		return redirect()
			->route('backend.transactions.index')
			->with('success', 'Transaksi berhasil dihapus.');
    }
}
