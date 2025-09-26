<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menuItems = [
            [
                'title' => 'Beranda',
                'slug' => 'home',
                'route' => 'home',
                'icon' => 'fas fa-home',
                'description' => 'Halaman utama website',
                'sort_order' => 1,
                'is_visible' => true,
                'is_system' => true, // tidak bisa dihapus/hide
            ],
            [
                'title' => 'Tentang Kami',
                'slug' => 'about',
                'route' => 'about',
                'icon' => 'fas fa-info-circle',
                'description' => 'Informasi tentang perusahaan',
                'sort_order' => 2,
                'is_visible' => true,
                'is_system' => false,
            ],
            [
                'title' => 'Layanan',
                'slug' => 'services',
                'route' => 'services.index',
                'icon' => 'fas fa-cogs',
                'description' => 'Daftar layanan yang ditawarkan',
                'sort_order' => 3,
                'is_visible' => true,
                'is_system' => false,
            ],
            [
                'title' => 'Produk',
                'slug' => 'products',
                'route' => 'products.index',
                'icon' => 'fas fa-shopping-cart',
                'description' => 'Katalog produk perusahaan',
                'sort_order' => 4,
                'is_visible' => true,
                'is_system' => false,
            ],
            [
                'title' => 'Proyek',
                'slug' => 'projects',
                'route' => 'projects.index',
                'icon' => 'fas fa-briefcase',
                'description' => 'Portfolio proyek yang telah dikerjakan',
                'sort_order' => 5,
                'is_visible' => true,
                'is_system' => false,
            ],
            [
                'title' => 'Tim',
                'slug' => 'team',
                'route' => 'team',
                'icon' => 'fas fa-users',
                'description' => 'Tim dan karyawan perusahaan',
                'sort_order' => 6,
                'is_visible' => true,
                'is_system' => false,
            ],
            [
                'title' => 'Blog',
                'slug' => 'blog',
                'route' => 'articles.index',
                'icon' => 'fas fa-newspaper',
                'description' => 'Artikel dan berita terbaru',
                'sort_order' => 7,
                'is_visible' => true,
                'is_system' => false,
            ],
            [
                'title' => 'Kontak',
                'slug' => 'contact',
                'route' => 'contact',
                'icon' => 'fas fa-envelope',
                'description' => 'Informasi kontak dan formulir hubungi kami',
                'sort_order' => 8,
                'is_visible' => true,
                'is_system' => false,
            ],
            [
                'title' => 'Karier',
                'slug' => 'careers',
                'route' => 'careers.index',
                'icon' => 'fas fa-briefcase',
                'description' => 'Lowongan pekerjaan dan karier di perusahaan',
                'sort_order' => 9,
                'is_visible' => true,
                'is_system' => false,
            ],
        ];

        foreach ($menuItems as $item) {
            MenuItem::create($item);
        }
    }
}
