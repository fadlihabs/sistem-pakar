<?php

declare(strict_types=1);

/**
 * @var array<string, array<string, mixed>> $kerusakan
 * @var array<string, int> $rulesByDamage
 * @var string $searchQuery
 */
?>

<div class="page-header">
    <div>
        <h1>Data Kerusakan</h1>
        <p>Katalog <?= ViewHelper::e(count($kerusakan)) ?> jenis kerusakan smartphone beserta penjelasan, tindakan pertama, dan pencegahan.</p>
    </div>
    <a href="index.php?page=diagnosis" class="btn btn-primary">
        <?= ViewHelper::icon('diagnosis', 16) ?>
        <span>Mulai Diagnosis</span>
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
                placeholder="Cari kode atau jenis kerusakan (contoh: K01, baterai, LCD, bootloop)..."
                aria-label="Cari data kerusakan"
            >
        </div>

        <span class="badge badge-blue">
            Menampilkan <strong id="filterCount"><?= ViewHelper::e(count($kerusakan)) ?></strong> dari <?= ViewHelper::e(count($kerusakan)) ?> kerusakan
        </span>
    </div>

    <div class="damage-grid" data-filter-container>
        <?php foreach ($kerusakan as $kode => $item): ?>
            <?php
            $nama = (string) ($item['nama'] ?? $kode);
            $solusi = is_array($item['solusi'] ?? null) ? $item['solusi'] : [];
            $tindakan = is_array($item['tindakan_pertama'] ?? null) ? $item['tindakan_pertama'] : [];
            $pencegahan = is_array($item['pencegahan'] ?? null) ? $item['pencegahan'] : [];
            $ruleCount = $rulesByDamage[$kode] ?? 0;
            $excerpt = $solusi[0] ?? '';
            $searchText = ViewHelper::lower($kode . ' ' . $nama . ' ' . implode(' ', $solusi));
            ?>
            <article class="damage-card" data-filter-item data-filter-text="<?= ViewHelper::e($searchText) ?>">
                <div class="damage-card__head">
                    <div>
                        <span class="code-badge code-badge--damage"><?= ViewHelper::e($kode) ?></span>
                        <h3><?= ViewHelper::e($nama) ?></h3>
                    </div>
                    <span class="badge badge-violet"><?= ViewHelper::e($ruleCount) ?> aturan</span>
                </div>

                <?php if ($excerpt !== ''): ?>
                    <p class="damage-card__excerpt"><?= ViewHelper::e($excerpt) ?></p>
                <?php endif; ?>

                <details class="damage-details">
                    <summary>
                        <span>Lihat Detail Penjelasan, Tindakan &amp; Pencegahan</span>
                        <?= ViewHelper::icon('chevron-down', 15) ?>
                    </summary>

                    <div class="damage-details__body">
                        <div class="damage-details__group">
                            <h4>Penjelasan</h4>
                            <ul>
                                <?php foreach ($solusi as $point): ?>
                                    <li><?= ViewHelper::e($point) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="damage-details__group">
                            <h4>Tindakan Pertama</h4>
                            <ul>
                                <?php foreach ($tindakan as $point): ?>
                                    <li><?= ViewHelper::e($point) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="damage-details__group">
                            <h4>Langkah Pencegahan</h4>
                            <ul>
                                <?php foreach ($pencegahan as $point): ?>
                                    <li><?= ViewHelper::e($point) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </details>
            </article>
        <?php endforeach; ?>

        <div id="filterEmptyState" class="empty-state" style="display: none; grid-column: 1 / -1;">
            <h3>Data Kerusakan Tidak Ditemukan</h3>
            <p>Coba gunakan kata kunci pencarian lain seperti baterai, layar, kamera, atau jaringan.</p>
        </div>
    </div>
</section>
