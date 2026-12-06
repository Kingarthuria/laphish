# LaPhish: Lapor dan Cek Phishing di Kampus

Aplikasi web untuk melaporkan dan mengecek tautan, email, atau nomor telepon yang dicurigai phishing di lingkungan kampus. Proyek akhir mata kuliah **Pemrograman Berbasis Web**, dibangun dengan PHP native dan MySQL/MariaDB, dan dijalankan di localhost (XAMPP).

Peringatan phishing di kampus biasanya hanya beredar di grup chat, cepat tenggelam, dan tidak bisa dicari ulang. LaPhish menyediakan satu tempat bagi sivitas akademika untuk **melaporkan** pesan mencurigakan, **mengecek** apakah suatu tautan pernah dilaporkan sebelum diklik, dan bagi unit TI untuk **memantau** penanganan serta tren kasusnya.

## Fitur

**Pengunjung (tanpa login)**
- **Lapor**: kirim laporan dengan 1–5 indikator (URL, email, atau nomor, termasuk nomor luar negeri yang ditulis dengan tanda `+`). Identitas boleh dikosongkan.
- **Kode tiket**: setiap laporan mendapat kode acak `LP-XXXXXXXX` yang tidak bisa ditebak. Halaman kode tiket hanya bisa dibuka ulang selama 10 menit, agar aman di komputer bersama.
- **Cek**: periksa tautan, email, atau nomor. Hasilnya salah satu dari *Terverifikasi phishing*, *Tercatat, masih ditinjau*, *Sudah diperiksa, tidak terbukti phishing*, atau *Belum ada data*. Tautan selalu ditampilkan dalam bentuk *defanged* (tidak bisa diklik). Nilai yang disalin dari peringatan dalam bentuk defanged (`hxxps://situs[.]com`) juga diterima, begitu pula alamat yang menyisipkan nama kampus sebelum `@`. Jika alamat persisnya belum terverifikasi tetapi alamat lain di domain yang sama sudah terverifikasi phishing, hasil diberi peringatan tambahan (kecuali layanan bersama seperti pemendek tautan dan Google Forms). Peringatan yang sama muncul saat mengecek email yang domainnya dipakai tautan phishing. Email yang ditempel saat jenis URL dipilih ditolak dengan petunjuk (nomor telepon diberi petunjuk memilih jenis Nomor), dan bedah alamat memberi label *layanan bersama* untuk domain seperti Google Forms dan pemendek tautan. Tautan chat WhatsApp (`wa.me/...`, `api.whatsapp.com/send?phone=...`) ikut dicocokkan dengan nomor tujuannya, dan sebaliknya Cek Nomor menyebut tautan WhatsApp ke nomor itu yang sudah tercatat.
- **Lacak**: lihat status dan riwayat penanganan laporan dengan kode tiket.

**Admin (unit TI)**
- Dashboard rekap: kartu ringkasan per status (Perlu tindakan dan Sudah diputuskan), grafik garis per bulan, dan batang per kategori dan kanal (SVG tanpa library).
- Kelola laporan: cari, filter, lihat detail, ubah status beserta catatan (sekaligus menandai indikator yang belum diverifikasi, jika dipilih), ubah kategori dan kanal (tanggal kejadian dan kronologi adalah keterangan pelapor, jadi tidak bisa diubah), dan hapus.
- Kelola indikator, kategori, dan kanal (CRUD). Data yang masih dipakai laporan tidak bisa dihapus.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Server | PHP 8.2 native dengan PDO (prepared statement) |
| Database | MariaDB 10.4 (diuji); ditulis agar cocok dengan MySQL 8, tetapi belum diuji. 8 tabel InnoDB + 1 view, 3NF |
| Web server | Apache (XAMPP) |
| Tampilan | Bootstrap 5.3, Bootstrap Icons, font Plus Jakarta Sans. Semua disimpan lokal, sehingga aplikasi tetap berjalan tanpa internet |

## Cara menjalankan (XAMPP)

