# Permintaan Perubahan (dari simulasi penguji, 2026-12-03)

Daftar masalah yang ditemukan saat simulasi tanya jawab dengan penguji. Setiap butir berisi masalahnya, pilihan perbaikan, dan pilihan yang disarankan. Status diubah setelah diputuskan. Hasil uji perubahan yang sudah dikerjakan ada di `04_pengujian.md` bagian 12.

| ID | Halaman | Ringkasan | Status |
|---|---|---|---|
| PP-01 | Cek | Catatan peringatan per domain di bawah legenda terbaca seperti keterbatasan | Selesai (2026-12-03), pilihan disarankan |
| PP-02 | Detail laporan admin | Kotak centang "Tandai juga indikator" dan teks bantuan membuat form ubah status ramai | Selesai (2026-12-03), pilihan disarankan |
| PP-03 | Dashboard admin | Rekap hanya berupa tabel angka, belum ada grafik | Selesai (2026-12-03), pilihan (a) dengan SVG buatan PHP |
| PP-04 | Indikator admin | Alasan tombol Hapus nonaktif tidak terlihat di halaman | Selesai (2026-12-03), pilihan disarankan |
| PP-05 | Detail laporan admin | Terlalu banyak informasi dan tombol setara, admin tidak tahu urutan kerjanya | Selesai (2026-12-03), keempat langkah |

## PP-01 Catatan peringatan per domain di halaman Cek

- **Masalah:** di bawah legenda "Arti setiap hasil" ada paragraf tentang peringatan per domain dan pengecualiannya (pemendek tautan, Google Forms). Pengunjung membacanya sebagai pengakuan kekurangan, padahal isinya penjelasan fitur. Peringatan itu sendiri sudah menjelaskan dirinya saat muncul di hasil ("N alamat lain di domain ... sudah terverifikasi phishing").
- **Pilihan:** (a) hapus paragraf dari halaman, penjelasan tetap ada di `04_pengujian.md` bagian 10 dan laporan 5.5; (b) pertahankan tetapi dipendekkan.
- **Disarankan:** (a). Penjelasan teknis cukup di dokumen, dan pesan di hasil sudah cukup bagi pengunjung.
- **Dampak:** `cek.php` (satu paragraf), teks TC yang memeriksa paragraf itu jika ada, gambar 4.3 diambil ulang.

## PP-02 Kotak centang di form ubah status

- **Fungsi kotak centang:** saat status diubah ke Valid, indikator yang masih "Belum" ikut ditandai Phishing (Tidak valid: Bukan phishing). Tanpa ini, laporan bisa Valid sementara Cek masih menampilkan "masih ditinjau" (temuan TC-87, TC-88).
- **Masalah:** tiga baris teks kecil berturut-turut (bantuan catatan, label kotak centang yang panjang, peringatan "Satu indikator bisa dipakai laporan lain"). Teks "tampil ke pelapor" juga muncul dua kali (placeholder dan teks bantuan). Kotak centang selalu tampil, walau statusnya Ditinjau atau semua indikator sudah diverifikasi.
- **Pilihan:** (a) kotak centang hanya tampil jika status Valid atau Tidak valid dipilih dan masih ada indikator "Belum", labelnya dipendekkan dan menyebut jumlah ("Tandai juga 2 indikator "Belum" sebagai Phishing"), teks bantuan ganda dihapus; (b) kotak centang dihapus, admin memverifikasi indikator satu per satu dan pengingat yang sudah ada tetap tampil; (c) dipindah menjadi tombol "Tandai semua yang Belum" di kartu Indikator.
- **Disarankan:** (a). Fungsinya tetap, tetapi hanya muncul saat relevan. Tanpa JavaScript kotak centang tetap tampil seperti sekarang.

## PP-03 Grafik di dashboard

