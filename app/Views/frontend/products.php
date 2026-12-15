<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<section class="se-page-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= esc(base_url('/')) ?>">Home</a></li>
                <?php if (! empty($activeCategory)): ?>
                    <li class="breadcrumb-item"><a href="<?= esc(base_url('products')) ?>">Produk</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= esc($activeCategory['name']) ?></li>
                <?php else: ?>
                    <li class="breadcrumb-item active" aria-current="page">Produk</li>
                <?php endif; ?>
            </ol>
        </nav>

        <h1 class="fw-bold mb-2">
            <?= ! empty($activeCategory) ? esc($activeCategory['name']) : 'Katalog Produk ShopEase' ?>
        </h1>
        <p class="mb-0" style="color: #e0f2fe; max-width: 680px;">
            <?= ! empty($activeCategory)
                ? esc($activeCategory['description'])
                : 'Temukan produk elektronik, fashion modern, perlengkapan rumah, dan gaya hidup pilihan dengan harga terbaik.' ?>
        </p>
    </div>
</section>

<!-- Filter & Catalog Section -->
<section class="se-section py-5">
    <div class="container">
        <!-- Search & Sort Bar -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <form action="<?= esc($formAction ?? base_url('products')) ?>" method="get" class="row g-3 align-items-end">
                    <?php if (! empty($activeCategory) && ($formAction ?? '') === base_url('products')): ?>
                        <input type="hidden" name="category" value="<?= esc($activeCategory['slug']) ?>">
                    <?php endif; ?>

                    <div class="col-lg-6">
                        <label for="searchInput" class="form-label small fw-semibold text-muted">Cari Produk</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                            <input type="text"
                                   id="searchInput"
                                   name="q"
                                   value="<?= esc($search ?? '') ?>"
                                   class="form-control border-start-0"
                                   placeholder="Cari nama produk, fitur, atau kategori...">
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label for="sortSelect" class="form-label small fw-semibold text-muted">Urutkan</label>
                        <select id="sortSelect" name="sort" class="form-select">
                            <option value="terbaru" <?= ($sort ?? 'terbaru') === 'terbaru' ? 'selected' : '' ?>>Terbaru &amp; Unggulan</option>
                            <option value="termurah" <?= ($sort ?? '') === 'termurah' ? 'selected' : '' ?>>Harga Termurah</option>
                            <option value="termahal" <?= ($sort ?? '') === 'termahal' ? 'selected' : '' ?>>Harga Termahal</option>
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-3 d-flex gap-2">
                        <button type="submit" class="btn btn-se-primary flex-grow-1">
                            <i class="fa-solid fa-filter me-1"></i> Terapkan
                        </button>
                        <?php if (! empty($search) || ($sort ?? 'terbaru') !== 'terbaru' || ! empty($activeCategory)): ?>
                            <a href="<?= esc(base_url('products')) ?>" class="btn btn-outline-secondary rounded-3" title="Reset Filter">
                                <i class="fa-solid fa-rotate-left"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>

                <!-- Category Filter Pills -->
                <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                    <a href="<?= esc(base_url('products')) ?>" class="se-filter-pill <?= empty($activeCategory) ? 'active' : '' ?>">
                        <i class="fa-solid fa-border-all"></i> Semua Kategori
                    </a>
                    <?php foreach (($categories ?? []) as $category): ?>
                        <?php $isActive = ! empty($activeCategory) && $activeCategory['slug'] === $category['slug']; ?>
                        <a href="<?= esc(base_url('categories/' . $category['slug'])) ?>" class="se-filter-pill <?= $isActive ? 'active' : '' ?>">
                            <i class="fa-solid <?= esc($category['icon']) ?>"></i>
                            <?= esc($category['name']) ?>
                            <span class="badge <?= $isActive ? 'bg-white text-primary' : 'bg-light text-dark' ?> rounded-pill">
                                <?= esc((string) ($category['product_count'] ?? 0)) ?>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Result Count -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <p class="text-muted mb-0 small">
                Menampilkan <strong class="text-dark"><?= esc((string) count($products ?? [])) ?></strong> produk
                <?php if (! empty($search)): ?>
                    untuk kata kunci <strong class="text-primary">&ldquo;<?= esc($search) ?>&rdquo;</strong>
                <?php endif; ?>
                <?php if (! empty($activeCategory)): ?>
                    pada kategori <strong class="text-dark"><?= esc($activeCategory['name']) ?></strong>
                <?php endif; ?>
            </p>
        </div>

        <!-- Product Grid -->
        <?php if (empty($products)): ?>
            <div class="card border-0 shadow-sm rounded-4 text-center py-5 px-4">
                <div class="mb-3">
                    <span class="se-icon-box se-icon-indigo mx-auto">
                        <i class="fa-solid fa-box-open"></i>
                    </span>
                </div>
                <h4 class="fw-bold mb-2">Produk Tidak Ditemukan</h4>
                <p class="text-muted mb-4">Coba gunakan kata kunci pencarian lain atau lihat seluruh katalog produk ShopEase.</p>
                <div>
                    <a href="<?= esc(base_url('products')) ?>" class="btn btn-se-primary">
                        <i class="fa-solid fa-rotate-left me-1"></i> Tampilkan Semua Produk
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($products as $product): ?>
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
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