1. **Salin proyek** ke folder `htdocs` XAMPP, misalnya `htdocs/laphish`. Nama folder bebas.
2. **Nyalakan** Apache dan MySQL lewat XAMPP Control Panel.
3. **Impor database**: buka phpMyAdmin (`http://localhost/phpmyadmin`), pilih tab **Import**, lalu pilih file `database/laphish.sql`. File ini otomatis membuat database `laphish` beserta data contohnya.
   Alternatif lewat terminal: `mysql -u root < database/laphish.sql` (`mysql.exe` ada di folder `mysql\bin` pada folder instalasi XAMPP; jika perintah `mysql` tidak dikenali, tulis path lengkapnya)
4. **Buat file konfigurasi**: salin `includes/config.example.php` menjadi `includes/config.php`. Nilai bawaannya sudah sesuai XAMPP (user `root` tanpa password). Jika file ini belum dibuat, aplikasi akan menampilkan petunjuk.
5. **Aktifkan ekstensi `intl`** (dianjurkan): buka `php.ini` lewat tombol **Config** di baris Apache pada XAMPP Control Panel, ubah baris `;extension=intl` menjadi `extension=intl`, lalu **Stop** dan **Start** Apache. Ekstensi ini mengubah domain berhuruf non-Latin (misalnya `kаmpus.ac.id` dengan huruf "а" Kiril yang mirip "a") ke bentuk punycode `xn--...` agar alamat tiruan bisa dicek dan dilaporkan. Tanpa `intl`, aplikasi tetap berjalan, tetapi alamat seperti itu ditolak.
6. **Buka aplikasi** di `http://localhost/laphish/`.

**Akun admin demo** (hanya untuk penggunaan lokal):

| Username | Password |
|---|---|
| `admin` | `LaPhish#Demo2026` |

Halaman admin: `http://localhost/laphish/admin/`

> Untuk mengembalikan database ke data awal, cukup impor ulang `database/laphish.sql`.

## Data contoh

Isi `database/laphish.sql`: 124 laporan (Desember 2025 sampai November 2026), 86 indikator, 38 pelapor, 6 kategori, dan 6 kanal. 42 laporan pertama ditulis tangan; 74 berikutnya dibuat dengan skrip berseed tetap agar grafik dashboard punya data 12 bulan; 8 sisanya memuat kanal resmi kampus (lihat pengecualian di bawah). Skrip pembuatnya tidak disimpan di repo; acuannya adalah `database/laphish.sql`. Jumlah laporan per bulan sengaja dibuat naik untuk demo, jadi bukan temuan. Grafik dashboard selalu memuat 12 bulan penuh sebelum bulan berjalan, sehingga jika aplikasi dibuka setelah Desember 2026, bulan-bulan terakhir di grafik akan kosong; kartu ringkasan serta batang kategori dan kanal tetap menghitung semua laporan.

Data itu **fiktif**: domain memakai akhiran `.example` yang memang dicadangkan untuk contoh (RFC 2606), nomor telepon memakai pola `08xx-0000-xxxx`, dan tidak ada nama, email, atau nomor milik orang sungguhan.

**Pengecualian: 9 kanal resmi Universitas Gunadarma.** Indikator gunadarma.ac.id, studentsite, baak, v-class, bapsi, pendaftaran, dan library (semuanya subdomain gunadarma.ac.id), email mediacenter@gunadarma.ac.id, dan telepon (021) 78881112 asli, diambil dari beranda dan halaman Kontak Kami www.gunadarma.ac.id (dicek 2026-12-04), dan semuanya berstatus bukan phishing. Jadi saat kanal resmi kampus dicek, hasilnya "Sudah diperiksa, tidak terbukti phishing". Delapan laporan yang memuatnya (Maret 2026) fiktif: skenario pengguna yang salah mengira kanal resmi sebagai phishing, sehingga grafik dashboard menunjukkan lonjakan laporan masuk di bulan Maret tanpa kenaikan laporan Valid.

## Struktur folder

