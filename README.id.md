[English](README.md) | **Bahasa Indonesia**

# SisPak Smartphone — Sistem Pakar Diagnosa Kerusakan Smartphone

Aplikasi sistem pakar berbasis web dan CLI untuk membantu diagnosis awal kerusakan perangkat keras maupun perangkat lunak smartphone menggunakan mesin inferensi **Forward Chaining** berbasis aturan (*rule-based* `IF-THEN`) yang terintegrasi dengan modul **Natural Language Processing (NLP)**. Dikembangkan dalam konteks proyek Tugas Besar Mata Kuliah Sistem Pakar, repositori ini menyediakan aplikasi web modern bertema gelap menggunakan **PHP Native + JSON** (tanpa database eksternal maupun *build step* frontend) serta implementasi CLI mandiri menggunakan **Python 3**.

---

## Fitur Utama

- **Landing Page & Dashboard Dark-Mode** — Antarmuka gelap bergaya modern yang responsif dengan navigasi sidebar (termasuk drawer mobile), pencarian cepat pada topbar, kartu KPI dinamis dari basis pengetahuan, serta grafik distribusi kategori gejala — tanpa fitur akun, login, maupun registrasi.
- **Alur Konsultasi Diagnosis 3 Tahap** — Mendukung input keluhan bahasa alami (NLP) maupun pemilihan gejala manual pada grid kartu berkategori, dilanjutkan pertanyaan lanjutan dinamis (`pertanyaan_lanjutan`), hingga hasil diagnosis awal prioritas lengkap dengan penjelasan, tindakan pertama, dan langkah pencegahan.
- **Pipeline NLP 8 Tahap** — Ditenagai oleh `NLPProcessor.php` untuk mengekstrak kode gejala dari keluhan berbahasa Indonesia melalui tahapan berikut:
  1. **Parsing** (pemisahan teks menjadi kalimat)
  2. **Lexical Analysis** (tokenisasi dan *case folding*)
  3. **Stopword Removal** (penghapusan kata umum yang tidak relevan)
  4. **Phrase Detection** (deteksi frasa gejala berdasarkan kamus kata kunci)
  5. **Lemmatization** (normalisasi variasi kata ke bentuk dasar / *lemma*)
  6. **Weighting** (perhitungan frekuensi term / *Term Frequency*)
  7. **Indexing** (penyusunan indeks term berbobot)
  8. **Mapping Gejala** (pemetaan frasa dan term terindeks ke kode gejala beserta tingkat keyakinan)
- **Eksplorasi Basis Pengetahuan Transparan** — Menampilkan dan memfilter data aktual secara langsung dari `web-php/app/data/knowledge.json`:
  - **50 Data Gejala** (`G01`–`G50`) yang dikelompokkan deterministik ke dalam **6 Kategori** (*Daya & Baterai*: 12, *Audio & Kamera*: 10, *Layar & Sentuhan*: 7, *Jaringan & Konektivitas*: 7, *Sistem & Penyimpanan*: 7, *Sensor & Fisik*: 7)
  - **26 Data Kerusakan** (`K01`–`K26`) lengkap dengan detail penjelasan, tindakan pertama, dan pencegahan
  - **40 Basis Aturan (`IF-THEN`)** (`R01`–`R40`) beserta daftar kondisi gejala, kesimpulan, dan penjelasan aturan
- **Riwayat Diagnosis Berbasis Session** — Menyimpan ringkasan konsultasi selesai ke `$_SESSION` PHP secara sementara (dengan pencegahan duplikasi saat *refresh*), dilengkapi tombol hapus per item dan bersihkan seluruh riwayat sesi.
- **Versi Web & CLI Python** — Selain aplikasi web PHP, tersedia pula program CLI Python (`fc_diagnosa_smartphone.py`) dengan mode demo kasus otomatis dan input gejala manual.

---

## Tampilan Aplikasi

### Landing Page
![Landing Page](docs/screenshots/landing-page.png)

### Dashboard Utama
![Dashboard Utama](docs/screenshots/dashboard.png)

### Konsultasi & Hasil Diagnosis
![Konsultasi & Hasil Diagnosis](docs/screenshots/hasil-diagnosis.png)

### Basis Pengetahuan & Riwayat Sesi

| Data Gejala | Data Kerusakan |
| :---: | :---: |
| ![Data Gejala](docs/screenshots/data-gejala.png) | ![Data Kerusakan](docs/screenshots/data-kerusakan.png) |
| **Basis Aturan** | **Riwayat Diagnosis** |
| ![Basis Aturan](docs/screenshots/basis-aturan.png) | ![Riwayat Diagnosis](docs/screenshots/riwayat-diagnosis.png) |

### Tentang Sistem & Arsitektur
![Tentang Sistem & Arsitektur](docs/screenshots/tentang-sistem.png)

---

## Struktur Proyek

