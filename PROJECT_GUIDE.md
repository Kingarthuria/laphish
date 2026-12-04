# PROJECT_GUIDE: LaPhish

> Aturan khusus project ini. Prinsip kerja umum ada di `CLAUDE.global.md` (repo `ai-playbooks`).

## Identitas proyek
- **Judul:** LaPhish: Lapor dan Cek Phishing di Kampus
- **Nama sebelumnya:** LaporPhish. Diganti menjadi LaPhish pada 2026-11-21 agar mudah diingat, termasuk nama teknis (database `laphish`, URL `localhost/laphish`, repo `laphish`). Kode tiket tetap `LP-`.
- **Mata kuliah:** Pemrograman Berbasis Web, Proyek Akhir (individu)
- **Mulai:** 2026-11-20, durasi sekitar 2 minggu. Tenggat pasti: _belum dicatat_.
- **Pembuat (publik):** Arthur Pendragon, GitHub `Kingarthuria`, email noreply GitHub. Alias ini dipakai di semua tempat, termasuk laporan PDF.

## Deskripsi
Peringatan phishing di kampus biasanya hanya beredar di grup chat, cepat tenggelam, dan tidak bisa dicari ulang. LaPhish adalah aplikasi web PHP + MySQL tempat sivitas akademika **melaporkan** tautan, email, atau nomor mencurigakan, **mengecek** apakah suatu tautan pernah dilaporkan sebelum diklik, dan tempat unit TI **memantau** penanganan serta tren kasusnya.

## Target peran
| Fase | Peran | Keterangan |
|---|---|---|
| 1. Tugas kuliah (sekarang) | **Web Dev** | Fokus memenuhi syarat tugas. Tidak ada ML. |
| 2. Lanjutan (setelah dinilai) | Data Scientist | Model klasifikasi URL phishing dari dataset publik, diuji dengan laporan lokal yang sudah diverifikasi. |

## Syarat wajib dari dosen
- Berjalan di localhost (XAMPP/Laragon) dengan MySQL/MariaDB.
- CRUD lengkap yang terhubung ke database.
- Relasi antartabel (PK/FK) dan sudah dinormalisasi.
- Koneksi database dipisah ke file sendiri (`config.php` atau `.env`), dengan penanganan galat dan kueri aman (prepared statement).
- Presentasi mencakup latar belakang, 5 tahap SDLC, dan live demo CRUD dengan bukti perubahan di phpMyAdmin.

## Luaran
1. Laporan PDF berisi nilai manfaat dan artefak SDLC: analisis kebutuhan, mockup, ERD dan skema, arsitektur kode, tabel Black-Box Testing.
2. File `.sql` (struktur, relasi, dan data dummy) di folder `/database` dalam repo.
3. Repo GitHub publik berisi seluruh kode sumber.

## Ruang lingkup fase 1
**Masuk:**
- Halaman publik: beranda, formulir lapor, halaman cek indikator (pencocokan dengan data indikator yang tercatat), dan halaman lacak status dengan kode tiket.
- Login khusus admin (unit TI).
- Admin: CRUD laporan, indikator, kategori, dan kanal; ubah status penanganan; verifikasi indikator.
- Dashboard rekap: kartu ringkasan per status (Perlu tindakan dan Sudah diputuskan), grafik garis per bulan, dan batang per kategori dan kanal (grafik ditambah 2026-12-03, PP-03; sebelumnya tabel angka).
- Perkiraan sekitar 16 halaman (5 publik: beranda, lapor, sukses + tiket, cek, lacak; 11 admin: login, dashboard, daftar/detail/edit laporan, daftar/form indikator, daftar/form kategori, daftar/form kanal), ditambah file `.sql` berisi 30–50 laporan dummy (rencana awal; sejak 2026-12-03 berisi 116 laporan, lihat PP-03).

**Tidak masuk (ditunda ke fase lanjutan):**
- Akun untuk pelapor dan halaman kelola akun admin.
- Data peran pelapor dan status "Selesai". (Grafik dashboard semula ada di daftar ini, lalu dikerjakan 2026-12-03 dari simulasi penguji, PP-03.)
- Model ML, skor risiko, dan pemanggilan API eksternal.
- Deploy online. Fase 1 cukup menuliskan rencananya di tahap SDLC 5.

