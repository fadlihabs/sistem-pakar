"""Sistem pakar diagnosa kerusakan smartphone dengan forward chaining.

Versi ini memperluas basis pengetahuan agar mencakup lebih banyak gejala,
jenis kerusakan, dan aturan inferensi untuk kebutuhan tugas/presentasi.
"""

from __future__ import annotations


GEJALA = {
    "G01": "Smartphone tidak dapat menyala",
    "G02": "Baterai tidak dapat mengisi daya",
    "G03": "Layar tidak merespon sentuhan",
    "G04": "Smartphone sering restart tiba-tiba",
    "G05": "Baterai cepat habis",
    "G06": "Layar blank atau gelap",
    "G07": "Layar berkedip",
    "G08": "Muncul garis pada layar",
    "G09": "Touchscreen bergerak sendiri (ghost touch)",
    "G10": "Charger harus digerakkan agar mengisi",
    "G11": "Persentase baterai naik turun tidak stabil",
    "G12": "Smartphone cepat panas saat digunakan",
    "G13": "Smartphone panas saat diisi daya",
    "G14": "Aplikasi sering force close",
    "G15": "Penyimpanan internal hampir selalu penuh",
    "G16": "Proses booting berhenti di logo",
    "G17": "Tidak ada suara dari speaker",
    "G18": "Suara mikrofon tidak terdengar saat menelepon",
    "G19": "Kamera tidak bisa dibuka",
    "G20": "Hasil kamera buram",
    "G21": "Sinyal seluler sering hilang",
    "G22": "Kartu SIM tidak terbaca",
    "G23": "Wi-Fi tidak bisa diaktifkan",
    "G24": "Bluetooth tidak bisa diaktifkan",
    "G25": "Tombol power tidak berfungsi",
    "G26": "Tombol volume tidak berfungsi",
    "G27": "Getaran tidak berfungsi",
    "G28": "Sensor fingerprint tidak berfungsi",
    "G29": "Sensor proximity tidak berfungsi saat telepon",
    "G30": "Wajah tidak terdeteksi untuk face unlock",
    "G31": "Muncul pesan memori penuh",
    "G32": "Pengisian daya sangat lambat",
    "G33": "Port charging longgar",
    "G34": "Smartphone pernah terkena air",
    "G35": "Speaker berbunyi pecah",
    "G36": "Mikrofon kadang berfungsi kadang tidak",
    "G37": "Lensa kamera kotor atau berembun",
    "G38": "Flash kamera tidak menyala",
    "G39": "GPS tidak akurat",
    "G40": "Jaringan seluler hanya muncul panggilan darurat",
    "G41": "Smartphone mati sendiri saat baterai masih ada",
    "G42": "Indikator charging muncul lalu hilang",
    "G43": "Tidak terdeteksi saat disambungkan ke komputer",
    "G44": "Suara headset tidak keluar",
    "G45": "Jack audio longgar",
    "G46": "LCD retak atau pecah",
    "G47": "Layar memiliki noda hitam",
    "G48": "Muncul iklan/pop-up sendiri",
    "G49": "Perangkat sangat lambat",
    "G50": "Tidak bisa menerima atau mengirim SMS",
}


