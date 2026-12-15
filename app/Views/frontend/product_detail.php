<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>

<?php $discount = discount_percent($product['original_price'], $product['price']); ?>

<!-- Breadcrumb Header -->
<section class="bg-white border-bottom py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= esc(base_url('/')) ?>" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= esc(base_url('products')) ?>" class="text-decoration-none">Produk</a></li>
                <li class="breadcrumb-item">
                    <a href="<?= esc(base_url('categories/' . $product['category_slug'])) ?>" class="text-decoration-none">
                        <?= esc($product['category_name']) ?>
                    </a>
                </li>
                <li class="breadcrumb-item active text-truncate" aria-current="page"><?= esc($product['name']) ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Product Detail Main -->
<section class="py-5">
    <div class="container">
        <div class="row g-5 align-items-start">
            <!-- Product Visual -->
            <div class="col-lg-6">
                <div class="se-detail-image-wrap">
                    <img src="<?= esc(base_url($product['image'])) ?>" alt="<?= esc($product['name']) ?>" class="w-100 d-block">
                    <?php if (! empty($product['badge'])): ?>
                        <span class="se-badge-top-left fs-6 px-3 py-2"><?= esc($product['badge']) ?></span>
                    <?php endif; ?>
                    <?php if ($discount > 0): ?>
                        <span class="se-badge-discount fs-6 px-3 py-2">Hemat <?= esc((string) $discount) ?>%</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Information -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <a href="<?= esc(base_url('categories/' . $product['category_slug'])) ?>" class="badge bg-primary-subtle text-primary text-decoration-none rounded-pill px-3 py-2 fw-semibold">
                            <i class="fa-solid <?= esc($product['category_icon'] ?? 'fa-tag') ?> me-1"></i>
                            <?= esc($product['category_name']) ?>
                        </a>
                        <div class="d-flex align-items-center gap-3 small">
                            <span class="fw-bold text-warning">
                                <i class="fa-solid fa-star me-1"></i><?= esc($product['rating']) ?> / 5.0
                            </span>
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                <i class="fa-solid fa-circle-check me-1"></i>Stok Tersedia: <?= esc((string) $product['stock']) ?>
                            </span>
                        </div>
                    </div>

                    <h1 class="h2 fw-bold text-dark mb-3"><?= esc($product['name']) ?></h1>
                    <p class="text-muted mb-4"><?= esc($product['short_desc']) ?></p>

                    <!-- Price Box -->
                    <div class="p-3 rounded-4 mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <div class="small text-muted mb-1">Harga ShopEase</div>
                        <div class="d-flex flex-wrap align-items-baseline gap-3">
                            <span class="fs-2 fw-extrabold text-primary" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800;">
                                <?= esc(format_rupiah($product['price'])) ?>
                            </span>
                            <?php if (! empty($product['original_price'])): ?>
                                <span class="fs-5 text-muted text-decoration-line-through">
                                    <?= esc(format_rupiah($product['original_price'])) ?>
                                </span>
                                <?php if ($discount > 0): ?>
                                    <span class="badge bg-danger rounded-pill px-3 py-2">Diskon <?= esc((string) $discount) ?>%</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-2">Deskripsi Lengkap</h6>
                        <p class="text-secondary mb-0" style="line-height: 1.75;"><?= esc($product['description']) ?></p>
                    </div>

                    <!-- Guarantees -->
                    <div class="row g-2 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light small d-flex align-items-center gap-2">
                                <i class="fa-solid fa-shield-halved text-success fs-5"></i>
                                <span><strong>100% Original</strong> &amp; Bergaransi</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light small d-flex align-items-center gap-2">
                                <i class="fa-solid fa-truck-fast text-primary fs-5"></i>
                                <span><strong>Pengiriman Terpantau</strong> ke seluruh RI</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex flex-wrap gap-3">
                        <button type="button" class="btn btn-se-primary btn-lg flex-grow-1" data-bs-toggle="modal" data-bs-target="#orderInfoModal">
                            <i class="fa-solid fa-cart-plus me-2"></i>Pesan Sekarang
                        </button>
                        <a href="<?= esc(base_url('contact')) ?>" class="btn btn-outline-primary btn-lg rounded-3 px-4">
                            <i class="fa-solid fa-comments me-1"></i> Tanya Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (! empty($relatedProducts)): ?>
            <div class="mt-5 pt-4 border-top">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="se-section-tag">Rekomendasi</span>
                        <h3 class="se-section-title mb-0">Produk Terkait Lainnya</h3>
                    </div>
                    <a href="<?= esc(base_url('products')) ?>" class="btn btn-outline-primary rounded-pill btn-sm px-3 fw-semibold">
                        Lihat Semua <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="row g-4">
                    <?php foreach ($relatedProducts as $rel): ?>
                        <?php $relDisc = discount_percent($rel['original_price'], $rel['price']); ?>
                        <div class="col-md-4">
                            <article class="se-product-card">
                                <div class="se-product-media">
                                    <a href="<?= esc(base_url('products/' . $rel['slug'])) ?>">
                                        <img src="<?= esc(base_url($rel['image'])) ?>" alt="<?= esc($rel['name']) ?>">
                                    </a>
                                    <?php if ($relDisc > 0): ?>
                                        <span class="se-badge-discount">-<?= esc((string) $relDisc) ?>%</span>
                                    <?php endif; ?>
                                </div>
                                <div class="p-4 d-flex flex-column flex-grow-1">
                                    <div class="small text-primary fw-semibold mb-1"><?= esc($rel['category_name']) ?></div>
                                    <h6 class="fw-bold mb-2">
                                        <a href="<?= esc(base_url('products/' . $rel['slug'])) ?>" class="text-dark text-decoration-none">
                                            <?= esc($rel['name']) ?>
                                        </a>
                                    </h6>
                                    <div class="se-price-current mb-3 mt-auto"><?= esc(format_rupiah($rel['price'])) ?></div>
                                    <a href="<?= esc(base_url('products/' . $rel['slug'])) ?>" class="btn btn-outline-primary btn-sm w-100 rounded-3 fw-semibold">
                                        Lihat Detail
                                    </a>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Order Info Modal (PRD Checkout Context) -->
<div class="modal fade" id="orderInfoModal" tabindex="-1" aria-labelledby="orderInfoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="orderInfoModalLabel">
                    <i class="fa-solid fa-bag-shopping text-primary me-2"></i>Informasi Pemesanan ShopEase
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-secondary mb-3">
                    Anda memilih <strong><?= esc($product['name']) ?></strong> dengan harga <strong class="text-primary"><?= esc(format_rupiah($product['price'])) ?></strong>.
                </p>
                <div class="p-3 rounded-3 bg-light small text-muted mb-3">
                    <i class="fa-solid fa-circle-info text-primary me-1"></i>
                    Halaman ini merupakan implementasi modul <strong>Landing Page, Routing &amp; MVC Katalog ShopEase</strong>. Pada tahap transaksi lanjutan PRD, pesanan dilanjutkan ke keranjang, checkout, unggah bukti bayar, dan verifikasi Admin/Operator.
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <a href="<?= esc(base_url('contact')) ?>" class="btn btn-se-primary">
                    <i class="fa-solid fa-envelope me-1"></i> Hubungi CS untuk Pemesanan
                </a>
                <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
