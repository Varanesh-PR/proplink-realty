<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_property(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('properties.store'), [
            'title' => 'Modern Family House',
            'property_type' => 'House',
            'listing_type' => 'Sale',
            'price' => 5000000,
            'location' => 'Bengaluru',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'area_sqft' => 1500,
            'description' => 'Beautiful family house.',
        ]);

        $response->assertRedirect(route('properties.index'));

        $this->assertDatabaseHas('properties', [
            'user_id' => $user->id,
            'title' => 'Modern Family House',
        ]);
    }

    public function test_authenticated_user_can_view_property_listing(): void
    {
        $user = User::factory()->create();

        Property::factory()->create([
            'user_id' => $user->id,
            'title' => 'Test Property',
        ]);

        $response = $this->actingAs($user)->get(route('properties.index'));

        $response->assertOk();
        $response->assertSee('Test Property');
    }

    public function test_owner_can_update_property(): void
    {
        $user = User::factory()->create();

        $property = Property::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->put(
            route('properties.update', $property),
            [
                'title' => 'Updated House',
                'property_type' => 'House',
                'listing_type' => 'Sale',
                'price' => 6000000,
                'location' => 'Bengaluru',
            ]
        );

        $response->assertRedirect(route('properties.index'));

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'title' => 'Updated House',
        ]);
    }

    public function test_owner_can_delete_property(): void
    {
        $user = User::factory()->create();

        $property = Property::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->delete(
            route('properties.destroy', $property)
        );

        $response->assertRedirect(route('properties.index'));

        $this->assertDatabaseMissing('properties', [
            'id' => $property->id,
        ]);
    }

    public function test_user_cannot_edit_another_users_property(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $property = Property::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->actingAs($otherUser)->get(
            route('properties.edit', $property)
        );

        $response->assertForbidden();
    }

    public function test_user_cannot_delete_another_users_property(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $property = Property::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->actingAs($otherUser)->delete(
            route('properties.destroy', $property)
        );

        $response->assertForbidden();

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
        ]);
    }
}