```
├── index.php, lapor.php, terkirim.php, cek.php, lacak.php   Halaman publik
├── admin/                Halaman admin (login, dashboard, CRUD)
├── includes/             Konfigurasi, koneksi database, fungsi bantu, layout
│   └── config.example.php   Contoh konfigurasi (salin menjadi config.php)
├── assets/               CSS, JavaScript, dan library lokal (vendor/)
├── database/             laphish.sql (struktur + data contoh)
├── tests/                uji_blackbox.php (uji Black-Box otomatis lewat HTTP, dijalankan dari terminal)
└── docs/                 Dokumentasi SDLC, mockup (mockup/), laporan (laporan/), dan slide (presentasi/)
```

## Keamanan dasar

- Semua kueri yang menerima input memakai **prepared statement** (PDO).
- Semua output di-escape dengan `htmlspecialchars` untuk mencegah XSS.
- Password admin disimpan sebagai hash (`password_hash`), dan ID session diperbarui saat login.
- Kiriman form dari alamat lain ditolak (cek header `Origin`), dan halaman tidak bisa dimuat di iframe situs lain (anti-clickjacking).
- Penghapusan data hanya lewat form POST dengan dialog konfirmasi.
- Kredensial database ada di `includes/config.php` yang tidak ikut di-commit.
- Folder `includes/` dan `database/` tidak bisa dibuka langsung dari browser (`.htaccess`).

## Dokumentasi

| Dokumen | Isi |
|---|---|
| [docs/01_analisis_kebutuhan.md](docs/01_analisis_kebutuhan.md) | Latar belakang, nilai manfaat, kebutuhan fungsional dan non-fungsional |
| [docs/02a_desain_database.md](docs/02a_desain_database.md) | ERD, kamus data, normalisasi, aturan relasi |
| [docs/02b_mockup.md](docs/02b_mockup.md) | Panduan visual, peta halaman, wireframe dan mockup (`docs/mockup/`) |
| [docs/03_implementasi.md](docs/03_implementasi.md) | Struktur kode, mekanisme koneksi database, progres implementasi |
| [docs/04_pengujian.md](docs/04_pengujian.md) | Tabel pengujian Black-Box (160 kasus tercatat, 159 berlaku) |
| [tests/uji_blackbox.php](tests/uji_blackbox.php) | Skrip uji otomatis lewat HTTP (141 kasus). Jalankan dengan `php tests/uji_blackbox.php`, lalu impor ulang `database/laphish.sql`. `php.exe` ada di folder `php` pada folder instalasi XAMPP; jika perintah `php` tidak dikenali, tulis path lengkapnya. Alamat bawaannya `http://127.0.0.1/laphish/`; jika folder proyek bernama lain, beri alamatnya sebagai argumen, misalnya `php tests/uji_blackbox.php http://127.0.0.1/nama-folder/` |
| [docs/05_deploy_pemeliharaan.md](docs/05_deploy_pemeliharaan.md) | Rencana deploy online, pemeliharaan, dan pengembangan |
| [docs/laporan/laporan.pdf](docs/laporan/laporan.pdf) | Laporan proyek akhir lengkap (PDF). Sumbernya `docs/laporan/laporan.html` |
| [docs/presentasi/](docs/presentasi/) | Slide presentasi (`LaPhish_Presentasi_v24.pptx`) |

## Pembuat

**Arthur Pendragon** ([@Kingarthuria](https://github.com/Kingarthuria))

Asisten AI dipakai sebagai alat bantu dalam menulis kode, dokumentasi, dan skrip uji. Ide, keputusan desain, dan pemeriksaan hasil dilakukan oleh pembuat.

## Atribusi pihak ketiga

- [Bootstrap](https://getbootstrap.com/) 5.3.3, lisensi MIT
- [Bootstrap Icons](https://icons.getbootstrap.com/) 1.11.3, lisensi MIT
- [Plus Jakarta Sans](https://github.com/tokotype/PlusJakartaSans), lisensi SIL Open Font License 1.1

Salinan lisensinya ada di folder `assets/vendor/` masing-masing.

## Lisensi

Kode dan dokumentasi proyek ini memakai [lisensi MIT](LICENSE). Pustaka pihak ketiga di `assets/vendor/` tetap memakai lisensinya masing-masing (lihat di atas). Logo Universitas Gunadarma di sampul laporan adalah milik universitas dan tidak termasuk dalam lisensi ini.
