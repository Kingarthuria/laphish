# Tahap 1: Planning & Requirement Analysis

Proyek: **LaPhish: Lapor dan Cek Phishing di Kampus**

## 1. Latar belakang masalah

Mahasiswa, dosen, dan staf kampus sering menerima pesan phishing lewat email, WhatsApp, SMS, dan media sosial. Bentuknya bermacam-macam: tautan login palsu, pengumuman beasiswa atau hadiah palsu, lowongan kerja palsu, sampai file APK yang menyamar sebagai undangan.

Cara penanganan yang berjalan saat ini (manual):
- Peringatan diteruskan dari grup ke grup chat. Pesannya cepat tenggelam dan tidak bisa dicari ulang.
- Tidak ada catatan terpusat, sehingga unit TI tidak tahu berapa kasus yang terjadi dan jenis apa yang paling sering muncul.
- Orang yang menerima tautan mencurigakan tidak punya tempat untuk mengecek apakah tautan itu sudah pernah dilaporkan.
- Pelapor tidak tahu apakah laporannya ditindaklanjuti.

Data pendukung:
Sepanjang 2025, Anti-Phishing Working Group (APWG) mencatat 3,8 juta serangan phishing di seluruh dunia, dan phishing melalui SMS terus meningkat karena dapat menghindari filter email (APWG, 2026). Di Indonesia, BSSN mencatat 47,2 juta anomali trafik terkait situs phishing sepanjang 2023, terbanyak kedua setelah Trojan RAT, dan memasukkan phishing ke dalam 10 besar insiden yang ditangani (BSSN, 2024). Salah satu modus yang menonjol adalah file APK berkedok undangan pernikahan yang disebarkan lewat WhatsApp (BSSN, 2024).

> Catatan: angka BSSN adalah jumlah deteksi anomali trafik, bukan jumlah korban atau serangan. Jangan diringkas menjadi "47 juta serangan phishing".

Referensi:
- Anti-Phishing Working Group. (2026). *Phishing activity trends report: 4th quarter 2025*. https://docs.apwg.org/reports/apwg_trends_report_q4_2025.pdf (hlm. 3–4)
- Badan Siber dan Sandi Negara. (2024). *Lanskap keamanan siber Indonesia 2023*. Id-SIRTII/CC – BSSN. https://www.bssn.go.id/monitoring-keamanan-siber/ (hlm. 15–16, 58, 104)

## 2. Tujuan

1. Menyediakan satu tempat untuk melaporkan insiden phishing di lingkungan kampus.
2. Membantu pengguna mengecek tautan, email, atau nomor mencurigakan sebelum menanggapinya.
3. Membantu unit TI mengelola, memverifikasi, dan memantau status penanganan laporan.
4. Menyediakan rekap kasus per kategori, kanal, dan periode sebagai bahan sosialisasi keamanan.

## 3. Pengguna (aktor)

| Aktor | Siapa | Akses |
|---|---|---|
| Pengunjung | Mahasiswa, dosen, staf (sivitas akademika) | Tanpa login. Bisa melapor, mengecek indikator, dan melacak status laporan dengan kode tiket. |
| Admin | Petugas unit TI kampus | Wajib login. Mengelola semua data dan memverifikasi laporan. |

## 4. Nilai manfaat

Perbandingan cara manual saat ini (peringatan lewat grup chat) dengan LaPhish:

| Aspek | Cara manual (grup chat) | Dengan LaPhish |
|---|---|---|
| Pencatatan | Peringatan tersebar di banyak grup dan cepat tenggelam | Semua laporan tersimpan di satu database |
| Mengecek tautan mencurigakan | Harus menggulir riwayat chat atau bertanya ke grup | Tempel tautan di halaman Cek, hasil langsung muncul |
| Laporan ganda | Tautan yang sama diteruskan berkali-kali tanpa diketahui sudah dilaporkan | Tautan yang sama tersimpan sekali dan terhubung ke semua laporannya |
| Kejelasan tindak lanjut | Pelapor tidak tahu apakah laporannya ditangani | Pelapor melacak status dan catatan admin dengan kode tiket |
| Rekap untuk sosialisasi | Unit TI harus menghitung manual, atau tidak ada data sama sekali | Dashboard menampilkan jumlah per status, kategori, kanal, dan bulan secara otomatis |
| Keamanan saat berbagi | Tautan berbahaya ikut diteruskan dalam bentuk yang bisa diklik | Tautan ditampilkan dalam bentuk *defanged* sehingga tidak bisa diklik |
| Privasi pelapor | Nama dan nomor pengirim peringatan terlihat oleh seluruh anggota grup | Identitas opsional dan tidak tampil di halaman publik |