## Keputusan desain awal
- URL, email, dan nomor disimpan di tabel `indicators` tersendiri, dengan kolom status verifikasi dari admin. Tujuannya agar nanti bisa diekspor sebagai data berlabel untuk fase 2.
- URL berbahaya ditampilkan dalam bentuk *defanged* (`hxxp://`, `[.]`), tidak pernah sebagai link yang bisa diklik.
- Semua output di-escape (`htmlspecialchars`). Semua kueri memakai prepared statement.
- Data di database dan di file `.sql` adalah **dummy**. Tidak ada nama, email, atau nomor asli.
- Data contoh tambahan (laporan 43 sampai 116, Desember 2025 sampai November 2026) dibuat 2026-12-03 dengan skrip Python berseed tetap yang tidak disimpan di repo. Acuannya adalah isi `database/laphish.sql`. Jumlah per bulan sengaja dibuat naik untuk demo grafik. Laporan 1 sampai 42 tidak diubah; hanya tanggal dibuatnya akun admin dimajukan ke 2025-11-24.
- **Isi laporan di Lacak (2026-11-21):** halaman Lacak punya blok "Lihat laporan saya" (tertutup secara bawaan) berisi kronologi dan indikator, dengan nilai defanged dan tanpa identitas pelapor. Risikonya: kode tiket adalah satu-satunya "kunci" dan bisa tersebar lewat screenshot, sedangkan kronologi bisa memuat data pribadi. Lacak belum membatasi jumlah percobaan kode salah (rencana lanjutan).
- **Masukan indikator yang diterima (2026-12-03):** dari tinjauan QA. Cek dan Lapor kini menerima bentuk defanged (`hxxp`, `[.]`), alamat dengan teks sebelum `@` (yang disimpan situs tujuannya, teks asli tetap di `raw_value`), parameter tanpa jalur, dan domain berhuruf non-Latin yang diubah ke punycode. Punycode memakai ekstensi PHP `intl` (dipilih dibanding menerima Unicode apa adanya atau menolaknya, karena punycode memperlihatkan alamat tiruan). `intl` diaktifkan di `php.ini` XAMPP komputer ini, dan cadangan sebelum perubahan disimpan di sebelahnya (`php.ini.cadangan_sebelum_intl`). Tanpa `intl` alamat seperti itu ditolak tanpa galat. Cara mengaktifkannya ada di README langkah 5.
- **Nomor luar negeri (2026-12-03):** nomor dengan awalan `+` atau `00` diterima dan disimpan dengan `+` (E.164). Nomor Indonesia tetap disimpan `62...` agar data lama tidak berubah. Nomor tanpa kode negara yang jelas (misalnya `812-...`) tetap ditolak, karena bisa terbaca sebagai nomor negara lain.
- **Halaman kode tiket (2026-12-03):** `terkirim.php` hanya menampilkan tiket selama 10 menit sejak laporan dikirim, lalu menghapusnya dari session (dipilih dibanding tampil sekali saja, agar tidak hilang karena halaman dimuat ulang). Risiko yang tersisa: pengguna berikutnya di komputer yang sama dalam 10 menit itu masih bisa membukanya.
- **Status laporan dan verifikasi indikator (2026-12-03):** tetap terpisah, karena satu indikator bisa dipakai banyak laporan. Detail laporan menampilkan peringatan jika status Valid/Tidak valid tetapi ada indikator "Belum", dan form ubah status punya kotak centang (tidak tercentang bawaan) untuk ikut menandai indikator "Belum": Valid menjadi Phishing, Tidak valid menjadi Bukan phishing. Indikator yang sudah diverifikasi tidak ditimpa. Opsi otomatis tanpa kotak centang ditolak karena alamat asli kampus yang ikut dicantumkan pelapor bisa ikut ditandai phishing. Sejak simulasi penguji (PP-02), kotak centang hanya ada jika masih ada indikator "Belum" dan hanya tampil saat status Valid atau Tidak valid dipilih.
- **Parameter pelacak (2026-12-03):** normalisasi URL membuang `#bagian` dan parameter pelacak umum (`utm_*`, `fbclid`, `gclid`, dan sejenisnya, daftar `PARAMETER_PELACAK`). Parameter lain seperti `?ref=` dibiarkan. Cek per domain (peringatan jika domainnya pernah terverifikasi di alamat lain) belum dibuat.
- **Edit laporan oleh admin dibatasi (2026-11-21):** admin hanya bisa mengubah kategori dan kanal. Tanggal kejadian dan kronologi adalah keterangan pelapor dan tidak bisa diubah (nilai kiriman diabaikan di server). Alasannya mencegah manipulasi isi laporan. Laporan yang tidak layak dihapus atau diberi status Tidak valid. Edit belum dicatat jejaknya (tidak ada tabel riwayat perubahan), jadi kolom `updated_at` hanya menunjukkan kapan terakhir diubah, bukan siapa dan apa yang berubah. Ini batasan yang diketahui dan bisa jadi pengembangan lanjutan.

