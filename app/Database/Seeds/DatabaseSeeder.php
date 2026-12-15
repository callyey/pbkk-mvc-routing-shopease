<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $categories = [
            [
                'name'        => 'Elektronik & Gadget',
                'slug'        => 'elektronik-gadget',
                'icon'        => 'fa-laptop',
                'description' => 'Perangkat audio, wearable pintar, dan gadget produktivitas bergaransi resmi.',
            ],
            [
                'name'        => 'Fashion Modern',
                'slug'        => 'fashion-modern',
                'icon'        => 'fa-shirt',
                'description' => 'Koleksi busana dan alas kaki urban minimalis yang nyaman dipakai sehari-hari.',
            ],
            [
                'name'        => 'Perlengkapan Rumah',
                'slug'        => 'perlengkapan-rumah',
                'icon'        => 'fa-couch',
                'description' => 'Dekorasi estetik dan peralatan rumah tangga fungsional bergaya modern.',
            ],
            [
                'name'        => 'Olahraga & Gaya Hidup',
                'slug'        => 'olahraga-gaya-hidup',
                'icon'        => 'fa-dumbbell',
                'description' => 'Perlengkapan kebugaran, yoga, dan gaya hidup aktif ramah lingkungan.',
            ],
        ];

        $categoryIds = [];
        $catTable    = $this->db->table('categories');

        foreach ($categories as $category) {
            $existing = $catTable->where('slug', $category['slug'])->get()->getRowArray();

            if ($existing) {
                $catTable->where('id', $existing['id'])->update([
                    'name'        => $category['name'],
                    'icon'        => $category['icon'],
                    'description' => $category['description'],
                    'updated_at'  => $now,
                ]);
                $categoryIds[$category['slug']] = (int) $existing['id'];
            } else {
                $catTable->insert([
                    'name'        => $category['name'],
                    'slug'        => $category['slug'],
                    'icon'        => $category['icon'],
                    'description' => $category['description'],
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
                $categoryIds[$category['slug']] = (int) $this->db->insertID();
            }
        }

        $products = [
            [
                'category_slug'  => 'elektronik-gadget',
                'name'           => 'ShopEase Audio Pro ANC Headphones',
                'slug'           => 'shopease-audio-pro-anc',
                'price'          => 1299000,
                'original_price' => 1699000,
                'stock'          => 24,
                'rating'         => '4.9',
                'badge'          => 'Best Seller',
                'image'          => 'assets/images/products/audio-pro-anc.svg',
                'short_desc'     => 'Headphone wireless Active Noise Cancelling dengan baterai 40 jam dan audio Hi-Res.',
                'description'    => 'Nikmati kejernihan suara tingkat studio dengan ShopEase Audio Pro ANC. Dilengkapi teknologi Active Noise Cancelling adaptif hingga 42dB, bantalan telinga memory foam yang super nyaman, konektivitas Bluetooth 5.3 multipoint, serta pengisian cepat USB-C untuk menemani kerja maupun perjalanan jauh.',
                'is_featured'    => 1,
            ],
            [
                'category_slug'  => 'elektronik-gadget',
                'name'           => 'SmartWatch Pulse Fit Series 5',
                'slug'           => 'smartwatch-pulse-fit-s5',
                'price'          => 849000,
                'original_price' => 1099000,
                'stock'          => 18,
                'rating'         => '4.8',
                'badge'          => 'Promo',
                'image'          => 'assets/images/products/smartwatch-pulse.svg',
                'short_desc'     => 'Jam tangan pintar layar AMOLED 1.43 inci, pemantau detak jantung 24/7, dan tahan air 5ATM.',
                'description'    => 'SmartWatch Pulse Fit Series 5 membantu memantau kesehatan dan aktivitas harian Anda secara akurat. Hadir dengan layar AMOLED tajam, sensor SpO2 & detak jantung real-time, 100+ mode olahraga, notifikasi pintar, dan daya tahan baterai hingga 12 hari dalam sekali pengisian.',
                'is_featured'    => 1,
            ],
            [
                'category_slug'  => 'fashion-modern',
                'name'           => 'Jaket Bomber Urban Minimalist',
                'slug'           => 'jaket-bomber-urban-minimalist',
                'price'          => 389000,
                'original_price' => 499000,
                'stock'          => 35,
                'rating'         => '4.8',
                'badge'          => 'Trending',
                'image'          => 'assets/images/products/jaket-bomber.svg',
                'short_desc'     => 'Jaket bomber water-repellent dengan potongan modern dan lapisan dalam breathable.',
                'description'    => 'Dirancang untuk gaya kasual sekaligus profesional, Jaket Bomber Urban Minimalist menggunakan bahan taslan premium tahan percikan air dengan ritsleting metal halus dan saku tersembunyi di bagian dalam. Cocok untuk aktivitas kampus, kantor, maupun berkendara malam.',
                'is_featured'    => 1,
            ],
            [
                'category_slug'  => 'fashion-modern',
                'name'           => 'Sneakers AeroFlex Knit Runner',
                'slug'           => 'sneakers-aeroflex-knit',
                'price'          => 649000,
                'original_price' => 799000,
                'stock'          => 29,
                'rating'         => '4.9',
                'badge'          => 'New Arrival',
                'image'          => 'assets/images/products/sneakers-aeroflex.svg',
                'short_desc'     => 'Sepatu lari & kasual super ringan dengan upper rajut sirkulasi udara optimal.',
                'description'    => 'Sneakers AeroFlex Knit Runner memadukan bantalan midsole responsif berbahan EVA ganda dengan outsole anti-slip yang fleksibel. Bagian atas rajut elastis mengikuti bentuk kaki sehingga tetap sejuk dan bebas lelah sepanjang hari.',
                'is_featured'    => 1,
            ],
            [
                'category_slug'  => 'perlengkapan-rumah',
                'name'           => 'Lampu Meja LED Nordic Touch',
                'slug'           => 'lampu-meja-led-nordic',
                'price'          => 245000,
                'original_price' => 320000,
                'stock'          => 42,
                'rating'         => '4.7',
                'badge'          => 'Favorit',
                'image'          => 'assets/images/products/lampu-nordic.svg',
                'short_desc'     => 'Lampu belajar & kerja minimalis dengan 3 mode suhu warna dan dimmer sentuh.',
                'description'    => 'Ciptakan suasana ruang kerja yang fokus dan nyaman dengan Lampu Meja LED Nordic Touch. Teknologi flicker-free ramah mata, kontrol sentuh responsif untuk memilih cahaya Warm, Natural, atau Daylight, serta lengan fleksibel berlapis aluminium matte.',
                'is_featured'    => 1,
            ],
            [
                'category_slug'  => 'perlengkapan-rumah',
                'name'           => 'Coffee Maker Pour-Over Glass Set',
                'slug'           => 'coffee-maker-pourover-set',
                'price'          => 315000,
                'original_price' => null,
                'stock'          => 16,
                'rating'         => '4.8',
                'badge'          => 'Pilihan Editor',
                'image'          => 'assets/images/products/coffee-pourover.svg',
                'short_desc'     => 'Set seduh kopi manual kaca borosilikat 600ml lengkap dengan dripper V60 dan filter.',
                'description'    => 'Hadirkan pengalaman kedai kopi di rumah bersama Coffee Maker Pour-Over Glass Set. Terbuat dari kaca borosilikat tahan panas tinggi hingga 150°C dengan pegangan ergonomis dan takaran presisi untuk ekstraksi aroma kopi specialty terbaik.',
                'is_featured'    => 0,
            ],
            [
                'category_slug'  => 'olahraga-gaya-hidup',
                'name'           => 'Matras Yoga EcoGrip Anti-Slip 8mm',
                'slug'           => 'matras-yoga-ecogrip-8mm',
                'price'          => 279000,
                'original_price' => 350000,
                'stock'          => 31,
                'rating'         => '4.9',
                'badge'          => 'Diskon',
                'image'          => 'assets/images/products/matras-yoga.svg',
                'short_desc'     => 'Matras olahraga bahan TPE ramah lingkungan, empuk 8mm, dan permukaan anti-selip ganda.',
                'description'    => 'Matras Yoga EcoGrip Anti-Slip 8mm memberikan perlindungan sendi maksimal saat yoga, pilates, maupun workout di rumah. Material TPE bebas racun, mudah dibersihkan, ringan dibawa, dan sudah termasuk tali pengikat praktis.',
                'is_featured'    => 1,
            ],
            [
                'category_slug'  => 'olahraga-gaya-hidup',
                'name'           => 'Botol Minum Insulated Steel 750ml',
                'slug'           => 'botol-insulated-steel-750ml',
                'price'          => 169000,
                'original_price' => 210000,
                'stock'          => 54,
                'rating'         => '4.7',
                'badge'          => 'Eco Friendly',
                'image'          => 'assets/images/products/botol-steel.svg',
                'short_desc'     => 'Tumbler stainless steel vacuum insulated menjaga minuman dingin 24 jam dan panas 12 jam.',
                'description'    => 'Tetap terhidrasi kapan saja dengan Botol Minum Insulated Steel 750ml. Dinding ganda berbahan stainless steel food-grade 304 bebas BPA dengan tutup anti-bocor dan lapisan powder-coating tahan gores untuk aktivitas olahraga maupun kerja.',
                'is_featured'    => 0,
            ],
        ];

        $productTable = $this->db->table('products');

        foreach ($products as $product) {
            $categoryId = $categoryIds[$product['category_slug']];
            $existing   = $productTable->where('slug', $product['slug'])->get()->getRowArray();

            $row = [
                'category_id'    => $categoryId,
                'name'           => $product['name'],
                'slug'           => $product['slug'],
                'price'          => $product['price'],
                'original_price' => $product['original_price'],
                'stock'          => $product['stock'],
                'rating'         => $product['rating'],
                'badge'          => $product['badge'],
                'image'          => $product['image'],
                'short_desc'     => $product['short_desc'],
                'description'    => $product['description'],
                'is_featured'    => $product['is_featured'],
                'updated_at'     => $now,
            ];

            if ($existing) {
                $productTable->where('id', $existing['id'])->update($row);
            } else {
                $row['created_at'] = $now;
                $productTable->insert($row);
            }
        }
    }
}
