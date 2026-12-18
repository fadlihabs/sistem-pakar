<?php

declare(strict_types=1);

final class ViewHelper
{
    public static function e(string|int|float|null $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /**
     * @return array<string, array{label: string, short: string, icon: string, color: string}>
     */
    public static function categoryDefinitions(): array
    {
        return [
            'daya' => [
                'label' => 'Daya & Baterai',
                'short' => 'Daya',
                'icon' => 'battery',
                'color' => '#22d3ee',
            ],
            'layar' => [
                'label' => 'Layar & Sentuhan',
                'short' => 'Layar',
                'icon' => 'smartphone',
                'color' => '#3b82f6',
            ],
            'multimedia' => [
                'label' => 'Audio & Kamera',
                'short' => 'Audio/Kamera',
                'icon' => 'camera',
                'color' => '#a78bfa',
            ],
            'jaringan' => [
                'label' => 'Jaringan & Konektivitas',
                'short' => 'Jaringan',
                'icon' => 'wifi',
                'color' => '#10b981',
            ],
            'sistem' => [
                'label' => 'Sistem & Penyimpanan',
                'short' => 'Sistem',
                'icon' => 'cpu',
                'color' => '#f59e0b',
            ],
            'fisik' => [
                'label' => 'Sensor & Fisik',
                'short' => 'Sensor/Fisik',
                'icon' => 'sliders',
                'color' => '#f472b6',
            ],
        ];
    }

    public static function lower(string $value): string
    {
        return function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
    }

    public static function categorizeSymptom(string $name): string
    {
        $lower = self::lower($name);

        $rules = [
            'layar' => ['layar', 'touchscreen', 'sentuhan', 'lcd'],
            'multimedia' => ['speaker', 'mikrofon', 'kamera', 'lensa', 'flash', 'headset', 'audio', 'suara'],
            'daya' => ['baterai', 'daya', 'charger', 'charging', 'panas', 'menyala', 'mati sendiri', 'komputer'],
            'jaringan' => ['sinyal', 'sim', 'wi-fi', 'wifi', 'bluetooth', 'gps', 'jaringan', 'sms'],
            'sistem' => ['restart', 'aplikasi', 'penyimpanan', 'booting', 'memori', 'iklan', 'pop-up', 'lambat'],
            'fisik' => ['tombol', 'getaran', 'sensor', 'fingerprint', 'proximity', 'wajah', 'face unlock', 'air'],
        ];

        foreach ($rules as $categoryKey => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($lower, $keyword)) {
                    return $categoryKey;
                }
            }
        }

