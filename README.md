**English** | [Bahasa Indonesia](README.id.md)

# SisPak Smartphone — Smartphone Damage Diagnosis Expert System

A web and CLI expert system designed to assist in early diagnosis of smartphone hardware and software issues using a rule-based **Forward Chaining** inference engine (`IF-THEN`) combined with a **Natural Language Processing (NLP)** complaint analyzer. Originally developed as an Expert Systems coursework project (*Tugas Besar Sistem Pakar*), the repository provides both a modern dark-mode web application built with **PHP Native + JSON** (zero external database or frontend build step required) and a standalone **Python 3** CLI implementation.

> **Note:** The web interface, knowledge base (`web-php/app/data/knowledge.json`), application screenshots, and accompanying project documents are currently written in Indonesian.

---

## Key Features

- **Modern Dark-Mode Landing Page & Dashboard** — Responsive dark SaaS-style layout with collapsible sidebar navigation, quick topbar search, dynamic knowledge-base KPIs, and symptom category distribution charts — completely free of account, login, or authentication barriers.
- **3-Stage Interactive Diagnosis Flow** — Supports both free-text complaint entry via NLP and manual symptom selection across categorized cards, followed by dynamic follow-up confirmation questions (`pertanyaan_lanjutan`), and concludes with prioritized diagnoses complete with technical explanations, first-aid actions, and prevention steps.
- **8-Stage NLP Preprocessing Pipeline** — Powered by `NLPProcessor.php` to extract smartphone symptom codes from Indonesian natural-language complaints through:
  1. **Parsing** (sentence splitting)
  2. **Lexical Analysis** (tokenization and case folding)
  3. **Stopword Removal** (filtering common non-informative words)
  4. **Phrase Detection** (keyword-phrase matching)
  5. **Lemmatization** (normalizing word forms to base lemmas)
  6. **Weighting** (Term Frequency / TF calculation)
  7. **Indexing** (extracting weighted index terms)
  8. **Symptom Mapping** (mapping detected phrases and indexed terms to symptom codes with confidence badges)
- **Transparent Knowledge Base Explorer** — Browse and filter live data loaded directly from `web-php/app/data/knowledge.json`:
  - **50 Symptoms** (`G01`–`G50`) grouped into **6 Categories** (*Daya & Baterai* / Power & Battery: 12, *Audio & Kamera* / Audio & Camera: 10, *Layar & Sentuhan* / Display & Touch: 7, *Jaringan & Konektivitas* / Network & Connectivity: 7, *Sistem & Penyimpanan* / System & Storage: 7, *Sensor & Fisik* / Sensors & Physical: 7)
  - **26 Damage Types** (`K01`–`K26`) with expandable explanations, first-aid steps, and prevention advice
  - **40 `IF-THEN` Inference Rules** (`R01`–`R40`) with condition tags and rule explanations
- **Session-Based Diagnosis History** — Automatically records finished consultations into PHP `$_SESSION` (with refresh deduplication), supporting per-item deletion and full session history clearing without requiring a database.
- **Dual Implementation (Web + CLI)** — Includes the original Python CLI tool (`fc_diagnosa_smartphone.py`) featuring automatic demo cases and manual symptom input alongside the PHP web application.

---

## Screenshots

### Landing Page
![Landing Page](docs/screenshots/landing-page.png)

### Dashboard Overview
![Dashboard Overview](docs/screenshots/dashboard.png)

### Consultation & Diagnosis Result
![Consultation & Diagnosis Result](docs/screenshots/hasil-diagnosis.png)

### Knowledge Base & Session History

| Symptoms Data | Damage Types |
| :---: | :---: |
| ![Symptoms Data](docs/screenshots/data-gejala.png) | ![Damage Types](docs/screenshots/data-kerusakan.png) |
| **Rule Base** | **Diagnosis History** |
| ![Rule Base](docs/screenshots/basis-aturan.png) | ![Diagnosis History](docs/screenshots/riwayat-diagnosis.png) |

### About System & Architecture
![About System & Architecture](docs/screenshots/tentang-sistem.png)

---