## 5. Ruang lingkup

**Termasuk:**
- Pelaporan insiden beserta 1–5 indikator (URL, email, nomor telepon).
- Pengecekan indikator dengan pencocokan terhadap data indikator yang tercatat (dari laporan maupun yang ditambahkan admin).
- Pelacakan status laporan memakai kode tiket.
- Panel admin: CRUD laporan, indikator, kategori, dan kanal; perubahan status beserta riwayatnya; dashboard rekap.

**Tidak termasuk (bisa dikembangkan di fase lanjutan):**
- Akun untuk pengunjung.
- Halaman kelola akun admin. Akun admin dibuat lewat file `.sql`.
- Unggah tangkapan layar atau file bukti, karena menambah risiko keamanan unggah file.
- Data peran pelapor (mahasiswa/dosen/staf) dan rekap per peran.
- Status lanjutan setelah Valid/Tidak valid (misalnya "Selesai").
- Deteksi otomatis atau model machine learning.
- Pemblokiran tautan, pengiriman notifikasi email/WhatsApp, dan deploy online.

## 6. Kebutuhan fungsional

### Pengunjung
| Kode | Kebutuhan | Keterangan |
|---|---|---|
| FR-01 | Melihat beranda | Berisi penjelasan singkat aplikasi dan tombol menuju Lapor, Cek, dan Lacak. |
| FR-02 | Mengirim laporan phishing | Isian: kanal, kategori, tanggal kejadian, kronologi, dan 1–5 indikator (jenis + nilai). Identitas pelapor (nama, email) boleh dikosongkan. Kolom kronologi mengingatkan pelapor agar tidak menulis kata sandi, kode OTP, atau nomor identitas. Laporan berisi sama yang dikirim ulang dari browser yang sama (misalnya Back lalu Kirim) tidak disimpan dua kali. |
| FR-03 | Menerima kode tiket | Setelah laporan terkirim, sistem menampilkan kode unik acak yang tidak bisa ditebak, misalnya `LP-7F3K9QX2`. Halaman kode tiket bisa dibuka ulang selama 10 menit, lalu kodenya dihapus dari sesi agar tidak terbaca pengguna berikutnya di komputer bersama. Kode bisa disalin dengan satu tombol (butuh JavaScript; tanpa itu, kode disalin manual). Jika ada isian indikator yang sama dengan isian lain di form yang sama, halaman ini menyebut jumlah yang digabung dan jumlah indikator yang tersimpan. |
| FR-04 | Melacak status laporan | Memasukkan kode tiket untuk melihat status terakhir dan riwayatnya. Kode tiket boleh ditulis dengan huruf kecil, tanpa tanda "-", atau dengan spasi. Tombol "Lihat laporan saya" membuka kronologi dan indikator yang dikirim pelapor (nilai indikator dalam bentuk defanged). Identitas pelapor tidak ditampilkan. |
| FR-05 | Mengecek indikator | Memilih jenis (URL, Email, atau Nomor) lalu memasukkan nilainya. Nilai dinormalisasi sesuai jenisnya lalu dicocokkan dengan data indikator. Hasil ditentukan oleh status verifikasi indikator: **Terverifikasi phishing**, **Tercatat, masih ditinjau**, **Sudah diperiksa, tidak terbukti phishing**, atau **Belum ada data**. Tiga hasil terakhir disertai imbauan untuk tetap waspada. Untuk URL, hasil Belum ada data dan Tercatat, masih ditinjau diberi peringatan tambahan jika alamat lain dengan domain pemilik yang sama sudah terverifikasi phishing, kecuali domain layanan bersama seperti pemendek tautan. Di bedah alamat, domain layanan bersama diberi label "layanan bersama, siapa pun bisa membuat tautan", bukan "pemilik situs". Email yang ditempel saat jenis URL dipilih ditolak dengan petunjuk untuk memilih jenis Email, dan nomor telepon dengan petunjuk untuk memilih jenis Nomor. Di bedah alamat, alamat IP diberi label "alamat IP: tanpa nama domain". Untuk tautan chat WhatsApp (`wa.me/628...` atau `api.whatsapp.com/send?phone=...`), nomor tujuannya juga dicocokkan dengan indikator Nomor, dan nomor yang tercatat Phishing atau Belum disebut di hasil Belum ada data dan Tercatat, masih ditinjau. Sebaliknya, Cek jenis Nomor menyebut tautan WhatsApp ke nomor itu yang tercatat Phishing atau Belum, di dua hasil yang sama. |

