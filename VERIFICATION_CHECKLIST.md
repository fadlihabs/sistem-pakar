# ✅ Verification Checklist - Integrasi NLP

## 📋 Checklist Lengkap untuk Verifikasi Sistem

Gunakan checklist ini untuk memastikan semua fitur berfungsi dengan baik.

---

## 🗂️ 1. File Structure

- [ ] `web-php/app/lib/NLPProcessor.php` ada
- [ ] `web-php/public/index.php` sudah dimodifikasi
- [ ] `web-php/public/assets/css/style.css` sudah ditambahkan NLP styling
- [ ] `web-php/public/assets/js/app.js` sudah ditambahkan NLP interactions
- [ ] `INTEGRASI_NLP.md` ada
- [ ] `web-php/README_NLP.md` ada
- [ ] `CONTOH_INPUT_NLP.txt` ada
- [ ] `QUICK_START.md` ada
- [ ] `BEFORE_AFTER_COMPARISON.md` ada
- [ ] `VERIFICATION_CHECKLIST.md` ada (file ini)

---

## 🚀 2. Server & Deployment

- [ ] PHP 8.0+ terinstall
- [ ] Server bisa dijalankan dengan `php -S localhost:8000`
- [ ] Halaman utama bisa diakses di `http://localhost:8000`
- [ ] Tidak ada error PHP di console
- [ ] Tidak ada error JavaScript di browser console
- [ ] CSS ter-load dengan benar
- [ ] JavaScript ter-load dengan benar

---

## 🎨 3. UI Components

### Header & Hero Section
- [ ] Hero section tampil dengan baik
- [ ] Animasi tilt berfungsi
- [ ] Stat cards menampilkan jumlah yang benar
- [ ] Device visual animation berfungsi

### Progress Navigation
- [ ] Progress nav tampil dengan 3 step
- [ ] Step 1 active saat di halaman select
- [ ] Step 2 active saat di halaman follow-up
- [ ] Step 3 active saat di halaman result

### NLP Input Section
- [ ] Textarea NLP tampil dengan baik
- [ ] Placeholder text muncul
- [ ] Icon 💬 tampil
- [ ] Tombol "Analisis Keluhan dengan NLP" tampil
- [ ] Styling sesuai dark theme
- [ ] Border dan shadow sesuai design

### Pipeline Visual
- [ ] Pipeline diagram tampil setelah analisis
- [ ] 12 step tampil (Input → Diagnosis)
- [ ] Arrow (↓) tampil di antara step
- [ ] Step yang active memiliki styling berbeda
- [ ] Responsive di mobile

### Accordion Results
- [ ] 10 accordion section tampil
- [ ] Accordion bisa dibuka/ditutup
- [ ] Step number tampil (1-10)
- [ ] Step title tampil
- [ ] Step badge tampil dengan jumlah yang benar
- [ ] Accordion content tampil saat dibuka
- [ ] Styling sesuai dark theme

### Manual Selection
- [ ] Section divider tampil
- [ ] Search box berfungsi
- [ ] Selection pill menampilkan jumlah gejala
- [ ] Symptom cards tampil dalam grid
- [ ] Checkbox berfungsi
- [ ] Hover effect berfungsi
- [ ] Selected state berfungsi

---

## 🔬 4. NLP Processing

### 1. Parsing
- [ ] Input dipisahkan menjadi kalimat
- [ ] Hasil parsing tampil di accordion
- [ ] Jumlah kalimat benar

### 2. Lexical Analysis
- [ ] Tokenization berfungsi
- [ ] Case folding berfungsi (semua lowercase)
- [ ] Token tampil di accordion
- [ ] Jumlah token benar

### 3. Stopword Removal
- [ ] Stopwords dihilangkan
- [ ] Kata penting dipertahankan
- [ ] Hasil filtering tampil di accordion
- [ ] Jumlah kata penting benar

### 4. Phrase Detection
- [ ] Phrase terdeteksi dari input
- [ ] Phrase di-mapping ke kode gejala
- [ ] Hasil tampil di accordion
- [ ] Format: "phrase" → Gxx

### 5. Stemming Comparison
- [ ] Porter stemmer berfungsi
- [ ] Lancaster stemmer berfungsi
- [ ] Indonesian stemmer berfungsi
- [ ] Hasil 3 metode tampil
- [ ] Styling berbeda untuk tiap metode