## Project Structure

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
│   │   │   └── knowledge.json          # 50 symptoms, 26 damage types, 50 follow-up sets, 40 rules
│   │   ├── lib/
│   │   │   ├── InferenceEngine.php     # Forward Chaining inference engine
│   │   │   ├── KnowledgeBase.php       # JSON knowledge base loader
│   │   │   ├── NLPProcessor.php        # 8-stage NLP preprocessing & symptom mapper
│   │   │   └── ViewHelper.php          # HTML escaping, categories, SVG icons & session history helper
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
│   │           └── nlp_results.php     # Expandable 8-stage NLP pipeline results
│   ├── public/
│   │   ├── assets/
│   │   │   ├── css/
│   │   │   │   └── style.css           # Dark-mode CSS Variables design system
│   │   │   └── js/
│   │   │       └── app.js              # Vanilla JS filters, drawer & sticky summary
│   │   └── index.php                   # Front controller & query-parameter router
│   ├── README.md
│   └── README_NLP.md
├── fc_diagnosa_smartphone.py           # Python 3 CLI Forward Chaining implementation
├── README.md                           # Main documentation (English)
├── README.id.md                        # Indonesian documentation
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

## Getting Started

### Prerequisites

- **PHP 8.x** (tested on **PHP 8.4**) — for the web application
- **Python 3** — for the standalone CLI version

### Running the Web Application (PHP Native)

1. Clone the repository and enter the project directory:
   ```bash
   git clone https://github.com/fadlihabs/sistem-pakar.git
   cd sistem-pakar
   ```
2. Start PHP's built-in development server pointing to `web-php/public`:
   ```bash
   php -S localhost:8000 -t web-php/public
   ```
3. Open your browser and navigate to:
   ```text
   http://localhost:8000
   ```

#### Web Application Routes

| Route | Description |
| :--- | :--- |
| `?page=landing` | Landing page with overview, workflow, and dynamic statistics *(default)* |
| `?page=dashboard` | Main dashboard with KPI cards, quick NLP input, and symptom category distribution |
| `?page=diagnosis` | Interactive 3-step consultation (NLP + manual symptom selection, follow-up, and results) |
| `?page=gejala` | Searchable & category-filterable table of all 50 symptoms |
| `?page=kerusakan` | Searchable catalog of all 26 damage types with expandable handling guides |
| `?page=aturan` | Searchable table of all 40 `IF-THEN` Forward Chaining rules |
| `?page=riwayat` | Temporary session-based diagnosis history with item & bulk deletion |
| `?page=tentang` | System architecture, inference method, NLP pipeline, and project overview |

### Running the CLI Version (Python 3)

```bash
python fc_diagnosa_smartphone.py
```

When prompted in the terminal, select:
- `1` — Run automatic demo diagnosis cases
- `2` — Enter symptom codes manually

---

## Additional Documentation

> The companion documents listed below are written in Indonesian.

- [START_HERE.md](START_HERE.md) — Entry guide and quick project navigation
- [QUICK_START.md](QUICK_START.md) — Fast setup and usage guide
- [INDEX_DOKUMENTASI.md](INDEX_DOKUMENTASI.md) — Complete index of project documentation
- [INTEGRASI_NLP.md](INTEGRASI_NLP.md) — NLP module integration details
- [README_INTEGRASI.md](README_INTEGRASI.md) — Integration overview and workflow
- [BEFORE_AFTER_COMPARISON.md](BEFORE_AFTER_COMPARISON.md) — Feature comparison before and after NLP integration
- [SUMMARY.md](SUMMARY.md) — Implementation summary
- [VERIFICATION_CHECKLIST.md](VERIFICATION_CHECKLIST.md) — Verification checklist
- [laporan_tugas2_fc.md](laporan_tugas2_fc.md) — Forward Chaining inference report and manual trace
- [web-php/README.md](web-php/README.md) — Web PHP folder overview
- [web-php/README_NLP.md](web-php/README_NLP.md) — NLP preprocessing guide and sample inputs

---

## Contributors

- **fadli al habsyi** ([@fadlihabs](https://github.com/fadlihabs)) — Repository Owner & Core Expert System / NLP Implementation
- **Raihan Firman Al Ghifari** ([@Hanss2005-cmd](https://github.com/Hanss2005-cmd)) — Frontend UI Redesign, Dashboard Navigation & Bilingual Documentation
