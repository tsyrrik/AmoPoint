<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatsControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_redirects_unauthenticated_user_to_login(): void
    {
        $response = $this->get('/admin/stats');
        $response->assertRedirect('/login');
    }

    public function test_renders_chart_data_for_authenticated_admin(): void
    {
        Visit::factory()->count(5)->create([
            'city'       => 'Moscow',
            'created_at' => now()->subMinutes(30),
        ]);
        Visit::factory()->count(3)->create([
            'city'       => 'Berlin',
            'created_at' => now()->subHours(2),
        ]);

        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get('/admin/stats');

        $response->assertOk();
        $response->assertSee('chartByHour');
        $response->assertSee('chartByCity');
        $response->assertSee('Moscow');
        $response->assertSee('Berlin');
    }

    public function test_pads_missing_hours_with_zero(): void
    {
        Visit::factory()->create(['created_at' => now()->subHours(5)]);

        $admin    = User::factory()->create();
        $response = $this->actingAs($admin)->get('/admin/stats');

        $response->assertOk();
        $response->assertViewHas('byHour', function ($byHour) {
            if (count($byHour) !== 24) {
                return false;
            }
            $emptyHourBuckets = array_filter($byHour, fn ($bucket) => $bucket['count'] === 0);

            return count($emptyHourBuckets) === 23;
        });
    }
}
