# Integrasi NLP ke Sistem Pakar Diagnosa Smartphone

## 📋 Ringkasan

Sistem pakar diagnosa smartphone telah berhasil diintegrasikan dengan fitur **Natural Language Processing (NLP)** untuk memungkinkan input gejala menggunakan bahasa alami. Sistem ini mempertahankan **100% desain UI** dan **logika forward chaining** yang sudah ada, hanya menambahkan layer NLP sebagai metode input alternatif.

---

## 🎯 Tujuan Integrasi

1. ✅ Mempertahankan sistem forward chaining yang sudah ada
2. ✅ Mempertahankan desain UI modern yang sudah ada
3. ✅ Menambahkan input teks alami menggunakan NLP
4. ✅ Menampilkan proses preprocessing NLP secara visual
5. ✅ Mapping hasil NLP ke kode gejala sistem pakar
6. ✅ Meneruskan ke inferensi forward chaining

---

## 🏗️ Arsitektur Sistem

```
Input Teks Alami (User)
         ↓
    NLP Processor
         ↓
   [1] Parsing
         ↓
   [2] Lexical Analysis (Tokenization + Case Folding)
         ↓
   [3] Stopword Removal
         ↓
   [4] Phrase Detection
         ↓
   [5] Stemming & Lemmatization
         ↓
   [6] Weighting (Term Frequency)
         ↓
   [7] Indexing
         ↓
   [8] Mapping Gejala
         ↓
   Kode Gejala (G01, G02, ...)
         ↓
   Forward Chaining Engine (EXISTING)
         ↓
   Diagnosis Result
```

---

## 📁 File yang Ditambahkan/Dimodifikasi

### File Baru:
1. **`web-php/app/lib/NLPProcessor.php`**
   - Class utama untuk preprocessing NLP
   - Implementasi semua tahap NLP sesuai PPT dosen
   - Mapping gejala ke kode sistem pakar

### File yang Dimodifikasi:
1. **`web-php/public/index.php`**
   - Menambahkan require NLPProcessor
   - Menambahkan action `analyze_nlp`
   - Menambahkan UI input NLP
   - Menampilkan hasil preprocessing visual

2. **`web-php/public/assets/css/style.css`**
   - Menambahkan styling untuk komponen NLP
   - Pipeline visual styling
   - Accordion results styling
   - Responsive design untuk NLP

3. **`web-php/public/assets/js/app.js`**
   - Auto-check symptoms dari hasil NLP
   - Smooth scroll ke hasil
   - Update counter gejala

---

## 🔬 Tahapan NLP Processing

### 1. **Parsing**
Memisahkan input menjadi kalimat-kalimat individual.

**Input:**
```
HP saya cepat panas dan baterainya cepat habis. Kadang restart sendiri.
```

**Output:**
```
["HP saya cepat panas dan baterainya cepat habis", "Kadang restart sendiri"]
```

---

### 2. **Lexical Analysis**
- **Tokenization**: Memisahkan kalimat menjadi kata-kata
- **Case Folding**: Mengubah semua huruf menjadi lowercase

**Input:**
```
HP saya cepat panas dan baterainya cepat habis
```

**Output:**
```
["hp", "saya", "cepat", "panas", "dan", "baterainya", "cepat", "habis"]
```

---

### 3. **Stopword Removal**
Menghilangkan kata-kata yang tidak penting (stopwords).

**Stopwords:**
```
saya, aku, dan, atau, yang, adalah, ini, itu, di, ke, dari, untuk, pada, dengan, 
oleh, dalam, akan, sudah, telah, sedang, lagi, juga, masih, pernah, bisa, dapat, 
harus, mau, ingin, banget, nih, dong, sih, ya, tidak, belum, jangan, kok, deh, 
lho, kan, kah, lah, tuh, gak, nggak, ngga, ga, hp, smartphone, handphone, ponsel
```

**Output:**
```
["cepat", "panas", "baterainya", "cepat", "habis"]
```

---

### 4. **Phrase Detection**
Mendeteksi frasa atau pola gejala yang relevan menggunakan keyword matching.

**Keyword Database:**
```php
'G12' => ['cepat panas', 'panas saat digunakan', 'overheat', 'kepanasan']
'G05' => ['baterai cepat habis', 'baterai boros', 'daya cepat habis']
'G04' => ['restart sendiri', 'restart tiba-tiba', 'reboot sendiri']
```

**Output:**
```
[
  {"phrase": "cepat panas", "code": "G12"},
  {"phrase": "baterai cepat habis", "code": "G05"},
  {"phrase": "restart sendiri", "code": "G04"}
]
```

---

### 5. **Stemming & Lemmatization**

#### **Stemming Comparison** (3 Metode):

**A. Porter Stemmer**
- Stemming klasik dengan suffix removal
- Menghapus: `-kan`, `-an`, `-i`

**B. Lancaster Stemmer**
- Aggressive stemming
- Menghapus prefix: `meng-`, `men-`, `mem-`, `me-`, `peng-`, `pen-`, `di-`, `ter-`, `ke-`, `ber-`
- Menghapus suffix: `-kan`, `-an`, `-i`, `-nya`

