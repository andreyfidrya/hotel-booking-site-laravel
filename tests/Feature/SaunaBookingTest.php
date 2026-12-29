<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SaunaBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_end_time_must_be_after_start_time(): void
    {
        $admin = User::create([
        'name' => 'Test Admin',
        'phone' => '+380501234567',
        'usertype' => 'admin',
        'email' => 'admin@test.local',
        'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($admin)
        ->post(route('admin.sauna-bookings.store'), [
            'booking_id' => 1,
            'booking_date' => '2026-12-28',
            'start_time' => '15:00',
            'end_time' => '14:00',
        ]);

        $response->assertSessionHasErrors(['end_time']);
    }
}