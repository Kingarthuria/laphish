# Tahap 2b: Rancangan Antarmuka (Wireframe)

Proyek: **LaPhish: Lapor dan Cek Phishing di Kampus**
Dasar: kebutuhan di `01_analisis_kebutuhan.md` dan desain di `02a_desain_database.md`.

Rancangan dibuat dua tingkat, keduanya sebagai file HTML statis di folder `docs/mockup/`. Untuk laporan PDF, setiap halaman cukup di-screenshot dari browser.

1. **Wireframe (lo-fi):** abu-abu, hanya menunjukkan tata letak dan isi.
2. **Mockup (hi-fi):** memakai warna, font, ikon, dan gaya Bootstrap sesuai panduan visual di bagian 0. Menjadi acuan langsung untuk implementasi.

| File | Isi | Status |
|---|---|---|
| `docs/mockup/publik.html` | Wireframe 5 halaman publik (P1–P5) | Rancangan tahap desain (2026-11-20). Catatan yang sudah tidak berlaku ada di bawah tabel perbedaan |
| `docs/mockup/admin.html` | Wireframe 11 halaman admin (A1–A11) | Rancangan tahap desain (2026-11-20). Catatan yang sudah tidak berlaku ada di bawah tabel perbedaan |
| `docs/mockup/hifi_publik.html` | Mockup hi-fi halaman publik (P1–P5) | Rancangan tahap desain. Dibangun ulang 2026-11-21 mengikuti tampilan saat itu (arah desain A). Tidak diubah setelah itu; perbedaannya di tabel di bawah |
| `docs/mockup/hifi_admin.html` | Mockup hi-fi halaman admin (A1–A11) | Rancangan tahap desain. Dibangun ulang 2026-11-21 mengikuti tampilan saat itu (arah desain A). Tidak diubah setelah itu; perbedaannya di tabel di bawah |
| `docs/mockup/aset/` | Salinan beku `app.css`, `app.js`, dan `bedah_alamat.js` per 2026-11-22 | Dipakai kedua mockup hi-fi, agar tampilannya tetap sama dengan gambar mockup di laporan walaupun CSS dan JS aplikasi berubah. Bootstrap, ikon, dan font tetap diambil dari `assets/vendor/` |

### Perbedaan mockup hi-fi dan aplikasi akhir

Gambar mockup di laporan (`docs/laporan/img/mockup_*.png`) diambil pada 2026-11-22. Perubahan sesudahnya dikerjakan langsung di aplikasi dan tidak digambar ulang di mockup, agar mockup tetap menjadi catatan tahap desain. Tampilan akhir ada di tangkapan layar aplikasi (`docs/laporan/img/app_*.png`, Bab 4 laporan).

| Bagian | Di mockup (22 November 2026) | Di aplikasi akhir | Rujukan |
|---|---|---|---|
| Lencana status (semua halaman) | Kapsul berwarna penuh, teks putih | Sudut 4 px, latar warna muda, teks gelap warna status | Bagian 0, riwayat 2026-12-03 |
| P3 Laporan terkirim | Kode tiket tanpa tombol salin | Tombol "Salin kode" di samping kode tiket (tersembunyi tanpa JavaScript) | `04_pengujian.md` bagian 9, TC-107 |
| P4 Cek | Empat varian hasil | Ditambah peringatan per domain jika alamat lain di domain pemilik yang sama sudah terverifikasi phishing, juga saat mengecek email | `04_pengujian.md` bagian 9, TC-93 sampai TC-95 dan TC-129 |
| A2 Dashboard | Lima kartu (total dan empat status), tiga tabel angka (kategori, kanal, bulan) dengan penanda kuning | Satu kartu ringkasan (Perlu tindakan dan Sudah diputuskan), grafik garis 12 bulan, batang per kategori dan kanal | TC-101 sampai TC-103 |
| A4 Detail laporan | Tabel keterangan di atas indikator (termasuk "Belum pernah diedit"), tombol Simpan indikator ungu penuh | Baris data ringkas di bawah judul, kronologi di atas indikator, tombol Simpan indikator bergaris. Ditambah pengingat (indikator "Belum", dan laporan Tidak valid berindikator Phishing), kotak centang "Tandai juga indikator", dan baris "Ditulis pelapor" | TC-87, TC-88, TC-106, TC-108 |
| A6 dan A7 Indikator | Tombol Edit dan Hapus di setiap baris daftar (Hapus nonaktif untuk indikator yang dipakai laporan) | Daftar hanya berisi tombol Edit. Hapus ada di bawah form Edit (A7), atau diganti kalimat "Dipakai N laporan" | TC-44 dan TC-45 |
| Data contoh | 42 laporan (Juni sampai November 2026) | 124 laporan (Desember 2025 sampai November 2026) | README bagian Data contoh |

Wireframe (`publik.html` dan `admin.html`) juga tidak diubah. Empat catatan di kotak kuningnya sudah tidak berlaku: P5 "tidak menampilkan indikator" (kini blok "Lihat laporan saya" membuka kronologi dan indikator, TC-70), A2 "tanpa grafik" (kini grafik garis dan batang, TC-101 sampai TC-103), A3 "tanpa paginasi" (kini 10 baris per halaman), dan tombol Hapus di daftar indikator A6 (kini di form Edit A7, TC-45).

