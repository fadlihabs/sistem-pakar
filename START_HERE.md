# 🚀 START HERE - Panduan Awal

## 👋 Selamat Datang!

Anda telah membuka sistem pakar diagnosa smartphone dengan integrasi NLP. File ini akan memandu Anda untuk memulai dengan cepat.

---

## ⚡ Quick Start (5 Menit)

### Langkah 1: Buka Terminal
Buka Command Prompt atau Terminal di folder ini.

### Langkah 2: Jalankan Server
```bash
cd web-php\public
php -S localhost:8000
```

### Langkah 3: Buka Browser
```
http://localhost:8000
```

### Langkah 4: Coba Input NLP
Ketik di textarea:
```
HP saya cepat panas dan baterainya cepat habis
```

Klik **"Analisis Keluhan dengan NLP"**

### Langkah 5: Lihat Hasilnya! 🎉
- Pipeline visual akan muncul
- 10 accordion results akan tampil
- Gejala otomatis tercentang
- Lanjut ke diagnosis

---

## 📚 Dokumentasi yang Tersedia

Pilih dokumentasi sesuai kebutuhan Anda:

### 🎯 Untuk Memulai Cepat:
→ **QUICK_START.md** (5 menit)

### 📖 Untuk Overview Lengkap:
→ **README_INTEGRASI.md** (10 menit)

### 🔬 Untuk Detail Teknis:
→ **INTEGRASI_NLP.md** (30 menit)

### 📱 Untuk Panduan User:
→ **web-php/README_NLP.md** (20 menit)

### 🧪 Untuk Testing:
→ **CONTOH_INPUT_NLP.txt** (15 menit)

### 📊 Untuk Presentasi:
→ **BEFORE_AFTER_COMPARISON.md** (20 menit)

### ✅ Untuk Verifikasi:
→ **VERIFICATION_CHECKLIST.md** (30 menit)

### 🗺️ Untuk Navigasi:
→ **INDEX_DOKUMENTASI.md** (5 menit)

### 📝 Untuk Summary:
→ **SUMMARY.md** (10 menit)

---

## 🎯 Pilih Berdasarkan Role Anda

### 👨‍🎓 Mahasiswa/Developer:
1. Baca: **README_INTEGRASI.md**
2. Baca: **INTEGRASI_NLP.md**
3. Coba: Jalankan server & test
4. Verifikasi: **VERIFICATION_CHECKLIST.md**

### 👨‍🏫 Dosen/Reviewer:
1. Baca: **SUMMARY.md**
2. Baca: **BEFORE_AFTER_COMPARISON.md**
3. Review: **INTEGRASI_NLP.md**
4. Test: Jalankan demo

### 🎤 Presenter:
1. Baca: **QUICK_START.md**
2. Baca: **README_INTEGRASI.md**
3. Latihan: **CONTOH_INPUT_NLP.txt**
4. Checklist: **VERIFICATION_CHECKLIST.md**

### 👤 End User:
1. Baca: **QUICK_START.md**
2. Baca: **web-php/README_NLP.md**
3. Coba: Input NLP
4. Lihat: **CONTOH_INPUT_NLP.txt**

---

## 🎓 Untuk Presentasi Kampus

### Persiapan (30 menit):
1. ✅ Baca **README_INTEGRASI.md** (overview)
2. ✅ Baca **BEFORE_AFTER_COMPARISON.md** (comparison)
3. ✅ Latihan demo dengan **CONTOH_INPUT_NLP.txt**
4. ✅ Verifikasi dengan **VERIFICATION_CHECKLIST.md**

### Demo Flow (10 menit):
1. **Opening** (1 min) - Perkenalan & masalah
2. **Demo Lama** (1 min) - Tunjukkan checkbox
3. **Demo NLP** (5 min) - Input NLP + accordion
4. **Comparison** (2 min) - Sebelum vs sesudah
5. **Closing** (1 min) - Kesimpulan & Q&A

### Contoh Input Demo:
```
HP saya cepat panas dan baterainya cepat habis, kadang restart sendiri
```

---

## 🗂️ Struktur Folder

