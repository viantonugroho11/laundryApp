<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
		// Tambah beberapa user biasa
		User::factory(10)->create();
        $this->call([
            AdminUserSeeder::class,
            LaundryPackageSeeder::class,
            OrderSeeder::class,
            OrderDetailSeeder::class,
            TransactionSeeder::class,
			MemberPointSeeder::class,
			MemberPointHistorySeeder::class,
        ]);
    }
}