## 0. Panduan visual (disetujui 2026-11-20, diperbarui 2026-11-21)

Konteks klien: lingkungan **Universitas Gunadarma**. Warna diambil dari file logo resmi di gunadarma.ac.id dan dari warna teks situs resminya. Logo kampus **tidak** dipakai di aplikasi, karena aplikasi ini bukan layanan resmi kampus. Logo hanya ada di sampul laporan (`docs/laporan/`) sebagai identitas tugas kuliah.

**Pembaruan 2026-11-21.** Setelah implementasi, tampilan dikaji ulang dengan membandingkan tiga arah desain lewat prototipe statis: A "Lensa" (tetap memakai warna kampus), B "Rambu" (kuning dominan, bergaya papan peringatan), dan C "Pesan" (hero berupa pesan chat). Arah **A** dipilih karena paling sesuai dengan panduan awal, tidak butuh font baru, dan risiko perombakannya paling kecil. Bagian ini sudah disesuaikan dengan tampilan yang kini berjalan. Perbedaan dari panduan awal dicatat di tabel "Riwayat perubahan panduan" di akhir bagian ini.

**Penyesuaian lanjutan 2026-11-21.** Setelah tampilan dicoba langsung, ada beberapa pola yang dinilai berlebihan dan terkesan template, lalu dibuang: garis aksen tebal di tepi kartu dan pesan, ikon yang hanya menghias label, angka langkah yang besar dan berwarna, tanda pisah em dash dan titik tengah di teks, serta kalimat pengisi yang tidak menambah informasi. Panduan di bawah sudah mencerminkan hasilnya. Prinsipnya: setiap unsur visual harus menyampaikan informasi yang belum disampaikan teks di dekatnya, dan bila tidak, dibuang.

### Warna
| Peran | Kode | Sumber / pemakaian |
|---|---|---|
| Primer | `#653F99` | Ungu logo UG. Tombol utama, link, nomor seksi di formulir Lapor |
| Gelap | `#231F40` | Warna teks situs UG. Sidebar admin, judul, teks utama, dan tepi kartu |
| Aksen | `#E5BD36` | Kuning api logo UG. **Hanya dekorasi dan penanda** (garis bawah menu aktif di header publik dan sorotan domain pada bedah alamat); tidak pernah dipakai untuk status |
| Latar | `#F7F5FB` | Putih keunguan untuk latar halaman, header, dan footer |
| Teks redup | `#6F6B80` | Warna teks sekunder situs UG |
| Merah | `#DC2626` | Bahaya / terbukti phishing |
| Oranye tua | `#B45309` | Sedang diproses. Sengaja dibedakan dari kuning aksen |
| Hijau | `#15803D` | Aman / tidak terbukti. Lebih gelap dari rancangan awal (`#16A34A`) agar teks putih di lencana lolos kontras (sejak 2026-12-03 lencana memakai teks gelap di latar muda, lihat riwayat di bawah) |
| Abu | `#6B7280` | Netral / tidak ada data |
| Biru | `#1D4ED8` | Status laporan Baru. Sengaja bukan ungu agar tidak terbaca sebagai tombol |
| Batas isian | `#8A839C` | Batas kolom isian, menu pilihan, dan tombol menu ponsel. Bawaan Bootstrap (`#DEE2E6`) terlalu pucat terhadap putih |

Pemetaan warna status:

| Hal | Merah | Oranye tua | Hijau | Abu | Biru |
|---|---|---|---|---|---|
| Hasil Cek / verifikasi indikator | Terverifikasi phishing | Tercatat, masih ditinjau | Tidak terbukti phishing | Belum ada data | – |
| Status laporan | Valid (terbukti phishing) | Ditinjau | – | Tidak valid | Baru |

Status laporan "Valid" diberi merah, bukan hijau, karena artinya laporan terbukti berisi phishing. Hijau hanya dipakai untuk arti "aman". Badge status selalu berisi **teks** (tanpa ikon), jadi artinya tidak bergantung pada warna saja. Sejak 2026-12-03 badge berupa teks gelap di atas latar muda warna status, tanpa bingkai, bersudut 4 px (bukan kapsul berwarna penuh). Kuning `#E5BD36` tidak boleh dipakai sebagai warna teks di atas latar putih karena kontrasnya rendah; yang di atasnya selalu teks gelap (`#231F40`, sekitar 8,7:1).

Kontras yang diukur dari aplikasi yang berjalan (2026-11-21):

| Pasangan | Kontras | Catatan |
|---|---|---|
| Teks putih di atas ungu `#653F99` | 7,71:1 | Tombol utama, nomor seksi |
| Teks gelap di atas latar lencana merah, oranye, hijau, abu, biru (sejak 2026-12-03) | 6,80 / 6,19 / 6,49 / 8,33 / 7,15:1 | Teks 12 px, diukur dari warna yang dipakai peramban. Sebelumnya teks putih di lencana berwarna penuh: 4,83 / 5,02 / 5,02 / 4,83 / 6,70:1 |
| Teks redup `#6F6B80` di atas latar `#F7F5FB` | 4,74:1 | Lolos, tetapi tipis |
| Batas isian `#8A839C` di atas putih | 3,62:1 | Elemen non-teks, batas 3:1 |

