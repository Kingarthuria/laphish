# Tahap 2a: Desain Database

Proyek: **LaPhish: Lapor dan Cek Phishing di Kampus**
Dasar: kebutuhan di `01_analisis_kebutuhan.md`.

Nama tabel dan kolom memakai bahasa Inggris (`snake_case`). Label di antarmuka tetap berbahasa Indonesia.
Semua contoh domain memakai akhiran `.example`, yang memang dicadangkan untuk contoh (RFC 2606), sehingga tidak mengarah ke situs sungguhan. Pengecualiannya `kampus.ac.id`, yang hanya nama rekaan untuk menggambarkan domain kampus pada contoh trik alamat palsu.

## 1. Daftar tabel

| No | Tabel | Isi | Dipakai oleh |
|---|---|---|---|
| 1 | `admins` | Akun petugas unit TI | FR-06 |
| 2 | `categories` | Jenis phishing | FR-11 |
| 3 | `channels` | Media datangnya phishing | FR-12 |
| 4 | `reporters` | Identitas pelapor (opsional) | FR-02 |
| 5 | `reports` | Laporan insiden | FR-02, FR-03, FR-08 |
| 6 | `indicators` | URL, email, atau nomor yang dilaporkan | FR-05, FR-10 |
| 7 | `report_indicators` | Penghubung laporan ↔ indikator (banyak-ke-banyak) | FR-02, FR-10 |
| 8 | `status_histories` | Riwayat perubahan status laporan (satu-satunya tempat status disimpan) | FR-04, FR-07, FR-09 |

Ditambah satu **VIEW** (tabel virtual yang tidak menyimpan data): `v_report_status`, untuk membaca status terakhir setiap laporan. Lihat bagian 6.

Semua tabel memakai `ENGINE=InnoDB` dan charset `utf8mb4`. InnoDB wajib dipakai karena engine lain (misalnya MyISAM) mengabaikan foreign key tanpa memunculkan pesan galat.

## 2. ERD

```mermaid
erDiagram
    categories ||--o{ reports : "mengelompokkan"
    channels ||--o{ reports : "menjadi media"
    reporters |o--o{ reports : "mengirim"
    reports ||--|{ report_indicators : "memuat"
    indicators ||--o{ report_indicators : "dilaporkan dalam"
    reports ||--|{ status_histories : "memiliki"
    admins |o--o{ status_histories : "mengubah"
    admins |o--o{ indicators : "memverifikasi"

    admins {
        int admin_id PK
        varchar username UK
        varchar password_hash
        varchar full_name
        datetime created_at
    }
    categories {
        int category_id PK
        varchar name UK
        text description
    }
    channels {
        int channel_id PK
        varchar name UK
    }
    reporters {
        int reporter_id PK
        varchar name
        varchar email UK
        datetime created_at
    }
    reports {
        int report_id PK
        char ticket_code UK
        int reporter_id FK
        int category_id FK
        int channel_id FK
        date incident_date
        text chronology
        datetime created_at
        datetime updated_at
    }
    indicators {
        int indicator_id PK
        enum type
        varchar value
        enum verification_status
        varchar note
        int verified_by FK
        datetime verified_at
        datetime created_at
    }
    report_indicators {
        int report_id PK, FK
        int indicator_id PK, FK
        varchar raw_value
    }
    status_histories {
        int history_id PK
        int report_id FK
        enum status
        text note
        int admin_id FK
        datetime changed_at
    }
```

**Membaca kardinalitas:**
- Satu kategori atau kanal dipakai oleh nol sampai banyak laporan. Setiap laporan wajib punya tepat satu kategori dan satu kanal.
- Satu laporan boleh tanpa pelapor (anonim). Satu pelapor bisa mengirim banyak laporan.
- Laporan dan indikator berelasi **banyak-ke-banyak**: satu laporan bisa memuat beberapa indikator, dan satu tautan bisa dilaporkan oleh banyak orang. Relasi ini dipecah lewat `report_indicators`.
- Setiap laporan wajib punya minimal satu indikator. Sebaliknya, indikator boleh tidak terkait laporan mana pun (misalnya ditambahkan admin dari peringatan resmi).
- Setiap laporan punya minimal satu riwayat status, yaitu status "baru" saat laporan dibuat.

## 3. Kamus data

Keterangan: PK = primary key, FK = foreign key, UK = unique, AI = auto increment.

