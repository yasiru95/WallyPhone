<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = Carbon::instance($this->faker->dateTimeBetween('+1 day', '+2 days'))->setTime(9, 0);
        $end = (clone $start)->addHour();
        return [
            'room_id' => Room::factory(),
            'guest_name' => $this->faker->name(),
            'start_at' => $start,
            'end_at' => $end,
        ];
    }
}
