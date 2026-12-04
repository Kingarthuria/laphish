<?php
/**
 * Fungsi bantu yang dipakai di semua halaman.
 */

/** Escape output HTML untuk mencegah XSS (NFR-02). */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Path relatif ke akar aplikasi, dari halaman publik ('') maupun admin ('../'). */
function url(string $path = ''): string
{
    return ROOT_REL . ltrim($path, '/');
}

/**
 * Alamat berkas di assets/ dengan penanda versi (waktu ubah berkas).
 * Penanda membuat peramban memuat ulang CSS dan JS setelah berkasnya berubah, bukan memakai salinan lama dari cache.
 */
function asset(string $path): string
{
    $file = dirname(__DIR__) . '/' . ltrim($path, '/');
    $versi = is_file($file) ? (string) filemtime($file) : '0';
    return url($path) . '?v=' . $versi;
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Nilai teks dari $_GET atau $_POST (NFR-07).
 * Form yang diubah sendiri bisa mengirim array (misalnya name[]=a). Array dianggap kosong,
 * sehingga tidak memicu PHP Warning dan tidak tersimpan sebagai teks "Array".
 * Baris baru diseragamkan menjadi \n. Peramban mengirim baris baru dari <textarea> sebagai \r\n (2 karakter),
 * padahal maxlength di peramban menghitungnya 1 karakter. Tanpa ini, kronologi 3.000 karakter yang lolos
 * di peramban ditolak server karena terhitung lebih dari 3.000.
 */
function teks_input(array $sumber, string $kunci, string $bawaan = ''): string
{
    $nilai = $sumber[$kunci] ?? $bawaan;
    return is_string($nilai) ? str_replace(["\r\n", "\r"], "\n", $nilai) : '';
}

/**
 * Nomor id (atau nomor halaman) dari $_GET atau $_POST (NFR-07). Hasilnya 0 jika nilai bukan teks berisi angka saja.
 * (int) tidak dipakai langsung: (int) pada array menghasilkan 1, sehingga kiriman channel_id[]=6 terbaca sebagai id 1
 * (data lain yang diubah atau dihapus). (int) juga menerima "6abc" sebagai 6 dan "1e3" sebagai 1000.
 * Nilai 0 selalu berarti "tidak ada", karena id di database dimulai dari 1.
 */
function id_input(array $sumber, string $kunci): int
{
    $nilai = $sumber[$kunci] ?? '';
    return is_string($nilai) && preg_match('/^[0-9]{1,9}$/', $nilai) ? (int) $nilai : 0;
}

/* ---------------- Pesan flash (tampil sekali setelah redirect) ---------------- */

/** @param string $type sukses | galat | info | peringatan */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/**
 * Escape tanda % dan _ (juga \, karakter escape bawaan MariaDB) supaya teks dicocokkan apa adanya di LIKE,
 * bukan sebagai "karakter apa saja".
 */
function like_escape(string $teks): string
{
    return addcslashes($teks, '\\%_');
}

/** Pola LIKE "mengandung teks", untuk kolom cari di halaman admin. */
function like_mengandung(string $teks): string
{
    return '%' . like_escape($teks) . '%';
}

function take_flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

/**
 * Nama kategori dan kanal "Lainnya". Isinya campuran, jadi di setiap daftar (pilihan di form Lapor dan admin,
 * tabel kategori dan kanal, batang dashboard) selalu ditaruh paling bawah. Dashboard juga tidak pernah menyorotnya.
 * Dikenali dari namanya, jadi form Edit kategori dan kanal menolak penggantian nama "Lainnya" (lihat docs/05_deploy_pemeliharaan.md bagian 6).
 */
const NAMA_LAINNYA = 'Lainnya';

/**
 * Nama kategori atau kanal dirapikan sebelum disimpan: karakter tak terlihat (zero-width space dan sejenisnya) dibuang,
 * spasi beruntun (termasuk NBSP) menjadi satu spasi, dan ejaan lain dari "Lainnya" (lainnya, LAINNYA) dibakukan.
 * Tanpa ini "Pencurian  akun" (dua spasi) tersimpan sebagai kategori kedua yang tampil sama persis di layar,
 * karena peramban menampilkan spasi beruntun sebagai satu spasi.
 */
function rapikan_nama(string $nama): string
{
    $nama = trim(preg_replace('/[\p{Z}\s]+/u', ' ', preg_replace('/\p{Cf}+/u', '', $nama) ?? '') ?? '');
    return mb_strtolower($nama) === mb_strtolower(NAMA_LAINNYA) ? NAMA_LAINNYA : $nama;
}

/**
 * Konfirmasi hapus (NFR-10). Dengan JavaScript, app.js menampilkan dialog lalu menambahkan konfirmasi=1 ke form.
 * Tanpa JavaScript, kolom_konfirmasi_hapus() memunculkan kotak centang wajib "Ya, hapus". Server hanya menghapus
 * jika konfirmasi=1 ikut terkirim, jadi satu klik tanpa JavaScript tidak langsung menghapus data.
 */
function hapus_dikonfirmasi(): bool
{
    return teks_input($_POST, 'konfirmasi') === '1';
}

/** Kotak centang konfirmasi di form hapus, hanya tampil jika JavaScript mati (<noscript>). */
function kolom_konfirmasi_hapus(): string
{
    return '<noscript><label class="small me-2 text-nowrap"><input class="form-check-input me-1" type="checkbox" name="konfirmasi" value="1" required>Ya, hapus</label></noscript>';
}

/* ---------------- Indikator ---------------- */

const INDICATOR_TYPES = ['url' => 'URL', 'email' => 'Email', 'phone' => 'Nomor'];

// Contoh isian per jenis indikator (placeholder) di form Lapor dan form Tambah indikator admin.
// assets/js/app.js menggantinya saat jenis yang dipilih berubah.
const CONTOH_INDIKATOR = ['url' => 'https://contoh.example/login', 'email' => 'penipu@contoh.example', 'phone' => '0812-3456-7890'];

/**
 * Kebalikan dari defang(): "[.]" menjadi "." dan "hxxp" di awal menjadi "http".
 * Peringatan phishing (dan aplikasi ini sendiri) sering menulis alamat dalam bentuk defanged,
 * jadi nilai yang disalin dari sana tetap bisa dicek dan dilaporkan.
 * Bentuk lain yang juga umum ikut dikenali: titik sebagai (.), {.}, [dot], atau (dot), dan "://" sebagai [://] atau [:]//.
 * Email sudah menerima [dot] dan (dot) (normalize_indicator()), jadi URL kini menerima bentuk yang sama.
 * "hxxp" juga dikenali jika alamatnya diawali tanda < atau tanda kutip (dibuang buang_tanda_akhir()).
 * Aturannya sama dengan refang() di assets/js/bedah_alamat.js.
 */
const BENTUK_DEFANG = ['[.]' => '.', '(.)' => '.', '{.}' => '.', '[dot]' => '.', '(dot)' => '.', '[://]' => '://', '[:]' => ':'];

function refang(string $value): string
{
    $v = str_ireplace(array_keys(BENTUK_DEFANG), array_values(BENTUK_DEFANG), $value);
    return preg_replace('#^([<"\']*)hxxp#i', '$1http', $v);
}

/**
 * Garis miring terbalik (\) sebelum ?parameter atau #bagian diubah menjadi /, karena peramban memperlakukannya sama.
 * Tanpa ini, https://situs-jahat.example\@kampus.ac.id dibaca sebagai situs kampus.ac.id, padahal peramban
 * membuka situs-jahat.example (bagian \@kampus.ac.id menjadi jalur). Aturannya sama dengan parse() di
 * assets/js/bedah_alamat.js. Teks asli tetap tersimpan di raw_value.
 */
function garis_miring_url(string $value): string
{
    $cut = strcspn($value, '?#');
    return str_replace('\\', '/', substr($value, 0, $cut)) . substr($value, $cut);
}

/**
 * Buang tanda baca yang ikut tersalin di akhir alamat: . , ; : ! dan ) yang tidak punya pasangan (.
 * Tautan sering disalin dari akhir kalimat ("Klik https://situs.example/login."), dan tanpa ini alamat yang sama
 * tersimpan dua kali (dengan dan tanpa titik), sehingga Cek alamat yang bersih menjawab "Belum ada data".
 * Akibatnya, alamat yang memang berakhir dengan tanda itu dicocokkan tanpa tanda tersebut. Teks asli tetap di raw_value.
 * Pembungkus alamat juga dibuang: tanda < > (email teks biasa menulis tautan sebagai <https://...>) dan tanda kutip
 * (alamat yang disalin dari kode HTML atau kalimat berkutip). Tanpa ini, alamat phishing yang sudah terverifikasi
 * dijawab "Belum ada data" hanya karena ada " atau > di akhirnya.
 * Aturannya sama dengan buangTandaAkhir() di assets/js/bedah_alamat.js.
 */
function buang_tanda_akhir(string $value): string
{
    $value = ltrim($value, '<"\'');
    while ($value !== '') {
        $akhir = substr($value, -1);
        if (str_contains('.,;:!"\'>', $akhir) || ($akhir === ')' && !str_contains($value, '('))) {
            $value = substr($value, 0, -1);
            continue;
        }
        break;
    }
    return $value;
}

/**
 * Parameter pelacak kampanye dan klik. Nilainya berbeda di setiap tautan yang dibagikan, padahal tujuannya sama,
 * sehingga ikut dibuang saat normalisasi. Parameter lain (misalnya ?ref= atau ?id=) dibiarkan, karena bisa menjadi
 * bagian penting tautan phishing. Semua parameter berawalan utm_ juga dibuang.
 */
const PARAMETER_PELACAK = ['fbclid', 'gclid', 'dclid', 'gbraid', 'wbraid', 'msclkid', 'igshid', 'yclid', 'twclid', 'ttclid', 'li_fat_id', 'mc_cid', 'mc_eid', '_ga', '_gl'];

/**
 * Dari bagian URL setelah nama domain (jalur, ?parameter, #bagian): buang #bagian dan parameter pelacak.
 * #bagian tidak pernah dikirim peramban ke server, jadi tidak mengubah halaman yang dituju.
 */
function buang_pelacak(string $rest): string
{
    $hash = strpos($rest, '#');
    if ($hash !== false) {
        $rest = substr($rest, 0, $hash);
    }
    $tanya = strpos($rest, '?');
    if ($tanya === false) {
        return $rest;
    }
    $sisa = array_filter(explode('&', substr($rest, $tanya + 1)), function (string $pasangan): bool {
        $nama = strtolower(urldecode(explode('=', $pasangan, 2)[0]));
        return $pasangan !== '' && !str_starts_with($nama, 'utm_') && !in_array($nama, PARAMETER_PELACAK, true);
    });
    return substr($rest, 0, $tanya) . ($sisa ? '?' . implode('&', $sisa) : '');
}

/**
 * Pisahkan nama domain dan port. Titik di akhir domain (contoh.example.) dibuang karena peramban membuka situs yang sama.
 * Port bawaan :80 dan :443 juga dibuang: http:// dan https:// sudah dibuang saat normalisasi, jadi contoh.example:443/login
 * dan contoh.example/login adalah alamat yang sama. Port lain (misalnya :8080) tetap disimpan.
 * @return array{0: string, 1: string} [nama domain, port dengan titik dua atau string kosong]
 */
function pisah_port(string $host): array
{
    preg_match('#^(.*?)(:\d+)?$#', $host, $m);
    $port = $m[2] ?? '';
    return [rtrim($m[1], '.'), $port === ':80' || $port === ':443' ? '' : $port];
}

/** Normalisasi nilai indikator sesuai docs/02a_desain_database.md bagian 8. */
function normalize_indicator(string $type, string $raw): string
{
    $raw = trim($raw);
    switch ($type) {
        case 'url':
            $v = preg_replace('#^https?://#i', '', garis_miring_url(buang_tanda_akhir(refang($raw))));
            // Alamat situs berakhir di garis miring, tanda tanya, atau pagar pertama
            $cut = strcspn($v, '/?#');
            $host = substr($v, 0, $cut);
            $rest = substr($v, $cut);
            // Bagian sebelum @ (contoh: kampus.ac.id@situs-palsu.top) diabaikan peramban saat memilih situs,
            // jadi yang disimpan dan dicocokkan adalah situs tujuan sebenarnya. Teks asli tetap ada di raw_value.
            $at = strrpos($host, '@');
            if ($at !== false) {
                $host = substr($host, $at + 1);
            }
            $host = preg_replace('#^www\.#i', '', $host);
            [$host, $port] = pisah_port($host);
            // Domain berhuruf non-Latin (misalnya "а" Kiril yang mirip "a" Latin) diubah ke punycode (xn--...),
            // bentuk yang juga dipakai peramban, sehingga alamat tiruan terlihat berbeda dari aslinya.
            // Butuh ekstensi intl; tanpa ekstensi itu nilainya dibiarkan dan ditolak oleh validate_indicator().
            if (preg_match('/[^\x00-\x7F]/', $host) && function_exists('idn_to_ascii')) {
                $host = idn_to_ascii($host, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46) ?: $host;
            }
            return rtrim(strtolower($host) . $port . buang_pelacak($rest), '/?');
        case 'email':
            // Titik defanged sama dengan URL: [.], (.), dan {.}. [dot] dan (dot) diubah di bawah (boleh berspasi).
            $v = strtolower(str_replace(['[.]', '(.)', '{.}'], '.', $raw));
            // Pengirim yang disalin dari Outlook atau Thunderbird berbentuk "Nama" <alamat>: yang dicocokkan alamat di dalam <...>.
            // Nama tampilan tetap tersimpan di raw_value (teks_asli_bermakna() menampilkannya ke admin).
            if (preg_match('#<([^<>]+)>\s*$#', $v, $m)) {
                $v = $m[1];
            }
            $v = trim($v, " \t\"'");
            // Tautan email yang disalin bisa membawa mailto: dan ?subject=...; yang dicocokkan hanya alamatnya.
            $v = explode('?', preg_replace('#^mailto:#', '', $v), 2)[0];
            // Peringatan phishing sering menyamarkan @ menjadi [at], (at), atau [@], dan titik menjadi [dot] atau (dot),
            // kadang dengan spasi di sekitarnya. Keduanya diterima agar penyamaran @ dan titik diperlakukan sama.
            $v = preg_replace('#\s*(\[at\]|\(at\)|\[@\])\s*#', '@', $v);
            $v = preg_replace('#\s*(\[dot\]|\(dot\))\s*#', '.', $v);
            return rtrim($v, '.');
        case 'phone':
            // Awalan + atau 00 berarti nomor ditulis lengkap dengan kode negara
            $international = str_starts_with($raw, '+') || str_starts_with($raw, '00');
            $digits = preg_replace('/\D/', '', $raw);
            if (str_starts_with($raw, '00')) {
                $digits = substr($digits, 2);
            } elseif (!$international && str_starts_with($digits, '0')) {
                $digits = '62' . substr($digits, 1);
            }
            if (str_starts_with($digits, '62')) {
                // Nomor Indonesia disimpan "62..." (tanpa +). Bentuk "+62 0812..." menulis 0 setelah kode negara;
                // nol itu dibuang agar sama dengan "0812..."
                return preg_replace('/^620+/', '62', $digits);
            }
            // Nomor luar negeri disimpan dengan + (format E.164). Nomor tanpa +, 00, 0, atau 62 di depan
            // (misalnya "812-3456-7890") dibiarkan tanpa + agar ditolak validate_indicator():
            // kode negaranya tidak bisa dipastikan.
            return $international ? '+' . $digits : $digits;
    }
    return $raw;
}

/**
 * Bentuk kata kunci pencarian indikator di admin, per jenis. Nilai di database sudah dinormalisasi, jadi kata kunci
 * yang disalin dari tampilan (hxxps://...[.]example), diawali https://, atau nomor 0812-... ikut dinormalisasi
 * dengan aturan jenis itu. Bentuk nomor hanya dipakai jika kata kunci memang terlihat seperti nomor, agar kata
 * kunci "situs123" tidak mencocokkan nomor yang mengandung 123.
 * @return array<string, string> [jenis => bentuk normalisasi], hanya yang tidak kosong dan berbeda dari kata kunci
 */
function varian_cari_indikator(string $q): array
{
    $hasil = [];
    foreach (array_keys(INDICATOR_TYPES) as $t) {
        if ($t === 'phone' && !preg_match('/^[\d\s+().-]*\d[\d\s+().-]*$/', $q)) {
            continue;
        }
        $v = normalize_indicator($t, $q);
        if ($v !== '' && mb_strtolower($v) !== mb_strtolower($q)) {
            $hasil[$t] = $v;
        }
    }
    return $hasil;
}

/**
 * Isian jenis URL yang berbentuk alamat email polos (nama@domain atau mailto:nama@domain), tanpa skema seperti
 * https:// dan tanpa garis miring. Diperiksa pada teks asli, sebelum normalisasi: normalisasi URL membuang bagian
 * sebelum @ (aturan untuk kampus.ac.id@situs-palsu.top), sehingga email yang ditempel saat jenis masih URL diam-diam
 * diperiksa atau disimpan sebagai domainnya saja (penipu@gmail.com menjadi URL gmail.com).
 * Akibatnya, penyamaran dengan @ hanya diterima jika ditulis lengkap dengan skema (https://kampus.ac.id@situs-palsu.top).
 * Tautan yang disalin dari pesan hampir selalu membawa skema.
 * Mengembalikan pesan galat, atau null jika bukan jenis URL atau tidak berbentuk email.
 */
function pesan_url_mirip_email(string $type, string $raw): ?string
{
    $v = trim(refang($raw));
    // Bentuk "Nama" <alamat> dari kolom pengirim: yang diperiksa alamat di dalam <...>. Tanpa ini, sejak pembungkus < >
    // dibuang saat normalisasi URL (TC-136), "Bagian Akademik" <penipu@gmail.com> terbaca sebagai URL gmail.com.
    if (preg_match('#<([^<>]*)>\s*$#', $v, $m)) {
        $v = trim($m[1]);
    }
    if ($type !== 'url' || !preg_match('#^(mailto:)?[^\s/\\\\?\#@:<>"\']+@[^\s/\\\\?\#@:<>"\']+$#i', trim($v, '"\''))) {
        return null;
    }
    return 'Ini terlihat seperti alamat email. Jika ini email, pilih jenis Email. Jika ini tautan, tulis lengkap dengan https://.';
}

/**
 * Pesan untuk nomor telepon yang ditempel saat jenis URL (pilihan bawaan) masih dipilih. Mengembalikan null jika bukan.
 * Nomor = hanya angka, spasi, +, -, dan tanda kurung, dengan 8 sampai 15 angka. Titik tidak termasuk, agar alamat IP
 * seperti 192.168.1.1 tetap dibaca sebagai URL. Sama dengan miripNomor() di assets/js/bedah_alamat.js.
 */
function pesan_url_mirip_nomor(string $type, string $raw): ?string
{
    $v = buang_tanda_akhir(trim($raw));
    $jumlahAngka = strlen(preg_replace('/\D/', '', $v));
    if ($type !== 'url' || !preg_match('#^\+?[\d\s()-]+$#', $v) || $jumlahAngka < 8 || $jumlahAngka > 15) {
        return null;
    }
    return 'Ini terlihat seperti nomor telepon. Jika ini nomor, pilih jenis Nomor.';
}

/**
 * Nomor tujuan dari tautan chat WhatsApp (wa.me/628... atau api.whatsapp.com/send?phone=628...) yang sudah
 * dinormalisasi sebagai URL, dalam bentuk normalisasi jenis Nomor. Null jika bukan tautan seperti itu.
 * Nomor di tautan ini selalu ditulis lengkap dengan kode negara, jadi diberi + sebelum dinormalisasi
 * (nomor luar negeri tetap ber-+, nomor Indonesia menjadi 62...).
 */
function nomor_dari_tautan_wa(string $normalizedUrl): ?string
{
    if (!preg_match('#^(?:wa\.me/|api\.whatsapp\.com/send/?\?(?:[^\#]*&)?phone=)\+?(\d{8,15})(?:[/?&\#]|$)#i', $normalizedUrl, $m)) {
        return null;
    }
    $nomor = normalize_indicator('phone', '+' . $m[1]);
    return validate_indicator('phone', $nomor) === null ? $nomor : null;
}

/** Pesan untuk nilai yang formatnya tidak dikenali, per jenis indikator. */
const PESAN_FORMAT_INDIKATOR = [
    'url'   => 'Format URL tidak dikenali. Contoh: https://contoh.example/login',
    'email' => 'Format email tidak valid.',
    'phone' => 'Nomor telepon tidak valid. Contoh: 0812-3456-7890, atau nomor luar negeri dengan tanda + seperti +1 202 555 0143',
];

/**
 * Pesan untuk nomor yang ditulis bersama keterangan berhuruf, misalnya "0812-3456-7890 (WA 2)" atau "WA: 0812-...".
 * Normalisasi nomor membuang semua karakter selain angka, sehingga angka di keterangan ikut menjadi bagian nomor
 * (0812-3456-7890 (WA 2) tersimpan 62812345678902, lalu Cek nomor yang benar menjawab "Belum ada data").
 * Yang ditolak hanya huruf, bukan semua karakter lain: nomor yang disalin dari WhatsApp bisa membawa karakter
 * tak terlihat (penanda arah teks) dan spasi khusus, dan karakter itu tetap dibuang seperti sebelumnya.
 */
const PESAN_NOMOR_BERKETERANGAN = 'Tulis nomornya saja, tanpa keterangan berhuruf. Contoh: 0812-3456-7890';

/**
 * Validasi nilai yang sudah dinormalisasi. Mengembalikan pesan galat atau null jika valid.
 * $raw adalah teks asli isian. Jika pengguna mengetik sesuatu tetapi hasil normalisasinya kosong (misalnya hanya
 * "https://", tanda kutip, atau "WA" di kolom nomor), pesannya pesan format per jenis, bukan "wajib diisi",
 * karena kolomnya memang tidak kosong. "Wajib diisi" hanya untuk isian yang benar-benar kosong.
 */
function validate_indicator(string $type, string $normalized, string $raw = ''): ?string
{
    if ($normalized === '') {
        return trim($raw) !== '' && isset(PESAN_FORMAT_INDIKATOR[$type]) ? PESAN_FORMAT_INDIKATOR[$type] : 'Nilai indikator wajib diisi.';
    }
    if (mb_strlen($normalized) > 500) {
        return 'Nilai indikator terlalu panjang (maksimal 500 karakter).';
    }
    // Diperiksa setelah pemeriksaan isian kosong: "WA" atau "abc" saja (tanpa angka) tetap diberi pesan format (TC-140).
    if ($type === 'phone' && preg_match('/\p{L}/u', $raw)) {
        return PESAN_NOMOR_BERKETERANGAN;
    }
    switch ($type) {
        case 'url':
            return preg_match('#^[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9-]*[a-z0-9])?)+(:\d+)?([/?\#]\S*)?$#', $normalized)
                ? null : PESAN_FORMAT_INDIKATOR['url'];
        case 'email':
            return filter_var($normalized, FILTER_VALIDATE_EMAIL) ? null : PESAN_FORMAT_INDIKATOR['email'];
        case 'phone':
            // Indonesia: 62 + 7 sampai 13 angka. Luar negeri: + lalu kode negara dan nomor, total 8 sampai 15 angka.
            return preg_match('/^62\d{7,13}$/', $normalized) || preg_match('/^\+[1-9]\d{7,14}$/', $normalized)
                ? null : PESAN_FORMAT_INDIKATOR['phone'];
    }
    return 'Jenis indikator tidak dikenal.';
}

/**
 * Apakah teks asli pelapor (raw_value) memuat informasi yang hilang saat dinormalisasi, sehingga perlu
 * ditampilkan ke admin. Perbedaan kosmetik tidak dihitung: huruf besar-kecil, http(s)://, www., garis miring
 * atau tanda tanya di akhir, tanda baca yang ikut tersalin di akhir (buang_tanda_akhir()), dan bentuk defanged (URL); huruf besar-kecil dan defanged (email); spasi, +, -,
 * tanda kurung, dan titik (nomor). Yang tetap dihitung, misalnya: bagian sebelum @, parameter pelacak,
 * #bagian, huruf non-Latin, garis miring terbalik (\) di alamat, atau teks tambahan di kolom nomor.
 * Garis miring terbalik sengaja tidak diubah di sini: tanda itu sering dipakai untuk menyamarkan situs tujuan,
 * jadi admin perlu melihat teks aslinya.
 */
function teks_asli_bermakna(string $type, string $raw, string $value): bool
{
    // Email dibandingkan lewat normalize_indicator() dengan teks aslinya (refang() mengubah [dot] tanpa spasi di sekitarnya).
    $asli = $raw;
    $raw = trim(refang($raw));
    switch ($type) {
        case 'url':
            $r = preg_replace('#^www\.#i', '', preg_replace('#^https?://#i', '', buang_tanda_akhir($raw)));
            // Titik di akhir domain dan port bawaan :80/:443 juga kosmetik.
            $cut = strcspn($r, '/?#');
            [$host, $port] = pisah_port(substr($r, 0, $cut));
            $r = $host . $port . substr($r, $cut);
            return strtolower(rtrim($r, '/?')) !== strtolower($value);
        case 'email':
            // Perbedaan email kosmetik: huruf besar-kecil, [.], [at]/(at), [dot]/(dot), mailto: dan ?subject=, titik di akhir,
            // serta tanda <...> tanpa nama. Nama tampilan di depan <...> ("Bagian Akademik" <...>) dihitung bermakna:
            // nama yang diaku pengirim membantu admin menilai penyamarannya.
            return normalize_indicator('email', $asli) !== $value || (bool) preg_match('#\S\s*<[^<>]+>\s*$#', $asli);
        case 'phone':
            return (bool) preg_match('/[^0-9\s+\-().]/', $raw);
    }
    return false;
}

/** Tampilan "defanged": titik menjadi [.] agar tautan tidak bisa diklik (NFR-03). */
function defang(string $value): string
{
    $v = preg_replace('#^http#i', 'hxxp', $value);
    return str_replace('.', '[.]', $v);
}

/**
 * Akhiran domain yang pemiliknya berada satu label di kirinya, untuk tampilan bedah alamat.
 * - bertingkat: akhiran negara bertingkat, contoh kampus.ac.id dan situs.co.uk.
 * - hosting   : layanan hosting dan blog yang memberi setiap akun subdomain sendiri, contoh nama.github.io.
 * Daftar ini sengaja ringkas (bukan Public Suffix List lengkap), jadi akhiran yang tidak ada di sini
 * dianggap biasa: pemilik = dua label terakhir.
 * Satu-satunya sumber daftar: beranda menerimanya lewat atribut data-akhiran di index.php,
 * dan assets/js/bedah_alamat.js tidak menyimpan salinan.
 */
const AKHIRAN_DOMAIN = [
    'bertingkat' => [
        'ac.id', 'co.id', 'go.id', 'or.id', 'sch.id', 'web.id', 'my.id', 'net.id', 'mil.id', 'biz.id', 'desa.id', 'ponpes.id',
        'co.uk', 'ac.uk', 'org.uk', 'gov.uk', 'com.au', 'net.au', 'org.au', 'edu.au', 'gov.au',
        'com.my', 'edu.my', 'gov.my', 'com.sg', 'edu.sg', 'gov.sg', 'com.ph', 'com.vn', 'co.th', 'ac.th',
        'co.jp', 'ac.jp', 'co.kr', 'com.cn', 'com.hk', 'co.in', 'ac.in', 'co.nz', 'co.za', 'com.br', 'com.tr', 'com.mx',
    ],
    'hosting' => [
        'github.io', 'gitlab.io', 'netlify.app', 'vercel.app', 'pages.dev', 'workers.dev', 'web.app', 'firebaseapp.com',
        'herokuapp.com', 'onrender.com', 'glitch.me', 'repl.co', 'ngrok-free.app', 'ngrok.io', 'trycloudflare.com',
        'blogspot.com', 'wordpress.com', 'wixsite.com', 'weebly.com', 'webflow.io', 'framer.website', '000webhostapp.com',
    ],
];

/**
 * Layanan bersama: domain yang dipakai banyak orang untuk membuat tautan atau alamat email (pemendek tautan, formulir,
 * penyimpanan berkas, media sosial, layanan email umum). Satu tautan phishing di sana tidak berarti tautan lain di domain yang sama juga phishing,
 * jadi halaman Cek tidak memberi peringatan per domain untuk domain pemilik di daftar ini.
 * Bedah alamat (Cek dan beranda) juga memberi domain ini label "layanan bersama" (label_domain()), bukan "pemilik situs":
 * Google Form atau bit.ly milik Google atau bit.ly, tetapi isinya bisa dibuat penipu.
 * Dicocokkan dengan domain pemilik dari url_segments(), contoh docs.google.com -> google.com.
 * Beranda menerima daftar ini lewat atribut data-layanan-bersama di index.php (bedah_alamat.js tidak menyimpan salinan).
 */
const LAYANAN_BERSAMA = [
    // Pemendek tautan
    'bit.ly', 's.id', 'tinyurl.com', 'cutt.ly', 'rebrand.ly', 'shorturl.at', 'is.gd', 'ow.ly', 'rb.gy', 'tiny.cc', 't.co', 'goo.gl', 'lnkd.in', 'linktr.ee',
    // Formulir, dokumen, dan penyimpanan berkas
    'forms.gle', 'google.com', 'googleusercontent.com', 'office.com', 'live.com', 'sharepoint.com', 'dropbox.com', 'canva.com', 'notion.site',
    // Pesan dan media sosial
    'wa.me', 'whatsapp.com', 't.me', 'telegram.me', 'facebook.com', 'instagram.com', 'youtube.com', 'youtu.be', 'tiktok.com', 'x.com', 'twitter.com',
    // Layanan email umum: siapa pun bisa membuat alamat di sana (dipakai saat Cek email)
    'gmail.com', 'googlemail.com', 'yahoo.com', 'yahoo.co.id', 'ymail.com', 'outlook.com', 'hotmail.com', 'icloud.com', 'me.com', 'aol.com',
    'proton.me', 'protonmail.com', 'zoho.com', 'gmx.com', 'mail.com', 'yandex.com',
    // Data contoh di database/laphish.sql: pemendek tautan tiruan
    'tautan-pendek.example',
];

/**
 * Berapa label terakhir yang menjadi domain pemilik, dan apakah akhirannya layanan hosting.
 * Akhiran terpanjang yang cocok dipakai; tanpa akhiran yang cocok, pemilik = dua label terakhir.
 * @return array{0:int,1:bool}
 */
function domain_pemilik(array $labels): array
{
    $total = count($labels);
    for ($k = min(3, $total - 1); $k >= 2; $k--) {
        $akhiran = implode('.', array_slice($labels, -$k));
        if (in_array($akhiran, AKHIRAN_DOMAIN['hosting'], true)) {
            return [$k + 1, true];
        }
        if (in_array($akhiran, AKHIRAN_DOMAIN['bertingkat'], true)) {
            return [$k + 1, false];
        }
    }
    return [min(2, $total), false];
}

/**
 * Memecah URL yang sudah dinormalisasi (tanpa skema) menjadi subdomain, domain pemilik, port, dan jalur.
 * Dipakai untuk tampilan "bedah alamat" di halaman Cek dan untuk peringatan per domain (domain_tercatat_phishing()).
 * Domain pemilik ditentukan domain_pemilik() (contoh: kampus.ac.id, situs.co.uk, nama.github.io).
 */
function url_segments(string $normalized): array
{
    $cut = strcspn($normalized, '/?#');
    $host = substr($normalized, 0, $cut);
    $rest = substr($normalized, $cut);
    $port = '';
    if (preg_match('/:\d+$/', $host, $m)) {
        $port = $m[0];
        $host = substr($host, 0, -strlen($port));
    }
    $labels = explode('.', $host);
    $ip = (bool) preg_match('/^\d+(\.\d+){3}$/', $host);
    if ($ip) {
        [$n, $hosting] = [count($labels), false]; // alamat berupa angka (IP): seluruhnya dianggap satu kesatuan
    } else {
        [$n, $hosting] = domain_pemilik($labels);
    }
    return [
        'sub'     => count($labels) > $n ? implode('.', array_slice($labels, 0, -$n)) . '.' : '',
        'domain'  => implode('.', array_slice($labels, -$n)),
        'hosting' => $hosting,
        'ip'      => $ip,
        'port'    => $port,
        'rest'    => $rest,
    ];
}

/**
 * Label bagian domain di bedah alamat halaman Cek, dari hasil url_segments(). Aturannya sama dengan render() di
 * assets/js/bedah_alamat.js. Layanan bersama didahulukan: siapa pun bisa membuat tautan di sana, jadi nama domainnya
 * tidak menunjukkan siapa pembuat isinya.
 */
function label_domain(array $segmen): string
{
    // Alamat IP tidak punya nama domain, jadi tidak diberi label "pemilik situs"
    if (!empty($segmen['ip'])) {
        return 'alamat IP: tanpa nama domain';
    }
    if (in_array($segmen['domain'], LAYANAN_BERSAMA, true)) {
        return 'domain: layanan bersama, siapa pun bisa membuat tautan';
    }
    return $segmen['hosting'] ? 'domain: akun hosting, bebas didaftar' : 'domain: pemilik situs';
}

/**
 * Domain pemilik dari nilai indikator yang sudah dinormalisasi, untuk peringatan per domain di Cek.
 * URL: domain pemilik alamatnya. Email: domain pemilik bagian setelah @ (penipu@login.situs.example -> situs.example).
 * Nomor tidak punya domain, jadi hasilnya string kosong.
 */
function domain_indikator(string $type, string $normalized): string
{
    return match ($type) {
        'url'   => url_segments($normalized)['domain'],
        'email' => url_segments(substr($normalized, strrpos($normalized, '@') + 1))['domain'],
        default => '',
    };
}

/**
 * Peringatan per domain untuk halaman Cek: berapa URL dengan domain pemilik $domain yang sudah terverifikasi phishing,
 * selain $kecuali (alamat yang sedang dicek). Mengembalikan null jika tidak ada, atau jika domainnya layanan bersama.
 * Yang dihitung hanya URL, juga saat yang dicek alamat email: URL phishing berarti domain itu memang dipakai situs
 * penipu. Email phishing tidak dihitung karena alamat pengirim mudah dipalsukan (misalnya rektor@kampus.ac.id),
 * sehingga domain resmi kampus bisa ikut diberi peringatan.
 * Saringan LIKE di SQL hanya mempersempit kandidat; kecocokan domain pemilik dipastikan lewat url_segments(),
 * supaya x.co.uk tidak cocok dengan y.co.uk dan a.github.io tidak cocok dengan b.github.io.
 * @return array{domain:string,jumlah:int}|null
 */
function domain_tercatat_phishing(PDO $pdo, string $domain, string $kecuali = ''): ?array
{
    if ($domain === '' || in_array($domain, LAYANAN_BERSAMA, true)) {
        return null;
    }
    $d = like_escape($domain);
    $stmt = $pdo->prepare(
        "SELECT value FROM indicators
         WHERE type = 'url' AND verification_status = 'phishing' AND value <> ? AND (value LIKE ? OR value LIKE ?)"
    );
    $stmt->execute([$kecuali, $d . '%', '%.' . $d . '%']);
    $jumlah = 0;
    foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $value) {
        if (url_segments($value)['domain'] === $domain) {
            $jumlah++;
        }
    }
    return $jumlah > 0 ? ['domain' => $domain, 'jumlah' => $jumlah] : null;
}