KERUSAKAN = {
    "K01": {
        "nama": "Kerusakan baterai",
        "solusi": [
            "Kerusakan ini biasanya terjadi ketika baterai sudah mengalami penurunan kesehatan, sel baterai melemah, atau arus yang masuk tidak lagi stabil.",
            "Gejala yang sering muncul antara lain baterai cepat habis, persentase tidak stabil, perangkat tiba-tiba mati, atau ponsel tidak menyala walau sudah diisi daya.",
            "Lakukan pengecekan kesehatan baterai dengan pengujian charging, pengamatan suhu perangkat, dan pemeriksaan apakah baterai menggelembung atau drop.",
            "Jika setelah diuji baterai tetap tidak mampu menyimpan daya dengan baik, penggantian baterai menjadi solusi yang paling aman dan efektif.",
        ],
        "tindakan_pertama": [
            "Hentikan penggunaan berat seperti bermain game, menonton video lama, atau menjalankan banyak aplikasi sekaligus.",
            "Aktifkan mode hemat daya untuk mengurangi konsumsi arus sementara.",
            "Gunakan charger dan kabel yang sesuai spesifikasi agar proses pengecekan lebih akurat.",
            "Jika perangkat terasa panas, biarkan suhu turun terlebih dahulu sebelum diisi ulang.",
        ],
        "pencegahan": [
            "Jangan terlalu sering membiarkan baterai habis sampai 0 persen.",
            "Gunakan charger original atau yang memiliki spesifikasi sesuai perangkat.",
            "Hindari penggunaan sambil charging dalam waktu lama.",
            "Jauhkan ponsel dari suhu panas berlebih seperti dashboard motor atau mobil.",
        ],
    },
    "K02": {
        "nama": "Kerusakan touchscreen",
        "solusi": [
            "Kerusakan touchscreen terjadi ketika lapisan sentuh tidak lagi mampu membaca input jari secara normal.",
            "Gejalanya dapat berupa layar tidak merespon, respon sentuhan terlambat, atau layar bergerak sendiri (ghost touch).",
            "Perlu dibedakan apakah gangguan berasal dari software sementara atau dari kerusakan hardware pada digitizer.",
            "Jika setelah restart, pembersihan layar, dan pelepasan pelindung layar masalah tetap muncul, maka kemungkinan digitizer perlu diganti.",
        ],
        "tindakan_pertama": [
            "Bersihkan layar dari debu, minyak, atau air yang menempel.",
            "Lepaskan tempered glass jika dicurigai mengganggu sensitivitas sentuhan.",
            "Restart perangkat untuk memastikan masalah bukan hanya bug sistem sementara.",
            "Hindari menekan layar terlalu keras karena dapat memperburuk kerusakan digitizer.",
        ],
        "pencegahan": [
            "Gunakan pelindung layar yang berkualitas baik.",
            "Hindari menaruh benda berat di atas smartphone.",
            "Jauhkan perangkat dari cairan karena kelembapan dapat mengganggu lapisan sentuh.",
            "Gunakan casing pelindung untuk mengurangi risiko kerusakan akibat benturan.",
        ],
    },
    "K03": {
        "nama": "Masalah sistem operasi",
        "solusi": [
            "Masalah sistem operasi sering ditandai dengan aplikasi force close, perangkat restart sendiri, lag berat, atau gagal masuk ke sistem secara normal.",
            "Penyebabnya bisa berasal dari file sistem yang korup, update yang gagal, aplikasi tidak kompatibel, atau penyimpanan yang terlalu penuh.",
            "Penanganan dapat dilakukan mulai dari membersihkan cache, menghapus aplikasi mencurigakan, update sistem, hingga install ulang firmware jika kerusakan cukup berat.",
            "Jika gangguan hanya muncul setelah memasang aplikasi tertentu, fokus pertama sebaiknya pada aplikasi tersebut sebelum melakukan tindakan yang lebih besar.",
        ],
        "tindakan_pertama": [
            "Cadangkan data penting seperti kontak, foto, dan dokumen bila perangkat masih bisa diakses.",
            "Restart perangkat terlebih dahulu untuk melihat apakah gangguan hanya sementara.",
            "Hapus aplikasi yang baru dipasang jika setelah itu perangkat mulai bermasalah.",
            "Kosongkan sebagian penyimpanan bila storage hampir penuh.",
        ],
        "pencegahan": [
            "Instal aplikasi hanya dari sumber resmi dan terpercaya.",
            "Lakukan update sistem secara berkala agar bug lama diperbaiki.",
            "Jaga ruang penyimpanan tetap tersedia agar sistem berjalan stabil.",
            "Hindari modifikasi sistem sembarangan jika tidak benar-benar memahami risikonya.",
        ],
    },
    "K04": {
        "nama": "Kerusakan port charging atau charger",
        "solusi": [
            "Kerusakan charging dapat disebabkan oleh kabel rusak, adaptor bermasalah, port longgar, atau pin konektor yang sudah aus.",
            "Gejala yang umum adalah charger harus digerakkan, pengisian sangat lambat, indikator charging putus-putus, atau perangkat tidak terdeteksi komputer.",
            "Pemeriksaan harus dimulai dari komponen paling luar seperti adaptor dan kabel, kemudian dilanjutkan ke port charging pada perangkat.",
            "Jika setelah dibersihkan dan diuji dengan charger lain tetap bermasalah, port charging kemungkinan perlu diperbaiki atau diganti.",
        ],
        "tindakan_pertama": [
            "Hentikan charging sementara untuk menghindari korsleting ringan jika konektor sudah longgar.",
            "Coba gunakan kabel dan adaptor lain yang masih dipastikan bagus.",
            "Bersihkan port charging dengan hati-hati dari debu atau kotoran yang menyumbat.",
            "Jangan menggoyang konektor terlalu keras karena dapat merusak jalur charging lebih parah.",
        ],
        "pencegahan": [
            "Cabut dan pasang charger secara lurus dan perlahan.",
            "Jangan memakai kabel yang sudah rusak, terkelupas, atau longgar.",
            "Hindari penggunaan ponsel sambil charging dengan posisi kabel tertarik.",
            "Jaga area port charging agar tidak terkena air, debu, dan kotoran tebal.",
        ],
    },
    "K05": {
        "nama": "Penurunan performa baterai",
        "solusi": [
            "Penurunan performa baterai berbeda dengan kerusakan total karena perangkat masih bisa digunakan, tetapi daya cepat habis dan tidak stabil.",
            "Masalah ini biasanya muncul pada baterai yang sudah lama dipakai atau sering terpapar panas berlebih.",
            "Langkah penanganan dapat dimulai dengan mengurangi aplikasi latar belakang, mengaktifkan mode hemat daya, dan mengecek aplikasi yang paling boros daya.",
            "Jika performa tidak membaik setelah optimasi, penggantian baterai perlu dipertimbangkan.",
        ],
        "tindakan_pertama": [
            "Turunkan kecerahan layar dan matikan fitur yang tidak sedang dipakai seperti Bluetooth atau GPS.",
            "Tutup aplikasi yang berjalan di latar belakang.",
            "Periksa penggunaan baterai pada menu pengaturan untuk melihat aplikasi paling boros.",
            "Hindari menjalankan game atau aplikasi berat sampai kondisi baterai dipastikan stabil.",
        ],
        "pencegahan": [
            "Hindari kebiasaan bermain game sambil mengisi daya.",
            "Gunakan charger yang sesuai agar pengisian berlangsung normal.",
            "Jangan membiarkan suhu perangkat terlalu panas dalam waktu lama.",
            "Lakukan pengecekan kesehatan baterai secara berkala jika perangkat sudah lama dipakai.",
        ],
    },
    "K06": {
        "nama": "Kerusakan LCD atau panel display",
        "solusi": [
            "Kerusakan LCD atau panel display ditandai dengan layar blank, garis-garis, kedipan berlebihan, noda hitam, atau tampilan pecah.",
            "Masalah ini dapat disebabkan oleh benturan, tekanan, cairan, atau kerusakan konektor fleksibel layar.",
            "Jika kerusakan hanya pada tampilan tetapi ponsel masih hidup, maka fokus penanganan ada pada modul display, bukan sistem utama.",
            "Perbaikan umumnya memerlukan penggantian LCD atau panel layar yang rusak.",
        ],
        "tindakan_pertama": [
            "Matikan perangkat bila layar retak parah atau berkedip sangat kuat.",
            "Jangan menekan, memijat, atau mencoba meratakan layar yang retak.",
            "Lindungi layar dari tekanan tambahan selama belum diperbaiki.",
            "Jika ada data penting, segera backup bila perangkat masih dapat dioperasikan.",
        ],
        "pencegahan": [
            "Gunakan casing dan pelindung layar untuk mengurangi risiko benturan.",
            "Jangan menyimpan ponsel di saku sempit bersama benda keras.",
            "Hindari meletakkan barang berat di atas ponsel.",
            "Jauhkan perangkat dari cairan yang dapat merusak panel display.",
        ],
    },
    "K07": {
        "nama": "Overheating pada perangkat",
        "solusi": [
            "Overheating terjadi saat suhu perangkat naik melebihi batas normal sehingga performa turun dan komponen berisiko cepat rusak.",
            "Penyebabnya bisa berasal dari baterai, aplikasi berat, sistem tidak stabil, atau komponen power yang bekerja tidak normal.",
            "Jika panas hanya muncul saat aktivitas berat, kemungkinan penyebabnya adalah beban kerja berlebih. Namun jika panas muncul saat idle atau charging, perlu dicurigai gangguan hardware.",
            "Pemeriksaan lebih lanjut sebaiknya dilakukan bila panas berlebih terjadi berulang dan disertai restart atau baterai drop.",
        ],
        "tindakan_pertama": [
            "Hentikan charging dan tutup aplikasi berat segera.",
            "Pindahkan perangkat ke tempat teduh dengan suhu normal.",
            "Lepas casing jika casing terlalu tebal dan menyimpan panas.",
            "Biarkan perangkat dingin sendiri, jangan didinginkan secara ekstrem seperti dimasukkan kulkas.",
        ],
        "pencegahan": [
            "Batasi penggunaan berat dalam waktu lama tanpa jeda.",
            "Hindari menaruh perangkat di bawah sinar matahari langsung.",
            "Gunakan charger yang sesuai dan tidak cepat panas.",
            "Rutin cek aplikasi yang sering membuat perangkat bekerja terlalu berat.",
        ],
    },
    "K08": {
        "nama": "Bootloop atau gagal booting",
        "solusi": [
            "Bootloop adalah kondisi ketika smartphone gagal masuk ke sistem dan hanya berhenti di logo atau terus restart berulang.",
            "Penyebab yang sering terjadi antara lain file sistem korup, update gagal, penyimpanan bermasalah, atau modifikasi sistem.",
            "Penanganan awal biasanya melalui recovery mode, pembersihan cache, dan pemeriksaan apakah ada aplikasi atau update terakhir yang menyebabkan error.",
            "Jika kondisi tidak membaik, flashing ulang firmware sering menjadi solusi yang diperlukan.",
        ],
        "tindakan_pertama": [
            "Jangan terus menekan tombol restart berulang-ulang karena tidak selalu menyelesaikan masalah.",
            "Coba masuk ke recovery mode untuk melihat apakah sistem masih bisa diakses secara dasar.",
            "Jika memungkinkan, lakukan wipe cache sebelum langkah yang lebih besar.",
            "Pastikan baterai cukup sebelum mencoba pemulihan sistem.",
        ],
        "pencegahan": [
            "Gunakan firmware resmi dan hindari instalasi modifikasi tanpa pemahaman yang cukup.",
            "Jangan mematikan perangkat saat proses update berlangsung.",
            "Jaga ruang penyimpanan tetap cukup agar sistem dapat bekerja stabil.",
            "Hindari aplikasi yang berpotensi merusak sistem inti.",
        ],
    },
    "K09": {
        "nama": "Kerusakan speaker",
        "solusi": [
            "Kerusakan speaker ditandai dengan suara hilang, suara pecah, atau volume jauh lebih kecil dari biasanya.",
            "Masalah dapat berasal dari lubang speaker yang tersumbat, kerusakan modul speaker, atau efek cairan dan debu.",
            "Jika suara hilang total, perlu dibedakan apakah masalah ada pada speaker utama atau justru pada jalur audio secara keseluruhan.",
            "Apabila pembersihan dan pengecekan software tidak membantu, modul speaker kemungkinan perlu diganti.",
        ],
        "tindakan_pertama": [
            "Cek apakah volume media dan mode senyap sudah benar.",
            "Restart perangkat untuk menghapus kemungkinan bug audio sementara.",
            "Bersihkan area speaker dari debu dengan hati-hati.",
            "Uji dengan beberapa sumber suara agar yakin masalah bukan hanya pada satu aplikasi.",
        ],
        "pencegahan": [
            "Jangan memutar suara di volume maksimum terlalu lama.",
            "Jauhkan ponsel dari air dan kelembapan tinggi.",
            "Rutin membersihkan area speaker dari debu halus.",
            "Gunakan casing yang tidak menutup jalur keluar suara.",
        ],
    },
    "K10": {
        "nama": "Kerusakan mikrofon",
        "solusi": [
            "Kerusakan mikrofon ditandai dengan suara pengguna tidak terdengar, suara putus-putus, atau rekaman sangat kecil.",
            "Gangguan bisa berasal dari lubang mikrofon tersumbat, pengaturan audio, aplikasi tertentu, atau kerusakan pada modul mic.",
            "Pengecekan awal perlu dilakukan dengan perekam suara agar diketahui apakah masalah muncul di semua fungsi audio input atau hanya saat telepon.",
            "Jika suara tetap buruk setelah dibersihkan dan diuji, maka komponen mikrofon perlu diperiksa lebih lanjut.",
        ],
        "tindakan_pertama": [
            "Tes mikrofon menggunakan aplikasi perekam suara.",
            "Pastikan tidak ada mode mute atau pengaturan audio yang aktif tanpa sengaja.",
            "Bersihkan lubang mikrofon dari debu atau kotoran.",
            "Coba lakukan panggilan di aplikasi lain untuk membandingkan hasilnya.",
        ],
        "pencegahan": [
            "Hindari menusuk lubang mikrofon dengan benda tajam.",
            "Jauhkan perangkat dari cairan dan debu berlebihan.",
            "Gunakan casing yang tidak menutupi lubang mikrofon.",
            "Simpan perangkat di tempat yang bersih dan tidak lembap.",
        ],
    },
    "K11": {
        "nama": "Kerusakan modul kamera",
        "solusi": [
            "Kerusakan modul kamera dapat terlihat dari kamera tidak bisa dibuka, hasil foto buram, flash tidak menyala, atau fokus gagal.",
            "Masalah dapat berasal dari lensa kotor, embun pada lensa, konektor fleksibel longgar, atau modul kamera yang mulai rusak.",
            "Jika kamera gagal pada semua aplikasi, kemungkinan masalah lebih mengarah ke hardware daripada aplikasi.",
            "Pemeriksaan fisik pada lensa dan konektor perlu dilakukan bila restart dan pembersihan tidak memberi perubahan.",
        ],
        "tindakan_pertama": [
            "Bersihkan lensa kamera dengan kain lembut dan kering.",
            "Tutup semua aplikasi yang mungkin sedang memakai kamera di latar belakang.",
            "Restart perangkat lalu uji kembali kamera depan dan belakang.",
            "Coba ambil foto di kondisi cahaya cukup untuk memastikan masalah bukan karena pencahayaan.",
        ],
        "pencegahan": [
            "Gunakan pelindung lensa atau casing yang melindungi area kamera.",
            "Hindari benturan langsung pada bagian kamera.",
            "Jangan menyimpan ponsel di tempat lembap karena embun dapat masuk ke lensa.",
            "Bersihkan area kamera secara berkala agar hasil tetap jernih.",
        ],
    },
    "K12": {
        "nama": "Kerusakan jaringan seluler atau antena",
        "solusi": [
            "Gangguan jaringan seluler biasanya ditandai dengan sinyal hilang, SIM tidak terbaca, hanya muncul panggilan darurat, atau SMS gagal terkirim.",
            "Penyebabnya dapat berasal dari kartu SIM, slot SIM, pengaturan jaringan, antena, atau jalur RF pada perangkat.",
            "Jika gangguan tetap muncul meski kartu SIM normal di perangkat lain, maka kemungkinan masalah ada pada smartphone.",
            "Pemeriksaan perlu difokuskan pada pembacaan SIM, kekuatan sinyal, dan kestabilan jaringan di beberapa lokasi berbeda.",
        ],
        "tindakan_pertama": [
            "Aktifkan lalu nonaktifkan mode pesawat beberapa detik.",
            "Lepas dan pasang ulang kartu SIM dengan hati-hati.",
            "Coba perangkat di lokasi lain yang sinyalnya lebih baik.",
            "Periksa apakah mode jaringan sudah sesuai dan tidak terkunci di mode yang salah.",
        ],
        "pencegahan": [
            "Gunakan kartu SIM yang masih baik dan tidak aus.",
            "Hindari benturan pada area slot SIM atau antena.",
            "Jangan sering melepas SIM secara kasar.",
            "Jaga perangkat dari cairan yang dapat merusak jalur jaringan.",
        ],
    },
    "K13": {
        "nama": "Kerusakan modul Wi-Fi",
        "solusi": [
            "Kerusakan modul Wi-Fi biasanya muncul saat Wi-Fi tidak bisa diaktifkan, gagal menemukan jaringan, atau tidak bisa tersambung stabil.",
            "Penyebab bisa berasal dari bug sistem, pengaturan jaringan rusak, atau kerusakan hardware pada modul Wi-Fi.",
            "Jika setelah reset jaringan dan restart router masalah masih tetap sama, kerusakan hardware perlu dicurigai.",
            "Pemeriksaan harus membedakan apakah masalah berasal dari perangkat atau dari jaringan/router.",
        ],
        "tindakan_pertama": [
            "Restart perangkat dan router lebih dulu.",
            "Lakukan forget network pada jaringan yang bermasalah lalu sambungkan ulang.",
            "Coba sambungkan ke jaringan Wi-Fi lain untuk pembanding.",
            "Jika perlu, lakukan reset pengaturan jaringan di perangkat.",
        ],
        "pencegahan": [
            "Hindari modifikasi sistem yang berisiko merusak layanan jaringan.",
            "Lakukan update perangkat secara berkala.",
            "Jaga suhu perangkat agar tidak terlalu panas.",
            "Gunakan jaringan yang aman dan stabil untuk mengurangi error koneksi berulang.",
        ],
    },
    "K14": {
        "nama": "Kerusakan modul Bluetooth",
        "solusi": [
            "Masalah Bluetooth terlihat saat fitur tidak bisa aktif, tidak menemukan perangkat lain, atau koneksi sering putus.",
            "Gangguan bisa disebabkan oleh cache koneksi yang bermasalah, bug sistem, atau modul Bluetooth yang tidak stabil.",
            "Jika Bluetooth gagal pada semua perangkat tujuan, maka penyebab kemungkinan ada di smartphone itu sendiri.",
            "Pemeriksaan awal sebaiknya dilakukan dengan menghapus pair lama dan menguji ke perangkat Bluetooth lain.",
        ],
        "tindakan_pertama": [
            "Matikan lalu hidupkan Bluetooth kembali.",
            "Hapus perangkat yang pernah dipasangkan lalu lakukan pair ulang.",
            "Coba sambungkan ke perangkat Bluetooth lain untuk pembanding.",
            "Restart perangkat jika koneksi masih gagal.",
        ],
        "pencegahan": [
            "Jangan menyimpan terlalu banyak koneksi pair yang tidak dipakai.",
            "Rutin update sistem agar bug koneksi berkurang.",
            "Hindari benturan berat yang dapat mengganggu modul wireless.",
            "Gunakan perangkat Bluetooth yang kompatibel dengan smartphone.",
        ],
    },
    "K15": {
        "nama": "Kerusakan tombol power",
        "solusi": [
            "Kerusakan tombol power ditandai dengan tombol tidak merespon, terasa macet, atau tidak bisa menyalakan serta mengunci layar.",
            "Masalah dapat terjadi pada tombol fisik, fleksibel tombol, atau area kontak di dalam perangkat.",
            "Jika perangkat masih bisa hidup melalui charger namun tombol tetap tidak berfungsi, kerusakan biasanya fokus di tombolnya.",
            "Perbaikan dapat memerlukan penggantian tombol atau fleksibel power.",
        ],
        "tindakan_pertama": [
            "Coba hubungkan perangkat ke charger untuk melihat apakah layar merespons.",
            "Gunakan fitur alternatif seperti double tap to wake jika tersedia.",
            "Hindari menekan tombol terlalu keras atau terlalu sering.",
            "Jika tombol terasa tenggelam, jangan dipaksa karena bisa merusak fleksibel lebih parah.",
        ],
        "pencegahan": [
            "Gunakan tombol power secara wajar dan tidak berlebihan.",
            "Jaga area tombol dari debu dan cairan.",
            "Gunakan casing yang melindungi sisi perangkat tanpa menekan tombol terus-menerus.",
            "Hindari benturan pada sisi tempat tombol power berada.",
        ],
    },
    "K16": {
        "nama": "Kerusakan tombol volume",
        "solusi": [
            "Kerusakan tombol volume membuat pengguna sulit mengatur suara atau menggunakan kombinasi tombol tertentu.",
            "Penyebabnya bisa karena tombol macet, fleksibel putus, atau area tombol terkena debu dan cairan.",
            "Jika volume masih bisa diatur dari layar tetapi tombol fisik tidak bekerja, maka gangguan lebih mengarah ke hardware tombol.",
            "Perbaikan biasanya fokus pada pembersihan atau penggantian komponen tombol volume.",
        ],
        "tindakan_pertama": [
            "Gunakan pengaturan volume melalui layar jika masih memungkinkan.",
            "Jangan menekan tombol volume berulang kali dengan keras.",
            "Periksa apakah tombol terasa tenggelam atau macet.",
            "Restart perangkat untuk memastikan bukan gangguan sistem sementara.",
        ],
        "pencegahan": [
            "Jaga area tombol tetap bersih dan kering.",
            "Hindari benturan pada sisi perangkat.",
            "Gunakan casing yang tidak menekan tombol volume terlalu rapat.",
            "Jangan menggunakan tombol dengan tekanan berlebihan terus-menerus.",
        ],
    },
    "K17": {
        "nama": "Kerusakan motor vibrator",
        "solusi": [
            "Kerusakan motor vibrator terjadi saat ponsel tidak lagi bergetar pada panggilan, notifikasi, atau mode senyap.",
            "Gangguan ini bisa berasal dari pengaturan sistem, bug software, atau motor getar yang sudah rusak.",
            "Jika mode getar sudah aktif tetapi tidak ada reaksi sama sekali, kerusakan hardware perlu dicurigai.",
            "Pengecekan biasanya dilakukan melalui menu pengujian atau fitur getar bawaan sistem.",
        ],
        "tindakan_pertama": [
            "Pastikan mode getar benar-benar aktif di pengaturan.",
            "Restart perangkat untuk menghapus kemungkinan error sistem.",
            "Uji getaran menggunakan mode senyap, panggilan, atau menu diagnostik bila tersedia.",
            "Jangan membongkar perangkat sendiri bila tidak memiliki alat yang tepat.",
        ],
        "pencegahan": [
            "Hindari perangkat jatuh berulang kali.",
            "Jauhkan dari kelembapan dan cairan.",
            "Gunakan casing pelindung agar komponen internal lebih aman saat terbentur.",
            "Jangan memaksa penggunaan jika ada tanda gangguan komponen internal.",
        ],
    },
    "K18": {
        "nama": "Kerusakan sensor fingerprint",
        "solusi": [
            "Kerusakan sensor fingerprint terlihat saat sidik jari sulit dikenali, sering gagal, atau sensor tidak merespon sama sekali.",
            "Masalah bisa disebabkan oleh permukaan sensor kotor, jari basah, sistem bermasalah, atau modul sensor rusak.",
            "Jika pendaftaran ulang sidik jari tetap gagal, maka gangguan cenderung bukan hanya pada data biometrik.",
            "Pemeriksaan lebih lanjut perlu dilakukan pada kebersihan sensor dan fungsi hardware pembacanya.",
        ],
        "tindakan_pertama": [
            "Bersihkan sensor fingerprint dan jari yang digunakan.",
            "Hapus data sidik jari lama lalu daftarkan ulang.",
            "Coba gunakan jari lain sebagai pembanding.",
            "Pastikan tidak ada goresan atau kotoran tebal pada area sensor.",
        ],
        "pencegahan": [
            "Jaga sensor tetap bersih dan kering.",
            "Hindari menggores area sensor dengan benda keras.",
            "Jangan gunakan fingerprint dengan tangan basah atau berminyak.",
            "Gunakan pelindung atau casing yang tidak mengganggu area sensor.",
        ],
    },
    "K19": {
        "nama": "Kerusakan sensor proximity",
        "solusi": [
            "Sensor proximity berfungsi mematikan layar saat ponsel didekatkan ke telinga saat telepon.",
            "Jika sensor ini rusak, layar bisa tetap menyala saat menelepon dan menyebabkan sentuhan tidak sengaja.",
            "Masalah dapat timbul karena sensor tertutup pelindung layar, debu, atau kerusakan setelah ganti layar.",
            "Jika pembersihan area sensor tidak membantu, sensor perlu diperiksa lebih lanjut.",
        ],
        "tindakan_pertama": [
            "Bersihkan area sensor di bagian atas layar.",
            "Periksa apakah tempered glass atau casing menutupi sensor.",
            "Uji kembali saat melakukan panggilan.",
            "Jika baru ganti layar, curigai adanya pemasangan yang mengganggu sensor.",
        ],
        "pencegahan": [
            "Gunakan pelindung layar yang tidak menutup area sensor.",
            "Hindari benturan pada bagian atas ponsel.",
            "Pastikan penggantian layar dilakukan dengan pemasangan yang rapi.",
            "Jaga area sensor tetap bersih dari debu dan minyak.",
        ],
    },
    "K20": {
        "nama": "Kerusakan modul face unlock atau kamera depan",
        "solusi": [
            "Gangguan face unlock dapat muncul saat wajah tidak terdeteksi, proses pembukaan terlalu lama, atau kamera depan bermasalah.",
            "Penyebabnya bisa dari pencahayaan buruk, kamera depan kotor, data wajah tidak akurat, atau modul kamera depan mengalami gangguan.",
            "Jika kamera depan juga bermasalah pada aplikasi lain, maka penyebab lebih mengarah ke hardware.",
            "Pendaftaran ulang wajah dan pemeriksaan kamera depan menjadi langkah utama untuk memastikan sumber masalah.",
        ],
        "tindakan_pertama": [
            "Bersihkan kamera depan dan area sensor di sekitar layar.",
            "Coba gunakan fitur di tempat yang cukup terang.",
            "Daftarkan ulang data wajah bila sistem masih dapat diakses.",
            "Uji kamera depan pada aplikasi kamera untuk melihat apakah hasil normal.",
        ],
        "pencegahan": [
            "Jaga kamera depan tetap bersih dari debu dan sidik jari.",
            "Hindari benturan pada bagian depan perangkat.",
            "Gunakan pelindung layar yang tidak menutup area sensor.",
            "Lakukan update sistem bila fitur biometrik sering gagal tanpa sebab jelas.",
        ],
    },
    "K21": {
        "nama": "Penyimpanan internal penuh atau bermasalah",
        "solusi": [
            "Masalah penyimpanan internal penuh biasanya menyebabkan perangkat lambat, aplikasi force close, pesan memori penuh, dan fungsi tertentu terganggu.",
            "Jika storage terlalu sesak, sistem operasi juga dapat menjadi tidak stabil.",
            "Penanganan berfokus pada pengosongan ruang melalui penghapusan file besar, cache aplikasi, dan pemindahan data.",
            "Jika ruang sudah dikosongkan tetapi masalah tetap berat, bisa jadi terdapat gangguan pada media penyimpanan internal.",
        ],
        "tindakan_pertama": [
            "Hapus file yang tidak penting dari folder unduhan, video, atau gambar duplikat.",
            "Bersihkan cache aplikasi yang ukurannya besar.",
            "Uninstall aplikasi yang jarang dipakai.",
            "Pindahkan file penting ke komputer, cloud, atau penyimpanan eksternal bila memungkinkan.",
        ],
        "pencegahan": [
            "Rutin cek kapasitas penyimpanan minimal beberapa minggu sekali.",
            "Jangan membiarkan storage selalu hampir penuh.",
            "Pindahkan file besar secara berkala ke tempat penyimpanan lain.",
            "Batasi pemasangan aplikasi yang tidak benar-benar diperlukan.",
        ],
    },
    "K22": {
        "nama": "Indikasi kerusakan akibat cairan",
        "solusi": [
            "Kerusakan akibat cairan sangat berbahaya karena bisa memengaruhi banyak komponen sekaligus, seperti charging, speaker, kamera, atau motherboard.",
            "Meskipun perangkat masih menyala setelah terkena air, kerusakan dapat muncul beberapa waktu kemudian karena korosi.",
            "Penanganan yang tepat harus berfokus pada penghentian arus listrik dan pencegahan korosi lebih lanjut.",
            "Pemeriksaan internal secara profesional sangat disarankan untuk melihat apakah ada sisa cairan atau korosi pada papan utama.",
        ],
        "tindakan_pertama": [
            "Segera matikan perangkat jika masih menyala.",
            "Lepaskan dari charger dan jangan mencoba mengisi daya.",
            "Jangan menyalakan ulang hanya untuk mengecek kondisi.",
            "Keringkan bagian luar secara lembut tanpa panas berlebihan.",
        ],
        "pencegahan": [
            "Jauhkan ponsel dari air, minuman, dan tempat lembap.",
            "Gunakan pelindung tahan air bila aktivitas sering dekat cairan.",
            "Jangan menggunakan ponsel dengan tangan basah.",
            "Segera lakukan penanganan yang benar jika perangkat terkena cairan sekecil apa pun.",
        ],
    },
    "K23": {
        "nama": "Kerusakan jack audio atau jalur headset",
        "solusi": [
            "Kerusakan jack audio ditandai dengan suara headset tidak keluar, hanya satu sisi yang berbunyi, atau konektor terasa longgar.",
            "Masalah bisa berasal dari port kotor, jalur audio bermasalah, atau headset yang sebenarnya rusak.",
            "Sebelum menyimpulkan kerusakan pada ponsel, pengujian dengan headset lain sangat penting dilakukan.",
            "Jika semua headset tetap bermasalah, maka port audio atau jalur headset pada perangkat perlu diperiksa.",
        ],
        "tindakan_pertama": [
            "Coba gunakan headset lain yang dipastikan masih bagus.",
            "Bersihkan port audio dari debu atau serat kain.",
            "Pastikan konektor masuk sempurna dan tidak setengah terpasang.",
            "Uji speaker utama untuk memastikan masalah hanya terjadi di jalur headset.",
        ],
        "pencegahan": [
            "Cabut headset secara lurus dan perlahan.",
            "Jangan menarik kabel secara paksa.",
            "Jaga port audio agar tidak kemasukan debu.",
            "Hindari benturan pada area port audio.",
        ],
    },
    "K24": {
        "nama": "Malware atau aplikasi berbahaya",
        "solusi": [
            "Malware biasanya menyebabkan pop-up sendiri, perangkat lambat, aplikasi aneh muncul, atau penggunaan data dan baterai yang tidak wajar.",
            "Masalah ini sering muncul setelah instalasi aplikasi dari sumber tidak resmi atau klik tautan mencurigakan.",
            "Langkah penanganan utama adalah menghapus aplikasi mencurigakan, membersihkan sistem, dan jika perlu melakukan reset pabrik.",
            "Jika setelah pembersihan gangguan masih terus muncul, ada kemungkinan sistem sudah terinfeksi lebih dalam.",
        ],
        "tindakan_pertama": [
            "Matikan izin instalasi dari sumber tidak dikenal.",
            "Hapus aplikasi yang baru diinstal dan tampak mencurigakan.",
            "Lakukan pemindaian keamanan menggunakan fitur bawaan atau aplikasi terpercaya.",
            "Cadangkan data penting bila dirasa perlu melakukan reset pabrik.",
        ],
        "pencegahan": [
            "Instal aplikasi hanya dari toko resmi.",
            "Hindari membuka tautan atau file mencurigakan.",
            "Rutin update sistem keamanan perangkat.",
            "Jangan memberikan izin berlebihan pada aplikasi yang tidak jelas asalnya.",
        ],
    },
    "K25": {
        "nama": "Kerusakan GPS atau sensor lokasi",
        "solusi": [
            "Gangguan GPS terlihat saat lokasi tidak akurat, lambat terdeteksi, atau berpindah-pindah sendiri di aplikasi peta.",
            "Masalah dapat disebabkan oleh pengaturan lokasi, gangguan sensor, atau modul GPS yang melemah.",
            "Sebelum menyimpulkan kerusakan hardware, pastikan mode akurasi tinggi dan koneksi data bekerja normal.",
            "Jika lokasi tetap tidak stabil di area terbuka, pemeriksaan modul GPS menjadi langkah berikutnya.",
        ],
        "tindakan_pertama": [
            "Aktifkan mode lokasi akurasi tinggi.",
            "Coba gunakan GPS di area terbuka agar sinyal satelit lebih mudah diterima.",
            "Restart perangkat lalu uji kembali aplikasi peta.",
            "Pastikan koneksi data dan layanan lokasi aktif normal.",
        ],
        "pencegahan": [
            "Jangan terlalu sering memodifikasi pengaturan lokasi tanpa kebutuhan.",
            "Jaga perangkat dari benturan keras yang bisa memengaruhi sensor.",
            "Gunakan update sistem agar layanan lokasi tetap stabil.",
            "Pastikan aplikasi peta yang digunakan selalu versi terbaru.",
        ],
    },
    "K26": {
        "nama": "Kerusakan IC power atau motherboard",
        "solusi": [
            "Kerusakan IC power atau motherboard termasuk kategori berat karena menyangkut komponen inti pada perangkat.",
            "Gejalanya dapat berupa ponsel mati total, charging tidak stabil, perangkat tidak terdeteksi komputer, atau mati sendiri secara tidak normal.",
            "Masalah ini tidak cukup ditangani hanya dari sisi software karena berkaitan dengan arus, tegangan, dan jalur utama board.",
            "Pemeriksaan teknis menggunakan alat ukur biasanya diperlukan untuk memastikan komponen mana yang rusak.",
        ],
        "tindakan_pertama": [
            "Hentikan penggunaan dan pengisian daya sementara.",
            "Jangan mencoba membongkar perangkat sendiri jika tidak memiliki pengalaman teknis.",
            "Catat gejala yang paling sering muncul agar diagnosis teknisi lebih mudah.",
            "Segera arahkan ke pemeriksaan teknis bila gejalanya berat dan berulang.",
        ],
        "pencegahan": [
            "Gunakan charger yang sesuai spesifikasi.",
            "Hindari benturan keras dan cairan yang dapat merusak papan utama.",
            "Jangan memaksakan penggunaan saat perangkat menunjukkan gejala listrik tidak normal.",
            "Segera lakukan penanganan jika ada tanda overheating, charging aneh, atau mati sendiri berulang.",
        ],
    },
}


