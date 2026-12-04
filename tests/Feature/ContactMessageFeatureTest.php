<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_contact_property_seller(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();

        $property = Property::factory()->create([
            'user_id' => $seller->id,
        ]);

        $response = $this->actingAs($buyer)->post(
            route('contact.store', $property),
            [
                'name' => 'Test Buyer',
                'email' => 'buyer@example.com',
                'phone' => '9876543210',
                'message' => 'I am interested in this property.',
            ]
        );

        $response->assertSessionHas(
            'success',
            'Your message has been sent to the seller!'
        );

        $this->assertDatabaseHas('contact_messages', [
            'property_id' => $property->id,
            'sender_id' => $buyer->id,
            'seller_id' => $seller->id,
            'email' => 'buyer@example.com',
        ]);
    }

    public function test_seller_cannot_contact_themselves(): void
    {
        $seller = User::factory()->create();

        $property = Property::factory()->create([
            'user_id' => $seller->id,
        ]);

        $response = $this->actingAs($seller)->post(
            route('contact.store', $property),
            [
                'name' => 'Test Seller',
                'email' => $seller->email,
                'message' => 'Testing my own property.',
            ]
        );

        $response->assertSessionHas('error', 'You cannot contact yourself.');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_message_requires_valid_fields(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();

        $property = Property::factory()->create([
            'user_id' => $seller->id,
        ]);

        $response = $this->actingAs($buyer)->post(
            route('contact.store', $property),
            [
                'name' => '',
                'email' => 'invalid-email',
                'message' => '',
            ]
        );

        $response->assertSessionHasErrors([
            'name',
            'email',
            'message',
        ]);

        $this->assertDatabaseCount('contact_messages', 0);
    }
}