### Tipografi, ikon, dan bentuk
| Elemen | Keputusan |
|---|---|
| Font | **Plus Jakarta Sans** (dipakai untuk semua teks). File font disimpan lokal di proyek agar demo tetap berjalan tanpa internet |
| Font untuk data | **Consolas** (cadangan Cascadia Mono dan monospace sistem) untuk alamat, kode tiket, dan nilai indikator. Tidak ada file font tambahan |
| Ikon | **Bootstrap Icons**, disimpan lokal. Dipakai hanya bila fungsional: ikon merek, tombol mata untuk melihat kata sandi di halaman login, tombol hapus baris indikator di formulir Lapor, serta tombol menu dan tombol tutup laci di layar kecil (semuanya tombol tanpa teks). **Tidak** dipakai pada menu, tombol bertulisan, lencana status, judul hasil, legenda, pesan, kolom isian, tautan, maupun halaman tiket, karena teks di sebelahnya sudah menyampaikan artinya |
| Identitas header | Ikon `bi-shield-check` + tulisan **LaPhish**, identik di header publik, sidebar admin, dan halaman login: glyph, ukuran (22,4 px), dan ukuran teks (19,2 px, tebal) sama. Warnanya satu skema logo satu warna: gelap `#231F40` di atas latar terang dan putih di atas latar gelap (sidebar), kontrasnya 15,65:1. Sebelumnya ikon ungu di header dan kuning di sidebar, dan itu dinilai tidak konsisten |
| Garis aksen | **Tidak dipakai.** Kotak hasil Cek dan pesan (berhasil, galat, info, peringatan) berbingkai tipis penuh (1,5 px) berwarna status di atas latar tipis, bukan garis tebal di satu sisi. Kartu dashboard tidak punya garis atas berwarna |
| Tanda baca | Tanpa em dash dan titik tengah (·) di teks yang terlihat. Pemisah memakai koma atau kata (misalnya "Diverifikasi oleh Petugas pada 10/08/2026 19.48"). Judul tab memakai `|` ("Cek indikator \| LaPhish"). Data kosong ditulis dengan kata atau dikosongkan, bukan tanda "–" |
| Bentuk komponen | Kartu bertepi tinta tipis (1,5 px `#231F40`), sudut 16 px, **tanpa bayangan**. Kolom isian, tombol, dan menu pilihan bersudut sedang (sekitar 8 px, bawaan Bootstrap). Satu-satunya bayangan geser ungu ada pada kartu alat bedah alamat di beranda. Lencana status bersudut kecil (4 px), tanpa bingkai. Bentuk kapsul hanya dipakai untuk tombol contoh di alat bedah alamat, karena itu memang tombol |
| Judul | Tebal dan rapat (jarak huruf negatif). Judul beranda paling besar, diikuti judul halaman publik, lalu judul halaman admin |
| Tata letak publik | Header terang bergaris tipis (Beranda, Lapor, Cek, Lacak; menu aktif bergaris bawah kuning), isinya sejajar dengan konten halaman. Footer terang dengan tautan "Masuk admin" |
| Tata letak admin | Sidebar kiri gelap: Dashboard, Laporan, Indikator, Kategori, Kanal, lalu Keluar. Menu aktif ditandai nada latar yang lebih terang (putih transparan 12%) dengan huruf tebal, bukan ungu. Hover memakai nada yang sama tetapi lebih halus (6%). Di layar di bawah 768 px sidebar menjadi laci yang digeser dari kiri: bar atas gelap berisi tulisan LaPhish dan tombol menu, laci ditutup lewat tombol silang, klik di luar laci, atau Escape. Tanpa JavaScript sidebar tetap tampil biasa di atas isi |
| Tabel | Kepala tabel berhuruf biasa (bukan kapital), berlatar ungu pucat `#F3F0F9`. Tanpa garis zebra. Daftar yang bisa panjang (Laporan dan Indikator) dibagi **10 baris per halaman** dengan navigasi Sebelumnya, nomor halaman, dan Berikutnya; filter ikut terbawa. Daftar master yang pendek (Kategori dan Kanal) tidak dibagi |
| Alamat dan nilai berbahaya | Selalu **defanged** (`hxxps://`, `[.]`), tidak pernah menjadi tautan. Untuk URL, hasil Cek dan beranda membedah alamat menjadi protokol, subdomain, domain pemilik situs (disorot kuning), port, dan jalur |
| Sapaan | Formal, memakai **"Anda"** |
| Lainnya | Mengikuti bawaan Bootstrap 5 (jarak, ukuran teks, pesan validasi form). Tanpa mode gelap |

### Riwayat perubahan panduan (2026-11-21)

