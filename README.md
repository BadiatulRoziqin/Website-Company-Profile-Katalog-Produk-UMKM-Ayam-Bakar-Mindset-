# 📖 Website Company Profile & Katalog Produk UMKM

## 📌 Deskripsi Proyek
Website ini dibuat untuk membantu UMKM dalam mendigitalisasi usaha mereka.  
Fitur utama:  
- Menampilkan profil UMKM (landing page).  
- Menampilkan katalog produk/menu.  
- Menampilkan galeri dan testimoni pelanggan.  
- Fitur order cepat via WhatsApp.  
- Dashboard Admin untuk kelola profil, produk, galeri, testimoni, serta melihat statistik sederhana.  

Dibangun menggunakan:  
- **Backend**: Laravel 12 (PHP 8.2+)  
- **Frontend**: Blade + TailwindCSS (via Vite)  
- **Database**: MySQL  
- **Integrasi**: WhatsApp API (untuk order), Email (opsional, untuk notifikasi)  

---

## 👥 Roles & Hak Akses
### 1. Admin / Owner UMKM
- Login & register.  
- Kelola profil UMKM.  
- CRUD produk/menu.  
- CRUD galeri.  
- CRUD testimoni.  
- Lihat statistik sederhana (produk populer, jumlah pengunjung).  

### 2. Pengunjung (Guest)
- Lihat landing page (profil UMKM).  
- Lihat katalog produk.  
- Lihat galeri & testimoni.  
- Order produk via WhatsApp.  

---

## 🧩 Fitur Utama
1. **Authentication**
   - Login / Register (khusus Admin).  
   - Reset password via email.  

2. **Landing Page (Guest)**
   - Hero section (nama usaha + deskripsi singkat).  
   - Tentang Kami (sejarah singkat, visi-misi).  
   - Produk Kami (grid produk dengan foto, harga, deskripsi).  
   - Testimoni Pelanggan.  
   - Galeri.  
   - Kontak & Lokasi (Google Maps + tombol WA).  

3. **Katalog Produk**
   - Grid produk.  
   - Detail produk (foto, deskripsi, harga, tombol order via WhatsApp).  
   - Fitur keranjang sederhana → generate pesan WA.  

4. **Dashboard Admin**
   - CRUD Profil UMKM.  
   - CRUD Produk.  
   - CRUD Galeri.  
   - CRUD Testimoni.  
   - Statistik sederhana (produk populer, jumlah pengunjung).  

---

## 🗂 Struktur Database
- **users** → data login admin.  
- **umkm_profiles** → data profil UMKM.  
- **products** → data produk/menu.  
- **galleries** → data galeri foto.  
- **testimonials** → data testimoni pelanggan.  
- **product_views** (opsional) → tracking popularitas produk.  

---

## 🚀 Cara Install & Jalankan
1. Clone repositori:  
   ```bash
   git clone https://github.com/nama-user/umkm-profile.git
   cd umkm-profile
   ```

2. Install dependency PHP:  
   ```bash
   composer install
   ```

3. Install dependency Node:  
   ```bash
   npm install
   npm run dev
   ```

4. Konfigurasi `.env`:  
   - Database: MySQL  
   - Mail: untuk reset password  
   - WhatsApp API: opsional untuk order  

5. Migrasi database:  
   ```bash
   php artisan migrate --seed
   ```

6. Jalankan server:  
   ```bash
   php artisan serve
   ```

7. Akses website di:  
   ```
   http://127.0.0.1:8000
   ```

---

## 📊 Statistik (Opsional)
- Produk terpopuler berdasarkan view.  
- Jumlah pengunjung.  
- Jumlah produk.  

---

## 📌 Catatan
- Sistem ini dibuat untuk UMKM skala kecil hingga menengah.  
- Integrasi pembayaran tidak langsung, melainkan melalui WhatsApp (QRIS / transfer manual).  
- Bisa dikembangkan lebih lanjut menjadi e-commerce penuh.  