/* ---------------- Pembagian halaman (daftar admin) ---------------- */

const PER_HALAMAN = 10;

/**
 * Halaman yang diminta lewat ?halaman=, dibatasi ke rentang yang ada.
 * @return array{0:int,1:int,2:int} [halaman sekarang, jumlah halaman, offset baris]
 */
function halaman_sekarang(int $totalBaris): array
{
    $jumlah = max(1, (int) ceil($totalBaris / PER_HALAMAN));
    $halaman = min(max(id_input($_GET, 'halaman'), 1), $jumlah);
    return [$halaman, $jumlah, ($halaman - 1) * PER_HALAMAN];
}

/** Rentang baris yang tampil: "11 sampai 20", atau "31" jika hanya satu baris. */
function rentang_baris(int $offset, int $jumlahBaris): string
{
    return $jumlahBaris === 1 ? (string) ($offset + 1) : ($offset + 1) . ' sampai ' . ($offset + $jumlahBaris);
}

/**
 * Filter dan nomor halaman terakhir di daftar admin (Laporan, Indikator), disimpan di session.
 * Tautan "Kembali ke daftar" dan arahan setelah Simpan memakainya (daftar_terakhir()), agar admin yang memproses
 * laporan Baru atau indikator Belum satu per satu tidak perlu memilih filter ulang setiap kali.
 */
