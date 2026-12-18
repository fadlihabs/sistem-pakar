<?php

declare(strict_types=1);

/**
 * @var string $page
 * @var array{title: string, section: string, subtitle: string} $pageMeta
 * @var array<string, string> $gejala
 * @var array<string, array<string, mixed>> $kerusakan
 * @var array<int, array<string, mixed>> $aturan
 * @var array<int, array<string, mixed>> $diagnosisHistory
 * @var string $searchQuery
 */

$navItems = [
    'main' => [
        [
            'page' => 'dashboard',
            'label' => 'Dashboard',
            'icon' => 'dashboard',
            'badge' => null,
            'highlight' => false,
        ],
        [
            'page' => 'diagnosis',
            'label' => 'Mulai Diagnosis',
            'icon' => 'diagnosis',
            'badge' => null,
            'highlight' => true,
        ],
    ],
    'knowledge' => [
        [
            'page' => 'gejala',
            'label' => 'Data Gejala',
            'icon' => 'symptom',
            'badge' => count($gejala),
            'highlight' => false,
        ],
        [
            'page' => 'kerusakan',
            'label' => 'Data Kerusakan',
            'icon' => 'damage',
            'badge' => count($kerusakan),
            'highlight' => false,
        ],
        [
            'page' => 'aturan',
            'label' => 'Basis Aturan',
            'icon' => 'rules',
            'badge' => count($aturan),
            'highlight' => false,
        ],
    ],
    'system' => [
        [
            'page' => 'riwayat',
            'label' => 'Riwayat Diagnosis',
            'icon' => 'history',
            'badge' => count($diagnosisHistory),
            'highlight' => false,
        ],
        [
            'page' => 'tentang',
            'label' => 'Tentang Sistem',
            'icon' => 'info',
            'badge' => null,
            'highlight' => false,
        ],
    ],
];

$topbarSearchTarget = $page === 'diagnosis' ? 'diagnosis' : 'gejala';
?>
<div class="app-shell">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <aside class="sidebar" id="appSidebar" aria-label="Navigasi Utama">
        <div class="sidebar-brand">
            <a href="index.php?page=dashboard" class="brand-mark">
                <span class="brand-emblem">
                    <?= ViewHelper::icon('smartphone', 20) ?>
                </span>
                <span class="brand-text">
                    <strong>SISPAK SMARTPHONE</strong>
                    <span>Forward Chaining &amp; NLP</span>
                </span>
            </a>
            <button type="button" class="sidebar-close" id="sidebarCloseBtn" aria-label="Tutup menu navigasi">
                <?= ViewHelper::icon('x', 18) ?>
            </button>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section-label">Utama</div>
            <?php foreach ($navItems['main'] as $item): ?>
                <?php
                $isActive = $page === $item['page'];
                $classes = 'nav-item';
                if ($item['highlight']) {
                    $classes .= ' nav-item--highlight';
                }
                if ($isActive) {
                    $classes .= ' is-active';
                }
                ?>
                <a href="index.php?page=<?= ViewHelper::e($item['page']) ?>" class="<?= $classes ?>" <?= $isActive ? 'aria-current="page"' : '' ?>>
                    <span class="nav-item__left">
                        <?= ViewHelper::icon($item['icon'], 18) ?>
                        <span><?= ViewHelper::e($item['label']) ?></span>
                    </span>
                    <?php if ($item['badge'] !== null): ?>
                        <span class="nav-badge"><?= ViewHelper::e($item['badge']) ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>

            <div class="sidebar-section-label">Basis Pengetahuan</div>
            <?php foreach ($navItems['knowledge'] as $item): ?>
                <?php $isActive = $page === $item['page']; ?>
                <a href="index.php?page=<?= ViewHelper::e($item['page']) ?>" class="nav-item<?= $isActive ? ' is-active' : '' ?>" <?= $isActive ? 'aria-current="page"' : '' ?>>
                    <span class="nav-item__left">
                        <?= ViewHelper::icon($item['icon'], 18) ?>
                        <span><?= ViewHelper::e($item['label']) ?></span>
                    </span>
                    <?php if ($item['badge'] !== null): ?>
                        <span class="nav-badge"><?= ViewHelper::e($item['badge']) ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>

            <div class="sidebar-section-label">Sesi &amp; Informasi</div>
            <?php foreach ($navItems['system'] as $item): ?>
                <?php $isActive = $page === $item['page']; ?>
                <a href="index.php?page=<?= ViewHelper::e($item['page']) ?>" class="nav-item<?= $isActive ? ' is-active' : '' ?>" <?= $isActive ? 'aria-current="page"' : '' ?>>
                    <span class="nav-item__left">
                        <?= ViewHelper::icon($item['icon'], 18) ?>
                        <span><?= ViewHelper::e($item['label']) ?></span>
                    </span>
                    <?php if ($item['badge'] !== null): ?>
                        <span class="nav-badge"><?= ViewHelper::e($item['badge']) ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-footer">
            <a href="index.php?page=landing" class="sidebar-back-link">
                <?= ViewHelper::icon('home', 17) ?>
                <span>Kembali ke Landing Page</span>
            </a>
        </div>
    </aside>

    <div class="app-main">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="menu-toggle" id="sidebarOpenBtn" aria-label="Buka menu navigasi">
                    <?= ViewHelper::icon('menu', 20) ?>
                </button>
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <span class="breadcrumb-root"><?= ViewHelper::e($pageMeta['section']) ?></span>
                    <span class="breadcrumb-sep">/</span>
                    <span class="breadcrumb-current"><?= ViewHelper::e($pageMeta['subtitle']) ?></span>
                </nav>
            </div>

            <div class="topbar-right">
                <form method="get" action="index.php" class="topbar-search" role="search">
                    <input type="hidden" name="page" value="<?= ViewHelper::e($topbarSearchTarget) ?>">
                    <?= ViewHelper::icon('search', 16) ?>
                    <input
                        type="search"
                        id="topbarSearchInput"
                        name="q"
                        value="<?= ViewHelper::e($searchQuery) ?>"
                        placeholder="Cari gejala cepat (layar, baterai...)"
                        aria-label="Cari gejala cepat"
                    >
                </form>

                <a href="index.php?page=diagnosis" class="btn btn-primary btn-sm">
                    <?= ViewHelper::icon('diagnosis', 16) ?>
                    <span>Mulai Diagnosis</span>
                </a>
            </div>
        </header>

        <main class="app-content">