### `admins`
| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| admin_id | INT | PK, AI | |
| username | VARCHAR(50) | UK, NOT NULL | |
| password_hash | VARCHAR(255) | NOT NULL | Hasil `password_hash()` |
| full_name | VARCHAR(100) | NOT NULL | |
| created_at | DATETIME | DEFAULT CURRENT_TIMESTAMP | |

### `categories`
| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| category_id | INT | PK, AI | |
| name | VARCHAR(100) | UK, NOT NULL | Contoh: Pencurian akun |
| description | TEXT | NULL | |

### `channels`
| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| channel_id | INT | PK, AI | |
| name | VARCHAR(50) | UK, NOT NULL | Contoh: WhatsApp |

### `reporters`
| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| reporter_id | INT | PK, AI | |
| name | VARCHAR(100) | NULL | |
| email | VARCHAR(150) | UK, NULL | Hanya untuk dihubungi admin, tidak tampil di halaman publik |
| created_at | DATETIME | DEFAULT CURRENT_TIMESTAMP | |

Baris `reporters` hanya dibuat jika pelapor mengisi minimal satu kolom identitas. Email bersifat UNIQUE tetapi boleh NULL (MariaDB mengizinkan banyak NULL pada kolom UNIQUE), sehingga satu email hanya tercatat sekali. Aturan pemakaiannya ada di bagian 7.

### `reports`
| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| report_id | INT | PK, AI | |
| ticket_code | CHAR(11) | UK, NOT NULL | Kode acak berformat `LP-XXXXXXXX` (8 karakter huruf besar/angka), dibuat dengan `random_bytes()`. Sengaja tidak berurutan agar tidak bisa ditebak, dan tidak memuat tanggal karena tanggal sudah ada di `created_at` |
| reporter_id | INT | FK → reporters, NULL, ON DELETE SET NULL | NULL berarti anonim |
| category_id | INT | FK → categories, NOT NULL, ON DELETE RESTRICT | |
| channel_id | INT | FK → channels, NOT NULL, ON DELETE RESTRICT | |
| incident_date | DATE | NOT NULL | Tidak boleh tanggal di masa depan, dan paling lama 1 tahun sebelum laporan dikirim (sejak 2026-12-04, TC-119) |
| chronology | TEXT | NOT NULL | |
| created_at | DATETIME | DEFAULT CURRENT_TIMESTAMP | |
| updated_at | DATETIME | NULL, ON UPDATE CURRENT_TIMESTAMP | Kosong sampai kategori atau kanal laporan pertama kali diubah admin |

Tabel ini tidak menyimpan status. Status terakhir dibaca dari `v_report_status`.

### `indicators`
| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| indicator_id | INT | PK, AI | |
| type | ENUM('url','email','phone') | NOT NULL | |
| value | VARCHAR(500) | NOT NULL, collation `utf8mb4_bin` | Nilai yang sudah dinormalisasi. Dicocokkan persis, huruf besar dan kecil dibedakan |
| verification_status | ENUM('belum','phishing','bukan_phishing') | NOT NULL, DEFAULT 'belum' | Menentukan hasil fitur Cek. Juga menjadi label untuk fase DS nanti |
| note | VARCHAR(255) | NULL | Catatan admin, misalnya alasan verifikasi atau sumber indikator yang ditambahkan admin ("peringatan resmi BSSN") |
| verified_by | INT | FK → admins, NULL, ON DELETE SET NULL | |
| verified_at | DATETIME | NULL | Diisi saat status verifikasi berubah, dikosongkan saat kembali ke Belum. Memilih status yang sama tidak menimpanya, baik dari form indikator maupun verifikasi cepat di detail laporan (sejak 2026-12-04, TC-116) |
| created_at | DATETIME | DEFAULT CURRENT_TIMESTAMP | |

Kombinasi `(type, value)` bersifat UNIQUE, sehingga tautan yang sama tidak tersimpan dua kali.

Indikator boleh tidak terkait laporan mana pun, yaitu jika ditambahkan langsung oleh admin atau jika laporannya sudah dihapus. Karena itu hasil fitur Cek ditentukan oleh `verification_status`, bukan oleh jumlah laporan (lihat bagian 7).

**Bedanya dengan status laporan:** status di `status_histories` menggambarkan penanganan **kasus** (laporan ini sudah ditinjau atau belum). `verification_status` menggambarkan **fakta tentang tautan/nomor/email itu** (berbahaya atau tidak), yang dipakai oleh fitur Cek untuk semua orang.

