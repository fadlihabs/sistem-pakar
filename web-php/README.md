# Web PHP Sistem Pakar Diagnosa Kerusakan Smartphone

Versi web ini dipisahkan dari backend Python agar struktur proyek tetap rapi, mudah dipahami, dan nyaman dikelola di VS Code.

## Struktur
- `app/data/knowledge.json` basis pengetahuan hasil turunan dari program Python
- `app/lib/KnowledgeBase.php` pembaca data knowledge base
- `app/lib/InferenceEngine.php` mesin inferensi forward chaining untuk aplikasi web
- `public/index.php` halaman utama aplikasi
- `public/assets/css/style.css` styling antarmuka
- `public/assets/js/app.js` interaksi frontend

## Menjalankan

Masuk ke folder `web-php/public`, lalu jalankan server PHP bawaan:

```bash
php -S localhost:8000
```

Setelah itu buka `http://localhost:8000` di browser.
