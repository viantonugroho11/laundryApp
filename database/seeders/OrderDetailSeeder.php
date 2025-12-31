<?php

namespace Database\Seeders;

use App\Models\LaundryPackage;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = LaundryPackage::query()->get();
        if ($packages->isEmpty()) {
            return;
        }

        $orders = Order::query()->get();
        foreach ($orders as $order) {
            $detailsCount = random_int(1, 3);
            $orderTotal = 0;

            for ($i = 0; $i < $detailsCount; $i++) {
                $package = $packages->random();
                $quantity = random_int(1, 5);
                $price = (float) $package->price;
                $lineTotal = $price * $quantity;

                OrderDetail::create([
                    'order_id' => $order->id,
                    'laundry_package_id' => $package->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total_amount' => $lineTotal,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->created_at,
                ]);

                $orderTotal += $lineTotal;
            }

            $order->update([
                'total_amount' => $orderTotal,
            ]);
        }
    }
}
