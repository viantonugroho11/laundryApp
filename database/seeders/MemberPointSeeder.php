<?php

namespace Database\Seeders;

use App\Models\MemberPoint;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MemberPointSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
		// Buat MemberPoint untuk setiap user berperan 'user' jika belum ada
		$users = User::where('role', 'user')->get();

		foreach ($users as $user) {
			MemberPoint::firstOrCreate(
				['user_id' => $user->id],
				['points' => fake()->numberBetween(0, 1000)]
			);
		}
    }
}