function ingat_daftar(string $path, array $filter, int $halaman): void
{
    $q = array_filter($filter, fn($v) => $v !== '' && $v !== 0 && $v !== null) + ($halaman > 1 ? ['halaman' => $halaman] : []);
    $_SESSION['daftar'][$path] = $q ? '?' . http_build_query($q) : '';
}

/** Alamat daftar admin beserta filter terakhirnya (ingat_daftar()), untuk url() atau redirect(). */
function daftar_terakhir(string $path): string
{
    $q = $_SESSION['daftar'][$path] ?? '';
    return $path . (is_string($q) ? $q : '');
}

/**
 * Navigasi halaman: Sebelumnya, nomor halaman, Berikutnya. Filter yang aktif ikut terbawa di tautan.
 * Tidak menampilkan apa pun jika hanya ada satu halaman.
 */
function navigasi_halaman(string $path, array $filter, int $halaman, int $jumlah): string
{
    if ($jumlah <= 1) {
        return '';
    }
    $filter = array_filter($filter, fn($v) => $v !== '' && $v !== 0 && $v !== null);
    $tautan = function (int $n) use ($path, $filter): string {
        $q = $filter + ($n > 1 ? ['halaman' => $n] : []);
        return url($path . ($q ? '?' . http_build_query($q) : ''));
    };

    // Nomor yang ditampilkan: pertama, terakhir, dan satu di kiri-kanan halaman sekarang
    $nomor = array_unique(array_filter([1, $halaman - 1, $halaman, $halaman + 1, $jumlah], fn($n) => $n >= 1 && $n <= $jumlah));
    sort($nomor);

    $html = '<nav class="lp-pager" aria-label="Halaman daftar"><span class="info">Halaman ' . $halaman . ' dari ' . $jumlah . '</span><ul>';
    $html .= $halaman > 1
        ? '<li><a href="' . e($tautan($halaman - 1)) . '" rel="prev">Sebelumnya</a></li>'
        : '<li><span class="mati" aria-disabled="true">Sebelumnya</span></li>';
    $sebelum = 0;
    foreach ($nomor as $n) {
        if ($sebelum && $n > $sebelum + 1) {
            $html .= '<li><span class="mati" aria-hidden="true">...</span></li>';
        }
        $html .= $n === $halaman
            ? '<li><span class="sekarang" aria-current="page">' . $n . '</span></li>'
            : '<li><a href="' . e($tautan($n)) . '" aria-label="Halaman ' . $n . '">' . $n . '</a></li>';
        $sebelum = $n;
    }
    $html .= $halaman < $jumlah
        ? '<li><a href="' . e($tautan($halaman + 1)) . '" rel="next">Berikutnya</a></li>'
        : '<li><span class="mati" aria-disabled="true">Berikutnya</span></li>';
    return $html . '</ul></nav>';
}

