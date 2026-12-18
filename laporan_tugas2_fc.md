# Tugas 2 Sistem Pakar

## Judul
Implementasi Mesin Inferensi pada Sistem Pakar Diagnosa Kerusakan Smartphone Menggunakan Metode Forward Chaining

## 1. Mesin Inferensi yang Digunakan
Mesin inferensi yang digunakan pada sistem pakar ini adalah **forward chaining**. Metode ini bekerja dengan cara memulai proses penalaran dari fakta atau gejala yang diberikan oleh pengguna, lalu sistem mencocokkan fakta tersebut dengan aturan-aturan pada basis pengetahuan sampai diperoleh kesimpulan berupa jenis kerusakan smartphone.

Pada penelitian ini, forward chaining dipilih karena:

1. Proses diagnosis dimulai dari gejala yang diketahui.
2. Basis pengetahuan direpresentasikan dalam bentuk aturan `IF-THEN`.
3. Metode ini mudah diimplementasikan untuk sistem pakar diagnosis sederhana.

## 2. Komponen Mesin Inferensi
Komponen utama mesin inferensi pada program adalah sebagai berikut:

1. **Working memory (memori kerja)**  
   Berisi fakta awal berupa gejala yang dipilih pengguna.
2. **Rule base (basis aturan)**  
   Berisi aturan-aturan hubungan gejala dengan jenis kerusakan.
3. **Rule matcher**  
   Mencocokkan fakta yang ada dengan bagian `IF` pada setiap aturan.
4. **Rule executor**  
   Menjalankan aturan yang terpenuhi lalu menambahkan kesimpulan ke memori kerja.

## 3. Basis Pengetahuan

### 3.1 Daftar Gejala
| Kode | Gejala |
|---|---|
| G01 | Smartphone tidak dapat menyala |
| G02 | Baterai tidak dapat mengisi daya |
| G03 | Layar tidak merespon sentuhan |
| G04 | Smartphone sering restart tiba-tiba |
| G05 | Baterai cepat habis |

### 3.2 Daftar Kerusakan
| Kode | Kerusakan |
|---|---|
| K01 | Kerusakan baterai |
| K02 | Kerusakan layar sentuh (touchscreen) |
| K03 | Masalah pada sistem operasi |
| K04 | Kerusakan pada port pengisian daya atau charger |
| K05 | Penurunan performa baterai |

### 3.3 Aturan IF-THEN
| Kode Aturan | Aturan |
|---|---|
| R01 | IF G01 AND G02 THEN K01 |
| R02 | IF G03 THEN K02 |
| R03 | IF G04 THEN K03 |
| R04 | IF G02 THEN K04 |
| R05 | IF G05 THEN K05 |

## 4. Perlangkah Mesin Inferensi dengan Sampel Data Manual

### Sampel Kasus
Pengguna memilih gejala berikut:

- G01 = Smartphone tidak dapat menyala
- G02 = Baterai tidak dapat mengisi daya

### Langkah Forward Chaining
1. Sistem memasukkan fakta awal ke memori kerja: `{G01, G02}`.
2. Sistem memeriksa aturan `R01`:  
   `IF G01 AND G02 THEN K01`  
   Karena `G01` dan `G02` ada di memori kerja, maka aturan terpenuhi.
3. Sistem menambahkan fakta baru `K01` ke memori kerja.  
   Memori kerja menjadi `{G01, G02, K01}`.
4. Sistem memeriksa aturan `R04`:  
   `IF G02 THEN K04`  
   Karena `G02` juga ada di memori kerja, maka aturan ini juga terpenuhi.
5. Sistem menambahkan fakta baru `K04` ke memori kerja.  
   Memori kerja menjadi `{G01, G02, K01, K04}`.
6. Sistem memeriksa aturan lainnya (`R02`, `R03`, `R05`), namun tidak ada yang terpenuhi.
7. Proses inferensi berhenti karena tidak ada fakta baru lagi yang dapat ditambahkan.

