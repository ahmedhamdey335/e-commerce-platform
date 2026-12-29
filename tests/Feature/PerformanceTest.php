<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Services\PricingService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_and_catalog_have_no_n_plus_one_queries(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Home page (cold cache)
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get('/')->assertStatus(200);
        $coldQueries = count(DB::getQueryLog());
        $this->assertLessThanOrEqual(8, $coldQueries, "Expected <= 8 queries on cold homepage, got {$coldQueries}");

        // Home page (warm cache)
        DB::flushQueryLog();
        $this->get('/')->assertStatus(200);
        $warmQueries = count(DB::getQueryLog());
        $this->assertLessThanOrEqual(2, $warmQueries, "Expected <= 2 queries on warm homepage, got {$warmQueries}");

        // Product catalog with 24 seeded items
        DB::flushQueryLog();
        $this->get('/products')->assertStatus(200);
        $catalogQueries = count(DB::getQueryLog());
        $this->assertLessThanOrEqual(8, $catalogQueries, "Expected <= 8 queries on catalog, got {$catalogQueries}");

        // Product detail page with related items
        $product = Product::firstOrFail();
        DB::flushQueryLog();
        $this->get("/products/{$product->id}")->assertStatus(200);
        $detailQueries = count(DB::getQueryLog());
        $this->assertLessThanOrEqual(8, $detailQueries, "Expected <= 8 queries on product detail, got {$detailQueries}");
    }

    public function test_cart_and_dashboards_have_bounded_query_counts(): void
    {
        $this->seed(DatabaseSeeder::class);

        $customer = User::where('role', 'customer')->firstOrFail();
        $products = Product::take(8)->get();
        foreach ($products as $p) {
            CartItem::create(['user_id' => $customer->id, 'product_id' => $p->id, 'quantity' => 1]);
        }

        // Cart with 8 products from multiple sellers (must eager-load product.seller!)
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->actingAs($customer)->get('/cart')->assertStatus(200);
        $cartQueries = count(DB::getQueryLog());
        $this->assertLessThanOrEqual(8, $cartQueries, "Expected <= 8 queries on cart with 8 items, got {$cartQueries}");

        // Seller dashboard
        $seller = User::where('role', 'seller')->firstOrFail();
        DB::flushQueryLog();
        $this->actingAs($seller)->get('/seller/dashboard')->assertStatus(200);
        $sellerQueries = count(DB::getQueryLog());
        $this->assertLessThanOrEqual(10, $sellerQueries, "Expected <= 10 queries on seller dashboard, got {$sellerQueries}");

        // Admin dashboard
        $admin = User::where('role', 'admin')->firstOrFail();
        DB::flushQueryLog();
        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $adminQueries = count(DB::getQueryLog());
        $this->assertLessThanOrEqual(10, $adminQueries, "Expected <= 10 queries on admin dashboard, got {$adminQueries}");
    }

    public function test_pricing_service_handles_cents_boundaries_and_free_shipping(): void
    {
        // Empty cart
        $empty = PricingService::calculateCartTotals(collect());
        $this->assertEquals(0.00, $empty['total']);
        $this->assertEquals(0.00, $empty['shipping']);

        // Just under free shipping threshold ($99.99)
        $itemBelow = (object) ['quantity' => 1, 'product' => (object) ['price' => 9999]];
        $below = PricingService::calculateCartTotals(collect([$itemBelow]));
        $this->assertEquals(99.99, $below['subtotal']);
        $this->assertEquals(5.00, $below['shipping']);
        $this->assertEquals(10.00, $below['tax']);
        $this->assertEquals(114.99, $below['total']);

        // Exact free shipping threshold ($100.00)
        $itemExact = (object) ['quantity' => 1, 'product' => (object) ['price' => 10000]];
        $exact = PricingService::calculateCartTotals(collect([$itemExact]));
        $this->assertEquals(100.00, $exact['subtotal']);
        $this->assertEquals(0.00, $exact['shipping']);
        $this->assertEquals(10.00, $exact['tax']);
        $this->assertEquals(110.00, $exact['total']);
    }

    public function test_api_cart_enforces_cumulative_stock_limit(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $product = Product::factory()->create(['stock' => 3, 'price' => 2000]);

        $this->actingAs($customer)
            ->postJson('/api/cart', ['product_id' => $product->id, 'quantity' => 2])
            ->assertStatus(201);

        // Adding 2 more would make 4 > 3 stock -> must fail with 400
        $this->actingAs($customer)
            ->postJson('/api/cart', ['product_id' => $product->id, 'quantity' => 2])
            ->assertStatus(400);
    }
}
