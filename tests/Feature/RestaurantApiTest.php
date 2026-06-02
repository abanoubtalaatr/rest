<?php

use App\Models\Reservation;
use App\Models\User;
use Database\Seeders\RestaurantSeeder;

beforeEach(function () {
    $this->seed(RestaurantSeeder::class);
});

it('returns menu items', function () {
    $this->getJson('/api/v1/menu')
        ->assertOk()
        ->assertJsonStructure(['data' => [['id', 'name', 'price']]]);
});

it('returns restaurant info', function () {
    $this->getJson('/api/v1/restaurant')
        ->assertOk()
        ->assertJsonPath('data.name', 'مطعم النخبة');
});

it('creates a reservation when slot is available', function () {
    $date = now()->addDay();

    if ($date->dayOfWeek === 5) {
        $date = $date->addDay();
    }

    $this->postJson('/api/v1/reservations', [
        'customer_name' => 'Test Guest',
        'phone' => '01000000000',
        'email' => 'guest@test.com',
        'reservation_date' => $date->toDateString(),
        'reservation_time' => '14:00',
        'guests_count' => 2,
    ])
        ->assertCreated()
        ->assertJsonPath('data.status', 'pending');

    expect(Reservation::query()->count())->toBe(1);
});

it('allows admin to update reservation status', function () {
    $user = User::query()->where('email', 'admin@restaurant.test')->first();
    $date = now()->addDay();

    if ($date->dayOfWeek === 5) {
        $date = $date->addDay();
    }

    $reservation = Reservation::query()->create([
        'customer_name' => 'Admin Test',
        'phone' => '01000000001',
        'email' => 'admin-test@test.com',
        'reservation_date' => $date->toDateString(),
        'reservation_time' => '15:00:00',
        'guests_count' => 2,
        'status' => 'pending',
    ]);

    $this->actingAs($user, 'sanctum')
        ->patchJson("/api/v1/admin/reservations/{$reservation->id}/status", [
            'status' => 'confirmed',
        ])
        ->assertOk()
        ->assertJsonPath('data.status', 'confirmed');
});
