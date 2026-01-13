<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Event;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition()
    {
        $start = $this->faker->dateTimeBetween('+1 days', '+30 days');
        $end = (clone $start)->modify('+'.rand(1,8).' hours');

        return [
            'user_id' => null, // set in test when needed
            'title' => $this->faker->sentence(3),
            'date' => $this->faker->date(),
            'event_date' => $this->faker->dateTimeBetween('-10 days', '+40 days'),
            'location' => $this->faker->city,
            'budget' => $this->faker->numberBetween(500, 50000),
            'vendor_id' => null,
            'type' => $this->faker->randomElement(['Seminar','Festival','Corporate Meet','Social']),
            'start_time' => $start,
            'end_time' => $end,
            'total_cost' => 0,
        ];
    }
}
