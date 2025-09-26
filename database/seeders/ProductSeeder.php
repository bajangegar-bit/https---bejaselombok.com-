<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get categories
        $categories = ProductCategory::all();
        
        if ($categories->isEmpty()) {
            $this->command->error('No product categories found! Please run ProductCategorySeeder first.');
            return;
        }

        $products = [
            // Fashion & Pakaian
            [
                'category_name' => 'Fashion & Pakaian',
                'products' => [
                    [
                        'name' => 'Kemeja Batik Premium Pria Motif Parang',
                        'short_description' => 'Kemeja batik berkualitas tinggi dengan motif parang tradisional',
                        'description' => 'Kemeja batik premium yang terbuat dari bahan katun halus dengan motif parang khas Indonesia. Cocok untuk acara formal maupun kasual. Tersedia dalam berbagai ukuran dan warna.',
                        'price' => 299000,
                        'discount_price' => 254150,
                        'stock' => 25,
                        'brand' => 'Batik Nusantara',
                        'weight' => 300,
                        'is_featured' => true,
                        'shopee_url' => 'https://shopee.co.id/kemeja-batik-premium',
                        'tokopedia_url' => 'https://tokopedia.com/kemeja-batik-premium',
                    ],
                    [
                        'name' => 'Dress Tenun Wanita Elegant Flores',
                        'short_description' => 'Dress cantik dari bahan tenun Flores dengan design modern',
                        'description' => 'Dress tenun wanita dengan bahan berkualitas tinggi dari Flores, design yang elegant dan nyaman dipakai. Cocok untuk berbagai acara resmi maupun santai.',
                        'price' => 450000,
                        'discount_price' => 382500,
                        'stock' => 15,
                        'brand' => 'Tenun Indah',
                        'weight' => 400,
                        'is_featured' => true,
                        'shopee_url' => 'https://shopee.co.id/dress-tenun-elegant',
                        'tokopedia_url' => 'https://tokopedia.com/dress-tenun-elegant',
                        'lazada_url' => 'https://lazada.co.id/dress-tenun-elegant',
                    ],
                    [
                        'name' => 'Kaos Sablon Custom UMKM Cotton Combed',
                        'short_description' => 'Kaos berkualitas dengan sablon custom design sesuai keinginan',
                        'description' => 'Kaos cotton combed 30s dengan kualitas sablon yang tahan lama. Bisa custom design sesuai kebutuhan untuk promosi bisnis atau event.',
                        'price' => 65000,
                        'stock' => 100,
                        'brand' => 'Sablon Kreatif',
                        'weight' => 200,
                        'shopee_url' => 'https://shopee.co.id/kaos-sablon-custom',
                        'tokopedia_url' => 'https://tokopedia.com/kaos-sablon-custom',
                    ],
                    [
                        'name' => 'Hijab Voal Premium Motif Bunga',
                        'short_description' => 'Hijab voal berkualitas tinggi dengan motif bunga cantik',
                        'description' => 'Hijab voal premium yang lembut, tidak transparan, dan nyaman dipakai sehari-hari. Tersedia dalam berbagai motif bunga yang cantik.',
                        'price' => 35000,
                        'discount_price' => 31500,
                        'stock' => 200,
                        'brand' => 'Hijab Cantik',
                        'weight' => 100,
                        'shopee_url' => 'https://shopee.co.id/hijab-voal-premium',
                        'tokopedia_url' => 'https://tokopedia.com/hijab-voal-premium',
                        'bukalapak_url' => 'https://bukalapak.com/hijab-voal-premium',
                    ],
                    [
                        'name' => 'Celana Jogger Distro Fleece',
                        'short_description' => 'Celana jogger nyaman dengan bahan fleece berkualitas',
                        'description' => 'Celana jogger dengan bahan fleece yang nyaman dan hangat. Design casual yang cocok untuk santai atau olahraga ringan.',
                        'price' => 125000,
                        'stock' => 50,
                        'brand' => 'Distro Local',
                        'weight' => 350,
                        'shopee_url' => 'https://shopee.co.id/celana-jogger-distro',
                        'tokopedia_url' => 'https://tokopedia.com/celana-jogger-distro',
                    ],
                    [
                        'name' => 'Blouse Batik Modern Wanita',
                        'short_description' => 'Blouse batik dengan design modern untuk wanita aktif',
                        'description' => 'Blouse batik dengan cutting modern yang cocok untuk wanita karir. Bahan nyaman dan motif batik yang elegan.',
                        'price' => 185000,
                        'discount_price' => 166500,
                        'stock' => 35,
                        'brand' => 'Batik Modern',
                        'weight' => 250,
                        'shopee_url' => 'https://shopee.co.id/blouse-batik-modern',
                        'tokopedia_url' => 'https://tokopedia.com/blouse-batik-modern',
                    ],
                    [
                        'name' => 'Jaket Hoodie Unisex Premium',
                        'short_description' => 'Jaket hoodie berkualitas tinggi untuk pria dan wanita',
                        'description' => 'Jaket hoodie dengan bahan cotton fleece yang nyaman dan hangat. Design unisex yang cocok untuk segala cuaca.',
                        'price' => 189000,
                        'discount_price' => 170100,
                        'stock' => 40,
                        'brand' => 'Street Wear',
                        'weight' => 600,
                        'shopee_url' => 'https://shopee.co.id/jaket-hoodie-unisex',
                        'tokopedia_url' => 'https://tokopedia.com/jaket-hoodie-unisex',
                        'lazada_url' => 'https://lazada.co.id/jaket-hoodie-unisex',
                    ],
                    [
                        'name' => 'Rok Plisket Mini Korea Style',
                        'short_description' => 'Rok plisket dengan style Korea yang trendy dan cute',
                        'description' => 'Rok plisket mini dengan gaya Korea yang sedang trend. Bahan berkualitas tinggi dan cutting yang pas untuk tampil cute dan trendy.',
                        'price' => 89000,
                        'stock' => 75,
                        'brand' => 'K-Style',
                        'weight' => 200,
                        'shopee_url' => 'https://shopee.co.id/rok-plisket-korea',
                        'tokopedia_url' => 'https://tokopedia.com/rok-plisket-korea',
                    ],
                ]
            ],
            
            // Elektronik & Gadget
            [
                'category_name' => 'Elektronik & Gadget',
                'products' => [
                    [
                        'name' => 'Power Bank Solar 20000mAh Outdoor',
                        'short_description' => 'Power bank dengan panel solar dan kapasitas besar untuk outdoor',
                        'description' => 'Power bank dengan kapasitas 20000mAh dilengkapi panel solar untuk charging emergency. Tahan air dan cocok untuk outdoor adventure.',
                        'price' => 275000,
                        'discount_price' => 220000,
                        'stock' => 30,
                        'brand' => 'Solar Tech',
                        'weight' => 500,
                        'is_featured' => true,
                        'shopee_url' => 'https://shopee.co.id/power-bank-solar',
                        'tokopedia_url' => 'https://tokopedia.com/power-bank-solar',
                        'lazada_url' => 'https://lazada.co.id/power-bank-solar',
                    ],
                    [
                        'name' => 'Speaker Bluetooth Portable Mini Bass',
                        'short_description' => 'Speaker bluetooth mini dengan bass menggelegar',
                        'description' => 'Speaker bluetooth portable dengan daya tahan baterai hingga 8 jam. Kualitas suara jernih dengan bass yang menggelegar.',
                        'price' => 150000,
                        'stock' => 45,
                        'brand' => 'Audio Pro',
                        'weight' => 400,
                        'shopee_url' => 'https://shopee.co.id/speaker-bluetooth',
                        'tokopedia_url' => 'https://tokopedia.com/speaker-bluetooth',
                    ],
                    [
                        'name' => 'Lampu LED Smart WiFi RGB',
                        'short_description' => 'Lampu LED smart dengan kontrol smartphone dan RGB color',
                        'description' => 'Lampu LED smart yang bisa dikontrol melalui aplikasi smartphone. Bisa mengatur warna RGB, brightness, dan jadwal on/off otomatis.',
                        'price' => 85000,
                        'discount_price' => 76500,
                        'stock' => 60,
                        'brand' => 'Smart Home',
                        'weight' => 150,
                        'shopee_url' => 'https://shopee.co.id/lampu-led-smart',
                        'tokopedia_url' => 'https://tokopedia.com/lampu-led-smart',
                        'bukalapak_url' => 'https://bukalapak.com/lampu-led-smart',
                    ],
                    [
                        'name' => 'Wireless Charger Fast Charging 15W',
                        'short_description' => 'Wireless charger dengan teknologi fast charging 15W',
                        'description' => 'Wireless charger dengan teknologi fast charging hingga 15W. Compatible dengan semua smartphone yang mendukung wireless charging.',
                        'price' => 120000,
                        'discount_price' => 96000,
                        'stock' => 35,
                        'brand' => 'Charge Pro',
                        'weight' => 250,
                        'is_featured' => true,
                        'shopee_url' => 'https://shopee.co.id/wireless-charger',
                        'tokopedia_url' => 'https://tokopedia.com/wireless-charger',
                    ],
                    [
                        'name' => 'Earbuds TWS Bluetooth 5.0 Noise Cancelling',
                        'short_description' => 'Earbuds TWS dengan teknologi noise cancelling terbaru',
                        'description' => 'Earbuds True Wireless Stereo dengan Bluetooth 5.0 dan teknologi noise cancelling. Baterai tahan hingga 24 jam dengan charging case.',
                        'price' => 199000,
                        'discount_price' => 159200,
                        'stock' => 50,
                        'brand' => 'Audio Elite',
                        'weight' => 100,
                        'is_featured' => true,
                        'shopee_url' => 'https://shopee.co.id/earbuds-tws',
                        'tokopedia_url' => 'https://tokopedia.com/earbuds-tws',
                        'lazada_url' => 'https://lazada.co.id/earbuds-tws',
                    ],
                    [
                        'name' => 'Smart Watch Sport Waterproof',
                        'short_description' => 'Smartwatch sporty dengan fitur waterproof dan heart rate monitor',
                        'description' => 'Smartwatch dengan fitur lengkap untuk aktivitas sport, waterproof IP68, heart rate monitor, sleep tracker, dan notifikasi smartphone.',
                        'price' => 350000,
                        'discount_price' => 280000,
                        'stock' => 25,
                        'brand' => 'FitTech',
                        'weight' => 300,
                        'shopee_url' => 'https://shopee.co.id/smart-watch-sport',
                        'tokopedia_url' => 'https://tokopedia.com/smart-watch-sport',
                    ],
                ]
            ],
            
            // Makanan & Minuman
            [
                'category_name' => 'Makanan & Minuman',
                'products' => [
                    [
                        'name' => 'Keripik Singkong Balado Pedas Original',
                        'short_description' => 'Keripik singkong dengan bumbu balado pedas yang nagih',
                        'description' => 'Keripik singkong premium dengan bumbu balado pedas yang dibuat dari resep turun temurun. Rasa pedas yang pas dan gurih yang tahan lama.',
                        'price' => 25000,
                        'stock' => 150,
                        'brand' => 'Keripik Nusantara',
                        'weight' => 250,
                        'is_featured' => true,
                        'shopee_url' => 'https://shopee.co.id/keripik-singkong-balado',
                        'tokopedia_url' => 'https://tokopedia.com/keripik-singkong-balado',
                        'bukalapak_url' => 'https://bukalapak.com/keripik-singkong-balado',
                    ],
                    [
                        'name' => 'Kopi Arabica Gayo Premium Roasted Bean',
                        'short_description' => 'Kopi arabica gayo dengan roasting level medium yang sempurna',
                        'description' => 'Kopi arabica dari dataran tinggi Gayo, Aceh dengan cita rasa yang khas. Roasting level medium yang menghasilkan aroma dan rasa yang balance.',
                        'price' => 85000,
                        'discount_price' => 76500,
                        'stock' => 80,
                        'brand' => 'Gayo Mountain Coffee',
                        'weight' => 500,
                        'is_featured' => true,
                        'shopee_url' => 'https://shopee.co.id/kopi-arabica-gayo',
                        'tokopedia_url' => 'https://tokopedia.com/kopi-arabica-gayo',
                        'lazada_url' => 'https://lazada.co.id/kopi-arabica-gayo',
                    ],
                    [
                        'name' => 'Dodol Garut Durian Manis Original',
                        'short_description' => 'Dodol garut dengan rasa durian yang manis dan legit',
                        'description' => 'Dodol garut tradisional dengan rasa durian yang manis dan tekstur yang legit. Dibuat dengan resep asli Garut yang sudah turun temurun.',
                        'price' => 35000,
                        'stock' => 120,
                        'brand' => 'Dodol Garut Asli',
                        'weight' => 300,
                        'shopee_url' => 'https://shopee.co.id/dodol-garut-durian',
                        'tokopedia_url' => 'https://tokopedia.com/dodol-garut-durian',
                    ],
                    [
                        'name' => 'Sambal Ijo Padang Level 5 Super Pedas',
                        'short_description' => 'Sambal ijo khas Padang dengan level kepedasan tinggi',
                        'description' => 'Sambal ijo khas Padang dengan cabai hijau pilihan dan bumbu rempah tradisional. Level 5 untuk pecinta makanan super pedas.',
                        'price' => 18000,
                        'stock' => 200,
                        'brand' => 'Sambal Minang',
                        'weight' => 200,
                        'shopee_url' => 'https://shopee.co.id/sambal-ijo-padang',
                        'tokopedia_url' => 'https://tokopedia.com/sambal-ijo-padang',
                        'bukalapak_url' => 'https://bukalapak.com/sambal-ijo-padang',
                    ],
                    [
                        'name' => 'Teh Celup Herbal Jahe Merah Honey',
                        'short_description' => 'Teh celup herbal jahe merah dengan madu untuk kesehatan',
                        'description' => 'Teh celup herbal dengan jahe merah pilihan dan madu asli. Baik untuk kesehatan, menghangatkan tubuh, dan meningkatkan daya tahan tubuh.',
                        'price' => 28000,
                        'discount_price' => 25200,
                        'stock' => 90,
                        'brand' => 'Herbal Sehat',
                        'weight' => 150,
                        'shopee_url' => 'https://shopee.co.id/teh-herbal-jahe',
                        'tokopedia_url' => 'https://tokopedia.com/teh-herbal-jahe',
                    ],
                    [
                        'name' => 'Coklat Praline Handmade Premium',
                        'short_description' => 'Coklat praline buatan tangan dengan rasa premium',
                        'description' => 'Coklat praline handmade dengan bahan premium dan berbagai varian rasa. Dibuat dengan penuh cinta dan perhatian detail.',
                        'price' => 125000,
                        'discount_price' => 112500,
                        'stock' => 45,
                        'brand' => 'Choco Artisan',
                        'weight' => 400,
                        'is_featured' => true,
                        'shopee_url' => 'https://shopee.co.id/coklat-praline',
                        'tokopedia_url' => 'https://tokopedia.com/coklat-praline',
                        'lazada_url' => 'https://lazada.co.id/coklat-praline',
                    ],
                ]
            ],
            
            // Kerajinan Tangan
            [
                'category_name' => 'Kerajinan Tangan',
                'products' => [
                    [
                        'name' => 'Tas Anyaman Pandan Mini Vintage',
                        'short_description' => 'Tas anyaman pandan dengan design vintage yang unik',
                        'description' => 'Tas anyaman dari daun pandan dengan design vintage yang unik dan berkelas. Cocok untuk acara casual maupun formal.',
                        'price' => 135000,
                        'discount_price' => 121500,
                        'stock' => 20,
                        'brand' => 'Anyaman Nusantara',
                        'weight' => 300,
                        'is_featured' => true,
                        'shopee_url' => 'https://shopee.co.id/tas-anyaman-pandan',
                        'tokopedia_url' => 'https://tokopedia.com/tas-anyaman-pandan',
                    ],
                    [
                        'name' => 'Tempat Pensil Bambu Ukir Motif Dayak',
                        'short_description' => 'Tempat pensil dari bambu dengan ukiran motif Dayak',
                        'description' => 'Tempat pensil unik dari bambu dengan ukiran motif tradisional Dayak. Ramah lingkungan dan memiliki nilai seni yang tinggi.',
                        'price' => 45000,
                        'stock' => 60,
                        'brand' => 'Bambu Kreatif',
                        'weight' => 200,
                        'shopee_url' => 'https://shopee.co.id/tempat-pensil-bambu',
                        'tokopedia_url' => 'https://tokopedia.com/tempat-pensil-bambu',
                        'bukalapak_url' => 'https://bukalapak.com/tempat-pensil-bambu',
                    ],
                    [
                        'name' => 'Gelang Manik-manik Etnik Handmade',
                        'short_description' => 'Gelang manik-manik dengan design etnik buatan tangan',
                        'description' => 'Gelang handmade dari manik-manik dengan design etnik yang cantik. Setiap piece dibuat dengan detail dan keunikan tersendiri.',
                        'price' => 25000,
                        'discount_price' => 22500,
                        'stock' => 100,
                        'brand' => 'Etnik Jewelry',
                        'weight' => 50,
                        'shopee_url' => 'https://shopee.co.id/gelang-manik-etnik',
                        'tokopedia_url' => 'https://tokopedia.com/gelang-manik-etnik',
                    ],
                    [
                        'name' => 'Gantungan Kunci Resin Art Bunga Kering',
                        'short_description' => 'Gantungan kunci resin art dengan bunga kering real',
                        'description' => 'Gantungan kunci unik dengan resin art yang berisi bunga kering asli. Setiap piece memiliki keunikan dan keindahan tersendiri.',
                        'price' => 15000,
                        'stock' => 150,
                        'brand' => 'Resin Art Studio',
                        'weight' => 30,
                        'shopee_url' => 'https://shopee.co.id/gantungan-kunci-resin',
                        'tokopedia_url' => 'https://tokopedia.com/gantungan-kunci-resin',
                        'bukalapak_url' => 'https://bukalapak.com/gantungan-kunci-resin',
                    ],
                    [
                        'name' => 'Hiasan Dinding Macrame Modern Minimalis',
                        'short_description' => 'Hiasan dinding macrame dengan design modern minimalis',
                        'description' => 'Hiasan dinding macrame handmade dengan design modern minimalis. Cocok untuk menghias ruang tamu, kamar, atau ruang kerja.',
                        'price' => 89000,
                        'discount_price' => 71200,
                        'stock' => 30,
                        'brand' => 'Macrame Art',
                        'weight' => 250,
                        'is_featured' => true,
                        'shopee_url' => 'https://shopee.co.id/hiasan-macrame',
                        'tokopedia_url' => 'https://tokopedia.com/hiasan-macrame',
                        'lazada_url' => 'https://lazada.co.id/hiasan-macrame',
                    ],
                ]
            ],
            
            // Kecantikan & Kesehatan
            [
                'category_name' => 'Kecantikan & Kesehatan',
                'products' => [
                    [
                        'name' => 'Serum Vitamin C Anti Aging Natural',
                        'short_description' => 'Serum vitamin C dengan formula natural untuk anti aging',
                        'description' => 'Serum wajah dengan vitamin C 20% untuk mencerahkan kulit, mengurangi tanda penuaan, dan melindungi dari radikal bebas. Formula hypoallergenic dan dermatologically tested.',
                        'price' => 185000,
                        'discount_price' => 148000,
                        'stock' => 100,
                        'brand' => 'GlowSkin Natural',
                        'weight' => 50,
                        'is_featured' => true,
                        'shopee_url' => 'https://shopee.co.id/serum-vitamin-c',
                        'tokopedia_url' => 'https://tokopedia.com/serum-vitamin-c',
                        'lazada_url' => 'https://lazada.co.id/serum-vitamin-c',
                    ],
                    [
                        'name' => 'Masker Wajah Bengkoang Brightening',
                        'short_description' => 'Masker wajah dari bengkoang untuk mencerahkan kulit',
                        'description' => 'Masker wajah alami dari ekstrak bengkoang yang berfungsi mencerahkan kulit, mengangkat sel kulit mati, dan melembabkan.',
                        'price' => 35000,
                        'discount_price' => 31500,
                        'stock' => 200,
                        'brand' => 'Natural Beauty',
                        'weight' => 100,
                        'shopee_url' => 'https://shopee.co.id/masker-bengkoang',
                        'tokopedia_url' => 'https://tokopedia.com/masker-bengkoang',
                        'bukalapak_url' => 'https://bukalapak.com/masker-bengkoang',
                    ],
                    [
                        'name' => 'Sabun Muka Charcoal Detox Deep Clean',
                        'short_description' => 'Sabun muka charcoal untuk detox dan deep cleansing',
                        'description' => 'Sabun muka dengan activated charcoal yang efektif mengangkat kotoran mendalam, mengontrol minyak, dan detoksifikasi pori-pori.',
                        'price' => 28000,
                        'stock' => 150,
                        'brand' => 'Clean Face',
                        'weight' => 80,
                        'shopee_url' => 'https://shopee.co.id/sabun-charcoal',
                        'tokopedia_url' => 'https://tokopedia.com/sabun-charcoal',
                    ],
                    [
                        'name' => 'Minyak Kemiri Penumbuh Rambut Alami',
                        'short_description' => 'Minyak kemiri murni untuk penumbuh rambut secara alami',
                        'description' => 'Minyak kemiri murni 100% yang efektif untuk menumbuhkan rambut, mengatasi kebotakan, dan membuat rambut lebih tebal dan berkilau.',
                        'price' => 45000,
                        'discount_price' => 40500,
                        'stock' => 80,
                        'brand' => 'Herbal Hair Care',
                        'weight' => 120,
                        'shopee_url' => 'https://shopee.co.id/minyak-kemiri',
                        'tokopedia_url' => 'https://tokopedia.com/minyak-kemiri',
                        'bukalapak_url' => 'https://bukalapak.com/minyak-kemiri',
                    ],
                    [
                        'name' => 'Lip Balm Madu Alami SPF 15',
                        'short_description' => 'Lip balm dari madu alami dengan perlindungan SPF 15',
                        'description' => 'Lip balm alami dari madu murni dengan kandungan SPF 15 untuk melindungi bibir dari sinar UV. Melembabkan dan melembutkan bibir.',
                        'price' => 22000,
                        'stock' => 120,
                        'brand' => 'Honey Care',
                        'weight' => 30,
                        'shopee_url' => 'https://shopee.co.id/lip-balm-madu',
                        'tokopedia_url' => 'https://tokopedia.com/lip-balm-madu',
                    ],
                    [
                        'name' => 'Hand Cream Shea Butter Anti Aging',
                        'short_description' => 'Hand cream dengan shea butter untuk anti aging pada tangan',
                        'description' => 'Hand cream dengan kandungan shea butter dan vitamin E yang efektif melembabkan tangan, mencegah penuaan dini, dan melindungi dari cuaca.',
                        'price' => 38000,
                        'discount_price' => 34200,
                        'stock' => 90,
                        'brand' => 'Hand Care Plus',
                        'weight' => 75,
                        'shopee_url' => 'https://shopee.co.id/hand-cream-shea',
                        'tokopedia_url' => 'https://tokopedia.com/hand-cream-shea',
                    ],
                ]
            ],
            
            // Rumah Tangga
            [
                'category_name' => 'Rumah Tangga',
                'products' => [
                    [
                        'name' => 'Dispenser Sabun Otomatis Sensor Infrared',
                        'short_description' => 'Dispenser sabun dengan sensor otomatis touchless',
                        'description' => 'Dispenser sabun cair dengan sensor infrared yang higienis dan praktis. Kapasitas 350ml dengan baterai tahan lama.',
                        'price' => 125000,
                        'discount_price' => 100000,
                        'stock' => 40,
                        'brand' => 'Smart Home',
                        'weight' => 400,
                        'is_featured' => true,
                        'shopee_url' => 'https://shopee.co.id/dispenser-sabun-otomatis',
                        'tokopedia_url' => 'https://tokopedia.com/dispenser-sabun-otomatis',
                        'lazada_url' => 'https://lazada.co.id/dispenser-sabun-otomatis',
                    ],
                    [
                        'name' => 'Organizer Bumbu Dapur Putar 360 Derajat',
                        'short_description' => 'Organizer bumbu dapur dengan sistem putar 360 derajat',
                        'description' => 'Organizer bumbu dapur yang praktis dengan sistem putar 360 derajat. Menghemat tempat dan memudahkan pencarian bumbu.',
                        'price' => 89000,
                        'discount_price' => 71200,
                        'stock' => 50,
                        'brand' => 'Kitchen Smart',
                        'weight' => 600,
                        'shopee_url' => 'https://shopee.co.id/organizer-bumbu-putar',
                        'tokopedia_url' => 'https://tokopedia.com/organizer-bumbu-putar',
                    ],
                    [
                        'name' => 'Lampu Tidur LED Touch Control Dimmer',
                        'short_description' => 'Lampu tidur LED dengan kontrol sentuh dan dimmer',
                        'description' => 'Lampu tidur LED dengan kontrol sentuh yang mudah digunakan. Dilengkapi dimmer untuk mengatur tingkat kecerahan sesuai kebutuhan.',
                        'price' => 75000,
                        'discount_price' => 67500,
                        'stock' => 60,
                        'brand' => 'LED Smart',
                        'weight' => 250,
                        'shopee_url' => 'https://shopee.co.id/lampu-tidur-led',
                        'tokopedia_url' => 'https://tokopedia.com/lampu-tidur-led',
                        'bukalapak_url' => 'https://bukalapak.com/lampu-tidur-led',
                    ],
                    [
                        'name' => 'Gantungan Baju Lipat Portable Travel',
                        'short_description' => 'Gantungan baju lipat portable untuk travel dan hemat tempat',
                        'description' => 'Gantungan baju yang bisa dilipat dan portable, sangat cocok untuk travel atau menghemat ruang lemari. Tahan hingga 10kg.',
                        'price' => 35000,
                        'stock' => 80,
                        'brand' => 'Travel Gear',
                        'weight' => 150,
                        'shopee_url' => 'https://shopee.co.id/gantungan-baju-lipat',
                        'tokopedia_url' => 'https://tokopedia.com/gantungan-baju-lipat',
                    ],
                    [
                        'name' => 'Tempat Sampah Otomatis Sensor Gerak',
                        'short_description' => 'Tempat sampah dengan sensor gerak otomatis touchless',
                        'description' => 'Tempat sampah dengan sensor gerak yang higienis dan praktis. Kapasitas 12 liter dengan tutup otomatis dan baterai tahan lama.',
                        'price' => 195000,
                        'discount_price' => 156000,
                        'stock' => 25,
                        'brand' => 'Clean Tech',
                        'weight' => 800,
                        'is_featured' => true,
                        'shopee_url' => 'https://shopee.co.id/tempat-sampah-sensor',
                        'tokopedia_url' => 'https://tokopedia.com/tempat-sampah-sensor',
                        'lazada_url' => 'https://lazada.co.id/tempat-sampah-sensor',
                    ],
                ]
            ],
        ];

        foreach ($products as $categoryData) {
            $category = $categories->where('name', $categoryData['category_name'])->first();
            
            if ($category) {
                foreach ($categoryData['products'] as $productData) {
                    $productData['product_category_id'] = $category->id;
                    $productData['slug'] = Str::slug($productData['name']);
                    $productData['sku'] = Product::generateSku($productData['name'], $category->name);
                    $productData['meta_title'] = $productData['name'] . ' - ' . $productData['short_description'];
                    $productData['meta_description'] = Str::limit($productData['description'], 150);
                    
                    Product::create($productData);
                }
            }
        }
    }
}