### Admin
| Kode | Kebutuhan | Keterangan |
|---|---|---|
| FR-06 | Login dan logout | Memakai username dan password. Password disimpan dalam bentuk hash. |
| FR-07 | Dashboard rekap | Kartu ringkasan jumlah laporan per status (dikelompokkan menjadi Perlu tindakan dan Sudah diputuskan), grafik garis per bulan (laporan masuk dan laporan Valid, berdasarkan tanggal laporan masuk), dan batang mendatar per kategori dan per kanal. Angkanya tetap tertulis sebagai teks. Grafik ditambah 2026-12-03; sebelumnya kartu dan tabel angka. |
| FR-08 | Kelola laporan (CRUD) | **Create** dilakukan pengunjung lewat formulir lapor (FR-02). Admin melihat daftar dengan pencarian (kode tiket, boleh tanpa tanda "-" atau dengan spasi seperti di Lacak, atau kata di kronologi) dan filter (status, kategori, rentang tanggal laporan masuk), melihat detail, mengubah kategori dan kanal, dan menghapus. Tanggal kejadian dan kronologi adalah keterangan pelapor, jadi admin tidak bisa mengubahnya (hanya bisa menghapus laporan). Indikator dikelola lewat FR-10. |
| FR-09 | Mengubah status laporan | Status: Baru, Ditinjau, Valid, Tidak valid. Status Baru diberikan sistem saat laporan masuk. Admin memilih Ditinjau, Valid, atau Tidak valid; alur umumnya Ditinjau lalu Valid / Tidak valid, tetapi urutannya bebas. Setiap perubahan dicatat beserta catatan admin dan waktunya. Memilih status yang sama dengan status sekarang hanya menambah riwayat jika ada catatan baru, supaya halaman Lacak tidak berisi baris kembar. Status laporan menggambarkan **penanganan kasus**. Jika laporan berstatus Valid atau Tidak valid tetapi ada indikator yang belum diverifikasi, detail laporan menampilkan pengingat. Pengingat juga muncul jika laporan Tidak valid masih punya indikator Phishing (misalnya setelah dibalik dari Valid), beserta jumlah yang juga dipakai laporan Valid lain; indikatornya tidak diubah otomatis. Saat mengubah status, admin bisa memilih untuk ikut menandai indikator yang masih Belum (Valid menjadi Phishing, Tidak valid menjadi Bukan phishing). |
| FR-10 | Kelola indikator (CRUD) | Satu indikator bisa terkait dengan banyak laporan. Admin menetapkan status verifikasi (Belum, Phishing, Bukan phishing). Status verifikasi menentukan **hasil fitur Cek**. Admin juga bisa menambah indikator tanpa laporan, misalnya dari peringatan resmi, dengan mengisi catatan sumbernya. Verifikasi bisa dilakukan langsung dari halaman detail laporan. Yang bisa diubah hanya status verifikasi dan catatan; nilai indikator tidak bisa diubah. Jika indikator yang ditambahkan sudah tercatat, sistem menampilkan pesan dan tautan ke data yang sudah ada. Indikator yang masih terkait laporan tidak bisa dihapus karena menjadi bukti laporan, tetapi bisa ditandai Bukan phishing. |
| FR-11 | Kelola kategori (CRUD) | Contoh: pencurian akun, hadiah/beasiswa palsu, lowongan palsu, APK berbahaya. Deskripsi kategori tampil sebagai teks bantuan di formulir lapor. Nama dirapikan sebelum disimpan (spasi beruntun dan karakter tak terlihat), dan nama "Lainnya" tidak bisa diganti. |
| FR-12 | Kelola kanal (CRUD) | Contoh: email, WhatsApp, SMS, media sosial, situs web. Nama dirapikan dan nama "Lainnya" tidak bisa diganti, sama seperti kategori. |
| FR-13 | Mencegah penghapusan data yang masih dipakai | Kategori, kanal, atau indikator yang masih terkait laporan tidak bisa dihapus. Sistem menampilkan pesan yang jelas. |

