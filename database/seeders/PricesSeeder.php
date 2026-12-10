<?php
namespace Database\Seeders;

use App\Models\Price;
use App\Models\Sneaker;
use Illuminate\Database\Seeder;

class PricesSeeder extends Seeder
{
    public function run(): void
    {
        $airForce = Sneaker::where('name', 'Air Force 1 Low')->first();
        $airMax = Sneaker::where('name', 'Air Max 90')->first();
        $dunk = Sneaker::where('name', 'Dunk Low')->first();
        $samba = Sneaker::where('name', 'Samba OG')->first();
        $superstar = Sneaker::where('name', 'Superstar')->first();
        $gazelle = Sneaker::where('name', 'Gazelle')->first();
        $suede = Sneaker::where('name', 'Suede Classic')->first();
        $rsx = Sneaker::where('name', 'RS-X')->first();
        $nb574 = Sneaker::where('name', '574')->first();
        $chuck = Sneaker::where('name', 'Chuck Taylor All Star')->first();

        Price::insert([
            [
                'price' => 10999,
                'in_effect_date' => '2024-01-01 00:00:00',
                'sneaker_id' => $airForce?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'price' => 11999,
                'in_effect_date' => '2025-01-01 00:00:00',
                'sneaker_id' => $airForce?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'price' => 14999,
                'in_effect_date' => '2024-01-01 00:00:00',
                'sneaker_id' => $airMax?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'price' => 11999,
                'in_effect_date' => '2024-01-01 00:00:00',
                'sneaker_id' => $dunk?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'price' => 11999,
                'in_effect_date' => '2024-01-01 00:00:00',
                'sneaker_id' => $samba?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'price' => 10999,
                'in_effect_date' => '2024-01-01 00:00:00',
                'sneaker_id' => $superstar?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'price' => 10999,
                'in_effect_date' => '2024-01-01 00:00:00',
                'sneaker_id' => $gazelle?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'price' => 8999,
                'in_effect_date' => '2025-01-01 00:00:00',
                'sneaker_id' => $gazelle?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'price' => 7995,
                'in_effect_date' => '2024-01-01 00:00:00',
                'sneaker_id' => $suede?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'price' => 11995,
                'in_effect_date' => '2024-01-01 00:00:00',
                'sneaker_id' => $rsx?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'price' => 9999,
                'in_effect_date' => '2024-01-01 00:00:00',
                'sneaker_id' => $nb574?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'price' => 6999,
                'in_effect_date' => '2024-01-01 00:00:00',
                'sneaker_id' => $chuck?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}