## Keputusan tampilan (2026-11-21)
- **Arah desain A "Lensa" dipilih** dari tiga arah yang dibandingkan lewat prototipe statis: A (warna kampus tetap, hero berupa alat bedah alamat), B "Rambu" (kuning dominan, bergaya papan peringatan), dan C "Pesan" (hero berupa pesan chat). A dipilih karena paling sesuai dengan panduan visual awal, tidak butuh font baru, dan perombakannya paling kecil.
- **B tidak dipilih:** kuning menjadi warna utama (bertentangan dengan 02b: kuning hanya dekorasi); fontnya, Bahnschrift, hanya ada di Windows dan kemungkinan tidak boleh disertakan di repo publik (lisensi belum diverifikasi); dan perombakannya jauh lebih besar. **C tidak dipilih:** belum terbukti pada halaman admin dan membutuhkan font serif tambahan.
- **Yang diterapkan di aplikasi:** header dan footer publik terang; beranda dengan alat bedah alamat; hasil Cek dengan bedah alamat dan legenda; judul seksi bernomor di Lapor; Lacak dengan kode tiket kotak putus-putus, titik riwayat berwarna, dan legenda; kartu dan dashboard admin yang baru.
- **Perbaikan kontras yang ikut:** hijau status `#16A34A` menjadi `#15803D` (lencana hijau 3,3:1 menjadi 5,0:1) dan batas kolom isian menjadi `#8A839C` (sekitar 1,3:1 menjadi 3,6:1).
- **Aturan bedah alamat:** hanya menjelaskan *struktur* alamat (siapa pemilik domain) dan tidak menyatakan sebuah situs aman atau berbahaya. Alamat tetap ditampilkan *defanged* dan tidak pernah menjadi tautan. Aturan di JavaScript (beranda) dan di PHP (`url_segments()` di `includes/helpers.php`) berdiri sendiri, tetapi daftar akhirannya hanya satu: `AKHIRAN_DOMAIN` di `includes/helpers.php`, dikirim ke beranda lewat atribut `data-akhiran` (sejak 2026-12-03; sebelumnya daftar akhiran Indonesia ditulis di dua tempat). Daftar itu memuat akhiran bertingkat Indonesia dan luar negeri (`ac.id`, `co.uk`, `com.my`, dan sejenisnya) serta layanan hosting (`github.io`, `netlify.app`, dan sejenisnya, berlabel "akun hosting, bebas didaftar"). Daftarnya sengaja ringkas, bukan Public Suffix List lengkap.
- **Peringatan per domain di Cek (2026-12-03):** untuk URL, hasil "Belum ada data" dan "Tercatat, masih ditinjau" diberi peringatan jika alamat lain dengan domain pemilik yang sama (dari `url_segments()`) sudah terverifikasi phishing. Tidak ditampilkan pada hasil "tidak terbukti phishing", karena itu keputusan admin untuk alamat persis tersebut. Domain layanan bersama (`LAYANAN_BERSAMA` di `includes/helpers.php`: pemendek tautan, Google, media sosial, dan `tautan-pendek.example` dari data contoh) tidak diberi peringatan, karena tautan di sana dibuat banyak orang.
- **Lencana status tanpa kapsul (2026-12-03):** lencana status bersudut 4 px, teks gelap di atas latar warna muda, tanpa bingkai dan tanpa ikon, mengikuti tag GOV.UK (kapsul berwarna penuh mirip tombol). Kartu ringkasan dashboard memakai batang berwarna status, bukan lencana. Rincian dan sumber di `docs/02b_mockup.md`.
- **Penyesuaian lanjutan (2026-11-21), berdasarkan penilaian langsung:** tidak ada garis aksen tebal di tepi kartu atau pesan (bingkai tipis penuh); ikon hanya yang fungsional, tidak lagi pada lencana status, judul hasil, legenda, label kartu, dan tombol beranda; tanpa em dash dan titik tengah di teks yang terlihat; "Cara kerja" memakai nomor sedang berwarna gelap dengan garis tipis; kartu bedah alamat dibuat ramping (tanpa judul, pengantar, dan pesan penilaian); petunjuk dan contoh isian di Cek dan Lapor mengikuti jenis; tombol mata di kolom kata sandi login; footer hanya tautan "Masuk admin"; menu aktif sidebar memakai nada latar, bukan ungu; ikon merek identik di header, sidebar, dan login (gelap di latar terang, putih di latar gelap).
- **Pembagian halaman:** daftar Laporan dan Indikator di admin dibagi 10 baris per halaman (`PER_HALAMAN` di `includes/helpers.php`, parameter `halaman`). Daftar Kategori dan Kanal tidak dibagi karena pendek. Keputusan awal "tanpa paginasi" di 02b dicabut.
- **Rujukan:** perubahan terhadap panduan awal dicatat di `docs/02b_mockup.md` bagian 0 (tabel "Riwayat perubahan panduan"), dan hasil uji ulangnya di `docs/04_pengujian.md` bagian 8.
- **Cadangan sebelum perubahan** ada di `eksperimen_desain/cadangan_sebelum_A/`, dan prototipe statis arah A, B, dan C ada di `eksperimen_desain/`. Folder itu ada di `.gitignore` sehingga hanya tersimpan di komputer ini. Riwayat perubahan yang sebenarnya ada di git (commit berawalan `tampilan:`).

