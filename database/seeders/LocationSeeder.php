<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $types = ['Office', 'School', 'Polling Center', 'Community Hall'];

        for ($i = 1; $i <= 10; $i++) {
            Location::create([
                'name' => "Location {$i}",
                'address' => "{$i} Main Street",
                'latitude' => 37.77 + ($i * 0.01),
                'longitude' => -122.41 + ($i * 0.01),
                'type' => $types[array_rand($types)],
                'participation_rate' => rand(30, 90),
                'voting_rate' => rand(20, 85),
                'metadata' => [
                    'contact' => "contact{$i}@example.com",
                    'notes' => Str::random(16),
                ],
            ]);
        }
    }
}
