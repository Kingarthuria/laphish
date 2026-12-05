# Skrip presentasi dan live demo LaPhish

Durasi sasaran sekitar 15 menit: bagian 1 (2 menit), bagian 2 (5 menit), bagian 3 (8 menit). Urutan mengikuti deskripsi tugas dosen. Nilai contoh di bawah diambil dari data di `database/laphish.sql`.

## Persiapan (30 menit sebelum tampil)

1. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Impor ulang `database/laphish.sql` lewat phpMyAdmin (tab Import) agar data bersih: 124 laporan, 86 indikator.
3. Pastikan `includes/config.php` ada, lalu buka `http://localhost/laphish/`.
4. Buka slide `docs/presentasi/LaPhish_Presentasi_v23.pptx` (dipakai di bagian 1, bagian 2, dan pembuka bagian 3), lalu siapkan empat tab browser:
   - Aplikasi publik: `http://localhost/laphish/`
   - Admin: `http://localhost/laphish/admin/` (akun demo ada di README)
   - phpMyAdmin, database `laphish`
   - Laporan PDF (untuk bagian 2, jika ada tabel yang perlu ditunjukkan lebih rinci)
5. Perbesar zoom browser (Ctrl + plus) agar terbaca dari belakang kelas, **maksimal 150%**. Di zoom 200% pada laptop 1366 px, lebar efektif turun di bawah 768 px dan sidebar admin berubah menjadi laci dengan tombol menu (fitur layar kecil, TC-74).
6. Muat ulang tiap tab sekali dengan **Ctrl + F5** agar browser memakai CSS dan JS terbaru.
7. Data contoh berakhir November 2026, dan grafik dashboard menampilkan 12 bulan penuh terakhir. Jika demo berlangsung setelah Desember 2026, bulan di ujung kanan grafik akan kosong. Tanggal di `database/laphish.sql` perlu digeser lebih dulu, misalnya semua tanggal dimajukan dengan selisih bulan yang sama.
8. Cadangan jika demo gagal: slide 11, tangkapan layar di Bab 4.5 laporan, dan skrip `tests/uji_blackbox.php`.

## Bagian 1: Pengenalan dan nilai manfaat (2 menit, slide 1 sampai 4)

- **Latar belakang:** peringatan phishing di kampus hanya beredar di grup chat, cepat tenggelam, tidak bisa dicari ulang, dan pelapor tidak tahu laporannya ditangani atau tidak.
- **Tujuan dan pengguna:** pengunjung (mahasiswa, dosen, staf) melapor, mengecek, dan melacak. Admin unit TI mengelola dan memantau.
- **Nilai manfaat:** satu database terpusat, cek tautan sebelum diklik, status laporan bisa dilacak dengan kode tiket, dashboard rekap otomatis, tautan berbahaya ditampilkan *defanged* sehingga tidak bisa diklik. Rujukan: Bab 1.4.

## Bagian 2: Tahapan SDLC (5 menit, sekitar 1 menit per tahap)

| Tahap | Yang disampaikan | Slide | Rujukan laporan |
|---|---|---|---|
| 1. Planning dan analisis kebutuhan | Ruang lingkup, 13 kebutuhan fungsional, 10 non-fungsional | 5 | Bab 2 |
| 2. System dan database design | Mockup, ERD 8 tabel, relasi PK/FK, normalisasi sampai 3NF | 6 sampai 8 | Bab 3 |
| 3. Implementation | Struktur folder, PHP native + PDO, koneksi di `includes/db.php`, kredensial di `config.php` | 9 sampai 11 | Bab 4 |
| 4. Testing | Tabel Black-Box: 160 kasus tercatat, 1 dicabut, 159 berlaku, 159 lulus. Skrip otomatis 141 kasus HTTP, 141 lulus. Termasuk perbaikan hasil tinjauan QA (Bab 5.5) | 12 | Bab 5 |
| 5. Deployment dan maintenance | Rencana shared hosting berbayar. Hosting gratis diuji dan gagal karena hak CREATE VIEW ditolak | 13 dan 14 | Bab 6 |

## Bagian 3: Live demo (8 menit)

Tampilkan slide 15 sebentar sebagai urutan demo (A sampai F), lalu pindah ke browser.

### A. Read: fitur Cek (publik, buka halaman Cek)

