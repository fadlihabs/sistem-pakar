<?php

declare(strict_types=1);

/**
 * @var string $step
 * @var string|null $error
 * @var array<string, string> $gejala
 * @var array<int, string> $selectedSymptoms
 * @var array<int, array<string, string>> $followUpQuestions
 * @var array<string, mixed>|null $result
 * @var array<string, mixed>|null $nlpResult
 * @var string $nlpInput
 * @var array<string, array<string, mixed>> $categoryDistribution
 * @var string $searchQuery
 */

$categoryDefs = ViewHelper::categoryDefinitions();
?>

<div class="page-header">
    <div>
        <h1>Konsultasi Diagnosis Kerusakan Smartphone</h1>
        <p>Masukkan keluhan dalam bahasa alami (NLP) atau pilih gejala secara manual, lalu lanjutkan ke pertanyaan konfirmasi.</p>
    </div>

    <?php if ($step !== 'select' || !empty($selectedSymptoms) || $nlpResult !== null): ?>
        <form method="post" action="index.php?page=diagnosis">
            <input type="hidden" name="action" value="reset">
            <button type="submit" class="btn btn-secondary">
                <?= ViewHelper::icon('refresh', 16) ?>
                <span>Reset Konsultasi</span>
            </button>
        </form>
    <?php endif; ?>
</div>

<!-- Progress Stepper -->
<nav class="stepper" aria-label="Tahapan Diagnosis">
    <div class="stepper-item <?= $step === 'select' ? 'is-active' : 'is-done' ?>">
        <span class="stepper-item__num">
            <?= $step === 'select' ? '1' : ViewHelper::icon('check', 14) ?>
        </span>
        <span class="stepper-item__text">
            <strong>1. Pilih Gejala / NLP</strong>
            <span>Input keluhan atau gejala</span>
        </span>
    </div>

    <div class="stepper-item <?= $step === 'follow-up' ? 'is-active' : ($step === 'result' ? 'is-done' : '') ?>">
        <span class="stepper-item__num">
            <?= $step === 'result' ? ViewHelper::icon('check', 14) : '2' ?>
        </span>
        <span class="stepper-item__text">
            <strong>2. Pertanyaan Lanjutan</strong>
            <span>Konfirmasi gejala terkait</span>
        </span>
    </div>

    <div class="stepper-item <?= $step === 'result' ? 'is-active' : '' ?>">
        <span class="stepper-item__num">3</span>
        <span class="stepper-item__text">
            <strong>3. Hasil Diagnosis</strong>
            <span>Kesimpulan &amp; penanganan</span>
        </span>
    </div>
</nav>

<?php if ($error !== null): ?>
    <div class="alert alert-error" role="alert">
        <?= ViewHelper::icon('damage', 18) ?>
        <span><?= ViewHelper::e($error) ?></span>
    </div>
<?php endif; ?>