- **Pertanyaan penguji:** jumlah phishing per bulan lebih mudah dipahami sebagai grafik garis, tabel lain juga bisa dibuat grafik, dan kartu atas menjadi kartu metrik.
- **Keadaan sekarang:** grafik sengaja di luar lingkup fase ini (`01_analisis_kebutuhan.md`, batasan: "Grafik di dashboard. Fase ini memakai kartu dan tabel angka"). Kartu atas sudah berupa kartu metrik (angka besar per status).
- **Catatan definisi:** tabel per bulan sekarang menghitung laporan **masuk**, bukan laporan yang terbukti phishing (Valid). Grafik "jumlah phishing per bulan" perlu disepakati dulu: laporan masuk, atau laporan Valid menurut bulan masuk.
- **Pilihan:** (a) grafik garis per bulan (laporan masuk dan laporan Valid), grafik batang mendatar untuk kategori dan kanal, tabel angka tetap ada di bawahnya sebagai alternatif teks; (b) tetap tabel. Cara membuat grafik: Chart.js disimpan lokal (library baru, sekitar 200 KB, perlu persetujuan) atau SVG yang dibuat PHP (tanpa library, kode lebih panjang).
- **Disarankan:** (a) dengan SVG buatan PHP jika ingin tanpa library, atau Chart.js lokal jika ingin cepat dan interaktif. Pie chart tidak disarankan untuk 6 kategori karena sulit dibandingkan.
- **Dampak:** mengubah batasan di dokumen 01, mockup A2 di 02b, laporan Bab 3 dan 4, gambar 4.5, dan menambah kasus uji.
- **Keputusan (2026-12-03):** grafik garis dua seri (laporan masuk dan laporan Valid menurut bulan masuk), batang mendatar CSS untuk kategori dan kanal, kartu atas tetap. SVG dibuat PHP tanpa library. Tabel angka tidak dipertahankan di bawah grafik: angka sudah tertulis di setiap titik dan batang, dan seluruh data grafik ditulis sebagai kalimat di `<p class="visually-hidden">` (tidak tampil di layar, tetapi dibacakan pembaca layar). Bulan berjalan tidak digambar karena di awal bulan garisnya akan terlihat anjlok. Diuji dengan TC-101 dan TC-102.
- **Lanjutan (2026-12-03), setelah hasilnya ditinjau:** (A) grafik dibuat satu baris penuh, kategori dan kanal di baris kedua; judul kartu menyebut isinya; subjudul dan catatan abu-abu diganti satu kalimat ringkasan bulan terakhir yang dihitung dari database. (B) Data contoh diperbesar menjadi 116 laporan (Desember 2025 sampai November 2026) dengan jumlah per bulan yang naik, dan grafik menjadi 12 bulan. Hasil uji di `04_pengujian.md` bagian 12.
- **Lanjutan kedua (2026-12-03), dari kritik desain:**
  - (C) Grafik: sumbu Y dihapus karena setiap titik sudah berangka. Nama seri ditulis di ujung garis, jadi pembaca tidak perlu mencocokkan legenda (legenda kecil hanya di layar di bawah 576 px). Periode menjadi subjudul ("Desember 2025 sampai November 2026"). Kalimat ringkasan bulan terakhir dihapus karena mengulang angka yang sudah ada di grafik. Titik Valid di bulan yang masih punya laporan Baru atau Ditinjau digambar belah ketupat abu, dengan satu keterangan "Belum final" di bawah grafik.
  - (D, lalu opsi A) Empat kartu status digabung menjadi satu kartu "Total laporan" yang dibagi dua kelompok. "Perlu tindakan" berisi Baru dan Ditinjau, ditambah umur laporan tertua yang belum diputuskan. "Sudah diputuskan" berisi Valid dan Tidak valid. Setiap status muncul sekali, sebagai tautan ke daftar laporan dengan filter status itu. Langkah D sempat memakai batang komposisi dan pil per status, tetapi status jadi tertulis dua kali dan labelnya jauh dari batangnya.
  - (Rekomendasi 1 sampai 3) Setiap status menjadi satu baris berbatang dengan label menempel pada batangnya. Batang kategori dan kanal yang tertinggi digelapkan dan namanya ditebalkan, sedangkan yang lain abu. "Lainnya" selalu di akhir dan tidak ikut disorot, karena bukan kategori yang bisa ditindaklanjuti.
  - Judul kartu kategori dan kanal dipersingkat menjadi "Laporan menurut kategori" dan "Laporan menurut kanal", dengan subjudul "Dari 116 laporan" sebagai pengganti "(semua status)".
  - Diuji dengan TC-101 dan TC-102 yang diubah, serta TC-103 yang baru.

