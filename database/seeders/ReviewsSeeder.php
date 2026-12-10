<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\Sneaker;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewsSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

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

        Review::insert([
            [
                'comment' => 'Tijdloze sneaker die overal bij past.',
                'rating' => 5,
                'sneaker_id' => $airForce?->id,
                'user_id' => $user?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'comment' => 'Mooie kleuren en loopt erg lekker.',
                'rating' => 5,
                'sneaker_id' => $airMax?->id,
                'user_id' => $user?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'comment' => 'Ziet er goed uit, maar kreukt wel snel.',
                'rating' => 4,
                'sneaker_id' => $dunk?->id,
                'user_id' => $user?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'comment' => 'Heel comfortabel en stijlvol.',
                'rating' => 5,
                'sneaker_id' => $samba?->id,
                'user_id' => $user?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'comment' => 'Klassiek model, in het begin wel wat stijf.',
                'rating' => 4,
                'sneaker_id' => $superstar?->id,
                'user_id' => $user?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'comment' => 'Leuke retro look, maar de zool is vrij dun.',
                'rating' => 3,
                'sneaker_id' => $gazelle?->id,
                'user_id' => $user?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'comment' => 'Zacht materiaal en draagt prettig.',
                'rating' => 4,
                'sneaker_id' => $suede?->id,
                'user_id' => $user?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'comment' => 'Opvallend design, maar niet helemaal mijn smaak.',
                'rating' => 3,
                'sneaker_id' => $rsx?->id,
                'user_id' => $user?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'comment' => 'Ideaal voor de hele dag lopen.',
                'rating' => 5,
                'sneaker_id' => $nb574?->id,
                'user_id' => $user?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'comment' => 'Goede prijs, maar weinig demping.',
                'rating' => 3,
                'sneaker_id' => $chuck?->id,
                'user_id' => $user?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}