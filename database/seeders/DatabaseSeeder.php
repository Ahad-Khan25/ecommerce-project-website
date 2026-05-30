<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'    => 'Admin User',
            'email'   => 'admin@swiftship.com',
            'password' => Hash::make('password'),
            'phone'   => '+92-300-0000000',
            'address' => 'Head Office, Peshawar',
            'city'    => 'Peshawar',
            'country' => 'Pakistan',
            'role'    => 'admin',
        ]);

        // Demo customer
        User::create([
            'name'    => 'Demo Customer',
            'email'   => 'customer@example.com',
            'password' => Hash::make('password'),
            'phone'   => '+92-300-1234567',
            'address' => '123 University Road, Peshawar',
            'city'    => 'Peshawar',
            'country' => 'Pakistan',
            'role'    => 'customer',
        ]);

        // Categories
        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'description' => 'Gadgets, devices and tech accessories',
        ]);
        $fashion = Category::create([
            'name' => 'Fashion',
            'slug' => 'fashion',
            'description' => 'Clothing, shoes and accessories',
        ]);
        $homeGoods = Category::create([
            'name' => 'Home & Living',
            'slug' => 'home-living',
            'description' => 'Furniture, decor and household items',
        ]);
        $sports = Category::create([
            'name' => 'Sports & Outdoors',
            'slug' => 'sports-outdoors',
            'description' => 'Fitness, sports equipment and outdoor gear',
        ]);

        // Products
        $products = [
            [
                'category_id'       => $electronics->id,
                'title'             => 'Wireless Noise-Cancelling Headphones',
                'slug'              => 'wireless-nc-headphones',
                'description'       => 'Premium wireless headphones with active noise cancellation, 30-hour battery life, and crystal-clear audio quality.',
                'short_description' => 'ANC wireless headphones, 30hr battery',
                'price'             => 12500.00,
                'sale_price'        => 9999.00,
                'stock'             => 45,
                'is_featured'       => true,
                'shipping_cost'     => 150,
                'weight'            => '350g',
            ],
            [
                'category_id'       => $electronics->id,
                'title'             => 'Smart Watch Pro Series',
                'slug'              => 'smart-watch-pro',
                'description'       => 'Feature-rich smartwatch with health monitoring, GPS, heart rate sensor, and 7-day battery.',
                'short_description' => 'Smartwatch with GPS & health tracking',
                'price'             => 18000.00,
                'sale_price'        => 15500.00,
                'stock'             => 30,
                'is_featured'       => true,
                'shipping_cost'     => 200,
                'weight'            => '45g',
            ],
            [
                'category_id'       => $electronics->id,
                'title'             => 'Portable Bluetooth Speaker',
                'slug'              => 'bluetooth-speaker',
                'description'       => 'Waterproof portable speaker with 360° sound, 24-hour battery, and built-in powerbank.',
                'short_description' => 'Waterproof, 360° sound, 24hr battery',
                'price'             => 5500.00,
                'sale_price'        => null,
                'stock'             => 60,
                'is_featured'       => false,
                'shipping_cost'     => 100,
                'weight'            => '600g',
            ],
            [
                'category_id'       => $fashion->id,
                'title'             => 'Men\'s Casual Slim Fit Jacket',
                'slug'              => 'mens-slim-fit-jacket',
                'description'       => 'Premium quality slim fit jacket made from recycled materials. Perfect for casual and semi-formal occasions.',
                'short_description' => 'Slim fit, eco-friendly materials',
                'price'             => 4500.00,
                'sale_price'        => 3800.00,
                'stock'             => 80,
                'is_featured'       => true,
                'shipping_cost'     => 120,
                'weight'            => '800g',
            ],
            [
                'category_id'       => $fashion->id,
                'title'             => 'Women\'s Running Sneakers',
                'slug'              => 'womens-running-sneakers',
                'description'       => 'Lightweight and breathable running shoes with superior cushioning and anti-slip sole.',
                'short_description' => 'Lightweight, anti-slip, breathable',
                'price'             => 6500.00,
                'sale_price'        => null,
                'stock'             => 55,
                'is_featured'       => false,
                'shipping_cost'     => 150,
                'weight'            => '500g',
            ],
            [
                'category_id'       => $homeGoods->id,
                'title'             => 'Ceramic Coffee Mug Set (6 pieces)',
                'slug'              => 'ceramic-mug-set',
                'description'       => 'Beautiful handcrafted ceramic mugs in assorted colors. Microwave and dishwasher safe.',
                'short_description' => 'Handcrafted, microwave safe, 6pcs',
                'price'             => 2200.00,
                'sale_price'        => 1899.00,
                'stock'             => 100,
                'is_featured'       => false,
                'shipping_cost'     => 80,
                'weight'            => '1.2kg',
            ],
            [
                'category_id'       => $homeGoods->id,
                'title'             => 'Smart LED Desk Lamp',
                'slug'              => 'smart-led-desk-lamp',
                'description'       => 'Adjustable smart LED desk lamp with touch control, USB charging port, and 5 brightness levels.',
                'short_description' => 'Touch control, USB port, 5 brightness modes',
                'price'             => 3200.00,
                'sale_price'        => null,
                'stock'             => 40,
                'is_featured'       => true,
                'shipping_cost'     => 100,
                'weight'            => '900g',
            ],
            [
                'category_id'       => $sports->id,
                'title'             => 'Professional Yoga Mat',
                'slug'              => 'professional-yoga-mat',
                'description'       => 'Extra thick 6mm non-slip yoga mat with alignment lines and carry strap. Eco-friendly TPE material.',
                'short_description' => 'Non-slip, 6mm, eco-friendly TPE',
                'price'             => 2800.00,
                'sale_price'        => 2400.00,
                'stock'             => 70,
                'is_featured'       => false,
                'shipping_cost'     => 100,
                'weight'            => '1.5kg',
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}