PERTANYAAN_TEMPLATE = {
    "G01": [
        "Apakah baterai juga tidak dapat mengisi daya?",
        "Apakah tombol power tidak berfungsi?",
        "Apakah smartphone mati sendiri saat baterai masih ada?",
        "Apakah proses booting berhenti di logo?",
        "Apakah smartphone pernah terkena air?",
    ],
    "G02": [
        "Apakah charger harus digerakkan agar mengisi?",
        "Apakah pengisian daya sangat lambat?",
        "Apakah port charging terasa longgar?",
        "Apakah indikator charging muncul lalu hilang?",
        "Apakah ponsel tidak terdeteksi saat disambungkan ke komputer?",
        "Apakah perangkat pernah terkena air di area charging?",
    ],
    "G03": [
        "Apakah touchscreen bergerak sendiri (ghost touch)?",
        "Apakah layar blank atau gelap?",
        "Apakah layar berkedip?",
        "Apakah muncul garis pada layar?",
        "Apakah LCD retak atau pecah?",
        "Apakah layar memiliki noda hitam?",
    ],
    "G04": [
        "Apakah aplikasi sering force close?",
        "Apakah proses booting berhenti di logo?",
        "Apakah perangkat sangat lambat?",
        "Apakah muncul pesan memori penuh?",
        "Apakah smartphone cepat panas saat digunakan?",
    ],
    "G05": [
        "Apakah persentase baterai naik turun tidak stabil?",
        "Apakah smartphone cepat panas saat digunakan?",
        "Apakah smartphone mati sendiri saat baterai masih ada?",
        "Apakah smartphone panas saat diisi daya?",
        "Apakah aplikasi berjalan berat di latar belakang?",
    ],
    "G06": [
        "Apakah muncul garis pada layar?",
        "Apakah LCD retak atau pecah?",
        "Apakah layar memiliki noda hitam?",
        "Apakah layar berkedip?",
        "Apakah smartphone pernah jatuh atau terbentur?",
    ],
    "G07": [
        "Apakah layar memiliki noda hitam?",
        "Apakah layar blank atau gelap?",
        "Apakah muncul garis pada layar?",
        "Apakah LCD retak atau pecah?",
        "Apakah smartphone pernah terkena air?",
    ],
    "G08": [
        "Apakah layar blank atau gelap?",
        "Apakah layar berkedip?",
        "Apakah LCD retak atau pecah?",
        "Apakah layar memiliki noda hitam?",
        "Apakah touchscreen juga tidak merespon?",
    ],
    "G09": [
        "Apakah layar tidak merespon sentuhan?",
        "Apakah ada pelindung layar yang terlalu tebal?",
        "Apakah layar pernah terkena air?",
        "Apakah layar retak atau pecah?",
        "Apakah ghost touch sering muncul saat charging?",
    ],
    "G10": [
        "Apakah baterai tidak dapat mengisi daya?",
        "Apakah port charging terasa longgar?",
        "Apakah pengisian daya sangat lambat?",
        "Apakah indikator charging muncul lalu hilang?",
        "Apakah kabel charger pernah rusak atau terkelupas?",
    ],
    "G11": [
        "Apakah baterai cepat habis?",
        "Apakah smartphone mati sendiri saat baterai masih ada?",
        "Apakah smartphone cepat panas saat digunakan?",
        "Apakah perangkat sudah lama digunakan lebih dari 2 tahun?",
        "Apakah charging terasa normal tetapi persen baterai melonjak?",
    ],
    "G12": [
        "Apakah smartphone panas saat diisi daya?",
        "Apakah baterai cepat habis?",
        "Apakah perangkat sering restart tiba-tiba?",
        "Apakah smartphone mati sendiri saat baterai masih ada?",
        "Apakah perangkat dipakai untuk game berat dalam waktu lama?",
    ],
    "G13": [
        "Apakah pengisian daya sangat lambat?",
        "Apakah baterai cepat habis?",
        "Apakah charger yang digunakan bukan charger bawaan?",
        "Apakah port charging longgar?",
        "Apakah indikator charging muncul lalu hilang?",
    ],
    "G14": [
        "Apakah smartphone sering restart tiba-tiba?",
        "Apakah perangkat sangat lambat?",
        "Apakah muncul pesan memori penuh?",
        "Apakah sering muncul iklan atau pop-up sendiri?",
        "Apakah aplikasi baru saja diinstal dari sumber tidak resmi?",
    ],
    "G15": [
        "Apakah muncul pesan memori penuh?",
        "Apakah perangkat sangat lambat?",
        "Apakah aplikasi sering force close?",
        "Apakah tidak bisa menerima atau mengirim SMS?",
        "Apakah banyak file video/foto tersimpan di memori internal?",
    ],
    "G16": [
        "Apakah smartphone sering restart tiba-tiba?",
        "Apakah smartphone tidak dapat menyala sempurna?",
        "Apakah sebelumnya gagal update sistem?",
        "Apakah penyimpanan hampir penuh?",
        "Apakah perangkat pernah mati saat proses update?",
    ],
    "G17": [
        "Apakah speaker berbunyi pecah?",
        "Apakah smartphone pernah terkena air?",
        "Apakah suara headset juga tidak keluar?",
        "Apakah volume media sudah maksimal?",
        "Apakah masalah hanya terjadi saat menelepon?",
    ],
    "G18": [
        "Apakah mikrofon kadang berfungsi kadang tidak?",
        "Apakah suara di perekam juga kecil atau hilang?",
        "Apakah perangkat pernah terkena air?",
        "Apakah menggunakan casing yang menutup lubang mic?",
        "Apakah lawan bicara hanya tidak mendengar saat panggilan biasa?",
    ],
    "G19": [
        "Apakah hasil kamera terlihat buram?",
        "Apakah lensa kamera kotor atau berembun?",
        "Apakah flash kamera tidak menyala?",
        "Apakah perangkat terasa lambat saat membuka kamera?",
        "Apakah perangkat pernah terkena air di area kamera?",
    ],
    "G20": [
        "Apakah lensa kamera kotor atau berembun?",
        "Apakah kamera tidak bisa dibuka?",
        "Apakah flash kamera juga tidak menyala?",
        "Apakah hasil hanya buram pada kamera belakang?",
        "Apakah ada retak pada area lensa kamera?",
    ],
    "G21": [
        "Apakah kartu SIM juga sering tidak terbaca?",
        "Apakah jaringan hanya menampilkan panggilan darurat?",
        "Apakah SMS juga tidak bisa dikirim atau diterima?",
        "Apakah perangkat pernah terkena air?",
        "Apakah perangkat sering mati sendiri?",
    ],
    "G22": [
        "Apakah sinyal seluler sering hilang?",
        "Apakah tidak bisa menerima atau mengirim SMS?",
        "Apakah jaringan hanya panggilan darurat?",
        "Apakah kartu SIM sudah dicoba di ponsel lain?",
        "Apakah slot SIM pernah terkena air atau debu tebal?",
    ],
    "G23": [
        "Apakah Bluetooth juga tidak bisa diaktifkan?",
        "Apakah perangkat pernah restart setelah Wi-Fi dinyalakan?",
        "Apakah masalah muncul setelah update sistem?",
        "Apakah hotspot juga tidak bisa aktif?",
        "Apakah perangkat cepat panas saat Wi-Fi dicoba aktif?",
    ],
    "G24": [
        "Apakah Wi-Fi juga tidak bisa diaktifkan?",
        "Apakah perangkat tidak bisa menemukan perangkat Bluetooth lain?",
        "Apakah masalah muncul setelah update sistem?",
        "Apakah Bluetooth pernah hidup lalu langsung mati lagi?",
        "Apakah perangkat pernah jatuh cukup keras?",
    ],
    "G25": [
        "Apakah smartphone tidak dapat menyala?",
        "Apakah tombol terasa keras atau tenggelam?",
        "Apakah perangkat tetap bisa hidup saat dihubungkan ke charger?",
        "Apakah perangkat pernah terkena air?",
        "Apakah pernah terbentur di area tombol power?",
    ],
    "G26": [
        "Apakah tombol volume naik dan turun sama-sama tidak berfungsi?",
        "Apakah tombol terasa keras atau macet?",
        "Apakah perangkat pernah terkena air?",
        "Apakah sisi perangkat pernah terbentur?",
        "Apakah volume masih bisa diubah lewat layar?",
    ],
    "G27": [
        "Apakah mode getar sudah diaktifkan?",
        "Apakah nada dering normal tetapi getaran tidak ada?",
        "Apakah perangkat pernah jatuh?",
        "Apakah setelah update sistem getaran hilang?",
        "Apakah notifikasi lain juga tidak bergetar?",
    ],
    "G28": [
        "Apakah sensor sering gagal membaca sidik jari?",
        "Apakah sensor terlihat kotor atau tergores?",
        "Apakah perangkat pernah terkena air?",
        "Apakah layar/tombol area fingerprint pernah terbentur?",
        "Apakah sidik jari masih tersimpan di pengaturan?",
    ],
    "G29": [
        "Apakah layar tetap menyala saat telepon ditempelkan ke telinga?",
        "Apakah sensor tertutup tempered glass?",
        "Apakah perangkat pernah jatuh di bagian atas layar?",
        "Apakah kamera depan juga bermasalah?",
        "Apakah masalah muncul setelah ganti layar?",
    ],
    "G30": [
        "Apakah kamera depan buram atau kotor?",
        "Apakah wajah tidak terdeteksi di cahaya redup saja?",
        "Apakah sensor fingerprint juga bermasalah?",
        "Apakah perangkat pernah terkena air?",
        "Apakah fitur face unlock gagal setelah ganti layar?",
    ],
    "G31": [
        "Apakah penyimpanan internal hampir selalu penuh?",
        "Apakah perangkat sangat lambat?",
        "Apakah aplikasi sering force close?",
        "Apakah tidak bisa menerima atau mengirim SMS?",
        "Apakah banyak aplikasi media sosial atau video tersimpan?",
    ],
    "G32": [
        "Apakah baterai tidak dapat mengisi daya normal?",
        "Apakah port charging terasa longgar?",
        "Apakah charger harus digerakkan agar mengisi?",
        "Apakah smartphone panas saat diisi daya?",
        "Apakah memakai kabel charger selain bawaan?",
    ],
    "G33": [
        "Apakah charger harus digerakkan agar mengisi?",
        "Apakah pengisian daya sangat lambat?",
        "Apakah baterai tidak dapat mengisi daya?",
        "Apakah indikator charging muncul lalu hilang?",
        "Apakah port sering kemasukan debu atau kotoran?",
    ],
    "G34": [
        "Apakah setelah terkena air baterai tidak dapat mengisi daya?",
        "Apakah speaker tidak berbunyi?",
        "Apakah kamera menjadi buram atau berembun?",
        "Apakah jaringan seluler sering hilang?",
        "Apakah tombol fisik jadi sulit digunakan?",
    ],
    "G35": [
        "Apakah tidak ada suara dari speaker pada volume kecil?",
        "Apakah smartphone pernah terkena air?",
        "Apakah suara pecah hanya saat volume tinggi?",
        "Apakah lubang speaker banyak debu?",
        "Apakah headset mengeluarkan suara normal?",
    ],
    "G36": [
        "Apakah suara mikrofon hilang total saat menelepon?",
        "Apakah perekam suara juga kadang tidak merekam?",
        "Apakah perangkat pernah terkena air?",
        "Apakah casing menutupi lubang mic?",
        "Apakah masalah muncul saat memakai aplikasi tertentu saja?",
    ],
    "G37": [
        "Apakah hasil kamera buram?",
        "Apakah kamera tidak bisa dibuka?",
        "Apakah perangkat pernah terkena air?",
        "Apakah ada retakan di lensa?",
        "Apakah flash kamera juga bermasalah?",
    ],
    "G38": [
        "Apakah kamera juga tidak bisa dibuka?",
        "Apakah hasil kamera buram?",
        "Apakah perangkat pernah terkena air?",
        "Apakah flash gagal di semua aplikasi kamera?",
        "Apakah baterai sedang sangat lemah saat flash dicoba?",
    ],
    "G39": [
        "Apakah GPS tidak akurat di semua aplikasi peta?",
        "Apakah lokasi lambat terdeteksi?",
        "Apakah mode akurasi tinggi sudah diaktifkan?",
        "Apakah perangkat pernah jatuh?",
        "Apakah kompas juga sering tidak akurat?",
    ],
    "G40": [
        "Apakah sinyal seluler sering hilang?",
        "Apakah kartu SIM tidak terbaca?",
        "Apakah SMS juga tidak bisa dikirim atau diterima?",
        "Apakah perangkat pernah terkena air?",
        "Apakah masalah terjadi di semua lokasi?",
    ],
    "G41": [
        "Apakah baterai cepat habis?",
        "Apakah persentase baterai tidak stabil?",
        "Apakah smartphone cepat panas saat digunakan?",
        "Apakah smartphone tidak dapat menyala kembali setelah mati?",
        "Apakah perangkat pernah jatuh atau terkena air?",
    ],
    "G42": [
        "Apakah baterai tidak dapat mengisi daya?",
        "Apakah port charging longgar?",
        "Apakah charger harus digerakkan agar mengisi?",
        "Apakah ponsel tidak terdeteksi saat disambungkan ke komputer?",
        "Apakah kabel charger pernah putus-putus?",
    ],
    "G43": [
        "Apakah indikator charging muncul lalu hilang?",
        "Apakah baterai tidak dapat mengisi daya?",
        "Apakah port charging longgar?",
        "Apakah memakai kabel data yang sudah terbukti bagus?",
        "Apakah port charging pernah terkena air?",
    ],
    "G44": [
        "Apakah jack audio longgar?",
        "Apakah speaker utama tetap berbunyi normal?",
        "Apakah sudah mencoba headset lain?",
        "Apakah ada kotoran di port audio?",
        "Apakah suara hilang hanya di satu sisi headset?",
    ],
    "G45": [
        "Apakah suara headset tidak keluar?",
        "Apakah port audio sering kotor?",
        "Apakah headset harus diputar agar bunyi?",
        "Apakah perangkat pernah jatuh di area port audio?",
        "Apakah speaker utama tetap normal?",
    ],
    "G46": [
        "Apakah layar blank atau gelap?",
        "Apakah muncul garis pada layar?",
        "Apakah touchscreen tidak merespon?",
        "Apakah ada noda hitam pada layar?",
        "Apakah retakan semakin meluas setelah jatuh?",
    ],
    "G47": [
        "Apakah layar berkedip?",
        "Apakah layar blank atau gelap?",
        "Apakah LCD retak atau pecah?",
        "Apakah smartphone pernah tertindih atau jatuh?",
        "Apakah touchscreen juga bermasalah?",
    ],
    "G48": [
        "Apakah perangkat sangat lambat?",
        "Apakah aplikasi sering force close?",
        "Apakah ada aplikasi baru dari sumber tidak resmi?",
        "Apakah kuota/data cepat habis tanpa sebab jelas?",
        "Apakah pop-up muncul bahkan saat tidak membuka browser?",
    ],
    "G49": [
        "Apakah aplikasi sering force close?",
        "Apakah muncul pesan memori penuh?",
        "Apakah penyimpanan internal hampir selalu penuh?",
        "Apakah sering muncul iklan atau pop-up sendiri?",
        "Apakah smartphone sering restart tiba-tiba?",
    ],
    "G50": [
        "Apakah sinyal seluler sering hilang?",
        "Apakah kartu SIM sering tidak terbaca?",
        "Apakah jaringan hanya menampilkan panggilan darurat?",
        "Apakah perangkat terasa sangat lambat saat membuka pesan?",
        "Apakah sering muncul iklan atau pop-up sendiri?",
        "Apakah aplikasi pesan sering force close?",
        "Apakah ada pesan memori penuh?",
        "Apakah smartphone pernah terkena air?",
    ],
}