## 7. Kebutuhan non-fungsional

### Perangkat lunak
| Komponen | Spesifikasi |
|---|---|
| Sistem operasi | Windows 11 |
| Web server | XAMPP: Apache, PHP 8.2.12 (ekstensi `pdo_mysql`, `mbstring`, dan `intl`), MariaDB 10.4.32 |
| Pengelola database | phpMyAdmin (bawaan XAMPP) |
| Front-end | Bootstrap 5 |
| Browser | Google Chrome atau Microsoft Edge versi terbaru |
| Alat bantu | Visual Studio Code, Mermaid untuk ERD (draw.io opsional), wireframe HTML statis untuk mockup (`docs/mockup/`), Git dan GitHub |

### Perangkat keras (minimal)
| Komponen | Spesifikasi |
|---|---|
| Prosesor | Dual-core 2 GHz |
| RAM | 4 GB |
| Penyimpanan kosong | 2 GB untuk XAMPP dan proyek |

### Kualitas sistem
| Kode | Aspek | Kebutuhan |
|---|---|---|
| NFR-01 | Keamanan kueri | Semua kueri memakai PDO prepared statement. |
| NFR-02 | Keamanan tampilan | Semua output di-escape dengan `htmlspecialchars` untuk mencegah XSS. |
| NFR-03 | Keamanan indikator | URL berbahaya ditampilkan dalam bentuk *defanged* (`hxxp://contoh[.]com`), tidak pernah sebagai link yang bisa diklik. |
| NFR-04 | Autentikasi | Password memakai `password_hash`/`password_verify`. Halaman admin dilindungi session, dan ID session diperbarui saat login (`session_regenerate_id`). Kiriman form (POST) dari alamat lain ditolak (cek header `Origin`), dan halaman tidak bisa dimuat di iframe situs lain. |
| NFR-05 | Konfigurasi | Kredensial database disimpan di file konfigurasi terpisah yang tidak di-commit. Repo hanya berisi contohnya. |
| NFR-06 | Penanganan galat | Galat database ditangkap dengan `try/catch`. Pengguna melihat pesan umum, bukan pesan teknis. |
| NFR-07 | Validasi input | Input divalidasi di sisi server (wajib isi, format email, format URL, panjang maksimum, dan harus berupa teks, bukan array). |
| NFR-08 | Kemudahan pakai | Tampilan responsif (Bootstrap). Label dan pesan galat ditulis dalam Bahasa Indonesia. |
| NFR-09 | Privasi | Identitas pelapor bersifat opsional dan tidak tampil di halaman publik. Data contoh fiktif dan tidak memuat data pribadi; satu-satunya data asli adalah 9 kanal resmi kampus yang bersifat publik. |
| NFR-10 | Keamanan aksi hapus | Penghapusan data hanya lewat form POST dengan dialog konfirmasi, tidak lewat link GET. |

## 8. Asumsi dan batasan