```text
sistem-pakar/
├── docs/
│   └── screenshots/
│       ├── basis-aturan.png
│       ├── dashboard.png
│       ├── data-gejala.png
│       ├── data-kerusakan.png
│       ├── hasil-diagnosis.png
│       ├── landing-page.png
│       ├── riwayat-diagnosis.png
│       └── tentang-sistem.png
├── web-php/
│   ├── app/
│   │   ├── data/
│   │   │   └── knowledge.json          # 50 gejala, 26 kerusakan, 50 set pertanyaan lanjutan, 40 aturan
│   │   ├── lib/
│   │   │   ├── InferenceEngine.php     # Mesin inferensi Forward Chaining
│   │   │   ├── KnowledgeBase.php       # Pembaca basis pengetahuan JSON
│   │   │   ├── NLPProcessor.php        # Pipeline preprocessing NLP 8 tahap & mapping gejala
│   │   │   └── ViewHelper.php          # Helper escaping HTML, kategori, ikon SVG & riwayat session
│   │   └── views/
│   │       ├── layouts/
│   │       │   ├── head.php
│   │       │   ├── shell_start.php
│   │       │   └── shell_end.php
│   │       ├── pages/
│   │       │   ├── landing.php
│   │       │   ├── dashboard.php
│   │       │   ├── diagnosis.php
│   │       │   ├── gejala.php
│   │       │   ├── kerusakan.php
│   │       │   ├── aturan.php
│   │       │   ├── riwayat.php
│   │       │   └── tentang.php
│   │       └── partials/
│   │           └── nlp_results.php     # Tampilan akordeon hasil pipeline NLP 8 tahap
│   ├── public/
│   │   ├── assets/
│   │   │   ├── css/
│   │   │   │   └── style.css           # Design system dark-mode (CSS Variables)
│   │   │   └── js/
│   │   │       └── app.js              # Vanilla JS untuk filter, drawer & ringkasan pilihan
│   │   └── index.php                   # Entry point & router berbasis query parameter
│   ├── README.md
│   └── README_NLP.md
├── fc_diagnosa_smartphone.py           # Implementasi CLI Forward Chaining (Python 3)
├── README.md                           # Dokumentasi utama (Bahasa Inggris)
├── README.id.md                        # Dokumentasi Bahasa Indonesia
├── START_HERE.md
├── QUICK_START.md
├── INDEX_DOKUMENTASI.md
├── INTEGRASI_NLP.md
├── README_INTEGRASI.md
├── BEFORE_AFTER_COMPARISON.md
├── SUMMARY.md
├── VERIFICATION_CHECKLIST.md
├── laporan_tugas2_fc.md
├── CONTOH_INPUT_NLP.txt
└── contoh_output_demo.txt
```

---

## Cara Menjalankan Secara Lokal

### Prasyarat

- **PHP 8.x** (diuji pada **PHP 8.4**) — untuk menjalankan versi web
- **Python 3** — untuk menjalankan versi CLI

### Menjalankan Versi Web (PHP Built-in Server)

1. Clone repositori lalu masuk ke direktori proyek:
   ```bash
   git clone https://github.com/fadlihabs/sistem-pakar.git
   cd sistem-pakar
   ```
2. Jalankan *built-in server* PHP dengan *document root* `web-php/public`:
   ```bash
   php -S localhost:8000 -t web-php/public
   ```
3. Buka browser dan akses alamat berikut:
   ```text
   http://localhost:8000
   ```

#### Daftar Rute Aplikasi Web

| Rute | Keterangan |
| :--- | :--- |
| `?page=landing` | Halaman utama (Landing Page) dengan ringkasan, alur kerja, dan statistik dinamis *(default)* |
| `?page=dashboard` | Dashboard utama dengan 4 kartu KPI, input cepat NLP, dan distribusi kategori gejala |
| `?page=diagnosis` | Halaman konsultasi 3 tahap (input NLP + pilih gejala manual, pertanyaan lanjutan, hasil diagnosis) |
| `?page=gejala` | Tabel daftar 50 data gejala dengan pencarian dan filter kategori |
| `?page=kerusakan` | Katalog 26 data kerusakan lengkap dengan detail solusi, tindakan pertama, dan pencegahan |
| `?page=aturan` | Tabel 40 basis aturan `IF-THEN` beserta penjelasan aturan |
| `?page=riwayat` | Riwayat diagnosis sementara berbasis `$_SESSION` PHP (hapus satuan & bersihkan semua) |
| `?page=tentang` | Penjelasan metode Forward Chaining, pipeline NLP, struktur data, dan informasi proyek |

### Menjalankan Versi CLI (Python 3)

```bash
python fc_diagnosa_smartphone.py
```

Saat program berjalan di terminal, pilih menu:
- `1` — Demo kasus diagnosis otomatis
- `2` — Input gejala secara manual

---

## Dokumentasi Tambahan

- [START_HERE.md](START_HERE.md) — Panduan awal dan navigasi cepat proyek
- [QUICK_START.md](QUICK_START.md) — Panduan cepat instalasi dan penggunaan
- [INDEX_DOKUMENTASI.md](INDEX_DOKUMENTASI.md) — Indeks lengkap dokumen di repositori
- [INTEGRASI_NLP.md](INTEGRASI_NLP.md) — Detail teknis integrasi modul NLP
- [README_INTEGRASI.md](README_INTEGRASI.md) — Ringkasan dan alur integrasi sistem
- [BEFORE_AFTER_COMPARISON.md](BEFORE_AFTER_COMPARISON.md) — Perbandingan sebelum dan sesudah integrasi NLP
- [SUMMARY.md](SUMMARY.md) — Ringkasan implementasi proyek
- [VERIFICATION_CHECKLIST.md](VERIFICATION_CHECKLIST.md) — Daftar periksa verifikasi fitur
- [laporan_tugas2_fc.md](laporan_tugas2_fc.md) — Laporan mesin inferensi Forward Chaining dan penelusuran manual
- [web-php/README.md](web-php/README.md) — Ringkasan struktur folder `web-php/`
- [web-php/README_NLP.md](web-php/README_NLP.md) — Panduan preprocessing NLP dan contoh input keluhan

---

## Kontributor

- **fadli al habsyi** ([@fadlihabs](https://github.com/fadlihabs)) — Pemilik Repositori & Pengembangan Inti Sistem Pakar / NLP
- **Raihan Firman Al Ghifari** ([@Hanss2005-cmd](https://github.com/Hanss2005-cmd)) — Redesign Frontend UI, Navigasi Dashboard & Dokumentasi Bilingual