PERTANYAAN_KODE = {
    "G01": ["G02", "G25", "G41", "G16", "G34"],
    "G02": ["G10", "G32", "G33", "G42", "G43", "G34"],
    "G03": ["G09", "G06", "G07", "G08", "G46", "G47"],
    "G04": ["G14", "G16", "G49", "G31", "G12"],
    "G05": ["G11", "G12", "G41", "G13", "G49"],
    "G06": ["G08", "G46", "G47", "G07", "G34"],
    "G07": ["G47", "G06", "G08", "G46", "G34"],
    "G08": ["G06", "G07", "G46", "G47", "G03"],
    "G09": ["G03", "G46", "G34", "G06", "G02"],
    "G10": ["G02", "G33", "G32", "G42", "G43"],
    "G11": ["G05", "G41", "G12", "G13", "G02"],
    "G12": ["G13", "G05", "G04", "G41", "G49"],
    "G13": ["G32", "G05", "G02", "G33", "G42"],
    "G14": ["G04", "G49", "G31", "G48", "G15"],
    "G15": ["G31", "G49", "G14", "G50", "G48"],
    "G16": ["G04", "G01", "G31", "G14", "G49"],
    "G17": ["G35", "G34", "G44", "G18", "G10"],
    "G18": ["G36", "G34", "G17", "G14", "G19"],
    "G19": ["G20", "G37", "G38", "G49", "G34"],
    "G20": ["G37", "G19", "G38", "G34", "G46"],
    "G21": ["G22", "G40", "G50", "G34", "G41"],
    "G22": ["G21", "G50", "G40", "G34", "G49"],
    "G23": ["G24", "G49", "G04", "G12", "G14"],
    "G24": ["G23", "G49", "G04", "G34", "G14"],
    "G25": ["G01", "G34", "G41", "G26", "G02"],
    "G26": ["G25", "G34", "G49", "G27", "G41"],
    "G27": ["G49", "G04", "G34", "G25", "G26"],
    "G28": ["G30", "G34", "G46", "G29", "G49"],
    "G29": ["G30", "G46", "G19", "G28", "G34"],
    "G30": ["G19", "G37", "G28", "G29", "G34"],
    "G31": ["G15", "G49", "G14", "G50", "G48"],
    "G32": ["G02", "G33", "G10", "G13", "G42"],
    "G33": ["G10", "G32", "G02", "G42", "G43"],
    "G34": ["G02", "G17", "G20", "G21", "G25"],
    "G35": ["G17", "G34", "G44", "G18", "G10"],
    "G36": ["G18", "G34", "G14", "G17", "G49"],
    "G37": ["G20", "G19", "G34", "G38", "G46"],
    "G38": ["G19", "G20", "G34", "G05", "G49"],
    "G39": ["G49", "G23", "G24", "G34", "G41"],
    "G40": ["G21", "G22", "G50", "G34", "G41"],
    "G41": ["G05", "G11", "G12", "G01", "G34"],
    "G42": ["G02", "G33", "G10", "G43", "G32"],
    "G43": ["G42", "G02", "G33", "G34", "G32"],
    "G44": ["G45", "G17", "G35", "G18", "G34"],
    "G45": ["G44", "G17", "G35", "G34", "G49"],
    "G46": ["G06", "G08", "G03", "G47", "G34"],
    "G47": ["G07", "G06", "G46", "G03", "G34"],
    "G48": ["G49", "G14", "G31", "G15", "G50"],
    "G49": ["G14", "G31", "G15", "G48", "G04"],
    "G50": ["G21", "G22", "G40", "G49", "G48", "G14", "G31", "G34"],
}