- Aplikasi hanya berjalan di localhost untuk keperluan demo.
- Hanya ada satu peran admin, tanpa pembagian hak akses yang lebih rinci. Akun admin dibuat lewat file `.sql`.
- Pengunjung sengaja tidak perlu login. "Lingkungan kampus" menjelaskan target pengguna, bukan pembatasan akses. Alasannya:
  - Cek dipakai tepat saat orang ragu sebelum mengklik, jadi harus secepat mungkin.
  - Salah satu kasus utama adalah pencurian akun. Jika lapor wajib login dengan akun kampus, korban yang akunnya baru dicuri justru tidak bisa melapor.
  - Lapor tanpa identitas mengurangi rasa malu korban, sehingga lebih banyak yang melapor (NFR-09).
  - Halaman publik tidak membuka data sensitif. Cek hanya menampilkan status indikator, dan Lacak membutuhkan kode tiket.
  - Situs anti-phishing yang meminta password kampus mudah tertukar dengan halaman phishing.
- Akibat tanpa login, formulir Lapor bisa dikirimi laporan sampah, termasuk dari luar kampus. Setiap laporan tetap diverifikasi admin sebelum statusnya final. Pembatasan kiriman direncanakan sebelum aplikasi online (`05_deploy_pemeliharaan.md` P4). Jika dipakai sungguhan, Cek tetap terbuka, sedangkan Lapor bisa ditambah verifikasi email kampus yang opsional.
- Laporan yang belum diperiksa langsung memengaruhi Cek: indikatornya tampil "Tercatat, masih ditinjau" dengan imbauan untuk menganggapnya berbahaya dulu. Satu laporan saja bisa membuat alamat resmi kampus tampil seperti itu, misalnya karena pelapor mencantumkannya sebagai pembanding. Admin meluruskannya dengan menandai indikator itu Bukan phishing. Jika dipakai sungguhan, alamat resmi yang sering dipakai (misalnya halaman login SSO) sebaiknya ditambahkan lebih dulu sebagai Bukan phishing, sehingga laporan yang mencantumkannya tidak mengubah hasil Cek.
- Email pelapor tidak diverifikasi. Siapa pun bisa mengetik email orang lain, dan laporannya akan tercatat pada pelapor dengan email itu (nama yang sudah tersimpan tidak ditimpa). Nama dan email pelapor hanya dipakai admin untuk menghubungi pelapor, bukan bukti identitas.
- Pengecekan indikator memakai pencocokan persis setelah normalisasi (domain dan email huruf kecil, path URL tetap dibedakan huruf besar-kecilnya, tanpa `http://`/`https://`/`www.`, tanpa garis miring di akhir, nomor `08…` diubah menjadi `628…`; bentuk defanged dikembalikan, bagian sebelum `@` dibuang (kecuali masukan jenis URL yang berbentuk alamat email, tanpa `https://` dan tanpa jalur: masukan itu ditolak dengan petunjuk memilih jenis Email, TC-132), `#bagian` dan parameter pelacak seperti `utm_source` dibuang, tanda baca yang ikut tersalin di akhir URL dibuang, tanda kutip dan `< >` di sekitar URL dibuang, email bernama (`"Nama" <alamat>`) diambil alamatnya (sejak 2026-12-04, TC-135 dan TC-136), dan domain berhuruf non-Latin diubah ke punycode, lihat `02a_desain_database.md` bagian 8). Variasi tautan yang sedikit berbeda tidak dianggap alamat yang sama. Untuk URL, halaman Cek memberi peringatan per domain jika alamat lain di domain pemilik yang sama sudah terverifikasi phishing, kecuali domain layanan bersama (`LAYANAN_BERSAMA` di `includes/helpers.php`). Peringatan yang sama diberikan saat mengecek email (sejak 2026-12-04, TC-129): domain setelah `@` dicocokkan dengan URL yang sudah terverifikasi phishing. Email phishing tidak ikut dihitung, karena alamat pengirim mudah dipalsukan (misalnya atas nama domain resmi kampus), dan layanan email umum seperti `gmail.com` masuk daftar layanan bersama. Akibatnya, domain milik penipu yang hanya mengirim email tanpa tautan (misalnya meminta data lewat balasan atau lampiran) tidak diberi peringatan domain; alamat yang sudah dilaporkan itu sendiri tetap tampil "Terverifikasi phishing" saat dicek. Domain tiruan yang hanya mirip (misalnya beda satu huruf) tetap tidak terdeteksi.
- Hasil "Belum ada data" dan "Tidak terbukti phishing" tidak berarti tautan itu pasti aman.
