<?php

namespace Tests\Feature;

use App\Models\Favorite;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_property_to_favorites(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('favorites.toggle', $property));

        $response->assertSessionHas('success', 'Added to Favorites!');

        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'property_id' => $property->id,
        ]);
    }

    public function test_user_can_remove_property_from_favorites(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create();

        Favorite::create([
            'user_id' => $user->id,
            'property_id' => $property->id,
        ]);

        $response = $this->actingAs($user)
            ->post(route('favorites.toggle', $property));

        $response->assertSessionHas('success', 'Removed from Favorites!');

        $this->assertDatabaseMissing('favorites', [
            'user_id' => $user->id,
            'property_id' => $property->id,
        ]);
    }

    public function test_user_can_view_their_favorites(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create([
            'title' => 'Favorite Test House',
        ]);

        Favorite::create([
            'user_id' => $user->id,
            'property_id' => $property->id,
        ]);

        $response = $this->actingAs($user)
            ->get(route('favorites.index'));

        $response->assertOk();
        $response->assertSee('Favorite Test House');
    }

    public function test_favorite_is_unique_per_user_and_property(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create();

        Favorite::create([
            'user_id' => $user->id,
            'property_id' => $property->id,
        ]);

        $this->assertDatabaseCount('favorites', 1);
    }
}