PERTANYAAN_LANJUTAN = {
    kode: [
        {"kode": kode_terkait, "pertanyaan": pertanyaan}
        for kode_terkait, pertanyaan in zip(PERTANYAAN_KODE[kode], daftar_pertanyaan)
    ]
    for kode, daftar_pertanyaan in PERTANYAAN_TEMPLATE.items()
}


ATURAN = [
    {
        "kode": "R01",
        "if": ["G01", "G02"],
        "then": "K01",
        "penjelasan": "Jika smartphone tidak menyala dan tidak dapat mengisi daya, kemungkinan baterai rusak.",
    },
    {
        "kode": "R02",
        "if": ["G03"],
        "then": "K02",
        "penjelasan": "Jika layar tidak merespon sentuhan, kemungkinan touchscreen rusak.",
    },
    {
        "kode": "R03",
        "if": ["G04", "G14"],
        "then": "K03",
        "penjelasan": "Restart tiba-tiba dan aplikasi force close mengarah pada masalah sistem operasi.",
    },
    {
        "kode": "R04",
        "if": ["G02", "G10"],
        "then": "K04",
        "penjelasan": "Tidak bisa charging dan konektor harus digerakkan mengarah ke kerusakan port charging.",
    },
    {
        "kode": "R05",
        "if": ["G05", "G11"],
        "then": "K05",
        "penjelasan": "Baterai cepat habis dan persentase tidak stabil menunjukkan performa baterai menurun.",
    },
    {
        "kode": "R06",
        "if": ["G06", "G08"],
        "then": "K06",
        "penjelasan": "Layar blank dan bergaris menunjukkan kerusakan LCD atau panel display.",
    },
    {
        "kode": "R07",
        "if": ["G07", "G47"],
        "then": "K06",
        "penjelasan": "Layar berkedip dan terdapat noda hitam menunjukkan panel display bermasalah.",
    },
    {
        "kode": "R08",
        "if": ["G12", "G13"],
        "then": "K07",
        "penjelasan": "Panas saat digunakan dan diisi daya mengarah pada overheating perangkat.",
    },
    {
        "kode": "R09",
        "if": ["G16", "G04"],
        "then": "K08",
        "penjelasan": "Boot berhenti di logo dan restart sendiri menunjukkan bootloop atau gagal booting.",
    },
    {
        "kode": "R10",
        "if": ["G17"],
        "then": "K09",
        "penjelasan": "Tidak ada suara speaker menunjukkan speaker bermasalah.",
    },
    {
        "kode": "R11",
        "if": ["G35"],
        "then": "K09",
        "penjelasan": "Suara speaker pecah menunjukkan kualitas speaker menurun atau komponen rusak.",
    },
    {
        "kode": "R12",
        "if": ["G18"],
        "then": "K10",
        "penjelasan": "Suara mikrofon tidak terdengar menunjukkan mikrofon bermasalah.",
    },
    {
        "kode": "R13",
        "if": ["G36"],
        "then": "K10",
        "penjelasan": "Mikrofon yang putus-putus menunjukkan kerusakan pada jalur atau modul mikrofon.",
    },
    {
        "kode": "R14",
        "if": ["G19"],
        "then": "K11",
        "penjelasan": "Kamera tidak bisa dibuka menunjukkan modul kamera atau driver bermasalah.",
    },
    {
        "kode": "R15",
        "if": ["G20", "G37"],
        "then": "K11",
        "penjelasan": "Kamera buram dan lensa kotor/berembun mengarah ke masalah modul kamera.",
    },
    {
        "kode": "R16",
        "if": ["G38"],
        "then": "K11",
        "penjelasan": "Flash kamera yang tidak menyala menunjukkan gangguan pada modul kamera atau lampu flash.",
    },
    {
        "kode": "R17",
        "if": ["G21", "G40"],
        "then": "K12",
        "penjelasan": "Sinyal hilang dan hanya panggilan darurat mengarah ke masalah jaringan seluler atau antena.",
    },
    {
        "kode": "R18",
        "if": ["G22", "G50"],
        "then": "K12",
        "penjelasan": "SIM tidak terbaca dan SMS gagal menunjukkan gangguan modul jaringan/SIM.",
    },
    {
        "kode": "R19",
        "if": ["G23"],
        "then": "K13",
        "penjelasan": "Wi-Fi yang tidak bisa diaktifkan mengarah ke kerusakan modul Wi-Fi.",
    },
    {
        "kode": "R20",
        "if": ["G24"],
        "then": "K14",
        "penjelasan": "Bluetooth yang tidak bisa diaktifkan mengarah ke kerusakan modul Bluetooth.",
    },
    {
        "kode": "R21",
        "if": ["G25"],
        "then": "K15",
        "penjelasan": "Tombol power yang tidak berfungsi menunjukkan kerusakan tombol power.",
    },
    {
        "kode": "R22",
        "if": ["G26"],
        "then": "K16",
        "penjelasan": "Tombol volume yang tidak berfungsi menunjukkan kerusakan tombol volume.",
    },
    {
        "kode": "R23",
        "if": ["G27"],
        "then": "K17",
        "penjelasan": "Getaran yang tidak berfungsi menunjukkan motor vibrator bermasalah.",
    },
    {
        "kode": "R24",
        "if": ["G28"],
        "then": "K18",
        "penjelasan": "Fingerprint yang gagal mengarah ke kerusakan sensor fingerprint.",
    },
    {
        "kode": "R25",
        "if": ["G29"],
        "then": "K19",
        "penjelasan": "Sensor proximity yang gagal saat telepon menunjukkan sensor proximity bermasalah.",
    },
    {
        "kode": "R26",
        "if": ["G30"],
        "then": "K20",
        "penjelasan": "Face unlock yang gagal mengarah ke masalah modul face unlock atau kamera depan.",
    },
    {
        "kode": "R27",
        "if": ["G15", "G31"],
        "then": "K21",
        "penjelasan": "Penyimpanan hampir selalu penuh dan ada pesan memori penuh menunjukkan masalah storage.",
    },
    {
        "kode": "R28",
        "if": ["G34", "G02"],
        "then": "K22",
        "penjelasan": "Riwayat terkena air dan masalah charging menunjukkan indikasi kerusakan akibat cairan.",
    },
    {
        "kode": "R29",
        "if": ["G34", "G17"],
        "then": "K22",
        "penjelasan": "Riwayat terkena air dan speaker bermasalah mengarah ke kerusakan akibat cairan.",
    },
    {
        "kode": "R30",
        "if": ["G44", "G45"],
        "then": "K23",
        "penjelasan": "Suara headset hilang dan jack longgar menunjukkan kerusakan jack audio.",
    },
    {
        "kode": "R31",
        "if": ["G48", "G49"],
        "then": "K24",
        "penjelasan": "Pop-up sendiri dan perangkat lambat mengarah pada malware atau aplikasi berbahaya.",
    },
    {
        "kode": "R32",
        "if": ["G39"],
        "then": "K25",
        "penjelasan": "GPS yang tidak akurat menunjukkan masalah pada modul lokasi.",
    },
    {
        "kode": "R33",
        "if": ["G01", "G41"],
        "then": "K26",
        "penjelasan": "Tidak menyala dan sering mati sendiri meski baterai ada dapat mengarah ke IC power atau motherboard.",
    },
    {
        "kode": "R34",
        "if": ["G42", "G43"],
        "then": "K26",
        "penjelasan": "Charging putus-putus dan tidak terdeteksi komputer bisa menunjukkan jalur board bermasalah.",
    },
    {
        "kode": "R35",
        "if": ["G03", "G09"],
        "then": "K02",
        "penjelasan": "Touch tidak merespon dan ghost touch menunjukkan digitizer bermasalah.",
    },
    {
        "kode": "R36",
        "if": ["G06", "G46"],
        "then": "K06",
        "penjelasan": "Layar blank disertai LCD retak menunjukkan kerusakan display fisik.",
    },
    {
        "kode": "R37",
        "if": ["G02", "G32", "G33"],
        "then": "K04",
        "penjelasan": "Charging gagal/lambat dengan port longgar menguatkan diagnosis kerusakan port charging.",
    },
    {
        "kode": "R38",
        "if": ["G05", "G12", "G41"],
        "then": "K01",
        "penjelasan": "Baterai cepat habis, perangkat panas, dan mati sendiri mengarah ke kerusakan baterai.",
    },
    {
        "kode": "R39",
        "if": ["G14", "G49", "G31"],
        "then": "K21",
        "penjelasan": "Perangkat lambat, aplikasi force close, dan memori penuh menunjukkan masalah storage.",
    },
    {
        "kode": "R40",
        "if": ["G21", "G22"],
        "then": "K12",
        "penjelasan": "Sinyal hilang dan SIM tidak terbaca menunjukkan gangguan jaringan seluler.",
    },
]