| Bagian | Rancangan awal (2026-11-20) | Tampilan akhir | Alasan |
|---|---|---|---|
| Navbar publik | Gelap `#231F40` dengan garis bawah kuning 4 px | Header terang bergaris tipis, menu aktif bergaris bawah kuning | Arah A |
| Ikon merek | Kuning aksen di header (rancangan awal), lalu ungu di header dan kuning di sidebar (versi pertama arah A) | Satu glyph, ukuran, dan skema warna di header, sidebar, dan login: gelap di latar terang, putih di latar gelap | Warna yang berbeda di tiap tempat dinilai tidak konsisten. Satu warna tidak bisa terbaca di kedua latar, jadi dipakai versi terbalik |
| Footer publik | Gelap | Terang bergaris atas tipis | Selaras dengan header |
| Hijau | `#16A34A` | `#15803D` | Teks putih 12 px di lencana hijau hanya 3,3:1; kini 5,0:1 |
| Batas isian | Bawaan Bootstrap `#DEE2E6` (sekitar 1,3:1) | `#8A839C` (3,6:1) | Bentuk kolom isian hampir tak terlihat |
| Kartu | Tanpa tepi, bayangan tipis, radius sekitar 8 px | Tepi tinta 1,5 px, radius 16 px, tanpa bayangan | Arah A |
| Kepala tabel | Huruf kapital kecil | Huruf biasa, latar ungu pucat | Lebih mudah dibaca |
| Fungsi tampilan baru | – | Alat bedah alamat (beranda), bedah alamat dan legenda (Cek), legenda dan penanda "terkini" (Lacak), nomor seksi (Lapor), lencana status pada kartu dashboard, grafik per bulan dan batang per kategori serta kanal di dashboard (sejak 2026-12-03, menggantikan tabel angka dan penanda jumlah terbanyak), pembagian halaman di daftar admin, tombol mata di kolom kata sandi login | Menjelaskan siapa pemilik sebuah alamat dan arti setiap status, serta memudahkan membaca daftar yang panjang |
| Font data | `Courier New` | Consolas | Lebih konsisten dan terbaca |
| Garis aksen tebal | Garis kiri 5 sampai 6 px pada kotak hasil Cek dan pesan, garis atas 6 px pada kartu dashboard, pita kuning 4 px di dasar halaman login, garis atas dan angka besar ungu pada "Cara kerja" | Bingkai tipis penuh pada kotak hasil dan pesan. Kartu dashboard, halaman login, dan "Cara kerja" tanpa garis aksen berwarna | Garis aksen satu sisi dinilai hiasan yang terkesan template |
| Ikon dekoratif | Ikon di setiap lencana status, judul hasil Cek, legenda, label dan judul kartu dashboard, tombol dan tautan beranda (termasuk panah), petunjuk Cek, serta centang besar di halaman tiket | Dihapus. Ikon tersisa hanya yang fungsional (lihat tabel Tipografi) | Teks di sebelahnya sudah menyampaikan artinya |
| Cara kerja (beranda) | Daftar bernomor, lalu angka besar ungu dengan garis atas ungu | Nomor sedang (24 px, tebal) berwarna gelap dengan garis tipis gelap di atas, sama dengan garis daftar Cek, Lapor, Lacak | Angka besar berwarna terlalu mencolok, daftar biasa terlalu datar. Urutan tetap terbaca sekilas tanpa menambah beban membaca |
| Kartu bedah alamat (beranda) | Judul, kalimat pengantar, pesan penilaian merah, dan keterangan "hanya membantu membaca" di sekitar alat | Hanya kolom isian, contoh, dan bagian-bagian alamat. Pesan hanya muncul bila masukan belum berupa alamat, atau berbentuk alamat email atau nomor telepon (petunjuk ke halaman Cek, sejak 2026-12-04, TC-139 dan TC-145) | Terlalu ramai. Alat kini hanya menunjukkan struktur alamat, dan penilaian status ada di halaman Cek |
| Menu aktif sidebar admin | Latar ungu primer | Nada latar yang lebih terang dengan huruf tebal | Selaras dengan gaya hover yang lebih disukai |
| Daftar admin | Semua baris ditampilkan sekaligus ("tanpa paginasi, data demo di bawah 50 laporan") | Laporan dan Indikator dibagi 10 baris per halaman | Data bertambah, dan daftar panjang sulit dipindai |
| Tata letak formulir Cek dan Lacak | Baris bersejajar ke bawah (`align-items-end`), sehingga kolom Jenis dan tombol bergeser saat pesan galat muncul | Sejajar dari atas. Pesan galat hanya di bawah kolom isian | Tata letak tidak boleh berubah saat galat |
| Petunjuk dan contoh isian | Tetap untuk URL walau jenis diganti | Mengikuti jenis yang dipilih (URL, email, nomor) di Cek dan di tiap baris indikator Lapor | Contoh yang salah membingungkan |
| Footer publik | Kalimat "LaPhish, proyek akhir Pemrograman Berbasis Web" dan tautan | Hanya tautan "Masuk admin" | Kalimat itu tidak menambah informasi bagi pengguna |
| Tanda baca | Em dash di footer dan judul tab, titik tengah di keterangan admin, tanda "–" untuk data kosong | Koma, kata, atau kosong. Judul tab memakai `\|` | Penanda yang terkesan buatan mesin |
| Ikon fungsional saja (pangkasan lanjutan) | Ikon masih ada di menu sidebar admin, kolom isian (cari, pengguna, kunci), tombol aksi admin (tambah, filter, edit, hapus, simpan, keluar), kotak pesan, tautan kembali, dan tombol Kirim | Dihapus. Tersisa ikon merek, tombol mata di login, dan tombol hapus baris di Lapor | Teks di sebelahnya sudah menyampaikan artinya. Ikon yang tersisa adalah tombol tanpa teks |
| Warna status Baru | Ungu primer `#653F99`, sama dengan tombol utama | Biru `#1D4ED8` | Lencana dan tombol sama-sama berwarna ungu, sehingga status bisa terbaca sebagai tombol yang bisa diklik |
| Lencana di judul detail laporan | Mewarisi jarak huruf negatif dari judul sehingga hurufnya berdempet | Jarak huruf normal di semua lencana | Lencana tetap terbaca di dalam judul |
| Sidebar admin di layar kecil | Sidebar pindah ke atas dan menumpuk menjadi beberapa baris | Laci geser dengan tombol menu di bar atas | Menumpuk memakan tinggi layar ponsel dan menutupi isi halaman |
| Lebar daftar Kanal (A10) | Kartu tabel dibatasi 760 px, sementara judul dan tombol "Tambah kanal" selebar halaman | Kartu selebar halaman seperti daftar admin lain. Kolom Laporan dan aksi berlebar tetap (9 dan 13 rem), juga di daftar Kategori | Di layar lebar tombol terpisah jauh dari tabel dan halaman berbeda dari yang lain. Tepi kanan kartu dan tombol kini sejajar di semua daftar |

