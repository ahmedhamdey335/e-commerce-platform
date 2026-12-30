<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class WebSellerPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_as_seller_but_cannot_escalate_to_admin(): void
    {
        $this->post('/register', [
            'name' => 'New Seller Store',
            'email' => 'newseller@example.com',
            'role' => 'seller',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect(route('seller.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'newseller@example.com',
            'role' => 'seller',
        ]);

        auth()->logout();

        // Attempting role=admin must fail validation
        $this->post('/register', [
            'name' => 'Attacker',
            'email' => 'attacker@example.com',
            'role' => 'admin',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'attacker@example.com']);
    }

    public function test_seller_can_create_edit_and_delete_own_products_with_unique_slugs(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $category = Category::factory()->create(['name' => 'Audio', 'slug' => 'audio']);

        // Create first product
        $this->actingAs($seller)
            ->post(route('seller.products.store'), [
                'name' => 'Studio Mic',
                'description' => 'Broadcast USB-C condenser microphone',
                'price' => '129.99',
                'stock' => 15,
                'categories' => [$category->id],
            ])
            ->assertRedirect(route('seller.products.index'));

        $product = Product::where('name', 'Studio Mic')->firstOrFail();
        $this->assertEquals(12999, $product->price);
        $this->assertEquals('studio-mic', $product->slug);

        // Creating a second product with the same name must generate a unique slug, not crash
        $this->actingAs($seller)
            ->post(route('seller.products.store'), [
                'name' => 'Studio Mic',
                'price' => '149.00',
                'stock' => 5,
            ])
            ->assertRedirect(route('seller.products.index'));

        $this->assertDatabaseHas('products', ['slug' => 'studio-mic-2', 'price' => 14900]);

        // Edit product
        $this->actingAs($seller)
            ->put(route('seller.products.update', $product), [
                'name' => 'Studio Mic Pro',
                'price' => '159.50',
                'stock' => 20,
                'categories' => [$category->id],
            ])
            ->assertRedirect(route('seller.products.index'));

        $this->assertEquals(15950, $product->fresh()->price);
        $this->assertEquals(20, $product->fresh()->stock);

        // Delete product without orders
        $this->actingAs($seller)
            ->delete(route('seller.products.destroy', $product))
            ->assertRedirect(route('seller.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_seller_cannot_modify_other_sellers_product_or_delete_ordered_product(): void
    {
        $seller1 = User::factory()->create(['role' => 'seller']);
        $seller2 = User::factory()->create(['role' => 'seller']);
        $customer = User::factory()->create(['role' => 'customer']);

        $product = Product::factory()->create(['user_id' => $seller1->id, 'price' => 2500, 'stock' => 10]);

        // Seller2 blocked from editing/deleting seller1's product
        $this->actingAs($seller2)->get(route('seller.products.edit', $product))->assertStatus(403);
        $this->actingAs($seller2)->delete(route('seller.products.destroy', $product))->assertStatus(403);

        // Attach an order item so product cannot be hard-deleted
        $order = Order::create([
            'user_id' => $customer->id,
            'total_price' => 25.00,
            'status' => 'delivered',
            'address' => '123 Main',
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 2500,
        ]);

        // Graceful redirect with error instead of FK 500 error
        $this->actingAs($seller1)
            ->delete(route('seller.products.destroy', $product))
            ->assertRedirect(route('seller.products.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_seller_dashboard_revenue_excludes_cancelled_orders_and_formats_dollars(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $customer = User::factory()->create(['role' => 'customer']);
        $product = Product::factory()->create(['user_id' => $seller->id, 'price' => 5000, 'stock' => 10]);

        $delivered = Order::create(['user_id' => $customer->id, 'total_price' => 100.00, 'status' => 'delivered', 'address' => 'A']);
        OrderItem::create(['order_id' => $delivered->id, 'product_id' => $product->id, 'quantity' => 2, 'price' => 5000]);

        $cancelled = Order::create(['user_id' => $customer->id, 'total_price' => 500.00, 'status' => 'cancelled', 'address' => 'B']);
        OrderItem::create(['order_id' => $cancelled->id, 'product_id' => $product->id, 'quantity' => 10, 'price' => 5000]);

        $this->actingAs($seller)->get(route('seller.dashboard'))
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Seller/Dashboard')
                ->where('totalRevenue', 100)
                ->where('unitsSold', 2)
                ->where('totalOrders', 2)
            );
    }

    public function test_api_product_ownership_is_assigned_on_create_and_cannot_be_hijacked_on_update(): void
    {
        $seller1 = User::factory()->create(['role' => 'seller']);
        $seller2 = User::factory()->create(['role' => 'seller']);

        $createResponse = $this->actingAs($seller1)->postJson('/api/products', [
            'name' => 'Seller1 Item',
            'price' => 49.99,
            'stock' => 10,
            'user_id' => $seller2->id, // Attempt to spoof owner
        ]);

        $createResponse->assertStatus(201);
        $product = Product::findOrFail($createResponse->json('data.id'));
        $this->assertEquals($seller1->id, $product->user_id);

        // Attempt to hijack ownership via update
        $this->actingAs($seller1)->putJson('/api/products/'.$product->id, [
            'name' => 'Seller1 Item Updated',
            'user_id' => $seller2->id,
        ])->assertStatus(200);

        $this->assertEquals($seller1->id, $product->fresh()->user_id);
    }
}
