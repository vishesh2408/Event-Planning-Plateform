<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vendor>
 */
class VendorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'email' => fake()->companyEmail(),
            'phone' => fake()->phoneNumber(),
            'service_type' => fake()->randomElement(['Catering','Decoration','Photography','Music','Logistics']),
            'cost' => fake()->numberBetween(100,1000),
            'notes' => fake()->sentence(),
            'vendor_secret' => \Illuminate\Support\Str::random(40),
        ];
    }
}
