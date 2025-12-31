<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'أحمد محمد',
            'email' => 'admin@example.com',
            'password' => Hash::make('12345678'),
        ]);

        $products = [
            [
                'name' => 'لابتوب HP Pavilion',
                'description' => 'لابتوب HP بمعالج Intel Core i7 جيل عاشر، رام 16 جيجا، هارد SSD 512 جيجا',
                'price' => 3500.00,
                'quantity' => 10,
                'category' => 'إلكترونيات'
            ],
            [
                'name' => 'ماوس Logitech MX Master 3',
                'description' => 'ماوس لاسلكي بتقنية Bluetooth، مريح للاستخدام الطويل',
                'price' => 350.00,
                'quantity' => 25,
                'category' => 'إكسسوارات'
            ],
            [
                'name' => 'كيبورد Keychron K2',
                'description' => 'كيبورد ميكانيكي لاسلكي، RGB، متوافق مع Mac و Windows',
                'price' => 450.00,
                'quantity' => 15,
                'category' => 'إكسسوارات'
            ],
            [
                'name' => 'شاشة Dell UltraSharp 27',
                'description' => 'شاشة 27 بوصة، دقة 4K، IPS، مثالية للتصميم والبرمجة',
                'price' => 2200.00,
                'quantity' => 8,
                'category' => 'شاشات'
            ],
            [
                'name' => 'سماعات Sony WH-1000XM5',
                'description' => 'سماعات لاسلكية بتقنية إلغاء الضوضاء، جودة صوت عالية',
                'price' => 1200.00,
                'quantity' => 20,
                'category' => 'صوتيات'
            ],
            [
                'name' => 'iPad Air 2024',
                'description' => 'آيباد اير بمعالج M2، شاشة 11 بوصة، 256 جيجا',
                'price' => 2800.00,
                'quantity' => 12,
                'category' => 'أجهزة لوحية'
            ],
            [
                'name' => 'كاميرا Canon EOS R6',
                'description' => 'كاميرا احترافية، 20 ميجا بكسل، فيديو 4K',
                'price' => 8500.00,
                'quantity' => 5,
                'category' => 'كاميرات'
            ],
            [
                'name' => 'طابعة HP LaserJet Pro',
                'description' => 'طابعة ليزر ملونة، واي فاي، سرعة طباعة عالية',
                'price' => 1500.00,
                'quantity' => 18,
                'category' => 'طابعات'
            ],
            [
                'name' => 'هارد خارجي Seagate 2TB',
                'description' => 'هارد خارجي محمول، USB 3.0، سعة 2 تيرابايت',
                'price' => 280.00,
                'quantity' => 30,
                'category' => 'تخزين'
            ],
            [
                'name' => 'راوتر TP-Link AX3000',
                'description' => 'راوتر واي فاي 6، سرعة عالية، تغطية واسعة',
                'price' => 450.00,
                'quantity' => 22,
                'category' => 'شبكات'
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

    }
}