Yang **tidak** berubah: palet warna kampus, pemetaan warna status (kecuali Baru yang kini biru), Plus Jakarta Sans, Bootstrap Icons, sapaan formal, struktur menu sidebar admin, dan logika aplikasi.

### Riwayat perubahan panduan (2026-12-03): lencana status

Hasil kritik desain sebelum pengumpulan: lencana status berbentuk kapsul berwarna penuh dipakai di hampir semua halaman (kartu dashboard, tabel, detail, riwayat, legenda), dengan lima ukuran sudut berbeda di seluruh aplikasi. Bentuk kapsul berwarna penuh mirip tombol. Rujukan yang dipakai:

- GOV.UK Design System, komponen Tag: tag status bersudut hampir siku (`border-radius: 1px` di kode govuk-frontend) dan tidak boleh dipakai sebagai tombol atau tautan.
- GOV.UK Design Notes (2023): pengguna mencoba mengklik tag status berwarna penuh, lalu tag diubah menjadi teks gelap di atas latar warna muda agar berbeda dari tombol.
- IBM Carbon, pola indikator status: warna saja tidak cukup untuk menyampaikan status, jadi selalu disertai label.

| Bagian | Sebelum | Sesudah | Alasan |
|---|---|---|---|
| Lencana status | Kapsul (`border-radius: 999px`), latar warna penuh, teks putih | Sudut 4 px, latar warna muda, teks gelap warna status, tanpa bingkai. Kontras teks 6,19 sampai 8,33:1 | Tidak mirip tombol, dan lebih kontras. Versi berbingkai dicoba lebih dulu, tetapi di daftar laporan mirip tombol Detail di sebelahnya |
| Kartu status dashboard | Lencana status, lalu angka | Nama status dengan titik warna, lalu angka. Di hari yang sama kartu status diganti baris berbatang di satu kartu ringkasan (lihat A2), dan warna status pindah ke batangnya | Lencana dipakai untuk status satu laporan atau indikator, bukan sebagai judul kartu rekap |
| Status utama di Lacak dan judul detail admin | Lencana ukuran biasa (12 px) | Lencana lebih besar (15,2 px) | Status adalah jawaban yang dicari pelapor. Lencana muda ukuran kecil kurang menonjol |
| Penanda "terkini" di riwayat Lacak | Kapsul bergaris gelap | Teks tebal kecil tanpa bingkai | Kapsul bergaris lebih menonjol dari lencana status dan mirip tombol |
| Ikon di lencana | Tidak ada | Tetap tidak ada | Keputusan 2026-11-21 (ikon dekoratif dihapus) dipertahankan. Teks di lencana sudah menyampaikan artinya, sama seperti tag GOV.UK |

Mockup hi-fi di `docs/mockup/` masih menampilkan lencana kapsul (rancangan 2026-11-21) dan tidak diubah, karena memakai salinan CSS beku di `docs/mockup/aset/`. Perbedaan lain antara mockup dan aplikasi ada di tabel "Perbedaan mockup hi-fi dan aplikasi akhir" di awal dokumen ini.

## 1. Peta halaman

