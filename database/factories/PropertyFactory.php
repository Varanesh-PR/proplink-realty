<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'property_type' => fake()->randomElement([
                'House',
                'Apartment',
                'Land',
                'Commercial',
            ]),
            'listing_type' => fake()->randomElement([
                'Sale',
                'Rent',
            ]),
            'price' => fake()->numberBetween(100000, 10000000),
            'location' => fake()->city(),
            'bedrooms' => fake()->numberBetween(1, 5),
            'bathrooms' => fake()->numberBetween(1, 4),
            'area_sqft' => fake()->numberBetween(500, 5000),
            'description' => fake()->paragraph(),
            'status' => 'available',
            'image' => null,
        ];
    }
}