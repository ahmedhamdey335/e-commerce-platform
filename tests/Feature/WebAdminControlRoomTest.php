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

class WebAdminControlRoomTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admins_cannot_access_admin_control_room(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $seller = User::factory()->create(['role' => 'seller']);

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertRedirect();
        $this->actingAs($seller)->get(route('admin.dashboard'))->assertRedirect();
    }

    public function test_admin_can_manage_categories_and_flush_storefront_cache(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Warm storefront cache
        $this->get('/')->assertStatus(200);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Smart Home',
                'description' => 'Connected lighting and sensors',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::where('slug', 'smart-home')->firstOrFail();

        // Storefront immediately sees new category (cache invalidated)
        $this->get('/?storefront=1')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Home')
                ->where('categories.0.name', 'Smart Home')
            );

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Smart Home & IoT',
                'description' => 'Updated description',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'slug' => 'smart-home-iot']);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_order_cancellation_restores_stock_exactly_once(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $seller = User::factory()->create(['role' => 'seller']);
        $customer = User::factory()->create(['role' => 'customer']);
        $product = Product::factory()->create(['user_id' => $seller->id, 'price' => 3000, 'stock' => 7]);

        $order = Order::create([
            'user_id' => $customer->id,
            'total_price' => 60.00,
            'status' => 'processing',
            'address' => '123 Way',
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 3,
            'price' => 3000,
        ]);

        // Cancel once -> stock goes 7 -> 10
        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => 'cancelled'])
            ->assertRedirect();
        $this->assertEquals(10, $product->fresh()->stock);

        // Submitting cancelled again must NOT double-restore stock
        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => 'cancelled'])
            ->assertRedirect();
        $this->assertEquals(10, $product->fresh()->stock);
    }

    public function test_admin_can_update_user_roles_but_cannot_demote_self(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($admin)
            ->patch(route('admin.users.update-role', $customer), ['role' => 'seller'])
            ->assertRedirect();
        $this->assertEquals('seller', $customer->fresh()->role);

        $this->actingAs($admin)
            ->patch(route('admin.users.update-role', $admin), ['role' => 'customer'])
            ->assertSessionHas('error');
        $this->assertEquals('admin', $admin->fresh()->role);
    }
}
