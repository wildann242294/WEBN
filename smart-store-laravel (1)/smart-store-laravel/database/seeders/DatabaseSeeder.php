<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
      User::updateOrCreate(
    
    [
        'name' => 'wildan',
        'password' => Hash::make('wildan'),
    ]
);

        $categories = collect([
            ['name' => 'Laptop', 'slug' => 'laptop'],
            ['name' => 'Smartphone', 'slug' => 'smartphone'],
            ['name' => 'Audio', 'slug' => 'audio'],
            ['name' => 'Wearables', 'slug' => 'wearables'],
            ['name' => 'Gaming', 'slug' => 'gaming'],
        ])->mapWithKeys(function ($item) {
            $cat = Category::updateOrCreate(['slug' => $item['slug']], $item);
            return [$item['slug'] => $cat];
        });

        $laptop = Product::updateOrCreate(
            ['slug' => 'laptop-air-m2'],
            [
                'category_id' => $categories['laptop']->id,
                'brand' => 'Apple',
                'name' => 'Laptop Air M2',
                'badge' => 'Hemat 7%',
                'short_specs' => 'Chip M2 8-Core · RAM 8GB · SSD 256GB · Layar Retina 13,6"',
                'description' => 'Laptop Air M2 dirancang ulang dengan bodi unibody aluminium yang ringkas hanya setebal 11,3 mm dan bobot 1,24 kg.',
                'price' => 18999000,
                'original_price' => 20499000,
                'stock' => 14,
                'rating' => 4.9,
                'reviews_count' => 120,
                'variants' => [
                    'colors' => ['Perak (Silver)', 'Abu-abu Angkasa', 'Biru Tengah Malam'],
                    'specs' => ['8GB RAM / 256GB SSD', '16GB RAM / 512GB SSD'],
                ],
                'image' => null,
            ]
        );

        $airpods = Product::updateOrCreate(
            ['slug' => 'airpods-pro-2-usb-c'],
            [
                'category_id' => $categories['audio']->id,
                'brand' => 'Apple',
                'name' => 'AirPods Pro 2 (USB-C)',
                'badge' => 'Terlaris',
                'short_specs' => 'Active Noise Cancellation · Spatial Audio · Baterai hingga 30 Jam',
                'description' => 'Audio nirkabel dengan peredam bising adaptif dan casing pengisi daya MagSafe USB-C.',
                'price' => 4699000,
                'original_price' => null,
                'stock' => 25,
                'rating' => 4.9,
                'reviews_count' => 250,
                'variants' => [
                    'colors' => ['Putih'],
                    'specs' => ['Casing MagSafe USB-C'],
                ],
                'image' => null,
            ]
        );

        $sony = Product::updateOrCreate(
            ['slug' => 'sony-wh-1000xm5'],
            [
                'category_id' => $categories['audio']->id,
                'brand' => 'Sony',
                'name' => 'Sony WH-1000XM5',
                'badge' => 'Hemat 13%',
                'short_specs' => 'Noise Cancelling Terbaik · Baterai 30 Jam · Fast Charging',
                'description' => 'Headphone over-ear ringan dengan pemrosesan audio presisi tinggi.',
                'price' => 5499000,
                'original_price' => 6299000,
                'stock' => 12,
                'rating' => 4.8,
                'reviews_count' => 95,
                'variants' => [
                    'colors' => ['Hitam Matte', 'Silver'],
                    'specs' => ['Garansi Resmi Sony'],
                ],
                'image' => null,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'iphone-15-pro'],
            [
                'category_id' => $categories['smartphone']->id,
                'brand' => 'Apple',
                'name' => 'iPhone 15 Pro',
                'badge' => 'Resmi iBox',
                'short_specs' => 'Chip A17 Pro · 128GB · Kamera Utama 48MP · Bodi Titanium',
                'description' => 'Desain titanium kelas dirgantara dengan chip A17 Pro.',
                'price' => 16999000,
                'original_price' => null,
                'stock' => 9,
                'rating' => 4.8,
                'reviews_count' => 90,
                'variants' => [
                    'colors' => ['Titanium Alami', 'Titanium Biru', 'Titanium Hitam'],
                    'specs' => ['128GB', '256GB'],
                ],
                'image' => null,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'smartwatch-ultra-2'],
            [
                'category_id' => $categories['wearables']->id,
                'brand' => 'SmartWear',
                'name' => 'SmartWatch Ultra 2',
                'badge' => 'Produk Baru',
                'short_specs' => 'Layar OLED Terang · GPS Presisi Ganda · Tahan Air 100m',
                'description' => 'Jam tangan pintar tangguh untuk olahraga ekstrem dan pemantauan harian.',
                'price' => 11499000,
                'original_price' => null,
                'stock' => 16,
                'rating' => 4.9,
                'reviews_count' => 64,
                'variants' => [
                    'colors' => ['Biru Ocean', 'Hitam'],
                    'specs' => ['GPS + Cellular 49mm'],
                ],
                'image' => null,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'console-pro-wireless'],
            [
                'category_id' => $categories['gaming']->id,
                'brand' => 'Sony',
                'name' => 'Console Pro Wireless',
                'badge' => null,
                'short_specs' => '4K 120fps · SSD Ultra Cepat · Controller Haptic Wireless',
                'description' => 'Konsol generasi baru dengan performa grafis tinggi dan respons sentuhan adaptif.',
                'price' => 9899000,
                'original_price' => null,
                'stock' => 7,
                'rating' => 4.9,
                'reviews_count' => 140,
                'variants' => [
                    'colors' => ['Putih'],
                    'specs' => ['1TB SSD + 1 Dual Wireless'],
                ],
                'image' => null,
            ]
        );

        $order1 = Order::updateOrCreate(
            ['order_number' => '#SS202612060001'],
            [
                'user_id' => $user->id,
                'shipping_name' => 'Raka Pratama',
                'shipping_phone' => '+62 812-3456-7890',
                'shipping_email' => 'raka.pratama@smartstore.id',
                'shipping_address' => 'Jl. Jenderal Sudirman No. 48, Kebayoran Baru, Jakarta Selatan, DKI Jakarta 12190',
                'shipping_method' => 'Reguler Gratis Ongkir',
                'payment_method' => 'Transfer Bank',
                'courier' => 'JNE Express',
                'tracking_number' => 'JNE99824102',
                'status' => 'Dalam Pengiriman',
                'total_amount' => 18999000,
            ]
        );

        OrderItem::firstOrCreate(
            ['order_id' => $order1->id, 'product_id' => $laptop->id],
            [
                'variant_selected' => 'Perak 8GB/256GB',
                'quantity' => 1,
                'price' => 18999000,
            ]
        );

        $order2 = Order::updateOrCreate(
            ['order_number' => '#SS202611240089'],
            [
                'user_id' => $user->id,
                'shipping_name' => 'Raka Pratama',
                'shipping_phone' => '+62 812-3456-7890',
                'shipping_email' => 'raka.pratama@smartstore.id',
                'shipping_address' => 'Jl. Jenderal Sudirman No. 48, Kebayoran Baru, Jakarta Selatan, DKI Jakarta 12190',
                'shipping_method' => 'Reguler Gratis Ongkir',
                'payment_method' => 'E-Wallet',
                'courier' => 'JNE Express',
                'tracking_number' => 'JNE88120911',
                'status' => 'Selesai',
                'total_amount' => 5499000,
            ]
        );

        OrderItem::firstOrCreate(
            ['order_id' => $order2->id, 'product_id' => $sony->id],
            [
                'variant_selected' => 'Hitam Matte · Garansi Resmi Sony',
                'quantity' => 1,
                'price' => 5499000,
            ]
        );

        $order3 = Order::updateOrCreate(
            ['order_number' => '#SS202611020042'],
            [
                'user_id' => $user->id,
                'shipping_name' => 'Raka Pratama',
                'shipping_phone' => '+62 812-3456-7890',
                'shipping_email' => 'raka.pratama@smartstore.id',
                'shipping_address' => 'Jl. Jenderal Sudirman No. 48, Kebayoran Baru, Jakarta Selatan, DKI Jakarta 12190',
                'shipping_method' => 'Reguler Gratis Ongkir',
                'payment_method' => 'Kartu Kredit',
                'courier' => 'JNE Express',
                'tracking_number' => 'JNE77341920',
                'status' => 'Selesai',
                'total_amount' => 4699000,
            ]
        );

        OrderItem::firstOrCreate(
            ['order_id' => $order3->id, 'product_id' => $airpods->id],
            [
                'variant_selected' => 'Putih · Casing MagSafe',
                'quantity' => 1,
                'price' => 4699000,
            ]
        );
    }
}
