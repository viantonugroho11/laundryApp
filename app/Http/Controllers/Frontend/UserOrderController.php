<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\LaundryPackage;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Models\Transaction;

class UserOrderController extends Controller
{
    public function create(): View
    {
        $packages = LaundryPackage::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('frontend.order_create', compact('packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $quantities = collect($validated['quantities'] ?? [])
            ->map(fn ($qty) => (int) $qty)
            ->filter(fn ($qty) => $qty > 0);

        if ($quantities->isEmpty()) {
            return back()->withInput()->withErrors([
                'quantities' => 'Pilih minimal 1 paket dengan jumlah lebih dari 0.',
            ]);
        }

        DB::transaction(function () use ($quantities) {
            do {
                $orderNumber = 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
            } while (Order::where('order_number', $orderNumber)->exists());

            $order = Order::create([
                'user_id' => auth()->id(),
                'status' => 'pending',
                'total_amount' => 0,
                'order_number' => $orderNumber,
            ]);

            $packageIds = $quantities->keys()->all();
            $packages = LaundryPackage::whereIn('id', $packageIds)->get()->keyBy('id');

            $totalAmount = 0;

            foreach ($quantities as $packageId => $qty) {
                $package = $packages[$packageId] ?? null;
                if (!$package) {
                    continue;
                }
                $price = (float) $package->price;
                $lineTotal = $price * (int) $qty;

                $order->details()->create([
                    'laundry_package_id' => $package->id,
                    'quantity' => (int) $qty,
                    'price' => $price,
                    'total_amount' => $lineTotal,
                ]);

                $totalAmount += $lineTotal;
            }

            $order->update(['total_amount' => $totalAmount]);
        });

        return redirect()
            ->route('frontend.orders')
            ->with('success', 'Order berhasil dibuat.');
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 403);
        $order->load(['details.laundryPackage']);
        $paidTransaction = Transaction::where('order_id', $order->id)
            ->where('user_id', auth()->id())
            ->where('status', 'paid')
            ->latest()
            ->first();
        return view('frontend.order_show', compact('order', 'paidTransaction'));
    }

    public function storeTransaction(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 403);

        // Prevent double paid transactions
        $alreadyPaid = Transaction::where('order_id', $order->id)
            ->where('user_id', auth()->id())
            ->where('status', 'paid')
            ->exists();
        if ($alreadyPaid) {
            return redirect()
                ->route('frontend.orders.show', $order)
                ->with('success', 'Order ini sudah dibayar. Detail transaksi ditampilkan di bawah.');
        }

        $data = $request->validate([
            'payment_method' => ['required', 'string', 'max:255'],
            'proof_of_payment' => ['required', 'string', 'max:255'],
        ]);

        Transaction::create([
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'amount' => $order->total_amount,
            'status' => 'PENDING',
            'payment_method' => $data['payment_method'],
            'proof_of_payment' => $data['proof_of_payment'],
        ]);

        return redirect()
            ->route('frontend.orders.show', $order)
            ->with('success', 'Transaksi berhasil dibuat.');
    }
}


