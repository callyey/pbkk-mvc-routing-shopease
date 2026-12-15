<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ShopEase Online Store') ?></title>
    <meta name="description" content="<?= esc($metaDescription ?? 'ShopEase — Belanja online mudah, aman, dan nyaman.') ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6.5.2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <!-- ShopEase Custom CSS -->
    <link href="<?= esc(base_url('assets/css/shopease.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Sticky Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top se-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= esc(base_url('/')) ?>">
                <span class="se-brand-icon">
                    <i class="fa-solid fa-bag-shopping"></i>
                </span>
                <span class="se-brand-text">Shop<span>Ease</span></span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#shopeaseNavbar" aria-controls="shopeaseNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="shopeaseNavbar">
                <?php $currentNav = $activeNav ?? ''; ?>
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link <?= $currentNav === 'home' ? 'active' : '' ?>" href="<?= esc(base_url('/')) ?>">
                            <i class="fa-solid fa-house me-1 small"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentNav === 'products' ? 'active' : '' ?>" href="<?= esc(base_url('products')) ?>">
                            <i class="fa-solid fa-store me-1 small"></i> Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentNav === 'about' ? 'active' : '' ?>" href="<?= esc(base_url('about')) ?>">
                            <i class="fa-solid fa-circle-info me-1 small"></i> About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentNav === 'contact' ? 'active' : '' ?>" href="<?= esc(base_url('contact')) ?>">
                            <i class="fa-solid fa-envelope me-1 small"></i> Contact
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <a href="<?= esc(base_url('products')) ?>" class="btn btn-se-primary btn-sm px-3 py-2">
                        <i class="fa-solid fa-bag-shopping me-1"></i> Lihat Produk
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Global Flash Alerts -->
    <?php if (session()->getFlashdata('success') || session()->getFlashdata('error')): ?>
        <div class="container mt-3">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 d-flex align-items-center gap-2" role="alert">
                    <i class="fa-solid fa-circle-check fs-5"></i>
                    <div><?= esc((string) session()->getFlashdata('success')) ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 d-flex align-items-center gap-2" role="alert">
                    <i class="fa-solid fa-triangle-exclamation fs-5"></i>
                    <div><?= esc((string) session()->getFlashdata('error')) ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="flex-grow-1">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Multi-Column Footer -->
    <footer class="se-footer mt-auto">
        <div class="container">
            <div class="row g-4 pb-4">
                <div class="col-lg-4 col-md-6">
                    <a href="<?= esc(base_url('/')) ?>" class="d-inline-flex align-items-center gap-2 mb-3">
                        <span class="se-brand-icon">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </span>
                        <span class="fs-4 fw-bold text-white">Shop<span class="text-info">Ease</span></span>
                    </a>
                    <p class="small text-secondary mb-3" style="color: #94a3b8 !important;">
                        Platform E-Commerce modern untuk pengalaman belanja online yang mudah, aman, dan nyaman. Dibangun menggunakan arsitektur MVC & Routing CodeIgniter 4.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="<?= esc(base_url('contact')) ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">
                            <i class="fa-solid fa-headset me-1"></i> Bantuan Pelanggan
                        </a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6 class="text-white fw-bold mb-3">Navigasi</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="<?= esc(base_url('/')) ?>"><i class="fa-solid fa-angle-right me-2 text-info"></i>Home</a></li>
                        <li><a href="<?= esc(base_url('products')) ?>"><i class="fa-solid fa-angle-right me-2 text-info"></i>Semua Produk</a></li>
                        <li><a href="<?= esc(base_url('about')) ?>"><i class="fa-solid fa-angle-right me-2 text-info"></i>Tentang ShopEase</a></li>
                        <li><a href="<?= esc(base_url('contact')) ?>"><i class="fa-solid fa-angle-right me-2 text-info"></i>Hubungi Kami</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3">Kategori Populer</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <?php foreach (($footerCategories ?? []) as $cat): ?>
                            <li>
                                <a href="<?= esc(base_url('categories/' . $cat['slug'])) ?>">
                                    <i class="fa-solid <?= esc($cat['icon']) ?> me-2 text-info"></i><?= esc($cat['name']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3">Kontak & Jam Layanan</h6>
                    <ul class="list-unstyled small d-grid gap-2" style="color: #94a3b8;">
                        <li><i class="fa-solid fa-location-dot me-2 text-info"></i>Jl. Raya ITS Sukolilo No. 88, Surabaya</li>
                        <li><i class="fa-solid fa-envelope me-2 text-info"></i>support@shopease.id</li>
                        <li><i class="fa-solid fa-phone me-2 text-info"></i>+62 31 5920 8844</li>
                        <li><i class="fa-solid fa-clock me-2 text-info"></i>Senin – Minggu, 08.00 – 21.00 WIB</li>
                    </ul>
                </div>
            </div>

            <hr class="se-footer-divider my-3">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small" style="color: #94a3b8;">
                <div>&copy; <?= date('Y') ?> <strong class="text-white">ShopEase Online Store</strong>. Seluruh hak cipta dilindungi.</div>
                <div>Studi Kasus Praktikum PBKK — MVC &amp; Routing CodeIgniter 4</div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
