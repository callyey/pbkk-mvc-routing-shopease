# PBKK — MVC dan Routing CodeIgniter 4: Landing Page E-Commerce ShopEase

Repositori ini berisi implementasi tugas **MVC dan Routing pada CodeIgniter 4** ([materi referensi](https://fajarbaskoro.blogspot.com/2021/05/mvc-dan-routing-ci.html)) berupa **Landing Page Aplikasi E-Commerce / Toko Online ShopEase** sesuai deskripsi *Product Requirement Document (PRD)* studi kasus dan lembar praktikum **CodeIgniter 4 ShopEase**.

Aplikasi dibangun menggunakan **CodeIgniter 4 (`v4.4.8`)** (kompatibel dengan PHP `7.4`–`8.3`) dan **Bootstrap 5.3** dengan pemisahan **Routing**, **Controller**, **Model**, dan **View** yang rapi dan responsif.

---

## Tangkapan Layar

### 1. Halaman Utama / Landing Page (`/`)
![Beranda ShopEase](./docs/screenshots/shopease-beranda.png)

### 2. Katalog Produk (`/products`)
![Katalog Produk ShopEase](./docs/screenshots/shopease-produk.png)

### 3. Detail Produk dengan Parameter Rute Dinamis (`/products/(:segment)`)
![Detail Produk ShopEase](./docs/screenshots/shopease-detail-produk.png)

### 4. Halaman Tentang Kami (`/about`)
![Halaman About ShopEase](./docs/screenshots/shopease-about.png)

### 5. Halaman Kontak & Form Hubungi Kami (`/contact`)
![Halaman Contact ShopEase](./docs/screenshots/shopease-contact.png)

---

## Fitur & Kesesuaian dengan Tugas Praktikum + PRD ShopEase

1. **Modifikasi Routing (`app/Config/Routes.php`)**
   - Menerapkan rute statis, rute bernama (*named routes*), rute parameter dinamis `(:segment)`, dan rute `POST` dengan perlindungan CSRF global.
2. **Modifikasi Controller (`HomeController` & `ProductController`)**
   - `HomeController`: mengelola halaman utama (`index`), halaman tentang (`about`), serta halaman & pengiriman formulir kontak (`contact`, `sendContact`) lengkap dengan validasi input dan pesan notifikasi (*flashdata*).
   - `ProductController`: mengelola halaman katalog produk dengan pencarian & pengurutan (`index`), penyaringan kategori berdasarkan slug URL (`category`), serta detail produk dengan produk terkait dan penanganan `404 Not Found` (`detail`).
3. **Modifikasi View (`app/Views/frontend/`)**
   - Menggunakan tata letak modular (`layouts/main.php`) berbasis **Bootstrap 5.3** dan **Font Awesome 6**.
   - **Beranda (`home.php`)**: Hero section *ShopEase*, keunggulan platform, kategori populer, produk unggulan dengan ilustrasi SVG kustom, alur belanja 6 langkah sesuai PRD, testimoni pelanggan, dan ajakan aksi (*CTA*).
   - **Katalog & Detail Produk (`products.php`, `product_detail.php`)**: Pencarian kata kunci, filter kategori, pengurutan harga, tampilan diskon, rating, stok, serta informasi alur pemesanan.
   - **Tentang Kami (`about.php`)**: Deskripsi *ShopEase*, visi & tujuan, 3 peran aktor PRD (*Customer*, *Admin*, *Operator*), alur proses bisnis 6 tahap, serta penjelasan arsitektur MVC CodeIgniter 4.
   - **Kontak (`contact.php`)**: Alamat & jam operasional toko, akordeon FAQ, serta formulir Hubungi Kami dengan validasi CI4 dan penyimpanan ke database.
4. **Lapisan Model & Database (MVC Lengkap)**
   - Menggunakan `CategoryModel`, `ProductModel`, dan `ContactMessageModel` beserta migrasi (`2026-01-01-000001_CreateShopEaseTables.php`) dan seeder (`DatabaseSeeder.php`) yang mendukung **SQLite3** (default siap jalan) maupun **MySQL/MariaDB** (`database.sql` — `db_shopease`).

---

## Daftar Rute (`app/Config/Routes.php`)

| Metode | URL | Nama Rute | Controller & Method | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | `HomeController::index` | Landing page utama ShopEase |
| `GET` | `/about` | `about` | `HomeController::about` | Profil toko, peran PRD, alur belanja, & arsitektur MVC |
| `GET` | `/contact` | `contact` | `HomeController::contact` | Informasi toko, FAQ, & formulir hubungi kami |
| `POST` | `/contact` | `contact.send` | `HomeController::sendContact` | Validasi & simpan pesan kontak (dilindungi CSRF) |
| `GET` | `/products` | `products.index` | `ProductController::index` | Katalog produk dengan pencarian (`?q=`) & pengurutan (`?sort=`) |
| `GET` | `/categories/(:segment)` | `products.category` | `ProductController::category/$1` | Filter katalog produk berdasarkan slug kategori |
| `GET` | `/products/(:segment)` | `products.detail` | `ProductController::detail/$1` | Halaman detail produk & produk terkait |

---

## Struktur Direktori Utama

```text
pbkk-mvc-routing-shopease/
├── app/
│   ├── Config/
│   │   ├── App.php              # Konfigurasi baseURL otomatis & zona waktu Asia/Jakarta
│   │   ├── Database.php         # Default SQLite3 siap pakai (mendukung override MySQLi via .env)
│   │   ├── Filters.php          # Aktivasi filter CSRF global
│   │   └── Routes.php           # Definisi seluruh rute MVC ShopEase
│   ├── Controllers/
│   │   ├── HomeController.php   # Handler halaman Home, About, dan Contact
│   │   └── ProductController.php# Handler halaman Katalog, Kategori, dan Detail Produk
│   ├── Database/
│   │   ├── Migrations/          # Migrasi tabel categories, products, contact_messages
│   │   └── Seeds/               # DatabaseSeeder (4 kategori & 8 produk ShopEase)
│   ├── Helpers/
│   │   └── shopease_helper.php  # Helper format_rupiah() & discount_percent()
│   ├── Models/
│   │   ├── CategoryModel.php
│   │   ├── ProductModel.php
│   │   └── ContactMessageModel.php
│   └── Views/frontend/
│       ├── layouts/main.php     # Layout utama Bootstrap 5 (navbar, alerts, footer)
│       ├── home.php             # Landing page ShopEase
│       ├── products.php         # Katalog produk & filter
│       ├── product_detail.php   # Detail produk
│       ├── about.php            # Halaman About
│       └── contact.php          # Halaman Contact
├── docs/screenshots/            # Hasil tangkapan layar aplikasi
├── public/
│   └── assets/
│       ├── css/shopease.css     # Gaya kustom ShopEase
│       └── images/products/     # 8 ilustrasi SVG produk ShopEase
├── database.sql                 # Skema & data awal MySQL/MariaDB (db_shopease)
├── .env.example                 # Contoh konfigurasi lingkungan (SQLite3 & MySQLi)
└── run-app.ps1                  # Skrip peluncur cepat untuk Windows / XAMPP
```

---

## Struktur Database

1. **`categories`** — `id`, `name`, `slug`, `icon`, `description`, `created_at`, `updated_at` (4 kategori: *Elektronik & Gadget*, *Fashion Modern*, *Perlengkapan Rumah*, *Olahraga & Gaya Hidup*).
2. **`products`** — `id`, `category_id` (FK -> `categories`), `name`, `slug`, `price`, `original_price`, `stock`, `rating`, `badge`, `image`, `short_desc`, `description`, `is_featured`, `created_at`, `updated_at` (8 produk, 6 unggulan).
3. **`contact_messages`** — `id`, `name`, `email`, `subject`, `message`, `created_at` (menyimpan pesan dari formulir `/contact`).

---

## Cara Menjalankan

Paket inti CodeIgniter `4.4.8` sudah disertakan di folder `system/` dan aplikasi menggunakan **SQLite3** secara default agar langsung berjalan tanpa setup MySQL terlebih dahulu.

### Opsi A — Menggunakan Skrip Cepat (Windows / XAMPP)
```powershell
.\run-app.ps1
```
Secara otomatis menyiapkan database SQLite (migrasi + seeder) dan menjalankan aplikasi di `http://127.0.0.1:8084`.

### Opsi B — Manual via CLI PHP
```bash
php -d extension=intl -d extension=sqlite3 -d extension=gd spark migrate
php -d extension=intl -d extension=sqlite3 -d extension=gd spark db:seed DatabaseSeeder
php -d extension=intl -d extension=sqlite3 -d extension=gd -S 127.0.0.1:8084 -t public system/Commands/Server/rewrite.php
```
Lalu buka `http://127.0.0.1:8084` di browser.

### Opsi C — Menggunakan MySQL / MariaDB (XAMPP)
1. Buat database `db_shopease` melalui phpMyAdmin lalu impor file `database.sql`.
2. Salin `.env.example` menjadi `.env`, kemudian aktifkan pengaturan `database.default.*` untuk driver `MySQLi`.
3. Jalankan server lokal atau akses folder `public/` melalui Apache XAMPP.