**C. Indonesian Stemmer**
- Custom stemmer khusus bahasa Indonesia
- Aturan prefix dan suffix bahasa Indonesia

**Contoh:**
```
Input: ["menghabiskan", "baterainya", "kepanasan"]

Porter:     ["menghabis", "baterai", "kepanas"]
Lancaster:  ["habis", "baterai", "panas"]
Indonesian: ["habis", "baterai", "panas"]
```

#### **Lemmatization**
Normalisasi kata ke bentuk dasar dengan mempertimbangkan konteks.

**Lemma Map:**
```php
'kepanasan' => 'panas'
'batre' => 'baterai'
'batere' => 'baterai'
'battery' => 'baterai'
'menghabis' => 'habis'
'reboot' => 'restart'
```

---

### 6. **Type & Term Table**

Tabel lengkap transformasi dari token hingga term:

| Token | Filtering | Stemmed | Type | Term |
|-------|-----------|---------|------|------|
| hp | - | - | - | - |
| saya | - | - | - | - |
| cepat | cepat | cepat | cepat | cepat |
| panas | panas | panas | panas | panas |
| dan | - | - | - | - |
| baterainya | baterai | baterai | baterai | baterai |
| cepat | cepat | cepat | cepat | cepat |
| habis | habis | habis | habis | habis |

---

### 7. **Weighting (Term Frequency)**

Menghitung frekuensi kemunculan setiap term.

**Formula:** TF = Jumlah kemunculan term

**Output:**
```
| Term     | Frequency |
|----------|-----------|
| cepat    | 2         |
| panas    | 1         |
| baterai  | 1         |
| habis    | 1         |
```

---

### 8. **Indexing**

Mengambil term yang paling relevan untuk digunakan dalam mapping.

**Output:**
```
["cepat", "panas", "baterai", "habis"]
```

---

### 9. **Mapping Gejala**

Konversi hasil NLP menjadi kode gejala sistem pakar.

**Prioritas Mapping:**
1. **High Confidence**: Dari phrase detection (exact match)
2. **Medium Confidence**: Dari index terms (partial match)

**Output:**
```
[
  {
    "code": "G12",
    "matched_phrase": "cepat panas",
    "confidence": "high"
  },
  {
    "code": "G05",
    "matched_phrase": "baterai cepat habis",
    "confidence": "high"
  },
  {
    "code": "G04",
    "matched_phrase": "restart sendiri",
    "confidence": "high"
  }
]
```

---

### 10. **Forward Chaining**

Kode gejala hasil mapping diteruskan ke **InferenceEngine** yang sudah ada (TIDAK DIUBAH).

**Input ke Forward Chaining:**
```
["G12", "G05", "G04"]
```

**Proses:**
- Sistem menggunakan knowledge base yang sama
- Aturan IF-THEN yang sama
- Algoritma forward chaining yang sama

**Output:**
- Diagnosis kerusakan
- Solusi
- Tindakan pertama
- Pencegahan

---

## 🎨 User Interface

### 1. **Input NLP Section**
- Textarea modern dengan placeholder
- Tombol "Analisis Keluhan dengan NLP"
- Icon dan styling sesuai tema dark

### 2. **Pipeline Visual**
- Diagram alur preprocessing NLP
- Step-by-step visualization
- Active state untuk step yang sudah diproses

### 3. **Accordion Results**
- 10 section accordion untuk setiap tahap NLP
- Expandable/collapsible
- Visual representation (badges, tables, cards)

### 4. **Mapping Cards**
- Grid layout untuk gejala yang terdeteksi
- Confidence indicator (High/Medium)
- Matched phrase display

### 5. **Manual Selection**
- Checkbox gejala tetap tersedia
- Auto-checked dari hasil NLP
- Search functionality tetap berfungsi

---

## 🔄 Flow Penggunaan

### **Skenario 1: Input NLP**
1. User mengetik keluhan: "HP saya cepat panas dan baterainya cepat habis"
2. Klik "Analisis Keluhan dengan NLP"
3. Sistem menampilkan:
   - Pipeline visual
   - Hasil preprocessing (10 tahap)
   - Gejala yang terdeteksi (G12, G05)
4. Checkbox gejala otomatis tercentang
5. User klik "Lanjut ke Pertanyaan"
6. Forward chaining berjalan seperti biasa

### **Skenario 2: Input Manual**
1. User scroll ke bawah
2. Pilih gejala manual dengan checkbox
3. Klik "Lanjut ke Pertanyaan"
4. Forward chaining berjalan seperti biasa

### **Skenario 3: Kombinasi**
1. User input NLP terlebih dahulu
2. Sistem auto-check beberapa gejala
3. User menambah/mengurangi gejala secara manual
4. Klik "Lanjut ke Pertanyaan"
5. Forward chaining berjalan seperti biasa

---

## 🧪 Contoh Testing

