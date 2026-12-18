<?php

declare(strict_types=1);

/**
 * @var array<int, array<string, mixed>> $aturan
 * @var array<string, string> $gejala
 * @var array<string, array<string, mixed>> $kerusakan
 * @var string $searchQuery
 */
?>

<div class="page-header">
    <div>
        <h1>Basis Aturan (Rules)</h1>
        <p>Daftar <?= ViewHelper::e(count($aturan)) ?> aturan IF-THEN yang dievaluasi mesin inferensi Forward Chaining.</p>
    </div>
    <a href="index.php?page=diagnosis" class="btn btn-primary">
        <?= ViewHelper::icon('diagnosis', 16) ?>
        <span>Uji Aturan via Diagnosis</span>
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
                placeholder="Cari kode aturan (R01), gejala (G05), kerusakan (K01), atau penjelasan..."
                aria-label="Cari basis aturan"
            >
        </div>

        <span class="badge badge-violet">
            Menampilkan <strong id="filterCount"><?= ViewHelper::e(count($aturan)) ?></strong> dari <?= ViewHelper::e(count($aturan)) ?> aturan
        </span>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 90px;">Aturan</th>
                    <th style="min-width: 240px;">Kondisi (IF)</th>
                    <th style="min-width: 210px;">Kesimpulan (THEN)</th>
                    <th>Penjelasan</th>
                </tr>
            </thead>
            <tbody data-filter-container>
                <?php foreach ($aturan as $rule): ?>
                    <?php
                    $ruleCode = (string) ($rule['kode'] ?? '');
                    $conditions = is_array($rule['if'] ?? null) ? $rule['if'] : [];
                    $targetCode = (string) ($rule['then'] ?? '');
                    $targetName = (string) ($kerusakan[$targetCode]['nama'] ?? $targetCode);
                    $explanation = (string) ($rule['penjelasan'] ?? '');

                    $condNames = [];
                    foreach ($conditions as $cCode) {
                        $condNames[] = $cCode . ' ' . ($gejala[$cCode] ?? '');
                    }
                    $searchHaystack = ViewHelper::lower(
                        $ruleCode . ' ' . implode(' ', $condNames) . ' ' . $targetCode . ' ' . $targetName . ' ' . $explanation
                    );
                    ?>
                    <tr data-filter-item data-filter-text="<?= ViewHelper::e($searchHaystack) ?>">
                        <td><span class="code-badge code-badge--rule"><?= ViewHelper::e($ruleCode) ?></span></td>
                        <td>
                            <div class="rule-if-wrap">
                                <?php foreach ($conditions as $cIdx => $cCode): ?>
                                    <?php if ($cIdx > 0): ?>
                                        <span class="rule-op">AND</span>
                                    <?php endif; ?>
                                    <span class="code-badge" title="<?= ViewHelper::e($gejala[$cCode] ?? (string) $cCode) ?>">
                                        <?= ViewHelper::e($cCode) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                            <div style="margin-top: 6px; font-size: 0.78rem; color: var(--text-muted); line-height: 1.45;">
                                <?php
                                $labels = [];
                                foreach ($conditions as $cCode) {
                                    $labels[] = $gejala[$cCode] ?? (string) $cCode;
                                }
                                echo ViewHelper::e(implode(' + ', $labels));
                                ?>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-start;">
                                <span class="code-badge code-badge--damage"><?= ViewHelper::e($targetCode) ?></span>
                                <span style="font-weight: 600; font-size: 0.85rem;"><?= ViewHelper::e($targetName) ?></span>
                            </div>
                        </td>
                        <td style="color: var(--text-secondary); font-size: 0.85rem; line-height: 1.55;">
                            <?= ViewHelper::e($explanation) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <tr id="filterEmptyState" style="display: none;">
                    <td colspan="4" style="text-align: center; padding: 32px; color: var(--text-muted);">
                        Tidak ditemukan aturan yang cocok dengan kata kunci pencarian.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