### 6. Lemmatization
- [ ] Lemmatization berfungsi
- [ ] Sinonim dinormalisasi
- [ ] Hasil tampil di accordion

### 7. Type & Term Table
- [ ] Tabel tampil dengan 5 kolom
- [ ] Token, Filtering, Stemmed, Type, Term terisi
- [ ] Styling tabel sesuai design

### 8. Weighting
- [ ] Term frequency dihitung
- [ ] Tabel weighting tampil
- [ ] Weight bar tampil
- [ ] Sorting by frequency

### 9. Indexing
- [ ] Index terms tampil
- [ ] Badge styling sesuai

### 10. Mapping Gejala
- [ ] Gejala ter-mapping ke kode
- [ ] Mapping cards tampil
- [ ] Kode gejala benar (G01-G50)
- [ ] Nama gejala tampil
- [ ] Matched phrase tampil (jika ada)
- [ ] Confidence indicator tampil (High/Medium)

---

## 🔄 5. Integration dengan Forward Chaining

- [ ] Gejala dari NLP diteruskan ke session
- [ ] Checkbox auto-checked sesuai hasil NLP
- [ ] Counter gejala update otomatis
- [ ] Bisa tambah gejala manual
- [ ] Bisa kurangi gejala manual
- [ ] Tombol "Lanjut ke Pertanyaan" berfungsi
- [ ] Pertanyaan lanjutan muncul
- [ ] Forward chaining berjalan normal
- [ ] Diagnosis tampil dengan benar
- [ ] Prioritas diagnosis benar

---

## 🧪 6. Testing dengan Contoh Input

### Test 1: Masalah Baterai & Panas
**Input:** `HP saya cepat panas dan baterainya cepat habis`

- [ ] Parsing: 1 kalimat
- [ ] Tokens: ~8 token
- [ ] Filtered: ~5 kata
- [ ] Phrases: "cepat panas", "baterai cepat habis"
- [ ] Mapping: G12, G05
- [ ] Auto-check: G12 ✓, G05 ✓

### Test 2: Masalah Layar
**Input:** `Layar tidak merespon sentuhan dan kadang berkedip`

- [ ] Parsing: 1 kalimat
- [ ] Phrases: "layar tidak respon", "berkedip"
- [ ] Mapping: G03, G07
- [ ] Auto-check: G03 ✓, G07 ✓

### Test 3: Masalah Charging
**Input:** `Charger harus digerakkan agar mengisi dan pengisian sangat lambat`

- [ ] Phrases: "charger digerakkan", "pengisian lambat"
- [ ] Mapping: G10, G32
- [ ] Auto-check: G10 ✓, G32 ✓

### Test 4: Kombinasi Kompleks
**Input:** `HP cepat panas, baterai cepat habis, sering restart sendiri, dan aplikasi force close`

- [ ] Parsing: 1 kalimat
- [ ] Phrases: 4 phrases terdeteksi
- [ ] Mapping: G12, G05, G04, G14
- [ ] Auto-check: 4 gejala tercentang

### Test 5: Input Ambigu
**Input:** `HP saya bermasalah`

- [ ] Tidak ada phrase terdeteksi
- [ ] Pesan "Tidak ada gejala terdeteksi" muncul
- [ ] User bisa pilih manual

---

## 📱 7. Responsive Design

### Desktop (1920x1080)
- [ ] Layout 2 kolom di hero
- [ ] Symptom grid 3-4 kolom
- [ ] Accordion full width
- [ ] Pipeline horizontal
- [ ] Mapping grid 3 kolom

### Tablet (768x1024)
- [ ] Layout 1 kolom di hero
- [ ] Symptom grid 2 kolom
- [ ] Accordion full width
- [ ] Pipeline vertical
- [ ] Mapping grid 2 kolom

### Mobile (375x667)
- [ ] Layout 1 kolom semua
- [ ] Symptom grid 1 kolom
- [ ] Accordion full width
- [ ] Pipeline vertical compact
- [ ] Mapping grid 1 kolom
- [ ] Tombol full width
- [ ] Text readable

---

## 🎯 8. User Experience