| Kode | Halaman | Akses | FR |
|---|---|---|---|
| P1 | Beranda | Publik | FR-01 |
| P2 | Formulir lapor | Publik | FR-02 |
| P3 | Laporan terkirim (kode tiket) | Publik | FR-03 |
| P4 | Cek indikator | Publik | FR-05 |
| P5 | Lacak status | Publik | FR-04 |
| A1 | Login admin | Publik (khusus admin) | FR-06 |
| A2 | Dashboard rekap | Admin | FR-07 |
| A3 | Daftar laporan (cari + filter) | Admin | FR-08 |
| A4 | Detail laporan (ubah status, verifikasi indikator, hapus) | Admin | FR-08, FR-09, FR-10 |
| A5 | Ubah kategori dan kanal laporan | Admin | FR-08 |
| A6 | Daftar indikator | Admin | FR-10, FR-13 |
| A7 | Form indikator (tambah / edit verifikasi) | Admin | FR-10 |
| A8 | Daftar kategori | Admin | FR-11, FR-13 |
| A9 | Form kategori (tambah / edit) | Admin | FR-11 |
| A10 | Daftar kanal | Admin | FR-12, FR-13 |
| A11 | Form kanal (tambah / edit) | Admin | FR-12 |

Logout tidak punya halaman sendiri: tombol di menu admin langsung mengakhiri session lalu kembali ke A1.

## 2. Alur pengguna

**Pengunjung melapor**
P1 → P2 (isi formulir) → P3 (catat kode tiket) → P5 (lacak kapan saja dengan kode tiket)

**Pengunjung mengecek tautan**
P1 → P4 (pilih jenis, tempel nilai) → hasil. Jika "Belum ada data", ada tombol menuju P2.

**Admin menangani laporan**
A1 → A2 → A3 (cari/filter) → A4 (ubah status + catatan, verifikasi indikator) → kembali ke A3

**Admin mengelola data master**
Menu admin → A6/A8/A10 (daftar) → A7/A9/A11 (form). Hapus kategori dan kanal dilakukan dari halaman daftar (A8, A10), sedangkan hapus indikator dari bagian bawah form Edit (A7). Semuanya lewat tombol POST dengan konfirmasi.

## 3. Catatan rancangan halaman publik

| Halaman | Keputusan |
|---|---|
| P1 | Hero berisi judul "Baca alamatnya sebelum Anda klik." dan alat **bedah alamat**: pengunjung menempel tautan atau memilih contoh, lalu bagian-bagian alamat ditampilkan dan domain pemilik situs disorot. Domain layanan bersama (Google Forms, pemendek tautan) diberi label "layanan bersama, siapa pun bisa membuat tautan", domain di layanan hosting diberi label "akun hosting", dan alamat IP diberi label "alamat IP: tanpa nama domain" (sejak 2026-12-04, TC-145). Alat ini berjalan sepenuhnya di peramban (`assets/js/bedah_alamat.js`), tidak memakai database, dan hanya menunjukkan struktur alamat, tidak menyatakan sebuah situs aman atau berbahaya. Kartunya sengaja ramping: hanya kolom isian, tiga contoh, dan bagian-bagian alamat, tanpa judul, kalimat pengantar, atau pesan penilaian. Satu-satunya teks tambahan muncul bila masukan belum berupa alamat, atau berbentuk alamat email seperti `penipu@gmail.com` atau nomor telepon seperti `0812-3456-7890` (petunjuk untuk mengecek email atau nomor di halaman Cek, sama dengan penolakan di Cek, TC-139 dan TC-145). Di bawahnya tiga jalur (Cek, Lapor, Lacak) sebagai baris besar, lalu "Cara kerja" tiga langkah bernomor sedang berwarna gelap dengan garis tipis di atas. |
| P2 | Indikator tampil 1 baris, dengan tombol "+ Tambah indikator" sampai maksimal 5 baris (JavaScript sederhana). Identitas pelapor ditaruh paling bawah dan ditandai opsional. Deskripsi kategori muncul di bawah dropdown kategori. Tiga seksi (Detail kejadian, Indikator, Identitas pelapor) diberi nomor bulat ungu karena memang berurutan. Galat validasi tampil sebagai ringkasan di atas formulir. Contoh isian (placeholder) di tiap baris indikator mengikuti jenis yang dipilih baris itu (URL, email, atau nomor), termasuk baris yang baru ditambah. Di bawah Kronologi ada teks bantuan: minimal 10 karakter, dan jangan menulis kata sandi, kode OTP, atau nomor identitas karena kronologi bisa dibaca lagi di Lacak (sejak 2026-12-04, TC-152). |
| P3 | Kode tiket ditampilkan besar dalam kotak bergaris putus-putus, disertai pesan untuk menyimpannya, tanpa ikon centang besar. Tidak ada cara memulihkan kode tiket yang hilang. Jika ada isian indikator yang sama dengan isian lain (misalnya `0812-...` dan `+62 812-...`), satu kalimat kecil di bawah kode menyebut jumlah yang digabung dan jumlah indikator yang tersimpan (sejak 2026-12-04, TC-143). Jika laporan berisi sama dikirim ulang dari browser yang sama (misalnya Back lalu Kirim), halaman ini dibuka lagi dengan kode yang sama dan pesan "Laporan dengan isi yang sama sudah terkirim dari browser ini, jadi tidak dikirim dua kali." di atasnya (sejak 2026-12-04, TC-157). |
| P4 | Dropdown jenis wajib dipilih. Kalimat petunjuk di atas formulir dan contoh isian mengikuti jenisnya (URL, email, atau nomor), baik saat pilihan diganti maupun saat halaman dimuat ulang setelah kirim. Baris formulir sejajar dari atas, jadi pesan galat di bawah kolom isian tidak menggeser kolom Jenis maupun tombol. Nilai yang dicari ditampilkan kembali dalam bentuk *defanged*; untuk URL berupa bedah alamat (subdomain, domain pemilik situs atau layanan bersama, port, jalur) di dalam panel putih pada kotak hasil. Empat varian hasil mengikuti tabel logika Cek di `02a_desain_database.md` bagian 7. Untuk tautan chat WhatsApp (`wa.me/628...`), hasil "Belum ada data" dan "Tercatat, masih ditinjau" diberi kotak keterangan jika nomor tujuannya tercatat Phishing (merah) atau Belum (kuning), di tempat yang sama dengan peringatan per domain (sejak 2026-12-04, TC-144). Di bawah hasil ada legenda "Arti setiap hasil". |
| P5 | Baris formulir sejajar dari atas seperti P4. Menampilkan kategori, kanal, tanggal kejadian, status terakhir, dan riwayat status beserta catatan admin. Kode tiket tampil sebagai kotak bergaris putus-putus. Titik pada riwayat mengikuti warna status dan entri terbaru bertanda "terkini". Di bawahnya ada legenda "Arti status laporan". Blok "Lihat laporan saya" (tertutup secara bawaan) membuka kronologi dan indikator yang dikirim, dengan nilai indikator berbentuk defanged. Tidak menampilkan identitas pelapor. |