/* ---------------- Kode tiket ---------------- */

/** Kode tiket acak LP-XXXXXXXX (tanpa huruf/angka yang mirip: 0, O, 1, I). */
function generate_ticket(): string
{
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $code = 'LP-';
    foreach (str_split(random_bytes(8)) as $byte) {
        $code .= $alphabet[ord($byte) % 32];
    }
    return $code;
}

/**
 * Bentuk baku kode tiket dari isian pengguna: huruf besar, semua spasi dan "-" dibuang, lalu "-" dipasang lagi setelah LP.
 * LP7F3K9QX2, lp 7f3k 9qx2, dan LP-7F3K-9QX2 menjadi LP-7F3K9QX2. Mengembalikan null jika bentuknya bukan kode tiket.
 * Dipakai halaman Lacak dan kolom cari daftar laporan admin, supaya keduanya menerima bentuk yang sama.
 */
function tiket_baku(string $isian): ?string
{
    $polos = preg_replace('/[\s-]+/', '', strtoupper($isian));
    return preg_match('/^LP[A-Z0-9]{8}$/', $polos) ? 'LP-' . substr($polos, 2) : null;
}

/* ---------------- Label dan warna status ---------------- */

const REPORT_STATUSES = [
    'baru'        => ['label' => 'Baru',        'class' => 'st-blue'],
    'ditinjau'    => ['label' => 'Ditinjau',    'class' => 'st-orange'],
    'valid'       => ['label' => 'Valid',       'class' => 'st-red'],
    'tidak_valid' => ['label' => 'Tidak valid', 'class' => 'st-grey'],
];

