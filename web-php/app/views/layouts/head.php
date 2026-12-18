<?php

declare(strict_types=1);

/**
 * @var array{title: string, section: string, subtitle: string} $pageMeta
 * @var string $page
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= ViewHelper::e($pageMeta['title']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?= $page === 'landing' ? 'landing-body' : '' ?>">
    <div class="loading-overlay" id="loadingOverlay" aria-hidden="true">
        <div class="loading-card">
            <div class="loading-spinner"></div>
            <span>Memproses Konsultasi</span>
            <strong>Menganalisis gejala smartphone...</strong>
            <p>Sistem pakar sedang menjalankan pemrosesan NLP dan inferensi Forward Chaining.</p>
        </div>
    </div>
