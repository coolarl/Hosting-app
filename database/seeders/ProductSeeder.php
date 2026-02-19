<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hosting Plans
        $p1 = Product::create([
            'name' => 'Paket 1 Bulan',
            'type' => 'hosting',
            'price_monthly' => 135000,
            'price_yearly' => 0, // Not applicable
            'description' => 'Paket Hosting 1 Bulan.',
            'image' => 'starter-hosting.png',
        ]);
        $p1->features()->createMany([
            ['feature_name' => 'Storage', 'feature_value' => '5 GB SSD'],
            ['feature_name' => 'RAM', 'feature_value' => '1 GB'],
            ['feature_name' => 'Bandwidth', 'feature_value' => 'Unlimited'],
            ['feature_name' => 'Domain', 'feature_value' => '1 Addon Domain'],
        ]);

        $p2 = Product::create([
            'name' => 'Paket 2 Bulan',
            'type' => 'hosting',
            'price_monthly' => 200000,
            'price_yearly' => 0, // Not applicable
            'description' => 'Paket Hosting 2 Bulan (Lebih Hemat).',
            'image' => 'business-hosting.png',
        ]);
        $p2->features()->createMany([
            ['feature_name' => 'Storage', 'feature_value' => '10 GB SSD'],
            ['feature_name' => 'RAM', 'feature_value' => '2 GB'],
            ['feature_name' => 'Bandwidth', 'feature_value' => 'Unlimited'],
            ['feature_name' => 'Domain', 'feature_value' => 'Free Domain'],
        ]);

        // VPS Plans
        $v1 = Product::create([
            'name' => 'VPS 1',
            'type' => 'vps',
            'price_monthly' => 150000,
            'price_yearly' => 1500000,
            'description' => 'Entry level VPS.',
            'image' => 'vps-1.png',
        ]);
        $v1->features()->createMany([
            ['feature_name' => 'vCPU', 'feature_value' => '1 Core'],
            ['feature_name' => 'RAM', 'feature_value' => '2 GB'],
            ['feature_name' => 'Storage', 'feature_value' => '40 GB SSD'],
        ]);

        // Domain Plans (usually just price list, but modeled as product)
        Product::create([
            'name' => '.com Domain',
            'type' => 'domain',
            'price_yearly' => 165000,
            'description' => 'Global TLD',
        ]);

        Product::create([
            'name' => '.id Domain',
            'type' => 'domain',
            'price_yearly' => 250000,
            'description' => 'Indonesian TLD',
        ]);
    }
}