        return 'fisik';
    }

    /**
     * @param array<string, string> $gejala
     * @return array<string, array{key: string, label: string, short: string, icon: string, color: string, count: int, percent: float, codes: array<int, string>}>
     */
    public static function categoryDistribution(array $gejala): array
    {
        $definitions = self::categoryDefinitions();
        $total = count($gejala);
        $grouped = [];

        foreach ($definitions as $key => $meta) {
            $grouped[$key] = [
                'key' => $key,
                'label' => $meta['label'],
                'short' => $meta['short'],
                'icon' => $meta['icon'],
                'color' => $meta['color'],
                'count' => 0,
                'percent' => 0.0,
                'codes' => [],
            ];
        }

        foreach ($gejala as $code => $name) {
            $cat = self::categorizeSymptom((string) $name);
            if (!isset($grouped[$cat])) {
                $cat = 'fisik';
            }
            $grouped[$cat]['count']++;
            $grouped[$cat]['codes'][] = (string) $code;
        }

        foreach ($grouped as &$item) {
            $item['percent'] = $total > 0 ? round(($item['count'] / $total) * 100, 1) : 0.0;
        }
        unset($item);

        uasort($grouped, static fn(array $a, array $b): int => $b['count'] <=> $a['count']);

        return $grouped;
    }

    /**
     * @param array<int, array<string, mixed>> $aturan
     * @return array<string, int>
     */
    public static function countRulesBySymptom(array $aturan): array
    {
        $counts = [];
        foreach ($aturan as $rule) {
            foreach (($rule['if'] ?? []) as $code) {
                $codeKey = (string) $code;
                $counts[$codeKey] = ($counts[$codeKey] ?? 0) + 1;
            }
        }
        return $counts;
    }

    /**
     * @param array<int, array<string, mixed>> $aturan
     * @return array<string, int>
     */
    public static function countRulesByDamage(array $aturan): array
    {
        $counts = [];
        foreach ($aturan as $rule) {
            $target = (string) ($rule['then'] ?? '');
            if ($target !== '') {
                $counts[$target] = ($counts[$target] ?? 0) + 1;
            }
        }
        return $counts;
    }

    /**
     * Record a finished diagnosis into $_SESSION['diagnosis_history'] without duplicating on refresh.
     *
     * @param array<string, mixed> $result
     * @param array<string, string> $gejala
     */
    public static function recordDiagnosisHistory(
        array $result,
        array $gejala,
        string $method,
        string $nlpInput = ''
    ): void {
        if (!isset($_SESSION['diagnosis_history']) || !is_array($_SESSION['diagnosis_history'])) {
            $_SESSION['diagnosis_history'] = [];
        }

        $facts = array_values(array_map('strval', $result['facts'] ?? []));
        $diagnoses = is_array($result['diagnoses'] ?? null) ? $result['diagnoses'] : [];

        $topDiagnosis = $diagnoses[0] ?? null;
        $signaturePayload = json_encode([
            'method' => $method,
            'facts' => $facts,
            'top' => $topDiagnosis['kode'] ?? 'NONE',
            'count' => count($diagnoses),
            'nlp' => $nlpInput,
        ]);
        $signature = hash('sha256', (string) $signaturePayload);

        if (($_SESSION['last_recorded_diagnosis_hash'] ?? '') === $signature) {
            return;
        }

        $factDetails = [];
        foreach ($facts as $code) {
            $factDetails[] = [
                'kode' => $code,
                'nama' => $gejala[$code] ?? $code,
            ];
        }

        $diagnosisSummary = [];
        foreach ($diagnoses as $item) {
            $diagnosisSummary[] = [
                'kode' => (string) ($item['kode'] ?? ''),
                'nama' => (string) ($item['nama'] ?? ''),
                'matched_count' => count($item['matched_gejala'] ?? []),
                'rule_count' => (int) ($item['rule_count'] ?? 0),
            ];
        }

        $entry = [
            'id' => bin2hex(random_bytes(6)),
            'timestamp' => date('d M Y, H:i'),
            'method' => $method,
            'nlp_input' => $nlpInput,
            'facts' => $factDetails,
            'diagnoses' => $diagnosisSummary,
            'top_kode' => $topDiagnosis !== null ? (string) ($topDiagnosis['kode'] ?? '') : null,
            'top_nama' => $topDiagnosis !== null ? (string) ($topDiagnosis['nama'] ?? '') : 'Belum ada diagnosis cocok',
        ];

        array_unshift($_SESSION['diagnosis_history'], $entry);
        $_SESSION['diagnosis_history'] = array_slice($_SESSION['diagnosis_history'], 0, 50);
        $_SESSION['last_recorded_diagnosis_hash'] = $signature;
    }

    /**
     * @return array{title: string, section: string, subtitle: string}
     */
    public static function pageMeta(string $page): array
    {
        return match ($page) {
            'landing' => [
                'title' => 'SisPak Smartphone — Sistem Pakar Diagnosa Kerusakan Smartphone',
                'section' => 'Beranda',
                'subtitle' => 'Forward Chaining & NLP',
            ],
            'dashboard' => [
                'title' => 'Dashboard — SisPak Smartphone',
                'section' => 'Dashboard',
                'subtitle' => 'Ringkasan Utama',
            ],
            'diagnosis' => [
                'title' => 'Mulai Diagnosis — SisPak Smartphone',
                'section' => 'Konsultasi',
                'subtitle' => 'Mulai Diagnosis',
            ],
            'gejala' => [
                'title' => 'Data Gejala — SisPak Smartphone',
                'section' => 'Basis Pengetahuan',
                'subtitle' => 'Data Gejala',
            ],
            'kerusakan' => [
                'title' => 'Data Kerusakan — SisPak Smartphone',
                'section' => 'Basis Pengetahuan',
                'subtitle' => 'Data Kerusakan',
            ],
            'aturan' => [
                'title' => 'Basis Aturan — SisPak Smartphone',
                'section' => 'Basis Pengetahuan',
                'subtitle' => 'Basis Aturan (Rules)',
            ],
            'riwayat' => [
                'title' => 'Riwayat Diagnosis — SisPak Smartphone',
                'section' => 'Aktivitas Sesi',
                'subtitle' => 'Riwayat Diagnosis',
            ],
            'tentang' => [
                'title' => 'Tentang Sistem — SisPak Smartphone',
                'section' => 'Informasi',
                'subtitle' => 'Tentang Sistem & Tim',
            ],
            default => [
                'title' => 'SisPak Smartphone',
                'section' => 'Dashboard',
                'subtitle' => 'Ringkasan Utama',
            ],
        };
    }

    public static function icon(string $name, int $size = 18, string $class = ''): string
    {
        $clsAttr = $class !== '' ? ' class="' . self::e($class) . '"' : '';
        $paths = match ($name) {
            'dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
            'stethoscope', 'diagnosis' => '<path d="M11 2v2"/><path d="M5 2v2"/><path d="M5 3H4a2 2 0 0 0-2 2v4a6 6 0 0 0 12 0V5a2 2 0 0 0-2-2h-1"/><path d="M8 15a6 6 0 0 0 12 0v-3"/><circle cx="20" cy="10" r="2"/>',
            'activity', 'symptom' => '<path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"/>',
            'alert-triangle', 'damage' => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
            'git-branch', 'rules' => '<line x1="6" x2="6" y1="3" y2="15"/><circle cx="18" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M18 9a9 9 0 0 1-9 9"/>',
            'clock', 'history' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
            'info' => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
            'home' => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
            'arrow-left' => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
            'arrow-right' => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
            'search' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
            'sparkles' => '<path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/><path d="M20 3v4"/><path d="M22 5h-4"/>',
            'smartphone' => '<rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/>',
            'battery' => '<rect width="16" height="10" x="2" y="7" rx="2" ry="2"/><line x1="22" x2="22" y1="11" y2="13"/><path d="m11 10-2 2h4l-2 2"/>',
            'camera' => '<path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/>',
            'wifi' => '<path d="M12 20h.01"/><path d="M2 8.82a15 15 0 0 1 20 0"/><path d="M5 12.859a10 10 0 0 1 14 0"/><path d="M8.5 16.429a5 5 0 0 1 7 0"/>',
            'cpu' => '<rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2"/><path d="M15 20v2"/><path d="M2 15h2"/><path d="M2 9h2"/><path d="M20 15h2"/><path d="M20 9h2"/><path d="M9 2v2"/><path d="M9 20v2"/>',
            'sliders' => '<line x1="21" x2="14" y1="4" y2="4"/><line x1="10" x2="3" y1="4" y2="4"/><line x1="21" x2="12" y1="12" y2="12"/><line x1="8" x2="3" y1="12" y2="12"/><line x1="21" x2="16" y1="20" y2="20"/><line x1="12" x2="3" y1="20" y2="20"/><line x1="14" x2="14" y1="2" y2="6"/><line x1="8" x2="8" y1="10" y2="14"/><line x1="16" x2="16" y1="18" y2="22"/>',
            'check' => '<polyline points="20 6 9 17 4 12"/>',
            'check-circle' => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
            'shield' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>',
            'wrench' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
            'book' => '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>',
            'menu' => '<line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>',
            'x' => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
            'trash' => '<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>',
            'refresh' => '<path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/>',
            'message' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
            'layers' => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
            'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
            'zap' => '<path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/>',
            'database' => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5V19A9 3 0 0 0 21 19V5"/><path d="M3 12A9 3 0 0 0 21 12"/>',
            'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
            default => '<circle cx="12" cy="12" r="9"/>',
        };

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="%d" height="%d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"%s>%s</svg>',
            $size,
            $size,
            $clsAttr,
            $paths
        );
    }
}
