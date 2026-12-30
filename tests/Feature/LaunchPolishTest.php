<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\CatalogCache;
use App\Services\ProductImageGenerator;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LaunchPolishTest extends TestCase
{
    use RefreshDatabase;

    public function test_branded_error_pages_render_for_403_404_and_static_error_templates(): void
    {
        // 404 branded page
        $this->get('/this-route-does-not-exist-404')
            ->assertStatus(404)
            ->assertSee('Error 404')
            ->assertSee('Page Not Found')
            ->assertSee('Back to Home');

        // 403 branded page (seller attempting to edit another seller's product)
        $seller1 = User::factory()->create(['role' => 'seller']);
        $seller2 = User::factory()->create(['role' => 'seller']);
        $otherProduct = Product::factory()->create(['user_id' => $seller2->id]);

        $this->actingAs($seller1)
            ->get(route('seller.products.edit', $otherProduct))
            ->assertStatus(403)
            ->assertSee('Error 403')
            ->assertSee('Access Denied');

        // Verify 419, 500, and 503 templates compile cleanly without DB/auth dependency
        foreach (['419' => 'Session Expired', '500' => 'Something Went Wrong', '503' => 'Temporarily Unavailable'] as $code => $heading) {
            $html = view("errors.{$code}")->render();
            $this->assertStringContainsString("Error {$code}", $html);
            $this->assertStringContainsString($heading, $html);
            $this->assertStringContainsString('meta name="color-scheme"', $html);
            $this->assertStringContainsString('favicon.svg', $html);
        }
    }

    public function test_web_password_reset_flow_works_end_to_end_and_prevents_email_enumeration(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'resetter@example.com',
            'password' => Hash::make('OldPassword123!'),
            'role' => 'customer',
        ]);

        // Login page renders Inertia Auth/Login
        $this->get(route('login'))
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Auth/Login')
                ->where('loginType', 'customer')
            );

        // Request reset page
        $this->get(route('password.request'))
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Auth/ForgotPassword'));

        // Non-existent email returns generic status without sending notification
        $this->post(route('password.email'), ['email' => 'nobody@example.com'])
            ->assertRedirect()
            ->assertSessionHas('status');
        Notification::assertNothingSent();

        // Valid mixed-case email sends ResetPassword notification
        $this->post(route('password.email'), ['email' => '  Resetter@Example.COM  '])
            ->assertRedirect()
            ->assertSessionHas('status');

        $capturedToken = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$capturedToken) {
            $capturedToken = $notification->token;

            return is_string($capturedToken) && $capturedToken !== '';
        });

        $this->assertNotNull($capturedToken);

        // Reset view renders cleanly
        $this->get(route('password.reset', ['token' => $capturedToken, 'email' => $user->email]))
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Auth/ResetPassword')
                ->where('email', $user->email)
                ->where('token', $capturedToken)
            );

        // Invalid token is rejected
        $this->post(route('password.update'), [
            'token' => 'invalid-token-value',
            'email' => $user->email,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertSessionHasErrors('email');

        // Valid token + mixed-case email resets password
        $this->post(route('password.update'), [
            'token' => $capturedToken,
            'email' => 'RESETTER@EXAMPLE.COM',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('NewPassword123!', $user->fresh()->password));
        $this->assertFalse(Password::broker()->tokenExists($user, $capturedToken));
    }

    public function test_account_profile_and_password_update_works_for_all_three_roles(): void
    {
        // Guest cannot access profile
        $this->get(route('account.profile.edit'))
            ->assertRedirect(route('login'));

        foreach (['customer', 'seller', 'admin'] as $role) {
            $user = User::factory()->create([
                'name' => ucfirst($role).' Original',
                'phone' => '+1-555-0000',
                'role' => $role,
                'password' => Hash::make('CurrentPass123!'),
            ]);

            // View profile page
            $this->actingAs($user)
                ->get(route('account.profile.edit'))
                ->assertStatus(200)
                ->assertInertia(fn (Assert $page) => $page
                    ->component('Account/Profile')
                    ->where('user.email', $user->email)
                    ->where('user.role', $role)
                );

            // Update profile name & phone
            $this->actingAs($user)
                ->put(route('account.profile.update'), [
                    'name' => ucfirst($role).' Updated',
                    'phone' => '+1-555-9999',
                ])
                ->assertRedirect(route('account.profile.edit'))
                ->assertSessionHas('success');

            $user->refresh();
            $this->assertSame(ucfirst($role).' Updated', $user->name);
            $this->assertSame('+1-555-9999', $user->phone);

            // Wrong current password rejected
            $this->actingAs($user)
                ->put(route('account.password.update'), [
                    'current_password' => 'WrongPassword!',
                    'password' => 'FreshPassword456!',
                    'password_confirmation' => 'FreshPassword456!',
                ])
                ->assertSessionHasErrors('current_password');

            $this->assertTrue(Hash::check('CurrentPass123!', $user->fresh()->password));

            // Correct current password succeeds
            $this->actingAs($user)
                ->put(route('account.password.update'), [
                    'current_password' => 'CurrentPass123!',
                    'password' => 'FreshPassword456!',
                    'password_confirmation' => 'FreshPassword456!',
                ])
                ->assertRedirect(route('account.profile.edit'))
                ->assertSessionHas('success');

            $this->assertTrue(Hash::check('FreshPassword456!', $user->fresh()->password));
        }
    }

    public function test_email_normalization_works_for_web_login_and_api_register_and_login(): void
    {
        // API register normalizes mixed-case email
        $this->postJson('/api/register', [
            'name' => 'Case Tester',
            'email' => '  Mixed.Case@Example.COM  ',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertStatus(201)
            ->assertJsonPath('data.user.email', 'mixed.case@example.com');

        // Duplicate mixed-case registration is rejected with 422
        $this->postJson('/api/register', [
            'name' => 'Duplicate Tester',
            'email' => 'MIXED.CASE@EXAMPLE.COM',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertStatus(422);

        // API login accepts mixed-case email with surrounding whitespace
        $this->postJson('/api/login', [
            'email' => '  MIXED.CASE@Example.com ',
            'password' => 'Password123!',
        ])->assertStatus(200)
            ->assertJsonPath('data.user.email', 'mixed.case@example.com');

        // Web login accepts mixed-case email with surrounding whitespace
        $this->post('/login', [
            'email' => '  Mixed.Case@EXAMPLE.com  ',
            'password' => 'Password123!',
            'login_type' => 'customer',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
    }

    public function test_seo_metadata_structured_data_dynamic_hero_stat_and_accessible_navbar(): void
    {
        $seller = User::factory()->create(['role' => 'seller', 'name' => 'Vertex Audio']);
        $cat1 = Category::factory()->create(['name' => 'Audio', 'slug' => 'audio']);
        $cat2 = Category::factory()->create(['name' => 'Desk Gear', 'slug' => 'desk-gear']);

        $product = Product::factory()->create([
            'name' => 'Studio Reference Monitor',
            'price' => 24999,
            'stock' => 7,
            'user_id' => $seller->id,
            'image' => 'products/studio-monitor.jpg',
        ]);
        $product->categories()->attach($cat1->id);

        // Homepage SEO, favicon, and dynamic category count (2, not hardcoded 6)
        $home = $this->get('/');
        $home->assertStatus(200)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:description"', false)
            ->assertSee('property="og:type" content="website"', false)
            ->assertSee('favicon.svg', false)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Home')
                ->has('categories', 2)
                ->where('seo.type', 'website')
            );

        // Product page OG tags + valid Product JSON-LD structured data
        $show = $this->get(route('products.show', ['id' => $product->id]));
        $show->assertStatus(200)
            ->assertSee('property="og:type" content="product"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('application/ld+json', false);

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $show->getContent(), $matches);
        $this->assertNotEmpty($matches[1] ?? null, 'Product JSON-LD script block not found.');
        $jsonLd = json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame('https://schema.org', $jsonLd['@context']);
        $this->assertSame('Product', $jsonLd['@type']);
        $this->assertSame('Studio Reference Monitor', $jsonLd['name']);
        $this->assertSame('249.99', $jsonLd['offers']['price']);
        $this->assertSame('USD', $jsonLd['offers']['priceCurrency']);
        $this->assertSame('https://schema.org/InStock', $jsonLd['offers']['availability']);
    }

    public function test_sitemap_xml_health_endpoint_seller_filter_restriction_and_catalog_cache(): void
    {
        $seller = User::factory()->create(['role' => 'seller', 'name' => 'Verified Merchant']);
        $customer = User::factory()->create(['role' => 'customer', 'name' => 'Private Customer Name']);
        $category = Category::factory()->create(['name' => 'Keyboards', 'slug' => 'keyboards']);
        $product = Product::factory()->create([
            'name' => 'Tactile 75 Keyboard',
            'user_id' => $seller->id,
            'price' => 15000,
            'stock' => 10,
        ]);
        $product->categories()->attach($category->id);

        // Health endpoint
        $this->get('/up')->assertStatus(200);

        // Dynamic XML sitemap
        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $sitemap->headers->get('Content-Type'));
        $xml = simplexml_load_string($sitemap->getContent());
        $this->assertNotFalse($xml, 'Sitemap XML must be well-formed.');

        $locs = [];
        foreach ($xml->url as $urlNode) {
            $locs[] = (string) $urlNode->loc;
        }
        $this->assertContains(route('home'), $locs);
        $this->assertContains(route('products.index'), $locs);
        $this->assertContains(route('products.index', ['category' => 'keyboards']), $locs);
        $this->assertContains(route('products.show', ['id' => $product->id]), $locs);

        // ?seller= with a customer ID must NOT leak customer's name
        $this->get(route('products.index', ['seller' => $customer->id]))
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Products/Index')
                ->where('seller', null)
            );

        // ?seller= with a real seller ID exposes their storefront seller prop
        $this->get(route('products.index', ['seller' => $seller->id]))
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Products/Index')
                ->where('seller.name', 'Verified Merchant')
            );

        // CatalogCache caches catalog categories with counts and flushes on category/product change
        $this->assertTrue(Cache::has(CatalogCache::CATALOG_CATEGORIES));
        $category->update(['name' => 'Mechanical Keyboards']);
        $this->assertFalse(Cache::has(CatalogCache::CATALOG_CATEGORIES));
    }

    public function test_product_image_generator_creates_jpeg_and_seeder_skips_disk_writes_in_testing(): void
    {
        Storage::fake('public');

        // Seeder skips disk writes in testing environment
        $this->seed(DatabaseSeeder::class);
        $this->assertEmpty(Storage::disk('public')->allFiles());
        $this->assertEquals(24, Product::count());

        // Direct generator produces a valid non-empty JPEG
        $path = ProductImageGenerator::generate('sample-headphone', 'StudioQuiet ANC Headphones', 'electronics-audio');
        $this->assertSame('products/sample-headphone.jpg', $path);
        Storage::disk('public')->assertExists($path);
        $bytes = Storage::disk('public')->get($path);
        $this->assertGreaterThan(1000, strlen($bytes));
        $this->assertSame("\xFF\xD8\xFF", substr($bytes, 0, 3), 'Generated image must have JPEG magic bytes.');

        // Verify multi-word second-line wrapping does not prematurely drop trailing words
        $wrapMethod = new \ReflectionMethod(ProductImageGenerator::class, 'wrapLines');
        $wrapped = $wrapMethod->invoke(null, 'STUDIO ULTRA WIDE CURVED 4K MONITOR WITH INTEGRATED USB-C DOCK', 38, 2);
        $this->assertCount(2, $wrapped);
        $this->assertStringContainsString('WITH INTEGRATED', $wrapped[1]);
        $this->assertLessThanOrEqual(38, strlen($wrapped[1]));
    }

    public function test_sitemap_is_stateless_and_immune_to_cross_host_cache_poisoning(): void
    {
        $category = Category::factory()->create(['name' => 'Audio', 'slug' => 'audio']);
        $product = Product::factory()->create(['name' => 'Studio Mic']);
        $product->categories()->attach($category->id);

        // First hit from an internal hostname must NOT poison cached URLs for external callers
        $internal = $this->get('http://nginx/sitemap.xml');
        $internal->assertStatus(200);
        $this->assertEmpty($internal->headers->getCookies(), 'Publicly cacheable sitemap must not emit Set-Cookie headers.');
        $this->assertStringContainsString('<loc>http://nginx</loc>', $internal->getContent());

        // Second hit from public hostname serves cached entries with the caller's host
        $external = $this->get('https://shop.example.com/sitemap.xml');
        $external->assertStatus(200);
        $this->assertEmpty($external->headers->getCookies(), 'Publicly cacheable sitemap must not emit Set-Cookie headers.');
        $this->assertStringContainsString('<loc>https://shop.example.com</loc>', $external->getContent());
        $this->assertStringContainsString("<loc>https://shop.example.com/products/{$product->id}</loc>", $external->getContent());
        $this->assertStringNotContainsString('http://nginx', $external->getContent());
    }

    public function test_readiness_endpoint_reports_healthy_and_degraded_states_without_cookies(): void
    {
        $ok = $this->get('/ready');
        $ok->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'checks' => [
                    'database' => 'ok',
                    'cache' => 'ok',
                ],
            ]);
        $this->assertEmpty($ok->headers->getCookies(), 'Readiness check must be stateless.');
        $this->assertStringContainsString('no-store', (string) $ok->headers->get('Cache-Control'));

        // Simulate cache outage -> readiness returns 503
        Cache::shouldReceive('store->get')
            ->once()
            ->with('health:readiness')
            ->andThrow(new \RuntimeException('Redis unreachable'));

        $this->get('/ready')
            ->assertStatus(503)
            ->assertJson([
                'status' => 'unavailable',
                'checks' => [
                    'database' => 'ok',
                    'cache' => 'error',
                ],
            ]);
    }

    public function test_malformed_array_inputs_never_cause_500_on_auth_or_catalog_endpoints(): void
    {
        // Catalog filters with array query parameters must safely return 200
        $this->get('/products?search[]=foo&category[]=audio&seller[]=1&min_price[]=10&max_price[]=50&sort[]=price_asc&in_stock[]=1')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Products/Index'));

        // API auth endpoints with array email must return 422 (not 500)
        $this->postJson('/api/login', ['email' => ['a@b.com'], 'password' => 'secret123'])
            ->assertStatus(422);
        $this->postJson('/api/register', [
            'name' => 'Bad Input',
            'email' => ['a@b.com'],
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertStatus(422);

        // Web auth & password reset endpoints with array email must return validation errors (not 500)
        $this->post('/login', ['email' => ['a@b.com'], 'password' => 'secret123'])
            ->assertSessionHasErrors('email');
        $this->post('/register', [
            'name' => 'Bad Input',
            'email' => ['a@b.com'],
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertSessionHasErrors('email');
        $this->post('/forgot-password', ['email' => ['a@b.com']])
            ->assertSessionHasErrors('email');
        $this->get('/reset-password/sample-token?email[]=a@b.com')
            ->assertStatus(200);
        $this->post('/reset-password', [
            'token' => 'sample-token',
            'email' => ['a@b.com'],
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertSessionHasErrors('email');

        // API password reset normalizes mixed-case emails cleanly
        Notification::fake();
        $user = User::factory()->create(['email' => 'api.reset@example.com']);
        $this->postJson('/api/forgot-password', ['email' => '  API.RESET@Example.COM  '])
            ->assertStatus(200);
    }
}