<?php if ($step === 'select'): ?>
    <!-- NLP Input Section -->
    <section class="card nlp-panel">
        <div class="card-header">
            <div>
                <h2 class="card-title">
                    <?= ViewHelper::icon('sparkles', 19) ?>
                    <span>Analisis Keluhan dengan Bahasa Alami (NLP)</span>
                </h2>
                <p class="card-subtitle">
                    Ceritakan masalah smartphone Anda secara bebas. Sistem akan mengekstrak gejala otomatis melalui 8 tahap preprocessing NLP.
                </p>
            </div>
            <span class="badge badge-cyan">Otomatis</span>
        </div>

        <form method="post" action="index.php?page=diagnosis" data-loading-submit>
            <input type="hidden" name="action" value="analyze_nlp">
            <label for="nlpInput" class="sr-only" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);">Keluhan Smartphone</label>
            <textarea
                id="nlpInput"
                name="nlp_input"
                class="textarea-field"
                rows="3"
                placeholder="Contoh: HP saya cepat panas dan baterainya cepat habis, kadang restart sendiri"
            ><?= ViewHelper::e($nlpInput) ?></textarea>

            <div class="example-chips">
                <button type="button" class="example-chip" data-target="nlpInput" data-nlp-example="HP saya cepat panas dan baterainya cepat habis, kadang restart sendiri">
                    Cepat panas &amp; baterai boros
                </button>
                <button type="button" class="example-chip" data-target="nlpInput" data-nlp-example="Smartphone tidak dapat menyala dan tidak bisa dicas">
                    Mati total &amp; tidak bisa dicas
                </button>
                <button type="button" class="example-chip" data-target="nlpInput" data-nlp-example="Layar blank dan muncul garis pada layar">
                    Layar blank &amp; bergaris
                </button>
                <button type="button" class="example-chip" data-target="nlpInput" data-nlp-example="Aplikasi sering force close dan perangkat sangat lambat, muncul pesan memori penuh">
                    Force close &amp; memori penuh
                </button>
            </div>

            <div class="form-actions">
                <span style="font-size: 0.82rem; color: var(--text-muted);">
                    Atau lewati bagian ini untuk memilih gejala secara manual di bawah.
                </span>
                <button type="submit" class="btn btn-primary">
                    <?= ViewHelper::icon('sparkles', 16) ?>
                    <span>Analisis Keluhan dengan NLP</span>
                </button>
            </div>
        </form>

        <?php if ($nlpResult !== null): ?>
            <?php require dirname(__DIR__) . '/partials/nlp_results.php'; ?>
        <?php endif; ?>
    </section>

    <!-- Manual Symptom Selection Workspace -->
    <form method="post" action="index.php?page=diagnosis" id="manualDiagnosisForm" data-loading-submit>
        <input type="hidden" name="action" value="start_consultation">

        <div class="diagnosis-workspace">
            <section class="card">
                <div class="card-header">
                    <div>
                        <h2 class="card-title">
                            <?= ViewHelper::icon('symptom', 19) ?>
                            <span>Pilih Gejala Manual</span>
                        </h2>
                        <p class="card-subtitle">
                            Klik kartu gejala yang sesuai dengan kondisi smartphone Anda. Gunakan pencarian atau tab kategori untuk memfilter.
                        </p>
                    </div>
                    <span class="badge"><?= ViewHelper::e(count($gejala)) ?> Gejala</span>
                </div>

                <div class="filter-toolbar">
                    <div class="search-box">
                        <?= ViewHelper::icon('search', 17) ?>
                        <input
                            id="symptomSearch"
                            type="search"
                            value="<?= ViewHelper::e($searchQuery) ?>"
                            placeholder="Cari gejala berdasarkan kode atau kata kunci (contoh: G05, layar, baterai, sinyal)..."
                            aria-label="Cari gejala"
                        >
                    </div>

                    <div class="category-tabs" role="tablist" aria-label="Filter Kategori Gejala">
                        <button type="button" class="cat-tab is-active" data-category-tab="all">
                            <span>Semua</span>
                            <span class="cat-tab__count"><?= ViewHelper::e(count($gejala)) ?></span>
                        </button>
                        <?php foreach ($categoryDistribution as $catKey => $catMeta): ?>
                            <button type="button" class="cat-tab" data-category-tab="<?= ViewHelper::e($catKey) ?>">
                                <?= ViewHelper::icon((string) $catMeta['icon'], 14) ?>
                                <span><?= ViewHelper::e($catMeta['short']) ?></span>
                                <span class="cat-tab__count"><?= ViewHelper::e($catMeta['count']) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="symptom-grid" id="symptomGrid">
                    <?php foreach ($gejala as $kode => $nama): ?>
                        <?php
                        $catKey = ViewHelper::categorizeSymptom($nama);
                        $catInfo = $categoryDefs[$catKey] ?? $categoryDefs['fisik'];
                        $isChecked = in_array($kode, $selectedSymptoms, true);
                        ?>
                        <label
                            class="symptom-card<?= $isChecked ? ' is-selected' : '' ?>"
                            data-code="<?= ViewHelper::e($kode) ?>"
                            data-name="<?= ViewHelper::e($nama) ?>"
                            data-category="<?= ViewHelper::e($catKey) ?>"
                            data-filter="<?= ViewHelper::e(ViewHelper::lower($kode . ' ' . $nama . ' ' . $catInfo['label'])) ?>"
                        >
                            <input
                                type="checkbox"
                                name="symptoms[]"
                                value="<?= ViewHelper::e($kode) ?>"
                                <?= $isChecked ? 'checked' : '' ?>
                            >
                            <div class="symptom-card__top">
                                <div class="symptom-card__meta">
                                    <span class="symptom-card__icon">
                                        <?= ViewHelper::icon($catInfo['icon'], 16) ?>
                                    </span>
                                    <span class="code-badge"><?= ViewHelper::e($kode) ?></span>
                                </div>
                                <span class="symptom-card__check" aria-hidden="true">
                                    <?= ViewHelper::icon('check', 13) ?>
                                </span>
                            </div>
                            <span class="symptom-card__name"><?= ViewHelper::e($nama) ?></span>
                            <span class="symptom-card__cat"><?= ViewHelper::e($catInfo['label']) ?></span>
                        </label>
                    <?php endforeach; ?>

                    <div class="symptom-empty" id="symptomEmpty" style="display: none;">
                        Tidak ada gejala yang cocok dengan pencarian atau kategori yang dipilih.
                    </div>
                </div>
            </section>

            <!-- Sticky Summary Panel -->
            <aside class="card summary-sticky" aria-label="Ringkasan Pilihan Gejala">
                <div class="summary-count-row">
                    <div>
                        <h3 class="card-title" style="font-size: 1rem;">Ringkasan Pilihan</h3>
                        <p class="card-subtitle" style="font-size: 0.8rem;">Gejala siap dianalisis</p>
                    </div>
                    <span class="badge badge-cyan"><span id="selectedCount">0</span> dipilih</span>
                </div>

                <div class="summary-empty" id="summaryEmpty">
                    Belum ada gejala dipilih. Klik satu atau beberapa kartu gejala di sebelah kiri.
                </div>

                <div class="summary-chips" id="selectedChips"></div>

                <div class="summary-actions">
                    <button type="submit" class="btn btn-primary btn-block">
                        <span>Mulai Diagnosa</span>
                        <?= ViewHelper::icon('arrow-right', 16) ?>
                    </button>
                    <button type="button" id="clearSelectionBtn" class="btn btn-ghost btn-block btn-sm">
                        <?= ViewHelper::icon('trash', 15) ?>
                        <span>Reset Pilihan</span>
                    </button>
                </div>
            </aside>
        </div>
    </form>
