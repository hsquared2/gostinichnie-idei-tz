<?php

namespace Tests\Feature;

use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     */
    public function it_can_create_a_booking(): void
    {
        $guide = Guide::factory()->create();
        $bookingData = [
            'guide_id' => $guide->id,
            'date' => '2025-01-01',
            'tour_name' => 'Test Tour',
            'participants_count' => 1, // Added required field
            'hunter_name' => 'Test Hunter', // Added to satisfy NOT NULL constraint
        ];

        $response = $this->postJson('/api/bookings', $bookingData);

        $response->assertOk();
        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('hunting_bookings', [
            'guide_id' => $guide->id,
            'date' => '2025-01-01',
            'tour_name' => 'Test Tour',
        ]);
    }

    /**
     * @test
     */
    public function it_cannot_create_a_booking_for_the_same_guide_on_the_same_date(): void
    {
        $guide = Guide::factory()->create();
        HuntingBooking::factory()->create([
            'guide_id' => $guide->id,
            'date' => '2025-01-01',
        ]);

        $bookingData = [
            'guide_id' => $guide->id,
            'date' => '2025-01-01',
            'tour_name' => 'Test Tour',
            'participants_count' => 1,
            'hunter_name' => 'Test Hunter',
        ];

        $response = $this->postJson('/api/bookings', $bookingData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('date');
    }
}
