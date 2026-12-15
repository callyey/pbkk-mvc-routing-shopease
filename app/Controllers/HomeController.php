<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ContactMessageModel;
use App\Models\ProductModel;
use CodeIgniter\HTTP\RedirectResponse;

class HomeController extends BaseController
{
    /**
     * Halaman utama / landing page ShopEase.
     */
    public function index(): string
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        $categories       = $categoryModel->getCategoriesWithCount();
        $featuredProducts = $productModel->getFeatured(6);
        $totalProducts    = $productModel->countAllResults();

        $data = [
            'title'            => 'ShopEase Online Store',
            'metaDescription'  => 'ShopEase — Belanja online mudah, aman, dan nyaman. Temukan produk elektronik, fashion, rumah tangga, dan olahraga berkualitas.',
            'activeNav'        => 'home',
            'categories'       => $categories,
            'footerCategories' => $categories,
            'featuredProducts' => $featuredProducts,
            'totalProducts'    => $totalProducts,
            'pillars'          => [
                [
                    'icon'  => 'fa-bolt',
                    'color' => 'indigo',
                    'title' => 'Belanja Mudah',
                    'desc'  => 'Katalog terstruktur dengan pencarian cepat, filter kategori, dan navigasi responsif di semua perangkat.',
                ],
                [
                    'icon'  => 'fa-shield-halved',
                    'color' => 'emerald',
                    'title' => 'Pembayaran Aman',
                    'desc'  => 'Transaksi terlindungi melalui konfirmasi bukti pembayaran terverifikasi langsung oleh tim admin.',
                ],
                [
                    'icon'  => 'fa-truck-fast',
                    'color' => 'sky',
                    'title' => 'Pengiriman Terpantau',
                    'desc'  => 'Status pesanan diperbarui secara real-time dari proses verifikasi, pengemasan, hingga diterima pelanggan.',
                ],
                [
                    'icon'  => 'fa-headset',
                    'color' => 'amber',
                    'title' => 'Dukungan 24/7',
                    'desc'  => 'Tim layanan pelanggan siap membantu pertanyaan produk, pesanan, hingga purna jual setiap hari.',
                ],
            ],
            'shoppingFlow'     => $this->getShoppingFlow(),
            'testimonials'     => [
                [
                    'name'    => 'Nadia Pramesti',
                    'role'    => 'Mahasiswa Teknik Informatika',
                    'rating'  => 5,
                    'quote'   => 'Tampilan ShopEase rapi banget dan mudah dipahami. Cari headphone ANC langsung ketemu spesifikasi lengkap dan harga promonya jelas.',
                    'product' => 'ShopEase Audio Pro ANC Headphones',
                ],
                [
                    'name'    => 'Rizky Pratama',
                    'role'    => 'UI/UX Designer',
                    'rating'  => 5,
                    'quote'   => 'Alur pemesanannya transparan dari pilih produk sampai pesanan selesai. Lampu meja Nordic-nya datang cepat dan kualitasnya mantap!',
                    'product' => 'Lampu Meja LED Nordic Touch',
                ],
                [
                    'name'    => 'Dinda Kusuma',
                    'role'    => 'Fitness Enthusiast',
                    'rating'  => 5,
                    'quote'   => 'Matras yoga dan sneakers-nya sesuai deskripsi, bahan nyaman dipakai latihan harian. Pengiriman sangat terpantau dan CS responsif.',
                    'product' => 'Matras Yoga EcoGrip Anti-Slip 8mm',
                ],
            ],
        ];