<?php endif; ?>

<?php if ($step === 'follow-up'): ?>
    <section class="card">
        <div class="card-header">
            <div>
                <span class="badge badge-cyan" style="margin-bottom: 8px;">Langkah 2 dari 3</span>
                <h2 class="card-title">Pertanyaan Lanjutan</h2>
                <p class="card-subtitle">
                    Jawab pertanyaan konfirmasi berikut sesuai kondisi nyata smartphone agar mesin Forward Chaining menghasilkan diagnosis yang lebih akurat.
                </p>
            </div>
            <span class="badge"><?= ViewHelper::e(count($followUpQuestions)) ?> Pertanyaan</span>
        </div>

        <div class="facts-strip" aria-label="Gejala Awal Terpilih">
            <?php foreach ($selectedSymptoms as $kode): ?>
                <?php if (isset($gejala[$kode])): ?>
                    <span class="fact-pill">
                        <span class="code-badge"><?= ViewHelper::e($kode) ?></span>
                        <span><?= ViewHelper::e($gejala[$kode]) ?></span>
                    </span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <form method="post" action="index.php?page=diagnosis" data-loading-submit>
            <input type="hidden" name="action" value="finish_consultation">

            <div class="question-list">
                <?php foreach ($followUpQuestions as $index => $question): ?>
                    <?php $qCode = (string) ($question['kode'] ?? ''); ?>
                    <article class="question-card">
                        <div class="question-num">Q<?= ViewHelper::e($index + 1) ?></div>
                        <div class="question-text">
                            <h3><?= ViewHelper::e($question['pertanyaan'] ?? '') ?></h3>
                            <p>Kode gejala terkait: <span class="code-badge" style="margin-left: 4px;"><?= ViewHelper::e($qCode !== '' ? $qCode : '-') ?></span></p>
                        </div>
                        <div class="segmented-toggle" role="radiogroup" aria-label="Jawaban pertanyaan <?= ViewHelper::e($index + 1) ?>">
                            <label>
                                <input type="radio" name="follow_up[<?= ViewHelper::e($qCode) ?>]" value="yes">
                                <span>Ya</span>
                            </label>
                            <label>
                                <input type="radio" name="follow_up[<?= ViewHelper::e($qCode) ?>]" value="no" checked>
                                <span>Tidak</span>
                            </label>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="form-actions" style="margin-top: 22px; padding-top: 18px; border-top: 1px solid var(--border-subtle);">
                <button type="submit" form="backToSelectForm" class="btn btn-secondary">
                    <?= ViewHelper::icon('arrow-left', 16) ?>
                    <span>Ubah Pilihan Gejala</span>
                </button>
                <button type="submit" class="btn btn-primary btn-lg">
                    <span>Tampilkan Hasil Diagnosis</span>
                    <?= ViewHelper::icon('arrow-right', 17) ?>
                </button>
            </div>
        </form>

        <form id="backToSelectForm" method="post" action="index.php?page=diagnosis">
            <input type="hidden" name="action" value="back_to_select">
        </form>
    </section>