def forward_chaining(fakta_awal: list[str]) -> tuple[set[str], list[dict[str, object]]]:
    """Menjalankan mesin inferensi forward chaining."""
    memori_kerja = set(fakta_awal)
    jejak = []
    aturan_sudah_dipakai: set[str] = set()

    ada_perubahan = True
    while ada_perubahan:
        ada_perubahan = False
        for aturan in ATURAN:
            kondisi = set(aturan["if"])
            kesimpulan = aturan["then"]

            if aturan["kode"] in aturan_sudah_dipakai:
                continue

            if kondisi.issubset(memori_kerja):
                aturan_sudah_dipakai.add(aturan["kode"])
                langkah = {
                    "aturan": aturan["kode"],
                    "kondisi": list(aturan["if"]),
                    "kesimpulan": kesimpulan,
                    "fakta_sebelum": sorted(memori_kerja),
                    "fakta_baru": kesimpulan not in memori_kerja,
                    "penjelasan": aturan["penjelasan"],
                }
                memori_kerja.add(kesimpulan)
                langkah["fakta_sesudah"] = sorted(memori_kerja)
                jejak.append(langkah)
                ada_perubahan = True

    return memori_kerja, jejak


def tampilkan_ringkasan_basis_pengetahuan() -> None:
    print(f"Jumlah gejala      : {len(GEJALA)}")
    print(f"Jumlah kerusakan   : {len(KERUSAKAN)}")
    print(f"Jumlah aturan      : {len(ATURAN)}")