### `report_indicators`
| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| report_id | INT | PK, FK → reports, ON DELETE CASCADE | |
| indicator_id | INT | PK, FK → indicators, ON DELETE RESTRICT | |
| raw_value | VARCHAR(500) | NOT NULL | Teks asli yang diketik pelapor, sebelum dinormalisasi. Ditampilkan di detail laporan admin hanya jika memuat informasi yang hilang saat dinormalisasi (`teks_asli_bermakna()` di `includes/helpers.php`) |

`raw_value` disimpan di sini, bukan di `indicators`, karena nilainya bergantung pada pasangan laporan dan indikator: dua orang bisa mengetik tautan yang sama dengan cara berbeda (`https://…` dan `www.…`). Teks asli ini juga berguna untuk fase DS nanti, karena fitur seperti pemakaian `https` hilang setelah normalisasi.

### `status_histories`
| Kolom | Tipe | Aturan | Keterangan |
|---|---|---|---|
| history_id | INT | PK, AI | |
| report_id | INT | FK → reports, NOT NULL, ON DELETE CASCADE | |
| status | ENUM('baru','ditinjau','valid','tidak_valid') | NOT NULL | |
| note | TEXT | NULL | Catatan admin, ikut tampil di halaman lacak |
| admin_id | INT | FK → admins, NULL, ON DELETE SET NULL | NULL untuk entri "baru" saat laporan dikirim |
| changed_at | DATETIME | DEFAULT CURRENT_TIMESTAMP | |

Mengubah status cukup dengan satu `INSERT` baris baru. Baris lama tidak pernah diubah, sehingga riwayatnya utuh.

## 4. Aturan ON DELETE dan alasannya

| Relasi | Aturan | Alasan |
|---|---|---|
| categories/channels → reports | RESTRICT | Data induk yang masih dipakai tidak boleh hilang (FR-13). |
| reporters → reports | SET NULL | Jika data pelapor dihapus (misalnya atas permintaan privasi), laporannya tetap ada sebagai laporan anonim. Di fase 1 tidak ada halaman untuk menghapus pelapor; penghapusan dilakukan lewat phpMyAdmin dan bisa dipakai untuk demo aturan ini. Pelapor yang tidak punya laporan lagi dihapus saat admin menghapus laporan terakhirnya (aturan 9 di bagian 7). |
| reports → report_indicators, status_histories | CASCADE | Penghubung dan riwayat tidak bermakna tanpa laporannya. |
| indicators → report_indicators | RESTRICT | Indikator yang masih menjadi bukti laporan tidak boleh dihapus, agar setiap laporan tetap punya minimal satu indikator. Jika ternyata aman, cukup ditandai `bukan_phishing`. Indikator yang tidak terkait laporan boleh dihapus (FR-13). |
| admins → status_histories, indicators | SET NULL | Riwayat tetap tersimpan walaupun akun admin dihapus. |

## 5. Normalisasi

Contoh data mentah diambil dari formulir laporan seperti yang biasanya dicatat manual di spreadsheet.

### Bentuk tidak normal (UNF)
| Tiket | Pelapor | Email pelapor | Kategori | Ket. kategori | Kanal | Tanggal | Indikator | Status |
|---|---|---|---|---|---|---|---|---|
| LP-7F3K9QX2 | Rina | rina@kampus.example | Pencurian akun | Halaman login palsu untuk mencuri akun | WhatsApp | 2026-11-02 | `https://sso-kampus-verify.example/login`, `0812-0000-1111` | ditinjau |
| LP-M4T8B2PA | (anonim) | – | Pencurian akun | Halaman login palsu untuk mencuri akun | Email | 2026-11-03 | `www.sso-kampus-verify.example/login/` | baru |

Masalahnya: satu sel berisi lebih dari satu nilai, nama dan keterangan kategori diketik berulang, dan tautan yang sama ditulis dengan cara berbeda sehingga tidak bisa dicocokkan.

### 1NF: nilai atomik
Setiap indikator dipecah menjadi satu baris, dengan jenis dan nilainya dipisah.

