<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $elektronik = Category::where('name', 'Elektronik')->first()->id;
        $furniture = Category::where('name', 'Furniture')->first()->id;
        $atk = Category::where('name', 'Alat Tulis Kantor')->first()->id;
        $jaringan = Category::where('name', 'Perangkat Jaringan')->first()->id;

        $products = [
            ['code' => 'BRG-0001', 'name' => 'Laptop Dell Latitude 5420', 'category_id' => $elektronik, 'stock' => 12, 'location' => 'Gudang A - Rak 1', 'condition' => 'baik', 'minimum_stock' => 3],
            ['code' => 'BRG-0002', 'name' => 'Proyektor Epson EB-X06', 'category_id' => $elektronik, 'stock' => 4, 'location' => 'Gudang A - Rak 2', 'condition' => 'baik', 'minimum_stock' => 2],
            ['code' => 'BRG-0003', 'name' => 'Kursi Kantor Ergonomis', 'category_id' => $furniture, 'stock' => 25, 'location' => 'Gudang B - Rak 1', 'condition' => 'baik', 'minimum_stock' => 5],
            ['code' => 'BRG-0004', 'name' => 'Meja Rapat Lipat', 'category_id' => $furniture, 'stock' => 8, 'location' => 'Gudang B - Rak 2', 'condition' => 'rusak_ringan', 'minimum_stock' => 2],
            ['code' => 'BRG-0005', 'name' => 'Router Mikrotik RB1100', 'category_id' => $jaringan, 'stock' => 3, 'location' => 'Ruang Server', 'condition' => 'baik', 'minimum_stock' => 2],
            ['code' => 'BRG-0006', 'name' => 'Switch Cisco 24 Port', 'category_id' => $jaringan, 'stock' => 6, 'location' => 'Ruang Server', 'condition' => 'baik', 'minimum_stock' => 2],
            ['code' => 'BRG-0007', 'name' => 'Printer Epson L3210', 'category_id' => $elektronik, 'stock' => 5, 'location' => 'Gudang A - Rak 3', 'condition' => 'baik', 'minimum_stock' => 2],
            ['code' => 'BRG-0008', 'name' => 'Stapler Besar', 'category_id' => $atk, 'stock' => 40, 'location' => 'Gudang C - Rak 1', 'condition' => 'baik', 'minimum_stock' => 10],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['code' => $product['code']], $product);
        }
    }
}
