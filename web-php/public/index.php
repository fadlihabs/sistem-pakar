<?php

declare(strict_types=1);

session_start();

require_once dirname(__DIR__) . '/app/lib/KnowledgeBase.php';
require_once dirname(__DIR__) . '/app/lib/InferenceEngine.php';
require_once dirname(__DIR__) . '/app/lib/NLPProcessor.php';

$knowledgeBase = new KnowledgeBase(dirname(__DIR__) . '/app/data/knowledge.json');
$engine = new InferenceEngine($knowledgeBase);
$nlpProcessor = new NLPProcessor();

$gejala = $knowledgeBase->gejala();
$error = null;
$step = 'select';
$selectedSymptoms = $_SESSION['selected_symptoms'] ?? [];
$followUpQuestions = $_SESSION['follow_up_questions'] ?? [];
$result = $_SESSION['diagnosis_result'] ?? null;
$nlpResult = $_SESSION['nlp_result'] ?? null;
$nlpInput = $_SESSION['nlp_input'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'reset') {
        $_SESSION = [];
        session_regenerate_id(true);
        header('Location: index.php');
        exit;
    }

    if ($action === 'analyze_nlp') {
        $nlpInput = trim($_POST['nlp_input'] ?? '');

        if ($nlpInput === '') {
            $error = 'Masukkan keluhan Anda dalam bentuk teks.';
        } else {
            $_SESSION['nlp_input'] = $nlpInput;
            $nlpResult = $nlpProcessor->process($nlpInput);
            $_SESSION['nlp_result'] = $nlpResult;
            
            // Auto-select symptoms dari NLP
            $selectedSymptoms = $nlpProcessor->getSymptomCodes($nlpResult['mapping']);
            $_SESSION['selected_symptoms'] = $selectedSymptoms;

            if ($selectedSymptoms === []) {
                unset($_SESSION['diagnosis_result'], $_SESSION['follow_up_questions']);
            } else {
                $result = $engine->diagnose($selectedSymptoms);
                $_SESSION['diagnosis_result'] = $result;
                $_SESSION['follow_up_questions'] = [];
                $step = 'result';
            }
        }
    }

    if ($action === 'start_consultation') {
        $selectedSymptoms = array_values(array_filter(
            array_map('trim', $_POST['symptoms'] ?? []),
            static fn(string $value): bool => $value !== ''
        ));

        $selectedSymptoms = array_values(array_unique($selectedSymptoms));

        if ($selectedSymptoms === []) {
            $error = 'Pilih minimal satu gejala untuk memulai konsultasi.';
        } else {
            $_SESSION['selected_symptoms'] = $selectedSymptoms;
            $followUpQuestions = $engine->getFollowUpQuestions($selectedSymptoms);
            $_SESSION['follow_up_questions'] = $followUpQuestions;
            unset($_SESSION['diagnosis_result']);

            if ($followUpQuestions === []) {
                $result = $engine->diagnose($selectedSymptoms);
                $_SESSION['diagnosis_result'] = $result;
                $step = 'result';
            } else {
                $step = 'follow-up';
            }
        }
    }

    if ($action === 'finish_consultation') {
        $selectedSymptoms = $_SESSION['selected_symptoms'] ?? [];
        $followUpQuestions = $_SESSION['follow_up_questions'] ?? [];
        $answers = $_POST['follow_up'] ?? [];

        foreach ($followUpQuestions as $question) {
            $questionCode = $question['kode'] ?? '';
            if ($questionCode === '') {
                continue;
            }

            if (($answers[$questionCode] ?? 'no') === 'yes' && !in_array($questionCode, $selectedSymptoms, true)) {
                $selectedSymptoms[] = $questionCode;
            }
        }

        $selectedSymptoms = array_values(array_unique($selectedSymptoms));
        $_SESSION['selected_symptoms'] = $selectedSymptoms;
        $result = $engine->diagnose($selectedSymptoms);
        $_SESSION['diagnosis_result'] = $result;
        $step = 'result';
    }
}

if ($result !== null && $step === 'select' && ($_SESSION['diagnosis_result'] ?? null) !== null) {
    $step = 'result';
}

