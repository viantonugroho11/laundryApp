<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::query()->get();
        if ($users->isEmpty()) {
            return;
        }

        $numOrders = 60;
        $statuses = ['pending', 'processing', 'completed'];

        for ($i = 0; $i < $numOrders; $i++) {
            $user = $users->random();
            $daysAgo = random_int(0, 89); // within last 90 days
            $createdAt = Carbon::now()->subDays($daysAgo)->subHours(random_int(0, 23))->subMinutes(random_int(0, 59));
            $deadline = (clone $createdAt)->addDays(random_int(2, 5));

            Order::create([
                'order_number' => 'ORD-' . $createdAt->format('Ymd') . '-' . Str::upper(Str::random(5)),
                'user_id' => $user->id,
                'status' => $statuses[array_rand($statuses)],
                'deadline' => $deadline->toDateString(),
                'total_amount' => 0, // will be updated by OrderDetailSeeder
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }
    }
}
