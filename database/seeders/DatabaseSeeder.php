<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\ProductImageGenerator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with launch-ready users, categories, products, and sample orders.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        // --- 1. Three Launch User Roles ---
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => $password,
                'role' => 'admin',
                'phone' => '+1-555-0100',
            ]
        );

        $seller1 = User::firstOrCreate(
            ['email' => 'seller1@example.com'],
            [
                'name' => 'NovaTech Store',
                'password' => $password,
                'role' => 'seller',
                'phone' => '+1-555-0101',
            ]
        );

        $seller2 = User::firstOrCreate(
            ['email' => 'seller2@example.com'],
            [
                'name' => 'UrbanCraft Living',
                'password' => $password,
                'role' => 'seller',
                'phone' => '+1-555-0102',
            ]
        );

        $seller3 = User::firstOrCreate(
            ['email' => 'seller3@example.com'],
            [
                'name' => 'PeakActive Studio',
                'password' => $password,
                'role' => 'seller',
                'phone' => '+1-555-0103',
            ]
        );

        $customer1 = User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Alex Morgan',
                'password' => $password,
                'role' => 'customer',
                'phone' => '+1-555-0199',
            ]
        );

        $customer2 = User::firstOrCreate(
            ['email' => 'customer2@example.com'],
            [
                'name' => 'Samira Hassan',
                'password' => $password,
                'role' => 'customer',
                'phone' => '+1-555-0198',
            ]
        );

        // --- 2. Six Curated Launch Categories ---
        $categoryDefinitions = [
            'electronics-audio' => [
                'name' => 'Electronics & Audio',
                'description' => 'Flagship smartphones, noise-cancelling headphones, smartwatches, and portable audio gear.',
            ],
            'computers-accessories' => [
                'name' => 'Computers & Accessories',
                'description' => 'Ultrabooks, mechanical keyboards, 4K displays, and precision desk accessories.',
            ],
            'home-living' => [
                'name' => 'Home & Living',
                'description' => 'Minimalist smart lighting, ergonomic chairs, artisan coffee brewers, and modern decor.',
            ],
            'fashion-apparel' => [
                'name' => 'Fashion & Apparel',
                'description' => 'Everyday wardrobe staples, weatherproof outerwear, sneakers, and travel carryalls.',
            ],
            'sports-fitness' => [
                'name' => 'Sports & Fitness',
                'description' => 'Performance training equipment, recovery tools, yoga mats, and outdoor hydration.',
            ],
            'beauty-personal-care' => [
                'name' => 'Beauty & Personal Care',
                'description' => 'Dermatologist-tested skincare, daily grooming kits, and restorative wellness essentials.',
            ],
        ];

        $categories = [];
        foreach ($categoryDefinitions as $slug => $data) {
            $categories[$slug] = Category::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                ]
            );
        }

        // --- 3. Launch Product Catalog (24 Curated Products, Prices in Cents) ---
        $productDefinitions = [
            // Electronics & Audio (Seller 1)
            [
                'name' => 'Aurora Pro 5G Smartphone',
                'slug' => 'aurora-pro-5g-smartphone',
                'description' => '6.7-inch LTPO OLED display, 256GB storage, triple 50MP pro camera system, and all-day adaptive battery with 65W fast charging.',
                'price' => 89900,
                'stock' => 18,
                'seller' => $seller1,
                'categories' => ['electronics-audio'],
            ],
            [
                'name' => 'StudioQuiet ANC Wireless Headphones',
                'slug' => 'studioquiet-anc-wireless-headphones',
                'description' => 'Adaptive hybrid active noise cancellation, 45-hour battery life, multipoint Bluetooth 5.4, and plush memory-foam ear cushions.',
                'price' => 27900,
                'stock' => 32,
                'seller' => $seller1,
                'categories' => ['electronics-audio', 'computers-accessories'],
            ],
            [
                'name' => 'PulseFit Titanium Smartwatch',
                'slug' => 'pulsefit-titanium-smartwatch',
                'description' => 'Dual-band GPS, continuous heart-rate and sleep recovery tracking, sapphire crystal glass, and 7-day battery endurance.',
                'price' => 34900,
                'stock' => 4, // Low stock alert demo
                'seller' => $seller1,
                'categories' => ['electronics-audio', 'sports-fitness'],
            ],
            [
                'name' => 'EchoWave Portable Hi-Fi Speaker',
                'slug' => 'echowave-portable-hifi-speaker',
                'description' => 'IP67 waterproof portable speaker with 360-degree room-filling acoustics, deep passive bass radiator, and 20-hour playtime.',
                'price' => 12900,
                'stock' => 25,
                'seller' => $seller1,
                'categories' => ['electronics-audio', 'home-living'],
            ],

            // Computers & Accessories (Seller 1)
            [
                'name' => 'AeroBook 14 OLED Ultrabook',
                'slug' => 'aerobook-14-oled-ultrabook',
                'description' => 'Featherlight CNC aluminum chassis, 14-inch 2.8K 120Hz OLED screen, 16GB RAM, 1TB NVMe SSD, and 16-hour battery life.',
                'price' => 129900,
                'stock' => 9,
                'seller' => $seller1,
                'categories' => ['computers-accessories', 'electronics-audio'],
            ],
            [
                'name' => 'KeyCraft 75% Mechanical Keyboard',
                'slug' => 'keycraft-75-mechanical-keyboard',
                'description' => 'Gasket-mounted aluminum keyboard with hot-swappable tactile switches, PBT keycaps, tri-mode wireless connectivity, and rotary knob.',
                'price' => 15900,
                'stock' => 27,
                'seller' => $seller1,
                'categories' => ['computers-accessories'],
            ],
            [
                'name' => 'PrecisionGlide Ergonomic Wireless Mouse',
                'slug' => 'precisionglide-ergonomic-wireless-mouse',
                'description' => 'Sculpted thumb rest, 8,000 DPI darkfield glass sensor, electromagnetic hyper-scroll wheel, and USB-C quick charge.',
                'price' => 8900,
                'stock' => 45,
                'seller' => $seller1,
                'categories' => ['computers-accessories'],
            ],
            [
                'name' => 'ThunderHub 11-in-1 USB-C Dock',
                'slug' => 'thunderhub-11-in-1-usb-c-dock',
                'description' => 'Dual 4K 60Hz HDMI output, 100W Power Delivery pass-through, Gigabit Ethernet, UHS-II SD card reader, and 10Gbps USB ports.',
                'price' => 11900,
                'stock' => 3, // Low stock
                'seller' => $seller1,
                'categories' => ['computers-accessories'],
            ],

            // Home & Living (Seller 2)
            [
                'name' => 'Lumina Arc Smart Desk Lamp',
                'slug' => 'lumina-arc-smart-desk-lamp',
                'description' => 'CRI 97+ glare-free architectural LED lamp with stepless warm-to-daylight dimming, wireless phone charging base, and touch slider.',
                'price' => 9400,
                'stock' => 22,
                'seller' => $seller2,
                'categories' => ['home-living', 'computers-accessories'],
            ],
            [
                'name' => 'BaristaCraft Precision Pour-Over Kettle',
                'slug' => 'baristacraft-precision-pour-over-kettle',
                'description' => 'Matte-black 0.9L gooseneck electric kettle with degree-accurate PID temperature hold and built-in brew stopwatch.',
                'price' => 14500,
                'stock' => 16,
                'seller' => $seller2,
                'categories' => ['home-living'],
            ],
            [
                'name' => 'CloudMesh Ergonomic Task Chair',
                'slug' => 'cloudmesh-ergonomic-task-chair',
                'description' => 'Breathable elastomeric mesh back, dynamic lumbar support, 4D adjustable armrests, and synchronized tilt mechanism.',
                'price' => 42900,
                'stock' => 8,
                'seller' => $seller2,
                'categories' => ['home-living', 'computers-accessories'],
            ],
            [
                'name' => 'Nordic Ceramic Tea & Coffee Set',
                'slug' => 'nordic-ceramic-tea-coffee-set',
                'description' => 'Hand-glazed stoneware 6-piece serving set with thermal carafe, four tactile mugs, and walnut serving tray.',
                'price' => 7800,
                'stock' => 30,
                'seller' => $seller2,
                'categories' => ['home-living'],
            ],

            // Fashion & Apparel (Seller 2)
            [
                'name' => 'StormShield Waterproof Commuter Jacket',
                'slug' => 'stormshield-waterproof-commuter-jacket',
                'description' => '3-layer breathable waterproof shell with taped seams, magnetic storm flap, underarm vents, and packable hood.',
                'price' => 18500,
                'stock' => 19,
                'seller' => $seller2,
                'categories' => ['fashion-apparel', 'sports-fitness'],
            ],
            [
                'name' => 'Merino Everyday Crewneck Sweater',
                'slug' => 'merino-everyday-crewneck-sweater',
                'description' => '100% extra-fine Australian merino wool knit that naturally regulates temperature and resists odors through all-day wear.',
                'price' => 11000,
                'stock' => 28,
                'seller' => $seller2,
                'categories' => ['fashion-apparel'],
            ],
            [
                'name' => 'Nomad 24L Weatherproof Backpack',
                'slug' => 'nomad-24l-weatherproof-backpack',
                'description' => 'Ballistic recycled nylon commuter pack with suspended 16-inch laptop vault, luggage pass-through, and hidden passport pocket.',
                'price' => 16500,
                'stock' => 14,
                'seller' => $seller2,
                'categories' => ['fashion-apparel', 'computers-accessories'],
            ],
            [
                'name' => 'StrideLite Knit City Sneakers',
                'slug' => 'stridelite-knit-city-sneakers',
                'description' => 'Machine-washable engineered knit upper paired with responsive bio-foam cushioning for effortless 10,000-step comfort.',
                'price' => 13200,
                'stock' => 5, // Low stock
                'seller' => $seller2,
                'categories' => ['fashion-apparel', 'sports-fitness'],
            ],

            // Sports & Fitness (Seller 3)
            [
                'name' => 'ProGrip Natural Cork Yoga Mat',
                'slug' => 'progrip-natural-cork-yoga-mat',
                'description' => '5mm high-density natural rubber base topped with sustainably harvested antimicrobial cork that gains grip with moisture.',
                'price' => 7400,
                'stock' => 40,
                'seller' => $seller3,
                'categories' => ['sports-fitness'],
            ],
            [
                'name' => 'FlexDial Adjustable Dumbbell Pair (24kg)',
                'slug' => 'flexdial-adjustable-dumbbell-pair',
                'description' => 'Space-saving quick-dial dumbbells switching seamlessly from 2.5kg to 24kg in one second with knurled steel handles.',
                'price' => 29900,
                'stock' => 11,
                'seller' => $seller3,
                'categories' => ['sports-fitness'],
            ],
            [
                'name' => 'ThermoPeak Insulated Trail Bottle 1L',
                'slug' => 'thermopeak-insulated-trail-bottle-1l',
                'description' => 'Double-wall vacuum stainless steel bottle keeping drinks ice cold for 24 hours or piping hot for 12 hours with leakproof chug cap.',
                'price' => 3800,
                'stock' => 64,
                'seller' => $seller3,
                'categories' => ['sports-fitness'],
            ],
            [
                'name' => 'RecoverPulse Mini Percussion Massager',
                'slug' => 'recoverpulse-mini-percussion-massager',
                'description' => 'Whisper-quiet brushless motor with 4 speeds, 4 targeted silicone attachments, and compact travel case for rapid muscle recovery.',
                'price' => 14900,
                'stock' => 21,
                'seller' => $seller3,
                'categories' => ['sports-fitness', 'beauty-personal-care'],
            ],

            // Beauty & Personal Care (Seller 3)
            [
                'name' => 'HydraBarrier Ceramide Daily Serum',
                'slug' => 'hydrabarrier-ceramide-daily-serum',
                'description' => 'Fragrance-free multi-weight hyaluronic acid, 5% niacinamide, and triple ceramide complex to restore hydration and skin resilience.',
                'price' => 4200,
                'stock' => 50,
                'seller' => $seller3,
                'categories' => ['beauty-personal-care'],
            ],
            [
                'name' => 'SonicCleanse Smart Facial Brush',
                'slug' => 'soniccleanse-smart-facial-brush',
                'description' => 'Ultra-hygienic medical-grade silicone bristles with gentle sonic pulsations, IPX7 waterproofing, and 90-day USB-C battery.',
                'price' => 6800,
                'stock' => 24,
                'seller' => $seller3,
                'categories' => ['beauty-personal-care'],
            ],
            [
                'name' => 'Botanical Repair Hair & Scalp Elixir',
                'slug' => 'botanical-repair-hair-scalp-elixir',
                'description' => 'Lightweight cold-pressed argan, rosemary, and squalane treatment formulated to strengthen strands and add natural shine.',
                'price' => 3400,
                'stock' => 36,
                'seller' => $seller3,
                'categories' => ['beauty-personal-care'],
            ],
            [
                'name' => 'Essential Travel Grooming Kit (5-Piece)',
                'slug' => 'essential-travel-grooming-kit',
                'description' => 'TSA-friendly vegan cleanser, SPF 50 mineral moisturizer, lip balm, bamboo comb, and water-resistant canvas dopp kit.',
                'price' => 5900,
                'stock' => 2, // Low stock
                'seller' => $seller3,
                'categories' => ['beauty-personal-care', 'fashion-apparel'],
            ],
        ];

        $shouldGenerateImages = ! app()->environment('testing');
        $productsBySlug = [];
        foreach ($productDefinitions as $item) {
            $primaryCategory = $item['categories'][0] ?? 'electronics-audio';
            $imagePath = $shouldGenerateImages
                ? ProductImageGenerator::generate($item['slug'], $item['name'], $primaryCategory)
                : null;

            $product = Product::firstOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'image' => $imagePath,
                    'user_id' => $item['seller']->id,
                ]
            );

            if ($imagePath !== null && empty($product->image)) {
                $product->update(['image' => $imagePath]);
            }

            $categoryIds = collect($item['categories'])
                ->map(fn (string $slug) => $categories[$slug]->id)
                ->all();
            $product->categories()->syncWithoutDetaching($categoryIds);

            $productsBySlug[$item['slug']] = $product;
        }

        // --- 4. Sample Customer Addresses ---
        Address::firstOrCreate(
            ['user_id' => $customer1->id, 'title' => 'Home'],
            [
                'address' => '742 Evergreen Terrace, Apt 4B',
                'city' => 'Austin',
                'postal_code' => '78701',
                'country' => 'US',
            ]
        );

        Address::firstOrCreate(
            ['user_id' => $customer1->id, 'title' => 'Office'],
            [
                'address' => '500 Congress Ave, Suite 1200',
                'city' => 'Austin',
                'postal_code' => '78701',
                'country' => 'US',
            ]
        );

        Address::firstOrCreate(
            ['user_id' => $customer2->id, 'title' => 'Home'],
            [
                'address' => '18 Nile Corniche, Zamalek',
                'city' => 'Cairo',
                'postal_code' => '11211',
                'country' => 'Egypt',
            ]
        );

        // --- 5. Sample Orders (only seed if no orders exist yet) ---
        if (Order::count() === 0) {
            $sampleOrders = [
                [
                    'user' => $customer1,
                    'status' => 'delivered',
                    'address' => '742 Evergreen Terrace, Apt 4B, Austin, 78701, US',
                    'days_ago' => 12,
                    'items' => [
                        ['slug' => 'studioquiet-anc-wireless-headphones', 'qty' => 1],
                        ['slug' => 'keycraft-75-mechanical-keyboard', 'qty' => 1],
                    ],
                ],
                [
                    'user' => $customer2,
                    'status' => 'shipped',
                    'address' => '18 Nile Corniche, Zamalek, Cairo, 11211, Egypt',
                    'days_ago' => 5,
                    'items' => [
                        ['slug' => 'baristacraft-precision-pour-over-kettle', 'qty' => 1],
                        ['slug' => 'nordic-ceramic-tea-coffee-set', 'qty' => 1],
                    ],
                ],
                [
                    'user' => $customer1,
                    'status' => 'processing',
                    'address' => '500 Congress Ave, Suite 1200, Austin, 78701, US',
                    'days_ago' => 2,
                    'items' => [
                        ['slug' => 'progrip-natural-cork-yoga-mat', 'qty' => 1],
                        ['slug' => 'thermopeak-insulated-trail-bottle-1l', 'qty' => 2],
                    ],
                ],
                [
                    'user' => $customer2,
                    'status' => 'pending',
                    'address' => '18 Nile Corniche, Zamalek, Cairo, 11211, Egypt',
                    'days_ago' => 0,
                    'items' => [
                        ['slug' => 'hydrabarrier-ceramide-daily-serum', 'qty' => 2],
                        ['slug' => 'essential-travel-grooming-kit', 'qty' => 1],
                    ],
                ],
            ];

            foreach ($sampleOrders as $orderSpec) {
                $subtotalCents = 0;
                foreach ($orderSpec['items'] as $line) {
                    $subtotalCents += $productsBySlug[$line['slug']]->price * $line['qty'];
                }
                $shippingCents = $subtotalCents >= 10000 ? 0 : 500;
                $taxCents = (int) round($subtotalCents * 0.10);
                $totalDollars = round(($subtotalCents + $shippingCents + $taxCents) / 100, 2);

                $order = Order::create([
                    'user_id' => $orderSpec['user']->id,
                    'total_price' => $totalDollars,
                    'status' => $orderSpec['status'],
                    'address' => $orderSpec['address'],
                ]);

                if ($orderSpec['days_ago'] > 0) {
                    $timestamp = now()->subDays($orderSpec['days_ago']);
                    $order->forceFill(['created_at' => $timestamp, 'updated_at' => $timestamp])->save();
                }

                foreach ($orderSpec['items'] as $line) {
                    $prod = $productsBySlug[$line['slug']];
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $prod->id,
                        'quantity' => $line['qty'],
                        'price' => $prod->price,
                    ]);
                }
            }
        }
    }
}