## PP-04 Indikator yang tidak bisa dihapus

- **Aturannya:** indikator yang masih menjadi bukti laporan (kolom "Laporan" lebih dari 0) tidak bisa dihapus, agar setiap laporan tetap punya minimal satu indikator (FR-13, FK RESTRICT). Yang bisa dihapus hanya indikator dengan 0 laporan: dibuat admin sendiri, atau laporannya sudah dihapus. Jika ternyata aman, indikator cukup ditandai "Bukan phishing".
- **Sudah ada di dokumen:** `01_analisis_kebutuhan.md` FR-13, `02a_desain_database.md` (aturan RESTRICT), `02b_mockup.md` A6, `05_deploy_pemeliharaan.md` (kapan indikator bisa dihapus).
- **Masalah:** di halaman, alasannya hanya ada di `title` tombol nonaktif. Teks itu hanya muncul saat kursor diarahkan, tidak muncul di layar sentuh, dan tombol nonaktif tidak bisa dicapai dengan keyboard. Admin baru melihat tombol abu tanpa penjelasan.
- **Pilihan:** (a) satu kalimat di atas tabel ("Indikator yang masih dipakai laporan tidak bisa dihapus. Tandai "Bukan phishing" jika aman."); (b) tombol nonaktif diganti teks kecil "Dipakai N laporan"; (c) keduanya.
- **Disarankan:** (b). Penjelasan muncul tepat di baris yang bersangkutan, dan tidak ada tombol mati yang membingungkan.
- **Lanjutan (2026-12-03), setelah hasilnya ditinjau:**
  - **Putaran kedua.** Teks "Dipakai N laporan" berulang di hampir setiap baris (75 dari 77 indikator), dan isi kolom aksi tidak sejajar. Teks itu diganti satu kalimat di atas tabel, dan tombol Hapus hanya muncul di baris dengan 0 laporan. Hasilnya, isi dan lebar kolom aksi tetap berubah antarbaris dan antarhalaman.
  - **Putaran ketiga (keputusan akhir).** Tabel hanya berisi tombol Edit di setiap baris. Hapus pindah ke bagian bawah halaman Edit indikator, dipisah garis dari tombol Simpan. Indikator yang belum dipakai laporan mendapat tombol "Hapus indikator" dengan dialog konfirmasi. Indikator yang dipakai mendapat kalimat "Dipakai N laporan, jadi tidak bisa dihapus. Jika ternyata aman, ubah verifikasinya menjadi Bukan phishing."
  - **Alasan putaran ketiga.** Hapus adalah tindakan langka yang tidak bisa dibatalkan, jadi satu langkah tambahan justru melindungi. Kalimat di atas tabel juga dihapus.
  - **Yang tidak berubah.** Pemroses hapus tetap di `admin/indikator.php`, dan database tetap menolak lewat RESTRICT. Kategori dan Kanal juga tidak diubah, karena Edit dan Hapus sudah ada di setiap barisnya.
  - Diuji dengan TC-44 dan TC-45 yang diperluas.

## PP-05 Detail laporan terlalu padat

- **Masalah utama:** pada satu layar ada 4 sampai 6 tombol ungu penuh yang setara (satu "Simpan" per indikator dan "Simpan status"), metadata (tanggal masuk, terakhir diedit) sama menonjolnya dengan kronologi, dan form ubah status di kanan atas menarik mata sebelum admin membaca buktinya. Urutan kerja (baca kronologi, periksa indikator, tentukan status) tidak terlihat dari tata letaknya.
- **Pilihan perbaikan:** lihat kritik desain di percakapan 2026-12-03. Ringkasnya: (1) satu tombol utama per halaman, tombol Simpan indikator menjadi tombol garis; (2) metadata diringkas ke satu baris di bawah judul, kronologi menjadi isi utama; (3) form status dirapikan bersama PP-02; (4) kolom nilai indikator diberi ruang lebih agar alamat tidak terpotong di tengah kata.
- **Disarankan:** dikerjakan bertahap, dimulai dari (1) dan (3) karena paling besar dampaknya dan paling kecil perubahannya.
