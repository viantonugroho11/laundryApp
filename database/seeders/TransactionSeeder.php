<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $orders = Order::query()->get();
        if ($orders->isEmpty()) {
            return;
        }

        $paymentMethods = ['cash', 'transfer', 'qris'];
        foreach ($orders as $order) {
            // 85% orders have paid transaction, others pending/failed
            $rand = random_int(1, 100);
            if ($rand <= 85) {
                $status = 'success';
            } elseif ($rand <= 95) {
                $status = 'pending';
            } else {
                $status = 'failed';
            }

            $txAt = Carbon::parse($order->created_at)->addHours(random_int(1, 72));
            if ($txAt->greaterThan(now())) {
                $txAt = now()->subMinutes(random_int(0, 59));
            }

            Transaction::create([
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'amount' => $order->total_amount,
                'status' => $status,
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'proof_of_payment' => 'uploads/payments/receipt_' . $order->id . '.png',
                'created_at' => $txAt,
                'updated_at' => $txAt,
            ]);
        }
    }
}
