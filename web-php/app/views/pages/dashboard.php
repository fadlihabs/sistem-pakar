<?php

declare(strict_types=1);

/**
 * @var array<string, string> $gejala
 * @var array<string, array<string, mixed>> $kerusakan
 * @var array<int, array<string, mixed>> $aturan
 * @var array<int, array<string, mixed>> $diagnosisHistory
 * @var array<string, array<string, mixed>> $categoryDistribution
 * @var string $nlpInput
 */

$totalGejala = count($gejala);
$totalKerusakan = count($kerusakan);
$totalAturan = count($aturan);
$totalRiwayat = count($diagnosisHistory);
?>

<section class="dashboard-banner">
    <div class="dashboard-banner__copy">
        <span class="badge badge-cyan">Sistem Pakar &bull; Forward Chaining &amp; NLP</span>
        <h1>Ringkasan Sistem Pakar Smartphone</h1>
        <p>
            Pantau basis pengetahuan gejala, jenis kerusakan, dan aturan inferensi yang aktif.
            Jalankan konsultasi diagnosis melalui input bahasa alami (NLP) maupun pemilihan gejala manual
            untuk memperoleh analisis kerusakan awal dan langkah penanganan.
        </p>
    </div>

    <div class="dashboard-banner__cta">
        <span class="dashboard-banner__cta-label">Aksi Utama</span>
        <h2>Konsultasi Diagnosis Interaktif</h2>
        <div class="dashboard-banner__cta-meta">
            <?= ViewHelper::icon('symptom', 16) ?>
            <span><?= ViewHelper::e($totalGejala) ?> gejala &bull; <?= ViewHelper::e($totalAturan) ?> aturan aktif</span>
        </div>
        <a href="index.php?page=diagnosis" class="btn btn-primary btn-block">
            <span>Mulai Diagnosis Sekarang</span>
            <?= ViewHelper::icon('arrow-right', 17) ?>
        </a>
    </div>
</section>

<section class="kpi-grid" aria-label="Ringkasan Metrik Sistem">
    <article class="kpi-card">
        <div class="kpi-card__top">
            <span class="kpi-card__label">Total Gejala</span>
            <span class="kpi-card__icon"><?= ViewHelper::icon('symptom', 19) ?></span>
        </div>
        <div class="kpi-card__value"><?= ViewHelper::e($totalGejala) ?></div>
        <div class="kpi-card__foot">
            <span>Indikator di knowledge.json</span>
            <a href="index.php?page=gejala">Lihat semua</a>
        </div>
    </article>

    <article class="kpi-card">
        <div class="kpi-card__top">
            <span class="kpi-card__label">Basis Kerusakan</span>
            <span class="kpi-card__icon kpi-card__icon--blue"><?= ViewHelper::icon('damage', 19) ?></span>
        </div>
        <div class="kpi-card__value"><?= ViewHelper::e($totalKerusakan) ?></div>
        <div class="kpi-card__foot">
            <span>Kategori solusi &amp; tindakan</span>
            <a href="index.php?page=kerusakan">Lihat semua</a>
        </div>
    </article>

    <article class="kpi-card">
        <div class="kpi-card__top">
            <span class="kpi-card__label">Aturan Inference (Rules)</span>
            <span class="kpi-card__icon kpi-card__icon--violet"><?= ViewHelper::icon('rules', 19) ?></span>
        </div>
        <div class="kpi-card__value"><?= ViewHelper::e($totalAturan) ?></div>
        <div class="kpi-card__foot">
            <span>Aturan IF-THEN aktif</span>
            <a href="index.php?page=aturan">Lihat aturan</a>
        </div>
    </article>

    <article class="kpi-card">
        <div class="kpi-card__top">
            <span class="kpi-card__label">Riwayat Diagnosis</span>
            <span class="kpi-card__icon kpi-card__icon--emerald"><?= ViewHelper::icon('history', 19) ?></span>
        </div>
        <div class="kpi-card__value"><?= ViewHelper::e($totalRiwayat) ?></div>
        <div class="kpi-card__foot">
            <span>Tersimpan pada sesi aktif</span>
            <a href="index.php?page=riwayat">Buka riwayat</a>
        </div>
    </article>
</section>