### Hasil Diagnosa
Berdasarkan gejala yang dipilih, sistem menghasilkan dua kemungkinan diagnosis:

1. `K01` = Kerusakan baterai
2. `K04` = Kerusakan pada port pengisian daya atau charger

Interpretasi hasil:  
Pada kasus ini, smartphone tidak menyala dan tidak dapat mengisi daya. Gejala tersebut mengarah pada kerusakan baterai, namun karena gejala tidak dapat mengisi daya juga berdiri sebagai aturan tersendiri, sistem turut memberikan kemungkinan adanya masalah pada port charging atau charger.

## 5. Implementasi dalam Bentuk Program
Implementasi dibuat dalam bentuk program Python dengan file:

- `fc_diagnosa_smartphone.py`

Program memiliki dua mode:

1. **Demo kasus**  
   Menjalankan beberapa contoh diagnosis otomatis untuk presentasi.
2. **Input manual**  
   Pengguna dapat memilih kode gejala sendiri.

### Alur Program
1. Program menampilkan daftar gejala.
2. Pengguna memilih satu atau beberapa gejala.
3. Program menyimpan gejala sebagai fakta awal.
4. Mesin inferensi melakukan pencocokan aturan secara forward chaining.
5. Jika aturan terpenuhi, kesimpulan kerusakan ditambahkan ke memori kerja.
6. Hasil akhir diagnosis dan solusi awal ditampilkan kepada pengguna.

## 6. Penjelasan Hasil Implementasi
Hasil implementasi menunjukkan bahwa metode forward chaining dapat digunakan dengan baik untuk mendiagnosis kerusakan smartphone berdasarkan gejala yang dipilih pengguna.

Contoh hasil implementasi:

- Jika input `G03`, maka sistem menghasilkan `K02` yaitu kerusakan layar sentuh.
- Jika input `G04`, maka sistem menghasilkan `K03` yaitu masalah pada sistem operasi.
- Jika input `G05`, maka sistem menghasilkan `K05` yaitu penurunan performa baterai.
- Jika input `G01, G02`, maka sistem dapat menghasilkan lebih dari satu diagnosis, yaitu `K01` dan `K04`.

Dari hasil tersebut dapat disimpulkan bahwa:

1. Sistem dapat membaca gejala sebagai fakta awal.
2. Sistem dapat mencocokkan fakta terhadap aturan yang sesuai.
3. Sistem dapat menghasilkan diagnosis secara otomatis berdasarkan rule base.
4. Sistem dapat digunakan sebagai alat bantu diagnosis awal sebelum perangkat dibawa ke teknisi.

## 7. Kelebihan dan Keterbatasan

### Kelebihan
1. Struktur aturan sederhana dan mudah dipahami.
2. Cocok untuk kasus diagnosis berbasis gejala.
3. Hasil diagnosis dapat dijelaskan langkah demi langkah.

### Keterbatasan
1. Sistem hanya bergantung pada aturan yang dimasukkan.
2. Belum ada pembobotan tingkat keyakinan seperti certainty factor.
3. Diagnosis masih bersifat kemungkinan awal, bukan keputusan teknis final.

## 8. Kesimpulan
Mesin inferensi yang digunakan pada sistem pakar diagnosa kerusakan smartphone ini adalah **forward chaining**. Metode ini memulai proses penalaran dari gejala-gejala yang dipilih pengguna, kemudian mencocokkannya dengan aturan pada knowledge base hingga diperoleh diagnosis kerusakan.

Implementasi program menunjukkan bahwa metode forward chaining mampu menjalankan proses diagnosis secara sistematis, sederhana, dan sesuai dengan perancangan yang telah dibuat sebelumnya. Dengan demikian, sistem ini dapat membantu pengguna untuk memperoleh informasi awal terkait kemungkinan kerusakan smartphone secara cepat dan efisien.

## 9. Cara Menjalankan Program
Jalankan perintah berikut di terminal:

```bash
python fc_diagnosa_smartphone.py
```
