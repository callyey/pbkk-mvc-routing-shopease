<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<!-- Page Header -->
<section class="se-page-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= esc(base_url('/')) ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contact</li>
            </ol>
        </nav>
        <h1 class="fw-bold mb-2">Hubungi ShopEase</h1>
        <p class="mb-0" style="color: #e0f2fe; max-width: 680px;">
            Punya pertanyaan mengenai produk, stok, pengiriman, atau kerja sama? Tim layanan pelanggan kami siap membantu Anda.
        </p>
    </div>
</section>

<!-- Contact Content -->
<section class="se-section py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Left Column: Info & FAQ -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fa-solid fa-store text-primary me-2"></i>Informasi Toko &amp; Layanan
                    </h5>

                    <div class="d-grid gap-3">
                        <div class="d-flex gap-3">
                            <span class="se-icon-box se-icon-indigo mb-0 flex-shrink-0" style="width: 44px; height: 44px; font-size: 1rem;">
                                <i class="fa-solid fa-location-dot"></i>
                            </span>
                            <div>
                                <div class="fw-semibold small text-dark">Alamat Kantor &amp; Gudang</div>
                                <div class="small text-muted"><?= esc($contactInfo['address']) ?></div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <span class="se-icon-box se-icon-sky mb-0 flex-shrink-0" style="width: 44px; height: 44px; font-size: 1rem;">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <div>
                                <div class="fw-semibold small text-dark">Email Layanan Pelanggan</div>
                                <div class="small text-muted"><?= esc($contactInfo['email']) ?></div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <span class="se-icon-box se-icon-emerald mb-0 flex-shrink-0" style="width: 44px; height: 44px; font-size: 1rem;">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <div>
                                <div class="fw-semibold small text-dark">Telepon &amp; WhatsApp CS</div>
                                <div class="small text-muted"><?= esc($contactInfo['phone']) ?></div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold mb-3">
                        <i class="fa-solid fa-clock text-primary me-2"></i>Jam Operasional
                    </h6>
                    <ul class="list-unstyled small d-grid gap-2 mb-0">
                        <?php foreach (($contactInfo['hours'] ?? []) as $hour): ?>
                            <li class="d-flex justify-content-between">
                                <span class="text-muted"><?= esc($hour['day']) ?></span>
                                <span class="fw-semibold text-dark"><?= esc($hour['time']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- FAQ Accordion -->
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fa-solid fa-circle-question text-primary me-2"></i>Pertanyaan Umum (FAQ)
                    </h5>
                    <div class="accordion accordion-flush" id="shopeaseFaq">
                        <?php foreach (($faqs ?? []) as $idx => $faq): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faqHeading<?= esc((string) $idx) ?>">
                                    <button class="accordion-button <?= $idx > 0 ? 'collapsed' : '' ?> px-0 fw-semibold small" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse<?= esc((string) $idx) ?>" aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>" aria-controls="faqCollapse<?= esc((string) $idx) ?>">
                                        <?= esc($faq['q']) ?>
                                    </button>
                                </h2>
                                <div id="faqCollapse<?= esc((string) $idx) ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" aria-labelledby="faqHeading<?= esc((string) $idx) ?>" data-bs-parent="#shopeaseFaq">
                                    <div class="accordion-body px-0 pt-0 small text-muted">
                                        <?= esc($faq['a']) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Right Column: Validated Contact Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">
                    <span class="se-section-tag">Kirim Pesan</span>
                    <h3 class="fw-bold mb-2">Formulir Kontak ShopEase</h3>
                    <p class="text-muted small mb-4">
                        Isi formulir di bawah ini. Pesan Anda akan tersimpan ke basis data dan segera ditindaklanjuti oleh tim kami.
                    </p>

                    <?php if (! empty($errors)): ?>
                        <div class="alert alert-danger rounded-4 border-0 small mb-4">
                            <div class="fw-bold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i> Mohon periksa kembali isian formulir:</div>
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $err): ?>
                                    <li><?= esc($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= esc(base_url('contact')) ?>" method="post" novalidate>
                        <?= csrf_field() ?>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contactName" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text"
                                       id="contactName"
                                       name="name"
                                       value="<?= esc((string) old('name')) ?>"
                                       class="form-control form-control-lg rounded-3 <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                       placeholder="Contoh: Budi Santoso"
                                       required>
                                <?php if (isset($errors['name'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['name']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="contactEmail" class="form-label fw-semibold small">Alamat Email <span class="text-danger">*</span></label>
                                <input type="email"
                                       id="contactEmail"
                                       name="email"
                                       value="<?= esc((string) old('email')) ?>"
                                       class="form-control form-control-lg rounded-3 <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                       placeholder="nama@email.com"
                                       required>
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['email']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <label for="contactSubject" class="form-label fw-semibold small">Subjek Pesan <span class="text-danger">*</span></label>
                                <input type="text"
                                       id="contactSubject"
                                       name="subject"
                                       value="<?= esc((string) old('subject')) ?>"
                                       class="form-control form-control-lg rounded-3 <?= isset($errors['subject']) ? 'is-invalid' : '' ?>"
                                       placeholder="Contoh: Pertanyaan ketersediaan stok Audio Pro ANC"
                                       required>
                                <?php if (isset($errors['subject'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['subject']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <label for="contactMessage" class="form-label fw-semibold small">Isi Pesan <span class="text-danger">*</span></label>
                                <textarea id="contactMessage"
                                          name="message"
                                          rows="5"
                                          class="form-control rounded-3 <?= isset($errors['message']) ? 'is-invalid' : '' ?>"
                                          placeholder="Tuliskan pertanyaan atau masukan Anda secara lengkap..."
                                          required><?= esc((string) old('message')) ?></textarea>
                                <?php if (isset($errors['message'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['message']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-se-primary btn-lg px-4">
                                    <i class="fa-solid fa-paper-plane me-2"></i>Kirim Pesan Sekarang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
