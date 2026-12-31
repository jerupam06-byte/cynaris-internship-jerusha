<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Electronics' => 'Computing devices, peripherals, and everyday tech essentials.',
            'Workspace' => 'Ergonomic desk tools designed for productive engineering workflows.',
            'Books' => 'Technical handbooks and software engineering references.',
            'Accessories' => 'Compact add-ons, adapters, and carry gear for developers.',
            'Audio' => 'Headsets, microphones, and crisp meeting audio equipment.',
        ];

        $categoryModels = [];
        foreach ($categories as $name => $description) {
            $categoryModels[$name] = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $description,
                ]
            );
        }

        $products = [
            [
                'name' => 'Mechanical Developer Keyboard',
                'description' => 'Compact 75% tactile mechanical keyboard with PBT keycaps, hot-swappable switches, and detachable USB-C cable.',
                'price' => 4599.00,
                'category' => 'Electronics',
            ],
            [
                'name' => '27-inch IPS Coding Monitor',
                'description' => 'QHD anti-glare IPS display with low blue-light mode, height-adjustable stand, and crisp text clarity for long coding sessions.',
                'price' => 18999.00,
                'category' => 'Electronics',
            ],
            [
                'name' => 'Adjustable Aluminum Laptop Stand',
                'description' => 'Ventilated CNC-machined stand elevating laptops to eye level for better posture and improved airflow.',
                'price' => 1499.00,
                'category' => 'Workspace',
            ],
            [
                'name' => 'Ergonomic Desk Mat (XL)',
                'description' => 'Water-resistant stitched desk pad with smooth mouse glide surface and non-slip rubber base.',
                'price' => 899.00,
                'category' => 'Workspace',
            ],
            [
                'name' => 'Laravel Up & Running (Guide)',
                'description' => 'Practical framework handbook covering routing, Eloquent ORM, Blade templates, validation, testing, and deployment.',
                'price' => 1299.00,
                'category' => 'Books',
            ],
            [
                'name' => 'Clean Architecture Handbook',
                'description' => 'Foundational guide to separation of concerns, maintainable MVC design, and testable application boundaries.',
                'price' => 1049.00,
                'category' => 'Books',
            ],
            [
                'name' => '7-in-1 USB-C Multiport Hub',
                'description' => 'Aluminum dock featuring HDMI 4K output, Gigabit Ethernet, SD card reader, and 100W power delivery passthrough.',
                'price' => 2499.00,
                'category' => 'Accessories',
            ],
            [
                'name' => 'Noise-Cancelling Studio Headset',
                'description' => 'Lightweight wireless headset with dual-mic noise suppression and 30-hour battery life for clear standup calls.',
                'price' => 5299.00,
                'category' => 'Audio',
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $categoryModels[$item['category']]->id,
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'category' => $item['category'],
                ]
            );
        }
    }
}
