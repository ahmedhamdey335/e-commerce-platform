<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebStorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_launch_data_and_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertEquals(6, Category::count());
        $this->assertEquals(24, Product::count());
        $this->assertEquals(1, User::where('role', 'admin')->count());
        $this->assertEquals(3, User::where('role', 'seller')->count());
        $this->assertEquals(2, User::where('role', 'customer')->count());
        $this->assertEquals(4, Order::count());
    }

    public function test_homepage_renders_categories_accurate_dollar_prices_and_accessible_markup(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Electronics &amp; Audio', false);
        $response->assertSee('Computers &amp; Accessories', false);
        $response->assertSee('<meta name="color-scheme" content="light dark">', false);
        $response->assertSee('Skip to main content');
        // Prices must be rendered in dollars, never raw cents
        $response->assertDontSee('$89,900.00');
        // Strictly one <main> landmark
        $this->assertSame(1, substr_count($response->getContent(), '<main '));
    }

    public function test_product_search_composes_correctly_with_category_filter(): void
    {
        $electronics = Category::factory()->create(['name' => 'Electronics', 'slug' => 'electronics']);
        $fashion = Category::factory()->create(['name' => 'Fashion', 'slug' => 'fashion']);

        $match = Product::factory()->create([
            'name' => 'Smart Lamp',
            'description' => 'Wireless LED lamp',
            'price' => 5000,
            'stock' => 10,
        ]);
        $match->categories()->attach($electronics);

        $wrongCategory = Product::factory()->create([
            'name' => 'Cotton Jacket',
            'description' => 'Wireless pocket inside',
            'price' => 8000,
            'stock' => 10,
        ]);
        $wrongCategory->categories()->attach($fashion);

        $response = $this->get('/products?category=electronics&search=Wireless');

        $response->assertStatus(200);
        $response->assertSee('Smart Lamp');
        $response->assertDontSee('Cotton Jacket');
    }

    public function test_product_catalog_supports_price_range_stock_and_sorting(): void
    {
        Product::factory()->create(['name' => 'Budget Cable', 'price' => 1500, 'stock' => 5]);
        Product::factory()->create(['name' => 'Mid Mouse', 'price' => 5500, 'stock' => 5]);
        Product::factory()->create(['name' => 'Sold Out Keyboard', 'price' => 4500, 'stock' => 0]);
        Product::factory()->create(['name' => 'Flagship Laptop', 'price' => 150000, 'stock' => 2]);

        $response = $this->get('/products?min_price=10&max_price=100&in_stock=1&sort=price_asc');

        $response->assertStatus(200);
        $response->assertSeeInOrder(['Budget Cable', 'Mid Mouse']);
        $response->assertDontSee('Sold Out Keyboard');
        $response->assertDontSee('Flagship Laptop');
    }

    public function test_customer_full_cart_checkout_and_pending_order_cancellation_flow(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $seller = User::factory()->create(['role' => 'seller']);
        $product = Product::factory()->create([
            'user_id' => $seller->id,
            'name' => 'Mechanical Keyboard',
            'price' => 4500, // $45.00
            'stock' => 5,
        ]);

        // Add 2 items ($90.00 subtotal + $5.00 shipping + $9.00 tax = $104.00)
        $this->actingAs($customer)
            ->post('/cart/add', ['product_id' => $product->id, 'quantity' => 2])
            ->assertRedirect();

        $this->actingAs($customer)
            ->get('/cart')
            ->assertStatus(200)
            ->assertSee('$90.00')
            ->assertSee('$5.00')
            ->assertSee('$9.00')
            ->assertSee('$104.00');

        // Checkout with new address and save it
        $this->actingAs($customer)
            ->post('/checkout', [
                'address_title' => 'Home',
                'new_address' => '123 Main St',
                'city' => 'Austin',
                'postal_code' => '78701',
                'country' => 'US',
                'save_address' => '1',
            ])
            ->assertRedirect(route('checkout.success'));

        $order = Order::where('user_id', $customer->id)->firstOrFail();
        $this->assertEquals(104.00, (float) $order->total_price);
        $this->assertEquals(3, $product->fresh()->stock);
        $this->assertDatabaseHas('addresses', ['user_id' => $customer->id, 'city' => 'Austin']);
        $this->assertDatabaseCount('cart_items', 0);

        // Cancel pending order -> stock restored to 5
        $this->actingAs($customer)
            ->post(route('orders.cancel', $order->id))
            ->assertRedirect(route('orders.show', $order->id));

        $this->assertEquals('cancelled', $order->fresh()->status);
        $this->assertEquals(5, $product->fresh()->stock);
    }

    public function test_customer_cannot_cancel_shipped_order_or_delete_other_users_address(): void
    {
        $customer1 = User::factory()->create(['role' => 'customer']);
        $customer2 = User::factory()->create(['role' => 'customer']);

        $order = Order::create([
            'user_id' => $customer1->id,
            'total_price' => 50.00,
            'status' => 'shipped',
            'address' => '123 Main St',
        ]);

        $this->actingAs($customer1)
            ->post(route('orders.cancel', $order->id))
            ->assertSessionHas('error');
        $this->assertEquals('shipped', $order->fresh()->status);

        $otherAddress = Address::create([
            'user_id' => $customer2->id,
            'title' => 'Private',
            'address' => '99 Secret Ln',
            'city' => 'Cairo',
            'postal_code' => '11211',
            'country' => 'Egypt',
        ]);

        $this->actingAs($customer1)
            ->delete(route('account.addresses.destroy', $otherAddress))
            ->assertStatus(403);
        $this->assertDatabaseHas('addresses', ['id' => $otherAddress->id]);
    }

    public function test_all_web_pages_across_all_three_user_roles_render_cleanly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $product = Product::firstOrFail();
        $category = Category::firstOrFail();
        $order = Order::firstOrFail();
        $customer = User::where('role', 'customer')->firstOrFail();
        $seller = User::where('role', 'seller')->firstOrFail();
        $sellerProduct = Product::where('user_id', $seller->id)->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        // Guest pages
        foreach (['/', '/products', "/products/{$product->id}", '/login', '/seller/login', '/admin/login', '/register'] as $uri) {
            $this->get($uri)->assertStatus(200);
        }

        // Customer pages
        $customerOrder = Order::where('user_id', $customer->id)->firstOrFail();
        foreach (['/cart', '/orders', "/orders/{$customerOrder->id}", '/account/addresses'] as $uri) {
            $this->actingAs($customer)->get($uri)->assertStatus(200);
        }

        // Seller pages
        foreach (['/seller/dashboard', '/seller/products', '/seller/products/create', "/seller/products/{$sellerProduct->id}/edit", '/seller/orders'] as $uri) {
            $this->actingAs($seller)->get($uri)->assertStatus(200);
        }

        // Admin pages
        foreach (['/admin/dashboard', '/admin/products', '/admin/products/create', "/admin/products/{$product->id}/edit", '/admin/categories', "/admin/categories/{$category->id}/edit", '/admin/orders', "/admin/orders/{$order->id}", '/admin/users'] as $uri) {
            $this->actingAs($admin)->get($uri)->assertStatus(200);
        }
    }
}
