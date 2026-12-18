<?php

declare(strict_types=1);

/**
 * @var array<string, string> $gejala
 * @var array<string, int> $rulesBySymptom
 * @var array<string, array<string, mixed>> $categoryDistribution
 * @var string $searchQuery
 */

$categoryDefs = ViewHelper::categoryDefinitions();
?>

<div class="page-header">
    <div>
        <h1>Data Gejala</h1>
        <p>Daftar lengkap <?= ViewHelper::e(count($gejala)) ?> indikator gejala kerusakan smartphone dari basis pengetahuan.</p>
    </div>
    <a href="index.php?page=diagnosis" class="btn btn-primary">
        <?= ViewHelper::icon('diagnosis', 16) ?>
        <span>Gunakan untuk Diagnosis</span>
    </a>
</div>

<section class="card">
    <div class="table-toolbar">
        <div class="search-box">
            <?= ViewHelper::icon('search', 17) ?>
            <input
                id="tableSearch"
                type="search"
                value="<?= ViewHelper::e($searchQuery) ?>"
                placeholder="Cari kode atau nama gejala (contoh: G12, panas, layar)..."
                aria-label="Cari data gejala"
            >
        </div>

        <span class="badge badge-cyan">
            Menampilkan <strong id="filterCount"><?= ViewHelper::e(count($gejala)) ?></strong> dari <?= ViewHelper::e(count($gejala)) ?> gejala
        </span>
    </div>

    <div class="category-tabs" style="margin-bottom: 18px;" role="tablist" aria-label="Filter Kategori">
        <button type="button" class="cat-tab is-active" data-table-category="all">
            <span>Semua</span>
            <span class="cat-tab__count"><?= ViewHelper::e(count($gejala)) ?></span>
        </button>
        <?php foreach ($categoryDistribution as $catKey => $catMeta): ?>
            <button type="button" class="cat-tab" data-table-category="<?= ViewHelper::e($catKey) ?>">
                <?= ViewHelper::icon((string) $catMeta['icon'], 14) ?>
                <span><?= ViewHelper::e($catMeta['short']) ?></span>
                <span class="cat-tab__count"><?= ViewHelper::e($catMeta['count']) ?></span>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 100px;">Kode</th>
                    <th>Deskripsi Gejala</th>
                    <th style="width: 210px;">Kategori</th>
                    <th style="width: 140px;">Terkait Aturan</th>
                </tr>
            </thead>
            <tbody data-filter-container>
                <?php foreach ($gejala as $kode => $nama): ?>
                    <?php
                    $catKey = ViewHelper::categorizeSymptom($nama);
                    $catInfo = $categoryDefs[$catKey] ?? $categoryDefs['fisik'];
                    $ruleRefs = $rulesBySymptom[$kode] ?? 0;
                    ?>
                    <tr
                        data-filter-item
                        data-filter-cat="<?= ViewHelper::e($catKey) ?>"
                        data-filter-text="<?= ViewHelper::e(ViewHelper::lower($kode . ' ' . $nama . ' ' . $catInfo['label'])) ?>"
                    >
                        <td><span class="code-badge"><?= ViewHelper::e($kode) ?></span></td>
                        <td style="font-weight: 500;"><?= ViewHelper::e($nama) ?></td>
                        <td>
                            <span class="badge">
                                <span style="color: <?= ViewHelper::e($catInfo['color']) ?>; display: inline-flex;">
                                    <?= ViewHelper::icon($catInfo['icon'], 13) ?>
                                </span>
                                <span><?= ViewHelper::e($catInfo['label']) ?></span>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-violet"><?= ViewHelper::e($ruleRefs) ?> aturan</span>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <tr id="filterEmptyState" style="display: none;">
                    <td colspan="4" style="text-align: center; padding: 32px; color: var(--text-muted);">
                        Tidak ditemukan gejala yang sesuai dengan kata kunci pencarian.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