## Stack (diputuskan 2026-11-20)
- **Back-end:** PHP native dengan ekstensi PDO (prepared statement).
- **Front-end:** Bootstrap 5, font Plus Jakarta Sans, Bootstrap Icons. Palet warna dan gaya mengikuti panduan visual di `docs/02b_mockup.md` bagian 0, diperbarui 2026-11-21 ke arah desain A (konteks klien: Universitas Gunadarma, tanpa logo kampus). JavaScript ringan tanpa framework: `assets/js/app.js` dan `assets/js/bedah_alamat.js`.
- **Database:** MariaDB 10.4.32 (bawaan XAMPP).
- **Server lokal:** XAMPP yang sudah terpasang, dengan PHP 8.2.12. PHP tidak ada di PATH, jadi dipanggil dengan path lengkap dari folder XAMPP.

## Progres SDLC
- [x] Tahap 1: analisis kebutuhan, di `docs/01_analisis_kebutuhan.md` (disetujui 2026-11-20)
- [x] Tahap 2a: desain database, di `docs/02a_desain_database.md` (disetujui 2026-11-20)
- [x] Tahap 2b: mockup antarmuka, di `docs/02b_mockup.md` dan `docs/mockup/` (disetujui 2026-11-20; bagian 0 diperbarui 2026-11-21 ke tampilan akhir, dan mockup hi-fi di `docs/mockup/` dibangun ulang ke tampilan saat itu pada 2026-11-21). Perubahan tampilan sejak 2026-12-03 tidak digambar ulang di mockup; perbedaannya dicatat di `docs/02b_mockup.md` (tabel "Perbedaan mockup hi-fi dan aplikasi akhir") dan di laporan akhir bagian 3.1.6. Versi Figma yang bisa diedit: sebagian, lihat `docs/02b_mockup.md` bagian 5
- [x] Tahap 3: implementasi, di `docs/03_implementasi.md` (selesai 2026-11-20; sudah di-push ke GitHub 2026-11-21)
- [x] Tahap 4: pengujian Black-Box, di `docs/04_pengujian.md` (58 kasus, 58 lulus, 2026-11-20). Diuji ulang 2026-11-21 setelah perubahan tampilan: 58 kasus awal lulus, ditambah 15 kasus baru (TC-59 sampai TC-73) untuk pembagian halaman, perilaku formulir, edit laporan yang dibatasi, isi laporan di Lacak, dan normalisasi nomor. Total 74 kasus tercatat, 1 dicabut (TC-36), 73 berlaku, 73 lulus (bagian 5 dan 8 dokumen itu). Pada 2026-12-03, setelah tinjauan QA, masukan indikator, nomor luar negeri, dan halaman kode tiket diperbaiki, ditambah TC-75 sampai TC-84 (TC-73 diubah); lalu pemilik domain di bedah alamat, sinkron status laporan dengan indikator, dan parameter pelacak diperbaiki, ditambah TC-85 sampai TC-88 (bagian 9). Lalu, sebelum pengumpulan, riwayat status kembar, status Baru dari admin, pencarian `%`/`_`, keluar lewat GET, dan peringatan per domain di Cek diperbaiki, ditambah TC-89 sampai TC-95 (TC-31 diubah, bagian 10). Lalu tinjauan QA kedua: kiriman form berbentuk array tidak lagi memunculkan galat PHP atau tersimpan sebagai "Array", tabel detail laporan admin diperbaiki untuk layar sempit, dan klik ganda tidak lagi membuat dua laporan, ditambah TC-96 sampai TC-100 (bagian 11): total 100 tercatat, 99 berlaku, 99 lulus. Lalu, dari simulasi penguji, dashboard diberi grafik per bulan dan batang per kategori serta kanal, ditambah TC-101 dan TC-102 (bagian 12): total 102 tercatat, 101 berlaku, 101 lulus; skrip `tests/uji_blackbox.php` 87 dari 87 lulus. Setelah ditinjau ulang, grafik dibuat satu baris penuh dengan kalimat ringkasan, data contoh diperbesar menjadi 116 laporan, dan grafik menjadi 12 bulan; TC-59 sampai TC-62 kini menghitung harapannya dari database. Skrip tetap 87 dari 87 lulus pada data baru. Lalu, dari kritik desain, grafik tanpa sumbu Y dengan tanda angka belum final, kartu status digabung menjadi satu kartu ringkasan (Perlu tindakan dan Sudah diputuskan), batang tertinggi disorot dengan Lainnya di akhir, dan Hapus indikator pindah ke halaman Edit (PP-04 putaran 3). Ditambah TC-103, dan TC-44, TC-45, TC-101, serta TC-102 diubah: total 103 tercatat, 102 berlaku, 102 lulus; skrip 88 dari 88 lulus. Lalu tinjauan QA ketiga: kolom kode tiket di Lacak dinaikkan dari 11 ke 20 karakter agar kode yang ditempel dengan spasi tidak terpotong, ditambah TC-104 (bagian 13): total 104 tercatat, 103 berlaku, 103 lulus; skrip 89 dari 89 lulus. Lalu kolom `indicators.value` diganti ke collation `utf8mb4_bin` agar path URL yang hanya beda huruf besar-kecil tidak dianggap sama, ditambah TC-105 (bagian 14): total 105 tercatat, 104 berlaku, 104 lulus; skrip 90 dari 90 lulus. Lalu detail laporan memberi pengingat jika laporan Tidak valid masih punya indikator Phishing, ditambah TC-106 (bagian 15): total 106 tercatat, 105 berlaku, 105 lulus; skrip 91 dari 91 lulus. Lalu halaman kode tiket diberi tombol Salin, ditambah TC-107 (bagian 16; skrip memeriksa markup, klik diuji di Chromium): total 107 tercatat, 106 berlaku, 106 lulus; skrip 92 dari 92 lulus. Lalu detail laporan admin menampilkan teks asli pelapor (`raw_value`) jika berbeda bermakna dari nilai tersimpan, ditambah TC-108 (bagian 17): total 108 tercatat, 107 berlaku, 107 lulus; skrip 93 dari 93 lulus. Lalu form Lapor menandai kolom yang salah (garis merah dan pesan di bawah kolom) dan nomor indikator di pesan mengikuti baris di form, ditambah TC-109 (bagian 18): total 109 tercatat, 108 berlaku, 108 lulus; skrip 94 dari 94 lulus. Lalu hapus laporan ikut menghapus data pelapor yang tidak punya laporan lain, ditambah TC-110 (bagian 19), dan zona waktu skrip uji disamakan dengan aplikasi: total 110 tercatat, 109 berlaku, 109 lulus; skrip 95 dari 95 lulus. Lalu nomor id dari form dan URL dibaca dengan `id_input()` (array dan teks bukan angka ditolak, bukan dibaca sebagai id 1), ditambah TC-111 (bagian 20): total 111 tercatat, 110 berlaku, 110 lulus; skrip 96 dari 96 lulus. Lalu galat form kategori ditaruh di bawah kolomnya (galat sistem kategori dan kanal di kotak atas form), ditambah TC-112 (bagian 21): total 112 tercatat, 111 berlaku, 111 lulus; skrip 97 dari 97 lulus. Lalu normalisasi membuang port bawaan dan titik di akhir domain, serta mengenali `[at]` dan `mailto:` di email, ditambah TC-113 (bagian 22): total 113 tercatat, 112 berlaku, 112 lulus; skrip 98 dari 98 lulus
- [x] Tahap 5: rencana deploy dan pemeliharaan, di `docs/05_deploy_pemeliharaan.md` (disetujui 2026-11-21; skema deploy: shared hosting berbayar. Hosting gratis diuji langsung dan tidak lolos karena hak CREATE VIEW ditolak)
- [x] Laporan PDF: `docs/laporan/laporan.pdf` (61 halaman, terakhir dicetak ulang 2026-12-03 setelah kritik desain dashboard dan PP-04 putaran 3). Sumbernya `docs/laporan/laporan.html` + `laporan.css` + `img/`, dicetak ulang dengan Microsoft Edge (cetak ke PDF)
- [x] Perubahan tampilan arah A (2026-11-21): diterapkan di aplikasi dan diuji ulang (hasil akhir 73 kasus berlaku, 73 lulus, lihat Tahap 4), beserta penyesuaian lanjutan dan pembagian halaman. 02b dan 04_pengujian sudah diperbarui. Sudah di-commit dan sudah di-push (commit berawalan `tampilan:`, `docs:`, `fitur:`, dan `tes:`). Belum diperbarui: file Figma
- [x] Repo GitHub publik dibuat dan di-push (2026-11-21): https://github.com/Kingarthuria/laphish
- [ ] Pengumpulan: kirim tiga tautan ke platform tugas. Repo: https://github.com/Kingarthuria/laphish. PDF: https://github.com/Kingarthuria/laphish/blob/main/docs/laporan/laporan.pdf. SQL: https://github.com/Kingarthuria/laphish/blob/main/database/laphish.sql