### Input NLP
- [ ] Textarea mudah digunakan
- [ ] Placeholder jelas
- [ ] Tombol mudah ditemukan
- [ ] Loading indicator muncul saat submit
- [ ] Smooth scroll ke hasil

### Accordion Interaction
- [ ] Accordion mudah dibuka/tutup
- [ ] Animasi smooth
- [ ] Content readable
- [ ] Tidak ada lag

### Auto-check Symptoms
- [ ] Gejala tercentang otomatis
- [ ] Counter update otomatis
- [ ] Visual feedback jelas

### Manual Selection
- [ ] Search berfungsi dengan baik
- [ ] Filter real-time
- [ ] Checkbox mudah diklik
- [ ] Selected state jelas

---

## 🔒 9. Security & Performance

### Security
- [ ] Input di-sanitize dengan htmlspecialchars
- [ ] Session aman
- [ ] Tidak ada XSS vulnerability
- [ ] Tidak ada SQL injection (JSON-based)

### Performance
- [ ] Page load < 500ms
- [ ] NLP processing < 100ms
- [ ] Smooth animations (60fps)
- [ ] Tidak ada memory leak
- [ ] Tidak ada console error

---

## 📚 10. Documentation

- [ ] INTEGRASI_NLP.md lengkap dan jelas
- [ ] README_NLP.md user-friendly
- [ ] CONTOH_INPUT_NLP.txt comprehensive
- [ ] QUICK_START.md mudah diikuti
- [ ] BEFORE_AFTER_COMPARISON.md informatif
- [ ] Code comments memadai
- [ ] Variable names descriptive

---

## 🎓 11. Presentation Ready

### Demo Preparation
- [ ] Server bisa dijalankan dengan cepat
- [ ] Contoh input sudah disiapkan
- [ ] Browser sudah dibuka
- [ ] Console sudah dibersihkan
- [ ] Cache sudah di-clear

### Demo Flow
- [ ] Opening slide ready
- [ ] Live demo smooth
- [ ] Accordion demo prepared
- [ ] Comparison slide ready
- [ ] Closing slide ready

### Backup Plan
- [ ] Screenshot hasil NLP
- [ ] Video demo (optional)
- [ ] Offline version (optional)

---

## ✅ 12. Final Verification

### Functionality
- [ ] Semua fitur NLP berfungsi
- [ ] Forward chaining tidak berubah
- [ ] Backward compatible
- [ ] No breaking changes

### Quality
- [ ] Code clean dan modular
- [ ] No code duplication
- [ ] Consistent naming
- [ ] Proper indentation

### Documentation
- [ ] Semua file dokumentasi ada
- [ ] Dokumentasi lengkap
- [ ] Contoh jelas
- [ ] Easy to follow

### Presentation
- [ ] Demo ready
- [ ] Explanation clear
- [ ] Visual appealing
- [ ] Educational value high

---

## 🎉 Completion Status

**Total Checklist Items:** 200+

**Completed:** _____ / 200+

**Percentage:** _____ %

---

## 📝 Notes & Issues

Catat di sini jika ada masalah atau catatan penting:

```
Issue 1:
[Deskripsi masalah]
[Solusi]

Issue 2:
[Deskripsi masalah]
[Solusi]
```

---

## 🚀 Ready for Presentation?

- [ ] Semua checklist di atas sudah ✅
- [ ] Demo sudah dicoba minimal 3x
- [ ] Tidak ada bug critical
- [ ] Dokumentasi lengkap
- [ ] Confident untuk presentasi

---

**Jika semua checklist sudah ✅, sistem siap untuk presentasi! 🎉**

---

## 📞 Quick Troubleshooting

### Jika ada masalah:

1. **Server tidak jalan**
   ```bash
   php -v  # Cek PHP terinstall
   cd "web-php\public"
   php -S localhost:8000
   ```

2. **Gejala tidak terdeteksi**
   - Cek accordion "Phrase Detection"
   - Tambahkan keyword di NLPProcessor.php

3. **Styling rusak**
   - Clear cache (Ctrl+F5)
   - Cek console untuk error CSS

4. **JavaScript error**
   - Cek browser console
   - Pastikan app.js ter-load

5. **Session error**
   - Restart PHP server
   - Clear browser cookies

---

**Good luck! 🍀**
