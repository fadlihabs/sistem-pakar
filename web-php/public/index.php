<?php

declare(strict_types=1);

if (!function_exists('mb_strtolower')) {
    function mb_strtolower(string $string, ?string $encoding = null): string
    {
        return strtolower($string);
    }
}

session_start();

$appDir = dirname(__DIR__) . '/app';

require_once $appDir . '/lib/KnowledgeBase.php';
require_once $appDir . '/lib/InferenceEngine.php';
require_once $appDir . '/lib/NLPProcessor.php';
require_once $appDir . '/lib/ViewHelper.php';

$knowledgeBase = new KnowledgeBase($appDir . '/data/knowledge.json');
$engine = new InferenceEngine($knowledgeBase);
$nlpProcessor = new NLPProcessor();

$gejala = $knowledgeBase->gejala();
$kerusakan = $knowledgeBase->kerusakan();
$aturan = $knowledgeBase->aturan();

$allowedPages = [
    'landing',
    'dashboard',
    'diagnosis',
    'gejala',
    'kerusakan',
    'aturan',
    'riwayat',
    'tentang',
];

$requestedPage = isset($_GET['page']) && is_string($_GET['page']) ? trim($_GET['page']) : 'landing';
$page = in_array($requestedPage, $allowedPages, true) ? $requestedPage : 'landing';
$searchQuery = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) && is_string($_POST['action']) ? trim($_POST['action']) : '';

    if ($action === 'reset') {
        unset(
            $_SESSION['selected_symptoms'],
            $_SESSION['follow_up_questions'],
            $_SESSION['diagnosis_result'],
            $_SESSION['diagnosis_step'],
            $_SESSION['nlp_result'],
            $_SESSION['nlp_input'],
            $_SESSION['diagnosis_method'],
            $_SESSION['last_recorded_diagnosis_hash'],
            $_SESSION['flash_error']
        );
        header('Location: index.php?page=diagnosis');
        exit;
    }

    if ($action === 'back_to_select') {
        $_SESSION['diagnosis_step'] = 'select';
        unset($_SESSION['diagnosis_result']);
        header('Location: index.php?page=diagnosis');
        exit;
    }

    if ($action === 'clear_history') {
        $_SESSION['diagnosis_history'] = [];
        unset($_SESSION['last_recorded_diagnosis_hash']);
        $_SESSION['flash_success'] = 'Seluruh riwayat diagnosis pada sesi ini telah dibersihkan.';
        header('Location: index.php?page=riwayat');
        exit;
    }

    if ($action === 'delete_history_item') {
        $targetId = isset($_POST['history_id']) && is_string($_POST['history_id']) ? trim($_POST['history_id']) : '';
        if ($targetId !== '' && isset($_SESSION['diagnosis_history']) && is_array($_SESSION['diagnosis_history'])) {
            $_SESSION['diagnosis_history'] = array_values(array_filter(
                $_SESSION['diagnosis_history'],
                static fn(array $item): bool => (string) ($item['id'] ?? '') !== $targetId
            ));
            $_SESSION['flash_success'] = 'Item riwayat diagnosis berhasil dihapus.';
        }
        header('Location: index.php?page=riwayat');
        exit;
    }

    if ($action === 'analyze_nlp') {
        $nlpInput = isset($_POST['nlp_input']) && is_string($_POST['nlp_input']) ? trim($_POST['nlp_input']) : '';

        if ($nlpInput === '') {
            $_SESSION['flash_error'] = 'Masukkan keluhan Anda dalam bentuk teks.';
            $_SESSION['diagnosis_step'] = 'select';
            header('Location: index.php?page=diagnosis');
            exit;
        }

        $_SESSION['nlp_input'] = $nlpInput;
        $nlpResult = $nlpProcessor->process($nlpInput);
        $_SESSION['nlp_result'] = $nlpResult;

        // Auto-select symptoms dari NLP
        $selectedSymptoms = $nlpProcessor->getSymptomCodes($nlpResult['mapping']);
        $_SESSION['selected_symptoms'] = $selectedSymptoms;
        $_SESSION['diagnosis_method'] = 'NLP';

        if ($selectedSymptoms === []) {
            unset($_SESSION['diagnosis_result'], $_SESSION['follow_up_questions']);
            $_SESSION['diagnosis_step'] = 'select';
        } else {
            $result = $engine->diagnose($selectedSymptoms);
            $_SESSION['diagnosis_result'] = $result;
            $_SESSION['follow_up_questions'] = [];
            $_SESSION['diagnosis_step'] = 'result';
            ViewHelper::recordDiagnosisHistory($result, $gejala, 'NLP', $nlpInput);
        }

        header('Location: index.php?page=diagnosis');
        exit;
    }

    if ($action === 'start_consultation') {
        $rawSymptoms = is_array($_POST['symptoms'] ?? null) ? $_POST['symptoms'] : [];
        $selectedSymptoms = array_values(array_filter(
            array_map(static fn(mixed $val): string => is_string($val) ? trim($val) : '', $rawSymptoms),
            static fn(string $value): bool => $value !== '' && isset($gejala[$value])
        ));

        $selectedSymptoms = array_values(array_unique($selectedSymptoms));

        if ($selectedSymptoms === []) {
            $_SESSION['flash_error'] = 'Pilih minimal satu gejala untuk memulai konsultasi.';
            $_SESSION['diagnosis_step'] = 'select';
            header('Location: index.php?page=diagnosis');
            exit;
        }

        $_SESSION['selected_symptoms'] = $selectedSymptoms;
        $_SESSION['diagnosis_method'] = 'Manual';
        unset($_SESSION['nlp_result'], $_SESSION['diagnosis_result']);

        $followUpQuestions = $engine->getFollowUpQuestions($selectedSymptoms);
        $_SESSION['follow_up_questions'] = $followUpQuestions;

        if ($followUpQuestions === []) {
            $result = $engine->diagnose($selectedSymptoms);
            $_SESSION['diagnosis_result'] = $result;
            $_SESSION['diagnosis_step'] = 'result';
            ViewHelper::recordDiagnosisHistory($result, $gejala, 'Manual');
        } else {
            $_SESSION['diagnosis_step'] = 'follow-up';
        }

        header('Location: index.php?page=diagnosis');
        exit;
    }

    if ($action === 'finish_consultation') {
        $selectedSymptoms = is_array($_SESSION['selected_symptoms'] ?? null) ? $_SESSION['selected_symptoms'] : [];
        $followUpQuestions = is_array($_SESSION['follow_up_questions'] ?? null) ? $_SESSION['follow_up_questions'] : [];
        $answers = is_array($_POST['follow_up'] ?? null) ? $_POST['follow_up'] : [];

        foreach ($followUpQuestions as $question) {
            $questionCode = (string) ($question['kode'] ?? '');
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
        $_SESSION['diagnosis_step'] = 'result';

        $method = is_string($_SESSION['diagnosis_method'] ?? null) ? $_SESSION['diagnosis_method'] : 'Manual';
        $nlpInput = is_string($_SESSION['nlp_input'] ?? null) ? $_SESSION['nlp_input'] : '';
        ViewHelper::recordDiagnosisHistory($result, $gejala, $method, $method === 'NLP' ? $nlpInput : '');

        header('Location: index.php?page=diagnosis');
        exit;
    }
}