## Belum diputuskan
- [ ] Tenggat pengumpulan dan tanggal pasti presentasi. Presentasi dipastikan Desember 2026 (dikonfirmasi 2026-12-03), jadi grafik dashboard dengan data contoh Desember 2025 sampai November 2026 tetap tampil 12 bulan penuh. Jika presentasi mundur ke 2027, tanggal data contoh perlu digeser agar grafik tidak berakhir di 0.
- [x] Mockup hi-fi, gambar mockup, tangkapan layar aplikasi, dan PDF laporan dibuat ulang mengikuti tampilan akhir (2026-11-21). `laporan.html` ditambah bagian 5.4 (uji ulang) dan kebijakan penghapusan data (6.4). Skrip uji otomatis baru `tests/uji_blackbox.php` (63 kasus HTTP) dijalankan setelah perubahan terakhir: 63 dari 63 lulus. Wireframe lo-fi (`publik.html`, `admin.html`) dan dua gambar wireframe di laporan tetap rancangan awal (A5 masih bertuliskan Edit laporan).
- [x] Folder `eksperimen_desain/` (prototipe A, B, C dan cadangan berkas sebelum perubahan) **tidak** dimasukkan ke repo: sudah ada di `.gitignore` (2026-11-21). Folder itu bukan bagian aplikasi dan hanya ada di komputer ini.
- [ ] Apakah file Figma diperbarui ke tampilan akhir atau dibiarkan sebagai rancangan awal.

## Konvensi
- Bahasa Indonesia untuk README, komentar, dan pesan commit. Nama variabel, tabel, dan kolom memakai bahasa Inggris dengan format `snake_case`.
- Pesan commit diberi awalan fase atau tipe, misalnya `fase1: tambah tabel indikator`. Tanpa baris atribusi AI.
- Commit, push, dan membuat repo publik dilakukan hanya setelah disetujui per langkah.
- `config.php` atau `.env` yang berisi kredensial tidak di-commit. Yang di-commit adalah `config.example.php`.
- Server lokal hanya untuk komputer sendiri (bind ke `127.0.0.1`).
- `.claude/launch.json` (server pratinjau mockup di `127.0.0.1:5173`) berisi path absolut milik komputer ini, jadi folder `.claude/` wajib masuk `.gitignore` saat repo dibuat.
