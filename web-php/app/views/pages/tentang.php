<?php

declare(strict_types=1);

/**
 * @var array<string, string> $gejala
 * @var array<string, array<string, mixed>> $kerusakan
 * @var array<int, array<string, mixed>> $aturan
 */
?>

<div class="page-header">
    <div>
        <h1>Tentang Sistem &amp; Tim</h1>
        <p>Informasi arsitektur, metode penalaran Forward Chaining, pemrosesan NLP, dan struktur data proyek.</p>
    </div>
    <a href="index.php?page=diagnosis" class="btn btn-primary">
        <?= ViewHelper::icon('diagnosis', 16) ?>
        <span>Coba Diagnosis</span>
    </a>
</div>

<section class="about-grid">
    <article class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">
                    <?= ViewHelper::icon('git-branch', 19) ?>
                    <span>Metode Forward Chaining</span>
                </h2>
                <p class="card-subtitle">Penalaran maju berbasis fakta menuju kesimpulan kerusakan.</p>
            </div>
            <span class="badge badge-cyan">Inference Engine</span>
        </div>

        <p style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.7;">
            Mesin inferensi memulai proses dari fakta awal berupa gejala yang dipilih pengguna atau diekstrak dari keluhan NLP.
            Sistem kemudian mencocokkan fakta pada <em>Working Memory</em> terhadap setiap aturan <code>IF-THEN</code>
            di <em>Rule Base</em> secara iteratif hingga tidak ada fakta kesimpulan baru yang dapat diturunkan.
        </p>

        <div class="spec-list">
            <div class="spec-item">
                <span>Working Memory</span>
                <strong>Fakta gejala aktif</strong>
            </div>
            <div class="spec-item">
                <span>Rule Base</span>
                <strong><?= ViewHelper::e(count($aturan)) ?> aturan IF-THEN</strong>
            </div>
            <div class="spec-item">
                <span>Rule Matcher</span>
                <strong>Evaluasi kondisi AND</strong>
            </div>
            <div class="spec-item">
                <span>Prioritas Hasil</span>
                <strong>Urut jumlah aturan cocok</strong>
            </div>
        </div>
    </article>

    <article class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">
                    <?= ViewHelper::icon('sparkles', 19) ?>
                    <span>Natural Language Processing (NLP)</span>
                </h2>
                <p class="card-subtitle">Ekstraksi gejala dari teks keluhan bahasa Indonesia.</p>
            </div>
            <span class="badge badge-blue">8 Tahap</span>
        </div>

        <p style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.7;">
            Modul <code>NLPProcessor.php</code> memungkinkan pengguna awam menuliskan keluhan smartphone secara bebas.
            Setiap masukan melewati delapan tahapan preprocessing terstruktur sebelum dipetakan ke kode gejala resmi
            pada basis pengetahuan.
        </p>

        <div class="pipeline-tags">
            <span class="badge badge-cyan">1. Parsing</span>
            <span class="badge">2. Lexical Analysis</span>
            <span class="badge">3. Stopword Removal</span>
            <span class="badge badge-cyan">4. Phrase Detection</span>
            <span class="badge">5. Lemmatization</span>
            <span class="badge">6. Weighting (TF)</span>
            <span class="badge">7. Indexing</span>
            <span class="badge badge-emerald">8. Mapping Gejala</span>
        </div>
    </article>
</section>

<section class="card" style="margin-bottom: 22px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">
                <?= ViewHelper::icon('database', 19) ?>
                <span>Struktur Basis Pengetahuan &amp; Teknologi</span>
            </h2>
            <p class="card-subtitle">Ringkasan implementasi teknis tanpa ketergantungan database eksternal maupun build tools.</p>
        </div>
    </div>

    <div class="spec-list spec-list--4">
        <div class="spec-item">
            <span>Backend Runtime</span>
            <strong>PHP Native 8.4+</strong>
        </div>
        <div class="spec-item">
            <span>Penyimpanan Data</span>
            <strong>JSON (knowledge.json)</strong>
        </div>
        <div class="spec-item">
            <span>Frontend Stack</span>
            <strong>HTML + Vanilla CSS &amp; JS</strong>
        </div>
        <div class="spec-item">
            <span>Cakupan Pengetahuan</span>
            <strong><?= ViewHelper::e(count($gejala)) ?>G / <?= ViewHelper::e(count($kerusakan)) ?>K / <?= ViewHelper::e(count($aturan)) ?>R</strong>
        </div>
    </div>
</section>

<section class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">
                <?= ViewHelper::icon('users', 19) ?>
                <span>Tim &amp; Informasi Proyek</span>
            </h2>
            <p class="card-subtitle">Proyek Tugas Akhir Mata Kuliah Sistem Pakar — Implementasi Diagnosa Kerusakan Smartphone.</p>
        </div>
        <span class="badge">Proyek Akademik</span>
    </div>

    <div class="team-grid">
        <div class="team-card">
            <strong>Knowledge Engineering &amp; Rule Base</strong>
            <span>Perancangan 50 gejala, 26 kategori kerusakan, pertanyaan lanjutan, dan 40 aturan IF-THEN.</span>
        </div>
        <div class="team-card">
            <strong>Inference &amp; NLP Processing</strong>
            <span>Pengembangan mesin Forward Chaining (PHP &amp; Python) serta pipeline NLP bahasa alami 8 tahap.</span>
        </div>
        <div class="team-card">
            <strong>Antarmuka Web &amp; UX</strong>
            <span>Desain dashboard dark-mode responsif tanpa login agar mudah diakses untuk simulasi dan presentasi.</span>
        </div>
    </div>
</section>
