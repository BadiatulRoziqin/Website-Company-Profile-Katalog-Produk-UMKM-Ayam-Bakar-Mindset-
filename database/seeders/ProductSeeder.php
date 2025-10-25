<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\UmkmProfile;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $umkm = UmkmProfile::first();
        
        if (!$umkm) {
            return;
        }

        $products = [
            [
                'name' => 'Es Campur Segar',
                'description' => 'Es campur segar dengan berbagai topping pilihan seperti kelapa muda, cincau, kolang-kaling, dan sirup manis yang menyegarkan. Cocok untuk cuaca panas dan sebagai penutup makan.',
                'price' => 12000,
                'image' => 'products/ES-CAMPUR.jpg',
                'is_active' => true,
                'is_featured' => true,
                'category' => 'Minuman',
                'sort_order' => 1,
            ],
            [
                'name' => 'Es Kacang Merah',
                'description' => 'Es kacang merah dengan santan kelapa dan gula merah yang nikmat. Kacang merah yang empuk dipadukan dengan es serut dan topping pelengkap yang menggugah selera.',
                'price' => 10000, 
                'image' => 'products/ES-KACANG-MERAH-2.jpg',
                'is_active' => true,
                'is_featured' => false,
                'category' => 'Minuman',
                'sort_order' => 2,
            ],
            [
                'name' => 'Es Teh Manis',
                'description' => 'Es teh manis segar yang dibuat dari teh pilihan berkualitas dengan takaran gula yang pas. Minuman klasik yang cocok diminum kapan saja dan di mana saja.',
                'price' => 5000,
                'image' => 'products/ES-TEH-MANIS.jpg',
                'is_active' => true,
                'is_featured' => false,
                'category' => 'Minuman',
                'sort_order' => 3,
            ],
            [
                'name' => 'Jus Alpukat Segar',
                'description' => 'Jus alpukat segar yang creamy dan kaya nutrisi. Dibuat dari alpukat pilihan yang matang sempurna dengan tambahan susu dan madu untuk rasa yang lebih nikmat.',
                'price' => 15000,
                'image' => 'products/JUS-ALPUKAT.jpg',
                'is_active' => true,
                'is_featured' => true,
                'category' => 'Minuman',
                'sort_order' => 4,
            ],
            [
                'name' => 'Nasi Ayam Bakar Bumbu Kacang',
                'description' => 'Nasi hangat dengan ayam bakar bumbu kacang yang gurih dan pedas. Dipadukan dengan lalapan segar dan sambal terasi yang menambah cita rasa autentik Indonesia.',
                'price' => 25000,
                'image' => 'products/NASI-AYAM-BAKAR-BUMBU-KACANG.jpg',
                'is_active' => true,
                'is_featured' => true,
                'category' => 'Makanan',
                'sort_order' => 5,
            ],
            [
                'name' => 'Nasi Ayam Bakar Geprek',
                'description' => 'Nasi dengan ayam bakar geprek yang pedas dan gurih. Ayam yang dibakar sempurna kemudian digeprek dengan sambal rawit yang bikin nagih dan lalapan segar.',
                'price' => 22000,
                'image' => 'products/NASI-AYAM-BAKAR-GEPREK-1.jpg',
                'is_active' => true,
                'is_featured' => false,
                'category' => 'Makanan',
                'sort_order' => 6,
            ],
            [
                'name' => 'Nasi Ayam Bakar Kremes',
                'description' => 'Nasi dengan ayam bakar kremes yang renyah di luar dan juicy di dalam. Dilengkapi dengan kremesan yang gurih dan sambal khas yang pedas manis.',
                'price' => 24000,
                'image' => 'products/NASI-AYAM-BAKAR-KREMES.jpg',
                'is_active' => true,
                'is_featured' => true,
                'category' => 'Makanan',
                'sort_order' => 7,
            ],
            [
                'name' => 'Nasi Ayam Goreng',
                'description' => 'Nasi hangat dengan ayam goreng yang crispy dan bumbu meresap sempurna. Digoreng dengan teknik khusus hingga kulit ayam golden dan dagingnya tetap tender.',
                'price' => 20000,
                'image' => 'products/NASI-AYAM-GORENG.jpg',
                'is_active' => true,
                'is_featured' => false,
                'category' => 'Makanan',
                'sort_order' => 8,
            ],
            [
                'name' => 'Nasi Ikan Bakar',
                'description' => 'Nasi dengan ikan bakar segar yang dipanggang dengan bumbu rempah pilihan. Ikan yang masih segar dibakar hingga matang sempurna dengan aroma bumbu yang harum.',
                'price' => 23000,
                'image' => 'products/NASI-IKAN-BAKAR.jpg',
                'is_active' => true,
                'is_featured' => false,
                'category' => 'Makanan',
                'sort_order' => 9,
            ],
            [
                'name' => 'Paket Hemat: Nasi Ayam Bakar + Es Teh Manis',
                'description' => 'Paket hemat lengkap berisi nasi ayam bakar yang gurih dan es teh manis segar. Pilihan tepat untuk makan siang yang mengenyangkan dengan harga terjangkau.',
                'price' => 28000,
                'image' => 'products/PAKET-1-NASI-AYAM-BAKAR-ES-TEH-MANIS.jpg',
                'is_active' => true,
                'is_featured' => true,
                'category' => 'Paket',
                'sort_order' => 10,
            ],
        ];

        foreach ($products as $productData) {
            Product::create([
                'umkm_id' => $umkm->id,
                'name' => $productData['name'],
                'description' => $productData['description'],
                'price' => $productData['price'],
                'image' => $productData['image'],
                'is_active' => $productData['is_active'],
                'sort_order' => $productData['sort_order'],
            ]);
        }
    }
}
