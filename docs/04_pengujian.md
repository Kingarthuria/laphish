# Tahap 4: Testing (Black-Box)

Proyek: **LaPhish: Lapor dan Cek Phishing di Kampus**
Dasar: kebutuhan FR-01 s.d. FR-13 dan NFR-01 s.d. NFR-10 di `01_analisis_kebutuhan.md`.

Status: **selesai** (2026-11-20). **58 kasus uji, 58 lulus.** Diuji ulang pada 2026-11-21 setelah nama aplikasi diganti menjadi LaPhish (URL, database, dan file SQL baru): 54 kasus HTTP serta TC-11 dan TC-12 tetap lulus. Diuji ulang lagi pada 2026-11-21 setelah perubahan tampilan (bagian 8): 58 kasus awal tetap lulus, ditambah 9 kasus baru (TC-59 sampai TC-67) untuk pembagian halaman dan perilaku formulir. TC-35, TC-68, TC-69, dan TC-70 sampai TC-73 dijalankan 2026-11-21 setelah edit laporan dibatasi pada kategori dan kanal (lihat catatan di bagian 8). Pada 2026-12-03 enam temuan tinjauan QA diperbaiki (bagian 9): masukan indikator, nomor luar negeri, halaman kode tiket, pemilik domain di bedah alamat, sinkron status laporan dengan indikator, dan parameter pelacak. Ditambah TC-75 sampai TC-88, dan harapan TC-73 diubah. Lalu, pada hari yang sama, lima kekurangan sebelum pengumpulan diperbaiki (bagian 10): riwayat status kembar, status Baru dari admin, tanda `%` dan `_` di pencarian admin, keluar lewat GET, dan peringatan per domain di Cek. Ditambah TC-89 sampai TC-95, dan TC-31 diubah. Lalu tinjauan QA kedua menemukan kiriman form berbentuk array yang memunculkan pesan galat PHP, tabel detail laporan admin yang rusak di layar sempit, dan klik ganda yang membuat dua laporan (bagian 11). Ditambah TC-96 sampai TC-100. Terakhir, simulasi tanya jawab penguji menghasilkan perubahan tampilan, termasuk grafik di dashboard (bagian 12). Ditambah TC-101 sampai TC-103, dan TC-44 serta TC-45 diperluas. Tinjauan QA ketiga menemukan kode tiket yang ditempel dengan spasi terpotong di kolom Lacak (bagian 13), pencocokan path URL yang tidak membedakan huruf besar-kecil (bagian 14), laporan Tidak valid berindikator Phishing tanpa pengingat (bagian 15), halaman kode tiket tanpa tombol salin (bagian 16), teks asli pelapor yang tidak pernah ditampilkan (bagian 17), form Lapor yang tidak menandai kolom yang salah (bagian 18), data pelapor yang tetap tersimpan setelah laporannya dihapus (bagian 19), id berbentuk array yang terbaca sebagai id 1 (bagian 20), galat form kategori yang selalu ditaruh di bawah kolom Nama (bagian 21), dan kasus tepi normalisasi: port bawaan, titik di akhir domain, `[at]`, dan `mailto:` (bagian 22). Ditambah TC-104 sampai TC-113. Tinjauan QA keempat menemukan alamat dengan garis miring terbalik (`\`) yang dibaca berbeda dari peramban (bagian 23). Ditambah TC-114. Enam temuan lain dari tinjauan yang sama diperbaiki sesudahnya (bagian 24): baris baru di kolom teks panjang yang dihitung 2 karakter, waktu verifikasi yang tertimpa oleh verifikasi cepat, pencarian indikator admin yang tidak mengenali bentuk defanged dan nomor `0812-`, form Edit yang membuka mode Tambah untuk `?id=abc`, tanggal kejadian tanpa batas bawah, dan email dengan `[dot]` yang ditolak. Ditambah TC-115 sampai TC-120. Tiga temuan terakhir dari tinjauan yang sama diselesaikan (bagian 25): kode tiket yang terpotong dua baris di ponsel, "Lainnya" yang tidak selalu di paling bawah daftar kategori dan kanal, dan dokumen yang tertinggal dari kondisi repo. Ditambah TC-121 dan TC-122. Lima temuan dari membaca kode diperbaiki sesudahnya (bagian 26): hapus tanpa konfirmasi saat JavaScript mati, galat form indikator dan edit laporan yang tidak menandai kolomnya, pesan galat Cek dan Lacak yang tidak tersambung ke kolomnya untuk pembaca layar, teks bantuan "huruf kecil" yang tidak sesuai, dan `ROOT_REL` yang salah jika aplikasi dipasang di folder bernama `admin`. Ditambah TC-123 sampai TC-126. Tinjauan QA kelima menambah tombol "Laporkan nilai ini" di hasil Cek "Tercatat, masih ditinjau" dan membuat Lacak menerima kode tiket tanpa tanda "-" (bagian 27). Ditambah TC-127 dan TC-128. Tinjauan QA keenam memberi peringatan per domain saat mengecek email, membuang tanda baca di akhir URL saat normalisasi, dan membuat form Lapor membaca id kanal dan kategori dengan `id_input()` (bagian 28). Ditambah TC-129 sampai TC-131. Tinjauan QA ketujuh menolak email yang ditempel saat jenis URL dipilih, memberi label "layanan bersama" di bedah alamat, dan membuat kolom cari laporan admin menerima kode tiket tanpa tanda "-" (bagian 29). Ditambah TC-132 sampai TC-134. Tinjauan QA kedelapan membuat Cek dan Lapor mengenali email bernama ("Nama" <alamat>), pembungkus `< >` dan tanda kutip di sekitar URL, serta bentuk defanged lain di URL; mengganti kalimat Cek untuk indikator Belum tanpa laporan; dan menyamakan bedah alamat beranda dengan Cek untuk masukan berbentuk email (bagian 30). Ditambah TC-135 sampai TC-139. Tinjauan QA kesembilan hanya menemukan celah dokumen (bagian 31). Tinjauan QA kesepuluh memperbaiki pesan untuk isian yang hanya berisi awalan seperti `https://` (bagian 32). Ditambah TC-140. Tinjauan QA kesebelas memberi petunjuk untuk nomor telepon yang ditempel saat jenis URL dipilih, label "alamat IP" di bedah alamat, keterangan isian indikator kembar di halaman kode tiket, dan pencocokan nomor tujuan tautan `wa.me` di Cek (bagian 33). Ditambah TC-141 sampai TC-145. Tinjauan QA kedua belas menolak nomor yang ditulis bersama keterangan berhuruf (angka di keterangan sebelumnya ikut masuk ke nomor) dan membuat email menerima penyamaran `[@]`, `(.)`, dan `{.}` (bagian 34). Ditambah TC-146 dan TC-147. Tinjauan QA ketiga belas memberi contoh isian per jenis di form Tambah indikator admin, menukar filter tanggal yang terbalik di daftar laporan, dan memberi peringatan saat mengedit kategori atau kanal "Lainnya" (bagian 35). Ditambah TC-148 sampai TC-150. Tinjauan QA keempat belas membuat Cek jenis Nomor juga mencocokkan tautan WhatsApp yang tercatat sebagai URL, arah sebaliknya dari TC-144 (bagian 36). Ditambah TC-151. Tinjauan QA kelima belas memberi teks bantuan di kolom Kronologi form Lapor agar pelapor tidak menulis kata sandi, OTP, atau nomor identitas, serta melengkapi dua celah dokumen (bagian 37). Ditambah TC-152. Tinjauan QA keenam belas membuat daftar Laporan dan Indikator admin mengingat filter terakhir, sehingga tautan kembali dan arahan setelah Simpan tidak lagi membuang filter (bagian 38). Ditambah TC-153. Uji perilaku pengguna sembarangan merapikan nama kategori dan kanal, mengunci nama "Lainnya", menolak kronologi berisi karakter tak terlihat saja, dan mencegah laporan kembar setelah tombol Back (bagian 39). Ditambah TC-154 sampai TC-157. Uji keamanan terarah menolak POST dari alamat lain (cek header Origin) dan memuat halaman di iframe situs lain (bagian 40). Ditambah TC-158 sampai TC-160. **Total 160 kasus tercatat, 1 dicabut (TC-36), 159 berlaku, 159 lulus.** Data awal diperbesar menjadi 116 laporan (bagian 12). Hasil aktual di bagian 2 sampai 11 tetap dicatat seperti saat diuji pada data lama (42 laporan). Skrip otomatis `tests/uji_blackbox.php` (141 kasus HTTP) terakhir dijalankan 2026-12-04 pada data baru, setelah temuan di bagian 40 diperbaiki: **141 dari 141 lulus**.

## 1. Metode

Pengujian Black-Box: aplikasi diuji dari luar, lewat input dan output yang dilihat pengguna, tanpa melihat isi kode. Setiap kasus dibandingkan antara hasil yang diharapkan dan hasil aktual.

| Bagian | Keterangan |
|---|---|
| Lingkungan | Windows 11, XAMPP: Apache, PHP 8.2.12, MariaDB 10.4.32. Aplikasi di `http://localhost/laphish/` |
| Data awal | Hasil impor `database/laphish.sql`. Saat uji di bagian 2 sampai 11: 42 laporan, 31 indikator, 6 kategori, 6 kanal. Sejak 2026-12-03 diperbesar menjadi 116 laporan dan 77 indikator (bagian 12) |
| Cara uji form dan halaman | Permintaan HTTP otomatis (curl) ke Apache, sama seperti yang dikirim browser. Hasil dicek dari halaman yang tampil dan dari isi tabel di database |
| Cara uji interaksi JavaScript | Browser (Chromium): menambah baris indikator, teks bantuan kategori, dialog konfirmasi hapus, tampilan layar ponsel 375 px |
| Kode tiket dan ID | Kode tiket dibuat acak, jadi nilainya berbeda setiap kali diuji. Yang dicek adalah formatnya |
| Setelah uji | Database dikembalikan ke data awal dengan mengimpor ulang `database/laphish.sql` |

Status: **Lulus** jika hasil aktual sama dengan hasil yang diharapkan.

## 2. Halaman publik

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-01 | FR-01 | Membuka beranda | `index.php` | Halaman tampil dengan tiga fitur: Lapor, Cek, Lacak | HTTP 200, tiga kartu fitur tampil | Lulus |
| TC-02 | FR-02 | Mengirim laporan tanpa identitas | Kanal WhatsApp, kategori Pencurian akun, tanggal 2026-11-19, kronologi, 1 URL | Laporan tersimpan dengan pelapor kosong, satu indikator, dan status awal Baru. Diarahkan ke halaman sukses | Diarahkan ke `terkirim.php`. Laporan 42 → 43, pelapor anonim, 1 indikator, riwayat `baru` | Lulus |
| TC-03 | FR-02 | Pelapor dengan email yang sudah pernah dipakai | Email pelapor lama ditulis huruf besar, nama berbeda | Data pelapor lama dipakai ulang. Tidak ada pelapor baru dan nama lama tidak berubah | Laporan terhubung ke pelapor yang sama (ID 1). Jumlah pelapor tetap 16, nama tetap "Putri" | Lulus |
| TC-04 | FR-02, NFR-07 | Mengirim formulir kosong | Semua isian kosong | Laporan ditolak dengan pesan untuk setiap isian wajib | 5 pesan galat tampil, jumlah laporan tidak bertambah | Lulus |
| TC-05 | NFR-07 | Tanggal kejadian di masa depan | Tanggal besok (2026-11-21) | Ditolak | "Tanggal kejadian tidak boleh di masa depan." | Lulus |
| TC-06 | NFR-07 | Kronologi terlalu pendek | "pendek" | Ditolak | "Kronologi wajib diisi (minimal 10 karakter)." | Lulus |
| TC-07 | NFR-07 | Format URL salah | "bukan url" | Ditolak dengan contoh format | "Indikator 1: Format URL tidak dikenali. Contoh: https://contoh.example/login" | Lulus |
| TC-08 | FR-02, NFR-07 | Lebih dari 5 indikator dikirim langsung ke server (melewati batas di tampilan) | 6 URL | Ditolak oleh server | "Maksimal 5 indikator per laporan." | Lulus |
| TC-09 | FR-02, FR-10 | Indikator ganda dalam satu laporan dan indikator yang sudah tercatat | `HTTPS://WWW.BB-Uji-Tiga.example/x/`, `bb-uji-tiga.example/x`, dan nomor lama `0812-0000-1111` | Dua URL dianggap sama setelah dinormalisasi. Nomor lama dipakai ulang, bukan dibuat baru | 2 penghubung laporan–indikator. Indikator bertambah 1 (33 → 34) | Lulus |
| TC-10 | NFR-07 | Format email pelapor salah | "bukan-email" | Ditolak | "Format email pelapor tidak valid." | Lulus |
| TC-11 | FR-02 | Menambah baris indikator di formulir | Klik "Tambah indikator" 4 kali, lalu hapus satu baris | Berhenti di 5 baris dan tombol nonaktif. Setelah satu baris dihapus, tombol aktif lagi. Baris pertama tidak bisa dihapus | 5 baris, tombol nonaktif, keterangan "5 dari 5". Setelah dihapus: 4 baris, tombol aktif. Tombol hapus baris pertama tersembunyi | Lulus |
| TC-12 | FR-11 | Teks bantuan kategori di formulir | Pilih "Pencurian akun", lalu "APK berbahaya" | Deskripsi kategori yang dipilih tampil di bawah pilihan | Teks bantuan berganti sesuai deskripsi tiap kategori | Lulus |
| TC-13 | FR-03 | Kode tiket setelah laporan terkirim | Laporan dari TC-02 | Kode acak berformat `LP-XXXXXXXX` tampil | Kode tiket tampil dengan format yang sesuai | Lulus |
| TC-14 | FR-03 | Membuka halaman sukses tanpa mengirim laporan | `terkirim.php` langsung | Dialihkan ke formulir lapor | Dialihkan ke `lapor.php` | Lulus |
| TC-15 | FR-04 | Melacak laporan dengan kode tiket | Kode tiket dari TC-02 | Status terakhir dan riwayat tampil | Status "Baru", 1 riwayat | Lulus |
| TC-16 | FR-04 | Kode tiket ditulis huruf kecil | Kode tiket TC-02 dalam huruf kecil | Tetap ditemukan | Status "Baru" tampil | Lulus |
| TC-17 | FR-04, NFR-07 | Format kode tiket salah | "ABC" | Ditolak dengan contoh format | "Format kode tiket tidak sesuai. Contoh: LP-7F3K9QX2" | Lulus |
| TC-18 | FR-04 | Kode tiket tidak terdaftar | `LP-ZZZZZZZZ` | Pesan tidak ditemukan | "Kode tiket tidak ditemukan. Periksa kembali penulisannya." | Lulus |
| TC-19 | FR-04, NFR-09 | Melacak laporan yang mencantumkan email pelapor | Kode tiket dari TC-03 | Identitas pelapor tidak tampil | Email pelapor muncul 0 kali di halaman | Lulus |
| TC-20 | FR-05 | Cek URL yang terverifikasi phishing, ditulis berbeda | `HTTPS://WWW.bantuan-kuota-mahasiswa.example/form/` | Ditemukan setelah dinormalisasi: Terverifikasi phishing | "Terverifikasi phishing" | Lulus |
| TC-21 | FR-05 | Cek URL yang belum diverifikasi | URL dari TC-02 (status Belum) | Tercatat, masih ditinjau | "Tercatat, masih ditinjau" | Lulus |
| TC-22 | FR-05 | Cek URL yang sudah diperiksa dan aman | `portal-akademik.example/info` (Bukan phishing) | Sudah diperiksa, tidak terbukti phishing | "Sudah diperiksa, tidak terbukti phishing" | Lulus |
| TC-23 | FR-05 | Cek URL yang belum pernah dilaporkan, lalu melaporkannya | `https://bb-belum-pernah.example/z` | Belum ada data, ada tombol untuk melaporkan, dan formulir lapor terisi nilai tersebut | "Belum ada data", tombol "Laporkan nilai ini" tampil, formulir lapor terisi | Lulus |
| TC-24 | FR-05 | Cek nomor dengan format penulisan berbeda | `0812-0000-1111` (tersimpan `6281200001111`) | Ditemukan setelah dinormalisasi | "Terverifikasi phishing" | Lulus |
| TC-25 | FR-05, NFR-07 | Cek email dengan format salah | "bukan-email" | Ditolak | "Format email tidak valid." | Lulus |
| TC-26 | NFR-02 | Memasukkan skrip ke kolom Cek | `<script>alert(1)</script>` | Skrip tampil sebagai teks biasa, tidak dijalankan | Muncul mentah 0 kali, tampil ter-escape (`&lt;script&gt;`) | Lulus |
| TC-27 | NFR-03 | Tampilan URL pada hasil Cek | URL phishing dari TC-20 | Ditampilkan *defanged*, tidak bisa diklik | Tampil `bantuan-kuota-mahasiswa[.]example/form`, 0 tautan yang bisa diklik | Lulus |

## 3. Halaman admin

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-28 | NFR-04 | Membuka halaman admin tanpa login | `admin/index.php` | Dialihkan ke halaman login | Dialihkan ke `admin/login.php` | Lulus |
| TC-29 | FR-06 | Login dengan password salah | Username `admin`, password salah | Ditolak tanpa menyebut bagian mana yang salah | "Username atau password salah" | Lulus |
| TC-30 | FR-06 | Login dengan akun demo | Akun di README | Masuk ke dashboard | Dashboard tampil dengan pesan "Selamat datang, Petugas TI." | Lulus |
| TC-31 | FR-06 | Logout lalu membuka admin lagi | Tombol Keluar (sejak 2026-12-03 berupa form POST, bagian 10), lalu `admin/index.php` | Keluar, dan halaman admin tidak bisa dibuka lagi | "Anda sudah keluar", lalu dialihkan ke login | Lulus |
| TC-32 | FR-07 | Angka di dashboard sesuai database | Data saat pengujian | Angka di kartu sama dengan hasil kueri langsung ke database | Kartu: total 45, Baru 6, Ditinjau 3, Valid 32, Tidak valid 4. Kueri database: angka yang sama | Lulus |
| TC-33 | FR-08 | Mencari laporan dengan kode tiket | Kode tiket TC-02 | Satu laporan ditemukan | 1 laporan | Lulus |
| TC-34 | FR-08 | Filter gabungan | Status Baru, kategori Pencurian akun, masuk 1–30 November 2026 | Jumlah hasil sama dengan kueri database | 3 laporan, kueri database juga 3 | Lulus |
| TC-35 | FR-08 | Mengubah kategori dan kanal laporan (dijalankan ulang 2026-11-21 setelah fitur dibatasi) | Kategori 3 dan kanal 4, ditambah kiriman POST buatan sendiri dengan tanggal `2020-01-01` dan kronologi lain | Kategori dan kanal tersimpan, tanggal dan kronologi tidak berubah, waktu ubah tercatat | Kategori 3, kanal 4, `updated_at` terisi. Tanggal tetap `2026-05-28` dan hash kronologi sama dengan sebelum kiriman | Lulus |
| TC-36 | NFR-07 | ~~Mengubah laporan dengan tanggal masa depan~~ | Dicabut 2026-11-21: tanggal kejadian tidak lagi bisa diubah admin, jadi kasus ini tidak berlaku | - | - | Dicabut |
| TC-37 | FR-08 | Menghapus laporan | Laporan dari TC-02 | Laporan, penghubung, dan riwayatnya terhapus. Indikator tetap ada | Pesan berhasil. Sisa penghubung 0, riwayat 0. Jumlah indikator tetap 34 | Lulus |
| TC-38 | FR-09 | Mengubah status dengan catatan | Status Valid, catatan "Terkonfirmasi phishing (uji)." | Riwayat bertambah, status terbaru berubah, catatan tampil di halaman Lacak | Riwayat 1 → 2, status terbaru `valid`, catatan tampil di Lacak | Lulus |
| TC-39 | FR-09, NFR-07 | Status di luar daftar dikirim langsung ke server | `selesai` | Ditolak | "Pilih status yang tersedia." | Lulus |
| TC-40 | FR-10 | Verifikasi indikator dari detail laporan | Indikator laporan TC-02 → Phishing | Status verifikasi, verifikator, dan waktunya tersimpan | Status `phishing`, verifikator ID 1, waktu terisi | Lulus |
| TC-41 | FR-10 | Menambah indikator tanpa laporan | `HTTPS://www.BB-Admin.example/masuk/`, status Phishing, catatan sumber | Tersimpan dalam bentuk normal | Tersimpan sebagai `bb-admin.example/masuk` | Lulus |
| TC-42 | FR-10 | Menambah indikator yang sudah tercatat | `bb-admin.example/masuk` | Ditolak dengan tautan ke data yang sudah ada | "Indikator ini sudah tercatat" dan tautan "Lihat data yang sudah ada" | Lulus |
| TC-43 | FR-10 | Mengubah indikator kembali ke Belum diverifikasi | Indikator TC-41 → Belum | Verifikator dan waktu verifikasi dikosongkan, nilai indikator tidak berubah | Status `belum`, verifikator dan waktu `NULL`, nilai tetap | Lulus |
| TC-44 | FR-10, FR-13 | Menghapus indikator yang masih menjadi bukti laporan | Indikator laporan TC-02 | Ditolak dengan pesan yang jelas, data tetap ada. Sejak 2026-12-03 (PP-04) juga: halaman Edit indikator itu tidak punya tombol Hapus dan menulis alasannya | "Indikator tidak bisa dihapus karena masih menjadi bukti di 1 laporan. Tandai sebagai "Bukan phishing" jika ternyata aman." Halaman Edit: "Dipakai N laporan, jadi tidak bisa dihapus...", tanpa form hapus (2026-12-03) | Lulus |
| TC-45 | FR-10 | Menghapus indikator yang tidak dipakai | Indikator TC-41 | Terhapus. Sejak 2026-12-03 (PP-04) juga: tombol Hapus ada di halaman Edit indikator itu | "Indikator berhasil dihapus." Halaman Edit punya tombol "Hapus indikator" dengan id indikator itu (2026-12-03) | Lulus |
| TC-46 | FR-11 | Menambah dan mengubah kategori | "BB Kategori" → "BB Kategori 2" | Tersimpan dan berubah | Pesan berhasil untuk tambah dan ubah | Lulus |
| TC-47 | FR-11 | Menambah kategori dengan nama yang sudah ada | "Pencurian akun" | Ditolak | "Nama kategori sudah ada" | Lulus |
| TC-48 | FR-11, FR-13 | Menghapus kategori yang masih dipakai | "Pencurian akun" | Ditolak dengan jumlah laporan yang memakainya | "Kategori "Pencurian akun" tidak bisa dihapus karena masih dipakai 15 laporan." | Lulus |
| TC-49 | FR-11 | Menghapus kategori yang tidak dipakai | "BB Kategori 2" | Terhapus | "Kategori "BB Kategori 2" berhasil dihapus." | Lulus |
| TC-50 | FR-12 | Menambah, mengubah, menambah nama ganda, dan menghapus kanal | "BB Kanal" → "BB Kanal 2", nama ganda "WhatsApp" | Tambah dan ubah berhasil, nama ganda ditolak, kanal yang tidak dipakai terhapus | Semua pesan sesuai, termasuk "Nama kanal sudah ada" | Lulus |
| TC-51 | FR-12, FR-13 | Menghapus kanal yang masih dipakai | "WhatsApp" | Ditolak dengan jumlah laporan yang memakainya | "Kanal "WhatsApp" tidak bisa dihapus karena masih dipakai 15 laporan." | Lulus |

## 4. Keamanan, konfigurasi, dan tampilan

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-52 | NFR-01 | Mencoba SQL injection di kolom cari | `' OR 1=1 -- ` | Dianggap teks biasa, tidak membocorkan semua data | HTTP 200, 0 laporan ditemukan | Lulus |
| TC-53 | NFR-10 | Menghapus lewat link GET | `admin/indikator.php?action=delete&id=…` | Tidak ada data yang terhapus | Indikator masih ada | Lulus |
| TC-54 | NFR-05, NFR-06 | File konfigurasi belum dibuat | `includes/config.php` dipindahkan sementara | Pesan petunjuk, bukan galat PHP | HTTP 500 dengan pesan "Konfigurasi belum dibuat" | Lulus |
| TC-55 | NFR-06 | Database tidak bisa dihubungi | Nama database di `config.php` diganti sementara | Pesan umum tanpa detail teknis | "Database tidak dapat dihubungi", 0 kata `SQLSTATE`/`PDOException` | Lulus |
| TC-56 | NFR-05 | Membuka file sensitif langsung dari browser | `includes/config.php`, `includes/db.php`, `database/laphish.sql`, `.git/HEAD` | Akses ditolak | 403, 403, 403, dan 404 | Lulus |
| TC-57 | NFR-10 | Dialog konfirmasi sebelum menghapus | Tombol hapus kanal "Email", lalu pilih Batal | Dialog konfirmasi muncul. Jika dibatalkan, data tidak terhapus | Dialog "Hapus kanal "Email"?" muncul. Setelah Batal, halaman tetap dan kanal masih ada | Lulus |
| TC-58 | NFR-08 | Tampilan di layar ponsel | Lebar 375 px: beranda, lapor, cek, lacak, dashboard, daftar laporan, daftar indikator | Tidak ada halaman yang melebar ke samping | Lebar konten semua halaman 375 px, sama dengan lebar layar | Lulus |

## 5. Ringkasan

| Bagian | Tercatat | Dicabut | Berlaku | Lulus |
|---|---|---|---|---|
| Halaman publik (bagian 2) | 27 | 0 | 27 | 27 |
| Halaman admin (bagian 3) | 24 | 1 (TC-36) | 23 | 23 |
| Keamanan, konfigurasi, dan tampilan (bagian 4) | 7 | 0 | 7 | 7 |
| Kasus tambahan, TC-59 sampai TC-74 (bagian 8) | 16 | 0 | 16 | 16 |
| Perbaikan hasil tinjauan QA, TC-75 sampai TC-88 (bagian 9) | 14 | 0 | 14 | 14 |
| Perbaikan sebelum pengumpulan, TC-89 sampai TC-95 (bagian 10) | 7 | 0 | 7 | 7 |
| Tinjauan QA kedua, TC-96 sampai TC-100 (bagian 11) | 5 | 0 | 5 | 5 |
| Simulasi penguji, TC-101 sampai TC-103 (bagian 12) | 3 | 0 | 3 | 3 |
| Kolom kode tiket Lacak, TC-104 (bagian 13) | 1 | 0 | 1 | 1 |
| Pencocokan path URL, TC-105 (bagian 14) | 1 | 0 | 1 | 1 |
| Pengingat laporan Tidak valid, TC-106 (bagian 15) | 1 | 0 | 1 | 1 |
| Tombol Salin kode tiket, TC-107 (bagian 16) | 1 | 0 | 1 | 1 |
| Teks asli pelapor, TC-108 (bagian 17) | 1 | 0 | 1 | 1 |
| Penanda kolom salah di form Lapor, TC-109 (bagian 18) | 1 | 0 | 1 | 1 |
| Data pelapor saat laporan dihapus, TC-110 (bagian 19) | 1 | 0 | 1 | 1 |
| Id berbentuk array, TC-111 (bagian 20) | 1 | 0 | 1 | 1 |
| Posisi galat form kategori, TC-112 (bagian 21) | 1 | 0 | 1 | 1 |
| Kasus tepi normalisasi, TC-113 (bagian 22) | 1 | 0 | 1 | 1 |
| Garis miring terbalik di alamat, TC-114 (bagian 23) | 1 | 0 | 1 | 1 |
| Enam temuan tinjauan QA keempat, TC-115 sampai TC-120 (bagian 24) | 6 | 0 | 6 | 6 |
| Kode tiket di ponsel dan urutan "Lainnya", TC-121 dan TC-122 (bagian 25) | 2 | 0 | 2 | 2 |
| Lima temuan baca kode, TC-123 sampai TC-126 (bagian 26) | 4 | 0 | 4 | 4 |
| Tinjauan QA kelima, TC-127 dan TC-128 (bagian 27) | 2 | 0 | 2 | 2 |
| Tinjauan QA keenam, TC-129 sampai TC-131 (bagian 28) | 3 | 0 | 3 | 3 |
| Tinjauan QA ketujuh, TC-132 sampai TC-134 (bagian 29) | 3 | 0 | 3 | 3 |
| Tinjauan QA kedelapan, TC-135 sampai TC-139 (bagian 30) | 5 | 0 | 5 | 5 |
| Tinjauan QA kesepuluh, TC-140 (bagian 32) | 1 | 0 | 1 | 1 |
| Tinjauan QA kesebelas, TC-141 sampai TC-145 (bagian 33) | 5 | 0 | 5 | 5 |
| Tinjauan QA kedua belas, TC-146 dan TC-147 (bagian 34) | 2 | 0 | 2 | 2 |
| Tinjauan QA ketiga belas, TC-148 sampai TC-150 (bagian 35) | 3 | 0 | 3 | 3 |
| Tinjauan QA keempat belas, TC-151 (bagian 36) | 1 | 0 | 1 | 1 |
| Tinjauan QA kelima belas, TC-152 (bagian 37) | 1 | 0 | 1 | 1 |
| Tinjauan QA keenam belas, TC-153 (bagian 38) | 1 | 0 | 1 | 1 |
| Uji perilaku pengguna sembarangan, TC-154 sampai TC-157 (bagian 39) | 4 | 0 | 4 | 4 |
| Uji keamanan terarah, TC-158 sampai TC-160 (bagian 40) | 3 | 0 | 3 | 3 |
| **Total** | **160** | **1** | **159** | **159** |

Tiga baris pertama adalah 58 kasus awal (TC-01 sampai TC-58). Kasus tambahan dibuat setelah perubahan tampilan dan fitur, dan hasilnya dicatat di bagian 8 dan 9. Sebelum 2026-12-03 baris bagian 8 di tabel ini tertulis 15 kasus (TC-59 sampai TC-73) dan belum menghitung TC-74, sehingga totalnya tidak sama dengan keterangan di awal dokumen. Angkanya sudah dibetulkan.

Semua FR-01 s.d. FR-13 dan NFR-01 s.d. NFR-10 punya minimal satu kasus uji.

## 6. Batasan pengujian

- Pengujian hanya di XAMPP (MariaDB 10.4) dan satu browser (Chromium). Kecocokan dengan MySQL 8 dan browser lain belum diuji.
- Tidak mencakup uji beban (banyak pengguna sekaligus) dan uji keamanan menyeluruh (penetration test).
- Temuan tinjauan QA ketiga bahwa MariaDB menerima koneksi di semua alamat (`0.0.0.0:3306`) dengan `root` tanpa password ditutup sebagai di luar cakupan MVP (2026-12-04): itu pengaturan bawaan XAMPP di komputer pengembang, bukan kode aplikasi, dan akun `root` hanya bisa dipakai dari `localhost`; untuk server, lihat P5 (user database khusus) di `05_deploy_pemeliharaan.md`.
- Temuan tinjauan QA ketiga bahwa "Total laporan" di dashboard bisa lebih besar dari jumlah titik grafik ditutup sebagai sesuai desain (2026-12-04): grafik hanya memuat 12 bulan penuh terakhir dan bulan berjalan sengaja tidak digambar (PP-03 di `permintaan_perubahan.md`, A2 di `02b_mockup.md`), sedangkan Total menghitung semua laporan. Subjudul grafik menulis periodenya (misalnya "Desember 2025 sampai November 2026"), jadi laporan di luar periode itu terlihat tidak termasuk.
- Temuan tinjauan QA ketiga bahwa nama "Lainnya" ditulis langsung di kode (`NAMA_LAINNYA` di `admin/index.php`) ditutup dengan catatan pemeliharaan (2026-12-04): dashboard mengenali kategori dan kanal "Lainnya" dari namanya untuk menaruh batangnya paling bawah dan tidak menyorotnya. Jika namanya diganti, hanya urutan dan sorotan dashboard yang berubah. Aturannya dicatat di bagian 6 `05_deploy_pemeliharaan.md`. Kolom penanda di database tidak dibuat karena mengubah skema untuk temuan tingkat rendah.
- Temuan tinjauan QA ketiga bahwa admin belum bisa mencari laporan berdasarkan indikator, dan tidak ada tautan dari indikator ke laporan yang memakainya, ditutup sebagai rencana pengembangan (2026-12-04). Ini fitur baru, bukan kesalahan pada kebutuhan MVP: FR-08 hanya meminta pencarian kode tiket atau kata di kronologi. Rencananya dicatat di bagian 7 `05_deploy_pemeliharaan.md`.
- NFR-01 dan NFR-04 sebagian juga dibuktikan lewat pemeriksaan kode (semua kueri memakai prepared statement, password memakai `password_hash`), karena Black-Box hanya melihat perilaku dari luar.

## 7. Temuan dan perbaikan

| Temuan | Perbaikan | Hasil uji ulang |
|---|---|---|
| Saat TC-58, di layar ponsel kode tiket pada tabel daftar laporan admin terpotong menjadi dua baris (`LP-` dan sisanya). Fungsi tidak terganggu | Kelas `text-nowrap` ditambahkan pada sel kode tiket di `admin/laporan.php` | Kode tiket tampil dalam satu baris. Halaman tetap selebar 375 px, dan tabel bisa digeser ke samping di dalam kotaknya |
| Tinjauan QA 2026-12-03: Cek dan Lapor menolak bentuk alamat yang sering dipakai dalam kasus phishing, yaitu bentuk defanged (`hxxps://situs[.]example`, yang juga ditampilkan aplikasi ini di Lacak dan admin), alamat dengan nama kampus sebelum `@`, parameter tanpa jalur (`situs.example?x=1`), dan domain berhuruf mirip (huruf Kiril). Padahal alat bedah alamat di beranda menjelaskan trik `@`. Ke-73 kasus yang ada tidak memuat masukan seperti ini | Normalisasi di `includes/helpers.php` disamakan dengan bedah alamat di beranda: `refang()` baru, bagian sebelum `@` dibuang, domain berakhir di `/`, `?`, atau `#`, dan domain non-Latin diubah ke punycode lewat ekstensi `intl`. Bedah alamat di beranda juga mengubah domain non-Latin ke punycode | TC-75 sampai TC-81 lulus (bagian 9). Seluruh 69 kasus skrip lulus |
| Tinjauan QA 2026-12-03: nomor luar negeri (`+1 ...`, `+44 ...`) ditolak di Cek dan Lapor, padahal penipuan lewat WhatsApp dari nomor asing umum terjadi | Nomor dengan awalan `+` atau `00` diterima dan disimpan dengan `+` (E.164). Nomor Indonesia tetap `62...`. Nomor tanpa kode negara yang jelas tetap ditolak | TC-82 lulus. Harapan TC-73 diubah (bagian 9) |
| Tinjauan QA 2026-12-03: `terkirim.php` menyimpan kode tiket terakhir di session tanpa batas waktu. Di komputer bersama, pengguna berikutnya bisa membuka halaman itu lalu membaca kronologi laporan lewat Lacak | Kode tiket hanya tampil selama 10 menit sejak laporan dikirim, lalu dihapus dari session dan pengunjung diarahkan ke Lapor dengan penjelasan | TC-83 dan TC-84 lulus |
| Tinjauan QA 2026-12-03: bedah alamat menunjuk `co.uk` sebagai pemilik `login.evil.co.uk`, dan `github.io` sebagai pemilik `nama.github.io`. Label "pemilik situs" menyesatkan pengguna | Daftar `AKHIRAN_DOMAIN` (akhiran bertingkat Indonesia dan luar negeri, serta layanan hosting) di `includes/helpers.php`, dipakai PHP dan dikirim ke beranda lewat `data-akhiran`. Akun di layanan hosting diberi label "akun hosting, bebas didaftar" | TC-85 lulus. Di layar 375 px label tetap satu baris dan halaman tidak melebar |
| Tinjauan QA 2026-12-03: laporan bisa berstatus Valid sementara indikatornya masih "Belum", sehingga Cek tetap menampilkan "masih ditinjau" tanpa ada pengingat bagi admin | Pengingat di detail laporan, dan kotak centang di form ubah status untuk ikut menandai indikator "Belum" | TC-87 dan TC-88 lulus |
| Tinjauan QA 2026-12-03: `#bagian` dan parameter pelacak (`utm_source`, `fbclid`) membuat alamat yang sama dianggap berbeda, sehingga Cek meleset | `buang_pelacak()` di normalisasi URL | TC-86 lulus |
| Sebelum pengumpulan 2026-12-03: admin bisa menyimpan status yang sama berulang kali tanpa catatan, atau mengembalikan laporan ke Baru, sehingga riwayat di Lacak berisi baris kembar yang membingungkan | Status yang sama hanya menambah riwayat jika ada catatan baru. Status Baru dihapus dari pilihan admin dan ditolak di server (`STATUS_PILIHAN_ADMIN`) | TC-89 dan TC-90 lulus |
| Sebelum pengumpulan 2026-12-03: kolom cari admin tidak meng-escape `%` dan `_`, sehingga mencari `_` mencocokkan semua laporan (42 dari 42) | `like_escape()` dan `like_mengandung()` di `includes/helpers.php` | TC-91 lulus |
| Sebelum pengumpulan 2026-12-03: Keluar berupa tautan GET, sehingga situs lain bisa memaksa admin keluar (misalnya lewat gambar) | Keluar menjadi form POST. `admin/logout.php` menolak GET. Cookie session `SameSite=Lax` tidak ikut pada POST dari situs lain | TC-31 (diubah) dan TC-92 lulus |
| Sebelum pengumpulan 2026-12-03: Cek hanya mencocokkan alamat persis, sehingga jalur lain di domain yang sudah terverifikasi phishing tampil "Belum ada data" | Peringatan per domain (`domain_tercatat_phishing()`) pada hasil "Belum ada data" dan "masih ditinjau", kecuali layanan bersama (`LAYANAN_BERSAMA`) | TC-93 sampai TC-95 lulus |
| Tinjauan QA kedua 2026-12-03: form yang diubah lewat DevTools bisa mengirim array (misalnya `ticket[]=x`). Di 20 kiriman muncul PHP Warning beserta path folder di komputer, `lapor.php` berhenti dengan Fatal error, dan nama kanal, kategori, serta catatan status tersimpan sebagai teks "Array" | `teks_input()` di `includes/helpers.php` dipakai untuk semua masukan teks dari `$_GET` dan `$_POST`: array dianggap kosong, lalu ditolak oleh validasi yang sudah ada | TC-96 dan TC-97 lulus |
| Tinjauan QA kedua 2026-12-03: di detail laporan admin, kolom nilai indikator menyempit sampai 3 huruf per baris (375 px), 119 px (768 px), dan 75 px (1024 px), karena kolom verifikasi dikunci 250 px. Kronologi berisi tautan panjang tanpa spasi melebarkan tabel lalu terpotong di tepi kartu | Tabel indikator disusun dua tingkat (jenis dan nilai di atas, form verifikasi di bawah) jika kartunya lebih sempit dari 520 px, memakai *container query* di `assets/css/app.css`. Kolom isi tabel keterangan diberi `overflow-wrap: anywhere` | TC-98 dan TC-99 lulus |
| Tinjauan QA kedua 2026-12-03: tombol kirim tidak dikunci. Klik kedua 100 ms setelah klik pertama (jawaban server sekitar 220 ms) membuat dua laporan dengan dua kode tiket. Pelapor hanya melihat satu kode, dan laporan lainnya menjadi duplikat di admin. Hal yang sama berlaku untuk form ubah status | `assets/js/app.js`: setiap form POST hanya dikirim sekali, kiriman berikutnya dibatalkan dan tombolnya diredupkan. Form yang batal dihapus di dialog konfirmasi tidak ikut terkunci, dan kunci dibuka lagi jika halaman dibuka lewat tombol Kembali | TC-100 lulus |

## 8. Uji ulang setelah perubahan tampilan (2026-11-21)

Tampilan aplikasi diubah mengikuti arah desain "Lensa": header dan footer publik terang, beranda dengan alat bedah alamat, hasil Cek dengan bedah alamat dan legenda, judul seksi di formulir Lapor, riwayat dan legenda di halaman Lacak, serta kartu dan dashboard admin yang baru. Setelah itu tampilan disesuaikan lagi beberapa kali berdasarkan penilaian langsung (garis aksen dan ikon dekoratif dibuang, petunjuk dan contoh isian mengikuti jenis, tombol mata di login, ikon merek disamakan, dan daftar Laporan serta Indikator dibagi per halaman). Logika status, pencarian, validasi, dan operasi tambah, ubah, hapus **tidak berubah**, dan struktur database tidak berubah. Yang berubah di sisi server hanya kueri daftar Laporan dan Indikator (kini menghitung jumlah baris yang cocok lalu memakai `LIMIT` dan `OFFSET`). Uji ulang dilakukan setelah setiap putaran perubahan untuk memastikan fungsi tidak rusak.

| Bagian | Keterangan |
|---|---|
| Lingkungan | Sama seperti bagian 1. Aplikasi di `http://127.0.0.1/laphish/` |
| Data awal | Impor `database/laphish.sql` (42 laporan, 31 indikator, 16 pelapor, 6 kategori, 6 kanal) |
| 54 kasus HTTP | Permintaan HTTP otomatis (curl) yang menjalankan kasus dengan data uji yang sama seperti bagian 2 sampai 4, termasuk memindahkan `config.php` sementara untuk TC-54 dan TC-55. Hasil dicek dari halaman dan dari isi tabel di database |
| 4 kasus browser | TC-11, TC-12, TC-57, dan TC-58 di Chromium, lewat pemicu JavaScript di halaman |
| Setelah uji | Database dikembalikan ke data awal dengan mengimpor ulang `database/laphish.sql`. Jumlah akhirnya sama dengan data awal |

**Hasil: 58 kasus awal, 58 lulus. Ditambah 9 kasus baru (TC-59 sampai TC-67), 9 lulus. Lalu edit laporan dibatasi pada kategori dan kanal: TC-35 diubah, TC-36 dicabut, dan TC-68 serta TC-69 ditambah, semuanya lulus. Lalu Lacak diberi blok isi laporan dan ditambah TC-70 sampai TC-72, lalu normalisasi nomor diperbaiki dan ditambah TC-73, semuanya lulus. Total sampai tahap ini: 74 kasus tercatat, 1 dicabut, 73 berlaku, 73 lulus (total akhir di bagian 5).** Ke-54 kasus HTTP dijalankan ulang setelah tiap putaran perubahan tampilan (empat kali), dan seluruhnya lulus (54 dari 54) pada setiap putaran yang memakai skrip uji yang sudah diperbaiki. Skrip uji lama tidak tersedia lagi, jadi skrip baru ditulis: `tests/uji_blackbox.php` (PHP CLI dengan curl) berisi **63 kasus HTTP** (TC-01 sampai TC-10, TC-13 sampai TC-35, TC-37 sampai TC-56, TC-59 sampai TC-62, dan TC-68 sampai TC-73). Skrip itu dijalankan 2026-11-21 setelah perubahan terakhir, pada database data awal: **63 dari 63 lulus**. Putaran pertamanya 59 dari 63. Keempat kegagalan (TC-32, TC-34, TC-38, TC-73) berasal dari skrip, bukan dari aplikasi: teks halaman yang tanpa spasi antartag, permintaan nomor halaman di luar rentang (aplikasi membatasinya ke halaman terakhir sehingga hasil terhitung berulang), tanda kutip HTML yang belum didekode, dan pencocokan kata `invalid` yang ikut mengenai kelas `is-invalid`. Skripnya diperbaiki dan dijalankan ulang. Kasus yang butuh peramban (TC-11, TC-12, TC-57, TC-58, dan TC-63 sampai TC-67, dan TC-74) tidak ada di skrip, dan hasilnya berasal dari uji manual sebelumnya. Perubahan terakhir juga diuji dengan uji asap 20 halaman (semua menjawab 200 atau 302 tanpa galat PHP).

Ringkasan jumlah kasus per bagian ada di bagian 5.

### Hal yang berbeda dari hasil aktual di bagian 2 sampai 4

Ini bukan kegagalan. Hasil yang diharapkan tetap terpenuhi, tetapi tampilannya atau data di sekitarnya berubah.

| Kasus | Perbedaan |
|---|---|
| TC-01 | Tiga fitur kini tampil sebagai tiga baris jalur (Lapor, Cek, Lacak), bukan tiga kartu. Beranda juga memuat alat bedah alamat |
| TC-27 | URL pada hasil Cek kini tampil sebagai bedah alamat dalam bentuk *defanged* (`bantuan-kuota-mahasiswa[.]example`). Tautan yang bisa diklik tetap 0 |
| TC-32 | Kartu dashboard sama dengan kueri database: total 45, Baru 6, Ditinjau 3, Valid 32, Tidak valid 4 (angka bergantung pada laporan yang dibuat oleh kasus sebelumnya dalam putaran uji yang sama) |
| TC-34 | Filter gabungan memberi 4 laporan, sama dengan kueri database (4). Pada data awal filter ini memberi 1 laporan; TC-02, TC-03, dan TC-09 menambah tiga laporan baru (status Baru, kategori Pencurian akun, tanggal masuk 2026-11-21) sebelum TC-34. Catatan lama (3) berasal dari putaran uji dengan urutan dan data yang berbeda |
| TC-48, TC-51 | Pesan menyebut 16 laporan (catatan lama: 15). Pada data awal kategori Pencurian akun dan kanal WhatsApp masing-masing dipakai 14 laporan; TC-03 dan TC-09 menambah dua laporan pada keduanya (laporan TC-02 sudah dipindah ke kategori dan kanal lain oleh TC-35). Angkanya sama dengan hasil kueri database saat itu |
| TC-58 | Lebar konten tujuh halaman (beranda, lapor, cek, lacak, dashboard, daftar laporan, daftar indikator) tetap 375 px. Kode tiket pada daftar laporan admin tampil satu baris pada seluruh 42 baris |

### Kasus tambahan (TC-59 sampai TC-67)

Kasus baru untuk perilaku yang ditambahkan setelah pengujian awal. Data uji: data awal (42 laporan, 31 indikator), diperiksa lewat permintaan HTTP dari halaman admin yang sudah masuk, dan lewat pemicu JavaScript di Chromium untuk perilaku di halaman.

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-59 | FR-08 | Daftar laporan dibagi halaman | `admin/laporan.php`, halaman 1 sampai 5 | 10 baris per halaman, tidak ada baris yang terlewat atau dobel | 10, 10, 10, 10, dan 2 baris. Total 42 baris, 42 unik. Keterangan "Laporan 1 sampai 10 dari 42" dan "Halaman 1 dari 5" | Lulus |
| TC-60 | FR-10 | Daftar indikator dibagi halaman | `admin/indikator.php`, halaman 1 sampai 4 | Sama seperti TC-59 | 10, 10, 10, dan 1 baris. Total 31 baris, 31 unik. Halaman terakhir ditulis "Indikator 31 dari 31" | Lulus |
| TC-61 | FR-08, NFR-07 | Nomor halaman di luar rentang atau tidak valid | `halaman=99`, `0`, `-3`, `abc` | Tidak galat, dibatasi ke halaman yang ada | `99` menampilkan halaman 5 (2 baris). `0`, `-3`, dan `abc` menampilkan halaman 1 (10 baris) | Lulus |
| TC-62 | FR-08 | Filter terbawa dan jumlah halaman mengikuti hasil | `status=valid`; `status=tidak_valid`; `q=zzzzzzzz` | Jumlah halaman dari hasil filter, tautan memuat filter, navigasi hanya bila lebih dari satu halaman | `status=valid`: 32 hasil, "Halaman 1 dari 4", keterangan "…dari 32 yang cocok (seluruhnya 42)", tautan Berikutnya `…?status=valid&halaman=2`, semua lencana Valid. Halaman 4: 2 baris tanpa Berikutnya. `tidak_valid`: 4 baris tanpa navigasi. `q=zzzzzzzz`: 0 baris, pesan "Tidak ada laporan yang cocok dengan pencarian ini.", tanpa navigasi | Lulus |
| TC-63 | FR-05 | Petunjuk dan contoh isian Cek mengikuti jenis | Pilih URL, Email, Nomor. Kirim email salah, nomor, dan URL salah | Petunjuk di atas formulir dan placeholder sesuai jenis, baik saat pilihan diganti maupun saat halaman dimuat ulang oleh server | Ketiganya sesuai opsi (placeholder `https://contoh.example/login`, `penipu@contoh.example`, `0812-3456-7890`), pada JavaScript dan pada hasil render server | Lulus |
| TC-64 | FR-02 | Contoh isian tiap baris indikator di Lapor mengikuti jenis | Ganti jenis baris 1 ke Email, tambah baris 2, ganti ke Nomor lalu kembali ke URL. Kirim email salah | Placeholder tiap baris sesuai jenisnya. Baris baru mulai dari URL. Baris lain tidak ikut berubah | Baris 1 `penipu@contoh.example`. Baris baru `https://contoh.example/login`. Baris 2 `0812-3456-7890`, lalu kembali ke URL, dan baris 1 tetap Email. Setelah kirim salah, jenis Email tetap terpilih dengan placeholder yang sesuai | Lulus |
| TC-65 | FR-06 | Tombol mata di kolom kata sandi login | Klik tombol dua kali | Kolom bergantian `password` dan `text`, label dan ikon berganti | Awal: `password`, label "Tampilkan kata sandi", ikon `bi-eye`. Setelah klik: `text`, label "Sembunyikan kata sandi", ikon `bi-eye-slash`, `aria-pressed="true"`, fokus tetap di kolom. Klik lagi: kembali `password` | Lulus |
| TC-66 | NFR-08 | Tata letak formulir Cek dan Lacak tidak bergeser saat galat | Kirim "https" di Cek dan "LP" di Lacak | Posisi kolom isian dan tombol sama sebelum dan sesudah pesan galat muncul | Cek: Jenis, Nilai, dan tombol sama-sama di 256 px sebelum dan sesudah galat. Lacak: kolom dan tombol di 256 px sebelum dan sesudah. Pesan galat hanya di bawah kolom isian | Lulus |
| TC-67 | NFR-08 | Ikon merek konsisten | Header publik, sidebar admin, halaman login | Glyph, ukuran ikon, dan ukuran teks merek sama | Ketiganya `bi-shield-check`. Ikon 22,4 px dan teks 19,2 px tebal 800 di header dan sidebar. Warna ikon `rgb(35,31,64)` di atas latar terang dan putih di sidebar gelap. Login memakai warna gelap yang sama | Lulus |
| TC-68 | FR-08, NFR-07 | Kategori tidak valid pada edit laporan | Kiriman `category_id=9999` | Ditolak, data tidak berubah | Pesan "Pilih kategori." tampil, kategori laporan tetap | Lulus |
| TC-69 | FR-08 | Halaman edit laporan tidak memuat kolom isian tanggal dan kronologi | Buka `admin/laporan_edit.php?id=1` | Hanya dua pilihan (kategori, kanal). Tanggal dan kronologi hanya teks | Jumlah isian `incident_date` dan `chronology` di halaman: 0. Tanggal dan kronologi tampil sebagai teks | Lulus |
| TC-70 | FR-04 | Lacak menampilkan isi laporan | Kode tiket `LP-8ZJUVN8K`, klik "Lihat laporan saya" | Blok tertutup secara bawaan. Setelah dibuka tampil kronologi dan semua indikator laporan | Kronologi tampil utuh. Indikator 2 dari 2 (URL dan Email). Tombol tampil tertutup lalu terbuka setelah diklik | Lulus |
| TC-71 | FR-04, NFR-03, NFR-09 | Nilai indikator di Lacak defanged dan identitas pelapor tidak tampil | Tiket `LP-8ZJUVN8K` (nilai indikator) dan `LP-3MNUDAKM` (pelapor punya nama dan email) | Tidak ada `http://` atau `https://` mentah. Nama dan email pelapor tidak ada di halaman | URL tampil `beasiswa-unggulan-2026[.]example/daftar`, email `info@beasiswa-unggulan-2026[.]example`. `http(s)://` mentah: 0. Nama dan email pelapor muncul 0 kali | Lulus |
| TC-72 | FR-04 | Kode tiket tidak ditemukan tidak menampilkan blok isi | `LP-ZZZZZZZZ` | Pesan galat, tidak ada blok `<details>` | Blok isi tidak muncul (0) | Lulus |
| TC-73 | FR-05, NFR-07 | Nomor telepon dengan berbagai format dan angka 0 berlebih setelah kode negara | Di Cek jenis Nomor: `+62 0858-0000-9999`, `0858-0000-9999`, `+62 858 0000 9999`, dan `0858-0000-9998` (tidak ada di data) | Tiga bentuk pertama ditemukan sebagai nomor yang sama. Bentuk keempat "Belum ada data". Fungsi normalisasi: `812-3456-7890`, `+1 202 555 0143`, `12345`, `abc` ditolak (diubah 2026-12-03: `+1 202 555 0143` kini diterima sebagai nomor luar negeri, diganti `1 202 555 0143` yang tanpa tanda +, lihat bagian 9) | Tiga bentuk pertama: "Tercatat, masih ditinjau" dan semuanya menjadi `6285800009999`. Bentuk keempat: "Belum ada data". Empat masukan tidak valid ditolak. Sebelum perbaikan, `+62 0812-3456-7890` tersimpan sebagai `62081234567890` | Lulus |
| TC-74 | NFR-08 | Menu admin sebagai laci geser di layar kecil | Layar 375 px: tombol menu, tombol tutup, Escape, klik latar, dan klik menu Laporan. Lalu layar 768 dan 1280 px, dan jendela dilebarkan saat laci terbuka | Laci tertutup secara bawaan. Tombol menu membukanya, tiga cara menutup bekerja, fokus berpindah dengan benar, dan di layar 768 px ke atas sidebar tampil tetap tanpa bar atas | 375 px: laci tertutup (tersembunyi, geser -272 px), terbuka setelah tombol menu (geser 0, `aria-expanded` true, fokus ke tombol tutup). Escape, klik latar, dan tombol tutup masing-masing menutupnya dan mengembalikan fokus ke tombol menu. Klik menu Laporan pindah halaman dan laci tertutup. Lebar halaman tetap 375 px. 768 dan 1280 px: sidebar tampil di kiri, bar atas tersembunyi. Dilebarkan ke 1100 px saat terbuka: laci dianggap tertutup. Pusat tulisan LaPhish dan tombol tutup sama (36,8 px), jarak tombol dari tepi kanan 24 px | Lulus |

### Catatan dan batasan uji ulang

- **TC-57:** dialog bawaan peramban tidak ditekan. `window.confirm` diganti agar mencatat pesannya lalu menjawab Batal. Pesan yang tercatat adalah `Hapus kanal "Email"?`, halaman tidak berpindah, dan kanal Email masih ada. Ini menguji logika konfirmasi aplikasi, bukan kotak dialog bawaan peramban.
- **TC-11 dan TC-12:** dijalankan dengan memicu klik dan perubahan lewat JavaScript, bukan dengan interaksi langsung di layar.
- **Putaran pertama pelari uji:** 44 dari 54 kasus HTTP lulus. Sepuluh kegagalan itu berasal dari skrip uji, bukan dari aplikasi: pengalihan relatif (misalnya `../admin/login.php`) diselesaikan dengan basis yang salah sehingga pesan di halaman tujuan tidak terbaca, dan TC-55 memakai halaman yang saat GET tidak menyentuh database. Setelah skrip diperbaiki dan database dikembalikan ke data awal, putaran kedua lulus seluruhnya (54 dari 54). Tidak ada berkas aplikasi yang diubah di antara kedua putaran.
- **Cakupan:** perubahan tampilan diuji untuk perilaku, isi, dan lebar halaman. Halaman tiket (`terkirim.php`) hanya dibuka lewat TC-02 dan TC-13 untuk memeriksa format kode tiket; tampilan visualnya (di komputer maupun ponsel) tidak diperiksa ulang. Halaman login admin dan formulir tambah atau ubah (indikator, kategori, kanal, laporan) diuji fungsinya, bukan tampilannya di ponsel.
- **TC-35, TC-68, TC-69, TC-70 sampai TC-73:** dijalankan lewat permintaan HTTP (curl), TC-35 dengan sesi admin, dan TC-70 juga lewat klik di browser, dengan hasil dibaca langsung dari database. Data laporan yang dipakai dipulihkan ke nilai awal setelah uji. Kasus-kasus ini kini juga ada di `tests/uji_blackbox.php`.
- **TC-59 sampai TC-67:** dijalankan lewat satu sesi admin di Chromium, dengan permintaan HTTP dari halaman dan pemicu JavaScript, TC-59 sampai TC-62 kini juga ada di `tests/uji_blackbox.php`, sedangkan TC-63 sampai TC-67 dan TC-74 tetap uji peramban manual. TC-62 hanya menguji pencarian `zzzzzzzz` untuk hasil kosong dan dua filter status; kombinasi filter lain belum diuji di halaman berbeda. TC-67 menilai kesamaan sifat (glyph, ukuran, warna), bukan penampilan visual di setiap peramban.
- **Pembagian halaman dan kasus lama:** TC-33, TC-34, dan TC-52 menghitung baris pada halaman pertama. Ketiganya tetap sah karena hasilnya di bawah 10 baris, jadi semuanya tampil di halaman 1.
- Batasan di bagian 6 (satu peramban, tanpa uji beban dan uji keamanan menyeluruh) tetap berlaku.

## 9. Uji setelah perbaikan hasil tinjauan QA (2026-12-03)

Tinjauan QA menemukan enam masalah (bagian 7): Cek dan Lapor menolak beberapa bentuk alamat yang sering dipakai dalam kasus phishing, menolak nomor luar negeri, halaman kode tiket bisa dibuka ulang tanpa batas waktu di komputer yang sama, bedah alamat salah menunjuk pemilik domain di luar akhiran Indonesia, status laporan bisa tidak selaras dengan verifikasi indikatornya tanpa pengingat, dan `#bagian` serta parameter pelacak membuat Cek meleset. Aturan normalisasi dan bedah alamat diperbaiki di `includes/helpers.php` dan `assets/js/bedah_alamat.js` (dicatat di `02a_desain_database.md` bagian 8), `terkirim.php` kini menampilkan tiket hanya selama 10 menit, dan `admin/laporan_detail.php` diberi pengingat serta kotak centang. Struktur database tidak berubah.

| Bagian | Keterangan |
|---|---|
| Lingkungan | Sama seperti bagian 1, dengan ekstensi PHP `intl` diaktifkan di `php.ini` XAMPP lalu Apache dimulai ulang |
| Data awal | Impor `database/laphish.sql` (42 laporan, 31 indikator, 16 pelapor, 117 riwayat status, 6 kategori, 6 kanal) |
| Kasus HTTP | `tests/uji_blackbox.php`: seluruh 63 kasus lama ditambah TC-75 sampai TC-80 dan TC-82 sampai TC-88 |
| Kasus browser | TC-81 di Chromium, dengan mengetik di kolom bedah alamat beranda |
| Setelah uji | Database dikembalikan dengan mengimpor ulang `database/laphish.sql`. Jumlah baris enam tabel sama dengan data awal |

**Hasil: putaran 1 (setelah perbaikan alamat) skrip 69 dari 69 lulus, dan TC-81 lulus. Putaran 2 (setelah perbaikan nomor dan halaman tiket) skrip 72 dari 72 lulus. Keduanya lulus pada percobaan pertama. Putaran 3 (setelah perbaikan pemilik domain, status dan indikator, serta parameter pelacak) skrip 76 dari 76 lulus. Total sampai tahap ini: 88 kasus tercatat, 1 dicabut, 87 berlaku, 87 lulus (total akhir di bagian 5).** Percobaan pertama putaran 3 memberi 75 dari 76: TC-86 gagal karena skrip mencari teks `utm_medium` di seluruh halaman, padahal kolom isian dan tombol "Laporkan nilai ini" memang menyimpan teks asli yang diketik pengguna. Hasil bedah alamatnya sudah benar (`/masuk?ref=wa`). Skrip diubah agar hanya memeriksa bagian hasil, database diimpor ulang, lalu skrip dijalankan lagi. TC-73 diubah: `+1 202 555 0143` tidak lagi diharapkan ditolak, dan diganti `1 202 555 0143` (tanpa tanda +) yang tetap harus ditolak. Sebelum perbaikan, masukan TC-75 sampai TC-80 ditolak dengan pesan "Format URL tidak dikenali" (diperiksa lewat fungsi `normalize_indicator()` dan `validate_indicator()` di PHP CLI).

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-75 | FR-05, NFR-07 | Cek URL dalam bentuk defanged | `hxxps://portal-mahasiswa-update[.]example/verifikasi` | Dikenali sebagai indikator yang sama dengan bentuk biasa | "Terverifikasi phishing" | Lulus |
| TC-76 | FR-05 | Cek URL dengan nama kampus sebelum `@` | `https://sso.kampus.ac.id@portal-mahasiswa-update.example/verifikasi` | Bagian sebelum `@` diabaikan. Hasil sama dengan alamat tujuan sebenarnya, dan bedah alamat menunjuk domain tujuan | "Terverifikasi phishing". Domain pemilik situs `portal-mahasiswa-update[.]example`. Teks `kampus[.]ac[.]id@` tidak tampil di hasil | Lulus |
| TC-77 | FR-05, NFR-07 | Cek URL dengan parameter tanpa jalur | `https://bb-uji-param.example?ref=wa` | Diterima, tidak galat format | "Belum ada data". `?ref=wa` tampil sebagai jalur | Lulus |
| TC-78 | FR-05, NFR-07 | Cek email dalam bentuk defanged | `keuangan@pembayaran-ukt-online[.]example` | Dikenali sebagai email yang sama | "Terverifikasi phishing" | Lulus |
| TC-79 | FR-05, NFR-07 | Cek URL berhuruf mirip | `https://kаmpus.ac.id/` (huruf "а" Kiril) | Diterima dan ditampilkan dalam punycode sehingga terlihat berbeda dari `kampus.ac.id` | "Belum ada data". Domain tampil `xn--kmpus-4ve[.]ac[.]id` | Lulus |
| TC-80 | FR-02 | Lapor dengan URL defanged, dengan `@`, dan berhuruf mirip | Dua indikator URL: `hxxps://sso.kampus.ac.id@bb-uji-a1[.]example/masuk` dan `https://bb-uji-kаmpus.example/` (huruf "а" Kiril) | Laporan tersimpan. Nilai indikator dinormalisasi, dan teks asli pelapor tetap ada di `raw_value` | Laporan terkirim. `indicators.value`: `bb-uji-a1.example/masuk` dan `xn--bb-uji-kmpus-49j.example`. `raw_value` memuat teks asli, termasuk `sso.kampus.ac.id@` dan huruf Kiril | Lulus |
| TC-81 | FR-01 | Bedah alamat di beranda untuk alamat berhuruf mirip dengan `@` | `https://sso.kаmpus.ac.id@login.kаmpus.ac.id/masuk` (huruf "а" Kiril) | Bagian sebelum `@` ditandai diabaikan, domain pemilik situs dalam punycode, tanpa galat di konsol | `sso[.]kаmpus[.]ac[.]id@` berlabel "sebelum @: diabaikan", subdomain `login[.]`, domain pemilik situs `xn--kmpus-4ve[.]ac[.]id`, jalur `/masuk`. Konsol tanpa galat | Lulus |
| TC-82 | FR-02, FR-05, NFR-07 | Nomor luar negeri dengan tanda + di Cek dan Lapor | Cek: `+1 (202) 555-0143` dan `001 202 555 0143`. Lapor: indikator Nomor `+44 7700 900123` | Diterima. Nomor disimpan dengan kode negara dan tanda + | Cek: keduanya "Belum ada data" (tidak galat format). Lapor terkirim dan `indicators.value` = `+447700900123` | Lulus |
| TC-83 | FR-03 | Halaman tiket dimuat ulang sebelum 10 menit | Kirim laporan, lalu buka `terkirim.php` lagi dengan sesi yang sama | Kode tiket yang sama masih tampil | "Laporan berhasil dikirim" dan kode tiket yang sama tampil | Lulus |
| TC-84 | FR-03, NFR-09 | Halaman tiket dibuka setelah lewat 10 menit | Sesi dari TC-83, waktu kirim di berkas session dimundurkan 11 menit, lalu `terkirim.php` dibuka dua kali | Dialihkan ke Lapor dengan penjelasan, kode tiket tidak tampil. Pembukaan berikutnya dialihkan tanpa penjelasan karena kodenya sudah dihapus | Pembukaan pertama: dialihkan ke `lapor.php` dengan pesan "hanya bisa dibuka 10 menit", kode tiket tidak ada di halaman. Pembukaan kedua: dialihkan tanpa pesan | Lulus |
| TC-85 | FR-01, FR-05 | Pemilik domain untuk akhiran bertingkat luar negeri dan layanan hosting | Cek: `https://login.evil.co.uk/a` dan `https://akun-kampus.github.io/login`. Beranda: atribut `data-akhiran` | `evil.co.uk` sebagai pemilik situs (bukan `co.uk`). `akun-kampus.github.io` berlabel akun hosting. Beranda menerima daftar akhiran dari server | `evil[.]co[.]uk` "domain: pemilik situs", subdomain `login[.]`. `akun-kampus[.]github[.]io` "domain: akun hosting, bebas didaftar". Atribut `data-akhiran` memuat `github.io` | Lulus |
| TC-86 | FR-05 | Cek URL dengan `#bagian` dan parameter pelacak | `https://portal-mahasiswa-update.example/verifikasi?utm_source=wa&fbclid=XYZ#atas` dan `https://bb-uji-a6.example/masuk?ref=wa&utm_medium=chat` | Bentuk pertama cocok dengan indikator tanpa tambahan. Pada bentuk kedua `ref` tetap, `utm_medium` dibuang | Bentuk pertama "Terverifikasi phishing". Jalur bentuk kedua tampil `/masuk?ref=wa`, tanpa `utm_` di hasil | Lulus |
| TC-87 | FR-09, FR-10 | Status Valid tanpa dan dengan kotak centang | Laporan baru dengan URL baru `bb-uji-a5.example/x` dan URL yang sudah "Bukan phishing". Status Valid tanpa centang, lalu Valid dengan centang | Tanpa centang: pengingat 1 indikator "Belum", indikator tidak berubah. Dengan centang: indikator "Belum" menjadi Phishing, yang sudah "Bukan phishing" tetap, pengingat hilang | Pengingat tampil, indikator tetap `belum`. Setelah dicentang: `phishing`, URL lain tetap `bukan_phishing`, pesan "1 indikator ditandai "Phishing"", pengingat hilang, Cek menampilkan "Terverifikasi phishing" | Lulus |
| TC-88 | FR-09, FR-10 | Kotak centang hanya berlaku untuk status Valid atau Tidak valid | Laporan baru dengan URL baru. Status Ditinjau dengan centang, lalu Tidak valid dengan centang | Ditinjau: indikator tidak berubah dan ada penjelasan. Tidak valid: indikator menjadi Bukan phishing | Ditinjau: tetap `belum`, pesan "Indikator tidak diubah…". Tidak valid: `bukan_phishing`, pesan "1 indikator ditandai "Bukan phishing"" | Lulus |

### Catatan dan batasan

- **Bergantung pada `intl`:** TC-79 dan TC-80 butuh ekstensi `intl` di PHP yang dipakai Apache. Tanpa `intl`, alamat berhuruf non-Latin ditolak dengan pesan format biasa, tanpa galat PHP (diperiksa lewat PHP CLI tanpa `intl`).
- **Masukan dari terminal:** saat diuji dengan curl dari Git Bash, huruf Kiril rusak sebelum terkirim sehingga sempat ditolak. Masalahnya ada di terminal, bukan di aplikasi. Skrip uji mengirim huruf itu dalam bentuk UTF-8 yang benar.
- **Cara uji TC-84:** menunggu 10 menit tidak praktis, jadi skrip mengubah waktu kirim (`at`) di berkas session milik klien uji, lalu membuka halaman lagi. Cara ini menyentuh isi server, jadi bukan Black-Box murni, tetapi yang diuji tetap perilaku halaman dari luar.
- **Batas 10 menit:** dalam 10 menit setelah laporan dikirim, pengguna berikutnya di komputer yang sama masih bisa membuka halaman tiket. Ini dipilih agar tiket tidak hilang jika halaman dimuat ulang sebelum disalin.
- **TC-85 di beranda:** bedah alamat di beranda juga diperiksa di Chromium untuk `login.evil.co.uk`, `nama.github.io`, `a.b.nama.netlify.app`, alamat kampus, dan alamat IP. Hasilnya sama dengan PHP, tanpa galat di konsol.
- **Pencocokan tetap persis:** perbaikan ini tidak mengubah batasan di `01_analisis_kebutuhan.md` bagian 8. Misalnya `pembayaran-ukt-online.example?tagihan=1` tetap "Belum ada data" walaupun `pembayaran-ukt-online.example/tagihan` terverifikasi phishing. Sejak bagian 10, hasil itu diberi peringatan per domain.

## 10. Uji setelah perbaikan sebelum pengumpulan (2026-12-03)

Sebelum dikumpulkan, aplikasi ditinjau ulang untuk mencari hal yang ambigu bagi pengguna dan penilai. Lima hal diperbaiki (bagian 7): riwayat status kembar, status Baru yang bisa dipilih admin, tanda `%` dan `_` di pencarian admin, keluar lewat tautan GET, dan Cek yang tidak memberi tahu jika domain yang sama sudah terverifikasi phishing di alamat lain. Struktur database tidak berubah.

| Bagian | Keterangan |
|---|---|
| Lingkungan dan data awal | Sama seperti bagian 9 |
| Kasus HTTP | `tests/uji_blackbox.php`: seluruh 76 kasus sebelumnya (TC-31 diubah ke POST) ditambah TC-89 sampai TC-95 |
| Pemeriksaan di peramban | Tombol Keluar di sidebar (1280 px) dan di laci menu (375 px). Peringatan per domain di Cek (desktop dan 375 px) |
| Setelah uji | Database dikembalikan dengan mengimpor ulang `database/laphish.sql` setelah setiap putaran |

**Hasil: skrip dijalankan setelah setiap perbaikan: 78 dari 78 (status), 79 dari 79 (pencarian), 80 dari 80 (keluar), dan 83 dari 83 (peringatan per domain). Total sampai tahap ini: 95 kasus tercatat, 1 dicabut, 94 berlaku, 94 lulus (total akhir di bagian 5).** Percobaan pertama setelah perbaikan pencarian memberi 78 dari 79: TC-91 gagal karena skrip mencari baris "Laporan 1 sampai 10 dari N", padahal baris itu memang tidak tampil jika hasilnya kosong (tabel menulis "Tidak ada laporan yang cocok"). Aplikasinya sudah benar. Skrip diubah agar hasil kosong dihitung 0, lalu dijalankan lagi. Sebagai pembanding, tanpa escape, pola `%_%` cocok dengan 42 dari 42 laporan.

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-89 | FR-09 | Menyimpan status yang sama dengan status sekarang | Laporan TC-88 (Tidak valid). Simpan Tidak valid tanpa catatan, lalu dengan catatan "Keterangan tambahan (uji)." | Tanpa catatan: tidak ada baris riwayat baru dan ada penjelasan. Dengan catatan: satu baris baru, status tetap | Tanpa catatan: riwayat tetap, pesan "tidak ada yang disimpan". Dengan catatan: riwayat bertambah 1, pesan "Catatan baru ditambahkan, status tetap "Tidak valid"" | Lulus |
| TC-90 | FR-09, NFR-07 | Admin mengubah status kembali ke Baru | Kiriman POST buatan sendiri `status=baru` | Ditolak, riwayat tidak bertambah, dan Baru tidak ada di pilihan form | Pesan "Status Baru hanya diberikan sistem...", riwayat tetap, pilihan form hanya Ditinjau, Valid, Tidak valid | Lulus |
| TC-91 | FR-08, FR-10 | Mencari tanda `_` dan `%` di daftar laporan dan indikator | Cari `_` di laporan, `%` di indikator | Jumlah hasil sama dengan kueri `LOCATE` ke database (tanda dicari apa adanya) | Laporan 0 (database 0), indikator 0 (database 0). Tanpa escape `_` akan cocok dengan 42 laporan | Lulus |
| TC-92 | NFR-04 | Membuka alamat logout lewat GET | `GET admin/logout.php` dengan sesi admin | Admin tetap masuk. Menu memuat form POST, bukan tautan | Tidak ada pesan "Anda sudah keluar", dashboard masih terbuka, menu memuat `<form method="post" action=".../admin/logout.php">` | Lulus |
| TC-93 | FR-05 | Peringatan per domain pada data awal | `portal-mahasiswa-update.example/login`, `akun.portal-mahasiswa-update.example/x`, `portal-mahasiswa-update.example/verifikasi`, `tautan-pendek.example/Ab12`, `portal-mahasiswa-update.example.bb-lain.test/verifikasi` | Jalur lain dan subdomain: peringatan. Alamat persis: Terverifikasi phishing tanpa peringatan tambahan. Layanan bersama dan domain tiruan: tanpa peringatan | Jalur lain: "Belum ada data" dengan "1 alamat lain di domain portal-mahasiswa-update[.]example sudah terverifikasi phishing". Subdomain: peringatan. Alamat persis: tanpa peringatan. `tautan-pendek` dan domain tiruan: tanpa peringatan | Lulus |
| TC-94 | FR-05 | Peringatan per domain untuk akhiran bertingkat dan layanan hosting | Indikator phishing `login.bb-satu.co.uk/a` dan `bb-akun.github.io/a`. Cek `bb-satu.co.uk/lain`, `bb-dua.co.uk/a`, `bb-akun.github.io/b`, `bb-lain.github.io/a` | Peringatan hanya untuk domain pemilik yang sama (`bb-satu.co.uk`, `bb-akun.github.io`), tidak untuk sesama `co.uk` atau sesama `github.io` | Sesuai harapan pada keempat alamat | Lulus |
| TC-95 | FR-05 | Peringatan per domain pada hasil masih ditinjau dan tidak terbukti phishing | Indikator `bb-domain.example/belum` (Belum), `/aman` (Bukan phishing), `/jahat` (Phishing) | "Tercatat, masih ditinjau" dengan peringatan. "Tidak terbukti phishing" tanpa peringatan | Sesuai harapan | Lulus |

### Catatan dan batasan

- **Peringatan per domain bukan vonis:** peringatan hanya muncul jika alamat lain dengan domain pemilik yang sama sudah diverifikasi admin sebagai phishing. Domain tiruan yang hanya mirip tetap tidak terdeteksi.
- **Daftar layanan bersama sengaja ringkas:** layanan yang tidak ada di daftar `LAYANAN_BERSAMA` dianggap dimiliki satu pihak. Jika satu tautan di layanan seperti itu terverifikasi phishing, tautan lain di domain yang sama ikut diberi peringatan.
- **`tautan-pendek.example`:** pemendek tautan tiruan di data contoh, dimasukkan ke daftar layanan bersama agar perilakunya sama dengan pemendek tautan sungguhan.

## 11. Uji setelah tinjauan QA kedua (2026-12-03)

Tinjauan kedua mencari masalah yang belum tercatat sebagai batasan dan bisa ditemukan penguji. Salah satu cara uji keamanan yang umum adalah mengubah nama kolom form lewat DevTools atau Burp, misalnya `ticket` menjadi `ticket[]`, sehingga PHP menerima array, bukan teks. Semua halaman yang menerima masukan diuji dengan cara ini (skrip curl sementara). Hasil sebelum perbaikan:

- 20 kiriman menampilkan PHP Warning beserta path folder aplikasi di komputer, karena `display_errors` aktif di XAMPP.
- `lapor.php` dengan `type[]` dari halaman Cek berhenti dengan Fatal error (TypeError).
- Kanal dan kategori bernama "Array", serta catatan status "Array", tersimpan di database.

Tinjauan yang sama juga membuka halaman admin di lebar 375, 768, 1024, dan 1280 px. Di detail laporan, kolom nilai indikator menyempit sampai tidak terbaca di 375, 768, dan 1024 px. Ukuran 1024 px penting karena dipakai laptop kecil, dan mendekati lebar efektif laptop 1366 px dengan zoom 125% (sekitar 1093 px) saat presentasi. Di lebar 992 px ke atas detail laporan memakai dua kolom, sehingga kartu indikator menyempit. Kronologi yang berisi tautan panjang tanpa spasi juga terpotong di tepi kartu (lebar isi 1917 px di kartu 341 px). Terakhir, tombol kirim di formulir Lapor diklik dua kali dengan jeda 100 ms, saat permintaan pertama sudah terkirim tetapi belum dijawab (jawaban server sekitar 220 ms). Hasilnya dua laporan dengan dua kode tiket. Di localhost klik ganda yang sangat cepat (jeda 0 sampai 5 ms) hanya menghasilkan satu laporan, karena peramban mengganti kiriman yang belum berangkat. Di koneksi lambat jeda antara kirim dan jawaban lebih panjang, jadi risikonya lebih besar.

Perbaikan: fungsi `teks_input()` di `includes/helpers.php` mengambil nilai teks dari `$_GET` atau `$_POST`. Jika yang dikirim array, nilainya dianggap kosong, lalu ditolak oleh validasi yang sudah ada (misalnya "Nama wajib diisi"). Masukan angka (`id`, `category_id`) sudah aman karena diubah dengan `(int)` dan tidak memunculkan galat. Untuk tabel detail: tabel indikator disusun dua tingkat jika kartunya lebih sempit dari 520 px. Patokannya lebar kartu (*container query*), bukan lebar layar, karena lebar kartu bergantung pada sidebar dan tata letak dua kolom. Kolom isi tabel keterangan memakai `overflow-wrap: anywhere`. Untuk klik ganda: `assets/js/app.js` mengunci setiap form POST setelah kiriman pertama. Struktur database tidak berubah.

| Bagian | Keterangan |
|---|---|
| Lingkungan dan data awal | Sama seperti bagian 9 |
| Kasus HTTP | `tests/uji_blackbox.php`: seluruh 83 kasus sebelumnya ditambah TC-96 dan TC-97 |
| Pemeriksaan di peramban | TC-98 sampai TC-100 di Chromium. TC-98 dan TC-99 diukur lewat JavaScript (lebar dan tinggi sel, tepi kanan teks terhadap kartu) karena tangkapan layar di lebar sempit terpotong oleh panel peramban |
| Uji kepekaan | TC-96 dan TC-97 juga dijalankan pada kode sebelum perbaikan: keduanya gagal (83 dari 85). Artinya kedua kasus memang mendeteksi masalah ini |
| Setelah uji | Database dikembalikan dengan mengimpor ulang `database/laphish.sql` |

**Hasil: skrip 85 dari 85 lulus pada percobaan pertama, dan diulang setelah perbaikan tabel dengan hasil sama. TC-98 sampai TC-100 lulus. Total 100 kasus tercatat, 1 dicabut, 99 berlaku, 99 lulus.** Skrip curl sementara dijalankan ulang ke semua halaman: tidak ada lagi pesan galat PHP dan tidak ada baris "Array" di database.

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-96 | NFR-07 | Kiriman form berbentuk array di halaman publik dan admin | `ticket[]` di Lacak, `type[]` dan `value[]` di Cek, `type[]` dari Cek ke Lapor, semua kolom Lapor, `username[]` di login, kolom cari dan filter Laporan serta Indikator, form Indikator | Tidak ada pesan galat PHP dan tidak ada path folder. Halaman tetap tampil dengan pesan validasi biasa | 8 kiriman bersih. Lapor dari Cek tetap menampilkan formulir "Laporkan Phishing" | Lulus |
| TC-97 | NFR-07 | Nilai array tidak tersimpan | `name[]` di form Kanal dan Kategori, `note[]` saat mengubah status laporan TC-88 ke Ditinjau | Kanal dan kategori tidak bertambah. Tidak ada teks "Array" di database | Jumlah kanal dan kategori tetap, 0 baris "Array". Status tetap tersimpan tanpa catatan | Lulus |
| TC-98 | NFR-08 | Tabel indikator di detail laporan admin pada berbagai lebar layar | Laporan LP-ALFSKJP6 (data awal, URL 44 karakter dan satu nomor) di 375, 768, 1024, dan 1280 px | Nilai indikator terbaca dalam 1 sampai 3 baris, tombol Simpan terlihat tanpa menggeser, halaman tidak melebar | Lebar sel nilai URL: 267 px (375), 372 px (768), 328 px (1024), 224 px (1280). Tinggi 24 sampai 59 px. Tabel dua tingkat di 375 sampai 1024 px, tabel biasa di 1280 px. Tepi kanan tombol Simpan 342 px di layar 375 px. Tidak ada kartu yang terpotong | Lulus |
| TC-99 | NFR-08 | Kronologi berisi tautan panjang tanpa spasi | Kronologi laporan 1 diubah sementara di database: tautan dengan 200 huruf tanpa spasi. Dibuka di 375, 1024, dan 1280 px | Teks terlipat di dalam kartu, tidak terpotong dan halaman tidak melebar | 375 px: 16 baris, tepi kanan teks 337 px di kartu yang berakhir di 359 px. Tidak ada kartu yang terpotong di ketiga lebar. Database diimpor ulang setelahnya | Lulus |
| TC-100 | FR-02, FR-09 | Tombol kirim diklik lebih dari sekali sebelum server menjawab | Lapor: klik pada 0, 100, dan 150 ms. Detail laporan: ubah status ke Ditinjau dengan catatan, klik pada 0 dan 100 ms. Hapus laporan: dialog dibatalkan, lalu dikonfirmasi. Cek: kirim, lalu tombol Kembali | Satu laporan dan satu baris riwayat. Tombol redup setelah klik pertama. Batal di dialog tidak mengunci form. Setelah Kembali, form bisa dikirim lagi | Sebelum perbaikan: klik pada 0 dan 100 ms membuat 2 laporan. Sesudah: 1 laporan (tiga klik), 1 baris riwayat baru, tombol diberi kelas `disabled` dan `aria-disabled`. Batal di dialog: form tidak terkunci, klik berikutnya yang dikonfirmasi menghapus laporan. Setelah Kembali: form tidak terkunci, dan `pageshow` dari cache membuka kunci. Tidak ada galat di konsol | Lulus |

### Catatan dan batasan

- **Pesan galat PHP di server online:** perbaikan ini menutup sumber galatnya. Di server online, `display_errors` tetap harus mati agar galat lain yang belum ditemukan tidak menampilkan path (`05_deploy_pemeliharaan.md`, langkah deploy 5).
- **TC-98 dan TC-99 uji peramban manual:** keduanya tidak ada di `tests/uji_blackbox.php`, karena butuh tata letak yang dihitung peramban. *Container query* butuh peramban tahun 2023 ke atas (Chrome 105, Firefox 110, Safari 16). Di peramban yang lebih lama tabel tampil seperti sebelum perbaikan.
- **Kunci klik ganda bergantung pada JavaScript:** tanpa JavaScript klik ganda masih bisa membuat dua laporan. Pengaman di server (misalnya token sekali pakai per formulir) belum dibuat, dan dicatat sebagai pengembangan bersama token CSRF (`05_deploy_pemeliharaan.md` P2). Sejak 2026-12-04, laporan berisi sama yang dikirim lagi dari browser yang sama ditolak di server (TC-157, bagian 39); kiriman ganda form admin tanpa JavaScript belum.

## 12. Perubahan tampilan dari simulasi penguji (2026-12-03)

Simulasi tanya jawab penguji menghasilkan daftar permintaan perubahan di `docs/permintaan_perubahan.md`. Perubahan PP-01, PP-02, PP-04, dan PP-05 tidak menambah kasus uji. PP-03 (grafik dashboard) menambah TC-101 sampai TC-103, dan putaran ketiga PP-04 memperluas TC-44 dan TC-45:

| ID | Perubahan | Berkas |
|---|---|---|
| PP-01 | Catatan peringatan per domain di bawah legenda Cek dihapus. Peringatannya sendiri tetap tampil di hasil Cek (TC-93 sampai TC-95) | `cek.php` |
| PP-02 | Kotak centang "Tandai juga indikator" hanya dibuat jika laporan masih punya indikator "Belum", hanya tampil saat status Valid atau Tidak valid dipilih, dan labelnya menyebut jumlah dan hasilnya. Teks bantuan yang dobel (placeholder dan teks di bawah kolom catatan) dijadikan satu | `admin/laporan_detail.php`, `assets/js/app.js` |
| PP-04 | Tombol Hapus nonaktif di daftar indikator diganti teks "Dipakai N laporan" | `admin/indikator.php` |
| PP-05 langkah 2 | Tabel keterangan di detail laporan diganti satu baris data ringkas di bawah judul (kategori, kanal, kejadian, masuk, diedit jika pernah, pelapor). Kronologi menjadi kartu pertama di kolom kiri, di atas indikator. Kolom kanan tetap form status dan riwayat. Baris "Belum pernah diedit" tidak ditampilkan lagi | `admin/laporan_detail.php`, `assets/css/app.css` |
| PP-05 langkah 4 | Batas susunan dua tingkat tabel indikator dinaikkan dari 520 px ke 640 px lebar kartu. Kolom verifikasi butuh sekitar 250 px (pilihan "Bukan phishing" sekitar 158 px dan tombol Simpan 68 px), jadi tidak bisa dipersempit. Di tabel ini alamat dilipat di tanda - atau / (`word-break: normal; overflow-wrap: anywhere`), bukan di sembarang huruf | `assets/css/app.css` |
| PP-05 tahap 1 | Di detail laporan hanya "Simpan status" yang berupa tombol ungu penuh. Tombol Simpan di tiap indikator menjadi tombol garis, agar aksi utama halaman terlihat | `admin/laporan_detail.php` |
| PP-03 | Tiga tabel angka di dashboard diganti grafik garis per bulan (laporan masuk dan laporan Valid) serta batang mendatar per kategori dan per kanal, tanpa library. Penanda kuning "terbanyak" dihapus karena urutan batang sudah menunjukkannya. Kartu status di atas tidak berubah | `admin/index.php`, `assets/css/app.css`, `tests/uji_blackbox.php` |
| PP-03 langkah A | Setelah ditinjau ulang: grafik menempati satu baris penuh, kategori dan kanal di baris kedua. Judul kartu menyebut isinya ("Laporan masuk dan terbukti phishing per bulan, ...", "Jumlah laporan menurut kategori (semua status)", "... menurut kanal (semua status)"). Subjudul dan catatan abu-abu diganti satu kalimat ringkasan bulan terakhir yang dihitung dari database. Kisi dan garis digambar SVG yang melar, angka dan label berupa teks HTML 13 px, jadi tidak ikut membesar atau mengecil | `admin/index.php`, `assets/css/app.css`, `tests/uji_blackbox.php` |
| PP-03 langkah B | Data contoh diperbesar dari 42 menjadi 116 laporan (Desember 2025 sampai November 2026, 77 indikator, 38 pelapor) dan grafik menjadi 12 bulan. Di layar di bawah 576 px hanya angka bulan terakhir dan label setiap dua bulan yang tampil. TC-59 sampai TC-62 menghitung harapannya dari database, bukan dari angka data lama | `database/laphish.sql`, `admin/index.php`, `assets/css/app.css`, `tests/uji_blackbox.php` |
| PP-03 langkah C | Grafik tanpa sumbu Y (setiap titik sudah berangka). Nama seri di ujung garis; legenda kecil hanya di bawah 576 px. Periode menjadi subjudul. Kalimat ringkasan bulan terakhir dihapus karena mengulang angka di grafik. Titik Valid di bulan yang masih punya laporan Baru atau Ditinjau digambar belah ketupat abu, dengan keterangan "Belum final" di bawah grafik. TC-101 diubah | `admin/index.php`, `assets/css/app.css`, `tests/uji_blackbox.php` |
| PP-03 langkah D dan opsi A | Empat kartu status menjadi satu kartu "Total laporan" yang dibagi "Perlu tindakan" (Baru + Ditinjau, dengan umur laporan tertua yang belum diputuskan) dan "Sudah diputuskan" (Valid + Tidak valid). Setiap status hanya satu tautan ke daftar laporan. Langkah D sempat memakai batang komposisi dengan pil per status, lalu diganti karena status tertulis dua kali. TC-103 ditambah | `admin/index.php`, `assets/css/app.css`, `tests/uji_blackbox.php` |
| PP-03 rekomendasi 1 sampai 3 | Setiap status menjadi baris berbatang dengan label menempel pada batangnya. Batang kategori dan kanal tertinggi digelapkan, yang lain abu. "Lainnya" selalu di akhir dan tidak disorot. Judul kartu menjadi "Laporan menurut kategori" dan "Laporan menurut kanal" dengan subjudul "Dari 116 laporan". TC-102 dan TC-103 diubah | `admin/index.php`, `assets/css/app.css`, `tests/uji_blackbox.php` |
| PP-04 putaran 2 | Teks "Dipakai N laporan" di tiap baris diganti satu kalimat di atas tabel. Tombol Hapus hanya di baris dengan 0 laporan, dan kolom aksi selebar isinya | `admin/indikator.php`, `assets/css/app.css` |
| PP-04 putaran 3 | Tabel hanya berisi tombol Edit di setiap baris, dan kalimat di atas tabel dihapus. Hapus pindah ke bagian bawah halaman Edit indikator: tombol "Hapus indikator" jika belum dipakai laporan, atau kalimat "Dipakai N laporan, jadi tidak bisa dihapus..." jika dipakai. TC-44 dan TC-45 ikut memeriksa halaman Edit | `admin/indikator.php`, `admin/indikator_form.php`, `tests/uji_blackbox.php` |

### Kasus tambahan (TC-101 sampai TC-103)

Isi kasus di bawah adalah versi terakhir (setelah langkah C, opsi A, dan rekomendasi 1 sampai 3). Versi sebelumnya disebut dalam tanda kurung di kolom hasil aktual.

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-101 | FR-07 | Grafik per bulan dan tanda angka belum final sesuai database | Data awal 116 laporan, dijalankan 2026-12-03 | Dua belas bulan penuh terakhir tertulis di data grafik dengan jumlah laporan masuk, Valid, dan yang masih diproses (Baru atau Ditinjau) sama dengan kueri langsung per rentang tanggal. Bulan berjalan tidak ada di grafik. Titik Valid bertanda belum final hanya di bulan yang masih punya laporan diproses, dan keterangan "Belum final" menyebut bulan dan jumlahnya (tidak muncul jika tidak ada) | Des 4/3, Jan 5/5, Feb 5/4, Mar 6/5, Apr 7/7, Mei 8/8, Jun 9/9, Jul 10/8, Agu 12/10, Sep 14/12, Okt 16/14, Nov 20/9 (masuk/Valid), sama dengan kueri. Jumlah 12 bulan 116 dan 94, sama dengan Total dan Valid di kartu. Hanya November yang masih punya laporan diproses (11), jadi satu titik bertanda. Keterangan: "Belum final: 11 laporan November 2026 masih diproses, jadi angka terbukti phishing di bulan itu bisa bertambah." (Sebelum langkah C kasus ini memeriksa kalimat ringkasan "November 2026: 20 laporan masuk, naik dari 16 di Oktober, ...", dan lulus. Pada data lama, 6 bulan, juga lulus) | Lulus |
| TC-102 | FR-07 | Batang per kategori dan kanal sesuai database, Lainnya di akhir, tertinggi disorot | Data awal | Nama dan angka tiap kategori dan kanal sama dengan kueri, urut dari yang terbanyak (nama A sampai Z jika sama), dengan Lainnya selalu di akhir. Hanya baris tertinggi selain Lainnya yang disorot (semuanya jika sama tinggi) | 6 kategori dan 6 kanal sesuai. Kategori: Pencurian akun 32, Lowongan palsu 23, Tagihan palsu 16, APK berbahaya 14, Hadiah/beasiswa palsu 13, lalu Lainnya 18 di akhir. Kanal: WhatsApp 53 sampai Situs web 4, lalu Lainnya 3. Disorot: Pencurian akun dan WhatsApp. (Sebelum rekomendasi 1 sampai 3 urutannya murni dari yang terbanyak, dan lulus) | Lulus |
| TC-103 | FR-07 | Kartu ringkasan: Perlu tindakan dan Sudah diputuskan sesuai database | Data awal, dijalankan 2026-12-03 | Perlu tindakan sama dengan Baru + Ditinjau, dengan umur laporan tertua yang belum diputuskan (dihitung dari selisih detik dibagi 86.400, cara yang berbeda dari aplikasi), atau "Semua laporan sudah diputuskan." jika tidak ada. Sudah diputuskan sama dengan Valid + Tidak valid. Angka tiap status dan panjang batang Valid sesuai, dan setiap status punya tepat satu tautan ke daftar laporan | Perlu tindakan 11 (Baru 5, Ditinjau 6), "Yang tertua sudah 21 hari belum diputuskan." Sudah diputuskan 105 (Valid 94, Tidak valid 11), batang Valid 89,5%. Setiap status satu tautan | Lulus |

### Uji ulang kasus data awal pada data baru (PP-03 langkah B)

TC-59 sampai TC-62 di bagian 8 menulis angka data lama di skrip (misalnya 42 laporan, 5 halaman). Skrip diubah agar harapannya dihitung dari database, lalu dijalankan pada data baru:

| ID | Hasil pada data baru (116 laporan, 77 indikator) | Status |
|---|---|---|
| TC-59 | 12 halaman: 10 baris di halaman 1 sampai 11, 6 baris di halaman 12. 116 kode tiket, semuanya unik. "Laporan 1 sampai 10 dari 116" dan "Halaman 1 dari 12" | Lulus |
| TC-60 | 8 halaman indikator: 10 baris di halaman 1 sampai 7, 7 baris di halaman 8 | Lulus |
| TC-61 | `halaman=99` menampilkan "Halaman 12 dari 12"; `0`, `-3`, dan `abc` menampilkan "Halaman 1 dari 12" | Lulus |
| TC-62 | Filter Valid (94 laporan): "Halaman 1 dari 10" dan tautan halaman 2 membawa filternya. Filter Tidak valid (11 laporan): 10 baris di halaman 1 dan ada tombol Berikutnya. Pencarian `zzzzzzzz`: 0 baris | Lulus |

Kasus Cek pada data awal (TC-93 sampai TC-95) tetap lulus, karena data tambahan tidak menambah alamat baru di domain yang dipakai kasus itu (`portal-mahasiswa-update.example`, `tautan-pendek.example`). Data tambahan hanya memakai ulang indikator lama yang sudah berstatus phishing.

**Hasil: percobaan pertama skrip 84 dari 85. TC-60 gagal karena skrip menghitung baris tabel indikator dari form Hapus, sedangkan baris yang dipakai laporan kini tidak punya form itu. Penghitung diubah ke tautan Edit (ada di setiap baris), database diimpor ulang, lalu skrip 85 dari 85 lulus.** Sampai PP-05 total kasus tidak berubah (100 tercatat, 1 dicabut, 99 berlaku, 99 lulus). Setelah PP-03 skrip 87 dari 87 lulus, begitu juga setelah langkah A dan setelah langkah B pada data baru (sampai langkah B: 102 tercatat, 1 dicabut, 101 berlaku, 101 lulus). Langkah D menambah TC-103. Setelah langkah C, D, opsi A, rekomendasi 1 sampai 3, dan putaran 2 serta 3 PP-04, skrip 88 dari 88 lulus. Database diimpor ulang setiap selesai menjalankan skrip. **Total 103 tercatat, 1 dicabut, 102 berlaku, 102 lulus.**

Pemeriksaan di Chromium (sesi admin):

- Laporan LP-GK3JGUC3 (1 indikator "Belum"): kotak centang tersembunyi saat Ditinjau, tampil dengan label "Tandai juga 1 indikator "Belum" sebagai Phishing" saat Valid dan "... sebagai Bukan phishing" saat Tidak valid. Centang dilepas saat kotak disembunyikan.
- Laporan LP-ALFSKJP6 (semua indikator sudah diverifikasi): tidak ada kotak centang.
- Daftar indikator (putaran pertama PP-04): tidak ada tombol nonaktif. Baris dengan 0 laporan tetap punya tombol Hapus. Susunan ini diganti pada putaran ketiga, lihat butir terakhir.
- Cek: paragraf catatan tidak ada lagi. Konsol tanpa galat.
- PP-05 tahap 1, laporan LP-GK3JGUC3: dari semua tombol di halaman, hanya "Simpan status" yang berlatar warna. Tombol Simpan indikator setinggi menu pilihan di sebelahnya (30 px). Skrip dijalankan ulang setelah perubahan ini: 85 dari 85.
- PP-05 langkah 4, laporan LP-GK3JGUC3 (tiga alamat 33 sampai 40 karakter). Sebelum: alamat terlipat dua baris di 1280 dan 1366 px (kartu 563 dan 613 px, kolom nilai 245 dan 295 px), dipotong di tengah kata. Sesudah: satu baris di 768, 1024, 1280, 1366, 1440, dan 1920 px. Di 375 px dilipat di tanda - (`pembayaran-ukt-` lalu `online[.]example/tagihan`). Tabel dua tingkat sampai 1366 px, tabel biasa mulai 1440 px. Halaman tidak melebar di lebar mana pun. Laporan LP-ALFSKJP6 (alamat 44 karakter) di 1440 px masih dua baris, dilipat di tanda - (`portal-mahasiswa-` lalu `update[.]example/verifikasi`); satu baris mulai 1536 px. Skrip 85 dari 85. Hasil TC-98 di bagian 11 adalah pengukuran dengan batas 520 px.
- PP-05 langkah 2: TC-99 diulang pada susunan baru. Kronologi laporan 1 diubah sementara menjadi teks dengan tautan 200 huruf tanpa spasi, dan email pelapornya menjadi 75 karakter. Di 375, 1024, 1280, 1440, dan 1920 px teks terlipat di dalam kartu (375 px: 9 baris, tepi kanan teks 339 px di kartu yang berakhir di 359 px), tidak ada kartu yang terpotong, dan halaman tidak melebar. Database diimpor ulang setelahnya. Skrip 85 dari 85 (tidak ada kasus skrip yang membaca isi data laporan di halaman ini).
- Dashboard setelah langkah C, opsi A, dan rekomendasi 1 sampai 3, diukur di 320, 375, 576, 768, 1024, 1366, 1440, dan 1920 px. Tidak ada teks grafik yang bertabrakan atau keluar dari kartu, dan halaman tidak melebar. Di 320 dan 375 px tampil 8 teks grafik (angka bulan terakhir dan label setiap dua bulan), di 768 px 32, dan di lebar lain 38. Setiap tautan status di kartu ringkasan setinggi 46 px, jadi mudah disentuh. Konsol tanpa galat.
- Skenario dashboard dengan database diubah sementara, lalu diimpor ulang. (1) Semua laporan Baru dan Ditinjau dibuat Valid: kartu menulis "Semua laporan sudah diputuskan.", baris Baru dan Ditinjau tetap tampil dengan angka 0, dan keterangan "Belum final" tidak muncul. TC-32 dan TC-101 sampai TC-103 lulus. (2) Laporan "Pencurian akun" dipindah ke "Lainnya" (Lainnya 50): Lainnya tetap di akhir dan tidak disorot, dan yang disorot adalah Lowongan palsu (23) dan WhatsApp. TC-102 dan TC-103 lulus. Percobaan pertama skenario ini gagal karena satu kerusakan uji kepekaan belum dipulihkan. Setelah file dipulihkan, kasusnya lulus.
- PP-04 putaran 3. Di daftar indikator, ke-77 baris di 8 halaman hanya berisi tombol Edit, dan tidak ada form hapus. Ruang di kanan tombol Edit 16 px, sama dengan padding sel. Halaman Edit indikator yang belum dipakai menampilkan tombol "Hapus indikator", sedangkan yang dipakai 1 laporan menampilkan "Dipakai 1 laporan, jadi tidak bisa dihapus...". Di 390 px tombol turun ke baris sendiri tanpa terpotong.

### Catatan

- **Uji kepekaan PP-03:** TC-101 dan TC-102 juga dijalankan pada `admin/index.php` yang sengaja dirusak (angka Valid per bulan dihitung dari status Ditinjau, dan urutan kategori dibalik): keduanya gagal (85 dari 87). Artinya kedua kasus memang memeriksa angka, bukan hanya keberadaan grafik. Setelah langkah A, kalimat ringkasan juga dirusak dua kali secara terpisah ("naik" dan "turun" ditukar; "masih diproses" dihitung dari Baru saja): TC-101 gagal di keduanya (86 dari 87).
- **Uji kepekaan setelah langkah C sampai rekomendasi 3:** setiap kerusakan dipasang satu per satu, lalu file dipulihkan.
  - Tanda belum final dirusak tiga kali (ambang titik, ambang keterangan, dan teks keterangan): TC-101 gagal (86 dari 87, sebelum TC-103 ada).
  - Kartu ringkasan dirusak di beberapa tempat: Perlu tindakan hanya menghitung Baru, laporan tertua diambil dengan MAX, angka Sudah diputuskan hanya Valid, panjang batang dibagi 116 dan bukan jumlah kelompoknya, serta kelompok Sudah diputuskan diberi status Baru. TC-103 gagal di setiap kerusakan (87 dari 88).
  - Lainnya tidak lagi diletakkan di akhir: TC-102 gagal (87 dari 88).
  - Sorotan dibuat menandai nilai tertinggi termasuk Lainnya: pada data awal kerusakan ini tidak terlihat, karena Lainnya (18) bukan yang tertinggi. Pada skenario Lainnya 50, TC-102 gagal.
- **Uji kepekaan PP-04 putaran 3:** tombol Hapus di halaman Edit dibuat selalu tampil, lalu TC-44 gagal (87 dari 88). Tombol dibuat tidak pernah tampil, lalu TC-45 gagal (87 dari 88).
- **TC-101 bergantung pada tanggal:** data awal berisi laporan Desember 2025 sampai November 2026. Jika skrip dijalankan setelah Desember 2026, dua belas bulan yang digambar ikut bergeser dan bulan terakhir bisa bernilai 0. Kasusnya tetap lulus karena angka pembanding dihitung dari database pada saat itu. TC-103 juga bergantung pada tanggal: umur laporan tertua ("21 hari" pada 2026-12-03) bertambah setiap hari, dan skrip menghitung harapannya dari waktu saat dijalankan.
- **Angka Valid per bulan bisa berubah:** grafik menghitung status terakhir laporan menurut bulan laporan itu masuk, bukan bulan diputuskan. Laporan lama yang baru diputuskan Valid menambah angka di bulan masuknya. Karena itu titik Valid di bulan yang masih punya laporan diproses diberi tanda belum final (sebelum langkah C, kalimat ringkasan menyebut jumlah yang masih diproses).
- Grafik 12 bulan diperiksa di Chromium pada 320, 375, 576, 768, 1024, 1440, dan 1920 px: tidak ada angka atau label grafik yang bertabrakan atau keluar dari kartu, dan halaman tidak melebar. Huruf grafik 13 px di semua lebar. Di 320 dan 375 px tampil 13 teks (angka bulan terakhir, label setiap dua bulan, sumbu), mulai 576 px tampil 41 teks. Konsol tanpa galat.
- **Data contoh fiktif:** kenaikan laporan per bulan di data contoh sengaja dibuat untuk demo grafik, bukan hasil pengamatan.
- Tanpa JavaScript, kotak centang tetap tampil (jika ada indikator "Belum") dengan label umum. Server tetap mengabaikannya untuk status Ditinjau (TC-88).

## 13. Uji setelah perbaikan kolom kode tiket di Lacak (2026-12-03)

Tinjauan QA ketiga, yang dilakukan sebagai pengguna, menemukan masalah di kolom kode tiket halaman Lacak. Kolom itu dibatasi `maxlength="11"`, sama dengan panjang kode (`LP-` dan 8 karakter). Kode yang ditempel dengan spasi di tepi, misalnya saat disalin dari chat atau catatan, lebih dari 11 karakter, sehingga peramban memotongnya sebelum dikirim. Spasi di depan ikut terhitung, jadi karakter terakhir kode yang hilang. Server memang membuang spasi di tepi, tetapi yang diterimanya sudah kode yang tidak lengkap, sehingga pengguna mendapat "Format kode tiket tidak sesuai" padahal kodenya benar. Batas kolom dinaikkan menjadi 20 karakter (`lacak.php`). Pemeriksaan format di server tidak berubah.

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-104 | FR-04 | Melacak dengan kode tiket yang ditempel bersama spasi di tepi | Kode tiket dari TC-02 dengan dua spasi di depan dan satu di belakang (14 karakter), dipotong sepanjang `maxlength` yang dibaca dari halaman Lacak, seperti yang dilakukan peramban | Kode tidak terpotong, laporan ditemukan, dan riwayat "Laporan diterima" tampil tanpa pesan format salah | `maxlength` 20, isian terkirim utuh, laporan ditemukan. Dengan batas lama 11, isian terkirim hanya dua spasi, `LP-`, dan 6 karakter pertama kode, lalu ditolak dengan "Format kode tiket tidak sesuai" | Lulus |

**Hasil:** skrip 89 dari 89 lulus pada data awal, lalu database diimpor ulang (116 laporan, 77 indikator, 38 pelapor, 332 riwayat). **Total 104 tercatat, 1 dicabut, 103 berlaku, 103 lulus.**

### Catatan

- **Uji kepekaan:** isian dipotong 11 karakter, lalu dikirim langsung ke `lacak.php`. Hasilnya "Format kode tiket tidak sesuai". Isian dipotong 20 karakter menampilkan "Riwayat penanganan". Jadi TC-104 gagal jika batas kolom dikembalikan ke 11.
- Skrip tidak menjalankan peramban, jadi pemotongan `maxlength` ditiru di skrip. Yang diperiksa adalah nilai `maxlength` di halaman dan perilaku server terhadap isian sepanjang batas itu.
- Saat bagian ini ditulis, tombol Salin kode tiket di halaman setelah melapor belum dibuat. Tombol itu dibuat kemudian (bagian 16, TC-107).

## 14. Uji setelah perbaikan pencocokan path URL (2026-12-03)

Tinjauan QA ketiga juga menemukan bahwa pencocokan indikator tidak membedakan huruf besar dan kecil pada path URL. Normalisasi sengaja membiarkan path apa adanya, tetapi kolom `indicators.value` memakai collation tabel `utf8mb4_unicode_ci` (`_ci` berarti huruf besar dan kecil dianggap sama). Akibatnya Cek `tautan-pendek.example/XY9K` menghasilkan "Terverifikasi phishing" karena dianggap sama dengan `tautan-pendek.example/xY9k` di data awal, padahal di pemendek tautan keduanya bisa menuju situs berbeda. Laporan dengan `.../XY9K` juga ditautkan ke indikator `xY9k`, dan admin tidak bisa menambah path yang hanya beda huruf karena kunci unik menolaknya.

| Berkas | Perubahan |
|---|---|
| `database/laphish.sql` | Kolom `indicators.value` memakai `COLLATE utf8mb4_bin`, sehingga Cek, Lapor, cek duplikat di form admin, dan kunci unik `(type, value)` mencocokkan persis |
| `admin/indikator.php` | Pencarian daftar indikator memakai `value COLLATE utf8mb4_unicode_ci LIKE ?`, agar admin tetap bisa mencari tanpa memperhatikan huruf besar-kecil |

Database yang sudah berjalan bisa diubah tanpa impor ulang dengan `ALTER TABLE indicators MODIFY value VARCHAR(500) COLLATE utf8mb4_bin NOT NULL;`. Perintah ini tidak gagal karena data ganda, sebab kunci unik lama sudah mencegah nilai yang hanya beda huruf.

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-105 | FR-05, FR-02, FR-10 | Path URL yang hanya beda huruf besar-kecil dianggap alamat berbeda | Data awal (`tautan-pendek.example/xY9k` terverifikasi phishing). Cek `https://tautan-pendek.example/XY9K` dan `.../xY9k`, kirim laporan dengan `.../XY9K`, lalu cari "xy9k" di daftar indikator admin | Cek `XY9K`: "Belum ada data" tanpa peringatan domain (pemendek tautan termasuk layanan bersama). Cek `xY9k`: "Terverifikasi phishing". Laporan membuat 1 indikator baru `tautan-pendek.example/XY9K`. Pencarian admin menemukan keduanya | Sesuai harapan. Pencarian "xy9k" menampilkan `tautan-pendek[.]example/xY9k` dan `tautan-pendek[.]example/XY9K` | Lulus |

**Hasil:** skrip 90 dari 90 lulus pada data awal, lalu database diimpor ulang (116 laporan, 77 indikator, 38 pelapor, 332 riwayat, 181 penghubung; collation kolom `value` `utf8mb4_bin`). **Total 105 tercatat, 1 dicabut, 104 berlaku, 104 lulus.**

### Catatan

- **Uji kepekaan:** dua kerusakan dipasang satu per satu, lalu dipulihkan.
  - Kolom `value` dikembalikan ke `utf8mb4_unicode_ci` lewat `ALTER TABLE`. TC-105 gagal (89 dari 90): Cek `XY9K` menjadi "Terverifikasi phishing", tidak ada indikator baru, dan laporan ditautkan ke `xY9k`. Ini sama dengan bug yang ditemukan.
  - `COLLATE utf8mb4_unicode_ci` dihapus dari pencarian admin. TC-105 gagal (89 dari 90) karena pencarian "xy9k" tidak menemukan apa pun.
- Domain dan email tetap dicocokkan tanpa peduli huruf, karena keduanya dikecilkan saat normalisasi sebelum dicocokkan. TC-20 (domain ditulis dengan huruf besar dan `www.`) tetap lulus.
- `utf8mb4_bin` juga membedakan huruf beraksen dan spasi di akhir. Untuk nilai yang sudah dinormalisasi, perilaku ini sesuai, karena dua alamat itu memang berbeda.

## 15. Uji setelah pengingat laporan Tidak valid berindikator Phishing (2026-12-03)

Tinjauan QA ketiga menemukan celah di pengingat detail laporan. Pengingat hanya muncul untuk indikator yang masih "Belum". Jika laporan Valid yang indikatornya sudah ditandai Phishing dibalik menjadi Tidak valid, indikator itu tetap Phishing tanpa pengingat, sehingga Cek terus menampilkan "Terverifikasi phishing". Di data awal tidak ada pasangan seperti ini (semua laporan Tidak valid berindikator Bukan phishing).

| Berkas | Perubahan |
|---|---|
| `admin/laporan_detail.php` | Pengingat kedua untuk laporan Tidak valid yang masih punya indikator Phishing. Isinya jumlah indikator itu, akibatnya di Cek, dan jumlah yang juga dipakai laporan lain berstatus Valid (kalimat ini hanya muncul jika jumlahnya lebih dari 0). Indikator tidak diubah otomatis, karena bisa menjadi bukti laporan lain. Kotak centang tetap hanya untuk indikator "Belum" |

Kebalikannya (laporan Valid dengan indikator Bukan phishing) sengaja tidak diberi pengingat, karena bisa wajar: laporan phishing kadang mencantumkan alamat resmi kampus sebagai pembanding.

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-106 | FR-09, FR-10 | Laporan Valid dibalik ke Tidak valid, indikatornya sudah Phishing | Laporan A dengan `bb-uji-106a.example/x` dan `bb-uji-106b.example/y`, diberi Valid dengan kotak centang (keduanya Phishing). Laporan B (Valid) memakai `106a`. Laporan C (tetap Baru) memakai `106b`. A diubah menjadi Tidak valid, lalu `106b` dan `106a` diubah menjadi Bukan phishing satu per satu | Setelah dibalik: pengingat "2 indikatornya masih Phishing", "1 di antaranya juga dipakai laporan lain yang berstatus Valid" (C tidak dihitung karena Baru), indikator tidak berubah, dan Cek `106b` tetap Terverifikasi phishing. Setelah `106b` diubah: 1 dan 1. Setelah `106a` diubah: pengingat hilang. Detail laporan B tanpa pengingat ini | Sesuai harapan: `{"balik":[2,1],"b aman":[1,1],"a aman":[0,0],"laporan valid lain":0}` | Lulus |

**Hasil:** skrip 91 dari 91 lulus pada data awal, lalu database diimpor ulang. **Total 106 tercatat, 1 dicabut, 105 berlaku, 105 lulus.**

### Catatan

- **Uji kepekaan:** dua kerusakan dipasang satu per satu, lalu dipulihkan.
  - Pengingat tidak pernah ditampilkan: TC-106 gagal (90 dari 91), semua langkah bernilai 0.
  - Syarat `status = 'valid'` dibuang dari hitungan laporan lain: TC-106 gagal (90 dari 91), karena laporan C yang masih Baru ikut dihitung (`"balik":[2,2]`).
- **Pemeriksaan di Chromium:** laporan LP-23DUUMDZ (Valid, 2 indikator Phishing, 1 dipakai laporan Valid lain) dibuat Tidak valid sementara lewat database. Pengingat menampilkan "2 indikatornya masih Phishing" dan "1 di antaranya juga dipakai laporan lain yang berstatus Valid". Di lebar 498 px halaman tidak melebar, dan konsol tanpa galat. Database diimpor ulang setelahnya.

## 16. Uji setelah tombol Salin kode tiket (2026-12-03)

Tinjauan QA ketiga mencatat bahwa halaman Laporan terkirim meminta pengguna "Salin atau screenshot", tetapi tidak menyediakan tombol salin. Kode tiket ditampilkan dengan jarak antarhuruf lebar, dan di ponsel memilih teksnya secara manual cukup merepotkan. Kode yang hilang tidak bisa dipulihkan.

| Berkas | Perubahan |
|---|---|
| `terkirim.php` | Tombol "Salin kode" di samping kode tiket dan wadah status (`role="status"`) untuk pembaca layar. Tombol diberi atribut `hidden`, jadi tanpa JavaScript tidak tampil dan kode disalin manual seperti sebelumnya |
| `assets/js/app.js` | Tombol dimunculkan, lalu saat diklik menyalin isi teks kode (tanpa jarak antarhuruf dari CSS). `navigator.clipboard` dipakai jika halaman aman (HTTPS atau localhost). Di HTTP biasa dipakai cara lama (`execCommand('copy')`). Jika keduanya gagal, kode dipilih otomatis dan pengguna diminta menekan Ctrl+C. Setelah berhasil, tombol bertuliskan "Tersalin" selama 2 detik |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-107 | FR-03, NFR-08 | Tombol Salin di halaman kode tiket | Laporan baru `bb-uji-107.example/a`. Skrip memeriksa markup; klik diuji di Chromium pada laporan uji `LP-BB45HC6U` | Tanpa JavaScript tombol tersembunyi dan menunjuk ke elemen berisi kode tiket persis. Saat diklik, teks yang disalin sama dengan kode tiket di ketiga jalur (clipboard, cara lama, gagal) | Skrip: tombol `type="button"` dengan `hidden`, sumber berisi kode tiket laporan itu, wadah status ada. Chromium: clipboard dan cara lama menerima `LP-BB45HC6U`, tombol menjadi "Tersalin", status "Kode tiket sudah disalin.", textarea sementara dihapus. Jalur gagal memilih `LP-BB45HC6U` dan menampilkan petunjuk Ctrl+C | Lulus |

**Hasil:** skrip 92 dari 92 lulus pada data awal, lalu database diimpor ulang. **Total 107 tercatat, 1 dicabut, 106 berlaku, 106 lulus.**

### Catatan

- **Bagian skrip hanya memeriksa markup.** Skrip tidak menjalankan peramban, jadi klik tombol diuji manual di Chromium. Isi clipboard tidak bisa dibaca dari halaman (izin ditolak), sehingga teks yang dikirim ke `navigator.clipboard.writeText` dan ke `execCommand` disadap lewat konsol. Jalur cara lama diuji dengan `navigator.clipboard` dibuat kosong, seperti di HTTP biasa. Jalur gagal diuji dengan `execCommand` dibuat mengembalikan `false`.
- **Uji kepekaan:** atribut `hidden` dihapus, lalu TC-107 gagal (91 dari 92). Tombol diarahkan ke elemen status, bukan ke kode tiket, lalu TC-107 gagal (91 dari 92).
- Di Chromium, `.btn` dengan atribut `hidden` bernilai `display: none` (aturan `[hidden]` Bootstrap), jadi tombol benar-benar tersembunyi tanpa JavaScript. Di lebar 498 px halaman tidak melebar, dan konsol tanpa galat.
- `execCommand('copy')` sudah usang, tetapi masih didukung peramban utama dan hanya dipakai jika `navigator.clipboard` tidak tersedia.

## 17. Uji setelah teks asli pelapor ditampilkan di detail laporan (2026-12-03)

Tinjauan QA ketiga menemukan bahwa `report_indicators.raw_value` (teks asli yang diketik pelapor) disimpan dan ikut diambil kueri detail laporan, tetapi tidak pernah ditampilkan. Akibatnya admin tidak melihat bentuk tautan yang menipu, misalnya `https://sso.kampus.ac.id@situs-palsu.example/masuk` hanya tampil sebagai `situs-palsu[.]example/masuk`. Di data awal, 169 dari 181 pasangan punya teks asli yang berbeda dari nilai tersimpan, tetapi semuanya hanya beda kosmetik (`https://`, `www.`, garis miring akhir, huruf besar, pemisah nomor). Karena itu teks asli hanya ditampilkan jika memuat informasi yang hilang saat dinormalisasi.

| Berkas | Perubahan |
|---|---|
| `includes/helpers.php` | Fungsi `teks_asli_bermakna()`. Perbedaan kosmetik tidak dihitung: URL (huruf besar-kecil, `http(s)://`, `www.`, `/` atau `?` di akhir, bentuk defanged), email (huruf besar-kecil, defanged), nomor (spasi, `+`, `-`, tanda kurung, titik). Bagian sebelum `@`, parameter pelacak, `#bagian`, huruf non-Latin, dan teks tambahan di kolom nomor tetap dihitung |
| `admin/laporan_detail.php` | Baris kecil "Ditulis pelapor: ..." di bawah nilai indikator, hanya jika fungsi di atas bernilai benar. Teksnya di-refang dulu, lalu di-defang, agar bentuk `[.]` dari pelapor tidak menjadi `[[.]]`, dan tetap tidak bisa diklik |
| `assets/css/app.css` | Label "Ditulis pelapor:" memakai huruf biasa; teks aslinya monospace seperti nilai di atasnya |

Halaman Lacak publik tidak diubah dan tetap menampilkan nilai yang sudah dinormalisasi.

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-108 | FR-08, NFR-03 | Teks asli pelapor di detail laporan admin | Satu laporan dengan tiga URL: (a) `https://sso.kampus.ac.id@bb-uji-108a.example/masuk?utm_source=wa`, (b) `HTTPS://WWW.BB-Uji-108b.example/a/`, (c) `hxxps://sso[.]kampus[.]ac[.]id@bb-uji-108c[.]example/x` | Baris "Ditulis pelapor" muncul untuk a dan c (2 baris), tidak untuk b. Teks tampil defanged, tanpa `[[.]]` | 2 baris. a: `hxxps://sso[.]kampus[.]ac[.]id@bb-uji-108a[.]example/masuk?utm_source=wa`. c: `hxxps://sso[.]kampus[.]ac[.]id@bb-uji-108c[.]example/x`. b tidak tampil, dan tidak ada `[[.]]` | Lulus |

**Hasil:** skrip 93 dari 93 lulus pada data awal, lalu database diimpor ulang. **Total 108 tercatat, 1 dicabut, 107 berlaku, 107 lulus.**

### Catatan

- **Uji kepekaan:** tiga kerusakan dipasang satu per satu, lalu dipulihkan. Semuanya membuat TC-108 gagal (92 dari 93).
  - Teks asli ditampilkan setiap kali berbeda dari nilai tersimpan (pilihan A yang tidak dipilih): b ikut tampil, 3 baris.
  - Teks asli di-defang tanpa refang: c tampil dengan `[[.]]`.
  - Teks asli tidak pernah ditampilkan: 0 baris.
- **Aturan kosmetik** juga diperiksa langsung dengan 11 contoh (huruf besar dan `www.`, defanged, `@`, `utm_source`, `#bagian`, `?` di akhir, huruf Kiril, email defanged, nomor dengan tanda kurung dan titik, nomor dengan teks tambahan): semuanya sesuai. Pada data awal, 0 dari 181 pasangan menampilkan teks asli, jadi tampilan data demo tidak berubah.
- **Pemeriksaan di Chromium:** teks asli salah satu indikator laporan LP-GK3JGUC3 diubah sementara menjadi alamat 114 karakter dengan `@` dan dua parameter `utm_`. Di 1280 px dan 375 px teks terlipat di dalam kartu (di 375 px berakhir di 342 px, kartu di 359 px), halaman tidak melebar, label memakai huruf biasa, tidak ada tautan di tabel indikator, dan konsol tanpa galat. Database diimpor ulang setelahnya.

## 18. Uji setelah kolom yang salah di form Lapor ditandai (2026-12-03)

Tinjauan QA ketiga menemukan bahwa form Lapor hanya menampilkan daftar pesan galat di atas form. Kolomnya sendiri tidak ditandai, padahal Cek, Lacak, form kategori, dan form kanal sudah memakai penanda `is-invalid` dari Bootstrap. Di form sepanjang ini pengguna harus mencari sendiri kolom yang salah. Saat kodenya diperiksa, ditemukan juga nomor indikator yang salah di pesan: nomor dihitung setelah baris kosong dibuang, jadi jika baris 1 kosong dan baris 2 salah, pesannya "Indikator 1: Format URL tidak dikenali".

| Berkas | Perubahan |
|---|---|
| `lapor.php` | Galat disimpan per nama kolom. Kolom yang salah diberi `is-invalid`, `aria-invalid="true"`, dan `aria-describedby` yang menunjuk ke pesan di bawah kolom itu, agar pembaca layar ikut membacakan pesannya. Daftar ringkasan di atas form tetap ada. Indeks asli baris indikator dipertahankan, jadi galat ditempel ke baris yang benar dan nomornya mengikuti urutan baris di form. "Isi minimal 1 indikator" ditempel ke baris pertama. "Maksimal 5 indikator" hanya ada di ringkasan karena tidak menunjuk satu baris. Baris indikator disejajarkan di atas (`align-items-start`) agar tombol hapus tidak turun ke tengah saat ada pesan |
| `assets/js/app.js` | Tombol "Tambah indikator" menyalin baris pertama. Tanda merah, atribut aria, dan pesan galat dibuang dari salinan, agar baris baru tidak ikut merah dan tidak ada `id` ganda |
| `assets/css/app.css` | Pesan galat di baris indikator boleh dipatah di mana saja (`overflow-wrap: anywhere`). Tanpa ini, contoh URL panjang di pesan membuat kolom nilai melebar di layar 375 px lalu turun ke baris sendiri, terpisah dari pilihan jenisnya |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-109 | FR-02, NFR-07, NFR-08 | Kolom yang salah di form Lapor ditandai dan nomor indikator mengikuti baris | Kanal kosong, baris indikator 1 kosong, baris 2 `bukan url sama sekali`, isian lain benar | Tepat dua kolom ditandai: select kanal dengan pesan "Pilih kanal." dan input baris 2 dengan pesan "Indikator 2: ...". Input baris 1 tidak ditandai, tidak ada "Indikator 1:", dan laporan tidak tersimpan | Dua kolom ditandai, `channel_id` dan input baris 2, keduanya `aria-invalid="true"` dengan pesan yang ditunjuk `aria-describedby`. Pesan baris 2 "Indikator 2: Format URL tidak dikenali...". Jumlah laporan tetap | Lulus |

**Hasil:** skrip 94 dari 94 lulus pada data awal, lalu database diimpor ulang. **Total 109 tercatat, 1 dicabut, 108 berlaku, 108 lulus.**

### Catatan

- **Uji kepekaan:** dua kerusakan dipasang satu per satu, lalu dipulihkan. Keduanya membuat TC-109 gagal (93 dari 94).
  - `lapor.php` versi sebelum perbaikan: tidak ada kolom yang ditandai.
  - Hanya penomoran yang dikembalikan ke cara lama (`array_values`): yang ditandai baris 1, dan pesannya "Indikator 1".
- **Pemeriksaan di Chromium (1200 px dan 375 px):** select kanal dan input baris 2 bergaris merah dengan pesan di bawahnya. Lalu baris 1 dibuat salah dan "Tambah indikator" diklik: baris baru tanpa tanda merah dan tanpa pesan, dan `galat_ind_0` hanya ada satu. Di 375 px, sebelum aturan CSS ditambah, input baris 1 turun ke bawah pilihan jenis. Setelahnya pilihan jenis dan input sejajar, dan halaman tidak melebar (375 px). Tidak ada laporan yang tersimpan dari uji ini.
- **Tanda tidak hilang saat kolom diperbaiki:** tanda merah tetap ada sampai form dikirim ulang. Tanda yang hilang saat kolom diketik ulang, tautan dari ringkasan ke kolom, dan fokus otomatis ke kolom salah pertama sengaja tidak dibuat agar JavaScript tetap ringkas.
- **TC-07 tetap lulus:** pesan "Indikator 1:" tetap muncul jika yang salah memang baris 1.

## 19. Uji setelah data pelapor ikut dihapus bersama laporan terakhirnya (2026-12-04)

Tinjauan QA ketiga menemukan bahwa menghapus laporan hanya menghapus laporan, penghubung, dan riwayatnya. Baris `reporters` (nama dan email) tetap tersimpan walaupun orang itu tidak punya laporan lain, sehingga data pribadi menumpuk tanpa bisa dilihat atau dipakai dari antarmuka. Satu pelapor bisa punya beberapa laporan karena email yang sama dipakai ulang (aturan 3 di `02a_desain_database.md`), jadi baris pelapor tidak boleh dihapus begitu saja.

| Berkas | Perubahan |
|---|---|
| `admin/laporan_detail.php` | Hapus laporan dijalankan dalam satu transaksi: laporan dihapus, lalu baris pelapornya dihapus hanya jika tidak ada laporan lain yang memakainya (`DELETE FROM reporters WHERE reporter_id = ? AND NOT EXISTS (SELECT 1 FROM reports WHERE reporter_id = ?)`). Laporan anonim melewati langkah ini. Pesan sukses menyebut "dan data pelapornya" hanya jika baris pelapor benar-benar terhapus. Teks dialog konfirmasi Hapus ikut menyebut aturan ini |
| `tests/uji_blackbox.php` | TC-110. Zona waktu skrip disamakan dengan aplikasi (Asia/Jakarta), lihat catatan |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-110 | FR-08, NFR-09 | Data pelapor ikut dihapus bersama laporan terakhirnya | Dua laporan baru dengan email `bb-uji-110@kampus.example` (satu baris pelapor). Laporan pertama dihapus, lalu laporan kedua | Hapus pertama: baris pelapor tetap ada, laporan kedua masih terhubung ke pelapor itu (bukan anonim), dan pesan sukses tidak menyebut data pelapor. Hapus kedua: baris pelapor hilang dan pesan menyebut "dan data pelapornya" | Sesuai harapan pada kedua tahap | Lulus |

**Hasil:** skrip 95 dari 95 lulus pada data awal, lalu database diimpor ulang (116 laporan, 77 indikator, 38 pelapor). **Total 110 tercatat, 1 dicabut, 109 berlaku, 109 lulus.**

### Catatan

- **Uji kepekaan:** dua kerusakan dipasang satu per satu, lalu dipulihkan. Keduanya membuat TC-110 gagal (94 dari 95).
  - Langkah hapus pelapor dibuang: tahap kedua gagal, baris pelapor tetap ada.
  - Pelapor dihapus tanpa memeriksa laporan lain: tahap pertama gagal. Laporan kedua diam-diam menjadi anonim karena `ON DELETE SET NULL`, karena itu TC-110 memeriksa `reporter_id` laporan kedua, bukan hanya jumlah pelapor.
- **TC-37 tetap lulus:** laporan anonim dihapus seperti sebelumnya.
- **Data awal:** tidak ada pelapor tanpa laporan (0 baris), jadi tidak perlu pembersihan data lama.
- **Tidak memakai trigger database.** Trigger `AFTER DELETE` pada `reports` juga akan menangkap penghapusan lewat phpMyAdmin, tetapi menghapus `reporters` dari trigger itu memicu `SET NULL` kembali ke `reports` dan lebih sulit diuji. Aturan ini hanya berlaku untuk hapus lewat panel admin.
- **Zona waktu skrip uji:** saat skrip pertama dijalankan pukul 00.10 WIB, TC-05 dan TC-08 gagal. PHP CLI memakai zona Europe/Berlin dari php.ini, jadi "besok" di TC-05 masih "hari ini" bagi aplikasi (Asia/Jakarta) dan laporan bertanggal itu diterima. Jumlah laporan yang bertambah membuat TC-08 ikut gagal. Ini kesalahan skrip uji, bukan aplikasi, dan hanya muncul antara pukul 00.00 dan 06.00 WIB. Skrip kini memanggil `date_default_timezone_set('Asia/Jakarta')`, lalu 95 dari 95 lulus.

## 20. Uji setelah id berbentuk array ditolak (2026-12-04)

Tinjauan QA ketiga menemukan bahwa nomor id dari form dan URL dibaca dengan `(int)`. Di PHP, `(int)` pada array menghasilkan 1 jika array berisi, sehingga form yang diubah sendiri (DevTools) dengan `channel_id[]=6` menyimpan laporan dengan kanal id 1 (Email). Pola yang sama ada di 13 tempat. Yang berakibat nyata: ubah kategori dan kanal laporan (data salah), hapus indikator, kategori, dan kanal (yang diproses data id 1; data yang masih dipakai tetap dilindungi RESTRICT), dan verifikasi cepat indikator (bisa mengenai indikator id 1 jika milik laporan itu). Sisanya (`?id=` di halaman form dan detail, filter kategori, nomor halaman) hanya membuka data atau halaman pertama. Semuanya hanya bisa dipicu admin yang sudah masuk dan mengubah form sendiri. TC-96 dan TC-97 sudah menangani teks berbentuk array lewat `teks_input()`, tetapi belum id.

| Berkas | Perubahan |
|---|---|
| `includes/helpers.php` | Fungsi baru `id_input()`: angka hanya diterima jika nilainya teks berisi angka saja (1 sampai 9 digit). Array, `6abc`, `1e3`, angka negatif, dan kosong menjadi 0. Nomor halaman di `halaman_sekarang()` ikut memakainya |
| `admin/laporan_edit.php`, `admin/laporan_detail.php`, `admin/laporan.php`, `admin/indikator.php`, `admin/indikator_form.php`, `admin/kategori.php`, `admin/kategori_form.php`, `admin/kanal.php`, `admin/kanal_form.php` | `(int) ($_POST[...] ?? 0)` dan `(int) ($_GET[...] ?? 0)` diganti `id_input()`. Nilai 0 sudah ditangani di setiap tempat ("Pilih kanal.", "tidak ditemukan", "Verifikasi tidak valid.") |
| `tests/uji_blackbox.php` | TC-111 |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-111 | FR-08, FR-10, FR-11, NFR-07 | Id berbentuk array ditolak, tidak dibaca sebagai id 1 | (1) Ubah laporan pertama yang kanalnya bukan Email dengan `channel_id[]=6`. (2) Hapus kategori dengan `id[]=<id Pencurian akun>`. (3) Verifikasi cepat dengan `indicator_id[]=1` di laporan yang memuat indikator 1 | (1) Ditolak dengan "Pilih kanal.", kanal laporan tidak berubah. (2) "Kategori tidak ditemukan.", bukan "masih dipakai", jumlah kategori tetap. (3) "Verifikasi tidak valid.", status indikator 1 tidak berubah | Sesuai harapan pada ketiga bagian | Lulus |

**Hasil:** skrip 96 dari 96 lulus pada data awal, lalu database diimpor ulang. **Total 111 tercatat, 1 dicabut, 110 berlaku, 110 lulus.**

### Catatan

- **Uji kepekaan:** tiga berkas dikembalikan ke versi sebelum perbaikan satu per satu, lalu dipulihkan. Masing-masing membuat TC-111 gagal di bagiannya sendiri (95 dari 96): `laporan_edit.php` (kanal tersimpan sebagai Email), `kategori.php` (pesan "masih dipakai" untuk kategori 1), dan `laporan_detail.php` (indikator 1 ikut diverifikasi).
- **TC-61 tetap lulus:** `halaman=0`, `-3`, dan `abc` tetap membuka halaman 1.
- **`lapor.php` tidak diubah:** kanal dan kategori di sana sudah dibaca dengan `teks_input()`, jadi array sudah menjadi teks kosong dan ditolak sebelum dibandingkan.

## 21. Uji setelah galat form kategori ditaruh di bawah kolomnya (2026-12-04)

Tinjauan QA ketiga menemukan bahwa form kategori menggabungkan semua pesan galat di bawah kolom Nama, dan kolom Nama selalu ditandai merah. Galat deskripsi terlalu panjang dan galat sistem (database) ikut ditaruh di sana, sehingga yang ditunjuk salah adalah kolom yang benar. Form kanal punya pola yang sama untuk galat sistem. Dampaknya kecil: galat deskripsi hanya muncul lewat form yang diubah (kolom deskripsi punya `maxlength="500"`), dan galat sistem hanya muncul saat database bermasalah.

| Berkas | Perubahan |
|---|---|
| `admin/kategori_form.php` | Galat disimpan per kolom (`name`, `description`, `sistem`), sama seperti form Lapor (bagian 18). Galat Nama tetap di bawah Nama, galat Deskripsi di bawah Deskripsi, dan kolom yang salah diberi `is-invalid`, `aria-invalid="true"`, serta `aria-describedby` yang menunjuk pesannya. Galat sistem tampil sebagai kotak di atas form tanpa menandai kolom |
| `admin/kanal_form.php` | Galat sistem dipindah ke kotak di atas form. Galat Nama tetap di bawah Nama dan kini dihubungkan lewat `aria-describedby` |
| `tests/uji_blackbox.php` | TC-112 |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-112 | FR-11, NFR-07, NFR-08 | Galat form kategori tampil di bawah kolom yang salah | (1) Nama `BB Kategori 112`, deskripsi 501 karakter. (2) Nama kosong, deskripsi 501 karakter. Dikirim lewat skrip, karena kolom deskripsi punya `maxlength="500"` | (1) Hanya Deskripsi ditandai, dengan pesan "Deskripsi terlalu panjang (maksimal 500 karakter)." di bawahnya. (2) Nama dan Deskripsi ditandai, masing-masing dengan pesannya sendiri. Keduanya `aria-invalid="true"` dengan pesan yang ditunjuk `aria-describedby`. Kategori tidak tersimpan | Sesuai harapan pada kedua kiriman | Lulus |

**Hasil:** skrip 97 dari 97 lulus pada data awal, lalu database diimpor ulang. **Total 112 tercatat, 1 dicabut, 111 berlaku, 111 lulus.**

### Catatan

- **Uji kepekaan:** dengan `kategori_form.php` versi sebelum perbaikan, TC-112 gagal (96 dari 97): pada kedua kiriman yang ditandai hanya kolom Nama, tanpa pesan yang terhubung.
- **Galat sistem diperiksa sekali, bukan lewat TC:** galat database tidak bisa dipicu lewat HTTP tanpa merusak database. Di kedua form ditaruh `throw new PDOException(...)` sementara sebelum kueri simpan, lalu form dikirim sebagai admin. Hasilnya: kotak "... gagal disimpan karena gangguan sistem." tampil di atas form dan tidak ada kolom yang ditandai (`is-invalid` 0 kali). Kedua berkas lalu dipulihkan (diperiksa dengan `cmp`), dan tidak ada data uji yang tersimpan.
- **TC-46 sampai TC-51 dan TC-97 tetap lulus:** pesan "Nama kategori sudah ada." dan galat nama kanal tetap di bawah kolom Nama.
- **Layanan XAMPP sempat mati:** saat skrip pertama akan dijalankan, Apache dan MariaDB tidak berjalan (XAMPP tertutup). Keduanya dinyalakan lagi lewat XAMPP Control Panel, lalu skrip dijalankan dari awal.

## 22. Uji setelah kasus tepi normalisasi diperbaiki (2026-12-04)

Tinjauan QA ketiga menemukan empat bentuk masukan yang tidak dinormalisasi:

| Masukan | Sebelum perbaikan | Akibat |
|---|---|---|
| `https://contoh.example:443/login`, `http://contoh.example:80/login` | Tersimpan dengan port (`contoh.example:443/login`) | Menjadi indikator berbeda dari `contoh.example/login`, padahal alamatnya sama. Cek tidak menemukan indikator yang sudah terverifikasi |
| `https://contoh.example./login` (titik di akhir domain) | Ditolak, "Format URL tidak dikenali" | Alamat yang dibuka peramban dengan normal tidak bisa dicek atau dilaporkan |
| `user[at]contoh[.]example`, `user(at)contoh.example` | Ditolak, "Format email tidak valid" | Bentuk penyamaran email yang umum di peringatan phishing tidak bisa dicek |
| `mailto:user@contoh.example`, `user@contoh.example.` | Ditolak | Tautan email yang disalin tidak bisa dicek |

| Berkas | Perubahan |
|---|---|
| `includes/helpers.php` | Fungsi baru `pisah_port()`: memisahkan nama domain dan port, membuang titik di akhir domain, dan membuang port `:80` dan `:443`. Keduanya dibuang tanpa melihat `http`/`https`, karena awalan itu memang sudah dibuang saat normalisasi. Port lain (misalnya `:8080`) tetap disimpan. Untuk email, `mailto:` beserta `?subject=...` dibuang, `[at]` dan `(at)` (dengan atau tanpa spasi, huruf besar atau kecil) menjadi `@`, dan titik di akhir dibuang. `teks_asli_bermakna()` menganggap semua perbedaan ini kosmetik, jadi tidak muncul sebagai "Ditulis pelapor" |
| `tests/uji_blackbox.php` | TC-113 |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-113 | FR-02, FR-05, NFR-07 | Port bawaan, titik di akhir domain, `[at]`, dan `mailto:` dinormalisasi | Cek `https://tautan-pendek.example:443/xY9k`, `http://tautan-pendek.example:80/xY9k`, dan `tautan-pendek.example./xY9k` (data awal: `tautan-pendek.example/xY9k` terverifikasi phishing). Lapor dengan email `user[at]bb-uji-113[.]example`, email `mailto:User@bb-uji-113.example.?subject=hadiah`, dan URL `https://bb-uji-113.example:8080/a` | Ketiga Cek: "Terverifikasi phishing". Laporan menyimpan 2 indikator: `user@bb-uji-113.example` (kedua email menjadi satu) dan `bb-uji-113.example:8080/a` (port lain tetap). Detail laporan tidak menampilkan "Ditulis pelapor" karena perbedaannya kosmetik | Sesuai harapan | Lulus |

**Hasil:** skrip 98 dari 98 lulus pada data awal, lalu database diimpor ulang. **Total 113 tercatat, 1 dicabut, 112 berlaku, 112 lulus.**

### Catatan

- **Uji kepekaan:** dua kerusakan dipasang satu per satu, lalu dipulihkan. Keduanya membuat TC-113 gagal (97 dari 98).
  - `helpers.php` versi sebelum perbaikan: Cek dengan `:443` dan `:80` memberi "Belum ada data", Cek dengan titik di akhir ditolak, dan laporannya ditolak.
  - Hanya aturan teks asli email yang dikembalikan ke cara lama: "Ditulis pelapor" muncul untuk `user[at]...`.
- **Data awal tidak berubah:** tidak ada indikator dengan port, titik di akhir domain, atau `mailto:`, dan tidak ada teks asli dengan `[at]`, `(at)`, `mailto:`, `:80`, atau `:443`.
- **Efek samping:** domain berhuruf non-Latin yang ditulis dengan port (misalnya `kаmpus.example:443`) sebelumnya ditolak, karena port ikut diubah ke punycode dan gagal. Kini port dipisah lebih dulu, jadi alamat itu diterima sebagai `xn--kmpus-4ve.example`.
- **Alat bedah alamat di beranda tidak diubah:** `assets/js/bedah_alamat.js` hanya menampilkan potongan alamat dan sudah menampilkan port sebagai bagian terpisah. Alamat dengan titik di akhir domain masih ditolak di sana.
- **TC-21 sampai TC-25, TC-80, dan TC-108 tetap lulus.**

## 23. Uji setelah garis miring terbalik di alamat diperbaiki (2026-12-04)

Tinjauan QA keempat menemukan bahwa peramban membaca garis miring terbalik (`\`) di alamat sebagai `/`, sedangkan aplikasi tidak. Akibatnya, bagian setelah `\@` dianggap aplikasi sebagai pemilik situs, padahal bagi peramban bagian itu hanya jalur.

| Masukan | Dibuka peramban (Chromium, `new URL()`) | Sebelum perbaikan | Akibat |
|---|---|---|---|
| `https://situs-jahat.example\@karier-resmi-kampus.example/lowongan` | `situs-jahat.example`, jalur `/@karier-resmi-kampus.example/lowongan` | Cek: "Sudah diperiksa, tidak terbukti phishing", pemilik situs `karier-resmi-kampus.example` (data awal: bukan phishing) | Tautan ke situs lain tampak aman. Bedah alamat di beranda memberi label "sebelum @: diabaikan" pada situs tujuan yang sebenarnya |
| `https://evil.example\@kampus.ac.id/login` | `evil.example` | Pemilik situs `kampus.ac.id` | Laporan berisi tautan seperti ini tersimpan atas nama situs kampus, sehingga situs kampus bisa ikut ditandai phishing |

Seberapa sering bentuk ini ditemui belum diketahui. "Salin alamat tautan" di peramban biasanya sudah mengubah `\` menjadi `/`; risikonya ada pada teks yang disalin dari isi SMS, chat, atau email.

| Berkas | Perubahan |
|---|---|
| `includes/helpers.php` | Fungsi baru `garis_miring_url()`: `\` sebelum `?` atau `#` pertama diubah menjadi `/`, dipanggil di `normalize_indicator()` sebelum `http://`/`https://` dibuang. `\` di dalam `?parameter` dibiarkan, sama seperti peramban. Cek, simpan laporan, dan peringatan per domain ikut benar karena memakai fungsi yang sama. `teks_asli_bermakna()` sengaja tidak diubah: teks asli yang memuat `\` tetap tampil ke admin sebagai "Ditulis pelapor", karena tanda itu dipakai untuk menyamarkan situs tujuan |
| `assets/js/bedah_alamat.js` | Aturan yang sama di `parse()` |
| `tests/uji_blackbox.php` | TC-114. Komentar di awal skrip juga dilengkapi: TC-81 masuk daftar kasus yang butuh peramban |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-114 | FR-02, FR-05, NFR-07 | Garis miring terbalik di alamat dibaca seperti peramban | Cek `https://situs-jahat.example\@karier-resmi-kampus.example/lowongan`, `https://portal-mahasiswa-update.example\@portal-akademik.example/info`, dan `https:\\tautan-pendek.example\xY9k`. Lapor dengan URL `https://bb-uji-114.example\@kampus.ac.id/login` dan `https://bb-uji-114.example/a?next=c:\x`. Di Chromium, lima alamat diketik di bedah alamat beranda dan dibandingkan dengan `new URL()` | Cek pertama: "Belum ada data", pemilik situs `situs-jahat[.]example`. Cek kedua: "Belum ada data" dengan peringatan per domain. Cek ketiga: "Terverifikasi phishing". Laporan menyimpan `bb-uji-114.example/@kampus.ac.id/login` dan `bb-uji-114.example/a?next=c:\x`; detail laporan menampilkan satu "Ditulis pelapor" (alamat dengan `\@`). Bedah alamat menampilkan domain yang sama dengan host dari `new URL()` | Sesuai harapan | Lulus |

**Hasil:** skrip 99 dari 99 lulus pada data awal, lalu database diimpor ulang. **Total 114 tercatat, 1 dicabut, 113 berlaku, 113 lulus.**

### Catatan

- **Uji kepekaan:** `helpers.php` versi sebelum perbaikan dipasang sementara, lalu skrip dijalankan. TC-114 gagal (98 dari 99), kemudian berkas dikembalikan dan database diimpor ulang.
- **Bedah alamat di beranda (Chromium):** untuk `https://situs-jahat.example\@karier-resmi-kampus.example/lowongan`, `https:\\evil.example\login`, `https://situs.example/a?next=c:\x\y`, `https://kampus.ac.id@evil.example/`, dan contoh bawaan beranda, domain pemilik yang ditampilkan sama dengan host dari `new URL()`. Label "sebelum @: diabaikan" hanya muncul untuk `@` yang memang menjadi bagian nama pengguna.
- **Data awal tidak berubah:** tidak ada indikator atau teks asli yang memuat `\`.

## 24. Uji setelah enam temuan tinjauan QA keempat diperbaiki (2026-12-04)

Tinjauan QA keempat juga menemukan enam kekurangan lain. Semuanya diperbaiki dalam dua putaran (temuan 1 sampai 3, lalu 4 sampai 6), masing-masing dengan kasus uji di skrip.

| No | Temuan | Akibat |
|---|---|---|
| 1 | Peramban mengirim baris baru dari `<textarea>` sebagai `\r\n` (2 karakter), sedangkan `maxlength` di peramban menghitungnya 1 karakter. Server menghitung 2 | Kronologi 3.000 karakter yang lolos di peramban ditolak server. Hal yang sama terjadi pada catatan status (1.000) dan deskripsi kategori (500). Isian pelapor yang tampak sah tidak bisa dikirim |
| 2 | Verifikasi cepat di detail laporan selalu mengisi `verified_at = NOW()`, juga jika status yang dipilih sama | Memilih "Phishing" lagi untuk indikator yang sudah Phishing mengganti waktu dan admin pencatat verifikasi. Form indikator sudah benar sejak awal |
| 3 | Pencarian di daftar indikator admin hanya mencocokkan teks kata kunci apa adanya | Nilai yang disalin dari tampilan aplikasi sendiri (`hxxps://...[.]example`), alamat dengan `https://`, dan nomor `0812-0000-1111` tidak menemukan apa-apa, padahal datanya ada |
| 4 | Form Edit indikator, kategori, dan kanal membaca `?id=abc` sebagai "tidak ada id" | Halaman membuka mode Tambah. Admin yang membuka tautan rusak mengira sedang mengedit, padahal Simpan menambah data baru |
| 5 | Tanggal kejadian hanya dibatasi tidak boleh di masa depan | Tanggal salah ketik seperti 1900-01-01 diterima |
| 6 | Email dengan `[at]`/`(at)` diterima, tetapi `[dot]`/`(dot)` ditolak | Penyamaran titik yang sama umumnya dengan penyamaran `@` di peringatan phishing tidak bisa dicek atau dilaporkan |

| Berkas | Perubahan |
|---|---|
| `includes/helpers.php` | `teks_input()` menyeragamkan baris baru menjadi `\n`, jadi panjang teks sama dengan hitungan peramban (temuan 1). Fungsi baru `varian_cari_indikator()`: bentuk normalisasi kata kunci untuk tiap jenis indikator. Bentuk nomor hanya dipakai jika kata kunci terlihat seperti nomor, agar `situs123` tidak mencocokkan nomor yang mengandung 123 (temuan 3). Normalisasi email mengubah `[dot]`/`(dot)` menjadi `.` (temuan 6) |
| `admin/laporan_detail.php` | Verifikasi cepat hanya mengubah indikator jika statusnya berbeda, sama seperti form indikator. Jika sama, pesannya "Status verifikasi indikator tetap ..." (temuan 2) |
| `admin/indikator.php` | Kata kunci dicari dalam bentuk aslinya atau bentuk normalisasinya, masing-masing terbatas pada jenis yang sesuai (temuan 3) |
| `admin/indikator_form.php`, `admin/kategori_form.php`, `admin/kanal_form.php` | Mode Edit ditentukan dari ada tidaknya `?id=`. Id yang bukan nomor valid (`abc`, `0`, `id[]=1`) menampilkan "... tidak ditemukan" dan kembali ke daftar. Tanpa `?id=` tetap mode Tambah (temuan 4) |
| `lapor.php` | Tanggal kejadian paling lama 1 tahun yang lalu, dicek di server dan lewat atribut `min`. Teks bantuan menjadi "Paling lama 1 tahun yang lalu, tidak boleh di masa depan." (temuan 5) |
| `tests/uji_blackbox.php` | TC-115 sampai TC-120. Tanggal kejadian bawaan di `bentuk_lapor()` diubah dari tanggal tetap (2026-11-19) menjadi 15 hari sebelum hari ini, agar skrip tidak gagal setelah batas 1 tahun terlewati |

Batas 1 tahun dipilih pemilik proyek dari tiga pilihan (1 tahun, 90 hari, atau tanggal tetap 2000-01-01): phishing yang sudah lewat setahun jarang bisa ditindaklanjuti, tetapi pelapor yang terlambat sadar masih tertampung. Di data awal, selisih tanggal kejadian ke tanggal laporan masuk paling lama 4 hari.

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-115 | FR-02, FR-09, FR-11, NFR-07 | Baris baru di kronologi, catatan, dan deskripsi dihitung 1 karakter seperti di peramban | Kronologi 99 baris (3.000 karakter, terkirim 3.099 byte karena `\r\n`), lalu kronologi yang sama ditambah 1 karakter. Catatan status 1.000 karakter dan deskripsi kategori 500 karakter, keduanya dengan baris baru `\r\n`. Di Chromium, kronologi 3.000 karakter dengan 99 baris baru diisi di form Lapor lalu dikirim | Kronologi 3.000 tersimpan 3.000 karakter tanpa `\r`. Kronologi 3.001 ditolak "Kronologi terlalu panjang". Catatan tersimpan 1.000 karakter. Deskripsi tersimpan 500 karakter. Di Chromium laporan terkirim | Sesuai harapan. Di Chromium tiket `LP-8F9MVKJ7` terbit dan kronologinya tersimpan 3.000 karakter tanpa `\r` | Lulus |
| TC-116 | FR-10 | Verifikasi cepat dengan status yang sama tidak menimpa waktu verifikasi | Laporan baru dengan `bb-uji-116.example/a`. Verifikasi cepat: Phishing; `verified_at` diubah ke `2026-01-02 03:04:05` lewat SQL (seolah diverifikasi lebih dulu); Phishing lagi; Bukan phishing; Belum; Belum lagi | Phishing lagi: pesan "tetap "Phishing"", `verified_at` tetap `2026-01-02 03:04:05`. Bukan phishing: pesan "diperbarui", `verified_at` berubah. Belum: `verified_at` kosong. Belum lagi: pesan "tetap" | Sesuai harapan | Lulus |
| TC-117 | FR-10 | Pencarian indikator admin menerima bentuk defanged, `https://`, dan nomor `0812-` | Cari `hxxps://portal-mahasiswa-update[.]example/verifikasi`, `https://portal-mahasiswa-update.example/verifikasi`, `0812-0000-1111`, `+62 812 0000 1111`, `Admin.SSO[at]kampus-verify[.]example`, `0812-0000-1111` dengan filter jenis URL, dan `portal-mahasiswa-update` | Lima pencarian pertama masing-masing 1 hasil. Nomor dengan filter URL 0 hasil. Teks biasa sama dengan jumlah dari kueri `LIKE` langsung | Sesuai harapan | Lulus |
| TC-118 | FR-10, FR-11, FR-12 | Form Edit dengan id bukan angka menampilkan "tidak ditemukan", bukan mode Tambah | Buka form indikator, kategori, dan kanal dengan `?id=abc` dan `?id=0`, kategori dengan `?id[]=1`. Kirim Simpan ke `kategori_form.php?id=abc` dengan nama "BB Kategori 118". Buka `kategori_form.php` tanpa id | Ketujuh alamat kembali ke daftar dengan "... tidak ditemukan." Jumlah kategori tidak bertambah. Tanpa id tetap "Tambah kategori" | Sesuai harapan | Lulus |
| TC-119 | FR-02, NFR-07 | Tanggal kejadian lebih dari 1 tahun yang lalu ditolak | Lapor dengan tanggal tepat 1 tahun lalu, 1 tahun lalu dikurangi 1 hari, dan 1900-01-01 | Tepat 1 tahun lalu diterima. Dua lainnya ditolak "Tanggal kejadian paling lama 1 tahun yang lalu" dan indikatornya tidak tersimpan. Kolom tanggal punya `min` sama dengan tanggal 1 tahun lalu | Sesuai harapan. Di Chromium 03/12/2025 ditandai di luar batas dan 04/12/2025 sah | Lulus |
| TC-120 | FR-02, FR-05, NFR-07 | Email dengan `[dot]` atau `(dot)` diterima seperti `[at]` atau `(at)` | Cek `admin.sso [at] kampus-verify [dot] example` dan `admin(dot)sso(at)kampus-verify(DOT)example`. Lapor dengan `Admin.SSO [at] kampus-verify [dot] example` | Kedua Cek "Terverifikasi phishing" (data awal). Laporan memakai indikator `admin.sso@kampus-verify.example` yang sudah ada, tanpa indikator baru | Sesuai harapan | Lulus |

**Hasil:** skrip 102 dari 102 lulus setelah putaran pertama dan 105 dari 105 setelah putaran kedua, masing-masing pada data awal, lalu database diimpor ulang. **Total 120 tercatat, 1 dicabut, 119 berlaku, 119 lulus.**

### Catatan

- **Uji kepekaan:** setiap putaran, berkas kode versi sebelum perbaikan dipasang sementara lalu skrip dijalankan. Putaran pertama: TC-115 sampai TC-117 gagal (99 dari 102). Putaran kedua: TC-118 sampai TC-120 gagal (102 dari 105). Berkas dikembalikan dan database diimpor ulang setelahnya.
- **Pemeriksaan di Chromium:** kronologi 3.000 karakter dengan 99 baris baru terkirim (TC-115). Kolom tanggal di form Lapor menolak 03/12/2025 dan menerima 04/12/2025 (TC-119). Di lebar 375 px teks bantuan tanggal turun menjadi 2 baris dan halaman tidak melebar.
- **Baris baru diseragamkan untuk semua masukan:** `teks_input()` dipakai semua isian form, tetapi hanya `<textarea>` yang bisa berisi baris baru. Kolom satu baris tidak terpengaruh.
- **Data awal tidak berubah:** batas tanggal hanya berlaku saat laporan baru dikirim, jadi laporan contoh sejak 2025-11-30 tetap ada.
- **TC-05, TC-40, TC-91, TC-105, TC-111, dan TC-113 tetap lulus.**

## 25. Uji setelah tiga temuan terakhir tinjauan QA keempat diselesaikan (2026-12-04)

| No | Temuan | Akibat |
|---|---|---|
| 1 | Di halaman kode tiket (`terkirim.php`), kotak kode selebar sekitar 316 px, sedangkan ruang di dalam kartu pada layar 375 px hanya 301 px | Kode terpotong menjadi `LP-` dan sisanya (tinggi kotak 124 px, dua baris), padahal kode ini satu-satunya hal yang harus disimpan pelapor |
| 2 | Form Lapor mengurutkan kategori dan kanal menurut id, sedangkan daftar admin menurut abjad | Kategori atau kanal yang ditambah admin belakangan muncul setelah "Lainnya" di form Lapor. Di daftar admin, "Lainnya" ada di tengah. Hanya dashboard yang sudah menaruh "Lainnya" di paling bawah |
| 3 | Dokumen tertinggal dari kondisi repo | Daftar yang tidak diunggah saat deploy belum menyebut `tests/`, `docs/`, dan `PROJECT_GUIDE.md`, padahal di server berkas itu bisa dibuka lewat alamatnya. Struktur folder di README tanpa `tests/`. Tabel dokumen README tanpa slide, skrip demo, dan permintaan perubahan |

| Berkas | Perubahan |
|---|---|
| `assets/css/app.css` | `.lp-ticket` tidak boleh terpotong baris (`white-space: nowrap`). Di bawah 576 px, kotak kode tiket besar memakai huruf 1,6rem dan jarak huruf 0,12em. Kotak kecil di halaman Lacak (`.lp-ticket-sm`) tidak berubah |
| `includes/helpers.php` | Konstanta `NAMA_LAINNYA` dipindah ke sini dari `admin/index.php`, agar dipakai semua halaman |
| `lapor.php`, `admin/laporan.php`, `admin/laporan_edit.php`, `admin/kategori.php`, `admin/kanal.php`, `admin/index.php` | "Lainnya" selalu paling bawah. Urutan dasar tiap halaman tetap: form Lapor menurut urutan dibuat, halaman admin menurut abjad, dashboard menurut jumlah terbanyak. Kueri daftar memakai prepared statement karena kini menerima nilai `NAMA_LAINNYA` |
| `docs/05_deploy_pemeliharaan.md`, `docs/laporan/laporan.html` | Daftar yang tidak diunggah saat deploy dilengkapi dengan `tests/`, `docs/`, `eksperimen_desain/`, `README.md`, `PROJECT_GUIDE.md`, dan `.gitignore`, beserta alasannya. Catatan pemeliharaan "Lainnya" menyebut letak konstanta yang baru dan cakupannya |
| `README.md` | Struktur folder memuat `tests/` dan isi `docs/`. Tabel dokumen memuat slide (versi terbaru v8), skrip demo, dan permintaan perubahan |
| `tests/uji_blackbox.php` | TC-121. TC-122 masuk daftar kasus yang butuh peramban |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-121 | FR-02, FR-08, FR-11, FR-12 | "Lainnya" selalu paling bawah di daftar kategori dan kanal, juga setelah admin menambah data baru | Admin menambah kategori "BB Kategori 121" dan kanal "BB Kanal 121". Buka form Lapor, filter daftar laporan, edit laporan 1, tabel kategori, dan tabel kanal | Form Lapor: dua pilihan terakhir "BB Kategori 121", "Lainnya" (begitu juga kanal). Lima daftar admin: "Lainnya" terakhir dan sisanya urut abjad | Sesuai harapan | Lulus |
| TC-122 | FR-03, NFR-08 | Kode tiket di halaman terkirim tetap satu baris di ponsel | Kirim laporan di Chromium, lalu ukur kotak kode tiket di lebar 375 px dan 320 px. Buka hasil Lacak di 320 px | Kotak kode satu baris dan muat di kartu, halaman tidak melebar. Kotak kecil di Lacak tidak berubah | 375 px dan 320 px: lebar 225 px, tinggi 62 px (sebelumnya 301 px dan 124 px di 375 px), ruang kartu 301 px dan 245 px, lebar halaman sama dengan layar. Lacak: huruf 21,6 px (1,35rem), satu baris | Lulus |

**Hasil:** skrip 106 dari 106 lulus pada data awal, lalu database diimpor ulang. TC-122 lulus di Chromium. **Total 122 tercatat, 1 dicabut, 121 berlaku, 121 lulus.**

### Catatan

- **Uji kepekaan:** tujuh berkas PHP versi sebelum perbaikan dipasang sementara. TC-121 gagal di ketujuh bagiannya (105 dari 106), lalu berkas dikembalikan dan database diimpor ulang.
- **Uji pertama TC-121 gagal karena ujinya:** filter daftar laporan punya pilihan "Semua" bernilai `0` yang ikut terhitung. Uji diubah agar mengabaikan pilihan itu; aplikasinya tidak diubah.
- **Versi slide:** `docs/presentasi/` menyimpan semua versi slide sebagai riwayat. README menyebut versi terbaru.
- **TC-102 tetap lulus:** dashboard memakai konstanta yang sama dari tempat baru.

## 26. Uji setelah lima temuan baca kode diperbaiki (2026-12-04)

Lima temuan ini ditemukan saat membaca kode pada tinjauan QA keempat. Semuanya tidak terlihat saat aplikasi dipakai biasa, karena baru muncul tanpa JavaScript, dengan pembaca layar, atau saat aplikasi dipasang di folder tertentu.

| No | Temuan | Akibat |
|---|---|---|
| 1 | Konfirmasi hapus hanya ada di `app.js` (`window.confirm`) | Dengan JavaScript mati atau gagal dimuat, satu klik Hapus langsung menghapus kategori, kanal, indikator, atau laporan tanpa pertanyaan apa pun (NFR-10) |
| 2 | Form indikator dan form ubah kategori/kanal laporan mengumpulkan semua galat di kotak atas | Kolom yang salah tidak ditandai, berbeda dari form Lapor (TC-109) dan form kategori (TC-112) |
| 3 | Pesan galat di Cek dan Lacak hanya tampil secara visual | Pembaca layar tidak tahu kolom mana yang salah dan tidak membacakan pesannya saat kolom difokus |
| 4 | Teks bantuan nilai indikator menulis "(huruf kecil, tanpa http/https dan www)" | Tidak sesuai dengan aplikasi: jalur URL tetap dibedakan huruf besar-kecilnya sejak TC-105 |
| 5 | `ROOT_REL` memakai `'../'` jika nama folder skrip yang dibuka adalah `admin` | Jika aplikasi dipasang di folder bernama `admin` (misalnya `htdocs/admin/`), halaman publik ikut memakai `../` sehingga CSS, JavaScript, dan tautan rusak |

| Berkas | Perubahan |
|---|---|
| `includes/helpers.php` | `hapus_dikonfirmasi()` (hapus hanya jika `konfirmasi=1` terkirim) dan `kolom_konfirmasi_hapus()` (kotak centang "Ya, hapus" di dalam `<noscript>`, wajib dicentang) |
| `assets/js/app.js` | Setelah dialog konfirmasi disetujui, form diberi `konfirmasi=1` tersembunyi. Dengan JavaScript, admin tetap hanya melihat dialog |
| `admin/kategori.php`, `admin/kanal.php`, `admin/indikator.php`, `admin/laporan_detail.php` | Hapus tanpa `konfirmasi=1` ditolak dengan pesan "Belum dihapus: centang "Ya, hapus" lalu tekan Hapus lagi." Form hapus memuat kotak centang `<noscript>` |
| `admin/indikator_form.php` | Galat disimpan per kolom dan tampil di bawah kolomnya dengan `is-invalid`, `aria-invalid`, dan `aria-describedby`. Galat sistem tetap di kotak atas. Kotak centang `<noscript>` di form hapus. Teks bantuan: domain dan email menjadi huruf kecil, jalur alamat tetap dibedakan huruf besar-kecilnya |
| `admin/laporan_edit.php` | Galat kategori dan kanal tampil di bawah kolomnya, dengan cara yang sama |
| `cek.php`, `lacak.php` | Kolom yang salah diberi `aria-invalid="true"` dan `aria-describedby` yang menunjuk pesan galatnya (`galat_value`, `galat_ticket`). Di Lacak, petunjuk format (`ticketHint`) tetap disambungkan |
| `includes/init.php` | `ROOT_REL` membandingkan path lengkap folder skrip dengan path folder `admin/` milik aplikasi, bukan hanya nama folder terakhir |
| `tests/uji_blackbox.php` | TC-123 sampai TC-125. Sepuluh kiriman hapus di kasus lain kini membawa `konfirmasi=1`, seperti peramban dengan JavaScript setelah dialog disetujui. TC-126 masuk daftar uji manual |

Form login tidak diubah: pesannya sengaja umum ("Username atau password salah.") dan memakai `role="alert"`. Menandai satu kolom justru memberi tahu kolom mana yang salah.

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-123 | NFR-10 | Hapus tanpa tanda konfirmasi ditolak, dan form hapus punya kotak centang untuk peramban tanpa JavaScript | Buat kategori, kanal, indikator, dan laporan baru. Kirim hapus untuk masing-masing tanpa `konfirmasi`, lalu dengan `konfirmasi=1`. Buka tabel kategori, tabel kanal, detail laporan, dan form Edit indikator yang belum dipakai | Tanpa `konfirmasi`: pesan "Belum dihapus..." dan data masih ada. Dengan `konfirmasi=1`: data terhapus. Keempat form hapus memuat kotak centang "Ya, hapus" di `<noscript>` | Sesuai harapan untuk keempat jenis data | Lulus |
| TC-124 | FR-08, FR-10, NFR-08 | Galat form indikator dan edit laporan tampil di bawah kolom yang salah | Form indikator: nilai kosong dan catatan 256 karakter, lalu nilai yang sudah tercatat. Edit laporan 1: kategori dan kanal `999`. Buka form Tambah indikator | Tiap pesan di bawah kolomnya, kolom bertanda `aria-invalid="true"`, tidak ada kotak galat di atas. "Lihat data yang sudah ada" tetap tampil. Teks bantuan menyebut jalur alamat dibedakan huruf besar-kecilnya | Sesuai harapan | Lulus |
| TC-125 | FR-04, FR-05, NFR-08 | Kolom yang salah di Cek dan Lacak disambungkan ke pesan galatnya | Cek URL `bukan alamat`. Lacak `XX`. Buka kedua halaman tanpa kiriman | Saat salah: `aria-invalid="true"`, `aria-describedby` berisi `galat_value` (Cek) dan `galat_ticket ticketHint` (Lacak), dan id pesan sama. Saat awal: tanpa `aria-invalid`, Lacak tetap memakai `ticketHint` | Sesuai harapan | Lulus |
| TC-126 | NFR-05, NFR-08 | Aplikasi dipasang di folder bernama `admin` | Junction sementara `D:\xampp\htdocs\admin` ke folder proyek. Buka `http://localhost/admin/index.php` dan `http://localhost/admin/admin/login.php`, lalu periksa alamat CSS. Diulang dengan `init.php` versi lama. Junction dihapus sesudahnya | Halaman publik memakai `assets/css/app.css`, halaman admin `../assets/css/app.css` | Kode baru: publik `assets/css/app.css`, admin `../assets/css/app.css`. Kode lama: publik `../assets/css/app.css` (CSS tidak termuat). Lewat `/laphish/` keduanya tetap benar | Lulus |

**Hasil:** skrip 109 dari 109 lulus pada data awal, lalu database diimpor ulang. TC-126 lulus lewat uji manual. **Total 126 tercatat, 1 dicabut, 125 berlaku, 125 lulus.**

### Catatan

- **Uji kepekaan:** sebelas berkas aplikasi versi sebelum perbaikan dipasang sementara. Tepat TC-123, TC-124, dan TC-125 yang gagal (106 dari 109), lalu berkas dikembalikan dan database diimpor ulang.
- **Hapus dengan JavaScript tetap berjalan (Chromium):** dengan JavaScript aktif, isi `<noscript>` tidak menjadi kolom form, jadi kotak centang wajib tidak menghalangi. Dialog disetujui (`window.confirm` dibuat selalu setuju), tombol Hapus kategori diklik, dan muncul "Kategori ... berhasil dihapus." serta barisnya hilang dari tabel. TC-57 (dialog muncul, Batal tidak menghapus) tidak berubah.
- **Tampilan galat per kolom (Chromium):** form Tambah indikator dengan nilai yang sudah tercatat dan catatan 300 karakter menampilkan dua pesan, masing-masing di bawah kolomnya.
- **TC-53 tetap lulus:** hapus lewat GET tetap tidak berpengaruh.

## 27. Uji setelah tinjauan QA kelima (2026-12-04)

Tinjauan QA kelima membaca ulang kode dan dokumen, lalu memakai aplikasi sebagai pengguna di peramban (lebar 375 px). Dua temuan kemudahan pakai diperbaiki di kode. Temuan lain berupa dokumen yang tertinggal atau risiko yang belum ditulis, dan diperbaiki di dokumen saja.

| No | Temuan | Akibat |
|---|---|---|
| 1 | Tombol "Laporkan nilai ini" hanya ada di hasil Cek "Belum ada data" | Korban berikutnya yang mendapat hasil "Tercatat, masih ditinjau" harus mengetik ulang alamatnya di formulir Lapor, padahal jumlah laporan membantu unit TI menentukan urutan pemeriksaan |
| 2 | Lacak hanya menerima bentuk `LP-XXXXXXXX` | Kode yang benar tetapi diketik tanpa tanda "-" (`LP7F3K9QX2`) atau dengan spasi di tengah ditolak sebagai "Format kode tiket tidak sesuai" |
| 3 | Laporan yang belum diperiksa langsung memengaruhi hasil Cek, tetapi risikonya belum ditulis | Satu laporan bisa membuat alamat resmi kampus tampil "Tercatat, masih ditinjau" dengan imbauan "Anggap berbahaya dulu" |
| 4 | Dokumen tertinggal | `PROJECT_GUIDE.md` masih menulis peringatan per domain di Cek "belum dibuat". Catatan bagian 13 masih menulis tombol Salin belum dibuat. `02a` aturan 4 menulis kode tiket dibuat ulang "jika ditolak oleh UNIQUE", padahal kode dicek dulu dengan SELECT. Kepala skrip uji memasukkan TC-126 ke daftar uji peramban, padahal TC-126 uji manual dengan junction |

| Berkas | Perubahan |
|---|---|
| `cek.php` | Hasil "Tercatat, masih ditinjau" diberi kalimat "Anda juga menerima ini? Laporkan agar unit TI tahu ada korban lain." dan tombol "Laporkan nilai ini" yang sama dengan hasil "Belum ada data". Hasil "Terverifikasi phishing" dan "tidak terbukti phishing" tetap tanpa tombol, karena alamatnya sudah diputuskan unit TI |
| `lacak.php` | Spasi dan tanda "-" di dalam kode dibuang, lalu "-" dipasang lagi setelah `LP`. Panjangnya tetap harus `LP` dan 8 huruf atau angka. Teks bantuan: "Tanda - dan spasi boleh dilewati." |
| `tests/uji_blackbox.php` | TC-127 dan TC-128. Kepala skrip: TC-126 ditulis sebagai uji manual |
| `docs/01_analisis_kebutuhan.md`, `docs/laporan/laporan.html` | FR-04 menyebut bentuk kode tiket yang diterima. Asumsi dan batasan menyebut risiko nomor 3 dan cara meredamnya |
| `docs/02a_desain_database.md`, `docs/laporan/laporan.html` | Logika hasil Cek: hasil "masih ditinjau" disertai tombol menuju formulir lapor. `02a` aturan 4 disesuaikan dengan kode |
| `PROJECT_GUIDE.md`, `docs/04_pengujian.md` | Kalimat yang tertinggal di temuan nomor 4 dibetulkan |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-127 | FR-05, FR-02 | Hasil Cek "masih ditinjau" punya tombol Laporkan nilai ini yang mengisi formulir Lapor | Kirim laporan dengan `bb-uji-127.example/masuk`, lalu Cek `HTTPS://bb-uji-127.example/masuk/` dan tekan tombolnya. Cek juga alamat yang belum pernah dilaporkan, alamat phishing, dan alamat tidak terbukti phishing | Hasil "Tercatat, masih ditinjau" dengan tombol yang membawa jenis URL dan teks yang diketik. Formulir Lapor terisi URL dan teks itu. Tombol ada di "Belum ada data", tidak ada di hasil phishing dan tidak terbukti phishing | Sesuai harapan | Lulus |
| TC-128 | FR-04, NFR-07 | Kode tiket tanpa tanda "-" atau dengan spasi di tengah tetap ditemukan | Kode laporan baru ditulis `LPXXXXXXXX`, `LP XXXX XXXX`, dan `lp-xxxx-xxxx`. Juga `LP` dengan 7 karakter dan kode berawalan `XP` | Tiga bentuk pertama menampilkan laporan, dan kolom isian berisi bentuk baku `LP-XXXXXXXX`. Dua bentuk terakhir ditolak dengan "Format kode tiket tidak sesuai" dan isiannya tetap seperti yang diketik | Sesuai harapan | Lulus |

**Hasil:** skrip 111 dari 111 lulus pada data awal, lalu database diimpor ulang. **Total 128 tercatat, 1 dicabut, 127 berlaku, 127 lulus.**

### Catatan

- **Uji kepekaan:** `cek.php` dan `lacak.php` versi sebelum perbaikan dipasang sementara. Tepat TC-127 dan TC-128 yang gagal (109 dari 111), lalu berkas dikembalikan dan database diimpor ulang.
- **Uji pertama TC-128 gagal karena ujinya:** kasus itu memakai kode tiket laporan TC-02, yang sudah dihapus kasus sebelumnya, sehingga hasilnya "tidak ditemukan" walaupun kodenya sudah dibaca benar (kolom isian berisi bentuk baku). Uji diubah agar membuat laporannya sendiri; aplikasinya tidak diubah.
- **Di peramban (Chromium, 375 px):** Cek `https://siakad-login.example/masuk` menampilkan hasil "masih ditinjau" beserta tombolnya, dan tombol itu membuka formulir Lapor dengan URL tersebut terisi. Di Lacak, `lpalfskjp6` diketik lalu Enter: laporan `LP-ALFSKJP6` tampil dan kolom isian berisi bentuk baku.
- **Tidak diubah (dicatat saja):** cara lain menyamarkan tautan (`hxxps[:]//`, `(.)`) tetap ditolak sebagai format yang tidak dikenali; filter tanggal daftar laporan dengan "dari" lebih besar dari "sampai" memberi hasil kosong tanpa penjelasan; alat bedah alamat di beranda belum punya tombol lanjut ke Cek. Ketiganya kecil dan bisa menjadi pengembangan lanjutan.

## 28. Uji setelah tinjauan QA keenam (2026-12-04)

Tinjauan QA keenam membaca ulang kode, dokumen, dan data awal, mencoba masukan yang biasa ditempel pengguna, lalu memakai aplikasi di peramban. Tiga temuan diperbaiki di kode dan tiga di dokumen.

| No | Temuan | Akibat |
|---|---|---|
| 1 | Peringatan per domain di Cek hanya untuk URL | `rektor@webmail-kampus.example` menjawab "Belum ada data" tanpa peringatan, padahal `webmail-kampus.example/reset-password` sudah terverifikasi phishing. Cek URL lain di domain yang sama sudah diberi peringatan |
| 2 | Tanda baca di akhir URL ikut tersimpan | `https://situs.example/login.` tersimpan sebagai `situs.example/login.`, begitu juga akhiran `,` dan `)`. Alamat yang sama tercatat dua kali, dan Cek alamat yang bersih menjawab "Belum ada data" |
| 3 | Form Lapor membaca id kanal dan kategori dengan `(int)` | Kiriman buatan `channel_id=2abc` dan `category_id= 1.9` tersimpan sebagai kanal 2 dan kategori 1. Halaman admin sudah memakai `id_input()` sejak bagian 20, form Lapor terlewat |
| 4 | Tangkapan layar Lacak di laporan tertinggal | Teks bantuan di gambar belum memuat "Tanda - dan spasi boleh dilewati." (bagian 27) |
| 5 | Konvensi di `PROJECT_GUIDE.md` tidak sama dengan prinsip kerja pembuat | Tertulis commit hanya setelah disetujui, padahal commit lokal boleh tanpa bertanya asalkan dilaporkan; yang wajib disetujui adalah push, merge, deploy, dan visibilitas repo |
| 6 | Judul "Belum diputuskan" di `PROJECT_GUIDE.md` | Isinya tinggal dua butir yang sudah selesai |

| Berkas | Perubahan |
|---|---|
| `includes/helpers.php` | Fungsi baru `buang_tanda_akhir()`, dipakai `normalize_indicator()` dan `teks_asli_bermakna()` untuk URL. Fungsi baru `domain_indikator()` (domain pemilik untuk URL dan email). `domain_tercatat_phishing()` kini menerima domain dan alamat yang dikecualikan, dan tetap hanya menghitung URL phishing. `LAYANAN_BERSAMA` ditambah layanan email umum (`gmail.com`, `yahoo.com`, `outlook.com`, dan sejenisnya) |
| `cek.php` | Peringatan per domain juga untuk email, dengan kalimat "N tautan di domain ... sudah terverifikasi phishing. Jangan balas email dari alamat ini dan jangan buka tautan atau lampirannya sampai unit TI memeriksanya." |
| `lapor.php` | Id kanal dan kategori dibaca dengan `id_input()` |
| `assets/js/bedah_alamat.js` | Tanda baca di akhir alamat dibuang dengan aturan yang sama (`buangTandaAkhir()`) |
| `tests/uji_blackbox.php` | TC-129 sampai TC-131 |
| `docs/laporan/img/app_P5_lacak.png` | Diambil ulang dari halaman Lacak saat ini (laporan `LP-8ZJUVN8K`, blok "Lihat laporan saya" terbuka, 1200 px) |
| `docs/01_analisis_kebutuhan.md`, `docs/02a_desain_database.md`, `docs/02b_mockup.md`, `docs/03_implementasi.md`, `docs/laporan/laporan.html`, `README.md`, `PROJECT_GUIDE.md` | Aturan normalisasi, peringatan per domain untuk email, daftar fungsi, temuan nomor 5 dan 6 |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-129 | FR-05 | Peringatan per domain untuk email, dihitung dari URL phishing di domain yang sama | Cek email `rektor@webmail-kampus.example`, `info@mail.webmail-kampus.example`, dan `helpdesk@webmail-kampus.example` (data awal). Admin menambah URL phishing `gmail.com/bb-uji-129` dan email phishing `rektor@bb-resmi-129.example`, lalu Cek `bb-uji-129@gmail.com` dan `bak@bb-resmi-129.example` | Dua email pertama "Belum ada data" dengan peringatan "1 tautan di domain webmail-kampus[.]example". Email yang sudah phishing tanpa peringatan tambahan. `gmail.com` (layanan bersama) dan domain yang hanya punya email phishing tanpa peringatan. Peringatan URL tetap memakai kalimat lama | Sesuai harapan | Lulus |
| TC-130 | FR-02, FR-05, NFR-07 | Tanda baca di akhir URL dibuang, kurung berpasangan tetap | Lapor `https://bb-uji-130.example/login.`; Cek `bb-uji-130.example/login`, `https://portal-mahasiswa-update.example/verifikasi,`, dan `portal-mahasiswa-update.example/verifikasi)`; admin menambah `https://bb-uji-130.example/wiki/A_(b)` | Tersimpan `bb-uji-130.example/login` dengan teks asli bertitik. Cek alamat bersih "Tercatat, masih ditinjau", dua Cek berikutnya "Terverifikasi phishing". Alamat berkurung tersimpan lengkap. Detail laporan tidak menampilkan "Ditulis pelapor" untuk titik di akhir | Sesuai harapan | Lulus |
| TC-131 | FR-02, NFR-07 | Id kanal dan kategori bukan angka murni ditolak di form Lapor | `channel_id=2abc`, `category_id= 1.9`, isian lain benar | Pesan "Pilih kanal." dan "Pilih kategori.", jumlah laporan tetap | Sesuai harapan | Lulus |

**Hasil:** skrip 114 dari 114 lulus pada data awal, lalu database diimpor ulang. **Total 131 tercatat, 1 dicabut, 130 berlaku, 130 lulus.**

### Catatan

- **Uji kepekaan:** `cek.php`, `lapor.php`, dan `includes/helpers.php` versi sebelum perbaikan dipasang sementara. Tepat TC-129, TC-130, dan TC-131 yang gagal (111 dari 114), lalu berkas dikembalikan dan database diimpor ulang.
- **Sumber peringatan email dipilih pembuat:** hanya URL phishing. Pilihan lain, ikut menghitung email phishing, menangkap lebih banyak domain penipu, tetapi domain resmi kampus bisa ikut diberi peringatan jika alamat palsu atas namanya ditandai Phishing.
- **Di peramban (Chromium):** bedah alamat di beranda membaca `https://login.kampus-sso.verifikasi-akun.top/masuk.` tanpa titik di jalur, `situs.example/login),` menjadi jalur `/login`, dan `/wiki/A_(b)` tetap utuh. Konsol tanpa galat.
- **Data awal tidak berubah:** tidak ada indikator URL yang berakhir dengan `.` `,` `;` `:` `!` atau `)`.
- **Tidak diubah (dicatat saja):** email yang ditempel bersama nama (`Bank <penipu@situs.example>`) dan URL dalam `<...>` atau tanda kutip masih ditolak dengan pesan format biasa; port di atas 65535 masih diterima; sesi admin belum punya batas waktu menganggur, dan setelah masuk ulang admin selalu dibawa ke Dashboard. Butir terakhir relevan sebelum aplikasi online.

## 29. Uji setelah tinjauan QA ketujuh (2026-12-04)

Tinjauan QA ketujuh memakai aplikasi sebagai pengguna (menempel alamat dari pesan, mengetik ulang kode tiket dari kertas) lalu membaca ulang kode dan isi repo. Tiga temuan diperbaiki di kode dan dua di dokumen.

| No | Temuan | Akibat |
|---|---|---|
| 1 | Email yang ditempel saat jenis URL dipilih diterima tanpa pemberitahuan | `penipu@gmail.com` dibaca seperti alamat dengan teks sebelum `@`, jadi Lapor menyimpan URL `gmail.com` dan Cek menjawab untuk `gmail.com`. Pengguna tidak tahu jenis yang dipilih salah |
| 2 | Layanan bersama diberi label "domain: pemilik situs" | Bedah alamat di beranda dan Cek menunjuk `google.com` (untuk `docs.google.com/forms/...`) dan `bit.ly` sebagai pemilik situs, padahal siapa pun bisa membuat tautan di sana |
| 3 | Kolom cari laporan admin tidak mengenali kode tiket tanpa "-" | `LP8ZJUVN8K` dan `lp 8zju vn8k` tidak menemukan apa pun, padahal Lacak menerima keduanya sejak bagian 27 |
| 4 | Slide di `docs/presentasi/` bercampur | 11 versi dalam satu folder, dan berkas tanpa akhiran versi justru yang paling lama |
| 5 | README menyebut 74 laporan dibuat dengan skrip berseed | Skrip pembuatnya tidak ada di repo, jadi pembaca mencari berkas yang tidak ada |

| Berkas | Perubahan |
|---|---|
| `includes/helpers.php` | Fungsi baru `pesan_url_mirip_email()` (masukan jenis URL berbentuk email, tanpa `https://` dan tanpa jalur), `label_domain()` (label domain di bedah alamat), dan `tiket_baku()` (bentuk baku kode tiket, dipakai Lacak dan admin) |
| `cek.php`, `lapor.php`, `admin/indikator_form.php` | Masukan jenis URL berbentuk email ditolak dengan "Ini terlihat seperti alamat email. Jika ini email, pilih jenis Email. Jika ini tautan, tulis lengkap dengan https://." Cek memakai `label_domain()` |
| `index.php`, `assets/js/bedah_alamat.js` | Daftar `LAYANAN_BERSAMA` dikirim lewat atribut `data-layanan-bersama`, dan labelnya sama dengan `label_domain()` |
| `admin/laporan.php` | Pencarian juga mencocokkan bentuk baku kode tiket dari `tiket_baku()` |
| `lacak.php` | Memakai `tiket_baku()`; perilakunya tetap |
| `tests/uji_blackbox.php` | TC-132 sampai TC-134 |
| `docs/presentasi/` | Versi terbaru `LaPhish_Presentasi_v12.pptx` (angka pengujian diperbarui). Versi lama dipindah ke `docs/presentasi/arsip/`, dan berkas tanpa akhiran diberi nama `LaPhish_Presentasi_v1.pptx` |
| `docs/01_analisis_kebutuhan.md`, `docs/02a_desain_database.md`, `docs/02b_mockup.md`, `docs/03_implementasi.md`, `docs/laporan/laporan.html`, `docs/skrip_demo.md`, `README.md`, `PROJECT_GUIDE.md` | Aturan `@`, label layanan bersama, pencarian admin, daftar fungsi, kalimat data contoh, letak slide, dan jumlah kasus |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-132 | FR-02, FR-05, FR-10, NFR-07 | Email yang ditempel saat jenis URL dipilih ditolak dengan petunjuk | Cek URL `penipu@gmail.com` dan `rektor@webmail-kampus[.]example.`; Lapor URL `hadiah.bb-uji-132@gmail.com`; admin menambah URL `mailto:admin@bb-uji-132.example`; Cek email `helpdesk@webmail-kampus.example`; Cek URL `https://sso.kampus.ac.id@portal-mahasiswa-update.example/verifikasi` dan bentuknya tanpa `https://` | Keempat isian berbentuk email ditolak dengan "Ini terlihat seperti alamat email.", jumlah laporan dan indikator tetap. Cek jenis Email tetap "Terverifikasi phishing". Dua alamat dengan `@` yang ditulis dengan `https://` atau berjalur tetap dibaca sebagai situs tujuan: "Terverifikasi phishing" | Sesuai harapan | Lulus |
| TC-133 | FR-01, FR-05 | Label domain layanan bersama di bedah alamat | Cek `https://docs.google.com/forms/d/e/1FAIpQL/viewform`, `https://bit.ly/bb-uji-133`, `https://bb-uji-133.github.io/login`, dan `https://bb-uji-133.example/login`. Beranda: atribut `data-layanan-bersama` | Google dan bit.ly berlabel "domain: layanan bersama, siapa pun bisa membuat tautan", github.io "domain: akun hosting, bebas didaftar", domain biasa "domain: pemilik situs". Atribut di beranda memuat `forms.gle` | Sesuai harapan | Lulus |
| TC-134 | FR-08 | Cari kode tiket di admin tanpa tanda "-" atau dengan spasi | Kode tiket laporan pertama ditulis dengan "-", tanpa "-", dan huruf kecil dengan spasi; lalu `LP-ZZZZ` | Tiga bentuk pertama menemukan tepat 1 laporan, `LP-ZZZZ` tidak menemukan apa pun | Sesuai harapan | Lulus |

**Hasil:** skrip 117 dari 117 lulus pada data awal, lalu database diimpor ulang. **Total 134 tercatat, 1 dicabut, 133 berlaku, 133 lulus.**

### Catatan

- **Uji kepekaan:** berkas kode versi sebelum perbaikan dipasang sementara. Tepat TC-132, TC-133, dan TC-134 yang gagal (114 dari 117), lalu berkas dikembalikan dan database diimpor ulang.
- **Akibat aturan baru:** penyamaran dengan `@` kini hanya dikenali jika ditulis dengan `https://` atau punya jalur. `kampus.ac.id@situs-palsu.example` tanpa keduanya ditolak dengan petunjuk, karena bentuknya sama persis dengan alamat email. Pengguna tinggal memilih jenis Email atau menambah `https://`.
- **Di peramban (Chromium):** bedah alamat di beranda memberi label yang sama dengan halaman Cek untuk Google Forms, bit.ly, github.io, dan domain biasa, tanpa galat di konsol. Di layar ponsel (375 px) label layanan bersama terlipat menjadi dua baris tanpa membuat halaman melebar.
- **Kiriman bersamaan:** tiga putaran, masing-masing 8 laporan dengan URL baru yang sama dikirim serentak (24 laporan), dan semuanya tersimpan tanpa galat.
- **Tidak diubah (dicatat saja):** hasil Cek "Terverifikasi phishing" belum menampilkan tanggal verifikasi atau jumlah laporan baru untuk alamat yang sama. Nama kampus di repo publik diserahkan ke pembuat.

## 30. Uji setelah tinjauan QA kedelapan (2026-12-04)

Tinjauan QA kedelapan memakai aplikasi sebagai pengguna: menempel pengirim email dari program email, menempel tautan dari email teks biasa dan kode HTML, memakai bentuk defanged yang umum di peringatan phishing, dan menghapus laporan iseng dari admin. Lima temuan, semuanya diperbaiki.

| No | Temuan | Akibat |
|---|---|---|
| 1 | Email bernama (`"Bagian Akademik" <helpdesk@...>`) atau `<helpdesk@...>` ditolak | Pengirim yang disalin dari Outlook atau Thunderbird dijawab "Format email tidak valid.", padahal alamatnya sudah terverifikasi phishing |
| 2 | Tanda kutip dan `< >` di sekitar URL tidak dibuang | `https://webmail-kampus.example/reset-password"` atau `...reset-password>` dijawab "Belum ada data", padahal alamatnya terverifikasi phishing. `<https://...>` ditolak |
| 3 | Indikator Belum yang tertinggal setelah laporannya dihapus | Cek tetap menulis "Sudah tercatat dan sedang diperiksa unit TI" walau laporannya 0, dan pesan hapus tidak menyebut indikator itu |
| 4 | Bedah alamat beranda membaca `penipu@gmail.com` sebagai tautan | Beranda menampilkan "sebelum @: diabaikan" dan `gmail.com`, sedangkan Cek menolaknya dengan petunjuk (TC-132) |
| 5 | Bentuk defanged lain hanya diterima di Email | URL dengan `[dot]`, `(.)`, `{.}`, `[://]`, atau `[:]` ditolak, padahal Email menerima `[dot]` dan `(dot)` |

| Berkas | Perubahan |
|---|---|
| `includes/helpers.php` | `refang()` mengenali `(.)`, `{.}`, `[dot]`, `(dot)`, `[://]`, dan `[:]` (daftar `BENTUK_DEFANG`). `buang_tanda_akhir()` juga membuang `<` dan tanda kutip di awal, serta `"`, `'`, dan `>` di akhir. Normalisasi email mengambil alamat di dalam `<...>` dan membuang tanda kutip di tepi. `teks_asli_bermakna()` menghitung nama tampilan pengirim sebagai bermakna. `pesan_url_mirip_email()` juga mengenali email bernama dan berkutip |
| `cek.php` | Hasil "Tercatat, masih ditinjau" tanpa laporan menulis "Sudah tercatat, tetapi belum diputuskan unit TI." |
| `admin/laporan_detail.php` | Pesan hapus laporan menyebut jumlah indikator Belum yang kini tidak punya laporan dan mengarahkan ke halaman Indikator |
| `assets/js/bedah_alamat.js` | `refang()` dan `buangTandaAkhir()` mengikuti aturan PHP. Masukan berbentuk email ditolak dengan petunjuk ke halaman Cek (`miripEmail()`) |
| `tests/uji_blackbox.php` | TC-135 sampai TC-138 |
| `docs/02a_desain_database.md`, `docs/01_analisis_kebutuhan.md`, `README.md`, `docs/skrip_demo.md`, `PROJECT_GUIDE.md` | Aturan normalisasi dan jumlah kasus |
| `docs/laporan/laporan.html`, `docs/laporan/laporan.pdf` | Bagian 2.4, 3.2.8, 5.3, 5.5, dan 7.1. PDF dicetak ulang (77 halaman) |
| `docs/presentasi/` | `LaPhish_Presentasi_v13.pptx` (angka pengujian di slide 12 diperbarui). v12 dipindah ke `docs/presentasi/arsip/` |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-135 | FR-02, FR-05, FR-08 | Email bernama atau bertanda `< >` dicocokkan dengan alamatnya | Cek Email `"Bagian Akademik" <HelpDesk@webmail-kampus.example>`, `<helpdesk@webmail-kampus.example>`, dan `"helpdesk@webmail-kampus.example"`. Lapor dengan email bernama yang sama, lalu buka detail laporannya di admin | Ketiga Cek "Terverifikasi phishing". Laporan memakai indikator `helpdesk@webmail-kampus.example` yang sudah ada (jumlah indikator tetap), teks asli tersimpan di `raw_value`, dan detail laporan menampilkan "Bagian Akademik" | Sesuai harapan | Lulus |
| TC-136 | FR-02, FR-05, NFR-07 | Tanda kutip dan `< >` di sekitar URL dibuang | Cek URL `https://webmail-kampus.example/reset-password` diakhiri `"`, diakhiri `>`, dibungkus `<...>`, dibungkus `'...'`, dan `<hxxps://webmail-kampus[.]example/reset-password>.`. Cek URL `"Bagian Akademik" <penipu@gmail.com>`, `<penipu@gmail.com>`, dan `"penipu@gmail.com"` | Lima alamat pertama "Terverifikasi phishing". Tiga isian berbentuk email ditolak dengan "Ini terlihat seperti alamat email." | Sesuai harapan | Lulus |
| TC-137 | FR-02, FR-05 | Bentuk defanged lain di URL | Cek URL `webmail-kampus[dot]example/reset-password`, `hxxps[://]webmail-kampus(.)example/reset-password`, `hxxp[:]//webmail-kampus{.}example/reset-password`, dan `webmail-kampus(DOT)example/reset-password` | Keempatnya "Terverifikasi phishing" | Sesuai harapan | Lulus |
| TC-138 | FR-05, FR-08 | Indikator Belum tanpa laporan setelah laporannya dihapus | Lapor URL baru `bb-uji-138.example/hadiah`, Cek, hapus laporannya dari admin, lalu Cek lagi. Hapus juga laporan TC-135 (indikatornya Phishing) | Sebelum hapus: "Sudah dilaporkan (1 laporan) dan sedang diperiksa unit TI." Pesan hapus: "1 indikator berstatus Belum kini tidak punya laporan ...". Sesudah hapus: tetap "Tercatat, masih ditinjau" dengan "Sudah tercatat, tetapi belum diputuskan unit TI." dan tanpa "sedang diperiksa". Pesan hapus laporan TC-135 tidak menyebut indikator tertinggal | Sesuai harapan | Lulus |
| TC-139 | FR-01 | Bedah alamat beranda untuk masukan berbentuk email dan bentuk baru (di peramban) | Di Chromium, ketik di bedah alamat: `penipu@gmail.com`, `<penipu@gmail.com>`, `"Bagian Akademik" <penipu@gmail.com>`, `"penipu@gmail.com"`, `https://sso.kampus.ac.id@portal-mahasiswa-update.example/verifikasi`, `<https://webmail-kampus.example/reset-password>`, `hxxps[://]webmail-kampus(.)example/login`, `webmail-kampus[dot]example/x"`, dan `hxxp[:]//a{.}example` | Empat isian berbentuk email: "Ini terlihat seperti alamat email. Untuk mengecek email, buka halaman Cek dan pilih jenis Email. ..." Alamat dengan `https://` dan `@` tetap dibedah dengan "sebelum @: diabaikan". Sisanya dibedah dengan domain yang sama seperti halaman Cek | Sesuai harapan, tanpa galat di konsol. Di layar 375 px pesan terlipat tanpa membuat halaman melebar | Lulus |

**Hasil:** skrip 121 dari 121 lulus pada data awal, lalu database diimpor ulang. **Total 139 tercatat, 1 dicabut, 138 berlaku, 138 lulus.**

### Catatan

- **Uji kepekaan:** `includes/helpers.php`, `cek.php`, dan `admin/laporan_detail.php` versi sebelum perbaikan dipasang sementara. Tepat TC-135 sampai TC-138 yang gagal (117 dari 121), lalu berkas dikembalikan dan database diimpor ulang.
- **Regresi yang tertangkap saat perbaikan:** setelah `>` di akhir URL dibuang, `"Bagian Akademik" <penipu@gmail.com>` di jenis URL sempat terbaca sebagai URL `gmail.com` (sebelumnya ditolak sebagai format salah). `pesan_url_mirip_email()` dan `miripEmail()` kini memeriksa alamat di dalam `<...>`, dan kasusnya masuk TC-136.
- **Akibat aturan baru:** alamat yang memang berakhir dengan `"`, `'`, atau `>` dicocokkan tanpa tanda itu, sama seperti tanda baca di akhir (TC-130). Teks aslinya tetap di `raw_value`.
- **Data awal tidak terdampak:** kueri ke `indicators` mencari nilai yang memuat `"`, `'`, `<`, `>`, `{`, `}`, `(.)`, `[dot]`, `(dot)`, atau `[:]`, yang tidak akan pernah cocok lagi dengan aturan baru. Hasilnya 0 baris.
- **Indikator tanpa laporan tidak dihapus otomatis:** indikator bisa ditambah admin tanpa laporan (dari peringatan resmi), jadi aplikasi tidak bisa membedakannya dari sisa laporan iseng. Pesan hapus memberi tahu admin, dan keputusannya tetap di admin.

## 31. Tinjauan QA kesembilan (2026-12-04)

Tinjauan ini membaca ulang halaman admin yang belum ditinjau di bagian 30 (ubah kategori dan kanal laporan, form kategori dan kanal, dashboard, daftar indikator), README, dan file SQL, lalu menjalankan langkah demo A sampai E di `docs/skrip_demo.md` lewat HTTP. Hasil Cek, data yang tersimpan, Lacak, dan hasil Cek setelah verifikasi sesuai skrip, lalu database diimpor ulang. Tidak ditemukan cacat di aplikasi, jadi tidak ada kasus uji baru. **Total tetap 139 tercatat, 138 berlaku, 138 lulus; skrip 121 dari 121.**

| No | Temuan | Penanganan |
|---|---|---|
| 1 | `02b_mockup.md` (P1 dan tabel perubahan) dan komentar `bedah_alamat.js` masih menulis bahwa beranda hanya menampilkan pesan bila masukan belum berupa alamat, padahal sejak bagian 30 pesan juga muncul untuk masukan berbentuk email | Dokumen dan komentar dibetulkan |
| 2 | Langkah demo E3: pesan hapus kini menyebut nomor `0812-0000-5555` yang masih Belum tanpa laporan (TC-138), tetapi skrip demo belum menyebutnya | Penjelasan ditambahkan di E3 |
| 3 | Catatan bahwa data contoh berakhir November 2026 (grafik kosong di ujung jika demo setelah Desember 2026) hanya ada di PROJECT_GUIDE, tidak di skrip demo | Ditambahkan di persiapan skrip demo |
| 4 | Hasil Cek "tidak terbukti phishing" tanpa cara lapor ulang jika situasinya berubah | Rencana pengembangan (`05` bagian 7, laporan 6.5) |
| 5 | Judul "Tercatat, masih ditinjau" dan legenda "Sudah ada yang melapor" tidak tepat untuk indikator Belum tanpa laporan (perbaikan bagian 30 baru mengubah kalimat isinya) | Batasan yang diketahui, masuk rencana pengembangan |

Laporan PDF dicetak ulang (77 halaman) karena Bab 6.5 bertambah dua butir.

## 32. Uji setelah tinjauan QA kesepuluh (2026-12-04)

Tinjauan ini menjalankan skrip uji (121 dari 121 lulus), memeriksa akses langsung lewat peramban ke berkas yang tidak untuk dibuka (`includes/`, `database/`, dan daftar isi folder menjawab 403; `tests/uji_blackbox.php` lewat web hanya menampilkan "Jalankan lewat baris perintah."), membaca `assets/js/app.js` dan berkas layout, lalu mencoba isian yang hampir kosong di Cek. Dua temuan kecil.

| No | Temuan | Penanganan |
|---|---|---|
| 1 | Isian yang tidak kosong tetapi hasil normalisasinya kosong (`https://`, tanda kutip, `mailto:`, atau `WA` di kolom nomor) dijawab "Nilai indikator wajib diisi.", padahal pengguna sudah mengetik sesuatu | Diperbaiki: pesan format per jenis (`PESAN_FORMAT_INDIKATOR` di `includes/helpers.php`). `validate_indicator()` menerima teks asli isian sebagai parameter ketiga, dipakai di `cek.php`, `lapor.php`, dan `admin/indikator_form.php`. "Wajib diisi" tetap untuk kolom yang benar-benar kosong |
| 2 | Sesi admin yang habis (sekitar 24 menit tanpa aktivitas) membuat catatan status yang sedang ditulis hilang, dan setelah login admin dibawa ke dashboard | Rencana pengembangan (`05` bagian 7, laporan 6.5) |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-140 | FR-02, FR-05, FR-10, NFR-07 | Isian yang hanya berisi awalan diberi pesan format, bukan "wajib diisi" | Cek URL `https://` dan `"`, Cek Email `mailto:`, Cek Nomor `WA`, Cek URL berisi spasi saja; Lapor URL `https://`; admin menambah Nomor `WA` | Pesan format per jenis ("Format URL tidak dikenali. ...", "Format email tidak valid.", "Nomor telepon tidak valid. ..."). Isian spasi saja tetap "Nilai indikator wajib diisi.". Lapor menolak dengan "Indikator 1: Format URL tidak dikenali." tanpa laporan baru | Sesuai harapan | Lulus |

**Hasil:** skrip 122 dari 122 lulus pada data awal, lalu database diimpor ulang. **Total 140 tercatat, 1 dicabut, 139 berlaku, 139 lulus.**

### Catatan

- **Uji kepekaan:** empat berkas kode versi sebelum perbaikan dipasang sementara. Hanya TC-140 yang gagal (121 dari 122), lalu berkas dikembalikan dan database diimpor ulang.
- TC-124 (kolom nilai indikator admin yang kosong tetap "wajib diisi") dan TC-73 (nomor tanpa angka ditolak) tetap lulus.
- Laporan (5.3, 5.5, 6.5, 7.1) diperbarui dan PDF dicetak ulang (77 halaman). Slide `LaPhish_Presentasi_v14.pptx` (angka di slide 12); v13 dipindah ke `docs/presentasi/arsip/`.

## 33. Uji setelah tinjauan QA kesebelas (2026-12-04)

Tinjauan ini menjalankan skrip uji (122 dari 122 lulus), lalu memakai aplikasi seperti pengguna: mengirim laporan dari tampilan ponsel (Lapor, halaman kode tiket, Lacak), masuk sebagai admin, dan mencoba berbagai isian di beranda dan Cek. Empat temuan kecil, semuanya diperbaiki.

| No | Temuan | Penanganan |
|---|---|---|
| 1 | Nomor telepon yang ditempel saat jenis URL (pilihan bawaan) dipilih dijawab "Format URL tidak dikenali", tanpa petunjuk mengganti jenis. Di beranda dijawab "Tautan belum lengkap". WhatsApp kanal terbanyak di data (53 dari 116 laporan), jadi kesalahan ini paling mungkin terjadi | Diperbaiki: `pesan_url_mirip_nomor()` di `includes/helpers.php` (dipakai Cek, Lapor, dan form indikator admin) dan `miripNomor()` di `assets/js/bedah_alamat.js`. Nomor = hanya angka, spasi, `+`, `-`, dan tanda kurung, 8 sampai 15 angka. Titik tidak termasuk, jadi alamat IP tetap dibaca sebagai URL |
| 2 | Alamat IP di bedah alamat (Cek dan beranda) diberi label "domain: pemilik situs", padahal alamat IP tidak punya nama domain | Diperbaiki: label "alamat IP: tanpa nama domain" (`label_domain()` dan `render()`) |
| 3 | Isian indikator yang sama di satu form (misalnya `0812-...` dan `+62 812-...`) digabung tanpa keterangan, sehingga pelapor yang mengisi 3 baris melihat "Indikator yang Anda kirim (2)" di Lacak | Diperbaiki: halaman kode tiket menyebut jumlah isian yang digabung dan jumlah indikator yang tersimpan. Indikator yang sudah ada di database dari laporan lain tidak disebut |
| 4 | Tautan chat WhatsApp (`wa.me/628...`) yang dicek sebagai URL dijawab "Belum ada data", walaupun nomor tujuannya sudah tercatat sebagai indikator Nomor | Diperbaiki: `nomor_dari_tautan_wa()` mengambil nomor dari `wa.me/...` dan `api.whatsapp.com/send?phone=...`, lalu Cek mencocokkannya dengan indikator Nomor. Hanya nomor Phishing dan Belum yang ditampilkan, dan hanya di hasil "Belum ada data" dan "Tercatat, masih ditinjau", sama dengan peringatan per domain |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-141 | FR-02, FR-05, FR-10, NFR-07 | Nomor telepon di jenis URL diberi petunjuk memilih jenis Nomor | Cek URL `0812-3456-7890`, `+62 812 3456 7890.`, `(021) 555-0143`, `12345`, `192.168.1.1`; Cek Nomor `0812-3456-7890`; Lapor URL `0812-3456-7890`; admin menambah URL `+62 812 3456 7890` | Tiga nomor pertama: "Ini terlihat seperti nomor telepon. Jika ini nomor, pilih jenis Nomor." `12345` tetap pesan format URL, alamat IP tetap diperiksa sebagai URL, jenis Nomor tidak terpengaruh. Lapor menolak tanpa laporan baru, admin menolak dengan pesan yang sama | Sesuai harapan | Lulus |
| TC-142 | FR-05 | Alamat IP di bedah alamat Cek | Cek URL `https://10.0.0.5:8080/login` dan `https://login.bb-uji-142.example/a` | IP diberi label "alamat IP: tanpa nama domain", tanpa "pemilik situs". Situs biasa tetap "domain: pemilik situs" | Sesuai harapan | Lulus |
| TC-143 | FR-02, FR-03 | Isian indikator kembar disebut di halaman kode tiket | Lapor dengan Nomor `0812-0000-1431`, Nomor `+62 812 0000 1431`, dan URL `bb-uji-143.example/a`; lalu laporan dengan satu URL | Halaman kode tiket: "1 isian indikator sama dengan isian lain ... Tersimpan 2 indikator.", dan 2 baris di `report_indicators`. Laporan tanpa isian kembar tidak diberi keterangan | Sesuai harapan | Lulus |
| TC-144 | FR-05 | Tautan WhatsApp juga mencocokkan nomor tujuannya | Cek URL `https://wa.me/6281200001111` (nomor Phishing di data awal), `https://api.whatsapp.com/send?phone=6281200001111&text=halo`, `wa.me/6285800009999?text=halo` (nomor Belum, 1 laporan), `https://wa.me/6281299999999`, `https://contoh-lain.example/6281200001111` | Dua yang pertama: peringatan "membuka chat WhatsApp ke nomor 6281200001111, yang sudah terverifikasi phishing". Yang ketiga: "sudah tercatat dan belum diputuskan unit TI (1 laporan)". Nomor yang belum tercatat dan situs lain tanpa keterangan nomor | Sesuai harapan | Lulus |
| TC-145 | FR-01 | Bedah alamat beranda untuk nomor dan alamat IP (peramban) | Di Chromium 375 px: `0812-3456-7890`, `+62 812 3456 7890.`, `(021) 555-0143`, `12345`, `192.168.1.1`, `https://10.0.0.5:8080/login`, `penipu@gmail.com`, `https://login.kampus.ac.id` | Tiga nomor: "Ini terlihat seperti nomor telepon. Untuk mengecek nomor, buka halaman Cek dan pilih jenis Nomor." `12345`: "Tautan belum lengkap". Dua alamat IP: label "alamat IP: tanpa nama domain". Email dan alamat kampus seperti sebelumnya. Tanpa galat di konsol | Sesuai harapan | Lulus |

**Hasil:** skrip 126 dari 126 lulus pada data awal, TC-145 lulus di Chromium, lalu database diimpor ulang. **Total 145 tercatat, 1 dicabut, 144 berlaku, 144 lulus.**

### Catatan

- **Uji kepekaan:** enam berkas kode versi sebelum perbaikan dipasang sementara. Tepat TC-141 sampai TC-144 yang gagal (122 dari 126), lalu berkas dikembalikan dan database diimpor ulang.
- Saat mencoba sebagai pengguna, laporan uji dari tampilan ponsel tersimpan benar: `hxxps://sso-kampus[.]top/login` menjadi `sso-kampus.top/login`, dan `+62 812-3456-7890` serta `0812 3456 7890` digabung menjadi `6281234567890`. Grafik dashboard tidak memuat bulan berjalan; ini disengaja (komentar di `admin/index.php`).
- Laporan (2.2, 3.2.7, 5.3, 5.5, 7.1) diperbarui dan PDF dicetak ulang (78 halaman). Slide `LaPhish_Presentasi_v15.pptx` (angka di slide 12); v14 dipindah ke `docs/presentasi/arsip/`.

## 34. Uji setelah tinjauan QA kedua belas (2026-12-04)

Tinjauan ini menjalankan skrip uji (126 dari 126 lulus), lalu memakai aplikasi seperti pengguna di peramban: Cek, "Laporkan nilai ini", Lapor dengan dua indikator, halaman kode tiket, Lacak, dan detail laporan di admin. Dua temuan, keduanya diperbaiki.

| No | Temuan | Penanganan |
|---|---|---|
| 1 | Nomor yang ditulis bersama keterangan, misalnya `0812-3456-7890 (WA 2)`, tersimpan `62812345678902`: normalisasi membuang semua karakter selain angka, sehingga angka di keterangan ikut menjadi bagian nomor. Hasilnya lolos validasi, Cek nomor yang benar menjawab "Belum ada data", Lacak menampilkan nomor yang salah, dan admin tidak bisa membetulkannya karena nilai indikator dikunci saat edit | Diperbaiki: `validate_indicator()` menolak isian jenis Nomor yang memuat huruf, dengan pesan "Tulis nomornya saja, tanpa keterangan berhuruf." (`PESAN_NOMOR_BERKETERANGAN`). Yang ditolak hanya huruf, karena nomor yang disalin dari WhatsApp bisa membawa karakter tak terlihat (penanda arah teks) yang tetap harus dibuang. Isian tanpa angka sama sekali (`WA`, `abc`) tetap diberi pesan format (TC-140) |
| 2 | Email tidak menerima penyamaran `[@]`, `(.)`, dan `{.}`, padahal URL sudah menerima `(.)` dan `{.}` (TC-137). `admin.sso[@]kampus-verify[.]example`, alamat yang terverifikasi phishing di data awal, dijawab "Format email tidak valid" | Diperbaiki: normalisasi email mengubah `(.)` dan `{.}` menjadi titik dan `[@]` (boleh berspasi) menjadi `@`. Email dengan `[@]` yang diisi saat jenis URL dipilih tetap ditolak dengan petunjuk TC-132 |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-146 | FR-02, FR-05, FR-10, NFR-07 | Nomor dengan keterangan berhuruf ditolak dengan petunjuk | Cek Nomor `0812-0000-1111 (WA 2)`, `WA: 0812-0000-1111`, dan `+62 812-0000-1111` yang diapit penanda arah teks U+202A dan U+202C (seperti salinan WhatsApp); Lapor Nomor `0812-3456-7890 (WA 2)`; admin menambah Nomor `0812-1460-0000 a.n. Budi 2` | Dua isian pertama: "Tulis nomornya saja, tanpa keterangan berhuruf. Contoh: 0812-3456-7890". Salinan WhatsApp: "Terverifikasi phishing". Lapor menolak dengan "Indikator 1: Tulis nomornya saja, ..." tanpa laporan baru. Admin menolak dengan pesan yang sama | Sesuai harapan | Lulus |
| TC-147 | FR-02, FR-05 | Email menerima penyamaran `[@]`, `(.)`, dan `{.}` | Cek Email `admin.sso[@]kampus-verify[.]example`, `admin.sso@kampus-verify(.)example`, `admin.sso [@] kampus-verify{.}example`; Cek URL `admin.sso[@]kampus-verify[.]example`; Lapor Email `bb-uji[@]uji-147(.)example` | Tiga Cek email: "Terverifikasi phishing". Jenis URL: pesan TC-132 ("Ini terlihat seperti alamat email. ..."). Lapor tersimpan `bb-uji@uji-147.example` | Sesuai harapan | Lulus |

**Hasil:** skrip 128 dari 128 lulus pada data awal, lalu database diimpor ulang. **Total 147 tercatat, 1 dicabut, 146 berlaku, 146 lulus.**

### Catatan

- **Uji kepekaan:** `includes/helpers.php` versi sebelum perbaikan dipasang sementara. Tepat TC-146 dan TC-147 yang gagal (126 dari 128), lalu berkas dikembalikan dan database diimpor ulang.
- **Data awal tidak terdampak:** kueri ke `report_indicators` mencari teks asli jenis Nomor yang memuat huruf. Hasilnya 0 baris.
- **Akibat aturan baru:** awalan berhuruf seperti `WA: 0812-...` atau `Telp. 0812-...` kini ditolak dan pelapor diminta menulis nomornya saja. Pilihan menerima awalan tertentu tidak diambil agar aturannya tetap satu.
- Perbaikan ini hanya di PHP. Bedah alamat beranda sudah menjawab `penipu[@]situs.example` dengan pesan email seperti TC-139 (dicoba di peramban), jadi `assets/js/bedah_alamat.js` tidak diubah.
- Laporan (2.2, 3.2.7, 5.3, 5.5, 7.1) diperbarui dan PDF dicetak ulang (79 halaman). Slide `LaPhish_Presentasi_v16.pptx` (angka di slide 12); v15 dipindah ke `docs/presentasi/arsip/`.

## 35. Uji setelah tinjauan QA ketiga belas (2026-12-04)

Tinjauan ini membaca halaman admin yang belum ditinjau ulang (daftar laporan, daftar dan form indikator, form kategori, daftar dan form kanal, dashboard), `assets/js/app.js`, dan README, lalu mencoba daftar laporan di peramban. Angka data contoh di README (116 laporan, 77 indikator, 38 pelapor, 6 kategori, 6 kanal) cocok dengan database. Tidak ada cacat data atau keamanan. Tiga kekurangan kecil, semuanya diperbaiki.

| No | Temuan | Penanganan |
|---|---|---|
| 1 | Form Tambah indikator admin selalu menampilkan contoh `https://contoh.example/login` dan teks bantuan tentang http/https, juga saat jenis Nomor atau Email dipilih. Di Cek dan Lapor contoh isian sudah mengikuti jenis | Diperbaiki: pilihan jenis membawa `data-placeholder` dan `data-hint`, dan `assets/js/app.js` memakai skrip yang sama dengan Cek. `CONTOH_INDIKATOR` dipindah dari `lapor.php` ke `includes/helpers.php` agar dipakai keduanya. Tampilan awal dan tampilan setelah galat juga mengikuti jenis yang dipilih |
| 2 | Filter "Masuk dari" yang lebih akhir dari "Sampai" di daftar laporan selalu menghasilkan "Tidak ada laporan yang cocok", sehingga admin bisa mengira memang tidak ada laporan di rentang itu | Diperbaiki: kedua tanggal ditukar, dan keterangan "Tanggal "Masuk dari" lebih akhir dari "Sampai", jadi keduanya ditukar." tampil di atas daftar |
| 3 | Larangan mengganti nama kategori atau kanal "Lainnya" (`05` bagian 6) hanya ada di dokumen, padahal yang mengedit adalah petugas TI di aplikasi | Diperbaiki: form Edit kategori dan kanal "Lainnya" menampilkan peringatan bahwa aplikasi mengenalinya dari namanya. Nama tetap bisa diganti |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-148 | FR-10 | Form Tambah indikator: contoh isian dan bantuan mengikuti jenis | Buka form Tambah; kirim jenis Nomor dengan nilai `abc`; buka form Edit indikator 1. Di Chromium: pilih Nomor lalu Email | Pilihan jenis membawa contoh per jenis; tampilan awal URL; setelah galat jenis Nomor, contoh `0812-3456-7890` dan bantuan nomor; form Edit tanpa pergantian. Di peramban contoh dan bantuan berganti saat jenis diubah | Sesuai harapan, tanpa galat di konsol | Lulus |
| TC-149 | FR-08 | Filter tanggal terbalik di daftar laporan | "Masuk dari" 2026-11-30 dan "Sampai" 2026-11-01, lalu 2026-11-01 sampai 2026-11-30 | Keterangan "keduanya ditukar", isian tanggal tertukar, hasilnya sama dengan rentang yang benar (20 laporan pada data awal). Rentang yang benar tanpa keterangan | Sesuai harapan | Lulus |
| TC-150 | FR-11, FR-12 | Peringatan di form Edit kategori dan kanal "Lainnya" | Form Edit kategori "Lainnya", kanal "Lainnya", kanal Email, dan form Tambah kategori | Peringatan "Ini kategori/kanal "Lainnya". Aplikasi mengenalinya dari namanya ..." hanya di form Edit "Lainnya" | Sesuai harapan | Lulus |

**Hasil:** skrip 131 dari 131 lulus pada data awal, lalu database diimpor ulang. **Total 150 tercatat, 1 dicabut, 149 berlaku, 149 lulus.**

### Catatan

- **Uji kepekaan:** empat berkas admin versi sebelum perbaikan dipasang sementara. Tepat TC-148 sampai TC-150 yang gagal (128 dari 131), lalu berkas dikembalikan dan database diimpor ulang.
- Laporan (4.1 baris JavaScript, 5.3, 5.5, 7.1) diperbarui dan PDF dicetak ulang (80 halaman). Slide `LaPhish_Presentasi_v17.pptx` (angka di slide 12); v16 dipindah ke `docs/presentasi/arsip/`.
- **Belum ditangani:** repo belum punya berkas LICENSE untuk kodenya sendiri (lisensi pihak ketiga sudah ada di `assets/vendor/`). Temuan ini disampaikan sebagai pilihan, dan pembuat hanya meminta temuan 1 sampai 3 diperbaiki.


## 36. Uji setelah tinjauan QA keempat belas (2026-12-04)

Tinjauan ini memeriksa logika yang belum ditinjau ulang: edit kategori dan kanal laporan, skema database dan view `v_report_status`, kunci kirim ganda dan dialog hapus di `app.js`, serta data pelapor yang punya beberapa laporan. Data contoh juga diperiksa: tidak ada laporan Valid atau Tidak valid yang indikatornya masih "Belum". Satu celah logika ditemukan dan diperbaiki.

| No | Temuan | Penanganan |
|---|---|---|
| 1 | Pencocokan WhatsApp hanya berjalan satu arah. TC-144 membuat Cek URL `wa.me/628...` menyebut nomor tujuannya, tetapi tidak sebaliknya. Dicoba lewat HTTP: tautan `https://wa.me/6281299990001` dilaporkan lalu ditandai Phishing; Cek URL menjawab "Terverifikasi phishing", sedangkan Cek Nomor `0812-9999-0001` menjawab "Belum ada data" tanpa keterangan. WhatsApp adalah kanal terbanyak di data (53 dari 116 laporan), dan orang yang dihubungi nomor itu akan mengecek nomornya | Diperbaiki: saat Cek jenis Nomor menjawab "Belum ada data" atau "Tercatat, masih ditinjau", indikator URL `wa.me/...` dan `api.whatsapp.com/send...` berstatus Phishing atau Belum ikut dicari. `LIKE` hanya mempersempit kandidat; kecocokan dipastikan dengan `nomor_dari_tautan_wa()`, sehingga nomor yang hanya awalannya sama tidak ikut cocok. Jika ada yang Phishing, tampil "Waspada: N tautan WhatsApp ke nomor ini sudah terverifikasi phishing"; jika hanya Belum, keterangan "belum diputuskan unit TI". Aturannya sama dengan TC-144 |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-151 | FR-05 | Cek Nomor mencocokkan tautan WhatsApp yang tercatat | Admin menambah URL `https://wa.me/6281299990151` (Phishing), `https://api.whatsapp.com/send?phone=6281299990152&text=halo` (Belum), dan `https://wa.me/6281299990153` (Bukan phishing). Cek Nomor `0812-9999-0151`, `+62 812 9999 0152`, `0812-9999-0153`, dan `0812-9999-015` | Nomor 0151: hasil "Belum ada data" dengan peringatan "Waspada: 1 tautan WhatsApp ke nomor ini sudah terverifikasi phishing". Nomor 0152: keterangan "1 tautan WhatsApp ke nomor ini sudah tercatat dan belum diputuskan unit TI". Nomor 0153 (Bukan phishing) dan `0812-9999-015` (awalan sama) tanpa keterangan | Sesuai harapan | Lulus |

**Hasil:** skrip 132 dari 132 lulus pada data awal, lalu database diimpor ulang. **Total 151 tercatat, 1 dicabut, 150 berlaku, 150 lulus.**

### Catatan

- **Uji kepekaan:** `cek.php` versi sebelum perbaikan dipasang sementara. Tepat TC-151 yang gagal (131 dari 132), lalu berkas dikembalikan dan database diimpor ulang.
- Laporan (2.2 FR-05, 5.3, 5.5, 7.1) diperbarui dan PDF dicetak ulang. Slide `LaPhish_Presentasi_v18.pptx` (angka di slide 12); v17 dipindah ke `docs/presentasi/arsip/`.


## 37. Uji setelah tinjauan QA kelima belas (2026-12-04)

Tinjauan ini membaca login dan logout admin, session, koneksi database, Lacak, halaman kode tiket, ubah status dan verifikasi cepat di detail laporan, form indikator, serta panjang kolom database dibandingkan batas di form. Aplikasi juga dicoba di peramban: beranda dan Lapor, lalu admin dengan akun demo. Angka dashboard cocok dengan data (116 laporan dan 94 Valid sama dengan jumlah per bulannya). `tests/uji_blackbox.php` yang dibuka dari peramban hanya menjawab "Jalankan lewat baris perintah". Tidak ada cacat logika, data, atau keamanan. Satu kekosongan di form dan dua celah dokumen, semuanya diperbaiki.

| No | Temuan | Penanganan |
|---|---|---|
| 1 | Form Lapor tidak mengingatkan agar kronologi tidak berisi kata sandi, kode OTP, atau nomor identitas, padahal kronologi tampil lagi di Lacak bagi siapa pun yang memegang kode tiket (sering disimpan sebagai screenshot). Kategori terbanyak adalah Pencurian akun (32 dari 116), dan korbannya wajar menulis kata sandi yang sudah dimasukkan. `05` bagian 6 baru menanganinya sesudah kejadian (laporan dihapus). Kronologi juga satu-satunya kolom wajib tanpa teks bantuan, jadi batas minimal 10 karakter baru diketahui setelah ditolak | Diperbaiki: teks bantuan di bawah Kronologi: "Minimal 10 karakter. Jangan tulis kata sandi, kode OTP, atau nomor identitas: kronologi bisa dibaca lagi oleh siapa pun yang memegang kode tiket." |
| 2 | Kebijakan penghapusan di `05` bagian 6 menyebut "permintaan pelapor agar laporannya ditarik", tetapi tidak ada halaman publik yang memberi tahu cara menyampaikannya (tidak ada kontak unit TI; footer hanya berisi "Masuk admin") | Dicatat di `05` bagian 6: saluran ini belum ada di aplikasi, dan kontak resmi unit TI ditambahkan di footer saat dipakai sungguhan. Alamat kontak tidak dikarang |
| 3 | Daftar fitur Cek di README tidak menyebut pencocokan tautan WhatsApp dengan nomor tujuannya (TC-144, TC-151) dan petunjuk untuk nomor di jenis URL, padahal WhatsApp kanal terbanyak (53 dari 116 laporan) | README diperbarui |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-152 | FR-02, NFR-09 | Teks bantuan Kronologi di form Lapor | Buka form Lapor; kirim laporan dengan kronologi `pendek` | Teks bantuan "Minimal 10 karakter. Jangan tulis kata sandi, kode OTP, atau nomor identitas ..." tampil di form kosong dan setelah galat. Di peramban lebar ponsel teksnya membungkus rapi | Sesuai harapan | Lulus |

**Hasil:** skrip 133 dari 133 lulus pada data awal, lalu database diimpor ulang. **Total 152 tercatat, 1 dicabut, 151 berlaku, 151 lulus.**

### Catatan

- **Uji kepekaan:** `lapor.php` versi sebelum perbaikan dipasang sementara. Tepat TC-152 yang gagal (132 dari 133), lalu berkas dikembalikan dan database diimpor ulang.
- Temuan 2 dan 3 hanya dokumen, jadi tanpa kasus uji.
- Laporan (2.2 FR-02, 5.3, 5.5, 7.1) diperbarui dan PDF dicetak ulang. Slide `LaPhish_Presentasi_v19.pptx` (angka di slide 12); v18 dipindah ke `docs/presentasi/arsip/`.


## 38. Uji setelah tinjauan QA keenam belas (2026-12-04)

Tinjauan ini mencocokkan skrip demo dengan data (lima nilai contoh di Cek, indikator baru di langkah B, pesan RESTRICT, dan pesan setelah hapus laporan), isi 16 slide dengan repo, kamus data `02a` dengan `laphish.sql`, dan tangkapan layar laporan dengan tampilan sekarang. Kode kategori, edit laporan, dan layout admin juga dibaca, dan alur admin dicoba di peramban. Semuanya konsisten. Kode tidak memakai fitur khusus PHP 8.2, jadi syarat PHP 8.1 di rencana deploy tetap benar. Satu kekurangan kemudahan pakai diperbaiki.

| No | Temuan | Penanganan |
|---|---|---|
| 1 | Filter daftar hilang setelah membuka detail atau menyimpan. Dicoba di peramban: daftar Indikator dengan filter Verifikasi "Belum" (5 indikator), Edit, lalu Simpan: aplikasi kembali ke daftar tanpa filter (77 indikator). "Kembali ke daftar laporan" di detail laporan juga selalu membuka halaman 1 tanpa filter, dan setelah Simpan status tombol Back peramban harus ditekan dua kali. Padahal inti pekerjaan admin adalah memproses laporan Baru dan indikator Belum satu per satu | Diperbaiki: daftar Laporan dan Indikator mengingat filter dan nomor halaman terakhir di session (`ingat_daftar()` dan `daftar_terakhir()` di `includes/helpers.php`). Tautan "Kembali ke daftar", tombol Batal, dan arahan setelah Simpan atau Hapus memakainya. Tombol Reset di daftar laporan dan menu samping tetap membuka daftar tanpa filter |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-153 | FR-08, FR-10 | Daftar Laporan dan Indikator mengingat filter terakhir | Daftar Indikator `vs=belum`, buka Edit indikator Belum pertama, Simpan tanpa perubahan. Daftar Laporan `q=a"b&status=baru`, buka detail laporan Baru pertama. Daftar Laporan tanpa filter, buka detail yang sama | Tautan kembali di form indikator menuju `indikator.php?vs=belum`, dan setelah Simpan aplikasi membuka alamat itu dengan pesan "Indikator berhasil diperbarui.". Tautan kembali di detail laporan menuju `laporan.php?q=a%22b&status=baru` (di-escape di HTML). Setelah daftar dibuka tanpa filter, tautannya kembali menjadi `laporan.php` | Sesuai harapan. Di peramban, "Kembali ke daftar laporan" dari detail membuka lagi daftar Baru (5 dari 116) | Lulus |

**Hasil:** skrip 134 dari 134 lulus pada data awal, lalu database diimpor ulang. **Total 153 tercatat, 1 dicabut, 152 berlaku, 152 lulus.**

### Catatan

- **Uji kepekaan:** lima berkas versi sebelum perbaikan dipasang sementara. Tepat TC-153 yang gagal (133 dari 134), lalu berkas dikembalikan dan database diimpor ulang.
- Laporan (5.3, 5.5, 7.1) diperbarui dan PDF dicetak ulang (81 halaman, sebelumnya 80). Slide `LaPhish_Presentasi_v20.pptx` (angka di slide 12); v19 dipindah ke `docs/presentasi/arsip/`.

## 39. Uji perilaku pengguna sembarangan (2026-12-04)

Aplikasi dicoba seperti pengguna yang ceroboh, tidak membaca petunjuk, dan berbuat sesukanya: sekitar 190 tindakan asal lewat skrip HTTP dan peramban.
- **Halaman publik:** kolom kosong atau spasi saja, tanggal 30 Februari atau "kemarin", kronologi 20.000 karakter, 12 indikator, URL `javascript:` dan `file:`, nomor berupa kata, isian berupa array, body rusak, teks `<script>` dan SQL. Cek dengan 100.000 karakter, byte NUL, dan UTF-8 rusak; kode tiket dengan spasi atau huruf kecil; membuka folder `includes/` dan `database/` serta path traversal.
- **Admin:** nomor halaman `-5` dan `abc`, id `1 OR 1=1`, status di luar pilihan, catatan 5.000 karakter, verifikasi indikator milik laporan lain, mengubah kronologi atau nilai indikator lewat POST, hapus tanpa konfirmasi atau dua kali dari tab lama, dan mengirim form setelah logout.

Semuanya ditolak dengan pesan yang jelas atau tidak mengubah data, dan isian berbahaya tampil ter-escape di 10 halaman. Klik Kirim tiga kali beruntun menghasilkan satu laporan, dan F5 di halaman kode tiket tidak mengirim ulang. Setelah semua itu, database tetap utuh: tidak ada laporan tanpa riwayat atau indikator, tidak ada baris yatim, dan tidak ada kode tiket rusak. Log Apache juga tidak berisi galat dari kode aplikasi. Empat celah kecil diperbaiki.

| No | Temuan | Penanganan |
|---|---|---|
| 1 | Nama kategori dan kanal kembar karena spasi ganda: "Pencurian  akun" (dua spasi) dan "Media  sosial" diterima di samping nama aslinya. Di layar keduanya tampil sama persis, karena peramban menampilkan spasi beruntun sebagai satu spasi. Nama yang hanya berisi karakter tak terlihat juga bisa tersimpan | Diperbaiki: `rapikan_nama()` di `includes/helpers.php` membuang karakter tak terlihat dan menggabung spasi beruntun (termasuk NBSP) sebelum nama disimpan |
| 2 | Nama "Lainnya" hanya diperingatkan (TC-150). Admin yang tidak membaca peringatan bisa menggantinya, misalnya menjadi "lainnya": di daftar tetap paling bawah (urutan SQL tidak membedakan huruf besar), tetapi peringatannya hilang dan dashboard memperlakukannya sebagai kategori biasa | Diperbaiki: kolom Nama di form Edit "Lainnya" dikunci dan server menolak penggantiannya ("Nama "Lainnya" tidak bisa diganti."). Ejaan lain seperti "lainnya" dibakukan menjadi "Lainnya". Deskripsi kategori "Lainnya" tetap bisa diubah |
| 3 | Kronologi berisi 12 karakter tak terlihat (zero-width space) lolos dari batas minimal 10 karakter, padahal kronologi berisi spasi saja ditolak | Diperbaiki: batas minimal dihitung dari karakter yang terlihat. Karakter tak terlihat dan spasi NBSP di awal atau akhir tidak dihitung |
| 4 | Setelah laporan terkirim, tombol Back menampilkan lagi formulir yang masih terisi, dan Kirim kedua kali membuat laporan kembar. Dicoba di peramban: dua tiket dengan isi sama (LP-3EJLH8XY dan LP-5AMYDDPY) | Diperbaiki: sidik isi laporan (kanal, kategori, tanggal, kronologi, dan indikator yang sudah dirapikan, tanpa identitas pelapor) disimpan bersama kode tiket di session. Kiriman berikutnya dari browser yang sama dengan isi yang sama tidak disimpan, tetapi diarahkan ke halaman kode tiket laporan pertama dengan pesan "Laporan dengan isi yang sama sudah terkirim dari browser ini, jadi tidak dikirim dua kali." |

Tiga hal tidak dihitung sebagai temuan:
- **Galat `max_input_vars`:** URL dengan lebih dari 1.000 parameter memunculkan peringatan PHP. Peringatan ini muncul sebelum kode aplikasi berjalan dan tidak membocorkan path. Di server online, `display_errors` memang harus mati (`05` bagian 4 langkah 5).
- **Login gagal berulang:** 30 kali login salah tidak dikunci. Batas percobaan login sudah tercatat sebagai rencana P3 di `05` bagian 5.
- **Port dan jumlah jenis:** URL dengan port 99999 diterima, dan jumlah jenis indikator yang berbeda dari jumlah nilainya juga diterima. Yang kedua hanya bisa terjadi lewat request yang sengaja diubah, dan keduanya tidak merusak data.

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-154 | FR-11, FR-12 | Nama kategori dan kanal dirapikan sebelum disimpan | Tambah kategori `  BB` + zero-width space + `  Kategori` + NBSP + ` 154 `, lalu `BB Kategori` + NBSP + `154`; tambah kanal `Media  sosial` (dua spasi) | Kategori tersimpan sebagai "BB Kategori 154". Tambahan kedua ditolak "Nama kategori sudah ada.", kanal ditolak "Nama kanal sudah ada.", dan hanya ada 1 kanal Media sosial | Sesuai harapan | Lulus |
| TC-155 | FR-11, FR-12 | Nama kategori dan kanal "Lainnya" tidak bisa diganti | Edit kategori dan kanal "Lainnya" menjadi `Lain-lain`; Edit kategori menjadi `lainnya` dengan deskripsi yang sama; buka form Edit "Lainnya" dan kanal Email | Dua yang pertama ditolak "Nama "Lainnya" tidak bisa diganti.". `lainnya` tersimpan sebagai "Lainnya". Nama di database tetap "Lainnya". Kolom Nama terkunci (`readonly`) hanya di form "Lainnya" | Sesuai harapan | Lulus |
| TC-156 | FR-02, NFR-07 | Kronologi berisi karakter tak terlihat saja | Lapor dengan kronologi 12 zero-width space, lalu 12 NBSP | Keduanya ditolak "Kronologi wajib diisi (minimal 10 karakter)." dan jumlah laporan tidak bertambah | Sesuai harapan | Lulus |
| TC-157 | FR-02, FR-03 | Laporan yang sama tidak tersimpan dua kali dari browser yang sama | Browser baru mengirim laporan yang sama dua kali; lalu kronologi diubah sedikit; lalu browser lain mengirim isi yang sama | Kiriman kedua dibuka di halaman kode tiket dengan kode yang sama dan pesan "Laporan dengan isi yang sama sudah terkirim ...". Laporan tersimpan 1, lalu 2 (isi berbeda), lalu 3 (browser lain) | Sesuai harapan. Di peramban, Back lalu Kirim kini kembali ke kode tiket yang sama (LP-D73TNFQ9) dengan pesan tersebut | Lulus |

**Hasil:** skrip 138 dari 138 lulus pada data awal, lalu database diimpor ulang. **Total 157 tercatat, 1 dicabut, 156 berlaku, 156 lulus.**

### Catatan

- **Uji kepekaan:** empat berkas versi sebelum perbaikan (`lapor.php`, `includes/helpers.php`, `admin/kategori_form.php`, `admin/kanal_form.php`) dipasang sementara. Tepat TC-154 sampai TC-157 yang gagal (134 dari 138), lalu berkas dikembalikan dan database diimpor ulang.
- **Cara mencegah laporan kembar:** penanda acak tersembunyi di formulir dicoba lebih dulu, tetapi tidak cukup. Setelah Back, peramban memuat ulang halaman sehingga penandanya baru, sedangkan isian teks dipulihkan. Karena itu dipakai sidik isi laporan di server, yang tidak bergantung pada cara peramban menyimpan halaman.
- **Batasan:** laporan kembar hanya dicegah dari browser yang sama, karena pembandingnya adalah laporan terakhir di session. Laporan berisi sama dari browser lain tetap diterima, sebab dua orang bisa menerima pesan phishing yang sama persis. Jika pelapor mengirim isi yang sama lebih dari 10 menit kemudian, ia diarahkan ke halaman kode tiket yang sudah kedaluwarsa dan diminta memakai kode yang sudah disimpan.
- Skrip uji kacau tidak dimasukkan ke repo. Kasus yang berguna sudah menjadi TC-154 sampai TC-157.
- `01` (FR-02, FR-11, FR-12), `02b` (P3, A8–A11), dan `05` bagian 6 diperbarui. Laporan (2.2, 5.3, 5.5, 7.1) diperbarui dan PDF dicetak ulang. Slide `LaPhish_Presentasi_v21.pptx` (angka di slide 12); v20 dipindah ke `docs/presentasi/arsip/`.

## 40. Uji keamanan terarah (2026-12-04)

Setelah uji pengguna sembarangan, serangan yang umum dicoba secara terarah: XSS, CSRF, clickjacking, dan aksi admin lewat GET. SQL injection sudah diuji sebelumnya (TC-52 dan bagian 39).
- **XSS:** penanda berisi `<svg onload>`, `<script>`, `<img onerror>`, dan pemecah atribut `" onmouseover="` dikirim ke 15 tempat yang langsung menampilkan isian lagi (Cek, Lacak, Lapor saat prefill dan galat, login, filter daftar admin, form admin yang galat). Penanda yang sama disimpan di kronologi, nama pelapor, URL indikator, catatan status, catatan indikator, nama dan deskripsi kategori, serta nama kanal, lalu 17 halaman publik dan admin dibuka. Tidak ada yang tampil mentah, dan bentuk ter-escape-nya ada di halaman. Dijadikan tes tetap TC-158.
- **Aksi lewat GET:** semua penulisan data hanya ada di dalam blok POST, dan Keluar lewat GET tidak mengeluarkan admin.
- **CSRF dan clickjacking** diuji di peramban dengan halaman jebakan "Klaim hadiah" yang disajikan server PHP lokal di port 8099. Halaman itu berisi form tersembunyi yang menghapus laporan dan iframe ke dashboard admin. Halaman dibuka dari dua alamat. `localhost:8099` adalah situs lain bagi peramban. `127.0.0.1:8099` adalah situs yang sama dengan alamat berbeda, meniru subdomain lain di domain kampus.

| No | Temuan | Penanganan |
|---|---|---|
| 1 | Perlindungan CSRF hanya cookie `SameSite=Lax`. Dari `localhost:8099` laporan 113 tidak terhapus, tetapi dari `127.0.0.1:8099` laporan 112 (LP-RTLW8GDL) terhapus dengan pesan "berhasil dihapus". Jika aplikasi dipasang di `laphish.kampus.ac.id`, halaman lain di `*.kampus.ac.id` bagi peramban termasuk situs yang sama | Diperbaiki: `includes/init.php` menolak POST yang header `Origin`-nya bukan host dan port aplikasi ini (403, "Permintaan ditolak"), sebelum session dibuka. Skema tidak dibandingkan, karena di balik proxy HTTPS server bisa melihat http. Tanpa `Origin` (peramban sangat lama, skrip uji), perlindungannya tetap SameSite |
| 2 | Situs lain bisa memaksa admin keluar (terbukti dua kali). Kiriman dari `localhost:8099` datang tanpa cookie, aplikasi membuka session baru, dan cookie barunya menimpa cookie admin. Data tidak berubah, tetapi komentar di `includes/layout_admin_atas.php` yang menyebut hal ini tidak mungkin ternyata keliru | Tertutup oleh perbaikan 1: kiriman ditolak sebelum session dibuka, jadi tidak ada cookie baru. Komentar diperbaiki |
| 3 | Halaman bisa dimuat di iframe situs lain (clickjacking). Dari situs lain, iframe hanya menampilkan halaman login (cookie tidak ikut). Dari situs yang sama, dashboard admin tampil dalam keadaan login, sehingga klik admin bisa dikelabui | Diperbaiki: semua halaman mengirim `X-Frame-Options: DENY` dan `Content-Security-Policy: frame-ancestors 'none'` |

| ID | Kebutuhan | Skenario | Data uji | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|
| TC-158 | NFR-02 | XSS tersimpan | Lapor dengan penanda di kronologi, nama pelapor, dan URL indikator; catatan status admin; kategori dengan penanda pemecah atribut di deskripsi | Penanda tidak muncul mentah di Lacak, detail dan daftar laporan admin, dan form Lapor; bentuk ter-escape-nya ada | Sesuai harapan | Lulus |
| TC-159 | NFR-04 | POST dari alamat lain ditolak | Admin yang masuk mengirim hapus laporan dengan `Origin: http://127.0.0.1:8099`, Keluar dengan `Origin: http://situs-lain.example`, dan Cek dengan `Origin: null`; lalu Cek dengan `Origin` alamat aplikasi | Tiga kiriman pertama ditolak 403 "Formulir ini dikirim dari situs lain, jadi tidak diproses." tanpa `Set-Cookie`; laporan tetap ada dan admin tetap masuk. `Origin` sendiri diterima (200) | Sesuai harapan. Di peramban, jebakan dari kedua alamat ditolak 403, admin tetap masuk, dan Simpan status dari aplikasi sendiri tetap berhasil | Lulus |
| TC-160 | NFR-04 | Header anti-iframe | Beranda, Lapor, login admin, dan dashboard | Keempatnya mengirim `X-Frame-Options: DENY` dan `Content-Security-Policy: frame-ancestors 'none'` | Sesuai harapan. Di peramban, iframe di halaman jebakan kosong | Lulus |

**Hasil:** skrip 141 dari 141 lulus pada data awal, lalu database diimpor ulang. **Total 160 tercatat, 1 dicabut, 159 berlaku, 159 lulus.**

### Catatan

- **Uji kepekaan:** `includes/init.php` versi sebelum perbaikan dipasang sementara. TC-159 dan TC-160 gagal (139 dari 141), lalu berkas dikembalikan dan database diimpor ulang. TC-158 juga lulus di kode lama, karena XSS memang sudah aman; tes ini menjaga agar tidak mundur.
- Skrip uji meniru header `Origin` yang dikirim peramban. Aturan SameSite dijalankan oleh peramban, bukan curl, jadi bagian itu hanya diuji di peramban.
- Klien uji di `tests/uji_blackbox.php` kini bisa mengirim header tambahan dan membaca header respons.
- Token CSRF per formulir tetap di rencana P2 (`05` bagian 5), sebagai lapisan untuk peramban yang tidak mengirim `Origin`.
- Catatan klik ganda di bagian 11 dilengkapi: sejak TC-157 laporan berisi sama dari browser yang sama sudah ditolak di server.
- Halaman jebakan dan server ujinya tidak dimasukkan ke repo.
- `01` (NFR-04), `03` bagian 6, `05` bagian 5 (P2), README (keamanan dasar), dan skrip demo diperbarui. Laporan (2.3, 4.4, 5.3, 5.5, 6.3, 7.1, 7.2) diperbarui dan PDF dicetak ulang (83 halaman, sebelumnya 81). Slide `LaPhish_Presentasi_v22.pptx` (angka di slide 12); v21 dipindah ke `docs/presentasi/arsip/`.