| Tiket | Pelapor | Email pelapor | Kategori | Ket. kategori | Kanal | Tanggal | Jenis | Nilai indikator | Status |
|---|---|---|---|---|---|---|---|---|---|
| LP-7F3K9QX2 | Rina | rina@kampus.example | Pencurian akun | Halaman login palsu… | WhatsApp | 2026-11-02 | url | `https://sso-kampus-verify.example/login` | ditinjau |
| LP-7F3K9QX2 | Rina | rina@kampus.example | Pencurian akun | Halaman login palsu… | WhatsApp | 2026-11-02 | phone | `0812-0000-1111` | ditinjau |
| LP-M4T8B2PA | – | – | Pencurian akun | Halaman login palsu… | Email | 2026-11-03 | url | `www.sso-kampus-verify.example/login/` | baru |

Kunci gabungannya adalah (Tiket, Jenis, Nilai indikator). Data laporan masih terulang di setiap baris indikator.

### 2NF: hilangkan ketergantungan parsial
Kolom pelapor, email pelapor, kategori, keterangan kategori, kanal, tanggal, dan status hanya bergantung pada **Tiket**, bukan pada seluruh kunci. Karena itu tabel dipecah menjadi:
- `reports` (tiket, pelapor, email pelapor, kategori, keterangan kategori, kanal, tanggal, status)
- `indicators` (jenis, nilai yang sudah dinormalisasi). Kedua tautan di atas menjadi satu baris: `sso-kampus-verify.example/login`.
- `report_indicators` (tiket, indikator, teks asli)

### 3NF: hilangkan ketergantungan transitif
Di `reports` hasil 2NF, beberapa kolom tidak bergantung langsung pada Tiket, tetapi lewat kolom bukan kunci:
- `Tiket → Email pelapor → Nama pelapor`. Email menjadi penanda orangnya, dan nama ditentukan oleh email itu, bukan oleh laporannya. Nama dan email dipindah ke `reporters`, dan `reports` menyimpan `reporter_id`.
- `Tiket → Kategori → Keterangan kategori`. Keterangan ditentukan oleh kategorinya. Jika tetap di `reports`, mengubah keterangan satu kategori berarti mengubah banyak baris (anomali update). Kategori dan keterangannya dipindah ke `categories`, dan `reports` menyimpan `category_id`.
- Kanal dipisah ke `channels` dengan pola yang sama, agar penulisan nama kanal seragam dan perubahan nama cukup dilakukan di satu baris. `reports` menyimpan `channel_id`.

### Keputusan desain: pemisahan status
Pemisahan status bukan bagian dari langkah normalisasi di atas, melainkan keputusan desain untuk mencatat riwayat. Setiap perubahan status punya waktu, catatan, dan admin sendiri, dan perubahan baru tidak boleh menimpa yang lama. Karena itu status disimpan sebagai baris-baris di `status_histories` dan **tidak** disimpan di `reports`, sehingga tidak ada data yang tersimpan di dua tempat. Status terakhir dibaca lewat view (bagian 6).

Hasil akhirnya adalah 8 tabel seperti di ERD, semuanya dalam 3NF.

## 6. VIEW `v_report_status`

Karena status hanya disimpan di `status_histories`, status terakhir setiap laporan dibaca lewat VIEW berikut. VIEW tidak menyimpan data. Isinya hanya kueri yang tersimpan, jadi tidak menimbulkan redundansi.

```sql
CREATE VIEW v_report_status AS
SELECT h.report_id, h.status, h.changed_at
FROM status_histories h
WHERE h.history_id = (
    SELECT MAX(h2.history_id)
    FROM status_histories h2
    WHERE h2.report_id = h.report_id
);
```

Dipakai oleh daftar laporan admin (filter status, FR-08), dashboard rekap per status (FR-07), dan halaman lacak (FR-04).

## 7. Aturan integritas di aplikasi