// Status yang bisa dipilih admin. "Baru" hanya diberikan sistem saat laporan masuk (lapor.php).
const STATUS_PILIHAN_ADMIN = [
    'ditinjau'    => REPORT_STATUSES['ditinjau'],
    'valid'       => REPORT_STATUSES['valid'],
    'tidak_valid' => REPORT_STATUSES['tidak_valid'],
];

const VERIFICATION_STATUSES = [
    'phishing'       => ['label' => 'Phishing',       'class' => 'st-red'],
    'belum'          => ['label' => 'Belum',          'class' => 'st-orange'],
    'bukan_phishing' => ['label' => 'Bukan phishing', 'class' => 'st-green'],
];

function status_badge(string $status): string
{
    $s = REPORT_STATUSES[$status] ?? ['label' => $status, 'class' => 'st-grey'];
    return '<span class="st ' . $s['class'] . '">' . e($s['label']) . '</span>';
}

function verification_badge(string $status): string
{
    $s = VERIFICATION_STATUSES[$status] ?? ['label' => $status, 'class' => 'st-grey'];
    return '<span class="st ' . $s['class'] . '">' . e($s['label']) . '</span>';
}

/* ---------------- Tanggal ---------------- */

function format_date(?string $value): string
{
    return $value ? date('d/m/Y', strtotime($value)) : '';
}

function format_datetime(?string $value): string
{
    return $value ? date('d/m/Y H.i', strtotime($value)) : '';
}