| Jenis | Nilai yang diketik | Hasil yang ditunjukkan |
|---|---|---|
| URL | `HTTPS://WWW.Portal-Mahasiswa-Update.example/verifikasi/` | Terverifikasi phishing. Tunjukkan bahwa huruf besar, `www`, dan garis miring akhir dinormalisasi |
| URL | `siakad-login.example/masuk` | Tercatat, masih ditinjau |
| URL | `portal-akademik.example/info` | Sudah diperiksa, tidak terbukti phishing |
| URL | `https://www.gunadarma.ac.id/` | Sudah diperiksa, tidak terbukti phishing. Ini kanal resmi kampus yang asli; email `mediacenter@gunadarma.ac.id` dan telepon `(021) 78881112` memberi hasil yang sama |
| URL | `portal-mahasiswa-update.example/login` | Belum ada data, tetapi ada peringatan merah: alamat lain di domain yang sama sudah terverifikasi phishing |
| URL | `contoh-baru.example/promo` | Belum ada data, lalu klik **Laporkan nilai ini** |

Sebutkan: alamat tampil *defanged* dan tidak pernah menjadi tautan.

### B. Create: kirim laporan

Dari tombol "Laporkan nilai ini", formulir terisi indikator pertama. Lengkapi:
- Kanal: WhatsApp. Kategori: Pencurian akun. Tanggal kejadian: hari ini.
- Kronologi: "Pesan WhatsApp berisi promo dan meminta login di tautan."
- Tambah satu indikator: jenis Nomor, `0812-0000-5555`.
- Nama dan email **dikosongkan** (laporan anonim).

Setelah kirim, klik **Salin kode** (atau catat kode tiket yang tampil). Pindah ke phpMyAdmin dan jalankan satu per satu:

```sql
SELECT * FROM reports ORDER BY report_id DESC LIMIT 1;
SELECT * FROM indicators ORDER BY indicator_id DESC LIMIT 2;
SELECT * FROM report_indicators ORDER BY report_id DESC LIMIT 2;
SELECT * FROM status_histories ORDER BY history_id DESC LIMIT 1;
```

Yang ditunjukkan: `reporter_id` kosong (anonim), dua indikator baru dalam bentuk ternormalisasi, dan satu baris status `baru` dengan `admin_id` kosong. Semuanya tersimpan dalam satu transaksi.

### C. Read: fitur Lacak

Tempel kode tiket di halaman Lacak. Status "Baru" tampil. Buka "Lihat laporan saya" untuk memperlihatkan kronologi dan indikator *defanged* tanpa identitas pelapor.

### D. Update: sebagai admin

1. Masuk ke halaman admin (akun demo ada di README). Buka **Laporan**, cari kode tiket tadi, buka detailnya.
2. **Ubah status** menjadi Ditinjau, isi catatan "Sedang diperiksa", lalu simpan. Di phpMyAdmin:
   ```sql
   SELECT * FROM status_histories WHERE report_id = (SELECT MAX(report_id) FROM reports);
   ```
   Hasilnya **dua baris**: riwayat tidak ditimpa, status baru ditambahkan. Status terkini dibaca lewat view `v_report_status`.
3. **Verifikasi cepat** indikator URL menjadi Phishing. Di phpMyAdmin, baris itu di `indicators` kini punya `verification_status`, `verified_by`, dan `verified_at`.
4. Kembali ke halaman Cek, ketik ulang `contoh-baru.example/promo`. Hasilnya kini Terverifikasi phishing.
5. **Ubah kategori dan kanal** laporan itu. Kolom `updated_at` terisi. Jelaskan bahwa tanggal dan kronologi sengaja dikunci agar isi laporan tidak bisa dimanipulasi.
6. Buka Lacak lagi: catatan admin tampil di riwayat.

### E. Delete dan integritas relasi