```
📁 tubes sispak/
│
├── 📄 START_HERE.md              ← Anda di sini
├── 📄 SUMMARY.md                 ← Summary lengkap
├── 📄 README_INTEGRASI.md        ← Overview utama
├── 📄 QUICK_START.md             ← Panduan cepat
├── 📄 INTEGRASI_NLP.md           ← Dokumentasi teknis
├── 📄 BEFORE_AFTER_COMPARISON.md ← Perbandingan
├── 📄 VERIFICATION_CHECKLIST.md  ← Checklist QA
├── 📄 CONTOH_INPUT_NLP.txt       ← Testing examples
├── 📄 INDEX_DOKUMENTASI.md       ← Navigasi docs
│
└── 📁 web-php/
    ├── 📄 README_NLP.md          ← User guide
    │
    ├── 📁 app/
    │   ├── 📁 data/
    │   │   └── knowledge.json    ← Knowledge base
    │   └── 📁 lib/
    │       ├── NLPProcessor.php  ← ⭐ NLP engine
    │       ├── InferenceEngine.php
    │       └── KnowledgeBase.php
    │
    └── 📁 public/
        ├── index.php             ← Main app
        └── 📁 assets/
            ├── 📁 css/
            │   └── style.css     ← Styling
            └── 📁 js/
                └── app.js        ← Interactions
```

---

## ✅ Checklist Awal

Sebelum memulai, pastikan:

- [ ] PHP 8.0+ terinstall (`php -v`)
- [ ] Folder `web-php` ada
- [ ] File `NLPProcessor.php` ada
- [ ] Dokumentasi lengkap (9 file .md)
- [ ] Browser modern (Chrome, Firefox, Edge)

---

## 🎯 Apa yang Baru?

### Fitur Baru:
✅ Input teks NLP (bahasa alami)  
✅ 10 tahap preprocessing visual  
✅ Pipeline diagram  
✅ Accordion results  
✅ Stemming comparison (3 metode)  
✅ Auto-check symptoms  

### Yang Dipertahankan:
✅ Forward chaining engine  
✅ Knowledge base  
✅ UI design modern  
✅ Checkbox manual  
✅ Responsive layout  

---

## 🧪 Contoh Input Cepat

### Test 1: Baterai & Panas
```
HP saya cepat panas dan baterainya cepat habis
```
**Expected:** G12, G05

### Test 2: Layar
```
Layar tidak merespon sentuhan dan kadang berkedip
```
**Expected:** G03, G07

### Test 3: Charging
```
Charger harus digerakkan agar mengisi dan pengisian sangat lambat
```
**Expected:** G10, G32

---

## 🐛 Troubleshooting Cepat

### Server tidak jalan?
```bash
# Cek PHP
php -v

# Pastikan di folder yang benar
cd "d:\4. SMT 4\kompar\tubes sispak\web-php\public"

# Jalankan server
php -S localhost:8000
```

### Gejala tidak terdeteksi?
- Gunakan frasa lebih spesifik
- Lihat accordion "Phrase Detection"
- Cek **CONTOH_INPUT_NLP.txt** untuk contoh

### Styling rusak?
- Clear cache (Ctrl+F5)
- Cek console browser
- Pastikan CSS ter-load

---

## 📞 Butuh Bantuan?

### Jika Anda:
- ❓ Bingung mulai dari mana → Baca **README_INTEGRASI.md**
- 🚀 Ingin cepat mencoba → Baca **QUICK_START.md**
- 🔬 Ingin detail teknis → Baca **INTEGRASI_NLP.md**
- 🧪 Ingin testing → Baca **CONTOH_INPUT_NLP.txt**
- 📊 Ingin presentasi → Baca **BEFORE_AFTER_COMPARISON.md**
- ✅ Ingin verifikasi → Baca **VERIFICATION_CHECKLIST.md**
- 🗺️ Ingin navigasi → Baca **INDEX_DOKUMENTASI.md**

---

## 🎉 Selamat Memulai!

Sistem sudah siap digunakan. Ikuti langkah Quick Start di atas untuk memulai dalam 5 menit!

**Good luck! 🚀**

---

## 📊 Status Sistem

```
╔════════════════════════════════════════╗
║  ✅ SISTEM SIAP DIGUNAKAN             ║
║                                        ║
║  Status: Production Ready              ║
║  Documentation: Complete               ║
║  Testing: Comprehensive                ║
║  Presentation: Ready                   ║
║                                        ║
║  🎓 READY FOR CAMPUS PRESENTATION     ║
╚════════════════════════════════════════╝
```

---

**Developed by:** Kiro AI Assistant  
**Date:** May 20, 2026  
**Version:** 1.0  
**Status:** ✅ Complete

---

## 🔗 Quick Links

| Link | Deskripsi |
|------|-----------|
| [SUMMARY.md](SUMMARY.md) | Summary lengkap |
| [README_INTEGRASI.md](README_INTEGRASI.md) | Overview utama |
| [QUICK_START.md](QUICK_START.md) | Panduan cepat |
| [INTEGRASI_NLP.md](INTEGRASI_NLP.md) | Dokumentasi teknis |
| [INDEX_DOKUMENTASI.md](INDEX_DOKUMENTASI.md) | Navigasi docs |

---

**Selamat menggunakan! 🎊**
