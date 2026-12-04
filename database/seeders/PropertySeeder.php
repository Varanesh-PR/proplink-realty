<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Property;
use App\Models\User;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if (!$user) {
            $this->command->error('Please register a user before running this seeder.');
            return;
        }

        $properties = [
            [
                'title' => 'Modern 3 BHK Villa',
                'property_type' => 'House',
                'listing_type' => 'Sale',
                'price' => 3500000,
                'location' => 'Mysuru',
                'bedrooms' => 3,
                'bathrooms' => 3,
                'area_sqft' => 2000,
                'description' => 'Beautiful modern villa with garden and parking.',
                'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=900',
            ],
            [
                'title' => 'Premium 4 BHK House',
                'property_type' => 'House',
                'listing_type' => 'Sale',
                'price' => 2500000,
                'location' => 'Mangaluru',
                'bedrooms' => 4,
                'bathrooms' => 3,
                'area_sqft' => 3000,
                'description' => 'Premium independent house with modern design.',
                'image' => 'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?w=900',
            ],
            [
                'title' => '2 BHK Apartment',
                'property_type' => 'Apartment',
                'listing_type' => 'Rent',
                'price' => 18000,
                'location' => 'Bengaluru',
                'bedrooms' => 2,
                'bathrooms' => 2,
                'area_sqft' => 1200,
                'description' => 'Comfortable apartment with parking and lift.',
                'image' => 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=900',
            ],
            [
                'title' => 'Independent Luxury House',
                'property_type' => 'House',
                'listing_type' => 'Sale',
                'price' => 1750000,
                'location' => 'Hubballi',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area_sqft' => 1800,
                'description' => 'Independent house with beautiful interiors.',
                'image' => 'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?w=900',
            ],
            [
                'title' => 'Modern Commercial Space',
                'property_type' => 'Commercial',
                'listing_type' => 'Rent',
                'price' => 50000,
                'location' => 'Bengaluru',
                'bedrooms' => 0,
                'bathrooms' => 2,
                'area_sqft' => 2500,
                'description' => 'Modern commercial office space.',
                'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=900',
            ],
            [
                'title' => 'Luxury 5 BHK Villa',
                'property_type' => 'House',
                'listing_type' => 'Sale',
                'price' => 5000000,
                'location' => 'Bengaluru',
                'bedrooms' => 5,
                'bathrooms' => 5,
                'area_sqft' => 4000,
                'description' => 'Luxury villa with swimming pool and garden.',
                'image' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=900',
            ],
        ];

        foreach ($properties as $property) {
            Property::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'title' => $property['title'],
                ],
                array_merge($property, [
                    'user_id' => $user->id,
                ])
            );
        }

        $this->command->info('Six sample properties added successfully!');
    }
}
