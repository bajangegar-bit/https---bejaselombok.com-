<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductCategory;
use Illuminate\Support\Str;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'description' => 'Produk elektronik seperti smartphone, laptop, dan perangkat teknologi lainnya.',
                'sort_order' => 1,
                'is_active' => true,
                'meta_title' => 'Produk Elektronik Terbaik - Smartphone, Laptop & Gadget',
                'meta_description' => 'Jual produk elektronik terbaik dengan harga terjangkau. Smartphone, laptop, tablet, dan gadget teknologi terbaru.',
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'description' => 'Produk fashion seperti pakaian, sepatu, tas, dan aksesoris fashion.',
                'sort_order' => 2,
                'is_active' => true,
                'meta_title' => 'Fashion Terkini - Pakaian, Sepatu & Aksesoris',
                'meta_description' => 'Koleksi fashion terkini dengan style terbaru. Pakaian pria wanita, sepatu, tas, dan aksesoris fashion berkualitas.',
            ],
            [
                'name' => 'Kecantikan & Kesehatan',
                'slug' => 'kecantikan-kesehatan',
                'description' => 'Produk kecantikan, skincare, makeup, dan produk kesehatan.',
                'sort_order' => 3,
                'is_active' => true,
                'meta_title' => 'Produk Kecantikan & Kesehatan Terlengkap',
                'meta_description' => 'Produk kecantikan dan kesehatan terlengkap. Skincare, makeup, suplemen, dan produk perawatan tubuh.',
            ],
            [
                'name' => 'Rumah & Taman',
                'slug' => 'rumah-taman',
                'description' => 'Produk untuk rumah tangga, furniture, dekorasi, dan perlengkapan taman.',
                'sort_order' => 4,
                'is_active' => true,
                'meta_title' => 'Produk Rumah & Taman - Furniture, Dekorasi & Perlengkapan',
                'meta_description' => 'Lengkapi rumah dan taman Anda dengan produk berkualitas. Furniture, dekorasi, alat rumah tangga, dan perlengkapan taman.',
            ],
            [
                'name' => 'Olahraga & Outdoor',
                'slug' => 'olahraga-outdoor',
                'description' => 'Perlengkapan olahraga, outdoor, fitness, dan aktivitas rekreasi.',
                'sort_order' => 5,
                'is_active' => true,
                'meta_title' => 'Perlengkapan Olahraga & Outdoor Terlengkap',
                'meta_description' => 'Perlengkapan olahraga dan outdoor berkualitas. Alat fitness, perlengkapan camping, hiking, dan aktivitas outdoor lainnya.',
            ],
            [
                'name' => 'Makanan & Minuman',
                'slug' => 'makanan-minuman',
                'description' => 'Produk makanan, minuman, snack, dan bahan makanan.',
                'sort_order' => 6,
                'is_active' => true,
                'meta_title' => 'Makanan & Minuman Segar dan Berkualitas',
                'meta_description' => 'Produk makanan dan minuman segar berkualitas. Snack, minuman, bahan makanan, dan produk kuliner pilihan.',
            ],
            [
                'name' => 'Buku & Edukasi',
                'slug' => 'buku-edukasi',
                'description' => 'Buku, alat tulis, media pembelajaran, dan produk edukasi.',
                'sort_order' => 7,
                'is_active' => true,
                'meta_title' => 'Buku & Produk Edukasi Terlengkap',
                'meta_description' => 'Koleksi buku dan produk edukasi terlengkap. Buku pelajaran, novel, alat tulis, dan media pembelajaran.',
            ],
            [
                'name' => 'Otomotif',
                'slug' => 'otomotif',
                'description' => 'Produk otomotif seperti sparepart, aksesoris mobil dan motor.',
                'sort_order' => 8,
                'is_active' => true,
                'meta_title' => 'Produk Otomotif - Sparepart & Aksesoris Mobil Motor',
                'meta_description' => 'Produk otomotif berkualitas. Sparepart, aksesoris, oli, dan perlengkapan untuk mobil dan motor.',
            ],
        ];

        foreach ($categories as $categoryData) {
            ProductCategory::create($categoryData);
        }
    }
}