### **Test Case 1:**
**Input:**
```
HP saya cepat panas dan baterainya cepat habis
```

**Expected Output:**
- Parsing: 1 kalimat
- Tokens: ["hp", "saya", "cepat", "panas", "dan", "baterainya", "cepat", "habis"]
- Filtered: ["cepat", "panas", "baterainya", "cepat", "habis"]
- Phrases: ["cepat panas" → G12, "baterai cepat habis" → G05]
- Mapping: G12, G05

### **Test Case 2:**
```
Layar tidak merespon sentuhan dan kadang restart sendiri
```

**Expected Output:**
- Phrases: ["layar tidak respon" → G03, "restart sendiri" → G04]
- Mapping: G03, G04

### **Test Case 3:**
```
Smartphone tidak dapat menyala dan tidak bisa dicas
```

**Expected Output:**
- Phrases: ["tidak menyala" → G01, "tidak bisa dicas" → G02]
- Mapping: G01, G02

---

## 📊 Keunggulan Sistem

1. ✅ **Non-Destructive**: Tidak mengubah sistem lama
2. ✅ **Backward Compatible**: Checkbox manual tetap berfungsi
3. ✅ **Visual Feedback**: Semua tahap NLP ditampilkan
4. ✅ **Educational**: Cocok untuk presentasi akademik
5. ✅ **Responsive**: Mobile-friendly design
6. ✅ **Modular**: NLP terpisah dari forward chaining
7. ✅ **Extensible**: Mudah menambah keyword baru

---

## 🔧 Maintenance & Extension

### **Menambah Keyword Gejala:**
Edit file `NLPProcessor.php`, section `$symptomKeywords`:

```php
'G51' => ['keyword baru 1', 'keyword baru 2', 'keyword baru 3']
```

### **Menambah Stopwords:**
Edit file `NLPProcessor.php`, section `$stopwords`:

```php
private array $stopwords = [
    'saya', 'aku', 'ku', 'nya', 'dan', 'atau',
    // tambahkan stopword baru di sini
    'kata_baru_1', 'kata_baru_2'
];
```

### **Menambah Lemma:**
Edit file `NLPProcessor.php`, method `lemmatization()`:

```php
$lemmaMap = [
    'kata_variasi' => 'kata_dasar',
    'kepanasan' => 'panas',
    // tambahkan lemma baru di sini
];
```

---

## 📚 Referensi

- **Forward Chaining**: Sistem inferensi berbasis aturan IF-THEN
- **NLP Pipeline**: Sesuai dengan PPT dosen (Parsing → Lexical → Stopword → Phrase → Stemming → Weighting → Indexing → Mapping)
- **Stemming Algorithms**: Porter, Lancaster, Indonesian Custom
- **Term Frequency**: Metode weighting sederhana untuk NLP

---

## 🎓 Untuk Presentasi

### **Poin-Poin Penting:**

1. **Sistem Lama Tetap Utuh**
   - Forward chaining tidak diubah
   - Knowledge base tidak diubah
   - UI design tidak diubah

2. **NLP sebagai Layer Tambahan**
   - Input alternatif menggunakan bahasa alami
   - Preprocessing lengkap dan visual
   - Mapping otomatis ke gejala

3. **Educational Value**
   - Semua tahap NLP ditampilkan
   - Perbandingan stemming methods
   - Type & Term table
   - Weighting visualization

4. **User Experience**
   - Lebih mudah untuk user awam
   - Tidak perlu tahu kode gejala
   - Tetap bisa manual selection
   - Responsive dan modern

---

## 🚀 Cara Menjalankan

1. Pastikan PHP 8.0+ terinstall
2. Buka terminal di folder `web-php/public`
3. Jalankan PHP built-in server:
   ```bash
   php -S localhost:8000
   ```
4. Buka browser: `http://localhost:8000`
5. Coba input NLP: "HP saya cepat panas dan baterainya cepat habis"

---

## ✅ Checklist Fitur

- [x] Input textarea NLP
- [x] Parsing
- [x] Lexical Analysis (Tokenization + Case Folding)
- [x] Stopword Removal
- [x] Phrase Detection
- [x] Stemming Comparison (Porter, Lancaster, Indonesian)
- [x] Lemmatization
- [x] Type & Term Table
- [x] Weighting (Term Frequency)
- [x] Indexing
- [x] Mapping Gejala
- [x] Pipeline Visual
- [x] Accordion Results
- [x] Auto-check Symptoms
- [x] Forward Chaining Integration
- [x] Responsive Design
- [x] Dark Theme Consistency

---

## 📝 Catatan

- Sistem NLP ini adalah implementasi **rule-based** sederhana, bukan machine learning
- Keyword matching cocok untuk domain spesifik (diagnosa smartphone)
- Untuk production, bisa ditingkatkan dengan:
  - Machine learning classification
  - Word embeddings
  - Named Entity Recognition (NER)
  - Sentiment analysis

---

**Dibuat oleh:** Kiro AI Assistant  
**Tanggal:** 2026  
**Versi:** 1.0
