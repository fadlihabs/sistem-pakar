<?php

declare(strict_types=1);

/**
 * @var array<int, array<string, mixed>> $diagnosisHistory
 * @var string|null $flashSuccess
 */
?>

<div class="page-header">
    <div>
        <h1>Riwayat Diagnosis</h1>
        <p>Daftar hasil konsultasi yang dijalankan selama sesi browser aktif.</p>
    </div>

    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="index.php?page=diagnosis" class="btn btn-primary btn-sm">
            <?= ViewHelper::icon('diagnosis', 15) ?>
            <span>Diagnosis Baru</span>
        </a>

        <?php if (!empty($diagnosisHistory)): ?>
            <form method="post" action="index.php?page=riwayat">
                <input type="hidden" name="action" value="clear_history">
                <button type="submit" class="btn btn-danger btn-sm">
                    <?= ViewHelper::icon('trash', 15) ?>
                    <span>Bersihkan Riwayat</span>
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php if ($flashSuccess !== null): ?>
    <div class="alert alert-success" role="status">
        <?= ViewHelper::icon('check-circle', 18) ?>
        <span><?= ViewHelper::e($flashSuccess) ?></span>
    </div>
<?php endif; ?>

<div class="alert alert-info">
    <?= ViewHelper::icon('info', 18) ?>
    <span>
        <strong>Penyimpanan Sesi Sementara:</strong> Aplikasi ini berjalan tanpa akun/login.
        Seluruh riwayat diagnosis disimpan sementara di sesi browser (<code>$_SESSION</code>) dan akan terhapus otomatis saat sesi berakhir atau dibersihkan.
    </span>
</div>

<?php if (empty($diagnosisHistory)): ?>
    <section class="empty-state">
        <div class="empty-state__icon">
            <?= ViewHelper::icon('history', 26) ?>
        </div>
        <h3>Belum Ada Riwayat Diagnosis</h3>
        <p>
            Anda belum menyelesaikan konsultasi pada sesi ini. Mulai diagnosis menggunakan keluhan NLP
            atau pemilihan gejala manual untuk melihat ringkasan hasilnya di sini.
        </p>
        <a href="index.php?page=diagnosis" class="btn btn-primary">
            <?= ViewHelper::icon('diagnosis', 16) ?>
            <span>Mulai Diagnosis Sekarang</span>
        </a>
    </section>
<?php else: ?>
    <section class="history-list" aria-label="Daftar Riwayat Sesi">
        <?php foreach ($diagnosisHistory as $index => $entry): ?>
            <?php
            $entryId = (string) ($entry['id'] ?? '');
            $method = (string) ($entry['method'] ?? 'Manual');
            $timestamp = (string) ($entry['timestamp'] ?? '-');
            $topKode = $entry['top_kode'] ?? null;
            $topNama = (string) ($entry['top_nama'] ?? 'Belum ada diagnosis cocok');
            $facts = is_array($entry['facts'] ?? null) ? $entry['facts'] : [];
            $diagnoses = is_array($entry['diagnoses'] ?? null) ? $entry['diagnoses'] : [];
            $nlpText = (string) ($entry['nlp_input'] ?? '');
            ?>
            <article class="history-card">
                <div class="history-card__top">
                    <div>
                        <div class="history-card__meta">
                            <span class="badge <?= $method === 'NLP' ? 'badge-cyan' : 'badge-blue' ?>">
                                <?= ViewHelper::e($method === 'NLP' ? 'Input NLP' : 'Pilih Manual') ?>
                            </span>
                            <span><?= ViewHelper::e($timestamp) ?></span>
                            <span>&bull;</span>
                            <span><?= ViewHelper::e(count($facts)) ?> gejala</span>
                            <span>&bull;</span>
                            <span><?= ViewHelper::e(count($diagnoses)) ?> kandidat kerusakan</span>
                        </div>

                        <div class="history-card__result">
                            <?php if ($topKode !== null && $topKode !== ''): ?>
                                <span class="code-badge code-badge--damage" style="margin-right: 6px;">
                                    <?= ViewHelper::e($topKode) ?>
                                </span>
                            <?php endif; ?>
                            <span><?= ViewHelper::e($topNama) ?></span>
                        </div>
                    </div>

                    <form method="post" action="index.php?page=riwayat">
                        <input type="hidden" name="action" value="delete_history_item">
                        <input type="hidden" name="history_id" value="<?= ViewHelper::e($entryId) ?>">
                        <button type="submit" class="btn btn-ghost btn-sm" title="Hapus item riwayat ini">
                            <?= ViewHelper::icon('trash', 14) ?>
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>

                <?php if ($nlpText !== ''): ?>
                    <div class="history-card__nlp">
                        "<?= ViewHelper::e($nlpText) ?>"
                    </div>
                <?php endif; ?>

                <div class="facts-strip" style="margin-bottom: 0;">
                    <?php foreach ($facts as $fact): ?>
                        <span class="fact-pill">
                            <span class="code-badge"><?= ViewHelper::e($fact['kode'] ?? '') ?></span>
                            <span><?= ViewHelper::e($fact['nama'] ?? '') ?></span>
                        </span>
                    <?php endforeach; ?>
                </div>

                <?php if (count($diagnoses) > 1): ?>
                    <div style="font-size: 0.82rem; color: var(--text-secondary); padding-top: 8px; border-top: 1px solid var(--border-subtle);">
                        <strong>Kandidat lain:</strong>
                        <?php
                        $others = [];
                        foreach (array_slice($diagnoses, 1) as $other) {
                            $others[] = ($other['kode'] ?? '') . ' - ' . ($other['nama'] ?? '');
                        }
                        echo ViewHelper::e(implode(', ', $others));
                        ?>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