function checkedState(string $code, array $selectedSymptoms): string
{
    return in_array($code, $selectedSymptoms, true) ? 'checked' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Diagnosa Kerusakan Smartphone</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="loading-overlay" id="loadingOverlay" aria-hidden="true">
        <div class="loading-core">
            <div class="loading-radar">
                <div class="loading-radar__ring"></div>
                <div class="loading-radar__ring loading-radar__ring--mid"></div>
                <div class="loading-radar__ring loading-radar__ring--outer"></div>
                <div class="loading-radar__sweep"></div>
                <div class="loading-radar__dot"></div>
            </div>
            <div class="loading-copy">
                <span>Memproses Konsultasi</span>
                <strong>Menganalisis gejala smartphone...</strong>
                <p>Sistem pakar sedang mencocokkan gejala dengan aturan diagnosis.</p>
            </div>
        </div>
    </div>

    <div class="page-shell">
        <header class="hero" data-animate="hero" data-tilt>
            <div class="hero-copy" data-animate="fade-up">
                <span class="eyebrow">Sistem Pakar Smartphone</span>
                <h1>Sistem Pakar Diagnosa Kerusakan Smartphone</h1>
                <p>
                    Aplikasi web ini digunakan untuk membantu diagnosis awal kerusakan smartphone
                    dengan metode <em>forward chaining</em>. Pengguna cukup memilih gejala,
                    menjawab pertanyaan lanjutan, lalu sistem akan menampilkan kemungkinan kerusakan,
                    tindakan pertama yang disarankan, dan langkah pencegahan ke depannya.
                </p>

                <div class="hero-stats">
                    <div class="stat-card">
                        <strong><?= count($gejala) ?></strong>
                        <span>Daftar Gejala</span>
                        
                    </div>
                </div>
            </div>

            <div class="hero-visual" data-animate="fade-left">
                <div class="device-shell">
                    <div class="device-screen">
                        <div class="scan-ring"></div>
                        <div class="device-copy">
                            <span>Konsultasi Diagnosis Interaktif</span>
                            <strong>Pemeriksaan Awal Smartphone</strong>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <nav class="progress-nav" data-animate="fade-up">
            <div class="progress-step <?= $step === 'select' ? 'is-active' : '' ?>">1. Pilih Gejala</div>
            <div class="progress-step <?= $step === 'follow-up' ? 'is-active' : '' ?>">2. Jawab Pertanyaan</div>
            <div class="progress-step <?= $step === 'result' ? 'is-active' : '' ?>">3. Lihat Hasil</div>
        </nav>

        <?php if ($error !== null): ?>
            <section class="alert-box"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></section>
        <?php endif; ?>

        <?php if ($step === 'select' || ($step === 'result' && $nlpResult !== null)): ?>
            <section class="panel" data-animate="panel" data-tilt>
                <div class="panel-head">
                    <div>
                        <span class="eyebrow"><?= $step === 'select' ? 'Langkah 1' : 'NLP' ?></span>
                        <h2><?= $step === 'select' ? 'Masukkan Keluhan Anda' : 'Hasil Analisis NLP' ?></h2>
                        <p>
                            <?= $step === 'select'
                                ? 'Ceritakan masalah smartphone Anda dengan bahasa alami, atau pilih gejala secara manual di bawah.'
                                : 'Berikut proses preprocessing sampai mapping gejala dari keluhan yang Anda masukkan.' ?>
                        </p>
                    </div>
                </div>

                <!-- NLP Input Section -->
                <div class="nlp-input-section">
                    <?php if ($step === 'select'): ?>
                    <form method="post" data-loading-submit>
                        <input type="hidden" name="action" value="analyze_nlp">
                        
                        <div class="nlp-input-wrapper">
                            <label for="nlpInput" class="nlp-label">
                                <span class="nlp-icon">💬</span>
                                <span>Ceritakan Keluhan Anda</span>
                            </label>
                            <textarea 
                                id="nlpInput" 
                                name="nlp_input" 
                                class="nlp-textarea" 
                                rows="4" 
                                placeholder="Contoh: HP saya cepat panas dan baterainya cepat habis, kadang restart sendiri"><?= htmlspecialchars($nlpInput, ENT_QUOTES, 'UTF-8') ?></textarea>
                            
                            <div class="nlp-actions">
                                <button class="nlp-btn" type="submit">
                                    <span>🔍</span>
                                    <span>Analisis Keluhan dengan NLP</span>
                                </button>
                            </div>
                        </div>
                    </form>
                    <?php endif; ?>

                    <?php if ($nlpResult !== null): ?>
                        <!-- NLP Results Accordion -->
                        <div class="nlp-results">
                            <h3 class="results-title">Hasil Preprocessing NLP</h3>

                            <!-- 1. Parsing -->
                            <details class="nlp-accordion" open>
                                <summary class="accordion-header">
                                    <span class="step-number">1</span>
                                    <span class="step-title">Parsing</span>
                                    <span class="step-badge"><?= count($nlpResult['parsing']) ?> kalimat</span>
                                </summary>
                                <div class="accordion-content">
                                    <p class="step-description">Memisahkan input menjadi kalimat-kalimat individual.</p>
                                    <div class="result-box">
                                        <?php foreach ($nlpResult['parsing'] as $index => $sentence): ?>
                                            <div class="result-item">
                                                <span class="item-label">Kalimat <?= $index + 1 ?>:</span>
                                                <span class="item-value"><?= htmlspecialchars($sentence, ENT_QUOTES, 'UTF-8') ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </details>

                            <!-- 2. Lexical Analysis -->
                            <details class="nlp-accordion">
                                <summary class="accordion-header">
                                    <span class="step-number">2</span>
                                    <span class="step-title">Lexical Analysis</span>
                                    <span class="step-badge"><?= count($nlpResult['lexical']['tokens']) ?> token</span>
                                </summary>
                                <div class="accordion-content">
                                    <p class="step-description">Tokenization (pemisahan kata) dan Case Folding (konversi ke huruf kecil).</p>
                                    <div class="result-box">
                                        <div class="token-list">
                                            <?php foreach ($nlpResult['lexical']['tokens'] as $token): ?>
                                                <span class="token-badge"><?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </details>

                            <!-- 3. Stopword Removal -->
                            <details class="nlp-accordion">
                                <summary class="accordion-header">
                                    <span class="step-number">3</span>
                                    <span class="step-title">Stopword Removal</span>
                                    <span class="step-badge"><?= count($nlpResult['filtered']) ?> kata penting</span>
                                </summary>
                                <div class="accordion-content">
                                    <p class="step-description">Menghilangkan kata-kata yang tidak penting (stopwords).</p>
                                    <div class="result-box">
                                        <div class="token-list">
                                            <?php foreach ($nlpResult['filtered'] as $token): ?>
                                                <span class="token-badge filtered"><?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </details>

                            <!-- 4. Phrase Detection -->
                            <details class="nlp-accordion">
                                <summary class="accordion-header">
                                    <span class="step-number">4</span>
                                    <span class="step-title">Phrase Detection</span>
                                    <span class="step-badge"><?= count($nlpResult['phrases']) ?> phrase</span>
                                </summary>
                                <div class="accordion-content">
                                    <p class="step-description">Mendeteksi frasa atau pola gejala yang relevan.</p>
                                    <div class="result-box">
                                        <?php if (empty($nlpResult['phrases'])): ?>
                                            <p class="empty-message">Tidak ada phrase spesifik terdeteksi.</p>
                                        <?php else: ?>
                                            <?php foreach ($nlpResult['phrases'] as $phrase): ?>
                                                <div class="phrase-item">
                                                    <span class="phrase-text">"<?= htmlspecialchars($phrase['phrase'], ENT_QUOTES, 'UTF-8') ?>"</span>
                                                    <span class="phrase-arrow">→</span>
                                                    <span class="phrase-code"><?= htmlspecialchars($phrase['code'], ENT_QUOTES, 'UTF-8') ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </details>

                            <!-- 5. Lemmatization -->
                            <details class="nlp-accordion">
                                <summary class="accordion-header">
                                    <span class="step-number">5</span>
                                    <span class="step-title">Lemmatization</span>
                                    <span class="step-badge"><?= count($nlpResult['lemmatization']) ?> lemma</span>
                                </summary>
                                <div class="accordion-content">
                                    <p class="step-description">Normalisasi kata ke bentuk dasar (lemma) dengan mempertimbangkan konteks.</p>
                                    <div class="result-box">
                                        <div class="token-list">
                                            <?php foreach ($nlpResult['lemmatization'] as $token): ?>
                                                <span class="token-badge lemma"><?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </details>

                            <!-- Type & Term Table removed per user preference (not using stemming) -->

                            <!-- 6. Weighting -->
                            <details class="nlp-accordion">
                                <summary class="accordion-header">
                                    <span class="step-number">6</span>
                                    <span class="step-title">Weighting (Term Frequency)</span>
                                    <span class="step-badge"><?= count($nlpResult['weighting']) ?> term</span>
                                </summary>
                                <div class="accordion-content">
                                    <p class="step-description">Menghitung frekuensi kemunculan setiap term (TF - Term Frequency).</p>
                                    <div class="table-wrapper">
                                        <table class="nlp-table">
                                            <thead>
                                                <tr>
                                                    <th>Term</th>
                                                    <th>Frequency</th>
                                                    <th>Weight</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($nlpResult['weighting'] as $term => $freq): ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($term, ENT_QUOTES, 'UTF-8') ?></td>
                                                        <td><?= $freq ?></td>
                                                        <td>
                                                            <div class="weight-bar" style="width: <?= min(100, $freq * 30) ?>%"></div>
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
                                <summary class="accordion-header">
                                    <span class="step-number">7</span>
                                    <span class="step-title">Indexing</span>
                                    <span class="step-badge"><?= count($nlpResult['indexing']) ?> index</span>
                                </summary>
                                <div class="accordion-content">
                                    <p class="step-description">Index terms yang akan digunakan untuk mapping gejala.</p>
                                    <div class="result-box">
                                        <div class="token-list">
                                            <?php foreach ($nlpResult['indexing'] as $index): ?>
                                                <span class="token-badge index"><?= htmlspecialchars($index, ENT_QUOTES, 'UTF-8') ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </details>

                            <!-- 8. Mapping Gejala -->
                            <details class="nlp-accordion" open>
                                <summary class="accordion-header">
                                    <span class="step-number">8</span>
                                    <span class="step-title">Mapping Gejala</span>
                                    <span class="step-badge success"><?= count($nlpResult['mapping']) ?> gejala terdeteksi</span>
                                </summary>
                                <div class="accordion-content">
                                    <p class="step-description">Hasil mapping dari NLP ke kode gejala sistem pakar.</p>
                                    <div class="result-box">
                                        <?php if (empty($nlpResult['mapping'])): ?>
                                            <p class="empty-message">Tidak ada gejala yang terdeteksi. Silakan pilih gejala secara manual di bawah.</p>
                                        <?php else: ?>
                                            <div class="mapping-grid">
                                                <?php foreach ($nlpResult['mapping'] as $map): ?>
                                                    <div class="mapping-card">
                                                        <div class="mapping-code"><?= htmlspecialchars($map['code'], ENT_QUOTES, 'UTF-8') ?></div>
                                                        <div class="mapping-name"><?= htmlspecialchars($gejala[$map['code']] ?? 'Unknown', ENT_QUOTES, 'UTF-8') ?></div>
                                                        <?php if (isset($map['matched_phrase'])): ?>
                                                            <div class="mapping-match">📝 "<?= htmlspecialchars($map['matched_phrase'], ENT_QUOTES, 'UTF-8') ?>"</div>
                                                        <?php endif; ?>
                                                        <div class="mapping-confidence confidence-<?= $map['confidence'] ?>">
                                                            <?= $map['confidence'] === 'high' ? '🟢 High' : '🟡 Medium' ?>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </details>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($step === 'select'): ?>
                <div class="section-divider">
                    <span>atau pilih gejala secara manual</span>
                </div>

                <div class="panel-head">
                    <div>
                        <h3>Pilih Gejala Manual</h3>
                        <p>Pilih satu atau beberapa gejala sesuai kondisi smartphone. Setelah itu, sistem akan menampilkan pertanyaan lanjutan yang paling relevan.</p>
                    </div>

                    <div class="toolbar">
                        <input id="symptomSearch" type="search" placeholder="Cari gejala, misalnya layar, baterai, sinyal">
                        <div class="selection-pill"><span id="selectedCount">0</span> gejala dipilih</div>
                    </div>
                </div>

                <form method="post" data-loading-submit>
                    <input type="hidden" name="action" value="start_consultation">

                    <div class="symptom-grid" id="symptomGrid">
                        <?php foreach ($gejala as $kode => $nama): ?>
                            <label class="symptom-card" data-filter="<?= htmlspecialchars(strtolower($kode . ' ' . $nama), ENT_QUOTES, 'UTF-8') ?>" data-animate="card">
                                <input type="checkbox" name="symptoms[]" value="<?= htmlspecialchars($kode, ENT_QUOTES, 'UTF-8') ?>" <?= checkedState($kode, $selectedSymptoms) ?>>
                                <span class="symptom-code"><?= htmlspecialchars($kode, ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="symptom-name"><?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="action-row">
                        <button class="primary-btn" type="submit">Lanjut ke Pertanyaan</button>
                    </div>
                </form>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <?php if ($step === 'follow-up'): ?>
            <section class="panel" data-animate="panel" data-tilt>
                <div class="panel-head">
                    <div>
                        <span class="eyebrow">Langkah 2</span>
                        <h2>Pertanyaan Lanjutan</h2>
                        <p>Jawab pertanyaan berikut sesuai kondisi yang benar-benar terjadi agar hasil diagnosis awal menjadi lebih akurat.</p>
                    </div>
                </div>

                <div class="selected-summary">
                    <?php foreach ($selectedSymptoms as $kode): ?>
                        <?php if (isset($gejala[$kode])): ?>
                            <span><?= htmlspecialchars($kode . ' - ' . $gejala[$kode], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <form method="post" data-loading-submit>
                    <input type="hidden" name="action" value="finish_consultation">

                    <div class="question-list">
                        <?php foreach ($followUpQuestions as $index => $question): ?>
                            <article class="question-card" data-animate="question-card">
                                <div class="question-number">Q<?= $index + 1 ?></div>
                                <div class="question-copy">
                                    <h3><?= htmlspecialchars($question['pertanyaan'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <p>Kode gejala lanjutan: <?= htmlspecialchars($question['kode'] ?? '-', ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                                <div class="toggle-group">
                                    <label>
                                        <input type="radio" name="follow_up[<?= htmlspecialchars($question['kode'], ENT_QUOTES, 'UTF-8') ?>]" value="yes">
                                        <span>Ya</span>
                                    </label>
                                    <label>
                                        <input type="radio" name="follow_up[<?= htmlspecialchars($question['kode'], ENT_QUOTES, 'UTF-8') ?>]" value="no" checked>
                                        <span>Tidak</span>
                                    </label>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="action-row">
                        <button class="primary-btn" type="submit">Tampilkan Diagnosis</button>
                    </div>
                </form>
            </section>
        <?php endif; ?>

        <?php if ($step === 'result' && is_array($result)): ?>
            <section class="panel" data-animate="panel" data-tilt>
                <div class="panel-head">
                    <div>
                        <span class="eyebrow">Langkah 3</span>
                        <h2>Hasil Diagnosis Awal</h2>
                        <p>Hasil berikut disusun berdasarkan kecocokan gejala dan aturan diagnosis pada sistem pakar berbasis <em>forward chaining</em>.</p>
                    </div>

                    <form method="post">
                        <input type="hidden" name="action" value="reset">
                        <button class="ghost-btn" type="submit">Konsultasi Baru</button>
                    </form>
                </div>

                <div class="selected-summary">
                    <?php foreach (($result['facts'] ?? []) as $kode): ?>
                        <?php if (isset($gejala[$kode])): ?>
                            <span><?= htmlspecialchars($kode . ' - ' . $gejala[$kode], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <?php if (($result['diagnoses'] ?? []) === []): ?>
                    <div class="empty-state">
                        <h3>Belum ada diagnosis yang cocok</h3>
                        <p>Sistem belum menemukan kecocokan aturan yang cukup. Coba ulangi konsultasi dengan memilih gejala yang lebih spesifik.</p>
                    </div>
                <?php else: ?>
                    <div class="diagnosis-stack">
                        <?php foreach ($result['diagnoses'] as $index => $diagnosis): ?>
                            <article class="diagnosis-card <?= $index === 0 ? 'is-top-diagnosis' : '' ?>" data-animate="diagnosis-card" data-tilt>
                                <div class="diagnosis-head">
                                    <div>
                                        <span class="rank-badge">Diagnosis Prioritas <?= $index + 1 ?></span>
                                        <h3><?= htmlspecialchars($diagnosis['kode'] . ' - ' . $diagnosis['nama'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    </div>
                                    <div class="match-pill"><?= count($diagnosis['matched_gejala']) ?> gejala sesuai</div>
                                </div>

                                <div class="tag-list">
                                    <?php foreach ($diagnosis['matched_gejala'] as $matched): ?>
                                        <span><?= htmlspecialchars($matched, ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php endforeach; ?>
                                </div>

                                <div class="diagnosis-columns">
                                    <section>
                                        <h4>Penjelasan Diagnosis</h4>
                                        <ul>
                                            <?php foreach ($diagnosis['solusi'] as $item): ?>
                                                <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </section>

                                    <section>
                                        <h4>Tindakan Pertama</h4>
                                        <ul>
                                            <?php foreach ($diagnosis['tindakan_pertama'] as $item): ?>
                                                <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </section>

                                    <section>
                                        <h4>Pencegahan</h4>
                                        <ul>
                                            <?php foreach ($diagnosis['pencegahan'] as $item): ?>
                                                <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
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
    </div>

    <script src="assets/js/app.js"></script>
</body>
</html>
