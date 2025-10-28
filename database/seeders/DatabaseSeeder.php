<?php

namespace Database\Seeders;

use App\Models\Guide;
use App\Models\HuntingBooking;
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
        $guides = Guide::factory(20)->create();

        HuntingBooking::factory(20)->create()->each(function ($booking) use ($guides) {
            $booking->update(['guide_id' => $guides->where('is_active', true)->random()->id]);
        });
    }
}
