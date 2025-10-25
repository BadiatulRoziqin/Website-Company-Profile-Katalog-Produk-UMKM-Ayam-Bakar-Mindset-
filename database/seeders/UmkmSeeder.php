<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UmkmProfile;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Hash;

class UmkmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $user = User::create([
            'name' => 'Admin UMKM',
            'email' => 'admin@umkm.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create UMKM Profile
        $umkm = UmkmProfile::create([
            'user_id' => $user->id,
            'name' => 'Ayam Bakar Mindset',
            'description' => 'Warung ayam bakar spesialis dengan cita rasa khas dan bumbu rahasia yang telah teruji. Menyajikan ayam bakar berkualitas dengan api arang untuk memberikan aroma dan rasa yang otentik.',
            'address' => 'Lorong Pasundan, Lawang Kidul, Kec. Ilir Tim. II, Kota Palembang, Sumatera Selatan 30111',
            'phone' => '0896-3379-8626',
            'whatsapp' => '6289633798626',
            'email' => 'info@ayambakarmindset.com',
            'vision' => 'Menjadi warung ayam bakar terdepan dengan cita rasa khas yang memanjakan lidah dan memberikan pengalaman kuliner terbaik.',
            'mission' => 'Menyajikan ayam bakar berkualitas tinggi dengan bumbu rahasia, menggunakan bahan-bahan segar dan teknik membakar yang sempurna untuk kepuasan pelanggan.',
            'history' => 'Ayam Bakar Mindset dimulai dari kecintaan akan kuliner ayam bakar tradisional. Dengan resep turun temurun dan inovasi teknik membakar, kami berkomitmen memberikan pengalaman kuliner ayam bakar terbaik di Palembang.',
            'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.269762940142!2d104.73667311432632!3d-2.9879853977276943!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e3b76175f0b3db9%3A0x4c7c6f8b5c2b1a9d!2sLorong%20Pasundan%2C%20Lawang%20Kidul%2C%20Kec.%20Ilir%20Tim.%20II%2C%20Kota%20Palembang%2C%20Sumatera%20Selatan!5e0!3m2!1sid!2sid!4v1703123456789!5m2!1sid!2sid',
        ]);

        // Create Products
        $products = [
            [
                'name' => 'Nasi Ayam Bakar Bumbu Kacang',
                'description' => 'Ayam bakar dengan bumbu kacang khas yang gurih dan pedas, disajikan dengan nasi putih hangat dan lalapan segar.',
                'price' => 25000,
                'image' => 'products/NASI-AYAM-BAKAR-BUMBU-KACANG.jpg',
                'is_featured' => true,
            ],
            [
                'name' => 'Nasi Ayam Bakar Geprek',
                'description' => 'Ayam bakar geprek dengan sambal pedas yang menggigit, cocok untuk pecinta makanan pedas.',
                'price' => 27000,
                'image' => 'products/NASI-AYAM-BAKAR-GEPREK-1.jpg',
                'is_featured' => true,
            ],
            [
                'name' => 'Nasi Ayam Bakar Kremes',
                'description' => 'Ayam bakar dengan kremes renyah di atasnya, memberikan tekstur yang unik dan rasa yang tak terlupakan.',
                'price' => 26000,
                'image' => 'products/NASI-AYAM-BAKAR-KREMES.jpg',
                'is_featured' => true,
            ],
            [
                'name' => 'Nasi Ayam Goreng',
                'description' => 'Ayam goreng crispy dengan bumbu rempah pilihan, alternatif bagi yang suka ayam goreng.',
                'price' => 24000,
                'image' => 'products/NASI-AYAM-GORENG.jpg',
            ],
            [
                'name' => 'Nasi Ikan Bakar',
                'description' => 'Ikan bakar fresh dengan bumbu marinasi khas, pilihan menu seafood yang lezat.',
                'price' => 28000,
                'image' => 'products/NASI-IKAN-BAKAR.jpg',
            ],
            [
                'name' => 'Paket 1 - Nasi Ayam Bakar + Es Teh Manis',
                'description' => 'Paket hemat berisi nasi ayam bakar signature dengan es teh manis segar.',
                'price' => 30000,
                'image' => 'products/PAKET-1-NASI-AYAM-BAKAR-ES-TEH-MANIS.jpg',
                'is_featured' => true,
            ],
            [
                'name' => 'Es Teh Manis',
                'description' => 'Minuman teh manis dingin yang menyegarkan, cocok untuk cuaca panas Palembang.',
                'price' => 5000,
                'image' => 'products/ES-TEH-MANIS.jpg',
            ],
            [
                'name' => 'Es Campur',
                'description' => 'Es campur segar dengan berbagai topping tradisional yang manis dan menyegarkan.',
                'price' => 12000,
                'image' => 'products/ES-CAMPUR.jpg',
            ],
            [
                'name' => 'Es Kacang Merah',
                'description' => 'Es kacang merah manis dengan susu kental manis dan es serut, dessert favorit keluarga.',
                'price' => 10000,
                'image' => 'products/ES-KACANG-MERAH-2.jpg',
            ],
            [
                'name' => 'Jus Alpukat',
                'description' => 'Jus alpukat creamy dengan susu kental manis, minuman sehat dan bergizi.',
                'price' => 15000,
                'image' => 'products/JUS-ALPUKAT.jpg',
            ],
        ];

        foreach ($products as $index => $productData) {
            Product::create([
                'umkm_id' => $umkm->id,
                'name' => $productData['name'],
                'description' => $productData['description'],
                'price' => $productData['price'],
                'image' => $productData['image'],
                'is_active' => true,
                'is_featured' => $productData['is_featured'] ?? false,
                'sort_order' => $index + 1,
            ]);
        }


        // Create Testimonials
        $testimonials = [
            [
                'customer_name' => 'Andi Pratama',
                'message' => 'Ayam bakarnya enak banget! Bumbu kacangnya mantap dan ayamnya empuk. Harga juga terjangkau.',
                'rating' => 5,
                'is_featured' => true,
            ],
            [
                'customer_name' => 'Siti Nurhaliza',
                'message' => 'Ayam bakar gepreknya juara! Pedasnya pas dan dagingnya empuk. Pasti balik lagi.',
                'rating' => 5,
                'is_featured' => true,
            ],
            [
                'customer_name' => 'Budi Santoso',
                'message' => 'Warung langganan keluarga. Pelayanannya ramah dan ayam bakarnya selalu fresh.',
                'rating' => 4,
                'is_featured' => false,
            ],
            [
                'customer_name' => 'Maya Sari',
                'message' => 'Ayam bakar kremes nya mantap! Kremes nya crispy dan bumbu meresap sempurna. Recommended!',
                'rating' => 5,
                'is_featured' => true,
            ],
            [
                'customer_name' => 'Dedi Rahman',
                'message' => 'Paket 1 nya worth it banget! Ayam bakar + es teh manis cuma 30rb. Kenyang dan puas.',
                'rating' => 5,
                'is_featured' => true,
            ],
            [
                'customer_name' => 'Rina Wati',
                'message' => 'Ikan bakarnya juga enak lho! Alternatif selain ayam. Bumbu marinasi nya meresap.',
                'rating' => 4,
                'is_featured' => false,
            ],
        ];

        foreach ($testimonials as $index => $testimonial) {
            Testimonial::create([
                'umkm_id' => $umkm->id,
                'customer_name' => $testimonial['customer_name'],
                'message' => $testimonial['message'],
                'rating' => $testimonial['rating'],
                'is_featured' => $testimonial['is_featured'],
                'sort_order' => $index + 1,
            ]);
        }
    }
}