def tampilkan_daftar_gejala() -> None:
    print("DAFTAR GEJALA")
    for kode, deskripsi in GEJALA.items():
        print(f"{kode} - {deskripsi}")


def tampilkan_hasil(fakta_awal: list[str], fakta_akhir: set[str], jejak: list[dict[str, object]]) -> None:
    hasil_diagnosa = [kode for kode in fakta_akhir if kode.startswith("K")]
    print("\nHASIL DIAGNOSA")
    if not hasil_diagnosa:
        print("- Sistem belum dapat menentukan kerusakan berdasarkan gejala yang dipilih.")
        return

    for kode in sorted(hasil_diagnosa):
        info = KERUSAKAN[kode]
        print(f"- {kode}: {info['nama']}")
        print("  Penjelasan hasil diagnosa:")
        for item in info["solusi"]:
            print(f"  - {item}")
        print("  Tindakan pertama yang disarankan:")
        for item in info["tindakan_pertama"]:
            print(f"  - {item}")
        print("  Pencegahan ke depannya:")
        for item in info["pencegahan"]:
            print(f"  - {item}")


def ajukan_pertanyaan_lanjutan(pilihan_awal: list[str]) -> list[str]:
    fakta_tambahan = []
    pemicu_ditanya: set[str] = set()

    for kode_awal in pilihan_awal:
        if kode_awal not in PERTANYAAN_LANJUTAN or kode_awal in pemicu_ditanya:
            continue

        pemicu_ditanya.add(kode_awal)
        print(f"\nPertanyaan lanjutan untuk {kode_awal} - {GEJALA[kode_awal]}")
        for item in PERTANYAAN_LANJUTAN[kode_awal]:
            while True:
                jawaban = input(f"- {item['pertanyaan']} [y/n]: ").strip().lower()
                if jawaban in {"y", "n"}:
                    break
                print("Masukkan 'y' untuk ya atau 'n' untuk tidak.")

            if jawaban == "y" and item["kode"] not in pilihan_awal and item["kode"] not in fakta_tambahan:
                fakta_tambahan.append(item["kode"])

    return fakta_tambahan


