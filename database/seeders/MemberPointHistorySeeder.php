<?php

namespace Database\Seeders;

use App\Models\MemberPoint;
use App\Models\MemberPointHistory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MemberPointHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
		// Untuk setiap MemberPoint, buat beberapa riwayat
		$memberPoints = MemberPoint::all();

		foreach ($memberPoints as $memberPoint) {
			MemberPointHistory::factory()
				->count(fake()->numberBetween(3, 7))
				->for($memberPoint, 'memberPoint')
				->create();
		}
    }
}