## 4. Catatan rancangan halaman admin

| Halaman | Keputusan |
|---|---|
| A1 | Pesan galat login sama untuk username maupun password yang salah, agar tidak membocorkan username yang terdaftar. Kolom kata sandi punya tombol mata untuk menampilkan atau menyembunyikan isinya (ikon dan label berganti, status `aria-pressed` ikut berubah). |
| A2 | Satu kartu ringkasan di atas. Kartu ini dibuka dengan "Total laporan" dan angkanya, lalu dibagi dua kelompok berdampingan (bertumpuk di layar sempit). Kelompok "Perlu tindakan" berlatar ungu muda dan angkanya paling besar. Isinya jumlah Baru + Ditinjau, satu kalimat umur laporan tertua yang belum diputuskan (misalnya "Yang tertua sudah 21 hari belum diputuskan."; "Semua laporan sudah diputuskan." jika tidak ada), lalu baris Baru dan Ditinjau. Kelompok "Sudah diputuskan" berisi jumlah Valid + Tidak valid, lalu baris Valid dan Tidak valid. Setiap baris status adalah satu tautan ke A3 dengan filter status itu (tinggi 46 px). Baris berisi nama status, angka, panah kecil, dan batang berwarna status di bawahnya. Panjang batang dihitung terhadap jumlah kelompoknya, jadi label menempel pada batangnya. Setiap status hanya muncul sekali. Di bawahnya satu kartu selebar halaman berjudul "Laporan masuk dan terbukti phishing per bulan", dengan subjudul periode ("Desember 2025 sampai November 2026"). Grafiknya grafik garis dua belas bulan penuh terakhir menurut tanggal laporan masuk. Garis laporan masuk gelap dan utuh, dan garis laporan yang kini Valid merah putus-putus dengan titik berlubang. Ada angka di setiap titik, jadi grafik tidak memakai sumbu Y. Nama seri ditulis di ujung kanan garis; di bawah 576 px nama seri disembunyikan dan diganti legenda kecil di atas grafik. Titik Valid di bulan yang masih punya laporan Baru atau Ditinjau digambar belah ketupat abu, dengan keterangan di bawah grafik, misalnya "Belum final: 11 laporan November 2026 masih diproses, jadi angka terbukti phishing di bulan itu bisa bertambah." Bulan berjalan tidak digambar, karena di awal bulan angkanya masih kecil dan garisnya akan terlihat anjlok. Baris berikutnya dua kartu, "Laporan menurut kategori" dan "Laporan menurut kanal", dengan subjudul "Dari 124 laporan". Isinya nama dan angka dengan batang mendatar tipis, urut dari yang terbanyak, dan "Lainnya" selalu di akhir. Batang tertinggi (selain Lainnya) berwarna gelap dengan nama tebal, sedangkan yang lain abu. Kisi dan garis grafik digambar SVG yang melar mengikuti lebar kartu, sedangkan angka dan label berupa teks HTML 13 px, jadi ukurannya sama di semua layar. Tinggi grafik 240 sampai 340 px mengikuti lebar layar. Di bawah 576 px hanya angka bulan terakhir dan label setiap dua bulan yang tampil. Seluruh data grafik juga ditulis sebagai kalimat tersembunyi untuk pembaca layar. Dibuat tanpa library. Susunan grafik sejak 2026-12-03, sebelumnya tiga tabel angka dengan penanda kuning pada jumlah terbanyak. Kartu ringkasan juga sejak 2026-12-03, sebelumnya lima kartu terpisah (total dan empat status). |
| A3 | Pencarian dan filter dalam satu baris. Kode tiket boleh diketik tanpa tanda "-" atau dengan spasi, sama seperti Lacak. Diurutkan dari laporan terbaru. Dibagi 10 baris per halaman (parameter `halaman`), dengan navigasi Sebelumnya, nomor halaman, dan Berikutnya di bawah tabel. Keterangan di atas tabel menyebut rentang baris ("Laporan 11 sampai 20 dari 116"), dan jumlah halaman mengikuti hasil filter. Navigasi tidak tampil bila hanya satu halaman. Jika tanggal "Masuk dari" lebih akhir dari "Sampai", keduanya ditukar dengan keterangan di atas tabel (sejak 2026-12-04, TC-149). Tidak ada tombol tambah, karena laporan dibuat lewat P2. |
| A4 | Di bawah judul ada satu baris data ringkas: kategori, kanal, tanggal kejadian, tanggal masuk, tanggal edit (hanya jika pernah diedit), dan pelapor. Di bawahnya dua kolom: kiri berisi bahan pertimbangan (kronologi, lalu indikator dengan verifikasi cepat lewat dropdown), kanan berisi keputusan (form ubah status, lalu riwayat). Susunan ini sejak 2026-12-03; sebelumnya semua data laporan ada di satu tabel keterangan di atas indikator. Jika kartu indikator lebih sempit dari 640 px (ponsel, tablet, dan laptop sampai 1366 px), tiap indikator disusun dua tingkat: jenis dan nilai di atas, form verifikasi di bawah. Batas awalnya 520 px, dinaikkan pada 2026-12-03 karena di laptop 1280 sampai 1366 px alamat terlipat dua baris. Alamat yang tetap harus dilipat dipotong di tanda - atau /, bukan di tengah kata. Status laporan di judul memakai lencana yang lebih besar. Kotak centang untuk ikut menandai indikator "Belum" hanya ada jika laporan masih punya indikator "Belum", dan hanya tampil saat status Valid atau Tidak valid dipilih (sejak 2026-12-03). Satu-satunya tombol ungu penuh adalah "Simpan status"; tombol Simpan di tiap indikator berupa tombol garis (sejak 2026-12-03). Tombol "Ubah kategori dan kanal" dan Hapus di kanan atas. Tautan "Kembali ke daftar laporan" membuka daftar dengan filter dan halaman terakhir (sejak 2026-12-04, TC-153). |
| A5 | Hanya kategori dan kanal yang bisa diubah. Tanggal kejadian dan kronologi tampil sebagai teks hanya baca karena keterangan pelapor tidak boleh diubah admin. |
| A6 | Kolom aksi hanya berisi tombol Edit di setiap baris, jadi isi dan lebarnya sama di semua baris dan halaman. Hapus ada di A7 (sejak 2026-12-03; sebelumnya tombol nonaktif yang alasannya hanya ada di tooltip, lalu teks "Dipakai N laporan" di tiap baris, lalu tombol Hapus hanya di baris dengan 0 laporan). Kolom "Laporan" menampilkan jumlah laporan terkait. Dibagi 10 baris per halaman dengan navigasi yang sama seperti A3. Kolom "Nilai" punya lebar minimum agar tidak menyusut menjadi beberapa huruf per baris di layar sedang. |
| A7 | Satu form untuk dua mode. Mode edit mengunci jenis dan nilai. Mode tambah menampilkan pesan "sudah tercatat" jika nilainya sudah ada. Di mode edit, di bawah tombol Simpan dan dipisah garis, ada bagian "Hapus indikator". Isinya tombol "Hapus indikator" dengan dialog konfirmasi jika indikator belum dipakai laporan, atau kalimat "Dipakai N laporan, jadi tidak bisa dihapus. Jika ternyata aman, ubah verifikasinya menjadi Bukan phishing." jika dipakai (sejak 2026-12-03). Hapus sengaja dipisah dari daftar karena jarang dipakai dan tidak bisa dibatalkan. Di mode tambah, contoh isian dan teks bantuan di bawah kolom nilai mengikuti jenis yang dipilih, sama seperti Cek dan Lapor (sejak 2026-12-04, TC-148). Kembali, Batal, dan arahan setelah Simpan atau Hapus membuka daftar indikator dengan filter dan halaman terakhir (sejak 2026-12-04, TC-153). |
| A8–A11 | Di wireframe, daftar dan form ditampilkan berdampingan agar ringkas, tetapi di aplikasi tetap halaman terpisah. Tombol Hapus tetap aktif, dan penolakan datang dari database (RESTRICT) sehingga aturan FR-13 bisa didemokan. Di form Edit kategori dan kanal "Lainnya", kolom Nama terkunci dengan keterangan bahwa aplikasi mengenalinya dari namanya (sejak 2026-12-04, TC-150 dan TC-155). |
| Semua | Setiap aksi simpan atau hapus menampilkan pesan hasil (berhasil atau galat) di bagian atas halaman. Hapus selalu lewat form POST dengan dialog konfirmasi. |
