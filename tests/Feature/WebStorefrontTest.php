<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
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

        $response->assertStatus(200)
            ->assertSee('<meta name="color-scheme" content="light dark">', false)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Home')
                ->has('categories', 6)
                ->has('featuredProducts', 8)
                ->where('categories.0.name', fn (string $name) => in_array($name, [
                    'Electronics & Audio',
                    'Computers & Accessories',
                    'Home & Living',
                    'Fashion & Apparel',
                    'Sports & Fitness',
                    'Beauty & Personal Care',
                ], true))
                ->where('featuredProducts.0.formatted_price', fn (string $price) => str_starts_with($price, '$') && $price !== '$89,900.00')
            );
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

        $this->get('/products?category=electronics&search=Wireless')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Products/Index')
                ->has('products.data', 1)
                ->where('products.data.0.name', 'Smart Lamp')
            );
    }

    public function test_product_catalog_supports_price_range_stock_and_sorting(): void
    {
        Product::factory()->create(['name' => 'Budget Cable', 'price' => 1500, 'stock' => 5]);
        Product::factory()->create(['name' => 'Mid Mouse', 'price' => 5500, 'stock' => 5]);
        Product::factory()->create(['name' => 'Sold Out Keyboard', 'price' => 4500, 'stock' => 0]);
        Product::factory()->create(['name' => 'Flagship Laptop', 'price' => 150000, 'stock' => 2]);

        $this->get('/products?min_price=10&max_price=100&in_stock=1&sort=price_asc')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Products/Index')
                ->has('products.data', 2)
                ->where('products.data.0.name', 'Budget Cable')
                ->where('products.data.1.name', 'Mid Mouse')
            );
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
            ->assertInertia(fn (Assert $page) => $page
                ->component('Cart/Index')
                ->where('totals.subtotal', 90)
                ->where('totals.shipping', 5)
                ->where('totals.tax', 9)
                ->where('totals.total', 104)
            );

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
        foreach (['/cart', '/orders', "/orders/{$customerOrder->id}", '/account/addresses', '/account/profile'] as $uri) {
            $this->actingAs($customer)->get($uri)->assertStatus(200);
        }

        // Seller pages
        foreach (['/seller/dashboard', '/seller/products', '/seller/products/create', "/seller/products/{$sellerProduct->id}/edit", '/seller/orders', '/account/profile'] as $uri) {
            $this->actingAs($seller)->get($uri)->assertStatus(200);
        }

        // Admin pages
        foreach (['/admin/dashboard', '/admin/products', '/admin/products/create', "/admin/products/{$product->id}/edit", '/admin/categories', "/admin/categories/{$category->id}/edit", '/admin/orders', "/admin/orders/{$order->id}", '/admin/users', '/account/profile'] as $uri) {
            $this->actingAs($admin)->get($uri)->assertStatus(200);
        }
    }
}