<section class="dashboard-grid">
    <div class="dashboard-stack">
        <!-- Akses Cepat Analisis Keluhan NLP -->
        <article class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">
                        <?= ViewHelper::icon('sparkles', 19) ?>
                        <span>Akses Cepat Analisis Keluhan NLP</span>
                    </h2>
                    <p class="card-subtitle">
                        Tuliskan keluhan smartphone dengan bahasa alami untuk langsung dianalisis oleh modul NLPProcessor dan Forward Chaining.
                    </p>
                </div>
                <span class="badge badge-cyan">NLP Engine</span>
            </div>

            <form method="post" action="index.php?page=diagnosis" data-loading-submit>
                <input type="hidden" name="action" value="analyze_nlp">
                <label for="dashboardNlpInput" class="sr-only" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);">Keluhan Smartphone</label>
                <textarea
                    id="dashboardNlpInput"
                    name="nlp_input"
                    class="textarea-field"
                    rows="3"
                    placeholder="Contoh: HP saya cepat panas dan baterainya cepat habis, kadang restart sendiri"
                    required
                ><?= ViewHelper::e($nlpInput) ?></textarea>

                <div class="example-chips">
                    <button type="button" class="example-chip" data-target="dashboardNlpInput" data-nlp-example="HP saya cepat panas dan baterainya cepat habis, kadang mati sendiri">
                        Baterai boros &amp; panas
                    </button>
                    <button type="button" class="example-chip" data-target="dashboardNlpInput" data-nlp-example="Layar tidak merespon sentuhan dan touchscreen gerak sendiri">
                        Layar &amp; ghost touch
                    </button>
                    <button type="button" class="example-chip" data-target="dashboardNlpInput" data-nlp-example="Sinyal sering hilang dan kartu sim tidak terbaca">
                        Sinyal &amp; kartu SIM
                    </button>
                </div>

                <div class="form-actions">
                    <span style="font-size: 0.8rem; color: var(--text-muted);">
                        Hasil preprocessing 8 tahap akan ditampilkan pada halaman Diagnosis.
                    </span>
                    <button type="submit" class="btn btn-primary">
                        <?= ViewHelper::icon('sparkles', 16) ?>
                        <span>Analisis Keluhan</span>
                    </button>
                </div>
            </form>
        </article>

        <!-- Distribusi Kategori Gejala -->
        <article class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">
                        <?= ViewHelper::icon('layers', 19) ?>
                        <span>Distribusi Kategori Gejala</span>
                    </h2>
                    <p class="card-subtitle">
                        Pengelompokan otomatis berdasarkan <?= ViewHelper::e($totalGejala) ?> gejala aktual dari basis pengetahuan.
                    </p>
                </div>
                <a href="index.php?page=gejala" class="btn btn-ghost btn-sm">Detail Gejala</a>
            </div>

            <div class="dist-list">
                <?php foreach ($categoryDistribution as $cat): ?>
                    <div class="dist-item">
                        <div class="dist-item__head">
                            <span class="dist-item__label">
                                <span style="color: <?= ViewHelper::e($cat['color']) ?>; display: inline-flex;">
                                    <?= ViewHelper::icon((string) $cat['icon'], 16) ?>
                                </span>
                                <span><?= ViewHelper::e($cat['label']) ?></span>
                            </span>
                            <span class="dist-item__meta">
                                <?= ViewHelper::e($cat['count']) ?> gejala (<?= ViewHelper::e(number_format((float) $cat['percent'], 1)) ?>%)
                            </span>
                        </div>
                        <div class="dist-bar">
                            <div
                                class="dist-bar__fill"
                                style="width: <?= ViewHelper::e($cat['percent']) ?>%; background: <?= ViewHelper::e($cat['color']) ?>;"
                            ></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </article>
    </div>

    <!-- Right Column: Alur Diagnosis -->
    <aside class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">
                    <?= ViewHelper::icon('zap', 19) ?>
                    <span>Alur Diagnosis</span>
                </h2>
                <p class="card-subtitle">Tahapan konsultasi kerusakan smartphone di dalam sistem pakar.</p>
            </div>
        </div>

        <div class="flow-list">
            <div class="flow-step">
                <div class="flow-step__num">1</div>
                <div>
                    <h4>Input Keluhan NLP atau Pilih Gejala</h4>
                    <p>Gunakan kolom bahasa alami agar sistem memetakan gejala secara otomatis, atau centang langsung gejala berdasarkan kategori perangkat.</p>
                </div>
            </div>

            <div class="flow-step">
                <div class="flow-step__num">2</div>
                <div>
                    <h4>Jawab Pertanyaan Lanjutan</h4>
                    <p>Konfirmasikan gejala tambahan yang diajukan mesin inferensi secara dinamis untuk meningkatkan ketepatan pencocokan aturan.</p>
                </div>
            </div>

            <div class="flow-step">
                <div class="flow-step__num">3</div>
                <div>
                    <h4>Tinjau Hasil &amp; Saran Penanganan</h4>
                    <p>Periksa daftar kemungkinan kerusakan prioritas, penjelasan penyebab, tindakan pertama yang aman, serta langkah pencegahan.</p>
                </div>
            </div>
        </div>

        <div class="flow-tip">
            <p>
                <strong>Tips Penggunaan:</strong> Untuk kasus dengan beberapa keluhan sekaligus,
                pemilihan gejala manual memungkinkan Anda menjawab pertanyaan lanjutan sebelum kesimpulan akhir dihitung.
            </p>
            <a href="index.php?page=diagnosis" class="btn btn-primary btn-block">
                <?= ViewHelper::icon('diagnosis', 17) ?>
                <span>Buka Halaman Mulai Diagnosis</span>
            </a>
        </div>
    </aside>
</section>