def mode_interaktif() -> None:
    tampilkan_ringkasan_basis_pengetahuan()
    print()
    tampilkan_daftar_gejala()
    print("\nMasukkan kode gejala dipisahkan koma, contoh: G01,G02,G41")
    masukan = input("Gejala yang dipilih: ").upper().strip()
    pilihan = [item.strip() for item in masukan.split(",") if item.strip()]

    invalid = [kode for kode in pilihan if kode not in GEJALA]
    if invalid:
        print(f"Kode gejala tidak dikenal: {', '.join(invalid)}")
        return

    fakta_tambahan = ajukan_pertanyaan_lanjutan(pilihan)
    if fakta_tambahan:
        print("\nGejala tambahan dari pertanyaan lanjutan:")
        for kode in fakta_tambahan:
            print(f"- {kode}: {GEJALA[kode]}")
        pilihan.extend(fakta_tambahan)

    fakta_akhir, jejak = forward_chaining(pilihan)
    tampilkan_hasil(pilihan, fakta_akhir, jejak)


def demo_kasus() -> None:
    kasus_uji = {
        "Kasus 1 - Baterai/Charging": ["G01", "G02", "G32", "G33"],
        "Kasus 2 - Layar/Touchscreen": ["G03", "G09", "G06", "G46"],
        "Kasus 3 - Sistem/Storage": ["G04", "G14", "G49", "G31"],
        "Kasus 4 - Jaringan": ["G21", "G22", "G40"],
        "Kasus 5 - Kerusakan Cairan": ["G34", "G02", "G17"],
    }

    for nama, fakta_awal in kasus_uji.items():
        print("=" * 80)
        print(nama)
        fakta_akhir, jejak = forward_chaining(fakta_awal)
        tampilkan_hasil(fakta_awal, fakta_akhir, jejak)
        print()


if __name__ == "__main__":
    print("SISTEM PAKAR DIAGNOSA KERUSAKAN SMARTPHONE")
    print("Metode inferensi: Forward Chaining")
    tampilkan_ringkasan_basis_pengetahuan()
    print("\nPilih mode:")
    print("1. Demo kasus")
    print("2. Input manual")
    pilihan = input("Masukkan pilihan [1/2]: ").strip()

    if pilihan == "1":
        demo_kasus()
    elif pilihan == "2":
        mode_interaktif()
    else:
        print("Pilihan tidak valid.")
