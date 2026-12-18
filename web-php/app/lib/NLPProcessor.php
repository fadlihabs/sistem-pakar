<?php

declare(strict_types=1);

final class NLPProcessor
{
    private array $stopwords = [
        'saya', 'aku', 'ku', 'nya', 'dan', 'atau', 'yang', 'adalah', 'ini', 'itu',
        'di', 'ke', 'dari', 'untuk', 'pada', 'dengan', 'oleh', 'dalam', 'akan',
        'sudah', 'telah', 'sedang', 'lagi', 'juga', 'masih', 'pernah', 'bisa',
        'dapat', 'harus', 'mau', 'ingin', 'banget', 'nih', 'dong', 'sih', 'ya',
        'tidak', 'belum', 'jangan', 'kok', 'deh', 'lho', 'kan', 'kah', 'lah',
        'tuh', 'gak', 'nggak', 'ngga', 'ga', 'hp', 'smartphone', 'handphone',
        'ponsel', 'hape', 'gawai', 'perangkat', 'device'
    ];

    private array $symptomKeywords = [
        'G01' => ['tidak menyala', 'mati total', 'tidak hidup', 'tidak bisa nyala', 'tidak dapat menyala'],
        'G02' => ['tidak mengisi', 'tidak bisa dicas', 'tidak bisa charge', 'tidak bisa charging', 'tidak dapat mengisi daya'],
        'G03' => ['layar tidak respon', 'touchscreen tidak respon', 'sentuhan tidak respon', 'tidak merespon sentuhan'],
        'G04' => ['restart sendiri', 'restart tiba-tiba', 'reboot sendiri', 'mati hidup sendiri'],
        'G05' => ['baterai cepat habis', 'baterai boros', 'daya cepat habis', 'batre cepat habis'],
        'G06' => ['layar blank', 'layar gelap', 'layar hitam', 'layar mati'],
        'G07' => ['layar berkedip', 'layar kedip', 'layar flicker', 'layar berflicker'],
        'G08' => ['garis layar', 'muncul garis', 'ada garis', 'layar bergaris'],
        'G09' => ['ghost touch', 'layar gerak sendiri', 'touchscreen gerak sendiri', 'sentuhan sendiri'],
        'G10' => ['charger digerakkan', 'kabel digerakkan', 'charging harus digerakkan'],
        'G11' => ['persentase naik turun', 'baterai tidak stabil', 'persen naik turun', 'persentase tidak stabil'],
        'G12' => ['cepat panas', 'panas saat digunakan', 'overheat', 'kepanasan'],
        'G13' => ['panas saat dicas', 'panas saat charging', 'panas saat diisi'],
        'G14' => ['aplikasi force close', 'aplikasi crash', 'aplikasi keluar sendiri', 'app force close'],
        'G15' => ['penyimpanan penuh', 'storage penuh', 'memori penuh', 'ruang penyimpanan penuh'],
        'G16' => ['booting berhenti', 'stuck di logo', 'berhenti di logo', 'bootloop'],
        'G17' => ['tidak ada suara', 'speaker tidak bunyi', 'suara hilang', 'tidak bersuara'],
        'G18' => ['mikrofon tidak terdengar', 'suara tidak terdengar', 'mic tidak berfungsi'],
        'G19' => ['kamera tidak bisa dibuka', 'kamera error', 'kamera tidak berfungsi'],
        'G20' => ['kamera buram', 'hasil foto buram', 'foto tidak jelas', 'kamera tidak fokus'],
        'G21' => ['sinyal hilang', 'sinyal sering hilang', 'tidak ada sinyal', 'sinyal tidak stabil'],
        'G22' => ['sim tidak terbaca', 'kartu sim tidak terdeteksi', 'sim card error'],
        'G23' => ['wifi tidak bisa aktif', 'wifi tidak berfungsi', 'wifi error', 'tidak bisa nyalakan wifi'],
        'G24' => ['bluetooth tidak bisa aktif', 'bluetooth tidak berfungsi', 'bluetooth error'],
        'G25' => ['tombol power tidak berfungsi', 'tombol power rusak', 'power button error'],
        'G26' => ['tombol volume tidak berfungsi', 'tombol volume rusak', 'volume button error'],
        'G27' => ['getaran tidak berfungsi', 'vibrate tidak berfungsi', 'tidak bergetar'],
        'G28' => ['fingerprint tidak berfungsi', 'sidik jari tidak berfungsi', 'sensor sidik jari error'],
        'G29' => ['sensor proximity error', 'layar tidak mati saat telepon', 'proximity tidak berfungsi'],
        'G30' => ['face unlock tidak berfungsi', 'wajah tidak terdeteksi', 'face id error'],
        'G31' => ['pesan memori penuh', 'notifikasi memori penuh', 'muncul pesan storage penuh'],
        'G32' => ['pengisian lambat', 'charging lambat', 'dicas lambat', 'ngecas lama'],
        'G33' => ['port charging longgar', 'lubang charger longgar', 'konektor longgar'],
        'G34' => ['terkena air', 'kena air', 'kemasukan air', 'basah'],
        'G35' => ['speaker pecah', 'suara pecah', 'speaker berbunyi pecah'],
        'G36' => ['mikrofon kadang berfungsi', 'mic on off', 'mikrofon tidak stabil'],
        'G37' => ['lensa kotor', 'lensa berembun', 'kamera berembun'],
        'G38' => ['flash tidak menyala', 'lampu flash error', 'flash kamera mati'],
        'G39' => ['gps tidak akurat', 'lokasi tidak akurat', 'gps error'],
        'G40' => ['panggilan darurat', 'emergency call', 'hanya panggilan darurat'],
        'G41' => ['mati sendiri', 'shutdown sendiri', 'mati tiba-tiba'],
        'G42' => ['indikator charging hilang', 'tanda charging hilang', 'charging putus-putus'],
        'G43' => ['tidak terdeteksi komputer', 'tidak terbaca pc', 'usb tidak terdeteksi'],
        'G44' => ['suara headset tidak keluar', 'headphone tidak bunyi', 'earphone tidak berfungsi'],
        'G45' => ['jack audio longgar', 'lubang headset longgar', 'port audio longgar'],
        'G46' => ['lcd retak', 'layar pecah', 'layar retak', 'screen retak'],
        'G47' => ['noda hitam layar', 'layar ada noda', 'bercak hitam layar'],
        'G48' => ['iklan muncul sendiri', 'pop up sendiri', 'muncul iklan'],
        'G49' => ['sangat lambat', 'lemot', 'lag', 'perangkat lambat'],
        'G50' => ['tidak bisa sms', 'sms gagal', 'tidak bisa kirim sms']
    ];

