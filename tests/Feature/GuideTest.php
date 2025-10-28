<?php

namespace Tests\Feature;

use App\Models\Guide;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuideTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     */
    public function it_can_filter_guides_by_min_experience(): void
    {
        Guide::factory()->create(['experience_years' => 2, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 5, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 5, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 10, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 3, 'is_active' => false]);


        $response = $this->getJson('/api/guides?min_experience=5');

        $response->assertOk();
        $response->assertJsonCount(3, 'data');
        $response->assertJsonFragment(['yearsOfExperience' => 5]);
        $response->assertJsonFragment(['yearsOfExperience' => 10]);
        $response->assertJsonMissing(['yearsOfExperience' => 2]);
        $response->assertJsonMissing(['yearsOfExperience' => 3]);
    }
}
