<?php

declare(strict_types=1);

/**
 * @var array<string, mixed> $nlpResult
 * @var array<string, string> $gejala
 */
?>
<div class="nlp-results">
    <h3 class="nlp-results__title">
        <?= ViewHelper::icon('sparkles', 17) ?>
        <span>Pipeline Preprocessing NLP (8 Tahap)</span>
    </h3>

    <!-- 1. Parsing -->
    <details class="nlp-accordion" open>
        <summary>
            <span class="nlp-step-num">1</span>
            <span class="nlp-step-title">Parsing</span>
            <span class="badge badge-cyan"><?= ViewHelper::e(count($nlpResult['parsing'] ?? [])) ?> kalimat</span>
        </summary>
        <div class="nlp-accordion__body">
            <p class="nlp-step-desc">Memisahkan input keluhan menjadi kalimat-kalimat individual.</p>
            <?php foreach (($nlpResult['parsing'] ?? []) as $index => $sentence): ?>
                <div class="nlp-sentence-item">
                    <strong>Kalimat <?= ViewHelper::e($index + 1) ?>:</strong>
                    <span><?= ViewHelper::e($sentence) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </details>

    <!-- 2. Lexical Analysis -->
    <details class="nlp-accordion">
        <summary>
            <span class="nlp-step-num">2</span>
            <span class="nlp-step-title">Lexical Analysis</span>
            <span class="badge"><?= ViewHelper::e(count($nlpResult['lexical']['tokens'] ?? [])) ?> token</span>
        </summary>
        <div class="nlp-accordion__body">
            <p class="nlp-step-desc">Tokenization (pemisahan kata) dan Case Folding (konversi ke huruf kecil).</p>
            <div class="token-wrap">
                <?php foreach (($nlpResult['lexical']['tokens'] ?? []) as $token): ?>
                    <span class="token-chip"><?= ViewHelper::e($token) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </details>

    <!-- 3. Stopword Removal -->
    <details class="nlp-accordion">
        <summary>
            <span class="nlp-step-num">3</span>
            <span class="nlp-step-title">Stopword Removal</span>
            <span class="badge badge-blue"><?= ViewHelper::e(count($nlpResult['filtered'] ?? [])) ?> kata penting</span>
        </summary>
        <div class="nlp-accordion__body">
            <p class="nlp-step-desc">Menghilangkan kata-kata umum (stopwords) yang tidak relevan terhadap gejala.</p>
            <div class="token-wrap">
                <?php foreach (($nlpResult['filtered'] ?? []) as $token): ?>
                    <span class="token-chip token-chip--blue"><?= ViewHelper::e($token) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </details>

    <!-- 4. Phrase Detection -->
    <details class="nlp-accordion">
        <summary>
            <span class="nlp-step-num">4</span>
            <span class="nlp-step-title">Phrase Detection</span>
            <span class="badge badge-cyan"><?= ViewHelper::e(count($nlpResult['phrases'] ?? [])) ?> frasa</span>
        </summary>
        <div class="nlp-accordion__body">
            <p class="nlp-step-desc">Mendeteksi frasa atau pola gejala yang sesuai dengan kamus kata kunci.</p>
            <?php if (empty($nlpResult['phrases'])): ?>
                <p class="nlp-step-desc">Tidak ada frasa spesifik yang terdeteksi secara langsung.</p>
            <?php else: ?>
                <?php foreach ($nlpResult['phrases'] as $phrase): ?>
                    <div class="phrase-row">
                        <span class="token-chip token-chip--cyan">"<?= ViewHelper::e($phrase['phrase'] ?? '') ?>"</span>
                        <span style="color: var(--text-muted);">&rarr;</span>
                        <span class="code-badge"><?= ViewHelper::e($phrase['code'] ?? '') ?></span>
                        <span style="color: var(--text-secondary); font-size: 0.84rem;">
                            <?= ViewHelper::e($gejala[$phrase['code'] ?? ''] ?? '') ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </details>

    <!-- 5. Lemmatization -->
    <details class="nlp-accordion">
        <summary>
            <span class="nlp-step-num">5</span>
            <span class="nlp-step-title">Lemmatization</span>
            <span class="badge"><?= ViewHelper::e(count($nlpResult['lemmatization'] ?? [])) ?> lemma</span>
        </summary>
        <div class="nlp-accordion__body">
            <p class="nlp-step-desc">Normalisasi variasi kata ke bentuk dasar (lemma) sesuai konteks domain smartphone.</p>
            <div class="token-wrap">
                <?php foreach (($nlpResult['lemmatization'] ?? []) as $token): ?>
                    <span class="token-chip token-chip--emerald"><?= ViewHelper::e($token) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </details>

    <!-- 6. Weighting -->
    <details class="nlp-accordion">
        <summary>
            <span class="nlp-step-num">6</span>
            <span class="nlp-step-title">Weighting (Term Frequency)</span>
            <span class="badge"><?= ViewHelper::e(count($nlpResult['weighting'] ?? [])) ?> term</span>
        </summary>
        <div class="nlp-accordion__body">
            <p class="nlp-step-desc">Menghitung frekuensi kemunculan (TF) setiap term hasil lemmatization.</p>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Term</th>
                            <th>Frekuensi</th>
                            <th>Bobot Visual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($nlpResult['weighting'] ?? []) as $term => $freq): ?>
                            <tr>
                                <td><span class="token-chip"><?= ViewHelper::e((string) $term) ?></span></td>
                                <td><?= ViewHelper::e($freq) ?></td>
                                <td>
                                    <div class="weight-track">
                                        <div class="weight-fill" style="width: <?= ViewHelper::e(min(100, ((int) $freq) * 30)) ?>%;"></div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </details>

    <!-- 7. Indexing -->
    <details class="nlp-accordion">
        <summary>
            <span class="nlp-step-num">7</span>
            <span class="nlp-step-title">Indexing</span>
            <span class="badge"><?= ViewHelper::e(count($nlpResult['indexing'] ?? [])) ?> index</span>
        </summary>
        <div class="nlp-accordion__body">
            <p class="nlp-step-desc">Daftar term terindeks yang digunakan dalam proses pemetaan gejala.</p>
            <div class="token-wrap">
                <?php foreach (($nlpResult['indexing'] ?? []) as $idxTerm): ?>
                    <span class="token-chip token-chip--cyan"><?= ViewHelper::e($idxTerm) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </details>

    <!-- 8. Mapping Gejala -->
    <details class="nlp-accordion" open>
        <summary>
            <span class="nlp-step-num">8</span>
            <span class="nlp-step-title">Mapping Gejala</span>
            <span class="badge badge-emerald"><?= ViewHelper::e(count($nlpResult['mapping'] ?? [])) ?> gejala terdeteksi</span>
        </summary>
        <div class="nlp-accordion__body">
            <p class="nlp-step-desc">Hasil pemetaan dari keluaran NLP ke kode gejala pada basis pengetahuan.</p>
            <?php if (empty($nlpResult['mapping'])): ?>
                <div class="alert alert-info" style="margin-bottom: 0;">
                    <?= ViewHelper::icon('info', 18) ?>
                    <span>Tidak ada gejala yang terdeteksi secara otomatis. Silakan pilih gejala secara manual pada daftar di bawah.</span>
                </div>
            <?php else: ?>
                <div class="mapping-grid">
                    <?php foreach ($nlpResult['mapping'] as $map): ?>
                        <?php
                        $mapCode = (string) ($map['code'] ?? '');
                        $confidence = (string) ($map['confidence'] ?? 'medium');
                        ?>
                        <div class="mapping-card">
                            <div class="mapping-card__top">
                                <span class="code-badge"><?= ViewHelper::e($mapCode) ?></span>
                                <span class="badge <?= $confidence === 'high' ? 'badge-emerald' : 'badge-amber' ?>">
                                    <?= $confidence === 'high' ? 'High' : 'Medium' ?>
                                </span>
                            </div>
                            <div class="mapping-card__name">
                                <?= ViewHelper::e($gejala[$mapCode] ?? 'Tidak diketahui') ?>
                            </div>
                            <?php if (isset($map['matched_phrase'])): ?>
                                <div class="mapping-card__match">
                                    Frasa: "<?= ViewHelper::e($map['matched_phrase']) ?>"
                                </div>
                            <?php elseif (isset($map['matched_term'])): ?>
                                <div class="mapping-card__match">
                                    Term: "<?= ViewHelper::e($map['matched_term']) ?>"
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </details>
</div>
