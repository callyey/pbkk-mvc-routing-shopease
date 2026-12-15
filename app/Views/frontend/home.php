<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Banner -->
<section class="se-hero">
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="se-hero-pill mb-3">
                    <i class="fa-solid fa-star text-warning"></i>
                    Toko Online Pilihan • Praktikum MVC CodeIgniter 4
                </span>
                <h1 class="se-hero-title mb-3">
                    Selamat Datang di <span class="text-info">ShopEase</span>
                </h1>
                <p class="lead mb-4" style="color: #e0f2fe; font-size: 1.18rem;">
                    Belanja online mudah, aman, dan nyaman. Temukan produk elektronik, fashion modern, perlengkapan rumah, hingga gaya hidup aktif dengan kualitas terkurasi dan harga transparan.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="<?= esc(base_url('products')) ?>" class="btn btn-light btn-lg fw-bold text-primary px-4 rounded-3 shadow">
                        <i class="fa-solid fa-bag-shopping me-2"></i>Lihat Produk
                    </a>
                    <a href="<?= esc(base_url('about')) ?>" class="btn btn-se-outline btn-lg px-4">
                        <i class="fa-solid fa-circle-info me-2"></i>Pelajari ShopEase
                    </a>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-4">
                        <div class="se-hero-stat">
                            <div class="fs-4 fw-bold"><?= esc((string) ($totalProducts ?? 8)) ?>+</div>
                            <div class="small" style="color: #cbd5e1;">Produk Pilihan</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="se-hero-stat">
                            <div class="fs-4 fw-bold">100%</div>
                            <div class="small" style="color: #cbd5e1;">Transaksi Aman</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="se-hero-stat">
                            <div class="fs-4 fw-bold">4.8<i class="fa-solid fa-star text-warning fs-6 ms-1"></i></div>
                            <div class="small" style="color: #cbd5e1;">Rating Pembeli</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="se-hero-showcase">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-semibold">
                                <i class="fa-solid fa-fire me-1"></i> Sorotan Hari Ini
                            </span>
                        </div>
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-semibold">
                            <i class="fa-solid fa-circle-check me-1"></i> Terverifikasi
                        </span>
                    </div>

                    <div class="d-grid gap-2 mb-3">
                        <?php foreach (array_slice($featuredProducts ?? [], 0, 3) as $highlight): ?>
                            <?php $disc = discount_percent($highlight['original_price'], $highlight['price']); ?>
                            <a href="<?= esc(base_url('products/' . $highlight['slug'])) ?>" class="se-hero-mini-card">
                                <img src="<?= esc(base_url($highlight['image'])) ?>" alt="<?= esc($highlight['name']) ?>" class="se-hero-mini-thumb">
                                <div class="flex-grow-1 min-w-0">
                                    <div class="small text-muted fw-medium"><?= esc($highlight['category_name']) ?></div>
                                    <div class="fw-bold text-dark text-truncate"><?= esc($highlight['name']) ?></div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-bold text-primary small"><?= esc(format_rupiah($highlight['price'])) ?></span>
                                        <?php if ($disc > 0): ?>
                                            <span class="badge bg-danger-subtle text-danger rounded-pill" style="font-size: 0.7rem;">-<?= esc((string) $disc) ?>%</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <i class="fa-solid fa-chevron-right text-muted small"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <div class="p-3 rounded-4 d-flex align-items-center justify-content-between gap-3" style="background: #eef2ff;">
                        <div class="d-flex align-items-center gap-2">
                            <span class="se-icon-box se-icon-indigo mb-0" style="width: 40px; height: 40px; font-size: 1rem;">
                                <i class="fa-solid fa-truck-fast"></i>
                            </span>
                            <div>
                                <div class="fw-bold small text-dark">Pengiriman Cepat &amp; Terpantau</div>
                                <div class="text-muted" style="font-size: 0.78rem;">Verifikasi mudah, update status pesanan real-time</div>
                            </div>
                        </div>
                        <a href="<?= esc(base_url('products')) ?>" class="btn btn-sm btn-primary rounded-pill px-3 flex-shrink-0">
                            Katalog
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan ShopEase -->
<section class="se-section bg-white border-bottom">
    <div class="container">
        <div class="text-center mb-5">
            <span class="se-section-tag">Mengapa ShopEase?</span>
            <h2 class="se-section-title mb-2">Keunggulan Belanja di ShopEase</h2>
            <p class="text-muted mx-auto" style="max-width: 620px;">
                Kami merancang pengalaman e-commerce end-to-end agar setiap pelanggan merasa tenang sejak memilih produk hingga paket tiba di tangan.
            </p>
        </div>

        <div class="row g-4">
            <?php foreach (($pillars ?? []) as $pillar): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="se-pillar-card">
                        <div class="se-icon-box se-icon-<?= esc($pillar['color']) ?>">
                            <i class="fa-solid <?= esc($pillar['icon']) ?>"></i>
                        </div>
                        <h5 class="fw-bold mb-2"><?= esc($pillar['title']) ?></h5>
                        <p class="text-muted small mb-0"><?= esc($pillar['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Kategori Populer -->
<section class="se-section">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <span class="se-section-tag">Eksplorasi Katalog</span>
                <h2 class="se-section-title mb-1">Kategori Populer</h2>
                <p class="text-muted mb-0">Temukan kebutuhan harian Anda berdasarkan kategori pilihan.</p>
            </div>
            <a href="<?= esc(base_url('products')) ?>" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                Semua Produk <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php
            $catColors = ['indigo', 'sky', 'amber', 'emerald'];
            foreach (($categories ?? []) as $idx => $category):
                $colorClass = $catColors[$idx % count($catColors)];
            ?>
                <div class="col-sm-6 col-lg-3">
                    <a href="<?= esc(base_url('categories/' . $category['slug'])) ?>" class="se-category-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="se-icon-box se-icon-<?= esc($colorClass) ?> mb-0">
                                <i class="fa-solid <?= esc($category['icon']) ?>"></i>
                            </div>
                            <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                                <?= esc((string) ($category['product_count'] ?? 0)) ?> Produk
                            </span>
                        </div>
                        <h5 class="fw-bold text-dark mb-2"><?= esc($category['name']) ?></h5>
                        <p class="text-muted small mb-3"><?= esc($category['description']) ?></p>
                        <div class="small fw-semibold text-primary d-inline-flex align-items-center gap-1">
                            Jelajahi Kategori <i class="fa-solid fa-arrow-right se-category-arrow"></i>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Produk Unggulan -->
<section class="se-section bg-white border-top border-bottom">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <span class="se-section-tag">Pilihan Terbaik</span>
                <h2 class="se-section-title mb-1">Produk Unggulan ShopEase</h2>
                <p class="text-muted mb-0">Koleksi terlaris dengan rating tinggi dan penawaran promo menarik.</p>
            </div>
            <a href="<?= esc(base_url('products')) ?>" class="btn btn-se-primary">
                Lihat Katalog Lengkap <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach (($featuredProducts ?? []) as $product): ?>
                <?php $discount = discount_percent($product['original_price'], $product['price']); ?>
                <div class="col-md-6 col-lg-4">
                    <article class="se-product-card">
                        <div class="se-product-media">
                            <a href="<?= esc(base_url('products/' . $product['slug'])) ?>">
                                <img src="<?= esc(base_url($product['image'])) ?>" alt="<?= esc($product['name']) ?>">
                            </a>
                            <?php if (! empty($product['badge'])): ?>
                                <span class="se-badge-top-left"><?= esc($product['badge']) ?></span>
                            <?php endif; ?>
                            <?php if ($discount > 0): ?>
                                <span class="se-badge-discount">-<?= esc((string) $discount) ?>%</span>
                            <?php endif; ?>
                        </div>

                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <a href="<?= esc(base_url('categories/' . $product['category_slug'])) ?>" class="badge bg-primary-subtle text-primary text-decoration-none rounded-pill px-3 py-1">
                                    <?= esc($product['category_name']) ?>
                                </a>
                                <span class="small fw-semibold text-warning">
                                    <i class="fa-solid fa-star me-1"></i><?= esc($product['rating']) ?>
                                </span>
                            </div>

                            <h5 class="fw-bold mb-2">
                                <a href="<?= esc(base_url('products/' . $product['slug'])) ?>" class="text-dark text-decoration-none">
                                    <?= esc($product['name']) ?>
                                </a>
                            </h5>
                            <p class="text-muted small mb-3 flex-grow-1"><?= esc($product['short_desc']) ?></p>

                            <div class="d-flex justify-content-between align-items-end mb-3">
                                <div>
                                    <div class="se-price-current"><?= esc(format_rupiah($product['price'])) ?></div>
                                    <?php if (! empty($product['original_price'])): ?>
                                        <div class="se-price-original"><?= esc(format_rupiah($product['original_price'])) ?></div>
                                    <?php endif; ?>
                                </div>
                                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 small">
                                    <i class="fa-solid fa-box me-1"></i>Stok <?= esc((string) $product['stock']) ?>
                                </span>
                            </div>

                            <a href="<?= esc(base_url('products/' . $product['slug'])) ?>" class="btn btn-outline-primary w-100 rounded-3 fw-semibold">
                                Lihat Detail <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Alur Belanja di ShopEase (6-Step PRD Timeline) -->
<section class="se-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="se-section-tag">Alur Proses Bisnis PRD</span>
            <h2 class="se-section-title mb-2">Alur Belanja di ShopEase</h2>
            <p class="text-muted mx-auto" style="max-width: 650px;">
                Enam langkah sederhana dan terstruktur dari pemilihan produk hingga pesanan selesai diterima pelanggan.
            </p>
        </div>

        <div class="row g-4">
            <?php foreach (($shoppingFlow ?? []) as $flow): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="se-flow-card">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="se-step-badge"><?= esc($flow['step']) ?></span>
                            <i class="fa-solid <?= esc($flow['icon']) ?> fs-4 text-primary opacity-75"></i>
                        </div>
                        <h5 class="fw-bold mb-2"><?= esc($flow['title']) ?></h5>
                        <p class="text-muted small mb-0"><?= esc($flow['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimoni Pelanggan & CTA Banner -->
<section class="se-section bg-white border-top">
    <div class="container">
        <div class="text-center mb-5">
            <span class="se-section-tag">Suara Pelanggan</span>
            <h2 class="se-section-title mb-2">Testimoni Pelanggan ShopEase</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Pengalaman nyata pelanggan yang telah berbelanja produk unggulan di ShopEase.
            </p>
        </div>

        <div class="row g-4 mb-5">
            <?php foreach (($testimonials ?? []) as $item): ?>
                <div class="col-lg-4">
                    <div class="se-testimonial-card d-flex flex-column">
                        <div class="text-warning mb-3">
                            <?php for ($i = 0; $i < (int) $item['rating']; $i++): ?>
                                <i class="fa-solid fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="text-secondary mb-4 flex-grow-1">&ldquo;<?= esc($item['quote']) ?>&rdquo;</p>
                        <div class="border-top pt-3">
                            <div class="fw-bold text-dark"><?= esc($item['name']) ?></div>
                            <div class="small text-muted"><?= esc($item['role']) ?> &bull; <span class="text-primary"><?= esc($item['product']) ?></span></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- CTA Banner -->
        <div class="se-cta-banner text-center text-lg-start">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h3 class="fw-bold mb-2">Siap Mulai Belanja di ShopEase?</h3>
                    <p class="mb-0" style="color: #e0f2fe;">
                        Jelajahi seluruh katalog produk pilihan kami atau hubungi tim dukungan pelanggan jika Anda membutuhkan bantuan.
                    </p>
                </div>
                <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end justify-content-center gap-3">
                    <a href="<?= esc(base_url('products')) ?>" class="btn btn-light btn-lg fw-bold text-primary px-4 rounded-3">
                        <i class="fa-solid fa-store me-1"></i> Lihat Produk
                    </a>
                    <a href="<?= esc(base_url('contact')) ?>" class="btn btn-se-outline btn-lg px-4">
                        <i class="fa-solid fa-envelope me-1"></i> Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
