<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('creates an order from an authenticated JSON checkout request', function () {
    config(['services.printify.shop_id' => 'test-shop']);

    Http::fake([
        '*' => Http::response([
            'id' => 'test-product',
            'title' => 'Test shirt',
            'variants' => [[
                'id' => 123456,
                'title' => 'Medium',
                'price' => 1250,
                'is_enabled' => true,
                'is_available' => true,
            ]],
            'images' => [[
                'is_default' => true,
                'src' => 'https://example.test/test-shirt.jpg',
            ]],
        ]),
    ]);

    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $response = $this->postJson('/api/orders', [
        'line_items' => [[
            'product_id' => 'test-product',
            'variant_id' => 123456,
            'quantity' => 2,
        ]],
        'address_to' => [
            'first_name' => 'Test',
            'last_name' => 'Customer',
            'email' => 'customer@example.test',
            'phone' => '+33123456789',
            'country' => 'fr',
            'region' => 'Ile-de-France',
            'address1' => '1 Test Street',
            'address2' => '',
            'city' => 'Paris',
            'zip' => '75001',
        ],
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.status', 'pending')
        ->assertJsonPath('data.payment_status', 'pending')
        ->assertJsonPath('data.subtotal', 25)
        ->assertJsonPath('data.total', 25)
        ->assertJsonPath('data.items.0.title', 'Test shirt')
        ->assertJsonPath('data.items.0.variant_id', '123456')
        ->assertJsonPath('data.items.0.quantity', 2)
        ->assertJsonPath('data.items.0.image', 'https://example.test/test-shirt.jpg');

    $orderId = $response->json('data.id');

    $this->assertDatabaseHas('orders', [
        'id' => $orderId,
        'user_id' => $user->id,
        'status' => 'pending',
        'currency' => 'USD',
        'subtotal' => 25,
        'total' => 25,
    ]);
    $this->assertDatabaseHas('order_items', [
        'order_id' => $orderId,
        'product_id' => 'test-product',
        'product_title' => 'Test shirt',
        'printify_variant_id' => '123456',
        'variant_title' => 'Medium',
        'quantity' => 2,
        'unit_price' => 12.5,
        'image_url' => 'https://example.test/test-shirt.jpg',
    ]);
    $this->assertDatabaseHas('payments', [
        'order_id' => $orderId,
        'status' => 'pending',
        'amount' => 25,
        'currency' => 'USD',
    ]);
    $this->assertDatabaseHas('order_events', [
        'order_id' => $orderId,
        'type' => 'order_created',
        'to_status' => 'pending',
    ]);

    Http::assertSent(fn ($request): bool => str_ends_with($request->url(), '/shops/test-shop/products/test-product.json'));
});