    private array $stemRules = [
        // Prefix
        'meng' => '', 'men' => '', 'mem' => '', 'me' => '',
        'peng' => '', 'pen' => '', 'pem' => '', 'pe' => '',
        'di' => '', 'ter' => '', 'ke' => '', 'ber' => '',
        // Suffix
        'kan' => '', 'an' => '', 'i' => '', 'nya' => ''
    ];

    public function process(string $input): array
    {
        // 1. Parsing - pisahkan menjadi kalimat
        $parsing = $this->parsing($input);

        // 2. Lexical Analysis - tokenization & case folding
        $lexical = $this->lexicalAnalysis($parsing);

        // 3. Stopword Removal
        $filtered = $this->stopwordRemoval($lexical['tokens']);

        // 4. Phrase Detection
        $phrases = $this->phraseDetection($input);

        // 5. Lemmatization
        $lemmatization = $this->lemmatization($filtered);

        // 7. Weighting (Term Frequency)
        $weighting = $this->weighting($lemmatization);

        // 8. Indexing
        $indexing = $this->indexing($weighting);

        // 9. Mapping Gejala
        $mapping = $this->mappingGejala($phrases, $indexing);

        return [
            'parsing' => $parsing,
            'lexical' => $lexical,
            'filtered' => $filtered,
            'phrases' => $phrases,
            'lemmatization' => $lemmatization,
            'weighting' => $weighting,
            'indexing' => $indexing,
            'mapping' => $mapping,
            // 'type_term_table' removed (not using stemming)
        ];
    }

    private function parsing(string $input): array
    {
        // Pisahkan berdasarkan tanda baca kalimat
        $sentences = preg_split('/[.!?]+/', $input, -1, PREG_SPLIT_NO_EMPTY);
        return array_map('trim', array_filter($sentences));
    }