<?php endif; ?>

<?php if ($step === 'result' && is_array($result)): ?>
    <?php if ($nlpResult !== null): ?>
        <section class="card nlp-panel">
            <div class="card-header" style="margin-bottom: 6px;">
                <div>
                    <h2 class="card-title">
                        <?= ViewHelper::icon('sparkles', 19) ?>
                        <span>Hasil Analisis NLP</span>
                    </h2>
                    <p class="card-subtitle">
                        Keluhan: "<?= ViewHelper::e($nlpInput) ?>"
                    </p>
                </div>
                <span class="badge badge-cyan">NLP Mode</span>
            </div>
            <?php require dirname(__DIR__) . '/partials/nlp_results.php'; ?>
        </section>
    <?php endif; ?>

    <section class="card">
        <div class="card-header">
            <div>
                <span class="badge badge-emerald" style="margin-bottom: 8px;">Diagnosis Selesai</span>
                <h2 class="card-title">Hasil Diagnosis Awal</h2>
                <p class="card-subtitle">
                    Disusun berdasarkan kecocokan gejala dan evaluasi aturan pada mesin inferensi Forward Chaining.
                </p>
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="index.php?page=riwayat" class="btn btn-secondary btn-sm">
                    <?= ViewHelper::icon('history', 15) ?>
                    <span>Lihat Riwayat</span>
                </a>
                <form method="post" action="index.php?page=diagnosis">
                    <input type="hidden" name="action" value="reset">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <?= ViewHelper::icon('refresh', 15) ?>
                        <span>Konsultasi Baru</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="facts-strip" aria-label="Fakta Gejala Terkonfirmasi">
            <?php foreach (($result['facts'] ?? []) as $kode): ?>
                <?php if (isset($gejala[$kode])): ?>
                    <span class="fact-pill">
                        <span class="code-badge"><?= ViewHelper::e($kode) ?></span>
                        <span><?= ViewHelper::e($gejala[$kode]) ?></span>
                    </span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <?php $diagnoses = is_array($result['diagnoses'] ?? null) ? $result['diagnoses'] : []; ?>

        <?php if ($diagnoses === []): ?>
            <div class="empty-state">
                <div class="empty-state__icon">
                    <?= ViewHelper::icon('info', 26) ?>
                </div>
                <h3>Belum Ada Diagnosis yang Cocok</h3>
                <p>
                    Kombinasi gejala saat ini belum memenuhi kondisi aturan (IF-THEN) yang tersedia.
                    Coba tambahkan gejala yang lebih spesifik atau ulangi konsultasi.
                </p>
                <form method="post" action="index.php?page=diagnosis">
                    <input type="hidden" name="action" value="reset">
                    <button type="submit" class="btn btn-primary">
                        <?= ViewHelper::icon('refresh', 16) ?>
                        <span>Ulangi Konsultasi</span>
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="diagnosis-list">
                <?php foreach ($diagnoses as $index => $diagnosis): ?>
                    <?php
                    $isTop = $index === 0;
                    $matchedList = is_array($diagnosis['matched_gejala'] ?? null) ? $diagnosis['matched_gejala'] : [];
                    $ruleCount = (int) ($diagnosis['rule_count'] ?? 0);
                    ?>
                    <article class="diagnosis-card<?= $isTop ? ' diagnosis-card--top' : '' ?>">
                        <div class="diagnosis-card__head">
                            <div>
                                <div class="diagnosis-card__badges">
                                    <span class="badge <?= $isTop ? 'badge-cyan' : 'badge-amber' ?>">
                                        <?= $isTop ? 'Prioritas Utama' : 'Diagnosis Prioritas #' . ($index + 1) ?>
                                    </span>
                                    <span class="code-badge code-badge--damage">
                                        <?= ViewHelper::e($diagnosis['kode'] ?? '') ?>
                                    </span>
                                </div>
                                <h3><?= ViewHelper::e($diagnosis['nama'] ?? '') ?></h3>
                            </div>

                            <div class="diagnosis-card__badges">
                                <span class="badge badge-emerald">
                                    <?= ViewHelper::icon('check-circle', 14) ?>
                                    <span><?= ViewHelper::e(count($matchedList)) ?> gejala sesuai</span>
                                </span>
                                <span class="badge badge-violet">
                                    <?= ViewHelper::icon('rules', 14) ?>
                                    <span><?= ViewHelper::e($ruleCount) ?> aturan terpenuhi</span>
                                </span>
                            </div>
                        </div>

                        <div class="facts-strip" style="margin-bottom: 0;">
                            <?php foreach ($matchedList as $matchedCode): ?>
                                <span class="fact-pill">
                                    <span class="code-badge"><?= ViewHelper::e($matchedCode) ?></span>
                                    <span><?= ViewHelper::e($gejala[$matchedCode] ?? $matchedCode) ?></span>
                                </span>
                            <?php endforeach; ?>
                        </div>

                        <div class="diagnosis-sections">
                            <section class="diagnosis-box">
                                <h4>
                                    <?= ViewHelper::icon('book', 16) ?>
                                    <span>Penjelasan Diagnosis</span>
                                </h4>
                                <ul>
                                    <?php foreach (($diagnosis['solusi'] ?? []) as $item): ?>
                                        <li><?= ViewHelper::e($item) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </section>

                            <section class="diagnosis-box diagnosis-box--action">
                                <h4>
                                    <?= ViewHelper::icon('wrench', 16) ?>
                                    <span>Tindakan Pertama</span>
                                </h4>
                                <ul>
                                    <?php foreach (($diagnosis['tindakan_pertama'] ?? []) as $item): ?>
                                        <li><?= ViewHelper::e($item) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </section>

                            <section class="diagnosis-box diagnosis-box--prevent">
                                <h4>
                                    <?= ViewHelper::icon('shield', 16) ?>
                                    <span>Langkah Pencegahan</span>
                                </h4>
                                <ul>
                                    <?php foreach (($diagnosis['pencegahan'] ?? []) as $item): ?>
                                        <li><?= ViewHelper::e($item) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </section>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