1. **Delete biasa:** menu Kategori, tambah kategori "Uji Demo" (Create), ubah namanya (Update), lalu hapus (Delete). Berhasil karena belum dipakai laporan.
2. **RESTRICT:** coba hapus kategori "Pencurian akun". Ditolak dengan pesan "masih dipakai N laporan". Hal yang sama berlaku untuk kanal dan indikator.
3. **CASCADE:** hapus laporan yang tadi dibuat. Di phpMyAdmin:
   ```sql
   SELECT COUNT(*) FROM status_histories WHERE report_id = <id laporan tadi>;      -- 0
   SELECT COUNT(*) FROM report_indicators WHERE report_id = <id laporan tadi>;     -- 0
   SELECT * FROM indicators ORDER BY indicator_id DESC LIMIT 2;                    -- indikator tetap ada
   ```
   Riwayat dan penghubung ikut terhapus, indikator tetap tersimpan sebagai data keamanan. Jika laporan tadi mengisi email yang tidak dipakai laporan lain, baris pelapornya juga hilang (pesan sukses menyebut "dan data pelapornya").

   Pesan sukses juga menulis "1 indikator berstatus Belum kini tidak punya laporan ...": nomor `0812-0000-5555` belum diverifikasi, dan setelah laporannya dihapus Cek nomor itu masih menjawab "Tercatat, masih ditinjau". Jelaskan bahwa aplikasi tidak menghapusnya otomatis, karena admin juga bisa menambah indikator tanpa laporan; admin yang memutuskan lewat menu Indikator (saring status Belum).

### F. Dashboard (penutup demo)

Buka Dashboard, lalu tunjukkan lonjakan di bulan Maret 2026: 14 laporan masuk, tetapi yang terbukti phishing tetap 5. Delapan dari sembilan laporan sisanya ternyata kanal resmi kampus (skenario fiktif), jadi lonjakan laporan tidak selalu berarti lonjakan serangan. Setelah itu cocokkan angkanya dengan database:

```sql
SELECT status, COUNT(*) FROM v_report_status GROUP BY status;
```

## Penutup

Kembali ke slide 16: tautan repo, laporan PDF, dan file SQL.

## Setelah tampil

Impor ulang `database/laphish.sql` untuk mengembalikan data awal.

## Perkiraan pertanyaan dan jawaban singkat

| Pertanyaan | Jawaban |
|---|---|
| Kenapa status tidak disimpan di tabel laporan? | Agar riwayat tidak hilang dan tidak ada data ganda. Status terakhir dibaca lewat view. |
| Bagaimana mencegah SQL injection? | Semua kueri memakai PDO prepared statement dengan `EMULATE_PREPARES = false`. |
| Bagaimana mencegah XSS? | Semua output melewati `htmlspecialchars` lewat fungsi `e()`. |
| Kenapa tautan tidak bisa diklik? | Ditampilkan *defanged* (`hxxp`, `[.]`) agar orang tidak tak sengaja membukanya. |
| Apakah hasil "Belum ada data" berarti aman? | Tidak. Pencocokan persis setelah normalisasi. Jika alamat lain di domain yang sama sudah terverifikasi phishing, hasilnya diberi peringatan, kecuali layanan bersama seperti pemendek tautan. Domain tiruan yang hanya mirip tetap tidak terdeteksi. |
| Kenapa pengunjung tidak perlu login, padahal untuk kampus? | "Kampus" menjelaskan target pengguna, bukan pembatasan akses. Cek harus cepat saat orang ragu sebelum mengklik, korban yang akunnya baru dicuri tetap bisa melapor, dan lapor tanpa identitas mendorong orang melapor. Yang mengubah data (admin) wajib login, dan setiap laporan diverifikasi admin. Risikonya laporan sampah, dan pembatasan kiriman sudah direncanakan (Bab 6.3, Tabel 6.4 butir P4). |
| Kenapa admin tidak bisa mengubah kronologi? | Itu keterangan pelapor. Admin hanya mengoreksi klasifikasi, dan laporan yang tidak layak dihapus atau diberi status Tidak valid. |
| Apa kelemahan aplikasinya? | Belum ada batas percobaan login dan Lacak, serta jejak audit perubahan. Kiriman form dari alamat lain sudah ditolak (cek `Origin`); token CSRF per formulir masih rencana lapisan tambahan. Semuanya sudah direncanakan: token CSRF dan batas percobaan di Bab 6.3 (Tabel 6.4), jejak audit di Bab 6.5. |
| Bagaimana tampilannya di layar ponsel? | Di bawah 768 px sidebar admin menjadi laci geser yang dibuka lewat tombol menu, dan ditutup lewat tombol silang, klik di luar laci, atau Escape. Halaman tidak melebar ke samping. Diuji di TC-58 dan TC-74. |
| Kenapa tidak di-deploy gratis? | Diuji di hosting gratis dan gagal karena hak CREATE VIEW ditolak. Desain database tidak diubah demi hosting. |