    private function lexicalAnalysis(array $sentences): array
    {
        $allTokens = [];
        
        foreach ($sentences as $sentence) {
            // Case folding - ubah ke lowercase
            $lower = mb_strtolower($sentence, 'UTF-8');
            
            // Tokenization - pisahkan kata
            $tokens = preg_split('/[\s,;:]+/', $lower, -1, PREG_SPLIT_NO_EMPTY);
            
            // Bersihkan karakter non-alfanumerik
            $tokens = array_map(function($token) {
                return preg_replace('/[^a-z0-9]/', '', $token);
            }, $tokens);
            
            $allTokens = array_merge($allTokens, array_filter($tokens));
        }

        return [
            'tokens' => $allTokens,
            'original' => implode(' ', $sentences)
        ];
    }

    private function stopwordRemoval(array $tokens): array
    {
        return array_values(array_filter($tokens, function($token) {
            return !in_array($token, $this->stopwords, true) && strlen($token) > 2;
        }));
    }

    private function phraseDetection(string $input): array
    {
        $input = mb_strtolower($input, 'UTF-8');
        $detected = [];

        foreach ($this->symptomKeywords as $code => $keywords) {
            foreach ($keywords as $keyword) {
                if (strpos($input, $keyword) !== false) {
                    $detected[] = [
                        'phrase' => $keyword,
                        'code' => $code
                    ];
                    break; // Ambil satu keyword per gejala
                }
            }
        }

        return $detected;
    }

    // Stemming helpers removed: using lemmatization only

    private function lemmatization(array $tokens): array
    {
        // Lemmatization sederhana - normalisasi ke bentuk dasar
        $lemmaMap = [
            'panas' => 'panas',
            'kepanasan' => 'panas',
            'panasan' => 'panas',
            'baterai' => 'baterai',
            'batre' => 'baterai',
            'batere' => 'baterai',
            'battery' => 'baterai',
            'layar' => 'layar',
            'screen' => 'layar',
            'lcd' => 'layar',
            'cepat' => 'cepat',
            'cepatnya' => 'cepat',
            'habis' => 'habis',
            'menghabis' => 'habis',
            'restart' => 'restart',
            'reboot' => 'restart',
            'mati' => 'mati',
            'mematikan' => 'mati',
            'hidup' => 'hidup',
            'menghidup' => 'hidup',
            'rusak' => 'rusak',
            'kerusakan' => 'rusak',
            'merusak' => 'rusak'
        ];

        return array_map(function($token) use ($lemmaMap) {
            return $lemmaMap[$token] ?? $token;
        }, $tokens);
    }

    private function weighting(array $terms): array
    {
        // Hitung Term Frequency (TF)
        $frequency = array_count_values($terms);
        arsort($frequency);
        return $frequency;
    }

    private function indexing(array $weighting): array
    {
        // Ambil term yang paling relevan (frekuensi > 0)
        return array_keys($weighting);
    }

    private function mappingGejala(array $phrases, array $indexTerms): array
    {
        $mappedSymptoms = [];

        // Mapping dari phrase detection (prioritas utama)
        foreach ($phrases as $phrase) {
            $mappedSymptoms[$phrase['code']] = [
                'code' => $phrase['code'],
                'matched_phrase' => $phrase['phrase'],
                'confidence' => 'high'
            ];
        }

        // Mapping tambahan dari index terms (prioritas kedua)
        foreach ($indexTerms as $term) {
            foreach ($this->symptomKeywords as $code => $keywords) {
                if (isset($mappedSymptoms[$code])) {
                    continue; // Skip jika sudah ada dari phrase detection
                }

                foreach ($keywords as $keyword) {
                    if (strpos($keyword, $term) !== false) {
                        $mappedSymptoms[$code] = [
                            'code' => $code,
                            'matched_term' => $term,
                            'confidence' => 'medium'
                        ];
                        break 2;
                    }
                }
            }
        }

        return array_values($mappedSymptoms);
    }

    // Type/term table generation removed (not using stemming)

    public function getSymptomCodes(array $mapping): array
    {
        return array_map(function($item) {
            return $item['code'];
        }, $mapping);
    }
}
