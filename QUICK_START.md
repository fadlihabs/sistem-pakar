# 🚀 Quick Start Guide - Sistem Pakar dengan NLP

## ⚡ Langkah Cepat (5 Menit)

### 1. Jalankan Server

Buka Command Prompt/Terminal di folder ini, lalu:

```bash
cd "web-php\public"
php -S localhost:8000
```

### 2. Buka Browser

```
http://localhost:8000
```

### 3. Coba Input NLP

Ketik di textarea:
```
HP saya cepat panas dan baterainya cepat habis
```

Klik **"Analisis Keluhan dengan NLP"**

### 4. Lihat Hasil

- ✅ Pipeline preprocessing NLP
- ✅ 10 tahap accordion (Parsing, Lexical, Stopword, dll)
- ✅ Gejala terdeteksi: G12, G05
- ✅ Auto-check symptoms

### 5. Lanjutkan Diagnosis

Klik **"Lanjut ke Pertanyaan"** → Jawab pertanyaan → Lihat hasil diagnosis

---

## 📝 Contoh Input Lainnya

### Masalah Layar:
```
Layar tidak merespon sentuhan dan kadang berkedip
```

### Masalah Charging:
```
Charger harus digerakkan agar mengisi dan pengisian sangat lambat
```

### Masalah Sistem:
```
Aplikasi sering force close dan smartphone sangat lambat
```

### Kombinasi:
```
HP cepat panas, baterai cepat habis, sering restart sendiri, dan aplikasi force close
```

---

## 🎯 Fitur Utama yang Harus Dicoba

1. **Input NLP** - Ketik keluhan dengan bahasa alami
2. **Pipeline Visual** - Lihat diagram alur preprocessing
3. **Accordion Results** - Buka setiap tahap NLP (10 section)
4. **Stemming Comparison** - Lihat 3 metode stemming
5. **Type & Term Table** - Lihat tabel transformasi token
6. **Weighting** - Lihat grafik frekuensi term
7. **Mapping Gejala** - Lihat gejala yang terdeteksi
8. **Auto-check** - Gejala otomatis tercentang
9. **Manual Selection** - Tetap bisa pilih manual
10. **Forward Chaining** - Diagnosis seperti biasa

---

## 📚 Dokumentasi Lengkap

- **INTEGRASI_NLP.md** - Penjelasan teknis lengkap
- **web-php/README_NLP.md** - Panduan penggunaan detail
- **CONTOH_INPUT_NLP.txt** - 50+ contoh input untuk testing

---

## 🐛 Troubleshooting Cepat

### Server tidak jalan?
```bash
# Cek PHP terinstall
php -v

# Pastikan di folder yang benar
cd "d:\4. SMT 4\kompar\tubes sispak\web-php\public"
```

### Gejala tidak terdeteksi?
- Gunakan frasa yang lebih spesifik
- Lihat hasil di accordion "Phrase Detection"
- Cek keyword di `app/lib/NLPProcessor.php`

### Styling tidak muncul?
- Clear cache browser (Ctrl+F5)
- Cek console browser untuk error

---

## ✅ Checklist Demo

- [ ] Server berjalan di localhost:8000
- [ ] Halaman utama terbuka dengan baik
- [ ] Input NLP: "HP saya cepat panas dan baterainya cepat habis"
- [ ] Klik "Analisis Keluhan dengan NLP"
- [ ] Pipeline visual muncul
- [ ] Accordion results muncul (10 section)
- [ ] Buka accordion "Parsing" - lihat 1 kalimat
- [ ] Buka accordion "Lexical Analysis" - lihat tokens
- [ ] Buka accordion "Stopword Removal" - lihat filtered tokens
- [ ] Buka accordion "Phrase Detection" - lihat 2 phrases
- [ ] Buka accordion "Stemming Comparison" - lihat 3 metode
- [ ] Buka accordion "Lemmatization" - lihat lemma
- [ ] Buka accordion "Type & Term Table" - lihat tabel
- [ ] Buka accordion "Weighting" - lihat frekuensi
- [ ] Buka accordion "Indexing" - lihat index terms
- [ ] Buka accordion "Mapping Gejala" - lihat G12, G05
- [ ] Scroll ke bawah - checkbox G12 dan G05 tercentang
- [ ] Klik "Lanjut ke Pertanyaan"
- [ ] Jawab pertanyaan lanjutan
- [ ] Klik "Tampilkan Diagnosis"
- [ ] Lihat hasil diagnosis dengan prioritas

---

## 🎓 Untuk Presentasi

### Opening (1 menit):
"Sistem pakar diagnosa smartphone yang sudah ada telah diintegrasikan dengan NLP untuk memudahkan input gejala menggunakan bahasa alami."

### Demo (3 menit):
1. Tunjukkan UI modern
2. Input: "HP saya cepat panas dan baterainya cepat habis"
3. Klik analisis
4. Tunjukkan pipeline visual
5. Buka beberapa accordion penting
6. Tunjukkan mapping gejala
7. Lanjut ke diagnosis

### Closing (1 menit):
"Sistem NLP terintegrasi sempurna dengan forward chaining yang sudah ada, memberikan user experience yang lebih baik tanpa mengubah logika diagnosis."

---

## 📞 Need Help?

Baca dokumentasi lengkap di:
- `INTEGRASI_NLP.md` - Teknis
- `web-php/README_NLP.md` - User guide
- `CONTOH_INPUT_NLP.txt` - Testing

---

**Selamat mencoba! 🎉**