| No | Aturan | Alasan |
|---|---|---|
| 1 | **Kirim laporan memakai satu transaksi.** Insert ke `reporters` (jika perlu), `reports`, `indicators` (jika belum ada), `report_indicators`, dan `status_histories` dijalankan dalam satu `beginTransaction()` … `commit()`. Jika satu langkah gagal, semuanya dibatalkan dengan `rollBack()`. | Mencegah laporan tersimpan tanpa indikator atau tanpa status awal. |
| 2 | **Jumlah indikator per laporan: minimal 1, maksimal 5.** Dibatasi di formulir dan dicek ulang di PHP. Indikator yang sama (setelah normalisasi) dalam satu laporan hanya disimpan sekali, dan halaman kode tiket menyebut jumlah isian yang digabung (TC-143). | Menjaga formulir tetap sederhana dan mencegah penyalahgunaan. Duplikat dalam satu laporan juga akan ditolak oleh PK gabungan `report_indicators`. |
| 3 | **Pelapor dengan email yang sama memakai baris yang sudah ada.** Jika email diisi dan sudah tercatat di `reporters`, `reporter_id` lama dipakai dan nama yang tersimpan tidak ditimpa. Jika email kosong, dibuat baris baru karena identitasnya tidak bisa dipastikan. | Mencegah data pelapor ganda. Didukung oleh UNIQUE pada `reporters.email`. |
| 4 | **Kode tiket acak.** Dibuat dengan `random_bytes()`. Sebelum disimpan, kode dicek dengan `SELECT`; jika kebetulan sudah dipakai, dibuat ulang (paling banyak 5 kali). Kolom `ticket_code` tetap UNIQUE sebagai pengaman terakhir. | Kode berurutan bisa ditebak sehingga orang lain dapat melihat status laporan milik orang lain (celah IDOR). |
| 5 | **Mengubah status = menambah baris riwayat.** Tidak ada `UPDATE` atau `DELETE` pada `status_histories` dari antarmuka admin. | Riwayat penanganan tetap utuh dan bisa dipertanggungjawabkan. |
| 6 | **Edit laporan dibatasi** pada `category_id` dan `channel_id`. `incident_date` dan `chronology` tidak bisa diubah admin, dan nilai kiriman untuk keduanya diabaikan di server. Indikator tidak diubah dari halaman ini, melainkan dikelola di halaman indikator. | Tanggal dan kronologi adalah keterangan pelapor. Admin hanya mengoreksi klasifikasi (kategori dan kanal), sehingga isi laporan tidak bisa dimanipulasi. Jika sebuah laporan tidak layak, admin menghapusnya atau mengubah statusnya. |
| 7 | **Hapus data hanya lewat form POST dengan konfirmasi.** | Mencegah data terhapus karena satu klik link yang tidak disengaja. |
| 8 | **Edit indikator dibatasi** pada `verification_status` dan `note`. `type` dan `value` tidak bisa diubah; jika salah, admin menambah indikator baru. Saat admin menambah indikator yang `(type, value)`-nya sudah ada, sistem menampilkan pesan "sudah tercatat" beserta tautan ke data yang ada. | Mengubah nilai bisa bentrok dengan UNIQUE `(type, value)` dan mengubah bukti laporan yang sudah masuk. |
| 9 | **Pelapor ikut dihapus bersama laporan terakhirnya.** Hapus laporan dijalankan dalam satu transaksi: laporan dihapus, lalu baris `reporters`-nya dihapus hanya jika tidak ada laporan lain yang memakainya (`NOT EXISTS`). Laporan anonim melewati langkah ini. | Nama dan email pelapor tidak disimpan lebih lama dari yang diperlukan (NFR-09). Pemeriksaan laporan lain wajib karena satu email bisa punya beberapa laporan (aturan 3); tanpa itu, laporan lain diam-diam menjadi anonim lewat `SET NULL`. |

### Alasan edit laporan hanya untuk kategori dan kanal

Tabel `reports` tetap punya operasi Update (FR-08), tetapi dibatasi pada dua kolom klasifikasi.

**Kegunaannya:**
1. Pelapor awam memilih kategori dan kanal sendiri di formulir Lapor dan bisa keliru, misalnya "Pencurian akun" dengan "Lainnya", atau WhatsApp dengan SMS. Petugas TI yang meninjau laporan punya konteks untuk membetulkannya.
2. Rekap dashboard "Per kategori" dan "Per kanal" dihitung dari `category_id` dan `channel_id`. Klasifikasi yang keliru dan tidak bisa dikoreksi membuat data tren ikut keliru.
3. Tanpa edit, satu-satunya jalan adalah menghapus laporan, yang ikut membuang kronologi dan riwayat statusnya. Mengoreksi satu kolom jauh lebih ringan.
4. Kategori dan kanal adalah data hasil kurasi dari daftar yang dikelola admin, bukan kesaksian pelapor, jadi wajar dirapikan oleh petugas.

**Kenapa tidak berisiko manipulasi:** `incident_date` dan `chronology` adalah keterangan pelapor dan sengaja dikunci. Halaman edit tidak memuat kolom isiannya, dan nilai kiriman untuk keduanya diabaikan di server (TC-35 dan TC-69 di `04_pengujian.md`). Pelapor, kode tiket, indikator, dan riwayat status juga tidak bisa diubah dari halaman ini. Laporan yang tidak layak tidak diedit, tetapi diberi status Tidak valid atau dihapus.

