<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\CatalogCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaunchHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_image_upload_replace_and_cleanup_and_rejects_svg_xss(): void
    {
        Storage::fake('public');
        $seller = User::factory()->create(['role' => 'seller']);

        // 1. Reject SVG upload (stored XSS vector)
        $svg = UploadedFile::fake()->createWithContent('evil.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
        $this->actingAs($seller)
            ->post(route('seller.products.store'), [
                'name' => 'XSS Attempt',
                'price' => '10.00',
                'stock' => 5,
                'image' => $svg,
            ])
            ->assertSessionHasErrors('image');

        // 2. Reject oversized file (> 2048 KB)
        $huge = UploadedFile::fake()->image('huge.png')->size(2500);
        $this->actingAs($seller)
            ->post(route('seller.products.store'), [
                'name' => 'Too Big',
                'price' => '10.00',
                'stock' => 5,
                'image' => $huge,
            ])
            ->assertSessionHasErrors('image');

        // 3. Accept valid PNG upload
        $img1 = UploadedFile::fake()->image('keyboard.png', 400, 300);
        $this->actingAs($seller)
            ->post(route('seller.products.store'), [
                'name' => 'Mechanical Board',
                'price' => '99.00',
                'stock' => 10,
                'image' => $img1,
            ])
            ->assertRedirect(route('seller.products.index'));

        $product = Product::where('name', 'Mechanical Board')->firstOrFail();
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);
        $firstImagePath = $product->image;

        // 4. Replace image -> old file cleaned up, new file stored
        $img2 = UploadedFile::fake()->image('keyboard-v2.jpg', 400, 300);
        $this->actingAs($seller)
            ->put(route('seller.products.update', $product), [
                'name' => 'Mechanical Board',
                'price' => '109.00',
                'stock' => 10,
                'image' => $img2,
            ])
            ->assertRedirect(route('seller.products.index'));

        $product->refresh();
        $this->assertNotEquals($firstImagePath, $product->image);
        Storage::disk('public')->assertMissing($firstImagePath);
        Storage::disk('public')->assertExists($product->image);
        $secondImagePath = $product->image;

        // 5. Delete product -> image removed from disk
        $this->actingAs($seller)
            ->delete(route('seller.products.destroy', $product))
            ->assertRedirect(route('seller.products.index'));

        Storage::disk('public')->assertMissing($secondImagePath);
    }

    public function test_cancelled_and_delivered_orders_enforce_terminal_inventory_rules(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $seller = User::factory()->create(['role' => 'seller']);
        $customer = User::factory()->create(['role' => 'customer']);
        $product = Product::factory()->create(['user_id' => $seller->id, 'price' => 2500, 'stock' => 5]);

        $order = Order::create([
            'user_id' => $customer->id,
            'total_price' => 50.00,
            'status' => 'pending',
            'address' => '123 Way',
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 2500,
        ]);

        // Web: pending -> cancelled restores stock 5 -> 7
        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => 'cancelled'])
            ->assertRedirect();
        $this->assertEquals(7, $product->fresh()->stock);

        // Web: attempting cancelled -> pending MUST be rejected so stock cannot be double-restored
        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => 'pending'])
            ->assertSessionHas('error');
        $this->assertEquals('cancelled', $order->fresh()->status);
        $this->assertEquals(7, $product->fresh()->stock);

        // API: attempting cancelled -> processing MUST return 422
        $this->actingAs($admin)
            ->patchJson("/api/orders/{$order->id}/status", ['status' => 'processing'])
            ->assertStatus(422);
        $this->assertEquals('cancelled', $order->fresh()->status);

        // Delivered orders cannot be cancelled either (Web & API)
        $deliveredOrder = Order::create([
            'user_id' => $customer->id,
            'total_price' => 25.00,
            'status' => 'delivered',
            'address' => '123 Way',
        ]);
        OrderItem::create([
            'order_id' => $deliveredOrder->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 2500,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $deliveredOrder), ['status' => 'cancelled'])
            ->assertSessionHas('error');
        $this->actingAs($admin)
            ->patchJson("/api/orders/{$deliveredOrder->id}/status", ['status' => 'cancelled'])
            ->assertStatus(422);
        $this->assertEquals(7, $product->fresh()->stock);
    }

    public function test_api_order_show_scopes_items_for_sellers_and_protects_ordered_product_delete(): void
    {
        Storage::fake('public');

        $seller1 = User::factory()->create(['role' => 'seller']);
        $seller2 = User::factory()->create(['role' => 'seller']);
        $customer = User::factory()->create(['role' => 'customer']);

        $imagePath = UploadedFile::fake()->image('item.png')->store('products', 'public');
        $p1 = Product::factory()->create(['user_id' => $seller1->id, 'name' => 'Seller1 Gadget', 'price' => 4000, 'image' => $imagePath]);
        $p2 = Product::factory()->create(['user_id' => $seller2->id, 'name' => 'Seller2 Secret', 'price' => 9000]);

        $order = Order::create([
            'user_id' => $customer->id,
            'total_price' => 130.00,
            'status' => 'processing',
            'address' => 'Private Address 99',
        ]);
        OrderItem::create(['order_id' => $order->id, 'product_id' => $p1->id, 'quantity' => 1, 'price' => 4000]);
        OrderItem::create(['order_id' => $order->id, 'product_id' => $p2->id, 'quantity' => 1, 'price' => 9000]);

        // Seller1 viewing GET /api/orders/{order} must ONLY see their own items (no Seller2 items, no private address)
        $response = $this->actingAs($seller1)->getJson("/api/orders/{$order->id}");
        $response->assertStatus(200)
            ->assertJsonPath('data.order_id', $order->id)
            ->assertJsonCount(1, 'data.seller_items')
            ->assertJsonPath('data.seller_items.0.product_name', 'Seller1 Gadget')
            ->assertJsonMissing(['product_name' => 'Seller2 Secret'])
            ->assertJsonMissing(['address' => 'Private Address 99']);

        // Deleting an ordered product via API must return 409 Conflict AND preserve its image on disk
        $this->actingAs($seller1)
            ->deleteJson("/api/products/{$p1->id}")
            ->assertStatus(409);

        $this->assertDatabaseHas('products', ['id' => $p1->id]);
        Storage::disk('public')->assertExists($imagePath);
    }

    public function test_customer_can_update_own_address_and_cannot_update_others(): void
    {
        $customer1 = User::factory()->create(['role' => 'customer']);
        $customer2 = User::factory()->create(['role' => 'customer']);

        $address = Address::create([
            'user_id' => $customer1->id,
            'title' => 'Old Home',
            'address' => '10 First St',
            'city' => 'Austin',
            'postal_code' => '78701',
            'country' => 'US',
        ]);

        $this->actingAs($customer1)
            ->put(route('account.addresses.update', $address), [
                'title' => 'New Home',
                'address' => '20 Second Ave',
                'city' => 'Denver',
                'postal_code' => '80202',
                'country' => 'US',
            ])
            ->assertRedirect(route('account.addresses.index'));

        $this->assertDatabaseHas('addresses', [
            'id' => $address->id,
            'title' => 'New Home',
            'city' => 'Denver',
        ]);

        $this->actingAs($customer2)
            ->put(route('account.addresses.update', $address), [
                'title' => 'Hijacked',
                'address' => '99 Hack St',
                'city' => 'Nowhere',
                'country' => 'US',
            ])
            ->assertStatus(403);
    }

    public function test_web_registration_normalizes_mixed_case_email_and_admin_cannot_assign_product_to_customer(): void
    {
        // Mixed-case email must normalize cleanly instead of failing with "must be lowercase"
        $this->post('/register', [
            'name' => 'Mobile Shopper',
            'email' => 'Mobile.Shopper@Example.COM',
            'role' => 'customer',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect(route('home'));

        $this->assertDatabaseHas('users', [
            'email' => 'mobile.shopper@example.com',
            'role' => 'customer',
        ]);

        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::where('email', 'mobile.shopper@example.com')->firstOrFail();

        // Admin cannot assign product ownership to a customer user
        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Invalid Owner Item',
                'price' => '25.00',
                'stock' => 5,
                'user_id' => $customer->id,
            ])
            ->assertSessionHasErrors('user_id');
    }

    public function test_failed_web_checkout_rolls_back_saved_address_and_catalog_cache_survives_cache_errors(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $product = Product::factory()->create(['price' => 3000, 'stock' => 1]);

        CartItem::create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 5, // Exceeds stock
        ]);

        $this->actingAs($customer)
            ->post('/checkout', [
                'address_title' => 'Should Rollback',
                'new_address' => '500 Fail Rd',
                'city' => 'Austin',
                'country' => 'US',
                'save_address' => '1',
            ])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('addresses', ['title' => 'Should Rollback']);

        // Confirm CatalogCache gracefully falls back if cache throws an exception
        Cache::shouldReceive('remember')
            ->once()
            ->andThrow(new \RuntimeException('Redis connection refused'));

        $result = CatalogCache::remember('test.key', 60, fn () => 'fallback-ok');
        $this->assertSame('fallback-ok', $result);
    }

    public function test_pages_render_strictly_one_h1_heading(): void
    {
        $html = $this->get('/')->assertStatus(200)->getContent();
        $this->assertStringContainsString('id="app"', $html);
        $this->assertStringContainsString('data-page=', $html);
        $this->assertSame(0, preg_match_all('/<h1\b/i', $html), 'Inertia root shell must not emit duplicate server-side <h1> tags.');
    }
}