// Prepare View State
$error = is_string($_SESSION['flash_error'] ?? null) ? $_SESSION['flash_error'] : null;
$flashSuccess = is_string($_SESSION['flash_success'] ?? null) ? $_SESSION['flash_success'] : null;
unset($_SESSION['flash_error'], $_SESSION['flash_success']);

$selectedSymptoms = is_array($_SESSION['selected_symptoms'] ?? null) ? $_SESSION['selected_symptoms'] : [];
$followUpQuestions = is_array($_SESSION['follow_up_questions'] ?? null) ? $_SESSION['follow_up_questions'] : [];
$result = is_array($_SESSION['diagnosis_result'] ?? null) ? $_SESSION['diagnosis_result'] : null;
$nlpResult = is_array($_SESSION['nlp_result'] ?? null) ? $_SESSION['nlp_result'] : null;
$nlpInput = is_string($_SESSION['nlp_input'] ?? null) ? $_SESSION['nlp_input'] : '';
$diagnosisHistory = is_array($_SESSION['diagnosis_history'] ?? null) ? $_SESSION['diagnosis_history'] : [];

$step = is_string($_SESSION['diagnosis_step'] ?? null) ? $_SESSION['diagnosis_step'] : 'select';
if ($step === 'result' && $result === null) {
    $step = 'select';
} elseif ($step === 'follow-up' && $followUpQuestions === []) {
    $step = 'select';
}

$pageMeta = ViewHelper::pageMeta($page);
$categoryDistribution = ViewHelper::categoryDistribution($gejala);
$rulesBySymptom = ViewHelper::countRulesBySymptom($aturan);
$rulesByDamage = ViewHelper::countRulesByDamage($aturan);

// Render Page
require $appDir . '/views/layouts/head.php';

if ($page === 'landing') {
    require $appDir . '/views/pages/landing.php';
} else {
    require $appDir . '/views/layouts/shell_start.php';
    require $appDir . '/views/pages/' . $page . '.php';
    require $appDir . '/views/layouts/shell_end.php';
}