        return view('frontend/home', $data);
    }

    /**
     * Halaman Tentang ShopEase (PRD, peran pengguna, proses bisnis, dan arsitektur MVC CI4).
     */
    public function about(): string
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();
        $categories    = $categoryModel->getCategoriesWithCount();

        $data = [
            'title'            => 'Tentang ShopEase',
            'metaDescription'  => 'Pelajari visi, tujuan, peran aktor, alur bisnis, dan arsitektur MVC CodeIgniter 4 aplikasi e-commerce ShopEase.',
            'activeNav'        => 'about',
            'footerCategories' => $categories,
            'totalCategories'  => count($categories),
            'totalProducts'    => $productModel->countAllResults(),
            'goals'            => [
                'Menyediakan platform toko online yang ringan, intuitif, dan mudah diakses pelanggan dari berbagai perangkat.',
                'Memisahkan struktur kode secara bersih menggunakan pola arsitektur Model-View-Controller (MVC) pada CodeIgniter 4.',
                'Menyajikan proses transaksi e-commerce yang terukur dari eksplorasi katalog, checkout, verifikasi pembayaran, hingga pengiriman.',
                'Mendukung kolaborasi peran Customer, Admin, dan Operator dalam satu ekosistem aplikasi web terpadu.',
            ],
            'roles'            => [
                [
                    'name'         => 'Customer (Pelanggan)',
                    'badge'        => 'Pembeli',
                    'icon'         => 'fa-user-bag',
                    'fallbackIcon' => 'fa-bag-shopping',
                    'accent'       => 'indigo',
                    'summary'      => 'Pengguna akhir yang menjelajahi katalog, membandingkan produk, dan melakukan pemesanan online.',
                    'capabilities' => [
                        'Menjelajahi halaman landing page, kategori, dan detail produk.',
                        'Mencari dan menyaring produk berdasarkan kategori maupun harga.',
                        'Menambahkan produk ke keranjang, melakukan checkout, dan mengunggah bukti pembayaran.',
                        'Memantau status pesanan hingga selesai dan menghubungi layanan pelanggan.',
                    ],
                ],
                [
                    'name'         => 'Admin (Administrator)',
                    'badge'        => 'Pengelola Sistem',
                    'icon'         => 'fa-user-shield',
                    'fallbackIcon' => 'fa-user-shield',
                    'accent'       => 'emerald',
                    'summary'      => 'Pengelola utama yang mengontrol data master produk, kategori, pengguna, serta laporan transaksi.',
                    'capabilities' => [
                        'Mengelola CRUD katalog produk, stok barang, harga promo, dan kategori.',
                        'Memverifikasi pembayaran masuk dari pelanggan secara akurat.',
                        'Mengelola hak akses akun operator serta memantau pesan kontak pelanggan.',
                        'Melihat ringkasan performa penjualan dan laporan transaksi toko.',
                    ],
                ],
                [
                    'name'         => 'Operator (Tim Operasional)',
                    'badge'        => 'Pemrosesan Order',
                    'icon'         => 'fa-boxes-packing',
                    'fallbackIcon' => 'fa-boxes-packing',
                    'accent'       => 'sky',
                    'summary'      => 'Staf operasional yang menangani pemrosesan pesanan terverifikasi, pengemasan, dan pengiriman.',
                    'capabilities' => [
                        'Menerima daftar pesanan yang pembayarannya telah diverifikasi.',
                        'Menyiapkan barang, melakukan pengemasan, dan memperbarui status pengiriman.',
                        'Memastikan nomor resi dan pembaruan status tercatat rapi pada sistem.',
                        'Menandai pesanan sebagai selesai setelah diterima pelanggan.',
                    ],
                ],
            ],
            'shoppingFlow'     => $this->getShoppingFlow(),
            'mvcLayers'        => [
                [
                    'layer' => 'Routing',
                    'file'  => 'app/Config/Routes.php',
                    'icon'  => 'fa-route',
                    'desc'  => 'Memetakan URL bersih seperti /, /products, /products/(:segment), /categories/(:segment), /about, dan /contact ke method controller yang tepat.',
                ],
                [
                    'layer' => 'Controller',
                    'file'  => 'HomeController & ProductController',
                    'icon'  => 'fa-gears',
                    'desc'  => 'Menerima HTTP request, memvalidasi input formulir dan query filter, mengambil data dari Model, lalu mengirimkannya ke View.',
                ],
                [
                    'layer' => 'Model',
                    'file'  => 'CategoryModel, ProductModel, ContactMessageModel',
                    'icon'  => 'fa-database',
                    'desc'  => 'Mengelola query terstruktur ke database SQLite3/MySQL untuk tabel categories, products, dan contact_messages secara aman.',
                ],
                [
                    'layer' => 'View',
                    'file'  => 'app/Views/frontend/*',
                    'icon'  => 'fa-window-maximize',
                    'desc'  => 'Menampilkan antarmuka modern Bootstrap 5 yang terorganisir melalui layout master, escaping output esc(), dan proteksi csrf_field().',
                ],
            ],
        ];

        return view('frontend/about', $data);
    }

    /**
     * Halaman Kontak ShopEase.
     */
    public function contact(): string
    {
        $categoryModel = new CategoryModel();
        $categories    = $categoryModel->getCategoriesWithCount();

        $data = [
            'title'            => 'Hubungi ShopEase',
            'metaDescription'  => 'Hubungi tim dukungan pelanggan ShopEase untuk informasi produk, pesanan, maupun kerja sama.',
            'activeNav'        => 'contact',
            'footerCategories' => $categories,
            'contactInfo'      => [
                'address' => 'Jl. Raya ITS Sukolilo No. 88, Surabaya, Jawa Timur 60111',
                'email'   => 'support@shopease.id',
                'phone'   => '+62 31 5920 8844',
                'hours'   => [
                    ['day' => 'Senin – Jumat', 'time' => '08.00 – 21.00 WIB'],
                    ['day' => 'Sabtu', 'time' => '09.00 – 18.00 WIB'],
                    ['day' => 'Minggu & Libur', 'time' => '10.00 – 16.00 WIB (Layanan Chat)'],
                ],
            ],
            'faqs'             => [
                [
                    'q' => 'Bagaimana cara memesan produk di ShopEase?',
                    'a' => 'Pilih produk yang Anda inginkan di halaman katalog, periksa detail spesifikasi serta stok, lalu ikuti 6 tahapan belanja mulai dari keranjang, checkout, hingga konfirmasi pembayaran.',
                ],
                [
                    'q' => 'Apakah semua produk ShopEase bergaransi resmi?',
                    'a' => 'Ya, seluruh produk elektronik dan perlengkapan pilihan di ShopEase melewati kurasi kualitas dan dilengkapi garansi sesuai ketentuan masing-masing merek.',
                ],
                [
                    'q' => 'Berapa lama proses verifikasi pembayaran dan pengiriman?',
                    'a' => 'Verifikasi pembayaran diproses dalam 1–3 jam kerja. Setelah terverifikasi, tim Operator segera mengemas dan mengirimkan pesanan pada hari yang sama untuk order sebelum pukul 15.00 WIB.',
                ],
                [
                    'q' => 'Bagaimana jika saya ingin menanyakan ketersediaan stok atau kerja sama?',
                    'a' => 'Anda dapat mengirimkan pesan langsung melalui formulir kontak di halaman ini. Pesan Anda otomatis tersimpan di sistem dan dibalas ke alamat email yang dicantumkan.',
                ],
            ],
        ];

        return view('frontend/contact', $data);
    }

    /**
     * Memproses pengiriman formulir kontak dengan validasi dan proteksi CSRF.
     */
    public function sendContact(): RedirectResponse
    {
        $rules = [
            'name'    => 'required|min_length[3]|max_length[120]',
            'email'   => 'required|valid_email|max_length[150]',
            'subject' => 'required|min_length[3]|max_length[150]',
            'message' => 'required|min_length[10]|max_length[2000]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama minimal terdiri dari 3 karakter.',
                'max_length' => 'Nama maksimal 120 karakter.',
            ],
            'email' => [
                'required'    => 'Alamat email wajib diisi.',
                'valid_email' => 'Format alamat email tidak valid.',
                'max_length'  => 'Email maksimal 150 karakter.',
            ],
            'subject' => [
                'required'   => 'Subjek pesan wajib diisi.',
                'min_length' => 'Subjek minimal terdiri dari 3 karakter.',
                'max_length' => 'Subjek maksimal 150 karakter.',
            ],
            'message' => [
                'required'   => 'Isi pesan wajib diisi.',
                'min_length' => 'Pesan minimal terdiri dari 10 karakter agar kami dapat membantu dengan tepat.',
                'max_length' => 'Pesan maksimal 2000 karakter.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->to(base_url('contact'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $contactModel = new ContactMessageModel();
        $contactModel->insert([
            'name'    => trim((string) $this->request->getPost('name')),
            'email'   => trim((string) $this->request->getPost('email')),
            'subject' => trim((string) $this->request->getPost('subject')),
            'message' => trim((string) $this->request->getPost('message')),
        ]);

        return redirect()->to(base_url('contact'))
            ->with('success', 'Terima kasih! Pesan Anda telah berhasil dikirim. Tim ShopEase akan segera menghubungi Anda melalui email.');
    }

    /**
     * 6 langkah alur belanja e-commerce sesuai PRD ShopEase.
     *
     * @return list<array<string, string>>
     */
    private function getShoppingFlow(): array
    {
        return [
            [
                'step'  => '01',
                'icon'  => 'fa-magnifying-glass',
                'title' => 'Pilih Produk',
                'desc'  => 'Jelajahi katalog, bandingkan harga promo, dan cek detail spesifikasi produk.',
            ],
            [
                'step'  => '02',
                'icon'  => 'fa-cart-plus',
                'title' => 'Tambah ke Keranjang',
                'desc'  => 'Masukkan produk favorit beserta jumlah pesanan ke keranjang belanja Anda.',
            ],
            [
                'step'  => '03',
                'icon'  => 'fa-clipboard-check',
                'title' => 'Checkout',
                'desc'  => 'Konfirmasi alamat pengiriman, metode kirim, dan ringkasan total pembayaran.',
            ],
            [
                'step'  => '04',
                'icon'  => 'fa-receipt',
                'title' => 'Bayar & Upload Bukti',
                'desc'  => 'Lakukan pembayaran dan unggah bukti transaksi secara cepat dan aman.',
            ],
            [
                'step'  => '05',
                'icon'  => 'fa-truck-ramp-box',
                'title' => 'Verifikasi & Kirim',
                'desc'  => 'Admin memverifikasi pembayaran, lalu Operator mengemas dan mengirim paket.',
            ],
            [
                'step'  => '06',
                'icon'  => 'fa-circle-check',
                'title' => 'Pesanan Selesai',
                'desc'  => 'Paket diterima dengan aman di alamat tujuan dan transaksi dinyatakan selesai.',
            ],
        ];
    }
}
