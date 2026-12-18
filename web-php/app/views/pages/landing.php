<?php

declare(strict_types=1);

/**
 * @var array<string, string> $gejala
 * @var array<string, array<string, mixed>> $kerusakan
 * @var array<int, array<string, mixed>> $aturan
 */
?>
<header class="landing-nav">
    <div class="landing-container landing-nav__inner">
        <a href="index.php?page=landing" class="brand-mark">
            <span class="brand-emblem">
                <?= ViewHelper::icon('smartphone', 20) ?>
            </span>
            <span class="brand-text">
                <strong>SisPak Smartphone</strong>
                <span>Forward Chaining &amp; NLP</span>
            </span>
        </a>

        <nav class="landing-nav__links" aria-label="Navigasi Landing">
            <a href="#alur-kerja">Alur Kerja</a>
            <a href="#fitur">Fitur</a>
            <a href="#tentang">Tentang</a>
        </nav>

        <a href="index.php?page=dashboard" class="btn btn-primary btn-sm">
            <span>Masuk ke Dashboard</span>
            <?= ViewHelper::icon('arrow-right', 16) ?>
        </a>
    </div>
</header>

<main>
    <section class="landing-hero">
        <div class="landing-container">
            <div class="landing-hero__grid">
                <div>
                    <div class="landing-eyebrow">
                        <span class="landing-eyebrow__dot"></span>
                        <span>Sistem Pakar &bull; Forward Chaining &amp; NLP</span>
                    </div>

                    <h1>
                        Sistem Pakar Diagnosa <span class="text-gradient">Kerusakan Smartphone</span>
                    </h1>

                    <p class="landing-hero__desc">
                        Bantu identifikasi awal kerusakan perangkat smartphone secara sistematis.
                        Sampaikan keluhan dalam bahasa alami melalui pemrosesan NLP atau pilih gejala
                        secara terstruktur, jawab pertanyaan lanjutan, dan dapatkan rekomendasi tindakan
                        pertama serta langkah pencegahan.
                    </p>

                    <div class="landing-hero__actions">
                        <a href="index.php?page=dashboard" class="btn btn-primary btn-lg">
                            <?= ViewHelper::icon('dashboard', 18) ?>
                            <span>Masuk ke Dashboard</span>
                        </a>
                        <a href="index.php?page=diagnosis" class="btn btn-secondary btn-lg">
                            <?= ViewHelper::icon('diagnosis', 18) ?>
                            <span>Mulai Diagnosis Langsung</span>
                        </a>
                    </div>
                </div>

                <div class="hero-device-stage" aria-hidden="true">
                    <div class="hero-device-glow"></div>

                    <div class="hero-float-chip hero-float-chip--top">
                        <?= ViewHelper::icon('sparkles', 15) ?>
                        <span>NLP Pipeline 8 Tahap</span>
                    </div>

                    <div class="phone-frame">
                        <div class="phone-notch"></div>
                        <div class="phone-screen">
                            <div class="scanner-orb">
                                <div class="scanner-orb__ring"></div>
                                <div class="scanner-orb__ring--inner"></div>
                                <div class="scanner-orb__core">
                                    <?= ViewHelper::icon('cpu', 34) ?>
                                </div>
                            </div>

                            <div class="phone-status-label">Diagnostic Engine Ready</div>
                            <div class="phone-status-title">Pemeriksaan Awal Smartphone</div>
                            <div class="phone-status-sub">Inferensi Forward Chaining Berbasis Aturan</div>

                            <div class="phone-metrics">
                                <div class="phone-metric-chip">
                                    <span>Gejala Terdaftar</span>
                                    <strong><?= ViewHelper::e(count($gejala)) ?> Indikator</strong>
                                </div>
                                <div class="phone-metric-chip">
                                    <span>Rule Base</span>
                                    <strong><?= ViewHelper::e(count($aturan)) ?> Aturan IF-THEN</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hero-float-chip hero-float-chip--bottom">
                        <?= ViewHelper::icon('git-branch', 15) ?>
                        <span><?= ViewHelper::e(count($kerusakan)) ?> Jenis Kerusakan</span>
                    </div>
                </div>
            </div>

            <div class="stats-strip">
                <div class="stats-strip__card">
                    <div class="stats-strip__icon">
                        <?= ViewHelper::icon('symptom', 22) ?>
                    </div>
                    <div>
                        <div class="stats-strip__value"><?= ViewHelper::e(count($gejala)) ?></div>
                        <div class="stats-strip__label">Total Data Gejala</div>
                    </div>
                </div>

                <div class="stats-strip__card">
                    <div class="stats-strip__icon stats-strip__icon--blue">
                        <?= ViewHelper::icon('damage', 22) ?>
                    </div>
                    <div>
                        <div class="stats-strip__value"><?= ViewHelper::e(count($kerusakan)) ?></div>
                        <div class="stats-strip__label">Total Basis Kerusakan</div>
                    </div>
                </div>

                <div class="stats-strip__card">
                    <div class="stats-strip__icon stats-strip__icon--violet">
                        <?= ViewHelper::icon('rules', 22) ?>
                    </div>
                    <div>
                        <div class="stats-strip__value"><?= ViewHelper::e(count($aturan)) ?></div>
                        <div class="stats-strip__label">Total Aturan Inference (Rules)</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-section" id="alur-kerja">
        <div class="landing-container">
            <div class="section-header">
                <span class="badge badge-cyan">Alur Kerja Sistem</span>
                <h2>3 Langkah Diagnosis Cepat &amp; Terstruktur</h2>
                <p>Dari keluhan awal hingga kesimpulan kerusakan, setiap tahapan diproses secara transparan berdasarkan basis pengetahuan.</p>
            </div>

            <div class="steps-grid">
                <article class="step-card">
                    <div class="step-card__num">01</div>
                    <h3>Pilih Gejala / Keluhan NLP</h3>
                    <p>Tuliskan keluhan smartphone menggunakan bahasa sehari-hari untuk dianalisis otomatis oleh NLP, atau pilih gejala langsung dari katalog.</p>
                </article>

                <article class="step-card">
                    <div class="step-card__num">02</div>
                    <h3>Pertanyaan Lanjutan</h3>
                    <p>Sistem menyajikan pertanyaan konfirmasi yang relevan dengan gejala awal guna mempersempit kemungkinan penyebab kerusakan.</p>
                </article>

                <article class="step-card">
                    <div class="step-card__num">03</div>
                    <h3>Hasil &amp; Saran Penanganan</h3>
                    <p>Mesin Forward Chaining mengevaluasi aturan yang terpenuhi lalu menampilkan diagnosis prioritas, tindakan pertama, dan pencegahan.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="landing-section" id="fitur">
        <div class="landing-container">
            <div class="section-header">
                <span class="badge badge-blue">Kapabilitas Utama</span>
                <h2>Dirancang untuk Analisis Akurat dan Mudah Dipahami</h2>
                <p>Menggabungkan pemrosesan teks alami dengan penalaran berbasis aturan IF-THEN tanpa perlu login atau konfigurasi rumit.</p>
            </div>

            <div class="features-grid">
                <article class="feature-card">
                    <div class="feature-card__icon"><?= ViewHelper::icon('message', 20) ?></div>
                    <h3>Analisis Keluhan NLP</h3>
                    <p>Memetakan kalimat keluhan pengguna melalui parsing, tokenisasi, stopword removal, phrase detection, lemmatization, hingga mapping gejala.</p>
                </article>

                <article class="feature-card">
                    <div class="feature-card__icon"><?= ViewHelper::icon('git-branch', 20) ?></div>
                    <h3>Mesin Forward Chaining</h3>
                    <p>Penalaran maju dari fakta gejala menuju kesimpulan kerusakan sesuai <?= ViewHelper::e(count($aturan)) ?> aturan berbasis pengetahuan.</p>
                </article>

                <article class="feature-card">
                    <div class="feature-card__icon"><?= ViewHelper::icon('database', 20) ?></div>
                    <h3>Basis Pengetahuan Terbuka</h3>
                    <p>Jelajahi seluruh daftar gejala, katalog kerusakan, dan tabel aturan IF-THEN secara transparan dari dalam dashboard.</p>
                </article>

                <article class="feature-card">
                    <div class="feature-card__icon"><?= ViewHelper::icon('shield', 20) ?></div>
                    <h3>Panduan Tindakan &amp; Pencegahan</h3>
                    <p>Setiap hasil diagnosis dilengkapi penjelasan teknis ringkas, tindakan pertolongan pertama, dan saran perawatan perangkat.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="landing-section" id="tentang">
        <div class="landing-container">
            <div class="landing-cta-box">
                <div>
                    <span class="badge badge-cyan" style="margin-bottom: 10px;">Siap Digunakan Langsung</span>
                    <h2>Mulai Pemeriksaan Smartphone Anda Sekarang</h2>
                    <p>Akses penuh ke dashboard basis pengetahuan dan konsultasi diagnosis interaktif tanpa registrasi atau akun pengguna.</p>
                </div>
                <div class="landing-hero__actions">
                    <a href="index.php?page=dashboard" class="btn btn-primary btn-lg">
                        <span>Buka Dashboard</span>
                        <?= ViewHelper::icon('arrow-right', 18) ?>
                    </a>
                    <a href="index.php?page=diagnosis" class="btn btn-secondary btn-lg">
                        <span>Mulai Diagnosis</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="landing-footer">
    <div class="landing-container landing-footer__inner">
        <span><strong>SisPak Smartphone</strong> &mdash; Proyek Tugas Akhir Mata Kuliah Sistem Pakar</span>
        <span>Metode Forward Chaining &amp; Natural Language Processing (NLP)</span>
    </div>
</footer>

<script src="assets/js/app.js"></script>
</body>
</html>