**Batasan yang diketahui:** perubahan kategori dan kanal belum dicatat jejaknya. `updated_at` hanya menunjukkan kapan terakhir diubah, bukan siapa dan apa yang berubah. Rencana perbaikannya ada di `05_deploy_pemeliharaan.md` bagian 7.

### Logika hasil fitur Cek

| Kondisi setelah nilai dinormalisasi | Hasil yang ditampilkan |
|---|---|
| Ditemukan, `verification_status = 'phishing'` | **Terverifikasi phishing.** Jangan diklik atau dibalas. |
| Ditemukan, `verification_status = 'belum'` | **Tercatat, masih ditinjau.** Jumlah laporan terkait ditampilkan jika ada. Disertai tombol menuju formulir lapor, agar korban berikutnya ikut melapor. |
| Ditemukan, `verification_status = 'bukan_phishing'` | **Sudah diperiksa, tidak terbukti phishing.** Tetap waspada. |
| Tidak ditemukan | **Belum ada data.** Bukan jaminan aman. Disertai tombol menuju formulir lapor. |

## 8. Aturan normalisasi nilai indikator

Aturan ini diterapkan di PHP sebelum data disimpan ke `indicators.value` dan sebelum pencarian di fitur Cek. Jenis indikator selalu dipilih pengguna lewat dropdown (di formulir lapor maupun di halaman Cek), sehingga aturan yang dipakai jelas:

