<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<section class="se-page-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= esc(base_url('/')) ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">About</li>
            </ol>
        </nav>
        <h1 class="fw-bold mb-2">Tentang ShopEase</h1>
        <p class="mb-0" style="color: #e0f2fe; max-width: 700px;">
            Studi kasus aplikasi E-Commerce berbasis CodeIgniter 4 yang menggabungkan pengalaman belanja modern dengan penerapan arsitektur Model-View-Controller (MVC) dan Routing yang terstruktur.
        </p>
    </div>
</section>

<!-- Overview & Goals -->
<section class="se-section bg-white border-bottom">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class="se-section-tag">Visi &amp; Latar Belakang PRD</span>
                <h2 class="se-section-title mb-3">Belanja Online Mudah, Aman, dan Nyaman dalam Satu Platform</h2>
                <p class="text-secondary mb-3" style="line-height: 1.75;">
                    <strong>ShopEase</strong> dirancang untuk menjawab kebutuhan toko online modern yang cepat diakses, memiliki informasi produk yang transparan, serta menyediakan alur pemesanan yang terpantau mulai dari eksplorasi katalog hingga pengiriman barang.
                </p>
                <p class="text-secondary mb-4" style="line-height: 1.75;">
                    Secara teknis, ShopEase mengimplementasikan prinsip <em>separation of concerns</em> melalui CodeIgniter 4 — memisahkan aturan routing, logika controller, akses data model, dan presentasi antarmuka view agar mudah dikembangkan ke modul keranjang, pembayaran, dan manajemen pesanan.
                </p>

                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 rounded-4 border bg-light">
                            <div class="fs-3 fw-bold text-primary"><?= esc((string) ($totalCategories ?? 4)) ?></div>
                            <div class="small text-muted">Kategori Utama</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4 border bg-light">
                            <div class="fs-3 fw-bold text-primary"><?= esc((string) ($totalProducts ?? 8)) ?></div>
                            <div class="small text-muted">Produk Terkurasi</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5" style="background: #f8fafc;">
                    <h5 class="fw-bold mb-3">
                        <i class="fa-solid fa-bullseye text-primary me-2"></i>Tujuan Pengembangan ShopEase
                    </h5>
                    <ul class="list-unstyled d-grid gap-3 mb-0">
                        <?php foreach (($goals ?? []) as $goal): ?>
                            <li class="d-flex gap-3">
                                <span class="text-success mt-1"><i class="fa-solid fa-circle-check"></i></span>
                                <span class="text-secondary"><?= esc($goal) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3 Actor Roles (Customer, Admin, Operator) -->
<section class="se-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="se-section-tag">Aktor Sistem PRD</span>
            <h2 class="se-section-title mb-2">Peran Pengguna di Ekosistem ShopEase</h2>
            <p class="text-muted mx-auto" style="max-width: 650px;">
                Sesuai Product Requirements Document (PRD) ShopEase, sistem mendukung tiga peran utama agar operasional e-commerce berjalan efektif.
            </p>
        </div>

        <div class="row g-4">
            <?php foreach (($roles ?? []) as $role): ?>
                <div class="col-lg-4">
                    <div class="se-pillar-card d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="se-icon-box se-icon-<?= esc($role['accent']) ?> mb-0">
                                <i class="fa-solid <?= esc($role['fallbackIcon']) ?>"></i>
                            </div>
                            <span class="badge bg-light text-dark border rounded-pill px-3 py-2"><?= esc($role['badge']) ?></span>
                        </div>
                        <h5 class="fw-bold mb-2"><?= esc($role['name']) ?></h5>
                        <p class="text-muted small mb-3"><?= esc($role['summary']) ?></p>
                        <ul class="list-unstyled small d-grid gap-2 mt-auto mb-0">
                            <?php foreach ($role['capabilities'] as $cap): ?>
                                <li class="d-flex gap-2 text-secondary">
                                    <i class="fa-solid fa-check text-primary mt-1"></i>
                                    <span><?= esc($cap) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 6-Step Business Flow -->
<section class="se-section bg-white border-top border-bottom">
    <div class="container">
        <div class="text-center mb-5">
            <span class="se-section-tag">Proses Bisnis</span>
            <h2 class="se-section-title mb-2">6 Langkah Alur Transaksi ShopEase</h2>
            <p class="text-muted mx-auto" style="max-width: 640px;">
                Setiap transaksi mengikuti tahapan yang jelas antara Customer, Admin, dan Operator.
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

<!-- MVC & Routing Architecture Breakdown -->
<section class="se-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="se-section-tag">Arsitektur Teknis</span>
            <h2 class="se-section-title mb-2">Implementasi MVC &amp; Routing CodeIgniter 4</h2>
            <p class="text-muted mx-auto" style="max-width: 660px;">
                Struktur komponen inti yang digunakan untuk membangun landing page dan katalog ShopEase.
            </p>
        </div>

        <div class="row g-4">
            <?php foreach (($mvcLayers ?? []) as $layer): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="se-pillar-card">
                        <div class="se-icon-box se-icon-indigo">
                            <i class="fa-solid <?= esc($layer['icon']) ?>"></i>
                        </div>
                        <h5 class="fw-bold mb-1"><?= esc($layer['layer']) ?></h5>
                        <div class="small text-primary fw-semibold mb-2"><code><?= esc($layer['file']) ?></code></div>
                        <p class="text-muted small mb-0"><?= esc($layer['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
