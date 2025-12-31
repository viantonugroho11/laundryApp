<?php

namespace Database\Seeders;

use App\Models\LaundryPackage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LaundryPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Cuci Kering (Per Kg)',
                'price' => 15000,
                'description' => 'Layanan cuci kering standar per kilogram.',
                'image' => 'frontend/assets/img/gallery/offers1.png',
                'is_active' => true,
                'slug' => Str::slug('Cuci Kering Per Kg'),
                'type' => 'weight',
                'duration_value' => '2',
                'duration_type' => 'days',
                'point_value' => '10',
            ],
            [
                'name' => 'Cuci Setrika (Per Kg)',
                'price' => 25000,
                'description' => 'Layanan cuci dan setrika per kilogram.',
                'image' => 'frontend/assets/img/gallery/offers2.png',
                'is_active' => true,
                'slug' => Str::slug('Cuci Setrika Per Kg'),
                'type' => 'weight',
                'duration_value' => '3',
                'duration_type' => 'days',
                'point_value' => '15',
            ],
            [
                'name' => 'Setrika Saja (Per Kg)',
                'price' => 12000,
                'description' => 'Layanan setrika pakaian per kilogram.',
                'image' => 'frontend/assets/img/gallery/offers3.png',
                'is_active' => true,
                'slug' => Str::slug('Setrika Saja Per Kg'),
                'type' => 'weight',
                'duration_value' => '1',
                'duration_type' => 'days',
                'point_value' => '8',
            ],
            [
                'name' => 'Dry Clean (Per Item)',
                'price' => 30000,
                'description' => 'Layanan dry clean untuk pakaian tertentu.',
                'image' => 'frontend/assets/img/gallery/offers4.png',
                'is_active' => true,
                'slug' => Str::slug('Dry Clean Per Item'),
                'type' => 'piece',
                'duration_value' => '4',
                'duration_type' => 'days',
                'point_value' => '20',
            ],
            [
                'name' => 'Selimut / Bed Cover (Per Item)',
                'price' => 40000,
                'description' => 'Layanan cuci untuk selimut atau bed cover.',
                'image' => 'frontend/assets/img/gallery/offers2.png',
                'is_active' => true,
                'slug' => Str::slug('Selimut Bed Cover Per Item'),
                'type' => 'piece',
                'duration_value' => '3',
                'duration_type' => 'days',
                'point_value' => '25',
            ],
        ];

        foreach ($packages as $pkg) {
            LaundryPackage::updateOrCreate(
                ['slug' => $pkg['slug']],
                $pkg
            );
        }
    }
}
