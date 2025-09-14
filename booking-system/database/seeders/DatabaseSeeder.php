<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use App\Models\Booking;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $rooms = Room::factory()->count(3)->sequence(
            ['name' => 'Room A', 'capacity' => 2],
            ['name' => 'Room B', 'capacity' => 4],
            ['name' => 'Room C', 'capacity' => 1],
        )->create();

        foreach ($rooms as $room) {
            Booking::factory()->create([
                'room_id' => $room->id,
                'guest_name' => 'Alice',
                'start_at' => now()->addDay()->setTime(9, 0),
                'end_at' => now()->addDay()->setTime(10, 0),
            ]);
            Booking::factory()->create([
                'room_id' => $room->id,
                'guest_name' => 'Bob',
                'start_at' => now()->addDay()->setTime(10, 30),
                'end_at' => now()->addDay()->setTime(11, 30),
            ]);
        }
    }
}