| Jenis | Aturan | Contoh |
|---|---|---|
| url | Hapus spasi di tepi. Kembalikan bentuk defanged (`[.]`, `(.)`, `{.}`, `[dot]`, dan `(dot)` menjadi `.`, `[://]` dan `[:]//` menjadi `://`, `hxxp` di awal menjadi `http`). Pembungkus `<` dan tanda kutip di awal dibuang, begitu juga tanda yang ikut tersalin di akhir alamat (`.` `,` `;` `:` `!` `"` `'` `>`, dan `)` tanpa pasangan `(`). Garis miring terbalik (`\`) sebelum `?` atau `#` pertama diubah menjadi `/`. Hapus `http://`/`https://`. Nama domain berakhir di `/`, `?`, atau `#` pertama; bagian sebelum `@` di nama domain dibuang, lalu `www.` dibuang. Titik di akhir domain dan port bawaan `:80`/`:443` dibuang; port lain tetap. Domain berhuruf non-Latin diubah ke punycode (`xn--...`, butuh ekstensi PHP `intl`). Nama domain menjadi huruf kecil. `#bagian` dan parameter pelacak (`utm_*`, `fbclid`, `gclid`, `msclkid`, `igshid`, dan sejenisnya) dibuang; parameter lain tetap. `/` atau `?` di akhir dibuang | `HTTPS://WWW.Sso-Kampus-Verify.example/login/` → `sso-kampus-verify.example/login`; `hxxps://sso.kampus.ac.id@situs-palsu[.]example/masuk` → `situs-palsu.example/masuk`; `situs-palsu.example?ref=wa` tetap; `kаmpus.ac.id` (huruf "а" Kiril) → `xn--kmpus-4ve.ac.id`; `https://situs-palsu.example.:443/masuk` → `situs-palsu.example/masuk`; `https://situs-palsu.example\@kampus.ac.id/login` → `situs-palsu.example/@kampus.ac.id/login`; `https://situs-palsu.example/login.` → `situs-palsu.example/login`; `<hxxps://situs-palsu(.)example/login>` → `situs-palsu.example/login` |
| email | Hapus spasi di tepi, kembalikan `[.]`, `(.)`, dan `{.}` menjadi `.`, ubah menjadi huruf kecil. Bentuk `"Nama" <alamat>` diambil alamat di dalam `<...>`, dan tanda kutip di tepi dibuang. Buang awalan `mailto:` beserta `?subject=...`, ubah `[at]`, `(at)`, atau `[@]` (boleh dengan spasi) menjadi `@` dan `[dot]` atau `(dot)` menjadi `.`, lalu buang titik di akhir | `Admin.SSO@Kampus-Verify.example` → `admin.sso@kampus-verify.example`; `info@kampus-verify[.]example` → `info@kampus-verify.example`; `info [at] kampus-verify[.]example`, `info(at)kampus-verify(dot)example`, `info[@]kampus-verify(.)example`, dan `mailto:Info@Kampus-Verify.example?subject=hadiah` → `info@kampus-verify.example`; `"Bagian Akademik" <Info@Kampus-Verify.example>` → `info@kampus-verify.example` |
| phone | Isian yang memuat huruf ditolak (sejak 2026-12-04, TC-146), lalu hapus semua karakter selain angka. Awalan `+` atau `00` berarti nomor ditulis dengan kode negara (`00` dibuang). Tanpa awalan itu, `0` di depan diganti `62`. Nomor Indonesia disimpan `62...` dan `0` yang tepat setelah `62` dibuang; nomor luar negeri disimpan dengan `+` (format E.164). Nomor valid bila berbentuk `62` diikuti 7 sampai 13 angka, atau `+` dan kode negara selain 62 dengan total 8 sampai 15 angka. Nomor tanpa `+`, `00`, `0`, atau `62` di depan ditolak karena kode negaranya tidak pasti | `0812-0000-1111` → `6281200001111`; `+62 0812-0000-1111` → `6281200001111`; `+1 (202) 555-0143` dan `001 202 555 0143` → `+12025550143`; `812-0000-1111` dan `0812-0000-1111 (WA 2)` ditolak |

Path URL tidak diubah menjadi huruf kecil, karena pada sebagian server path membedakan huruf besar dan kecil. Karena itu kolom `value` memakai collation `utf8mb4_bin`: `tautan-pendek.example/XY9K` dan `tautan-pendek.example/xY9k` dianggap dua alamat berbeda di Cek, Lapor, dan kunci unik. Sebelum 2026-12-03 kolom ini ikut collation tabel (`utf8mb4_unicode_ci`), sehingga keduanya dianggap sama (TC-105). Pencarian di daftar indikator admin tetap tidak peka huruf. Sejak 2026-12-04 (TC-117), kata kunci pencarian admin juga dicari dalam bentuk normalisasinya untuk tiap jenis, jadi `hxxps://situs-palsu[.]example/masuk`, `https://situs-palsu.example/masuk`, dan `0812-0000-1111` menemukan nilai yang tersimpan. Bentuk nomor hanya dipakai jika kata kunci memang terlihat seperti nomor, agar kata kunci seperti `situs123` tidak mencocokkan nomor yang mengandung `123`.

Alasan aturan tambahan (2026-12-03):
- **Bentuk defanged:** peringatan phishing, dan aplikasi ini sendiri (halaman Lacak dan admin), menulis alamat dalam bentuk `hxxp` dan `[.]`. Nilai yang disalin dari sana harus tetap bisa dicek dan dilaporkan.
- **Bagian sebelum `@`:** pada `https://kampus.ac.id@situs-palsu.example`, peramban membuka `situs-palsu.example` dan mengabaikan `kampus.ac.id`. Yang disimpan dan dicocokkan adalah situs tujuan sebenarnya. Teks asli dari pelapor tetap tersimpan di `report_indicators.raw_value` dan ditampilkan di detail laporan admin sebagai "Ditulis pelapor". Sejak 2026-12-04 (TC-132), masukan jenis URL yang berbentuk alamat email (tanpa `https://`, jalur, `?`, atau `#`, misalnya `penipu@gmail.com`) ditolak dengan pesan "Ini terlihat seperti alamat email. Jika ini email, pilih jenis Email. Jika ini tautan, tulis lengkap dengan https://." Sebelumnya masukan itu diam-diam disimpan sebagai domainnya saja (`gmail.com`). Penyamaran dengan `@` tetap dikenali jika ditulis dengan `https://` atau berjalur (fungsi `pesan_url_mirip_email()`).
- **Punycode:** domain tiruan dengan huruf mirip (homoglyph) terlihat sama dengan aslinya. Dalam bentuk punycode, perbedaannya terlihat. Tanpa ekstensi `intl`, nilai seperti itu ditolak dengan pesan format biasa.
- **`#bagian` dan parameter pelacak:** `#bagian` tidak pernah dikirim peramban ke server, dan parameter pelacak berbeda di setiap tautan yang dibagikan walaupun tujuannya sama. Keduanya membuat Cek meleset jika ikut dicocokkan. Contoh: `situs-palsu.example/masuk?utm_source=wa&ref=x#atas` → `situs-palsu.example/masuk?ref=x`.
- **Port bawaan, titik di akhir domain, `[at]`, dan `mailto:` (2026-12-04, TC-113):** `contoh.example:443/login` dan `contoh.example/login` adalah alamat yang sama, tetapi sebelumnya tersimpan sebagai dua indikator sehingga Cek bisa meleset. Titik di akhir domain, `[at]`/`(at)`, dan `mailto:` sebelumnya membuat masukan yang wajar ditolak.
- **Garis miring terbalik (2026-12-04, TC-114):** peramban membaca `\` sebagai `/` sebelum `?` atau `#`, jadi `https://situs-palsu.example\@kampus.ac.id/login` membuka `situs-palsu.example` dengan jalur `/@kampus.ac.id/login`. Sebelumnya aplikasi menganggap `kampus.ac.id` sebagai pemilik situs, sehingga tautan ke situs lain bisa tampak "tidak terbukti phishing" dan laporannya tersimpan atas nama situs kampus. `\` di dalam `?parameter` dibiarkan, sama seperti peramban. Teks asli yang memuat `\` tetap ditampilkan ke admin sebagai "Ditulis pelapor".
- **`[dot]` dan `(dot)` di email (2026-12-04, TC-120):** peringatan phishing menyamarkan titik sama seringnya dengan `@`. Sebelumnya `info [at] kampus-verify [dot] example` ditolak sebagai email tidak valid, padahal `[at]` sudah diterima.
- **Tanda baca di akhir URL (2026-12-04, TC-130):** tautan sering disalin dari akhir kalimat (`Klik https://situs-palsu.example/login.`). Sebelumnya titik, koma, atau tutup kurung itu ikut tersimpan, sehingga alamat yang sama tercatat dua kali dan Cek alamat yang bersih menjawab "Belum ada data". Akibatnya, alamat yang memang berakhir dengan tanda itu dicocokkan tanpa tanda tersebut; tutup kurung yang punya pasangan (`/wiki/A_(b)`) tetap. Teks asli tetap tersimpan di `raw_value`, dan tanda baca di akhir tidak dihitung sebagai perbedaan bermakna di "Ditulis pelapor".
- **Email bernama, pembungkus URL, dan bentuk defanged lain (2026-12-04, TC-135 sampai TC-137):** pengirim yang disalin dari Outlook atau Thunderbird berbentuk `"Nama" <alamat>`, email teks biasa membungkus tautan dengan `<...>`, dan alamat dari kode HTML membawa tanda kutip. Sebelumnya email bernama ditolak, dan URL phishing yang sudah terverifikasi dijawab "Belum ada data" jika ada `"` atau `>` di akhirnya. Bentuk defanged `(.)`, `{.}`, `[dot]`, `(dot)`, `[://]`, dan `[:]` kini diterima di URL. Saat itu email baru menerima `[dot]` dan `(dot)`; `(.)` dan `{.}` di email menyusul pada TC-147. Nama tampilan pengirim tetap tersimpan di `raw_value` dan ditampilkan ke admin sebagai "Ditulis pelapor", karena nama yang diaku pengirim membantu menilai penyamarannya. Email bernama atau berkutip yang diisi saat jenis URL dipilih tetap ditolak dengan petunjuk TC-132.
- **Nomor dengan keterangan berhuruf (2026-12-04, TC-146):** semua karakter selain angka dibuang, jadi angka di keterangan ikut menjadi bagian nomor: `0812-3456-7890 (WA 2)` tersimpan `62812345678902`, dan Cek nomor yang benar menjawab "Belum ada data". Isian jenis Nomor yang memuat huruf kini ditolak dengan pesan "Tulis nomornya saja, tanpa keterangan berhuruf." Yang ditolak hanya huruf: karakter tak terlihat dari salinan WhatsApp (penanda arah teks) tetap dibuang. Akibatnya awalan seperti `WA: 0812-...` juga ditolak.
- **`[@]`, `(.)`, dan `{.}` di email (2026-12-04, TC-147):** `admin.sso[@]kampus-verify[.]example`, alamat yang terverifikasi phishing di data awal, sebelumnya ditolak sebagai email tidak valid. Bentuk defanged email kini sama dengan URL untuk titik.
- Aturan yang sama dipakai alat bedah alamat di beranda (`assets/js/bedah_alamat.js`), yang memakai pengubah punycode bawaan peramban. Pengecualian: alat itu menampilkan port sebagai bagian terpisah dan belum menerima titik di akhir domain yang diikuti jalur (contoh.example./login). Titik di akhir seluruh alamat ikut dibuang sebagai tanda baca.
