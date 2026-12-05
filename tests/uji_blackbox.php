<?php
/**
 * Uji Black-Box otomatis lewat HTTP untuk LaPhish.
 *
 * Mencakup kasus di docs/04_pengujian.md yang bisa dijalankan tanpa peramban:
 * TC-01 sampai TC-10, TC-13 sampai TC-35, TC-37 sampai TC-56, TC-59 sampai TC-62, TC-68 sampai TC-73, TC-75 sampai TC-80, TC-82 sampai TC-97,
 * TC-101 sampai TC-121, TC-123 sampai TC-125, TC-127 sampai TC-138, TC-140 sampai TC-144, TC-146 sampai TC-160 (TC-107 dan TC-148 hanya markup; klik tombol Salin dan pergantian jenis di form indikator diuji di peramban. TC-114 hanya bagian PHP;
 * alat bedah alamat di beranda diuji di peramban).
 * TC-79 dan TC-80 butuh ekstensi intl aktif di PHP yang dipakai Apache.
 * TC-84 memundurkan waktu kirim laporan di berkas session (session.save_path dari php.ini yang sama dengan Apache)
 * agar batas 10 menit halaman tiket bisa diuji tanpa menunggu.
 * Kasus yang butuh peramban (TC-11, TC-12, TC-57, TC-58, TC-63 sampai TC-67, TC-74, TC-81, TC-98 sampai TC-100, TC-122, TC-139, TC-145) tidak ada di sini. TC-126 diuji manual dengan folder bayangan (junction) bernama admin.
 *
 * Cara pakai (aplikasi sudah berjalan di XAMPP, database berisi data awal):
 *   php tests/uji_blackbox.php
 *   php tests/uji_blackbox.php http://127.0.0.1/laphish/    (alamat lain)
 * (php dari XAMPP: php.exe di folder php pada folder instalasi XAMPP)
 *
 * Peringatan:
 * - Skrip ini MENULIS data uji ke database (laporan, indikator, kategori, kanal). Pulihkan setelahnya
 *   dengan mengimpor ulang database/laphish.sql.
 * - TC-54 dan TC-55 mengubah includes/config.php sebentar lalu mengembalikannya. Jangan hentikan skrip di tengah.
 * - Akun admin demo ditulis di bawah ($ADMIN) dan harus sama dengan yang ada di README.md. Hanya untuk dipakai di komputer sendiri (localhost).
 *
 * Kode keluar: 0 jika semua kasus lulus, 1 jika ada yang gagal.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit("Jalankan lewat baris perintah.\n");
}

// Samakan zona waktu dengan aplikasi (includes/init.php, bawaan Asia/Jakarta). php.ini CLI bisa memakai zona lain
// (misalnya Europe/Berlin), sehingga "besok" di TC-05 masih "hari ini" bagi aplikasi antara pukul 00.00 dan 06.00 WIB.
date_default_timezone_set('Asia/Jakarta');

$ROOT = dirname(__DIR__);
$BASE = rtrim($argv[1] ?? 'http://127.0.0.1/laphish/', '/') . '/';
$ADMIN = ['admin', 'LaPhish#Demo2026'];

if (!preg_match('#^http://(127\.0\.0\.1|localhost)(:\d+)?/#', $BASE)) {
    exit("Alamat harus di komputer sendiri (127.0.0.1 atau localhost).\n");
}

/* ------------------------------------------------------------------ klien HTTP */
final class Klien
{
    private string $jar;

    public function __construct(private string $base)
    {
        $this->jar = tempnam(sys_get_temp_dir(), 'lp');
    }

    public function __destruct()
    {
        @unlink($this->jar);
    }

    /**
     * $header: header tambahan, misalnya ['Origin: http://situs-lain.example'] (TC-159).
     * @return array{kode:int,url:string,isi:string,header:string}
     */
    public function minta(string $metode, string $path, array $data = [], array $header = []): array
    {
        $url = str_starts_with($path, 'http') ? $path : $this->base . ltrim($path, '/');
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_COOKIEJAR => $this->jar,
            CURLOPT_COOKIEFILE => $this->jar,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => $header,
            // Header respons dikumpulkan terpisah dari isi (semua respons, termasuk yang dialihkan)
            CURLOPT_HEADERFUNCTION => function ($ch, string $baris) use (&$kepala): int {
                $kepala .= $baris;
                return strlen($baris);
            },
        ]);
        if ($metode === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        }
        $kepala = '';
        $isi = (string) curl_exec($ch);
        $hasil = ['kode' => (int) curl_getinfo($ch, CURLINFO_HTTP_CODE), 'url' => (string) curl_getinfo($ch, CURLINFO_EFFECTIVE_URL), 'isi' => $isi, 'header' => $kepala];
        curl_close($ch);
        return $hasil;
    }

    /** Nilai cookie dari berkas cookie milik klien ini (format Netscape: kolom ke-6 nama, ke-7 nilai). */
    public function cookie(string $nama): ?string
    {
        foreach (file($this->jar, FILE_IGNORE_NEW_LINES) ?: [] as $baris) {
            $kolom = explode("\t", preg_replace('/^#HttpOnly_/', '', $baris));
            if (count($kolom) === 7 && $kolom[5] === $nama) {
                return $kolom[6];
            }
        }
        return null;
    }

    public function get(string $path): array
    {
        return $this->minta('GET', $path);
    }

    public function post(string $path, array $data, array $header = []): array
    {
        return $this->minta('POST', $path, $data, $header);
    }
}

/* ------------------------------------------------------------------ pelapor hasil */
$hasil = [];
function uji(string $id, string $judul, bool $lulus, string $catatan = ''): void
{
    global $hasil;
    $hasil[$id] = $lulus;
    printf("[%s] %-7s %s%s\n", $lulus ? 'LULUS' : 'GAGAL', $id, $judul, $lulus || $catatan === '' ? '' : "\n          -> $catatan");
}

function ada(string $isi, string $teks): bool
{
    return str_contains($isi, $teks);
}

function teks(string $html): string
{
    return trim(preg_replace('/\s+/', ' ', html_entity_decode(preg_replace('/<[^>]+>/', ' ', $html), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
}

function tiket_di(string $isi): array
{
    preg_match_all('/LP-[A-HJ-NP-Z2-9]{8}/', $isi, $m);
    return array_values(array_unique($m[0]));
}

/* ------------------------------------------------------------------ database (hanya untuk memeriksa hasil) */
$cfg = require $ROOT . '/includes/config.php';
$c = $cfg['db'];
$pdo = new PDO(sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $c['host'], $c['port'], $c['name'], $c['charset']), $c['user'], $c['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$satu = function (string $sql, array $p = []) use ($pdo) {
    $s = $pdo->prepare($sql);
    $s->execute($p);
    return $s->fetchColumn();
};
$baris = function (string $sql, array $p = []) use ($pdo) {
    $s = $pdo->prepare($sql);
    $s->execute($p);
    return $s->fetch() ?: null;
};
$hitung = fn(string $tabel): int => (int) $satu("SELECT COUNT(*) FROM $tabel");

$kat = array_column($pdo->query('SELECT name, category_id FROM categories')->fetchAll(), 'category_id', 'name');
$kan = array_column($pdo->query('SELECT name, channel_id FROM channels')->fetchAll(), 'channel_id', 'name');
$idLaporan = fn(string $tiket): int => (int) $satu('SELECT report_id FROM reports WHERE ticket_code = ?', [$tiket]);

function bentuk_lapor(array $o = []): array
{
    global $kat, $kan;
    // Tanggal kejadian relatif terhadap hari ini: lapor.php menolak tanggal lebih dari 1 tahun yang lalu (TC-119),
    // jadi tanggal tetap akan membuat semua kasus yang mengirim laporan gagal setahun kemudian.
    return array_merge([
        'action' => 'kirim', 'channel_id' => $kan['WhatsApp'], 'incident_date' => date('Y-m-d', strtotime('-15 days')), 'category_id' => $kat['Pencurian akun'],
        'chronology' => 'Menerima pesan WhatsApp berisi tautan palsu untuk keperluan uji.',
        'ind_type' => ['url'], 'ind_value' => ['bb-uji-satu.example/a'], 'name' => '', 'email' => '',
    ], $o);
}

/* ------------------------------------------------------------------ sesi */
$anon = new Klien($BASE);
$admin = new Klien($BASE);
$r = $admin->get('admin/login.php');
$r = $admin->post('admin/login.php', ['username' => $ADMIN[0], 'password' => $ADMIN[1]]);
$masuk = str_contains($r['url'], 'admin/index.php') && ada($r['isi'], 'Selamat datang');

echo "== Uji Black-Box LaPhish ($BASE)\n";
$awal = $hitung('reports') === 124 && $hitung('indicators') === 86 && $hitung('reporters') === 38;
if (!$awal) {
    echo "Catatan: database bukan data awal (124 laporan, 86 indikator, 38 pelapor). Kasus yang bergantung pada data awal akan dilewati.\n";
}
uji('TC-30', 'Login dengan akun demo', $masuk, 'url=' . $r['url']);
if (!$masuk) {
    exit("Login admin gagal, uji dihentikan.\n");
}

/* ================================================================== data awal (hanya baca) */
if ($awal) {
    // Jumlah baris per halaman yang diharapkan untuk N data dan 10 baris per halaman, misalnya 124 -> [10 x 12, 4].
    $perHalaman = fn(int $n): array => $n === 0 ? [] : array_merge(array_fill(0, intdiv($n - 1, 10), 10), [$n - 10 * intdiv($n - 1, 10)]);

    // TC-59 daftar laporan dibagi halaman
    $nLap = $hitung('reports');
    $hLap = (int) ceil($nLap / 10);
    $jumlah = [];
    $semua = [];
    for ($h = 1; $h <= $hLap; $h++) {
        $t = tiket_di($admin->get("admin/laporan.php?halaman=$h")['isi']);
        $jumlah[] = count($t);
        $semua = array_merge($semua, $t);
    }
    $h1 = $admin->get('admin/laporan.php?halaman=1')['isi'];
    uji('TC-59', 'Daftar laporan dibagi halaman', $jumlah === $perHalaman($nLap) && count(array_unique($semua)) === $nLap
        && ada(teks($h1), "Laporan 1 sampai 10 dari $nLap") && ada(teks($h1), "Halaman 1 dari $hLap"), json_encode($jumlah));

    // TC-60 daftar indikator dibagi halaman
    $nInd = $hitung('indicators');
    $jumlah = [];
    for ($h = 1; $h <= (int) ceil($nInd / 10); $h++) {
        // Dihitung dari tautan Edit (satu-satunya tombol di setiap baris).
        $jumlah[] = substr_count($admin->get("admin/indikator.php?halaman=$h")['isi'], 'indikator_form.php?id=');
    }
    uji('TC-60', 'Daftar indikator dibagi halaman', $jumlah === $perHalaman($nInd), json_encode($jumlah));

    // TC-61 nomor halaman di luar rentang
    $ok = ada(teks($admin->get('admin/laporan.php?halaman=99')['isi']), "Halaman $hLap dari $hLap");
    foreach (['0', '-3', 'abc'] as $x) {
        $ok = $ok && ada(teks($admin->get('admin/laporan.php?halaman=' . $x)['isi']), "Halaman 1 dari $hLap");
    }
    uji('TC-61', 'Nomor halaman di luar rentang atau tidak valid', $ok);

    // TC-62 filter terbawa: jumlah halaman dan baris mengikuti hasil filter, bukan seluruh laporan
    $nStatus = array_column($pdo->query('SELECT status, COUNT(*) n FROM v_report_status GROUP BY status')->fetchAll(), 'n', 'status');
    $nv = (int) ($nStatus['valid'] ?? 0);
    $ntv = (int) ($nStatus['tidak_valid'] ?? 0);
    $v = $admin->get('admin/laporan.php?status=valid')['isi'];
    $tv = $admin->get('admin/laporan.php?status=tidak_valid')['isi'];
    $kosong = $admin->get('admin/laporan.php?q=zzzzzzzz')['isi'];
    uji('TC-62', 'Filter terbawa dan jumlah halaman mengikuti hasil',
        ada(teks($v), 'Halaman 1 dari ' . (int) ceil($nv / 10)) && ada($v, 'status=valid&amp;halaman=2')
        && count(tiket_di($tv)) === min(10, $ntv) && ada($tv, 'Berikutnya') === ($ntv > 10)
        && ada($tv, 'status=tidak_valid&amp;halaman=2') === ($ntv > 10)
        && count(tiket_di($kosong)) === 0,
        "valid $nv, tidak valid $ntv");

    // TC-32 angka dashboard sesuai database (dibaca sebelum data uji ditambahkan)
    $d = teks($admin->get('admin/index.php')['isi']);
    $tot = $hitung('reports');
    $st = array_column($pdo->query("SELECT status, COUNT(*) n FROM v_report_status GROUP BY status")->fetchAll(), 'n', 'status');
    $cocok = ada($d, "Total laporan $tot");
    foreach (['baru' => 'Baru', 'ditinjau' => 'Ditinjau', 'valid' => 'Valid', 'tidak_valid' => 'Tidak valid'] as $k => $lbl) {
        $cocok = $cocok && ada($d, $lbl . ' ' . ($st[$k] ?? 0));
    }
    uji('TC-32', 'Angka di dashboard sesuai database', $cocok, $d);

    // TC-101 grafik per bulan sesuai database: dua belas bulan penuh terakhir (termasuk bulan tanpa laporan), bulan berjalan
    // tidak digambar. Dihitung ulang dengan rentang tanggal, bukan DATE_FORMAT seperti di aplikasi, agar caranya berbeda.
    // Bulan yang masih punya laporan Baru atau Ditinjau harus bertanda "belum final": jumlah titik Valid bertanda sama
    // dengan jumlah bulan seperti itu, dan keterangan di bawah grafik menyebut bulan dan jumlahnya (atau tidak muncul sama sekali).
    $dh = $admin->get('admin/index.php')['isi'];
    $namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $namaPenuh = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $zona = new DateTimeZone($cfg['app']['timezone'] ?? 'Asia/Jakarta');
    $q = $pdo->prepare("SELECT COUNT(*) AS masuk, COALESCE(SUM(v.status = 'valid'), 0) AS valid,
                               COALESCE(SUM(v.status IN ('baru', 'ditinjau')), 0) AS proses
                        FROM reports r JOIN v_report_status v ON v.report_id = r.report_id
                        WHERE r.created_at >= ? AND r.created_at < ?");
    $cocok = true; $nol = 0; $ringkas = []; $bulanUji = [];
    for ($i = 12; $i >= 0; $i--) {
        $awal = (new DateTime('first day of this month', $zona))->setTime(0, 0)->modify("-$i months");
        $akhir = (clone $awal)->modify('+1 month');
        $q->execute([$awal->format('Y-m-d H:i:s'), $akhir->format('Y-m-d H:i:s')]);
        $m = $q->fetch();
        $label = $namaBulan[(int) $awal->format('n')] . ' ' . $awal->format('Y');
        if ($i === 0) {
            $cocok = $cocok && !ada($dh, $label . ': ');
        } else {
            $cocok = $cocok && ada($dh, $label . ': ' . $m['masuk'] . ' laporan masuk, ' . $m['valid'] . ' terbukti phishing'
                . ($m['proses'] > 0 ? ', ' . $m['proses'] . ' masih diproses' : '') . '.');
            $nol += (int) $m['masuk'] === 0 ? 1 : 0;
            $ringkas[] = $m['masuk'] . '/' . $m['valid'];
            $bulanUji[] = ['nama' => $namaPenuh[(int) $awal->format('n')], 'tahun' => $awal->format('Y')] + array_map('intval', $m);
        }
    }
    $belum = array_values(array_filter($bulanUji, fn($b) => $b['proses'] > 0));
    $tanda = substr_count($dh, 'titik titik-valid sementara');
    $cocok = $cocok && $tanda === count($belum);
    if (!$belum) {
        $harap = '(tanpa keterangan belum final)';
        $cocok = $cocok && !ada(teks($dh), 'Belum final');
    } else {
        $sebut = array_map(fn($b) => "{$b['nama']} {$b['tahun']} ({$b['proses']})", $belum);
        $harap = count($belum) === 1
            ? "Belum final: {$belum[0]['proses']} laporan {$belum[0]['nama']} {$belum[0]['tahun']} masih diproses, jadi angka terbukti phishing di bulan itu bisa bertambah."
            : 'Belum final: masih ada laporan yang diproses di ' . implode(', ', array_slice($sebut, 0, -1)) . ' dan ' . end($sebut)
                . ', jadi angka terbukti phishing di bulan tersebut bisa bertambah.';
        $cocok = $cocok && ada(teks($dh), $harap);
    }
    uji('TC-101', 'Grafik per bulan dan tanda angka belum final sesuai database', $cocok, implode(' ', $ringkas) . " (bulan tanpa laporan: $nol). Titik belum final: $tanda. Keterangan: $harap");

    // TC-102 batang per kategori dan kanal: nama dan angka sesuai database, urut dari terbesar dengan "Lainnya" di akhir,
    // dan hanya baris tertinggi selain "Lainnya" yang disorot (kelas "puncak"; semua yang sama tinggi ikut disorot).
    $cocok = true; $sorotHarap = 0; $sorotNama = [];
    foreach (['SELECT c.name, COUNT(r.report_id) n FROM categories c LEFT JOIN reports r ON r.category_id = c.category_id GROUP BY c.category_id, c.name',
              'SELECT ch.name, COUNT(r.report_id) n FROM channels ch LEFT JOIN reports r ON r.channel_id = ch.channel_id GROUP BY ch.channel_id, ch.name'] as $sql) {
        $data = $pdo->query($sql)->fetchAll();
        usort($data, fn($a, $b) => [$a['name'] === 'Lainnya', $b['n'], $a['name']] <=> [$b['name'] === 'Lainnya', $a['n'], $b['name']]);
        $posisi = -1;
        foreach ($data as $r) {
            $p = strpos($dh, '<span>' . htmlspecialchars($r['name'], ENT_QUOTES) . '</span><span class="angka">' . $r['n'] . '</span>');
            $cocok = $cocok && $p !== false && $p > $posisi;
            $posisi = $p === false ? $posisi : $p;
        }
        $nyata = array_filter($data, fn($r) => $r['name'] !== 'Lainnya');
        $tertinggi = max(array_column($nyata, 'n'));
        foreach ($nyata as $r) {
            if ((int) $tertinggi > 0 && $r['n'] == $tertinggi) {
                $sorotHarap++; $sorotNama[] = $r['name'];
                $cocok = $cocok && ada($dh, '<li class="puncak"><div class="baris"><span>' . htmlspecialchars($r['name'], ENT_QUOTES) . '</span>');
            }
        }
    }
    $cocok = $cocok && substr_count($dh, '<li class="puncak">') === $sorotHarap;
    uji('TC-102', 'Batang per kategori dan kanal sesuai database, Lainnya di akhir, tertinggi disorot', $cocok, 'Disorot: ' . implode(', ', $sorotNama));

    // TC-103 kartu ringkasan: kelompok "Perlu tindakan" (jumlah Baru + Ditinjau, umur laporan tertua yang belum diputuskan,
    // baris Baru dan Ditinjau) dan kelompok "Sudah diputuskan" (jumlah Valid + Tidak valid, baris keduanya, panjang batang
    // Valid sebagai bagian dari kelompoknya). Setiap status hanya punya satu tautan di halaman.
    // Umur dihitung dengan selisih detik dibagi 86.400 (cara berbeda dari aplikasi).
    $belumPutus = $pdo->query("SELECT COUNT(*) n, MIN(r.created_at) tertua FROM reports r JOIN v_report_status v ON v.report_id = r.report_id
                               WHERE v.status IN ('baru', 'ditinjau')")->fetch();
    $hari = $belumPutus['tertua'] ? intdiv(time() - (new DateTime($belumPutus['tertua'], $zona))->getTimestamp(), 86400) : null;
    $harapKet = $hari === null ? 'Semua laporan sudah diputuskan.'
        : ($hari === 0 ? 'Yang tertua masuk kurang dari sehari lalu.' : "Yang tertua sudah $hari hari belum diputuskan.");
    $kartu = preg_match('/lp-kelompok-tindakan(.*?)Sudah diputuskan/s', $dh, $mk) ? $mk[1] : '';
    $putus = preg_match('/Sudah diputuskan(.*?)Laporan masuk dan terbukti/s', $dh, $mp) ? $mp[1] : '';
    $nValid = (int) ($st['valid'] ?? 0); $nTidak = (int) ($st['tidak_valid'] ?? 0);
    $cocok = ada(teks($kartu), "Perlu tindakan {$belumPutus['n']} $harapKet")
        && ada($kartu, 'laporan.php?status=baru"') && ada($kartu, 'laporan.php?status=ditinjau"')
        && ada(teks($kartu), 'Baru ' . ($st['baru'] ?? 0)) && ada(teks($kartu), 'Ditinjau ' . ($st['ditinjau'] ?? 0))
        && str_starts_with(teks($putus), (string) ($nValid + $nTidak))
        && ada($putus, 'laporan.php?status=valid"') && ada($putus, 'laporan.php?status=tidak_valid"')
        && ada(teks($putus), "Valid $nValid") && ada(teks($putus), "Tidak valid $nTidak")
        && ada($putus, 'lp-titik-valid" style="width: ' . round($nValid / max(1, $nValid + $nTidak) * 100, 1) . '%"');
    foreach (['baru', 'ditinjau', 'valid', 'tidak_valid'] as $k) {
        $cocok = $cocok && substr_count($dh, 'laporan.php?status=' . $k . '"') === 1;
    }
    uji('TC-103', 'Kartu ringkasan: Perlu tindakan dan Sudah diputuskan sesuai database', $cocok, teks($kartu) . ' | Sudah diputuskan ' . teks($putus));
} else {
    foreach (['TC-32', 'TC-101', 'TC-102', 'TC-103', 'TC-59', 'TC-60', 'TC-61', 'TC-62'] as $id) {
        echo "[LEWAT] $id (butuh data awal)\n";
    }
}

/* ================================================================== halaman publik */
$r = $anon->get('index.php');
uji('TC-01', 'Membuka beranda', $r['kode'] === 200 && ada($r['isi'], 'Cek') && ada($r['isi'], 'Lapor') && ada($r['isi'], 'Lacak') && ada($r['isi'], 'bedahInput'));

// TC-02 laporan tanpa identitas
$n0 = $hitung('reports');
$r = $anon->post('lapor.php', bentuk_lapor());
$T02 = tiket_di($r['isi'])[0] ?? '';
$id02 = $T02 ? $idLaporan($T02) : 0;
$ok = str_contains($r['url'], 'terkirim.php') && ada($r['isi'], 'Laporan berhasil dikirim') && $hitung('reports') === $n0 + 1 && $id02 > 0
    && $satu('SELECT reporter_id FROM reports WHERE report_id = ?', [$id02]) === null
    && (int) $satu('SELECT COUNT(*) FROM status_histories WHERE report_id = ? AND status = ?', [$id02, 'baru']) === 1
    && (int) $satu('SELECT COUNT(*) FROM report_indicators WHERE report_id = ?', [$id02]) === 1;
uji('TC-02', 'Mengirim laporan tanpa identitas', $ok, 'url=' . $r['url']);

// TC-03 pelapor dengan email yang sudah ada
$np = $hitung('reporters');
$idLama = (int) $satu('SELECT reporter_id FROM reporters WHERE email = ?', ['putri@kampus.example']);
$namaLama = (string) $satu('SELECT name FROM reporters WHERE reporter_id = ?', [$idLama]);
$r = $anon->post('lapor.php', bentuk_lapor(['name' => 'Nama Lain', 'email' => 'PUTRI@KAMPUS.EXAMPLE', 'ind_value' => ['bb-uji-dua.example/b']]));
$T03 = tiket_di($r['isi'])[0] ?? '';
$id03 = $T03 ? $idLaporan($T03) : 0;
$ok = $id03 > 0 && $hitung('reporters') === $np && (int) $satu('SELECT reporter_id FROM reports WHERE report_id = ?', [$id03]) === $idLama
    && $satu('SELECT name FROM reporters WHERE reporter_id = ?', [$idLama]) === $namaLama;
uji('TC-03', 'Pelapor dengan email yang sudah pernah dipakai', $ok);

// TC-04 formulir kosong
$n0 = $hitung('reports');
$r = $anon->post('lapor.php', ['action' => 'kirim', 'channel_id' => '', 'incident_date' => '', 'category_id' => '', 'chronology' => '', 'ind_type' => ['url'], 'ind_value' => [''], 'name' => '', 'email' => '']);
uji('TC-04', 'Mengirim formulir kosong', ada($r['isi'], 'Laporan belum bisa dikirim') && ada($r['isi'], 'Pilih kanal.') && $hitung('reports') === $n0);

// TC-05 .. TC-10 validasi
$r = $anon->post('lapor.php', bentuk_lapor(['incident_date' => date('Y-m-d', strtotime('+1 day'))]));
uji('TC-05', 'Tanggal kejadian di masa depan', ada($r['isi'], 'tidak boleh di masa depan') && $hitung('reports') === $n0);
$r = $anon->post('lapor.php', bentuk_lapor(['chronology' => 'pendek']));
uji('TC-06', 'Kronologi terlalu pendek', ada($r['isi'], 'minimal 10 karakter'));
$r = $anon->post('lapor.php', bentuk_lapor(['ind_value' => ['bukan url']]));
uji('TC-07', 'Format URL salah', ada($r['isi'], 'Indikator 1:'));
$r = $anon->post('lapor.php', bentuk_lapor(['ind_type' => array_fill(0, 6, 'url'), 'ind_value' => ['bb-banyak1.example/a', 'bb-banyak2.example/a', 'bb-banyak3.example/a', 'bb-banyak4.example/a', 'bb-banyak5.example/a', 'bb-banyak6.example/a']]));
uji('TC-08', 'Lebih dari 5 indikator dikirim langsung ke server', ada($r['isi'], 'Maksimal 5 indikator') && $hitung('reports') === $n0);
$ni = $hitung('indicators');
$r = $anon->post('lapor.php', bentuk_lapor(['ind_type' => ['url', 'url', 'phone'], 'ind_value' => ['HTTPS://WWW.BB-Uji-Tiga.example/x/', 'bb-uji-tiga.example/x', '0812-0000-1111']]));
$T09 = tiket_di($r['isi'])[0] ?? '';
$id09 = $T09 ? $idLaporan($T09) : 0;
uji('TC-09', 'Indikator ganda dalam satu laporan dan indikator yang sudah tercatat',
    $id09 > 0 && $hitung('indicators') === $ni + 1 && (int) $satu('SELECT COUNT(*) FROM report_indicators WHERE report_id = ?', [$id09]) === 2
    && (int) $satu("SELECT COUNT(*) FROM indicators WHERE type = 'url' AND value = 'bb-uji-tiga.example/x'") === 1);
$r = $anon->post('lapor.php', bentuk_lapor(['name' => 'Uji', 'email' => 'bukan-email']));
uji('TC-10', 'Format email pelapor salah', ada($r['isi'], 'Format email pelapor tidak valid'));

// TC-109 kolom yang salah ditandai di form Lapor, dan nomor indikator mengikuti baris di form.
// Kanal kosong, baris indikator 1 kosong, baris 2 salah. Yang ditandai harus tepat dua: select kanal dan input baris 2.
$n109 = $hitung('reports');
$r = $anon->post('lapor.php', bentuk_lapor(['channel_id' => '', 'ind_type' => ['url', 'url'], 'ind_value' => ['', 'bukan url sama sekali']]));
$dom = new DOMDocument();
@$dom->loadHTML('<?xml encoding="UTF-8">' . $r['isi']);
$xp = new DOMXPath($dom);
$bertanda = [];
foreach ($xp->query('//*[contains(concat(" ", normalize-space(@class), " "), " is-invalid ")]') as $el) {
    $pesan = $xp->query('//*[@id="' . $el->getAttribute('aria-describedby') . '"]')->item(0);
    $bertanda[] = [$el->getAttribute('name'), $el->getAttribute('aria-invalid'), $pesan ? trim($pesan->textContent) : ''];
}
$nilai109 = $xp->query('//input[@name="ind_value[]"]');
$baris1Bersih = $nilai109->length === 2 && !str_contains($nilai109->item(0)->getAttribute('class'), 'is-invalid');
uji('TC-109', 'Kolom yang salah di form Lapor ditandai dan nomor indikator mengikuti baris',
    count($bertanda) === 2 && $bertanda[0] === ['channel_id', 'true', 'Pilih kanal.']
    && $bertanda[1][0] === 'ind_value[]' && $bertanda[1][1] === 'true' && str_starts_with($bertanda[1][2], 'Indikator 2: ')
    && $baris1Bersih && !ada($r['isi'], 'Indikator 1:') && $hitung('reports') === $n109,
    json_encode($bertanda, JSON_UNESCAPED_UNICODE));

// TC-13 .. TC-14
uji('TC-13', 'Kode tiket setelah laporan terkirim', (bool) preg_match('/^LP-[A-HJ-NP-Z2-9]{8}$/', $T02) && $id02 > 0);
$baru = new Klien($BASE);
$r = $baru->get('terkirim.php');
uji('TC-14', 'Membuka halaman sukses tanpa mengirim laporan', str_contains($r['url'], 'lapor.php') && !ada($r['isi'], 'Laporan berhasil dikirim'));

// TC-15 .. TC-19 Lacak
$r = $anon->post('lacak.php', ['ticket' => $T02]);
uji('TC-15', 'Melacak laporan dengan kode tiket', ada($r['isi'], $T02) && ada($r['isi'], 'Laporan diterima') && ada($r['isi'], 'Baru'));
$r = $anon->post('lacak.php', ['ticket' => strtolower($T02)]);
uji('TC-16', 'Kode tiket ditulis huruf kecil', ada($r['isi'], 'Laporan diterima') && ada($r['isi'], $T02));
$r = $anon->post('lacak.php', ['ticket' => 'ABC']);
uji('TC-17', 'Format kode tiket salah', ada($r['isi'], 'Format kode tiket tidak sesuai'));
$r = $anon->post('lacak.php', ['ticket' => 'LP-ZZZZZZZZ']);
uji('TC-18', 'Kode tiket tidak terdaftar', ada($r['isi'], 'Kode tiket tidak ditemukan'));
$r = $anon->post('lacak.php', ['ticket' => $T03]);
uji('TC-19', 'Melacak laporan yang mencantumkan email pelapor', ada($r['isi'], $T03) && !ada(strtolower($r['isi']), 'putri@kampus.example'));

// TC-107 tombol Salin di halaman Laporan terkirim. Skrip hanya memeriksa markup: tombol tersembunyi tanpa JavaScript,
// menunjuk ke elemen yang berisi kode tiket persis, dan ada wadah status untuk pembaca layar.
// Perilaku saat diklik (clipboard, cara lama, dan pilihan otomatis) diuji manual di peramban, lihat TC-107 di docs/04_pengujian.md bagian 9.
$r = $anon->post('lapor.php', bentuk_lapor(['ind_value' => ['bb-uji-107.example/a']]));
$t107 = tiket_di($r['isi'])[0] ?? '';
$tombol107 = preg_match('/<button[^>]*data-salin="([^"]+)"[^>]*>/', $r['isi'], $m) ? $m[0] : '';
$sumber107 = $tombol107 && preg_match('/id="' . preg_quote($m[1], '/') . '"[^>]*>([^<]*)</', $r['isi'], $s) ? trim($s[1]) : '';
$status107 = preg_match('/data-salin-status="([^"]+)"/', $tombol107, $st) && preg_match('/id="' . preg_quote($st[1], '/') . '"[^>]*role="status"/', $r['isi']);
uji('TC-107', 'Halaman kode tiket punya tombol Salin yang menunjuk ke kode tiket',
    $t107 !== '' && $sumber107 === $t107 && str_contains($tombol107, ' hidden') && str_contains($tombol107, 'type="button"') && $status107,
    json_encode(['tiket' => $t107, 'sumber' => $sumber107, 'tombol' => $tombol107]));

// TC-104 kode tiket ditempel dengan spasi di tepi (umum saat disalin dari chat atau catatan).
// Peramban memotong isian sepanjang maxlength kolom, jadi skrip meniru itu: batasnya dibaca dari halaman Lacak,
// kode bertepi spasi dipotong sepanjang batas tersebut, lalu dikirim. Dengan maxlength="11" kodenya terpotong dan ditolak.
$r = $anon->get('lacak.php');
$maks = preg_match('/id="ticket"[^>]*maxlength="(\d+)"/', $r['isi'], $m) ? (int) $m[1] : 0;
$tempel = mb_substr('  ' . $T02 . ' ', 0, $maks);
$r = $anon->post('lacak.php', ['ticket' => $tempel]);
uji('TC-104', 'Kode tiket ditempel dengan spasi di tepi tidak terpotong dan tetap ditemukan',
    ada($r['isi'], 'Laporan diterima') && ada($r['isi'], $T02) && !ada($r['isi'], 'Format kode tiket tidak sesuai'),
    "maxlength=$maks, isian terkirim " . json_encode($tempel));

// TC-20 .. TC-27 Cek
$cek = fn(string $jenis, string $nilai) => $anon->post('cek.php', ['type' => $jenis, 'value' => $nilai]);
$r = $cek('url', 'HTTPS://WWW.bantuan-kuota-mahasiswa.example/form/');
uji('TC-20', 'Cek URL terverifikasi phishing yang ditulis berbeda', ada($r['isi'], 'Terverifikasi phishing') && ada($r['isi'], 'bantuan-kuota-mahasiswa[.]example'));
$phishingHtml = $r['isi'];
$r = $cek('url', 'bb-uji-satu.example/a');
uji('TC-21', 'Cek URL yang belum diverifikasi', ada($r['isi'], 'Tercatat, masih ditinjau'));
$amanUrl = (string) $satu("SELECT value FROM indicators WHERE type = 'url' AND verification_status = 'bukan_phishing' LIMIT 1");
$r = $cek('url', $amanUrl);
uji('TC-22', 'Cek URL yang sudah diperiksa dan aman', $amanUrl !== '' && ada($r['isi'], 'Sudah diperiksa, tidak terbukti phishing'));
$r = $cek('url', 'https://bb-belum-pernah.example/z');
$pre = $anon->post('lapor.php', ['action' => 'prefill', 'type' => 'url', 'value' => 'bb-belum-pernah.example/z']);
uji('TC-23', 'Cek URL yang belum pernah dilaporkan, lalu melaporkannya',
    ada($r['isi'], 'Belum ada data') && ada($r['isi'], 'Laporkan nilai ini') && ada($pre['isi'], 'bb-belum-pernah.example/z'));
$a = $cek('phone', '0812-0000-1111');
$b = $cek('phone', '+62 812-0000-1111');
$judul = fn(string $h) => preg_match('/class="res res-[a-z]+".*?class="t[^"]*">([^<]*)</s', $h, $m) ? trim($m[1]) : '';
uji('TC-24', 'Cek nomor dengan format penulisan berbeda', $judul($a['isi']) !== '' && $judul($a['isi']) === $judul($b['isi']) && $judul($a['isi']) !== 'Belum ada data', $judul($a['isi']) . ' | ' . $judul($b['isi']));
$r = $cek('email', 'bukan-email');
uji('TC-25', 'Cek email dengan format salah', ada($r['isi'], 'Format email tidak valid'));
$r = $cek('url', '<script>alert(1)</script>');
uji('TC-26', 'Memasukkan skrip ke kolom Cek', !ada($r['isi'], '<script>alert(1)</script>'));
uji('TC-27', 'Tampilan URL pada hasil Cek', substr_count($phishingHtml, 'href="http') === 0 && ada($phishingHtml, '[.]'));

/* ================================================================== admin */
// TC-28 .. TC-31
$r = $anon->get('admin/index.php');
uji('TC-28', 'Membuka halaman admin tanpa login', str_contains($r['url'], 'login.php') && ada($r['isi'], 'Silakan masuk terlebih dahulu'));
$r = $anon->post('admin/login.php', ['username' => 'admin', 'password' => 'salah-sekali']);
uji('TC-29', 'Login dengan password salah', ada($r['isi'], 'Username atau password salah.'));
$k2 = new Klien($BASE);
$k2->post('admin/login.php', ['username' => $ADMIN[0], 'password' => $ADMIN[1]]);
// TC-92: membuka alamat logout lewat GET (misalnya dipicu situs lain) tidak mengeluarkan admin
$g = $k2->get('admin/logout.php');
$g2 = $k2->get('admin/index.php');
uji('TC-92', 'Membuka alamat logout lewat GET',
    !ada($g['isi'], 'Anda sudah keluar') && !str_contains($g2['url'], 'login.php')
    && (bool) preg_match('#<form method="post" action="[^"]*admin/logout\.php">#', $g2['isi']) && !preg_match('#href="[^"]*admin/logout\.php"#', $g2['isi']));
$r = $k2->post('admin/logout.php', []);
$r2 = $k2->get('admin/index.php');
uji('TC-31', 'Logout lalu membuka admin lagi', ada($r['isi'], 'Anda sudah keluar') && str_contains($r2['url'], 'login.php'));

// TC-33 .. TC-34
$r = $admin->get('admin/laporan.php?q=' . urlencode($T02));
uji('TC-33', 'Mencari laporan dengan kode tiket', tiket_di($r['isi']) === [$T02]);

// TC-91: tanda _ dan % di kolom cari dicari sebagai tanda itu sendiri, bukan "karakter apa saja"
// Baris "Laporan 1 sampai 10 dari N" hanya tampil jika ada hasil; jika kosong, tabel menulis "Tidak ada ... yang cocok"
$jumlahDari = fn(string $h, string $awal) => preg_match('/' . $awal . ' [^.]*? dari (\d+)/', teks($h), $m) ? (int) $m[1]
    : (ada(teks($h), 'yang cocok') ? 0 : -1);
$expL = (int) $satu("SELECT COUNT(*) FROM reports WHERE LOCATE('_', ticket_code) > 0 OR LOCATE('_', chronology) > 0");
$expI = (int) $satu("SELECT COUNT(*) FROM indicators WHERE LOCATE('%', value) > 0");
$gotL = $jumlahDari($admin->get('admin/laporan.php?q=' . urlencode('_'))['isi'], 'Laporan');
$gotI = $jumlahDari($admin->get('admin/indikator.php?q=' . urlencode('%'))['isi'], 'Indikator');
uji('TC-91', 'Mencari tanda _ dan % di daftar laporan dan indikator', $gotL === $expL && $gotI === $expI && $hitung('reports') > $expL,
    "laporan $gotL (database $expL), indikator $gotI (database $expI)");
$from = '2026-11-01';
$to = '2026-11-30';
$sql = "SELECT COUNT(*) FROM reports r JOIN v_report_status s ON s.report_id = r.report_id WHERE s.status = 'baru' AND r.category_id = ? AND DATE(r.created_at) BETWEEN ? AND ?";
$exp = (int) $satu($sql, [$kat['Pencurian akun'], $from, $to]);
$tot = 0;
$halaman = max(1, (int) ceil($exp / 10)); // nomor halaman di luar rentang dibatasi ke halaman terakhir, jadi jangan meminta lebih dari yang ada
for ($h = 1; $h <= $halaman; $h++) {
    $tot += count(tiket_di($admin->get("admin/laporan.php?status=baru&category_id={$kat['Pencurian akun']}&from=$from&to=$to&halaman=$h")['isi']));
}
uji('TC-34', 'Filter gabungan', $tot === $exp, "halaman=$tot, database=$exp");

// TC-35, TC-68, TC-69 edit laporan (hanya kategori dan kanal)
$sebelum = $baris('SELECT category_id, channel_id, incident_date, MD5(chronology) AS k FROM reports WHERE report_id = ?', [$id02]);
$r = $admin->get("admin/laporan_edit.php?id=$id02");
uji('TC-69', 'Halaman edit tidak memuat isian tanggal dan kronologi', !ada($r['isi'], 'name="chronology"') && !ada($r['isi'], 'name="incident_date"'));
$r = $admin->post("admin/laporan_edit.php?id=$id02", ['category_id' => $kat['Tagihan palsu'], 'channel_id' => $kan['SMS'], 'incident_date' => '2020-01-01', 'chronology' => 'DIUBAH OLEH ADMIN PALSU PALSU']);
$sesudah = $baris('SELECT category_id, channel_id, incident_date, MD5(chronology) AS k, updated_at FROM reports WHERE report_id = ?', [$id02]);
uji('TC-35', 'Mengubah kategori dan kanal laporan, tanggal dan kronologi tidak berubah',
    (int) $sesudah['category_id'] === $kat['Tagihan palsu'] && (int) $sesudah['channel_id'] === $kan['SMS']
    && $sesudah['incident_date'] === $sebelum['incident_date'] && $sesudah['k'] === $sebelum['k'] && $sesudah['updated_at'] !== null);
$r = $admin->post("admin/laporan_edit.php?id=$id02", ['category_id' => 9999, 'channel_id' => $kan['SMS']]);
uji('TC-68', 'Kategori tidak valid pada edit laporan', ada($r['isi'], 'Pilih kategori.') && (int) $satu('SELECT category_id FROM reports WHERE report_id = ?', [$id02]) === $kat['Tagihan palsu']);

// TC-38 .. TC-40, TC-44 status dan verifikasi (pada laporan TC-03)
$r = $admin->post("admin/laporan_detail.php?id=$id03", ['action' => 'status', 'status' => 'valid', 'note' => 'Terkonfirmasi phishing (uji).']);
$lacak = $anon->post('lacak.php', ['ticket' => $T03]);
uji('TC-38', 'Mengubah status dengan catatan',
    ada(teks($r['isi']), 'Status berhasil diubah menjadi "Valid"') && (int) $satu('SELECT COUNT(*) FROM status_histories WHERE report_id = ?', [$id03]) === 2
    && ada(teks($lacak['isi']), 'Terkonfirmasi phishing (uji).'));
$r = $admin->post("admin/laporan_detail.php?id=$id03", ['action' => 'status', 'status' => 'selesai', 'note' => '']);
uji('TC-39', 'Status di luar daftar dikirim langsung ke server', ada($r['isi'], 'Pilih status yang tersedia.') && (int) $satu('SELECT COUNT(*) FROM status_histories WHERE report_id = ?', [$id03]) === 2);
$ind = $baris('SELECT i.indicator_id, i.value FROM report_indicators ri JOIN indicators i ON i.indicator_id = ri.indicator_id WHERE ri.report_id = ?', [$id03]);
$r = $admin->post("admin/laporan_detail.php?id=$id03", ['action' => 'verify', 'indicator_id' => $ind['indicator_id'], 'verification_status' => 'phishing']);
$v = $baris('SELECT verification_status, verified_by, verified_at FROM indicators WHERE indicator_id = ?', [$ind['indicator_id']]);
$cekPhish = $cek('url', $ind['value']);
uji('TC-40', 'Verifikasi indikator dari detail laporan',
    $v['verification_status'] === 'phishing' && $v['verified_by'] !== null && $v['verified_at'] !== null && ada($cekPhish['isi'], 'Terverifikasi phishing'));
// Halaman Edit tidak menampilkan tombol Hapus, hanya alasannya; kiriman langsung tetap ditolak server
$nPakai = (int) $satu('SELECT COUNT(*) FROM report_indicators WHERE indicator_id = ?', [$ind['indicator_id']]);
$form = $admin->get('admin/indikator_form.php?id=' . $ind['indicator_id'])['isi'];
$r = $admin->post('admin/indikator.php', ['action' => 'delete', 'konfirmasi' => '1', 'id' => $ind['indicator_id']]);
uji('TC-44', 'Menghapus indikator yang masih menjadi bukti laporan', ada($form, "Dipakai $nPakai laporan, jadi tidak bisa dihapus") && !ada($form, 'value="delete"')
    && ada($r['isi'], 'tidak bisa dihapus karena masih menjadi bukti') && (int) $satu('SELECT COUNT(*) FROM indicators WHERE indicator_id = ?', [$ind['indicator_id']]) === 1);

// TC-41 .. TC-43, TC-45, TC-53 indikator
$r = $admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => 'HTTPS://www.BB-Admin.example/masuk/', 'verification_status' => 'phishing', 'note' => 'Sumber: uji']);
$idAdm = (int) $satu("SELECT indicator_id FROM indicators WHERE value = 'bb-admin.example/masuk'");
uji('TC-41', 'Menambah indikator tanpa laporan', $idAdm > 0 && ada($r['isi'], 'Indikator berhasil ditambahkan'));
$r = $admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => 'bb-admin.example/masuk', 'verification_status' => 'phishing', 'note' => '']);
uji('TC-42', 'Menambah indikator yang sudah tercatat', ada($r['isi'], 'Indikator ini sudah tercatat.'));
$r = $admin->post("admin/indikator_form.php?id=$idAdm", ['verification_status' => 'belum', 'note' => 'Sumber: uji']);
$v = $baris('SELECT verification_status, verified_by FROM indicators WHERE indicator_id = ?', [$idAdm]);
uji('TC-43', 'Mengubah indikator kembali ke Belum diverifikasi', $v['verification_status'] === 'belum' && $v['verified_by'] === null);
$admin->get("admin/indikator.php?action=delete&id=$idAdm");
uji('TC-53', 'Menghapus lewat link GET', (int) $satu('SELECT COUNT(*) FROM indicators WHERE indicator_id = ?', [$idAdm]) === 1);
// Tombol Hapus ada di halaman Edit indikator yang belum dipakai laporan
$form = $admin->get("admin/indikator_form.php?id=$idAdm")['isi'];
$r = $admin->post('admin/indikator.php', ['action' => 'delete', 'konfirmasi' => '1', 'id' => $idAdm]);
uji('TC-45', 'Menghapus indikator yang tidak dipakai', ada($form, 'value="delete"') && ada($form, "name=\"id\" value=\"$idAdm\"") && (int) $satu('SELECT COUNT(*) FROM indicators WHERE indicator_id = ?', [$idAdm]) === 0);

// TC-37 hapus laporan (laporan TC-02)
$ni = $hitung('indicators');
$r = $admin->post("admin/laporan_detail.php?id=$id02", ['action' => 'delete', 'konfirmasi' => '1']);
uji('TC-37', 'Menghapus laporan',
    ada($r['isi'], 'berhasil dihapus') && $idLaporan($T02) === 0
    && (int) $satu('SELECT COUNT(*) FROM report_indicators WHERE report_id = ?', [$id02]) === 0
    && (int) $satu('SELECT COUNT(*) FROM status_histories WHERE report_id = ?', [$id02]) === 0 && $hitung('indicators') === $ni);

// TC-110 data pelapor ikut dihapus bersama laporan terakhirnya, tetapi tetap ada selama masih punya laporan lain.
// Dua laporan baru memakai email yang sama (satu baris pelapor). Hapus pertama: pelapor tetap dan laporan kedua tidak
// berubah jadi anonim. Hapus kedua: baris pelapor hilang.
$email110 = 'bb-uji-110@kampus.example';
$T110 = [];
foreach (['bb-uji-110a.example/x', 'bb-uji-110b.example/x'] as $nilai110) {
    $r = $anon->post('lapor.php', bentuk_lapor(['name' => 'Uji 110', 'email' => $email110, 'ind_value' => [$nilai110]]));
    $T110[] = tiket_di($r['isi'])[0] ?? '';
}
$id110 = array_map($idLaporan, $T110);
$idPelapor110 = (int) $satu('SELECT reporter_id FROM reporters WHERE email = ?', [$email110]);
$adaPelapor110 = fn(): int => (int) $satu('SELECT COUNT(*) FROM reporters WHERE reporter_id = ?', [$idPelapor110]);
$siap110 = $idPelapor110 > 0 && $id110[0] > 0 && $id110[1] > 0
    && (int) $satu('SELECT COUNT(*) FROM reports WHERE reporter_id = ?', [$idPelapor110]) === 2;
$r1 = $siap110 ? $admin->post("admin/laporan_detail.php?id={$id110[0]}", ['action' => 'delete', 'konfirmasi' => '1']) : ['isi' => ''];
$tahap1 = $idLaporan($T110[0]) === 0 && $adaPelapor110() === 1
    && (int) $satu('SELECT reporter_id FROM reports WHERE report_id = ?', [$id110[1]]) === $idPelapor110
    && ada($r1['isi'], 'berhasil dihapus') && !ada($r1['isi'], 'dan data pelapornya');
$r2 = $siap110 ? $admin->post("admin/laporan_detail.php?id={$id110[1]}", ['action' => 'delete', 'konfirmasi' => '1']) : ['isi' => ''];
$tahap2 = $idLaporan($T110[1]) === 0 && $adaPelapor110() === 0 && ada($r2['isi'], 'dan data pelapornya');
uji('TC-110', 'Data pelapor ikut dihapus bersama laporan terakhirnya',
    $siap110 && $tahap1 && $tahap2, json_encode(['siap' => $siap110, 'tahap1' => $tahap1, 'tahap2' => $tahap2]));

// TC-46 .. TC-51 kategori dan kanal
$r = $admin->post('admin/kategori_form.php', ['name' => 'BB Kategori', 'description' => 'uji']);
$idK = (int) $satu("SELECT category_id FROM categories WHERE name = 'BB Kategori'");
$r2 = $admin->post("admin/kategori_form.php?id=$idK", ['name' => 'BB Kategori 2', 'description' => 'uji']);
uji('TC-46', 'Menambah dan mengubah kategori', $idK > 0 && ada($r['isi'], 'berhasil ditambahkan') && ada($r2['isi'], 'berhasil diperbarui') && $satu('SELECT name FROM categories WHERE category_id = ?', [$idK]) === 'BB Kategori 2');
$r = $admin->post('admin/kategori_form.php', ['name' => 'Pencurian akun', 'description' => '']);
uji('TC-47', 'Menambah kategori dengan nama yang sudah ada', ada($r['isi'], 'Nama kategori sudah ada.'));
$r = $admin->post('admin/kategori.php', ['action' => 'delete', 'konfirmasi' => '1', 'id' => $kat['Pencurian akun']]);
uji('TC-48', 'Menghapus kategori yang masih dipakai', ada($r['isi'], 'tidak bisa dihapus karena masih dipakai') && (int) $satu('SELECT COUNT(*) FROM categories WHERE category_id = ?', [$kat['Pencurian akun']]) === 1);
$r = $admin->post('admin/kategori.php', ['action' => 'delete', 'konfirmasi' => '1', 'id' => $idK]);
uji('TC-49', 'Menghapus kategori yang tidak dipakai', ada($r['isi'], 'berhasil dihapus') && (int) $satu('SELECT COUNT(*) FROM categories WHERE category_id = ?', [$idK]) === 0);

$a = $admin->post('admin/kanal_form.php', ['name' => 'BB Kanal']);
$idC = (int) $satu("SELECT channel_id FROM channels WHERE name = 'BB Kanal'");
$b = $admin->post("admin/kanal_form.php?id=$idC", ['name' => 'BB Kanal 2']);
$c2 = $admin->post('admin/kanal_form.php', ['name' => 'WhatsApp']);
$d = $admin->post('admin/kanal.php', ['action' => 'delete', 'konfirmasi' => '1', 'id' => $idC]);
uji('TC-50', 'Menambah, mengubah, menambah nama ganda, dan menghapus kanal',
    $idC > 0 && ada($a['isi'], 'berhasil ditambahkan') && ada($b['isi'], 'berhasil diperbarui') && ada($c2['isi'], 'Nama kanal sudah ada.')
    && ada($d['isi'], 'berhasil dihapus') && (int) $satu('SELECT COUNT(*) FROM channels WHERE channel_id = ?', [$idC]) === 0);
$r = $admin->post('admin/kanal.php', ['action' => 'delete', 'konfirmasi' => '1', 'id' => $kan['WhatsApp']]);
uji('TC-51', 'Menghapus kanal yang masih dipakai', ada($r['isi'], 'tidak bisa dihapus karena masih dipakai') && (int) $satu('SELECT COUNT(*) FROM channels WHERE channel_id = ?', [$kan['WhatsApp']]) === 1);

// TC-52 SQL injection di kolom cari
$r = $admin->get('admin/laporan.php?q=' . urlencode("' OR 1=1 -- "));
uji('TC-52', 'Mencoba SQL injection di kolom cari', $r['kode'] === 200 && count(tiket_di($r['isi'])) === 0 && !ada($r['isi'], 'SQLSTATE'));

/* ================================================================== lihat laporan di Lacak (TC-70 .. TC-73) */
$sampel = $awal ? 'LP-8ZJUVN8K' : (string) $satu('SELECT ticket_code FROM reports ORDER BY report_id LIMIT 1');
$idS = $idLaporan($sampel);
$kron = (string) $satu('SELECT chronology FROM reports WHERE report_id = ?', [$idS]);
$nInd = (int) $satu('SELECT COUNT(*) FROM report_indicators WHERE report_id = ?', [$idS]);
$r = $anon->post('lacak.php', ['ticket' => $sampel]);
$blok = preg_match('/<details.*?<\/details>/s', $r['isi'], $m) ? $m[0] : '';
uji('TC-70', 'Lacak menampilkan isi laporan', $blok !== '' && ada(teks($blok), $kron) && ada(teks($blok), "Indikator yang Anda kirim ($nInd)") && !ada($r['isi'], '<details open'));
$punyaPelapor = $baris('SELECT r.ticket_code, rp.name, rp.email FROM reports r JOIN reporters rp ON rp.reporter_id = r.reporter_id WHERE rp.email IS NOT NULL ORDER BY r.report_id LIMIT 1');
$r2 = $anon->post('lacak.php', ['ticket' => $punyaPelapor['ticket_code']]);
$blok2 = preg_match('/<details.*?<\/details>/s', $r['isi'], $mm) ? $mm[0] : '';
uji('TC-71', 'Nilai indikator di Lacak defanged dan identitas pelapor tidak tampil',
    !preg_match('#https?://#i', $blok) && ada($blok, '[.]') && !ada($r2['isi'], $punyaPelapor['email']) && !ada($r2['isi'], '>' . $punyaPelapor['name'] . '<'));
$r = $anon->post('lacak.php', ['ticket' => 'LP-ZZZZZZZZ']);
uji('TC-72', 'Kode tiket tidak ditemukan tidak menampilkan blok isi', !ada($r['isi'], '<details'));
$judulTerakhir = [];
foreach (['+62 0858-0000-9999', '0858-0000-9999', '+62 858 0000 9999', '0858-0000-9998'] as $v) {
    $judulTerakhir[] = $judul($cek('phone', $v)['isi']);
}
$tolak = true;
// Sejak 2026-12-03 nomor luar negeri dengan tanda + diterima (TC-82), jadi yang diuji ditolak adalah nomor tanpa kode negara
foreach (['812-3456-7890', '1 202 555 0143', '12345', 'abc'] as $v) {
    $h = $cek('phone', $v)['isi'];
    $tolak = $tolak && (ada($h, 'Nomor telepon tidak valid') || ada($h, 'wajib diisi')) && $judul($h) === '';
}
uji('TC-73', 'Nomor telepon dengan berbagai format dan angka 0 berlebih',
    $judulTerakhir[0] !== '' && $judulTerakhir[0] !== 'Belum ada data' && count(array_unique(array_slice($judulTerakhir, 0, 3))) === 1 && $judulTerakhir[3] === 'Belum ada data' && $tolak,
    json_encode($judulTerakhir));

/* ================================================================== bentuk alamat yang sering dipakai phishing (TC-75 .. TC-80) */
// Butuh ekstensi intl di PHP Apache untuk TC-79 dan TC-80 (huruf non-Latin diubah ke punycode).
$r = $cek('url', 'hxxps://portal-mahasiswa-update[.]example/verifikasi');
uji('TC-75', 'Cek URL dalam bentuk defanged', $judul($r['isi']) === 'Terverifikasi phishing', $judul($r['isi']));
$r = $cek('url', 'https://sso.kampus.ac.id@portal-mahasiswa-update.example/verifikasi');
uji('TC-76', 'Cek URL dengan nama kampus sebelum @',
    $judul($r['isi']) === 'Terverifikasi phishing' && ada($r['isi'], '<code>portal-mahasiswa-update[.]example</code><small>domain: pemilik situs') && !ada($r['isi'], 'kampus[.]ac[.]id@'),
    $judul($r['isi']));
$r = $cek('url', 'https://bb-uji-param.example?ref=wa');
uji('TC-77', 'Cek URL dengan parameter tanpa jalur', $judul($r['isi']) === 'Belum ada data' && ada($r['isi'], '<code>?ref=wa</code><small>jalur'), $judul($r['isi']));
$r = $cek('email', 'keuangan@pembayaran-ukt-online[.]example');
uji('TC-78', 'Cek email dalam bentuk defanged', $judul($r['isi']) === 'Terverifikasi phishing', $judul($r['isi']));
$r = $cek('url', "https://k\u{0430}mpus.ac.id/");
uji('TC-79', 'Cek URL berhuruf mirip (a Kiril)', $judul($r['isi']) === 'Belum ada data' && ada($r['isi'], '<code>xn--kmpus-4ve[.]ac[.]id</code>'), $judul($r['isi']) ?: 'ditolak (ekstensi intl aktif?)');
$asliA1 = 'hxxps://sso.kampus.ac.id@bb-uji-a1[.]example/masuk';
$r = $anon->post('lapor.php', bentuk_lapor(['ind_type' => ['url', 'url'], 'ind_value' => [$asliA1, "https://bb-uji-k\u{0430}mpus.example/"]]));
$tA1 = tiket_di($r['isi'])[0] ?? '';
$simpan = $tA1 ? $pdo->query('SELECT i.value, ri.raw_value FROM report_indicators ri JOIN indicators i ON i.indicator_id = ri.indicator_id WHERE ri.report_id = ' . $idLaporan($tA1) . ' ORDER BY i.value')->fetchAll() : [];
$nilai = array_column($simpan, 'value');
uji('TC-80', 'Lapor URL defanged, dengan @, dan berhuruf mirip',
    ada($r['isi'], 'Laporan berhasil dikirim') && count($nilai) === 2 && $nilai[0] === 'bb-uji-a1.example/masuk' && str_starts_with($nilai[1], 'xn--bb-uji-kmpus-')
    && in_array($asliA1, array_column($simpan, 'raw_value'), true),
    json_encode($simpan));

/* ================================================================== nomor luar negeri dan halaman tiket (TC-82 .. TC-84) */
$judulLn = [];
foreach (['+1 (202) 555-0143', '001 202 555 0143'] as $v) {
    $judulLn[] = $judul($cek('phone', $v)['isi']);
}
$k3 = new Klien($BASE);
$r = $k3->post('lapor.php', bentuk_lapor(['ind_type' => ['phone'], 'ind_value' => ['+44 7700 900123']]));
$tLn = tiket_di($r['isi'])[0] ?? '';
$nLn = $tLn ? (string) $satu('SELECT i.value FROM report_indicators ri JOIN indicators i ON i.indicator_id = ri.indicator_id WHERE ri.report_id = ?', [$idLaporan($tLn)]) : '';
uji('TC-82', 'Nomor luar negeri dengan tanda + di Cek dan Lapor',
    $judulLn === ['Belum ada data', 'Belum ada data'] && ada($r['isi'], 'Laporan berhasil dikirim') && $nLn === '+447700900123',
    json_encode([$judulLn, $nLn]));

// TC-83: dimuat ulang dalam 10 menit, kode tiket masih tampil
$r = $k3->get('terkirim.php');
uji('TC-83', 'Halaman tiket dimuat ulang sebelum 10 menit', $tLn !== '' && ada($r['isi'], 'Laporan berhasil dikirim') && ada($r['isi'], $tLn));

// TC-84: waktu kirim di file session dimundurkan 11 menit, lalu halaman dibuka lagi
$sid = $k3->cookie('laphish');
$berkas = $sid ? rtrim((string) ini_get('session.save_path'), '/\\') . DIRECTORY_SEPARATOR . 'sess_' . $sid : '';
if ($berkas !== '' && is_file($berkas)) {
    $isiSesi = (string) file_get_contents($berkas);
    file_put_contents($berkas, preg_replace('/(s:2:"at";i:)\d+/', '${1}' . (time() - 660), $isiSesi, 1));
    $r = $k3->get('terkirim.php');
    $r2 = $k3->get('terkirim.php');
    uji('TC-84', 'Halaman tiket dibuka setelah lewat 10 menit',
        str_contains($r['url'], 'lapor.php') && !ada($r['isi'], $tLn) && ada($r['isi'], 'hanya bisa dibuka 10 menit')
        && str_contains($r2['url'], 'lapor.php') && !ada($r2['isi'], 'hanya bisa dibuka 10 menit'));
} else {
    echo "[LEWAT] TC-84 (berkas session tidak ditemukan: $berkas)\n";
}

/* ================================================================== pemilik domain, parameter pelacak, status dan indikator (TC-85 .. TC-88) */
$a = $cek('url', 'https://login.evil.co.uk/a');
$b = $cek('url', 'https://akun-kampus.github.io/login');
$beranda = $anon->get('index.php')['isi'];
uji('TC-85', 'Pemilik domain untuk akhiran bertingkat luar negeri dan layanan hosting',
    ada($a['isi'], '<code>evil[.]co[.]uk</code><small>domain: pemilik situs') && ada($a['isi'], '<code>login[.]</code>')
    && ada($b['isi'], '<code>akun-kampus[.]github[.]io</code><small>domain: akun hosting, bebas didaftar')
    && ada($beranda, 'data-akhiran=') && ada(html_entity_decode($beranda), '"github.io"'));

$r = $cek('url', 'https://portal-mahasiswa-update.example/verifikasi?utm_source=wa&fbclid=XYZ#atas');
$r2 = $cek('url', 'https://bb-uji-a6.example/masuk?ref=wa&utm_medium=chat');
uji('TC-86', 'Cek URL dengan #bagian dan parameter pelacak',
    $judul($r['isi']) === 'Terverifikasi phishing' && ada($r2['isi'], '<code>/masuk?ref=wa</code>') && !preg_match('#<code>[^<]*utm_#', $r2['isi']),
    // (kolom isian dan tombol "Laporkan nilai ini" sengaja tetap memuat teks asli, jadi hanya bagian hasil yang diperiksa)
    $judul($r['isi']));

// TC-87: status Valid tanpa dan dengan kotak centang. Indikator yang sudah "Bukan phishing" tidak boleh tertimpa.
$vsDari = fn(string $nilai) => (string) $satu("SELECT verification_status FROM indicators WHERE type = 'url' AND value = ?", [$nilai]);
$r = $anon->post('lapor.php', bentuk_lapor(['ind_type' => ['url', 'url'], 'ind_value' => ['bb-uji-a5.example/x', $amanUrl]]));
$t87 = tiket_di($r['isi'])[0] ?? '';
$det87 = 'admin/laporan_detail.php?id=' . $idLaporan($t87);
$r = $admin->post($det87, ['action' => 'status', 'status' => 'valid', 'note' => '']);
$ingat = ada(teks($r['isi']), 'tetapi 1 indikatornya masih "Belum"');
$vsSebelum = $vsDari('bb-uji-a5.example/x');
$r = $admin->post($det87, ['action' => 'status', 'status' => 'valid', 'note' => '', 'ikut_indikator' => '1']);
uji('TC-87', 'Status Valid dengan kotak centang menandai indikator yang masih Belum',
    $t87 !== '' && $ingat && $vsSebelum === 'belum' && $vsDari('bb-uji-a5.example/x') === 'phishing' && $vsDari($amanUrl) === 'bukan_phishing'
    && ada(teks($r['isi']), '1 indikator ditandai "Phishing"') && !ada(teks($r['isi']), 'indikatornya masih "Belum"')
    && $judul($cek('url', 'bb-uji-a5.example/x')['isi']) === 'Terverifikasi phishing',
    json_encode([$ingat, $vsSebelum, $vsDari('bb-uji-a5.example/x'), $vsDari($amanUrl)]));

// TC-88: kotak centang dengan status Ditinjau tidak mengubah indikator; dengan Tidak valid menjadi Bukan phishing
$r = $anon->post('lapor.php', bentuk_lapor(['ind_value' => ['bb-uji-a5b.example/y']]));
$id88 = $idLaporan(tiket_di($r['isi'])[0] ?? '');
$det88 = 'admin/laporan_detail.php?id=' . $id88;
$r = $admin->post($det88, ['action' => 'status', 'status' => 'ditinjau', 'note' => '', 'ikut_indikator' => '1']);
$tetap = $vsDari('bb-uji-a5b.example/y') === 'belum' && ada(teks($r['isi']), 'Indikator tidak diubah');
$r = $admin->post($det88, ['action' => 'status', 'status' => 'tidak_valid', 'note' => '', 'ikut_indikator' => '1']);
uji('TC-88', 'Kotak centang hanya berlaku untuk status Valid atau Tidak valid',
    $tetap && $vsDari('bb-uji-a5b.example/y') === 'bukan_phishing' && ada(teks($r['isi']), '1 indikator ditandai "Bukan phishing"'),
    json_encode([$tetap, $vsDari('bb-uji-a5b.example/y')]));

// TC-108: teks asli pelapor (raw_value) tampil di detail laporan admin hanya jika memuat informasi yang hilang saat
// dinormalisasi. a: bagian sebelum @ dan utm_source (tampil). b: hanya beda https://www., huruf besar, garis miring (tidak).
// c: ditulis defanged dengan @ (tampil, tanpa "[[.]]" karena di-refang dulu sebelum di-defang).
$r = $anon->post('lapor.php', bentuk_lapor(['ind_type' => ['url', 'url', 'url'], 'ind_value' => [
    'https://sso.kampus.ac.id@bb-uji-108a.example/masuk?utm_source=wa',
    'HTTPS://WWW.BB-Uji-108b.example/a/',
    'hxxps://sso[.]kampus[.]ac[.]id@bb-uji-108c[.]example/x',
]]));
$det108 = teks($admin->get('admin/laporan_detail.php?id=' . $idLaporan(tiket_di($r['isi'])[0] ?? ''))['isi']);
$hasil108 = [
    'jumlah baris' => substr_count($det108, 'Ditulis pelapor:'),
    'a' => ada($det108, 'Ditulis pelapor: hxxps://sso[.]kampus[.]ac[.]id@bb-uji-108a[.]example/masuk?utm_source=wa'),
    'b' => ada($det108, 'Ditulis pelapor: hxxps://WWW[.]BB-Uji-108b') || ada($det108, 'Ditulis pelapor: hxxpS://WWW[.]BB-Uji-108b'),
    'c' => ada($det108, 'Ditulis pelapor: hxxps://sso[.]kampus[.]ac[.]id@bb-uji-108c[.]example/x'),
    'kurung ganda' => ada($det108, '[[.]]'),
];
uji('TC-108', 'Teks asli pelapor tampil di detail laporan hanya jika berbeda bermakna dari nilai tersimpan',
    $hasil108 === ['jumlah baris' => 2, 'a' => true, 'b' => false, 'c' => true, 'kurung ganda' => false],
    json_encode($hasil108));

// TC-106: laporan Valid dibalik ke Tidak valid. Indikatornya yang sudah "Phishing" tidak diubah otomatis, tetapi admin
// diberi pengingat beserta jumlah indikator yang juga dipakai laporan Valid lain. Pengingat hilang setelah indikator diubah.
$r = $anon->post('lapor.php', bentuk_lapor(['ind_type' => ['url', 'url'], 'ind_value' => ['bb-uji-106a.example/x', 'bb-uji-106b.example/y']]));
$det106 = 'admin/laporan_detail.php?id=' . $idLaporan(tiket_di($r['isi'])[0] ?? '');
$admin->post($det106, ['action' => 'status', 'status' => 'valid', 'note' => '', 'ikut_indikator' => '1']);
$r = $anon->post('lapor.php', bentuk_lapor(['ind_value' => ['bb-uji-106a.example/x']]));
$det106b = 'admin/laporan_detail.php?id=' . $idLaporan(tiket_di($r['isi'])[0] ?? '');
$admin->post($det106b, ['action' => 'status', 'status' => 'valid', 'note' => '']);
// Laporan ketiga memakai indikator b tetapi tetap Baru, jadi tidak boleh ikut dihitung sebagai "laporan lain yang Valid"
$anon->post('lapor.php', bentuk_lapor(['ind_value' => ['bb-uji-106b.example/y']]));
$pengingat106 = fn(string $isi) => preg_match('/tetapi (\d+) indikatornya masih "Phishing"/', teks($isi), $m) ? (int) $m[1] : 0;
$lain106 = fn(string $isi) => preg_match('/(\d+) di antaranya juga dipakai laporan lain yang berstatus Valid/', teks($isi), $m) ? (int) $m[1] : 0;
$idInd = fn(string $v) => (int) $satu("SELECT indicator_id FROM indicators WHERE type = 'url' AND value = ?", [$v]);
$r = $admin->post($det106, ['action' => 'status', 'status' => 'tidak_valid', 'note' => '']);
$langkah106 = ['balik' => [$pengingat106($r['isi']), $lain106($r['isi'])]];
$tetap106 = $vsDari('bb-uji-106a.example/x') === 'phishing' && $vsDari('bb-uji-106b.example/y') === 'phishing'
    && $judul($cek('url', 'bb-uji-106b.example/y')['isi']) === 'Terverifikasi phishing';
$r = $admin->post($det106, ['action' => 'verify', 'indicator_id' => $idInd('bb-uji-106b.example/y'), 'verification_status' => 'bukan_phishing']);
$langkah106['b aman'] = [$pengingat106($r['isi']), $lain106($r['isi'])];
$r = $admin->post($det106, ['action' => 'verify', 'indicator_id' => $idInd('bb-uji-106a.example/x'), 'verification_status' => 'bukan_phishing']);
$langkah106['a aman'] = [$pengingat106($r['isi']), $lain106($r['isi'])];
$langkah106['laporan valid lain'] = $pengingat106($admin->get($det106b)['isi']);
uji('TC-106', 'Laporan Valid dibalik ke Tidak valid memberi pengingat untuk indikator yang masih Phishing',
    $tetap106 && $langkah106 === ['balik' => [2, 1], 'b aman' => [1, 1], 'a aman' => [0, 0], 'laporan valid lain' => 0],
    json_encode($langkah106) . ($tetap106 ? '' : ' | indikator ikut berubah'));

/* ================================================================== status kembar, status Baru (TC-89 .. TC-90) */
// TC-89: laporan TC-88 sudah "Tidak valid". Simpan status yang sama tanpa catatan, lalu dengan catatan.
$riwayat88 = fn() => (int) $satu('SELECT COUNT(*) FROM status_histories WHERE report_id = ?', [$id88]);
$h0 = $riwayat88();
$r = $admin->post($det88, ['action' => 'status', 'status' => 'tidak_valid', 'note' => '']);
$h1 = $riwayat88();
$r2 = $admin->post($det88, ['action' => 'status', 'status' => 'tidak_valid', 'note' => 'Keterangan tambahan (uji).']);
$h2 = $riwayat88();
uji('TC-89', 'Menyimpan status yang sama dengan status sekarang',
    $h0 > 0 && $h1 === $h0 && ada(teks($r['isi']), 'tidak ada yang disimpan')
    && $h2 === $h0 + 1 && ada(teks($r2['isi']), 'Catatan baru ditambahkan, status tetap "Tidak valid"'),
    "riwayat $h0 -> $h1 -> $h2");

// TC-90: status Baru dikirim langsung ke server, dan tidak ada di pilihan form
$r = $admin->post($det88, ['action' => 'status', 'status' => 'baru', 'note' => '']);
uji('TC-90', 'Admin mengubah status kembali ke Baru',
    ada(teks($r['isi']), 'Status Baru hanya diberikan sistem') && $riwayat88() === $h2
    && !preg_match('#<select[^>]*name="status"[^>]*>(?:(?!</select>).)*value="baru"#s', $r['isi']),
    'riwayat ' . $riwayat88());

/* ================================================================== peringatan per domain di Cek (TC-93 .. TC-95) */
$waspada = fn(array $r) => ada(teks($r['isi']), 'sudah terverifikasi phishing. Jangan buka tautan ini');
// TC-93: data awal. portal-mahasiswa-update.example/verifikasi terverifikasi phishing; tautan-pendek.example layanan bersama (data contoh)
$a = $cek('url', 'https://portal-mahasiswa-update.example/login');
$b = $cek('url', 'https://akun.portal-mahasiswa-update.example/x');
$c = $cek('url', 'https://portal-mahasiswa-update.example/verifikasi');
$d = $cek('url', 'https://tautan-pendek.example/Ab12');
$e = $cek('url', 'https://portal-mahasiswa-update.example.bb-lain.test/verifikasi');
uji('TC-93', 'Peringatan per domain: jalur lain, subdomain, alamat persis, layanan bersama, dan domain tiruan',
    $judul($a['isi']) === 'Belum ada data' && $waspada($a) && ada(teks($a['isi']), '1 alamat lain di domain portal-mahasiswa-update[.]example')
    && $waspada($b) && $judul($c['isi']) === 'Terverifikasi phishing' && !$waspada($c)
    && $judul($d['isi']) === 'Belum ada data' && !$waspada($d) && !$waspada($e),
    json_encode([$waspada($a), $waspada($b), $waspada($c), $waspada($d), $waspada($e)]));

// TC-94: akhiran bertingkat dan hosting. Domain pemilik harus sama persis, bukan hanya akhirannya.
$admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => 'https://login.bb-satu.co.uk/a', 'verification_status' => 'phishing', 'note' => 'uji']);
$admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => 'https://bb-akun.github.io/a', 'verification_status' => 'phishing', 'note' => 'uji']);
$hasil94 = [
    $waspada($cek('url', 'https://bb-satu.co.uk/lain')),
    !$waspada($cek('url', 'https://bb-dua.co.uk/a')),
    $waspada($cek('url', 'https://bb-akun.github.io/b')),
    !$waspada($cek('url', 'https://bb-lain.github.io/a')),
];
uji('TC-94', 'Peringatan per domain untuk akhiran bertingkat (co.uk) dan layanan hosting (github.io)', $hasil94 === [true, true, true, true], json_encode($hasil94));

// TC-95: hasil "masih ditinjau" diberi peringatan; hasil "tidak terbukti phishing" tidak
$admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => 'bb-domain.example/belum', 'verification_status' => 'belum', 'note' => 'uji']);
$admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => 'bb-domain.example/aman', 'verification_status' => 'bukan_phishing', 'note' => 'uji']);
$admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => 'bb-domain.example/jahat', 'verification_status' => 'phishing', 'note' => 'uji']);
$r = $cek('url', 'bb-domain.example/belum');
$r2 = $cek('url', 'bb-domain.example/aman');
uji('TC-95', 'Peringatan per domain pada hasil masih ditinjau, tidak pada hasil tidak terbukti phishing',
    $judul($r['isi']) === 'Tercatat, masih ditinjau' && $waspada($r)
    && $judul($r2['isi']) === 'Sudah diperiksa, tidak terbukti phishing' && !$waspada($r2),
    $judul($r['isi']) . ' | ' . $judul($r2['isi']));

// TC-105 path URL dibedakan huruf besar-kecilnya. Data awal: tautan-pendek.example/xY9k terverifikasi phishing.
// Di pemendek tautan, /XY9K dan /xY9k bisa menuju situs berbeda, jadi /XY9K tidak boleh ikut dianggap phishing,
// laporannya membuat indikator sendiri, dan pencarian admin tetap menemukan keduanya tanpa peduli huruf.
$besar = $cek('url', 'https://tautan-pendek.example/XY9K');
$asli = $cek('url', 'https://tautan-pendek.example/xY9k');
$bin = fn(string $v): int => (int) $satu("SELECT COUNT(*) FROM indicators WHERE type = 'url' AND CAST(value AS BINARY) = CAST(? AS BINARY)", [$v]);
$n105 = $hitung('indicators');
$r = $anon->post('lapor.php', bentuk_lapor(['ind_value' => ['https://tautan-pendek.example/XY9K']]));
$id105 = ($t = tiket_di($r['isi'])[0] ?? '') ? $idLaporan($t) : 0;
$indLapor = (string) $satu('SELECT i.value FROM report_indicators ri JOIN indicators i ON i.indicator_id = ri.indicator_id WHERE ri.report_id = ?', [$id105]);
$cari = teks($admin->get('admin/indikator.php?q=' . rawurlencode('xy9k'))['isi']);
$hasil105 = [
    'cek XY9K' => $judul($besar['isi']),
    'cek xY9k' => $judul($asli['isi']),
    'indikator baru' => $hitung('indicators') - $n105,
    'indikator laporan' => $indLapor,
    'cari xy9k' => [ada($cari, 'tautan-pendek[.]example/xY9k'), ada($cari, 'tautan-pendek[.]example/XY9K')],
];
uji('TC-105', 'Path URL yang hanya beda huruf besar-kecil dianggap alamat berbeda',
    $hasil105['cek XY9K'] === 'Belum ada data' && $hasil105['cek xY9k'] === 'Terverifikasi phishing'
    && $id105 > 0 && $hasil105['indikator baru'] === 1 && $indLapor === 'tautan-pendek.example/XY9K'
    && $bin('tautan-pendek.example/XY9K') === 1 && $bin('tautan-pendek.example/xY9k') === 1
    && $hasil105['cari xy9k'] === [true, true],
    json_encode($hasil105, JSON_UNESCAPED_SLASHES));

// TC-113 normalisasi tepi: port bawaan :80/:443 dan titik di akhir domain dibuang, [at]/(at) dan mailto: di email
// dikenali. Port lain tetap disimpan. Perbedaan ini kosmetik, jadi tidak muncul sebagai "Ditulis pelapor".
$hasil113 = [
    'cek :443' => $judul($cek('url', 'https://tautan-pendek.example:443/xY9k')['isi']),
    'cek :80' => $judul($cek('url', 'http://tautan-pendek.example:80/xY9k')['isi']),
    'cek titik akhir' => $judul($cek('url', 'tautan-pendek.example./xY9k')['isi']),
];
$r = $anon->post('lapor.php', bentuk_lapor([
    'ind_type' => ['email', 'email', 'url'],
    'ind_value' => ['user[at]bb-uji-113[.]example', 'mailto:User@bb-uji-113.example.?subject=hadiah', 'https://bb-uji-113.example:8080/a'],
]));
$id113 = ($t = tiket_di($r['isi'])[0] ?? '') ? $idLaporan($t) : 0;
$nilai113 = array_column($pdo->query("SELECT i.value FROM report_indicators ri JOIN indicators i ON i.indicator_id = ri.indicator_id WHERE ri.report_id = $id113 ORDER BY i.value")->fetchAll(), 'value');
$hasil113['indikator laporan'] = $nilai113;
$hasil113['ditulis pelapor'] = $id113 ? substr_count($admin->get("admin/laporan_detail.php?id=$id113")['isi'], 'Ditulis pelapor:') : -1;
uji('TC-113', 'Port bawaan, titik di akhir domain, [at], dan mailto: dinormalisasi',
    $hasil113['cek :443'] === 'Terverifikasi phishing' && $hasil113['cek :80'] === 'Terverifikasi phishing'
    && $hasil113['cek titik akhir'] === 'Terverifikasi phishing'
    && $id113 > 0 && $nilai113 === ['bb-uji-113.example:8080/a', 'user@bb-uji-113.example'] && $hasil113['ditulis pelapor'] === 0,
    json_encode($hasil113, JSON_UNESCAPED_SLASHES));

// TC-114 garis miring terbalik (\) sebelum ?/# dibaca sebagai /, sama seperti peramban. Data awal:
// karier-resmi-kampus.example/lowongan bukan phishing, portal-mahasiswa-update.example/verifikasi dan
// tautan-pendek.example/xY9k phishing. Sebelum perbaikan, situs-jahat.example\@karier-resmi-kampus.example dibaca
// milik karier-resmi-kampus.example dan diberi hasil hijau, padahal peramban membuka situs-jahat.example.
$pemilik = fn(array $r, string $d): bool => ada($r['isi'], '<code>' . $d . '</code><small>domain: pemilik situs</small>');
$a = $cek('url', 'https://situs-jahat.example\\@karier-resmi-kampus.example/lowongan');
$b = $cek('url', 'https://portal-mahasiswa-update.example\\@portal-akademik.example/info');
$c = $cek('url', 'https:\\\\tautan-pendek.example\\xY9k');
$r = $anon->post('lapor.php', bentuk_lapor([
    'ind_type' => ['url', 'url'],
    'ind_value' => ['https://bb-uji-114.example\\@kampus.ac.id/login', 'https://bb-uji-114.example/a?next=c:\\x'],
]));
$id114 = ($t = tiket_di($r['isi'])[0] ?? '') ? $idLaporan($t) : 0;
$hasil114 = [
    'cek \\@ bukan phishing' => [$judul($a['isi']), $pemilik($a, 'situs-jahat[.]example')],
    'cek \\@ domain phishing' => [$judul($b['isi']), $waspada($b)],
    'cek https:\\\\' => $judul($c['isi']),
    'indikator laporan' => array_column($pdo->query("SELECT i.value FROM report_indicators ri JOIN indicators i ON i.indicator_id = ri.indicator_id WHERE ri.report_id = $id114 ORDER BY i.value")->fetchAll(), 'value'),
    'ditulis pelapor' => $id114 ? substr_count($admin->get("admin/laporan_detail.php?id=$id114")['isi'], 'Ditulis pelapor:') : -1,
];
uji('TC-114', 'Garis miring terbalik di alamat dibaca seperti peramban',
    $hasil114['cek \\@ bukan phishing'] === ['Belum ada data', true]
    && $hasil114['cek \\@ domain phishing'] === ['Belum ada data', true]
    && $hasil114['cek https:\\\\'] === 'Terverifikasi phishing'
    && $id114 > 0 && $hasil114['indikator laporan'] === ['bb-uji-114.example/@kampus.ac.id/login', 'bb-uji-114.example/a?next=c:\\x']
    && $hasil114['ditulis pelapor'] === 1,
    json_encode($hasil114, JSON_UNESCAPED_SLASHES));

// TC-115 baris baru di <textarea> dihitung 1 karakter, sama seperti maxlength di peramban. Peramban mengirimnya sebagai
// \r\n; sebelum perbaikan server menghitung 2, sehingga kronologi 3.000 karakter yang lolos di peramban ditolak.
// $isiBaris(n, p, sisa): n baris berisi p karakter + baris baru, lalu sisa karakter. Panjangnya n * (p + 1) + sisa.
$isiBaris = fn(int $n, int $p, int $sisa, string $c): string => str_repeat(str_repeat($c, $p) . "\r\n", $n) . str_repeat($c, $sisa);
$kronologi115 = $isiBaris(99, 29, 30, 'k');   // 3.000 karakter, terkirim 3.099 byte karena \r\n
$r = $anon->post('lapor.php', bentuk_lapor(['chronology' => $kronologi115, 'ind_value' => ['bb-uji-115.example/a']]));
$id115 = ($t = tiket_di($r['isi'])[0] ?? '') ? $idLaporan($t) : 0;
$rLebih = $anon->post('lapor.php', bentuk_lapor(['chronology' => $kronologi115 . 'k', 'ind_value' => ['bb-uji-115.example/b']]));
$catatan115 = $isiBaris(99, 9, 10, 'n');      // 1.000 karakter
$rCatatan = $id115 ? $admin->post("admin/laporan_detail.php?id=$id115", ['action' => 'status', 'status' => 'ditinjau', 'note' => $catatan115]) : ['isi' => ''];
$admin->post('admin/kategori_form.php', ['name' => 'BB Kategori 115', 'description' => $isiBaris(49, 9, 10, 'd')]);   // 500 karakter
$hasil115 = [
    'kronologi 3000' => $id115 ? $baris('SELECT CHAR_LENGTH(chronology) AS n, LOCATE(CHAR(13), chronology) AS cr FROM reports WHERE report_id = ?', [$id115]) : null,
    'kronologi 3001 ditolak' => ada(teks($rLebih['isi']), 'Kronologi terlalu panjang') && !tiket_di($rLebih['isi']),
    'catatan 1000' => [ada(teks($rCatatan['isi']), 'Status berhasil diubah menjadi "Ditinjau"'),
        (int) $satu('SELECT CHAR_LENGTH(note) FROM status_histories WHERE report_id = ? ORDER BY history_id DESC LIMIT 1', [$id115])],
    'deskripsi 500' => (int) $satu("SELECT CHAR_LENGTH(description) FROM categories WHERE name = 'BB Kategori 115'"),
];
uji('TC-115', 'Baris baru di kronologi, catatan, dan deskripsi dihitung 1 karakter seperti di peramban',
    $hasil115 === ['kronologi 3000' => ['n' => 3000, 'cr' => 0], 'kronologi 3001 ditolak' => true, 'catatan 1000' => [true, 1000], 'deskripsi 500' => 500],
    json_encode($hasil115));

// TC-116 verifikasi cepat di detail laporan tidak menimpa pencatat verifikasi jika statusnya sama. Sebelum perbaikan,
// memilih "Phishing" lagi untuk indikator yang sudah Phishing mengganti verified_at menjadi waktu sekarang.
$r = $anon->post('lapor.php', bentuk_lapor(['ind_value' => ['bb-uji-116.example/a']]));
$det116 = 'admin/laporan_detail.php?id=' . $idLaporan(tiket_di($r['isi'])[0] ?? '');
$ind116 = $idInd('bb-uji-116.example/a');
$pencatat116 = fn() => $baris('SELECT verification_status AS vs, verified_at AS pada FROM indicators WHERE indicator_id = ?', [$ind116]);
$verif116 = fn(string $vs) => teks($admin->post($det116, ['action' => 'verify', 'indicator_id' => $ind116, 'verification_status' => $vs])['isi']);
$langkah116 = ['phishing' => ada($verif116('phishing'), 'diperbarui menjadi "Phishing"')];
$pdo->prepare("UPDATE indicators SET verified_at = '2026-01-02 03:04:05' WHERE indicator_id = ?")->execute([$ind116]);   // seolah diverifikasi lebih dulu
$langkah116['phishing lagi'] = [ada($verif116('phishing'), 'tetap "Phishing"'), $pencatat116()];
$langkah116['bukan phishing'] = ada($verif116('bukan_phishing'), 'diperbarui menjadi "Bukan phishing"') && $pencatat116()['pada'] !== '2026-01-02 03:04:05';
$langkah116['belum'] = [ada($verif116('belum'), 'diperbarui menjadi "Belum'), $pencatat116()['pada']];
$langkah116['belum lagi'] = ada($verif116('belum'), 'tetap "Belum');
uji('TC-116', 'Verifikasi cepat dengan status yang sama tidak menimpa waktu verifikasi',
    $ind116 > 0 && $langkah116 === [
        'phishing' => true,
        'phishing lagi' => [true, ['vs' => 'phishing', 'pada' => '2026-01-02 03:04:05']],
        'bukan phishing' => true,
        'belum' => [true, null],
        'belum lagi' => true,
    ],
    json_encode($langkah116));

// TC-117 pencarian indikator di admin juga mencari bentuk normalisasi kata kunci. Data awal: portal-mahasiswa-update.example/verifikasi
// (url), 6281200001111 (nomor), admin.sso@kampus-verify.example (email). Sebelum perbaikan, kata kunci yang disalin dari tampilan
// (hxxps://...[.]example), diawali https://, atau nomor 0812-... tidak menemukan apa-apa.
$cari117 = fn(string $q, string $jenis = '') => $jumlahDari($admin->get('admin/indikator.php?q=' . rawurlencode($q) . ($jenis ? "&type=$jenis" : ''))['isi'], 'Indikator');
$hasil117 = [
    'defanged' => $cari117('hxxps://portal-mahasiswa-update[.]example/verifikasi'),
    'https://' => $cari117('https://portal-mahasiswa-update.example/verifikasi'),
    'nomor 0812-' => $cari117('0812-0000-1111'),
    'nomor +62' => $cari117('+62 812 0000 1111'),
    'email [at] [.]' => $cari117('Admin.SSO[at]kampus-verify[.]example'),
    'nomor, filter URL' => $cari117('0812-0000-1111', 'url'),
    'teks biasa' => $cari117('portal-mahasiswa-update'),
];
uji('TC-117', 'Pencarian indikator admin menerima bentuk defanged, https://, dan nomor 0812-',
    $hasil117 === ['defanged' => 1, 'https://' => 1, 'nomor 0812-' => 1, 'nomor +62' => 1, 'email [at] [.]' => 1, 'nomor, filter URL' => 0,
        'teks biasa' => (int) $satu("SELECT COUNT(*) FROM indicators WHERE value LIKE '%portal-mahasiswa-update%'")],
    json_encode($hasil117, JSON_UNESCAPED_SLASHES));

// TC-118 ?id= yang bukan angka di form Edit berarti data tidak ditemukan. Sebelum perbaikan, ?id=abc membuka mode Tambah,
// sehingga admin yang mengira sedang mengedit justru menambah data baru saat menekan Simpan.
$hasil118 = [];
foreach (['indikator' => 'Indikator', 'kategori' => 'Kategori', 'kanal' => 'Kanal'] as $hal => $nama) {
    foreach (['abc', '0'] as $nilaiId) {
        $r = $admin->get("admin/{$hal}_form.php?id=$nilaiId");
        $hasil118["$hal ?id=$nilaiId"] = str_contains($r['url'], "admin/$hal.php") && ada(teks($r['isi']), "$nama tidak ditemukan.");
    }
}
$r = $admin->get('admin/kategori_form.php?id[]=1');
$hasil118['kategori ?id[]=1'] = str_contains($r['url'], 'admin/kategori.php') && ada(teks($r['isi']), 'Kategori tidak ditemukan.');
$kat118 = $hitung('categories');
$admin->post('admin/kategori_form.php?id=abc', ['name' => 'BB Kategori 118', 'description' => '']);
$hasil118['simpan ?id=abc tidak menambah'] = $hitung('categories') === $kat118;
$hasil118['tanpa id tetap Tambah'] = ada($admin->get('admin/kategori_form.php')['isi'], 'Tambah kategori');
uji('TC-118', 'Form Edit dengan id bukan angka menampilkan "tidak ditemukan", bukan mode Tambah',
    !in_array(false, $hasil118, true) && count($hasil118) === 9, json_encode($hasil118));

// TC-119 tanggal kejadian paling lama 1 tahun yang lalu. Sebelum perbaikan tidak ada batas bawah (1900-01-01 diterima).
$awal119 = new DateTime('today -1 year');
$tgl119 = fn(DateTime $d, string $geser = '') => ($geser ? (clone $d)->modify($geser) : $d)->format('Y-m-d');
$lapor119 = fn(string $tgl, string $nilai) => $anon->post('lapor.php', bentuk_lapor(['incident_date' => $tgl, 'ind_value' => [$nilai]]));
$hasil119 = [
    'tepat 1 tahun diterima' => (bool) tiket_di($lapor119($tgl119($awal119), 'bb-uji-119a.example/a')['isi']),
    'lewat 1 hari ditolak' => ada(teks($lapor119($tgl119($awal119, '-1 day'), 'bb-uji-119b.example/a')['isi']), 'Tanggal kejadian paling lama 1 tahun yang lalu'),
    '1900-01-01 ditolak' => ada(teks($lapor119('1900-01-01', 'bb-uji-119c.example/a')['isi']), 'Tanggal kejadian paling lama 1 tahun yang lalu'),
    'atribut min' => ada($anon->get('lapor.php')['isi'], 'min="' . $tgl119($awal119) . '"'),
    'indikator ditolak tidak tersimpan' => (int) $satu("SELECT COUNT(*) FROM indicators WHERE value IN ('bb-uji-119b.example/a', 'bb-uji-119c.example/a')"),
];
uji('TC-119', 'Tanggal kejadian lebih dari 1 tahun yang lalu ditolak',
    $hasil119 === ['tepat 1 tahun diterima' => true, 'lewat 1 hari ditolak' => true, '1900-01-01 ditolak' => true, 'atribut min' => true,
        'indikator ditolak tidak tersimpan' => 0],
    json_encode($hasil119));

// TC-120 email dengan [dot]/(dot) dinormalisasi seperti [at]/(at). Data awal: admin.sso@kampus-verify.example terverifikasi phishing.
// Sebelum perbaikan, "admin.sso [at] kampus-verify [dot] example" ditolak sebagai email tidak valid.
$n120 = $hitung('indicators');
$r = $anon->post('lapor.php', bentuk_lapor(['ind_type' => ['email'], 'ind_value' => ['Admin.SSO [at] kampus-verify [dot] example']]));
$id120 = ($t = tiket_di($r['isi'])[0] ?? '') ? $idLaporan($t) : 0;
$hasil120 = [
    'cek [dot]' => $judul($cek('email', 'admin.sso [at] kampus-verify [dot] example')['isi']),
    'cek (dot)' => $judul($cek('email', 'admin(dot)sso(at)kampus-verify(DOT)example')['isi']),
    'lapor memakai indikator yang ada' => $id120 ? [(string) $satu('SELECT i.value FROM report_indicators ri JOIN indicators i ON i.indicator_id = ri.indicator_id WHERE ri.report_id = ?', [$id120]), $hitung('indicators') - $n120] : null,
];
uji('TC-120', 'Email dengan [dot] atau (dot) diterima seperti [at] atau (at)',
    $hasil120 === ['cek [dot]' => 'Terverifikasi phishing', 'cek (dot)' => 'Terverifikasi phishing', 'lapor memakai indikator yang ada' => ['admin.sso@kampus-verify.example', 0]],
    json_encode($hasil120));

// TC-121 "Lainnya" selalu paling bawah di setiap daftar kategori dan kanal. Sebelum perbaikan, form Lapor urut menurut id,
// sehingga kategori yang ditambah admin belakangan muncul setelah "Lainnya"; daftar admin urut abjad dengan "Lainnya" di tengah.
$dom121 = function (string $html): DOMXPath {
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
    return new DOMXPath($dom);
};
$pilihan121 = function (string $html, string $nama) use ($dom121): array {
    $hasil = [];
    // Tanpa pilihan kosong ("Pilih kategori") dan "Semua" (nilai 0) di filter daftar laporan
    foreach ($dom121($html)->query('//select[@name="' . $nama . '"]/option[@value!="" and @value!="0"]') as $o) {
        $hasil[] = trim($o->textContent);
    }
    return $hasil;
};
$barisNama121 = function (string $html) use ($dom121): array {
    $hasil = [];
    foreach ($dom121($html)->query('//table//tbody//td[contains(@class, "fw-semibold")]') as $td) {
        $hasil[] = trim($td->textContent);
    }
    return $hasil;
};
// Benar jika "Lainnya" terakhir dan sisanya urut abjad (daftar admin) atau sesuai urutan yang diharapkan (form Lapor)
$abjadLalu121 = function (array $d): bool {
    $sisa = array_slice($d, 0, -1);
    $urut = $sisa;
    usort($urut, 'strcasecmp');
    return count($d) > 1 && end($d) === 'Lainnya' && $sisa === $urut;
};
$admin->post('admin/kategori_form.php', ['name' => 'BB Kategori 121', 'description' => '']);
$admin->post('admin/kanal_form.php', ['name' => 'BB Kanal 121']);
$lapor121 = $anon->get('lapor.php')['isi'];
$edit121 = $admin->get('admin/laporan_edit.php?id=1')['isi'];
$hasil121 = [
    'lapor kategori' => array_slice($pilihan121($lapor121, 'category_id'), -2),
    'lapor kanal' => array_slice($pilihan121($lapor121, 'channel_id'), -2),
    'filter daftar laporan' => $abjadLalu121($pilihan121($admin->get('admin/laporan.php')['isi'], 'category_id')),
    'edit laporan kategori' => $abjadLalu121($pilihan121($edit121, 'category_id')),
    'edit laporan kanal' => $abjadLalu121($pilihan121($edit121, 'channel_id')),
    'tabel kategori' => $abjadLalu121($barisNama121($admin->get('admin/kategori.php')['isi'])),
    'tabel kanal' => $abjadLalu121($barisNama121($admin->get('admin/kanal.php')['isi'])),
];
uji('TC-121', '"Lainnya" selalu paling bawah di daftar kategori dan kanal, juga setelah admin menambah data baru',
    $hasil121 === [
        'lapor kategori' => ['BB Kategori 121', 'Lainnya'], 'lapor kanal' => ['BB Kanal 121', 'Lainnya'],
        'filter daftar laporan' => true, 'edit laporan kategori' => true, 'edit laporan kanal' => true, 'tabel kategori' => true, 'tabel kanal' => true,
    ],
    json_encode($hasil121));

/* ================================================================== kiriman berbentuk array (TC-96 .. TC-97) */
// Form yang diubah sendiri (DevTools, Burp) bisa mengirim name[]=a, bukan name=a.
$galatPhp = fn(string $isi): bool => (bool) preg_match('/(Warning|Fatal error|Notice|Deprecated)(<\/b>)?:|Uncaught |on line (<b>)?\d+/', $isi);

// TC-96: halaman publik dan admin tidak menampilkan pesan galat PHP (beserta path folder) saat menerima array
$kiriman96 = [
    'lacak ticket[]'         => [$anon, 'POST', 'lacak.php', ['ticket' => ['x']]],
    'cek type[] value[]'     => [$anon, 'POST', 'cek.php', ['type' => ['url'], 'value' => ['a']]],
    'lapor prefill type[]'   => [$anon, 'POST', 'lapor.php', ['action' => 'prefill', 'type' => ['x'], 'value' => ['a']]],
    'lapor kirim'            => [$anon, 'POST', 'lapor.php', ['action' => 'kirim', 'ind_type' => [['url']], 'ind_value' => [['a']], 'name' => ['a'], 'email' => ['b'], 'chronology' => ['c'], 'incident_date' => ['d']]],
    'login username[]'       => [$anon, 'POST', 'admin/login.php', ['username' => ['a'], 'password' => ['b']]],
    'cari laporan'           => [$admin, 'GET', 'admin/laporan.php?q[]=a&status[]=a&from[]=x&to[]=y', []],
    'cari indikator'         => [$admin, 'GET', 'admin/indikator.php?q[]=a&type[]=a&vs[]=a', []],
    'indikator_form type[]'  => [$admin, 'POST', 'admin/indikator_form.php', ['type' => ['url'], 'value' => ['a'], 'verification_status' => ['x'], 'note' => ['y']]],
];
$galat96 = [];
foreach ($kiriman96 as $nama => [$klien, $metode, $path, $data]) {
    $r = $klien->minta($metode, $path, $data);
    if ($r['kode'] >= 500 || $galatPhp($r['isi'])) {
        $galat96[] = $nama;
    }
}
$r = $anon->post('lapor.php', ['action' => 'prefill', 'type' => ['x'], 'value' => 'a']);
uji('TC-96', 'Kiriman berbentuk array tidak memunculkan pesan galat PHP',
    $galat96 === [] && ada($r['isi'], 'Laporkan Phishing'),
    $galat96 ? 'galat di: ' . implode(', ', $galat96) : count($kiriman96) . ' kiriman bersih');

// TC-97: array tidak tersimpan sebagai teks "Array" (kanal, kategori, catatan status)
$kanal0 = $hitung('channels');
$kat0 = $hitung('categories');
$rK = $admin->post('admin/kanal_form.php', ['name' => ['BB Kanal Array']]);
$rT = $admin->post('admin/kategori_form.php', ['name' => ['BB Kategori Array'], 'description' => ['x']]);
$admin->post($det88, ['action' => 'status', 'status' => 'ditinjau', 'note' => ['catatan']]);
$adaArray = (int) $satu("SELECT (SELECT COUNT(*) FROM channels WHERE name = 'Array') + (SELECT COUNT(*) FROM categories WHERE name = 'Array') + (SELECT COUNT(*) FROM status_histories WHERE note = 'Array')");
uji('TC-97', 'Kiriman berbentuk array tidak tersimpan sebagai teks "Array"',
    $adaArray === 0 && $hitung('channels') === $kanal0 && $hitung('categories') === $kat0
    && !$galatPhp($rK['isi']) && !$galatPhp($rT['isi']),
    "baris Array=$adaArray, kanal $kanal0 -> " . $hitung('channels') . ", kategori $kat0 -> " . $hitung('categories'));

// TC-111: id berbentuk array tidak dibaca sebagai id 1. Dulu (int) ['6'] = 1, sehingga kanal tersimpan sebagai Email,
// hapus kategori memproses kategori 1, dan verifikasi cepat bisa mengenai indikator 1.
$lap111 = $baris('SELECT report_id, category_id, channel_id FROM reports WHERE channel_id <> 1 ORDER BY report_id LIMIT 1');
$rE = $admin->post("admin/laporan_edit.php?id={$lap111['report_id']}", ['category_id' => (string) $lap111['category_id'], 'channel_id' => ['6']]);
$editAman = ada($rE['isi'], 'Pilih kanal.') && !ada($rE['isi'], 'Pilih kategori.')
    && (int) $satu('SELECT channel_id FROM reports WHERE report_id = ?', [$lap111['report_id']]) === (int) $lap111['channel_id'];
$kat111 = $hitung('categories');
$rH = $admin->post('admin/kategori.php', ['action' => 'delete', 'konfirmasi' => '1', 'id' => [(string) $kat['Pencurian akun']]]);
$hapusAman = ada($rH['isi'], 'Kategori tidak ditemukan.') && !ada($rH['isi'], 'masih dipakai') && $hitung('categories') === $kat111;
$ind111 = $baris('SELECT ri.report_id, i.indicator_id, i.verification_status FROM report_indicators ri JOIN indicators i ON i.indicator_id = ri.indicator_id ORDER BY i.indicator_id LIMIT 1');
$vs111 = $ind111['verification_status'] === 'phishing' ? 'bukan_phishing' : 'phishing';
$rV = $admin->post("admin/laporan_detail.php?id={$ind111['report_id']}", ['action' => 'verify', 'indicator_id' => [(string) $ind111['indicator_id']], 'verification_status' => $vs111]);
$verifAman = ada($rV['isi'], 'Verifikasi tidak valid.')
    && $satu('SELECT verification_status FROM indicators WHERE indicator_id = ?', [$ind111['indicator_id']]) === $ind111['verification_status'];
// TC-112: galat di form kategori ditaruh di bawah kolomnya sendiri. Dulu semua galat digabung di bawah Nama dan Nama
// selalu ditandai, termasuk galat deskripsi. Deskripsi 501 karakter hanya bisa dikirim lewat form yang diubah (maxlength 500).
$tandaKolom = function (string $html): array {
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
    $xp = new DOMXPath($dom);
    $hasil = [];
    foreach ($xp->query('//form//*[contains(concat(" ", normalize-space(@class), " "), " is-invalid ")]') as $el) {
        $pesan = $xp->query('//*[@id="' . $el->getAttribute('aria-describedby') . '"]')->item(0);
        $hasil[$el->getAttribute('name')] = [$el->getAttribute('aria-invalid'), $pesan ? trim($pesan->textContent) : ''];
    }
    return $hasil;
};
$kat112 = $hitung('categories');
$panjang112 = str_repeat('a', 501);
$t1 = $tandaKolom($admin->post('admin/kategori_form.php', ['name' => 'BB Kategori 112', 'description' => $panjang112])['isi']);
$t2 = $tandaKolom($admin->post('admin/kategori_form.php', ['name' => '', 'description' => $panjang112])['isi']);
$deskSalah = ['true', 'Deskripsi terlalu panjang (maksimal 500 karakter).'];
uji('TC-112', 'Galat form kategori tampil di bawah kolom yang salah',
    $t1 === ['description' => $deskSalah]
    && $t2 === ['name' => ['true', 'Nama kategori wajib diisi (maksimal 100 karakter).'], 'description' => $deskSalah]
    && $hitung('categories') === $kat112,
    json_encode(['deskripsi saja' => $t1, 'nama dan deskripsi' => $t2], JSON_UNESCAPED_UNICODE));

uji('TC-111', 'Id berbentuk array ditolak, tidak dibaca sebagai id 1',
    $editAman && $hapusAman && $verifAman, json_encode(['edit' => $editAman, 'hapus' => $hapusAman, 'verifikasi' => $verifAman]));

// TC-123 hapus hanya berjalan jika konfirmasi=1 ikut terkirim. Sebelum perbaikan, konfirmasi hanya ada di app.js,
// jadi tanpa JavaScript satu klik Hapus langsung menghapus data (NFR-10). Kasus lain di skrip mengirim konfirmasi=1,
// sama seperti peramban dengan JavaScript setelah dialog disetujui.
$admin->post('admin/kategori_form.php', ['name' => 'BB Kategori 123', 'description' => '']);
$admin->post('admin/kanal_form.php', ['name' => 'BB Kanal 123']);
$admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => 'bb-uji-123.example/a', 'verification_status' => 'belum', 'note' => '']);
$r = $anon->post('lapor.php', bentuk_lapor(['ind_value' => ['bb-uji-123.example/laporan']]));
$sasaran123 = [
    'kategori' => ['admin/kategori.php', 'categories', 'category_id', (int) $satu("SELECT category_id FROM categories WHERE name = 'BB Kategori 123'")],
    'kanal' => ['admin/kanal.php', 'channels', 'channel_id', (int) $satu("SELECT channel_id FROM channels WHERE name = 'BB Kanal 123'")],
    'indikator' => ['admin/indikator.php', 'indicators', 'indicator_id', $idInd('bb-uji-123.example/a')],
    'laporan' => [null, 'reports', 'report_id', $idLaporan(tiket_di($r['isi'])[0] ?? '')],
];
$hasil123 = [];
foreach ($sasaran123 as $nama => [$hal, $tabel, $kolom, $idS]) {
    $masih = fn() => (int) $satu("SELECT COUNT(*) FROM $tabel WHERE $kolom = ?", [$idS]);
    $kirim = fn(array $tambahan) => $hal
        ? $admin->post($hal, ['action' => 'delete', 'id' => $idS] + $tambahan)
        : $admin->post("admin/laporan_detail.php?id=$idS", ['action' => 'delete'] + $tambahan);
    $tanpa = $kirim([]);
    $hasil123[$nama] = [$idS > 0, ada(teks($tanpa['isi']), 'Belum dihapus: centang "Ya, hapus"'), $masih()];
    $kirim(['konfirmasi' => '1']);
    $hasil123[$nama][] = $masih();
}
$noscript123 = fn(string $h): bool => (bool) preg_match('#<noscript><label[^>]*><input[^>]*name="konfirmasi" value="1" required>Ya, hapus</label></noscript>#', $h);
$hasil123['kotak centang tanpa JavaScript'] = [
    $noscript123($admin->get('admin/kategori.php')['isi']), $noscript123($admin->get('admin/kanal.php')['isi']),
    $noscript123($admin->get('admin/laporan_detail.php?id=1')['isi']),
    $noscript123($admin->get('admin/indikator_form.php?id=' . (int) $satu('SELECT indicator_id FROM indicators i WHERE NOT EXISTS (SELECT 1 FROM report_indicators ri WHERE ri.indicator_id = i.indicator_id) LIMIT 1'))['isi']),
];
uji('TC-123', 'Hapus tanpa tanda konfirmasi ditolak, dan form hapus punya kotak centang untuk peramban tanpa JavaScript',
    $hasil123 === [
        'kategori' => [true, true, 1, 0], 'kanal' => [true, true, 1, 0], 'indikator' => [true, true, 1, 0], 'laporan' => [true, true, 1, 0],
        'kotak centang tanpa JavaScript' => [true, true, true, true],
    ],
    json_encode($hasil123));

// TC-124 galat form indikator dan form ubah kategori/kanal laporan tampil di bawah kolomnya, seperti form Lapor dan kategori.
// Sebelum perbaikan, semua galat dikumpulkan di kotak atas tanpa menandai kolom. Teks bantuan nilai indikator juga
// tidak lagi menulis "huruf kecil" saja, karena jalur URL dibedakan huruf besar-kecilnya (TC-105).
$h1 = $admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => '', 'verification_status' => 'belum', 'note' => str_repeat('n', 256)])['isi'];
$h2 = $admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => 'https://portal-mahasiswa-update.example/verifikasi', 'verification_status' => 'belum', 'note' => ''])['isi'];
$h3 = $admin->post('admin/laporan_edit.php?id=1', ['category_id' => '999', 'channel_id' => '999'])['isi'];
$bantuan124 = $admin->get('admin/indikator_form.php')['isi'];
$hasil124 = [
    'indikator kosong dan catatan panjang' => $tandaKolom($h1),
    'indikator sudah ada' => [$tandaKolom($h2), ada($h2, 'Lihat data yang sudah ada')],
    'edit laporan' => $tandaKolom($h3),
    'tanpa kotak galat di atas' => !ada($h1, 'alert-err') && !ada($h2, 'alert-err') && !ada($h3, 'alert-err'),
    'teks bantuan' => ada($bantuan124, 'Jalur alamat tetap dibedakan huruf besar-kecilnya') && !ada($bantuan124, '(huruf kecil, tanpa http/https dan www)'),
];
uji('TC-124', 'Galat form indikator dan edit laporan tampil di bawah kolom yang salah',
    $hasil124 === [
        'indikator kosong dan catatan panjang' => ['value' => ['true', 'Nilai indikator wajib diisi.'], 'note' => ['true', 'Catatan terlalu panjang (maksimal 255 karakter).']],
        'indikator sudah ada' => [['value' => ['true', 'Indikator ini sudah tercatat.']], true],
        'edit laporan' => ['category_id' => ['true', 'Pilih kategori.'], 'channel_id' => ['true', 'Pilih kanal.']],
        'tanpa kotak galat di atas' => true,
        'teks bantuan' => true,
    ],
    json_encode($hasil124));

// TC-125 kolom yang salah di Cek dan Lacak ditandai aria-invalid dan disambungkan ke pesan galatnya (aria-describedby),
// sehingga pembaca layar membacakan pesan saat kolom difokus. Sebelum perbaikan, pesan hanya tampil secara visual.
$atributKolom = function (string $html, string $nama): array {
    return preg_match('#<input[^>]*name="' . $nama . '"[^>]*>#', $html, $m)
        ? [preg_match('#aria-invalid="true"#', $m[0]) === 1, preg_match('#aria-describedby="([^"]*)"#', $m[0], $d) ? $d[1] : '']
        : [null, null];
};
$cekSalah = $anon->post('cek.php', ['type' => 'url', 'value' => 'bukan alamat'])['isi'];
$lacakSalah = $anon->post('lacak.php', ['ticket' => 'XX'])['isi'];
$hasil125 = [
    'cek salah' => [$atributKolom($cekSalah, 'value'), ada($cekSalah, 'class="invalid-feedback" id="galat_value"')],
    'lacak salah' => [$atributKolom($lacakSalah, 'ticket'), ada($lacakSalah, 'class="invalid-feedback" id="galat_ticket"')],
    'cek awal' => $atributKolom($anon->get('cek.php')['isi'], 'value'),
    'lacak awal' => $atributKolom($anon->get('lacak.php')['isi'], 'ticket'),
];
uji('TC-125', 'Kolom yang salah di Cek dan Lacak disambungkan ke pesan galatnya untuk pembaca layar',
    $hasil125 === [
        'cek salah' => [[true, 'galat_value'], true],
        'lacak salah' => [[true, 'galat_ticket ticketHint'], true],
        'cek awal' => [false, ''],
        'lacak awal' => [false, 'ticketHint'],
    ],
    json_encode($hasil125));

// TC-127 hasil Cek "Tercatat, masih ditinjau" juga punya tombol "Laporkan nilai ini", seperti hasil "Belum ada data".
// Sebelumnya korban berikutnya harus mengetik ulang alamatnya di formulir Lapor. Hasil phishing dan tidak terbukti
// phishing tetap tanpa tombol: alamatnya sudah diputuskan unit TI.
$anon->post('lapor.php', bentuk_lapor(['ind_value' => ['bb-uji-127.example/masuk']]));
$tombolLapor = function (string $html): ?array {
    return preg_match('#<form method="post" action="lapor\.php"><input type="hidden" name="action" value="prefill"><input type="hidden" name="type" value="([^"]*)"><input type="hidden" name="value" value="([^"]*)"><button[^>]*>Laporkan nilai ini</button></form>#', $html, $m)
        ? ['type' => html_entity_decode($m[1]), 'value' => html_entity_decode($m[2])] : null;
};
$ditinjau127 = $cek('url', 'HTTPS://bb-uji-127.example/masuk/');
$tombol127 = $tombolLapor($ditinjau127['isi']);
$isian127 = $tombol127 ? $anon->post('lapor.php', ['action' => 'prefill'] + $tombol127)['isi'] : '';
$hasil127 = [
    'masih ditinjau' => [$judul($ditinjau127['isi']), $tombol127],
    'isian lapor' => (bool) preg_match('#<option value="url"[^>]*selected[^>]*>URL</option>.*name="ind_value\[\]"[^>]*value="HTTPS://bb-uji-127\.example/masuk/"#s', $isian127),
    'belum ada data' => $tombolLapor($cek('url', 'bb-belum-pernah-127.example/x')['isi']) !== null,
    'phishing' => $tombolLapor($cek('url', 'https://bantuan-kuota-mahasiswa.example/form')['isi']) !== null,
    'tidak terbukti' => $tombolLapor($cek('url', $amanUrl)['isi']) !== null,
];
uji('TC-127', 'Hasil Cek "masih ditinjau" punya tombol Laporkan nilai ini yang mengisi formulir Lapor',
    $hasil127 === [
        'masih ditinjau' => ['Tercatat, masih ditinjau', ['type' => 'url', 'value' => 'HTTPS://bb-uji-127.example/masuk/']],
        'isian lapor' => true, 'belum ada data' => true, 'phishing' => false, 'tidak terbukti' => false,
    ],
    json_encode($hasil127));

// TC-128 kode tiket di Lacak boleh ditulis tanpa "-" atau dengan spasi di tengah. Sebelumnya hanya LP-XXXXXXXX yang
// diterima, sehingga kode yang benar tetapi diketik tanpa "-" ditolak sebagai "Format kode tiket tidak sesuai".
$lacak128 = function (string $kode) use ($anon): array {
    $h = $anon->post('lacak.php', ['ticket' => $kode])['isi'];
    $nilai = preg_match('#id="ticket"[^>]*value="([^"]*)"#', $h, $m) ? html_entity_decode($m[1]) : null;
    return [ada($h, 'Laporan diterima'), ada($h, 'Format kode tiket tidak sesuai'), $nilai];
};
$t128 = tiket_di($anon->post('lapor.php', bentuk_lapor(['ind_value' => ['bb-uji-128.example/a']]))['isi'])[0] ?? '';
$a128 = substr($t128, 3, 4);
$b128 = substr($t128, 7);
$hasil128 = [
    'tanpa strip' => $lacak128('LP' . $a128 . $b128),
    'spasi di tengah' => $lacak128('LP ' . $a128 . ' ' . $b128),
    'strip tambahan, huruf kecil' => $lacak128(strtolower('lp-' . $a128 . '-' . $b128)),
    'kurang satu karakter' => $lacak128('LP' . $a128 . substr($b128, 1)),
    'huruf lain di depan' => $lacak128('XP' . $a128 . $b128),
];
uji('TC-128', 'Kode tiket tanpa tanda "-" atau dengan spasi di tengah tetap ditemukan di Lacak',
    $hasil128 === [
        'tanpa strip' => [true, false, $t128],
        'spasi di tengah' => [true, false, $t128],
        'strip tambahan, huruf kecil' => [true, false, $t128],
        'kurang satu karakter' => [false, true, 'LP' . $a128 . substr($b128, 1)],
        'huruf lain di depan' => [false, true, 'XP' . $a128 . $b128],
    ],
    json_encode($hasil128));

// TC-129 peringatan per domain juga untuk email. Sumbernya tetap URL terverifikasi phishing di domain pemilik yang sama.
// Email phishing tidak dihitung (alamat pengirim mudah dipalsukan), dan layanan email umum (gmail.com) tidak diberi peringatan.
// Data awal: webmail-kampus.example/reset-password (URL) dan helpdesk@webmail-kampus.example (email) terverifikasi phishing.
$waspadaEmail = fn(array $r) => ada(teks($r['isi']), 'sudah terverifikasi phishing. Jangan balas email dari alamat ini');
$admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => 'https://gmail.com/bb-uji-129', 'verification_status' => 'phishing', 'note' => 'uji']);
$admin->post('admin/indikator_form.php', ['type' => 'email', 'value' => 'rektor@bb-resmi-129.example', 'verification_status' => 'phishing', 'note' => 'uji']);
$e129 = $cek('email', 'rektor@webmail-kampus.example');
$hasil129 = [
    'email baru di domain phishing' => [$judul($e129['isi']), $waspadaEmail($e129), ada(teks($e129['isi']), '1 tautan di domain webmail-kampus[.]example')],
    'subdomain email' => $waspadaEmail($cek('email', 'info@mail.webmail-kampus.example')),
    'email yang sudah phishing' => [$judul($cek('email', 'helpdesk@webmail-kampus.example')['isi']), $waspadaEmail($cek('email', 'helpdesk@webmail-kampus.example'))],
    'layanan email umum' => $waspadaEmail($cek('email', 'bb-uji-129@gmail.com')),
    'hanya email phishing di domain' => $waspadaEmail($cek('email', 'bak@bb-resmi-129.example')),
    'teks URL tetap' => $waspada($cek('url', 'https://webmail-kampus.example/login')),
];
uji('TC-129', 'Peringatan per domain untuk email, dihitung dari URL phishing di domain yang sama',
    $hasil129 === [
        'email baru di domain phishing' => ['Belum ada data', true, true],
        'subdomain email' => true,
        'email yang sudah phishing' => ['Terverifikasi phishing', false],
        'layanan email umum' => false,
        'hanya email phishing di domain' => false,
        'teks URL tetap' => true,
    ],
    json_encode($hasil129));

// TC-130 tanda baca yang ikut tersalin di akhir URL (. , ; : ! dan ) tanpa pasangan) dibuang saat normalisasi.
// Dulu "https://situs.example/login." tersimpan sebagai alamat lain, sehingga Cek alamat yang bersih menjawab "Belum ada data".
$t130 = tiket_di($anon->post('lapor.php', bentuk_lapor(['ind_value' => ['https://bb-uji-130.example/login.']]))['isi'])[0] ?? '';
$ind130 = $baris('SELECT i.value, ri.raw_value FROM report_indicators ri JOIN indicators i ON i.indicator_id = ri.indicator_id WHERE ri.report_id = ?', [$idLaporan($t130)]);
$admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => 'https://bb-uji-130.example/wiki/A_(b)', 'verification_status' => 'belum', 'note' => 'uji']);
$hasil130 = [
    'tersimpan' => $ind130,
    'cek alamat bersih' => $judul($cek('url', 'bb-uji-130.example/login')['isi']),
    'cek dengan koma' => $judul($cek('url', 'https://portal-mahasiswa-update.example/verifikasi,')['isi']),
    'cek dengan tutup kurung' => $judul($cek('url', 'portal-mahasiswa-update.example/verifikasi)')['isi']),
    'kurung berpasangan tetap' => (int) $satu("SELECT COUNT(*) FROM indicators WHERE type = 'url' AND value = 'bb-uji-130.example/wiki/A_(b)'"),
    'teks asli tidak ditampilkan' => ada($admin->get('admin/laporan_detail.php?id=' . $idLaporan($t130))['isi'], 'Ditulis pelapor'),
];
uji('TC-130', 'Tanda baca di akhir URL dibuang, kurung berpasangan tetap',
    $hasil130 === [
        'tersimpan' => ['value' => 'bb-uji-130.example/login', 'raw_value' => 'https://bb-uji-130.example/login.'],
        'cek alamat bersih' => 'Tercatat, masih ditinjau',
        'cek dengan koma' => 'Terverifikasi phishing',
        'cek dengan tutup kurung' => 'Terverifikasi phishing',
        'kurung berpasangan tetap' => 1,
        'teks asli tidak ditampilkan' => false,
    ],
    json_encode($hasil130));

// TC-131 form Lapor membaca id kanal dan kategori dengan id_input(), sama seperti halaman admin (TC-111).
// Dulu (int) membaca "2abc" sebagai 2 dan " 1.9" sebagai 1, sehingga kiriman buatan seperti itu tetap tersimpan.
$lap131 = $hitung('reports');
$r131 = $anon->post('lapor.php', bentuk_lapor(['channel_id' => '2abc', 'category_id' => ' 1.9', 'ind_value' => ['bb-uji-131.example/a']]));
$hasil131 = [
    'galat kanal' => ada($r131['isi'], 'Pilih kanal.'),
    'galat kategori' => ada($r131['isi'], 'Pilih kategori.'),
    'laporan bertambah' => $hitung('reports') - $lap131,
];
uji('TC-131', 'Id kanal dan kategori bukan angka murni ditolak di form Lapor',
    $hasil131 === ['galat kanal' => true, 'galat kategori' => true, 'laporan bertambah' => 0],
    json_encode($hasil131));

// TC-132 alamat email yang ditempel saat jenis masih URL ditolak dengan petunjuk (Cek, Lapor, form indikator admin).
// Dulu bagian sebelum @ dibuang seperti pada kampus.ac.id@situs-palsu.top, sehingga penipu@gmail.com diperiksa dan
// disimpan sebagai URL gmail.com. Penyamaran dengan @ yang ditulis dengan https:// atau berjalur tetap diterima.
$pesanEmail = 'Ini terlihat seperti alamat email.';
$lap132 = $hitung('reports');
$ind132 = $hitung('indicators');
$r132 = $anon->post('lapor.php', bentuk_lapor(['ind_value' => ['hadiah.bb-uji-132@gmail.com']]));
$f132 = $admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => 'mailto:admin@bb-uji-132.example', 'verification_status' => 'phishing', 'note' => 'uji']);
$hasil132 = [
    'cek email di jenis URL' => ada($cek('url', 'penipu@gmail.com')['isi'], $pesanEmail),
    'cek defanged dengan titik akhir' => ada($cek('url', 'rektor@webmail-kampus[.]example.')['isi'], $pesanEmail),
    'lapor ditolak' => [ada($r132['isi'], 'Indikator 1: ' . $pesanEmail), $hitung('reports') - $lap132],
    'admin ditolak' => [ada($f132['isi'], $pesanEmail), $hitung('indicators') - $ind132],
    'cek jenis email' => $judul($cek('email', 'helpdesk@webmail-kampus.example')['isi']),
    'cek @ dengan https' => $judul($cek('url', 'https://sso.kampus.ac.id@portal-mahasiswa-update.example/verifikasi')['isi']),
    'cek @ dengan jalur' => $judul($cek('url', 'sso.kampus.ac.id@portal-mahasiswa-update.example/verifikasi')['isi']),
];
uji('TC-132', 'Email di jenis URL ditolak dengan petunjuk, penyamaran @ dengan https:// tetap diterima',
    $hasil132 === [
        'cek email di jenis URL' => true,
        'cek defanged dengan titik akhir' => true,
        'lapor ditolak' => [true, 0],
        'admin ditolak' => [true, 0],
        'cek jenis email' => 'Terverifikasi phishing',
        'cek @ dengan https' => 'Terverifikasi phishing',
        'cek @ dengan jalur' => 'Terverifikasi phishing',
    ],
    json_encode($hasil132));

// TC-133 domain layanan bersama diberi label "layanan bersama" di bedah alamat halaman Cek, bukan "pemilik situs".
// Dulu docs.google.com/forms/... menyorot google.com sebagai "pemilik situs", padahal isi formulirnya bisa dibuat siapa saja.
// Beranda menerima daftar yang sama lewat atribut data-layanan-bersama (perilaku JavaScript-nya diuji di peramban).
$label133 = fn(array $r): string => preg_match('#lp-seg key"><code>[^<]*</code><small>([^<]*)#', $r['isi'], $m) ? $m[1] : '';
$beranda133 = $anon->get('index.php')['isi'];
$hasil133 = [
    'google form' => $label133($cek('url', 'https://docs.google.com/forms/d/e/1FAIpQL/viewform')),
    'bit.ly' => $label133($cek('url', 'https://bit.ly/bb-uji-133')),
    'akun hosting' => $label133($cek('url', 'https://bb-uji-133.github.io/login')),
    'situs biasa' => $label133($cek('url', 'https://bb-uji-133.example/login')),
    'daftar untuk beranda' => ada($beranda133, 'data-layanan-bersama=') && ada($beranda133, '&quot;forms.gle&quot;'),
];
uji('TC-133', 'Domain layanan bersama diberi label layanan bersama, bukan pemilik situs',
    $hasil133 === [
        'google form' => 'domain: layanan bersama, siapa pun bisa membuat tautan',
        'bit.ly' => 'domain: layanan bersama, siapa pun bisa membuat tautan',
        'akun hosting' => 'domain: akun hosting, bebas didaftar',
        'situs biasa' => 'domain: pemilik situs',
        'daftar untuk beranda' => true,
    ],
    json_encode($hasil133));

// TC-134 kolom cari daftar laporan admin menerima kode tiket tanpa "-" atau dengan spasi, sama seperti Lacak (TC-128).
// Dulu LP8ZJUVN8K ditemukan di Lacak tetapi tidak di daftar laporan admin.
$t134 = (string) $satu('SELECT ticket_code FROM reports ORDER BY report_id LIMIT 1');
$polos134 = str_replace('-', '', $t134);
$cari134 = fn(string $q): int => substr_count($admin->get('admin/laporan.php?q=' . urlencode($q))['isi'], 'laporan_detail.php?id=');
$hasil134 = [
    'dengan -' => $cari134($t134),
    'tanpa -' => $cari134($polos134),
    'huruf kecil dan spasi' => $cari134(strtolower(substr($polos134, 0, 6) . ' ' . substr($polos134, 6))),
    'bukan kode tiket' => $cari134('LP-ZZZZ'),
];
uji('TC-134', 'Cari kode tiket di admin tanpa tanda - atau dengan spasi',
    $hasil134 === ['dengan -' => 1, 'tanpa -' => 1, 'huruf kecil dan spasi' => 1, 'bukan kode tiket' => 0],
    json_encode($hasil134) . " ($t134)");

// TC-135 email yang disalin bersama nama pengirim ("Nama" <alamat>, bentuk dari Outlook atau Thunderbird) dicocokkan
// dengan alamat di dalam <...>. Dulu ditolak "Format email tidak valid." Di Lapor, indikator yang sudah ada dipakai ulang,
// teks asli tetap tersimpan, dan nama tampilan terlihat di detail laporan admin.
$asli135 = '"Bagian Akademik" <HelpDesk@webmail-kampus.example>';
$ind135 = $hitung('indicators');
$r135 = $anon->post('lapor.php', bentuk_lapor(['ind_type' => ['email'], 'ind_value' => [$asli135]]));
$id135 = $idLaporan(tiket_di($r135['isi'])[0] ?? '');
$hasil135 = [
    'cek dengan nama' => $judul($cek('email', $asli135)['isi']),
    'cek dengan <>' => $judul($cek('email', '<helpdesk@webmail-kampus.example>')['isi']),
    'cek berkutip' => $judul($cek('email', '"helpdesk@webmail-kampus.example"')['isi']),
    'lapor: indikator lama dipakai' => $id135 > 0 && $hitung('indicators') === $ind135
        && $satu('SELECT i.value FROM report_indicators ri JOIN indicators i ON i.indicator_id = ri.indicator_id WHERE ri.report_id = ?', [$id135]) === 'helpdesk@webmail-kampus.example',
    'teks asli tersimpan' => $satu('SELECT raw_value FROM report_indicators WHERE report_id = ?', [$id135]) === $asli135,
    'nama tampil di admin' => $id135 > 0 && ada($admin->get("admin/laporan_detail.php?id=$id135")['isi'], 'Bagian Akademik'),
];
uji('TC-135', 'Email dengan nama pengirim atau tanda <> dicocokkan dengan alamatnya',
    $hasil135 === [
        'cek dengan nama' => 'Terverifikasi phishing',
        'cek dengan <>' => 'Terverifikasi phishing',
        'cek berkutip' => 'Terverifikasi phishing',
        'lapor: indikator lama dipakai' => true,
        'teks asli tersimpan' => true,
        'nama tampil di admin' => true,
    ],
    json_encode($hasil135));

// TC-136 pembungkus alamat (< >, tanda kutip) dibuang saat normalisasi. Dulu alamat phishing yang sudah terverifikasi
// dijawab "Belum ada data" jika ada " atau > di akhirnya, dan <https://...> ditolak.
$url136 = 'https://webmail-kampus.example/reset-password';
$hasil136 = [];
foreach ([$url136 . '"', $url136 . '>', '<' . $url136 . '>', "'" . $url136 . "'", '<hxxps://webmail-kampus[.]example/reset-password>.'] as $v136) {
    $hasil136[$v136] = $judul($cek('url', $v136)['isi']);
}
// Email bernama atau berkutip di jenis URL tetap ditolak seperti TC-132, bukan dibaca sebagai URL gmail.com
$email136 = [];
foreach (['"Bagian Akademik" <penipu@gmail.com>', '<penipu@gmail.com>', '"penipu@gmail.com"'] as $v136) {
    $email136[$v136] = ada($cek('url', $v136)['isi'], $pesanEmail);
}
uji('TC-136', 'Tanda kutip dan < > di sekitar URL dibuang, alamat phishing tetap dikenali',
    array_unique(array_values($hasil136)) === ['Terverifikasi phishing'] && array_unique(array_values($email136)) === [true],
    json_encode($hasil136 + $email136));

// TC-137 bentuk defanged lain di URL: (.), {.}, [dot], (dot), [://], dan [:]//. Dulu hanya [.] dan hxxp,
// padahal Email sudah menerima [dot] dan (dot).
$hasil137 = [];
foreach (['webmail-kampus[dot]example/reset-password', 'hxxps[://]webmail-kampus(.)example/reset-password',
    'hxxp[:]//webmail-kampus{.}example/reset-password', 'webmail-kampus(DOT)example/reset-password'] as $v137) {
    $hasil137[$v137] = $judul($cek('url', $v137)['isi']);
}
uji('TC-137', 'Bentuk defanged (.), {.}, [dot], (dot), [://], dan [:] dikenali di URL',
    array_unique(array_values($hasil137)) === ['Terverifikasi phishing'], json_encode($hasil137));

// TC-138 indikator "Belum" yang tertinggal setelah laporannya dihapus. Dulu Cek tetap menulis "sedang diperiksa unit TI"
// walau laporannya 0, dan pesan hapus tidak menyebutnya. Kini Cek menulis "belum diputuskan" dan pesan hapus memberi tahu admin.
$url138 = 'bb-uji-138.example/hadiah';
$r138 = $anon->post('lapor.php', bentuk_lapor(['ind_value' => [$url138]]));
$id138 = $idLaporan(tiket_di($r138['isi'])[0] ?? '');
$sebelum138 = teks($cek('url', $url138)['isi']);
$h138 = $id138 > 0 ? $admin->post("admin/laporan_detail.php?id=$id138", ['action' => 'delete', 'konfirmasi' => '1']) : ['isi' => ''];
$sesudah138 = teks($cek('url', $url138)['isi']);
$hasil138 = [
    'sebelum hapus' => ada($sebelum138, 'Sudah dilaporkan (1 laporan) dan sedang diperiksa unit TI.'),
    'pesan hapus' => ada(teks($h138['isi']), '1 indikator berstatus Belum kini tidak punya laporan'),
    'sesudah hapus' => [$judul($cek('url', $url138)['isi']), ada($sesudah138, 'Sudah tercatat, tetapi belum diputuskan unit TI.'), ada($sesudah138, 'sedang diperiksa')],
    'indikator lama tidak disebut' => !ada(teks($admin->post('admin/laporan_detail.php?id=' . $id135, ['action' => 'delete', 'konfirmasi' => '1'])['isi']), 'tidak punya laporan'),
];
uji('TC-138', 'Indikator Belum tanpa laporan: Cek menulis belum diputuskan, pesan hapus memberi tahu admin',
    $hasil138 === [
        'sebelum hapus' => true,
        'pesan hapus' => true,
        'sesudah hapus' => ['Tercatat, masih ditinjau', true, false],
        'indikator lama tidak disebut' => true,
    ],
    json_encode($hasil138));

// TC-140 isian yang tidak kosong tetapi hasil normalisasinya kosong (hanya "https://", tanda kutip, atau teks tanpa angka
// di kolom nomor) dijawab dengan pesan format per jenis. Dulu dijawab "Nilai indikator wajib diisi.", padahal kolomnya terisi.
// Kolom yang benar-benar kosong tetap "wajib diisi" (juga TC-124 untuk form indikator admin).
$pesan140 = function (string $html): string {
    return preg_match('#id="galat_value">([^<]*)<#', $html, $m) ? html_entity_decode($m[1], ENT_QUOTES) : '';
};
$lap140 = $hitung('reports');
$r140 = $anon->post('lapor.php', bentuk_lapor(['ind_value' => ['https://']]));
$f140 = $admin->post('admin/indikator_form.php', ['type' => 'phone', 'value' => 'WA', 'verification_status' => 'belum', 'note' => '']);
$hasil140 = [
    'cek https://' => $pesan140($cek('url', 'https://')['isi']),
    'cek tanda kutip' => $pesan140($cek('url', '"')['isi']),
    'cek mailto:' => $pesan140($cek('email', 'mailto:')['isi']),
    'cek WA' => $pesan140($cek('phone', 'WA')['isi']),
    'cek kosong' => $pesan140($cek('url', '   ')['isi']),
    'lapor https://' => [ada($r140['isi'], 'Indikator 1: Format URL tidak dikenali.'), $hitung('reports') - $lap140],
    'admin WA' => ada($f140['isi'], 'Nomor telepon tidak valid.'),
];
uji('TC-140', 'Isian yang hanya berisi awalan diberi pesan format, bukan wajib diisi',
    $hasil140 === [
        'cek https://' => 'Format URL tidak dikenali. Contoh: https://contoh.example/login',
        'cek tanda kutip' => 'Format URL tidak dikenali. Contoh: https://contoh.example/login',
        'cek mailto:' => 'Format email tidak valid.',
        'cek WA' => 'Nomor telepon tidak valid. Contoh: 0812-3456-7890, atau nomor luar negeri dengan tanda + seperti +1 202 555 0143',
        'cek kosong' => 'Nilai indikator wajib diisi.',
        'lapor https://' => [true, 0],
        'admin WA' => true,
    ],
    json_encode($hasil140));

// TC-141 nomor telepon yang ditempel saat jenis URL (pilihan bawaan) dipilih diberi petunjuk memilih jenis Nomor.
// Dulu dijawab "Format URL tidak dikenali", tanpa petunjuk mengganti jenis. Alamat IP (ada titik) tetap dibaca sebagai URL,
// dan angka yang terlalu pendek tetap mendapat pesan format URL.
$pesanNomor = 'Ini terlihat seperti nomor telepon. Jika ini nomor, pilih jenis Nomor.';
$lap141 = $hitung('reports');
$r141 = $anon->post('lapor.php', bentuk_lapor(['ind_value' => ['0812-3456-7890']]));
$f141 = $admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => '+62 812 3456 7890', 'verification_status' => 'belum', 'note' => '']);
$hasil141 = [
    'cek 0812-' => $pesan140($cek('url', '0812-3456-7890')['isi']),
    'cek +62 dengan titik di akhir' => $pesan140($cek('url', '+62 812 3456 7890.')['isi']),
    'cek (021) 555-0143' => $pesan140($cek('url', '(021) 555-0143')['isi']),
    'cek 12345' => $pesan140($cek('url', '12345')['isi']),
    'cek IP' => $judul($cek('url', '192.168.1.1')['isi']),
    'cek jenis Nomor' => $judul($cek('phone', '0812-3456-7890')['isi']),
    'lapor' => [ada($r141['isi'], 'Indikator 1: ' . $pesanNomor), $hitung('reports') - $lap141],
    'admin' => ada($f141['isi'], $pesanNomor),
];
uji('TC-141', 'Nomor telepon di jenis URL diberi petunjuk memilih jenis Nomor',
    $hasil141 === [
        'cek 0812-' => $pesanNomor,
        'cek +62 dengan titik di akhir' => $pesanNomor,
        'cek (021) 555-0143' => $pesanNomor,
        'cek 12345' => 'Format URL tidak dikenali. Contoh: https://contoh.example/login',
        'cek IP' => 'Belum ada data',
        'cek jenis Nomor' => 'Belum ada data',
        'lapor' => [true, 0],
        'admin' => true,
    ],
    json_encode($hasil141));

// TC-142 alamat IP di bedah alamat halaman Cek diberi label "alamat IP: tanpa nama domain", bukan "domain: pemilik situs".
$ip142 = $cek('url', 'https://10.0.0.5:8080/login')['isi'];
$hasil142 = [
    'label IP' => ada($ip142, '<code>10[.]0[.]0[.]5</code><small>alamat IP: tanpa nama domain</small>'),
    'bukan pemilik situs' => !ada($ip142, 'domain: pemilik situs'),
    'situs biasa' => ada($cek('url', 'https://login.bb-uji-142.example/a')['isi'], '<code>bb-uji-142[.]example</code><small>domain: pemilik situs</small>'),
];
uji('TC-142', 'Alamat IP diberi label alamat IP, bukan pemilik situs',
    $hasil142 === ['label IP' => true, 'bukan pemilik situs' => true, 'situs biasa' => true], json_encode($hasil142));

// TC-143 isian indikator yang sama di satu form (0812-... dan +62 812-...) digabung; halaman tiket menyebutnya, sehingga
// pelapor tahu kenapa Lacak menampilkan lebih sedikit indikator. Laporan tanpa isian kembar tidak diberi keterangan.
$r143 = $anon->post('lapor.php', bentuk_lapor([
    'ind_type' => ['phone', 'phone', 'url'],
    'ind_value' => ['0812-0000-1431', '+62 812 0000 1431', 'bb-uji-143.example/a'],
]));
$id143 = ($t = tiket_di($r143['isi'])[0] ?? '') ? $idLaporan($t) : 0;
$r143b = $anon->post('lapor.php', bentuk_lapor(['ind_value' => ['bb-uji-143.example/b']]));
$hasil143 = [
    'halaman tiket' => str_contains($r143['url'], 'terkirim.php'),
    'keterangan' => ada(teks($r143['isi']), '1 isian indikator sama dengan isian lain') && ada(teks($r143['isi']), 'Tersimpan 2 indikator.'),
    'tersimpan' => (int) $satu('SELECT COUNT(*) FROM report_indicators WHERE report_id = ?', [$id143]),
    'tanpa kembar' => str_contains($r143b['url'], 'terkirim.php') && !ada($r143b['isi'], 'isian indikator sama'),
];
uji('TC-143', 'Isian indikator kembar disebut di halaman kode tiket',
    $hasil143 === ['halaman tiket' => true, 'keterangan' => true, 'tersimpan' => 2, 'tanpa kembar' => true], json_encode($hasil143));

// TC-144 tautan chat WhatsApp (wa.me/628..., api.whatsapp.com/send?phone=628...) juga mencocokkan nomor tujuannya.
// Data awal: 6281200001111 phishing, 6285800009999 Belum (1 laporan). Dulu hasilnya hanya "Belum ada data" untuk tautannya.
// teks() mengganti tag dengan spasi, jadi spasi sebelum koma dan titik dibuang agar kalimatnya bisa dicocokkan utuh.
$wa144 = fn(string $url) => preg_replace('/\s+([,.])/', '$1', teks($cek('url', $url)['isi']));
$hasil144 = [
    'wa.me phishing' => ada($wa144('https://wa.me/6281200001111'), 'chat WhatsApp ke nomor 6281200001111, yang sudah terverifikasi phishing'),
    'api.whatsapp.com' => ada($wa144('https://api.whatsapp.com/send?phone=6281200001111&text=halo'), 'nomor 6281200001111, yang sudah terverifikasi phishing'),
    'wa.me Belum' => ada($wa144('wa.me/6285800009999?text=halo'), 'nomor 6285800009999, yang sudah tercatat dan belum diputuskan unit TI (1 laporan)'),
    'nomor belum tercatat' => !ada($wa144('https://wa.me/6281299999999'), 'chat WhatsApp ke nomor'),
    'bukan tautan WA' => !ada($wa144('https://contoh-lain.example/6281200001111'), 'chat WhatsApp ke nomor'),
];
uji('TC-144', 'Tautan wa.me juga mencocokkan nomor WhatsApp tujuannya',
    $hasil144 === ['wa.me phishing' => true, 'api.whatsapp.com' => true, 'wa.me Belum' => true, 'nomor belum tercatat' => true, 'bukan tautan WA' => true],
    json_encode($hasil144));

// TC-146 nomor yang ditulis bersama keterangan berhuruf ditolak dengan petunjuk. Dulu semua karakter selain angka dibuang,
// sehingga "0812-3456-7890 (WA 2)" tersimpan 62812345678902 (angka 2 dari keterangan ikut masuk).
// Karakter tak terlihat dari salinan WhatsApp (penanda arah teks U+202A dan U+202C) tetap diterima.
// Data awal: 6281200001111 phishing.
$pesan146 = 'Tulis nomornya saja, tanpa keterangan berhuruf. Contoh: 0812-3456-7890';
$lap146 = $hitung('reports');
$r146 = $anon->post('lapor.php', bentuk_lapor(['ind_type' => ['phone'], 'ind_value' => ['0812-3456-7890 (WA 2)']]));
$f146 = $admin->post('admin/indikator_form.php', ['type' => 'phone', 'value' => '0812-1460-0000 a.n. Budi 2', 'verification_status' => 'belum', 'note' => '']);
$hasil146 = [
    'cek keterangan di belakang' => $pesan140($cek('phone', '0812-0000-1111 (WA 2)')['isi']),
    'cek keterangan di depan' => $pesan140($cek('phone', 'WA: 0812-0000-1111')['isi']),
    'cek salinan WhatsApp' => $judul($cek('phone', "\u{202A}+62 812-0000-1111\u{202C}")['isi']),
    'lapor' => [ada($r146['isi'], 'Indikator 1: ' . $pesan146), $hitung('reports') - $lap146],
    'admin' => ada($f146['isi'], $pesan146),
];
uji('TC-146', 'Nomor dengan keterangan berhuruf ditolak dengan petunjuk',
    $hasil146 === [
        'cek keterangan di belakang' => $pesan146,
        'cek keterangan di depan' => $pesan146,
        'cek salinan WhatsApp' => 'Terverifikasi phishing',
        'lapor' => [true, 0],
        'admin' => true,
    ],
    json_encode($hasil146));

// TC-147 email menerima penyamaran [@], (.), dan {.}, sama dengan bentuk defanged URL (TC-137).
// Dulu admin.sso[@]kampus-verify[.]example ditolak "Format email tidak valid", padahal alamatnya terverifikasi phishing.
$r147 = $anon->post('lapor.php', bentuk_lapor(['ind_type' => ['email'], 'ind_value' => ['bb-uji[@]uji-147(.)example']]));
$id147 = ($t = tiket_di($r147['isi'])[0] ?? '') ? $idLaporan($t) : 0;
$hasil147 = [
    'cek [@]' => $judul($cek('email', 'admin.sso[@]kampus-verify[.]example')['isi']),
    'cek (.)' => $judul($cek('email', 'admin.sso@kampus-verify(.)example')['isi']),
    'cek [@] berspasi dan {.}' => $judul($cek('email', 'admin.sso [@] kampus-verify{.}example')['isi']),
    'jenis URL tetap ditolak' => $pesan140($cek('url', 'admin.sso[@]kampus-verify[.]example')['isi']),
    'lapor tersimpan' => (string) $satu('SELECT i.value FROM report_indicators ri JOIN indicators i ON i.indicator_id = ri.indicator_id WHERE ri.report_id = ?', [$id147]),
];
uji('TC-147', 'Email menerima penyamaran [@], (.), dan {.}',
    $hasil147 === [
        'cek [@]' => 'Terverifikasi phishing',
        'cek (.)' => 'Terverifikasi phishing',
        'cek [@] berspasi dan {.}' => 'Terverifikasi phishing',
        'jenis URL tetap ditolak' => 'Ini terlihat seperti alamat email. Jika ini email, pilih jenis Email. Jika ini tautan, tulis lengkap dengan https://.',
        'lapor tersimpan' => 'bb-uji@uji-147.example',
    ],
    json_encode($hasil147));

// TC-148 form Tambah indikator admin: contoh isian dan teks bantuan per jenis (dulu selalu contoh URL).
// Skrip memeriksa markup dan tampilan awal; pergantian saat jenis diubah (app.js) diuji di peramban.
$f148 = $admin->get('admin/indikator_form.php')['isi'];
$f148b = $admin->post('admin/indikator_form.php', ['type' => 'phone', 'value' => 'abc', 'verification_status' => 'belum', 'note' => ''])['isi'];
$hasil148 = [
    'select bertanda' => (bool) preg_match('#<select[^>]*id="type"[^>]*data-cek-petunjuk#', $f148),
    'contoh per jenis' => ada($f148, 'data-placeholder="0812-3456-7890"') && ada($f148, 'data-placeholder="penipu@contoh.example"'),
    'awal URL' => ada($f148, 'placeholder="https://contoh.example/login"') && ada($f148, 'id="cekHint">Nilai otomatis dinormalisasi: http/https'),
    'galat jenis Nomor' => ada($f148b, 'placeholder="0812-3456-7890"') && ada($f148b, 'id="cekHint">Nilai otomatis dinormalisasi: 0812-'),
    'mode edit tanpa petunjuk' => !preg_match('#<select[^>]*data-cek-petunjuk#', $admin->get('admin/indikator_form.php?id=1')['isi']),
];
uji('TC-148', 'Form Tambah indikator: contoh isian dan bantuan mengikuti jenis',
    $hasil148 === ['select bertanda' => true, 'contoh per jenis' => true, 'awal URL' => true, 'galat jenis Nomor' => true, 'mode edit tanpa petunjuk' => true],
    json_encode($hasil148));

// TC-149 filter tanggal terbalik di daftar laporan ditukar dengan keterangan (dulu hasilnya selalu kosong tanpa penjelasan).
$ringkas149 = fn(string $html) => preg_match('#Laporan [^<]*terbaru di atas#', $html, $m) ? $m[0] : '';
$normal149 = $admin->get('admin/laporan.php?from=2026-11-01&to=2026-11-30')['isi'];
$balik149 = $admin->get('admin/laporan.php?from=2026-11-30&to=2026-11-01')['isi'];
$hasil149 = [
    'keterangan' => ada($balik149, 'jadi keduanya ditukar.'),
    'hasil sama' => $ringkas149($balik149) !== '' && $ringkas149($balik149) === $ringkas149($normal149),
    'isian ditukar' => ada($balik149, 'id="from" name="from" value="2026-11-01"') && ada($balik149, 'id="to" name="to" value="2026-11-30"'),
    'rentang benar tanpa keterangan' => !ada($normal149, 'keduanya ditukar'),
];
uji('TC-149', 'Filter tanggal terbalik di daftar laporan ditukar dengan keterangan',
    $hasil149 === ['keterangan' => true, 'hasil sama' => true, 'isian ditukar' => true, 'rentang benar tanpa keterangan' => true],
    json_encode($hasil149));

// TC-150 form Edit kategori dan kanal "Lainnya" memberi peringatan (dulu larangan mengganti namanya hanya di dokumen).
$idKatLain = (int) $satu('SELECT category_id FROM categories WHERE name = ?', ['Lainnya']);
$idKanLain = (int) $satu('SELECT channel_id FROM channels WHERE name = ?', ['Lainnya']);
$idKanLainBukan = (int) $satu('SELECT channel_id FROM channels WHERE name <> ? ORDER BY channel_id LIMIT 1', ['Lainnya']);
$hasil150 = [
    'kategori Lainnya' => ada(teks($admin->get("admin/kategori_form.php?id=$idKatLain")['isi']), 'Ini kategori "Lainnya". Aplikasi mengenalinya dari namanya'),
    'kanal Lainnya' => ada(teks($admin->get("admin/kanal_form.php?id=$idKanLain")['isi']), 'Ini kanal "Lainnya". Aplikasi mengenalinya dari namanya'),
    'kanal lain' => !ada($admin->get("admin/kanal_form.php?id=$idKanLainBukan")['isi'], 'Aplikasi mengenalinya dari namanya'),
    'form Tambah' => !ada($admin->get('admin/kategori_form.php')['isi'], 'Aplikasi mengenalinya dari namanya'),
];
uji('TC-150', 'Form Edit kategori dan kanal Lainnya memberi peringatan',
    $hasil150 === ['kategori Lainnya' => true, 'kanal Lainnya' => true, 'kanal lain' => true, 'form Tambah' => true],
    json_encode($hasil150));

// TC-151 arah sebaliknya dari TC-144: Cek jenis Nomor juga mencocokkan tautan WhatsApp yang tercatat sebagai URL.
// Dulu nomor dari tautan wa.me yang sudah terverifikasi phishing dijawab "Belum ada data" saat dicek sebagai Nomor.
// Tautan Bukan phishing tidak disebut. Nomor yang hanya awalannya sama (lebih pendek) tidak ikut cocok.
foreach ([['https://wa.me/6281299990151', 'phishing'], ['https://api.whatsapp.com/send?phone=6281299990152&text=halo', 'belum'],
          ['https://wa.me/6281299990153', 'bukan_phishing']] as [$u151, $s151]) {
    $admin->post('admin/indikator_form.php', ['type' => 'url', 'value' => $u151, 'verification_status' => $s151, 'note' => '']);
}
$wa151 = fn(string $nomor) => teks($cek('phone', $nomor)['isi']);
$hasil151 = [
    'phishing' => [$judul($cek('phone', '0812-9999-0151')['isi']), ada($wa151('0812-9999-0151'), 'Waspada: 1 tautan WhatsApp ke nomor ini sudah terverifikasi phishing')],
    'api.whatsapp.com Belum' => ada($wa151('+62 812 9999 0152'), '1 tautan WhatsApp ke nomor ini sudah tercatat dan belum diputuskan unit TI'),
    'Bukan phishing' => !ada($wa151('0812-9999-0153'), 'tautan WhatsApp ke nomor ini'),
    'awalan sama' => !ada($wa151('0812-9999-015'), 'tautan WhatsApp ke nomor ini'),
];
uji('TC-151', 'Cek Nomor juga mencocokkan tautan WhatsApp yang tercatat',
    $hasil151 === ['phishing' => ['Belum ada data', true], 'api.whatsapp.com Belum' => true, 'Bukan phishing' => true, 'awalan sama' => true],
    json_encode($hasil151));

// TC-152 form Lapor mengingatkan agar kronologi tidak berisi kata sandi, OTP, atau nomor identitas (kronologi tampil lagi
// di Lacak bagi pemegang kode tiket). Dulu Kronologi satu-satunya kolom wajib tanpa teks bantuan. Teks tetap ada setelah galat.
$pesan152 = 'Minimal 10 karakter. Jangan tulis kata sandi, kode OTP, atau nomor identitas: kronologi bisa dibaca lagi oleh siapa pun yang memegang kode tiket.';
$hasil152 = [
    'form kosong' => ada($anon->get('lapor.php')['isi'], $pesan152),
    'setelah galat' => ada($anon->post('lapor.php', bentuk_lapor(['chronology' => 'pendek']))['isi'], $pesan152),
];
uji('TC-152', 'Form Lapor mengingatkan isi kronologi',
    $hasil152 === ['form kosong' => true, 'setelah galat' => true], json_encode($hasil152));

// TC-153 daftar Laporan dan Indikator mengingat filter terakhir. Dulu "Kembali ke daftar laporan" dan arahan setelah
// Simpan indikator selalu membuka daftar tanpa filter, sehingga filter Baru atau Belum harus dipilih ulang setiap kali.
// Indikator Belum disimpan tanpa perubahan (status dan catatan sama), jadi datanya tidak berubah.
$ind153 = $pdo->query("SELECT indicator_id, note FROM indicators WHERE verification_status = 'belum' ORDER BY indicator_id LIMIT 1")->fetch();
$admin->get('admin/indikator.php?vs=belum');
$form153 = $admin->get('admin/indikator_form.php?id=' . $ind153['indicator_id'])['isi'];
$simpan153 = $admin->post('admin/indikator_form.php?id=' . $ind153['indicator_id'], ['verification_status' => 'belum', 'note' => (string) $ind153['note']]);
$idLaporanBaru153 = (int) $satu("SELECT report_id FROM v_report_status WHERE status = 'baru' ORDER BY report_id LIMIT 1");
$admin->get('admin/laporan.php?q=a%22b&status=baru');
$detail153 = $admin->get('admin/laporan_detail.php?id=' . $idLaporanBaru153)['isi'];
$admin->get('admin/laporan.php');
$detailReset153 = $admin->get('admin/laporan_detail.php?id=' . $idLaporanBaru153)['isi'];
$hasil153 = [
    'kembali indikator' => ada($form153, 'href="../admin/indikator.php?vs=belum" class="text-decoration-none">Kembali ke daftar indikator'),
    'setelah simpan' => str_ends_with($simpan153['url'], 'admin/indikator.php?vs=belum') && ada($simpan153['isi'], 'Indikator berhasil diperbarui.'),
    'kembali laporan' => ada($detail153, 'href="../admin/laporan.php?q=a%22b&amp;status=baru" class="text-decoration-none">Kembali ke daftar laporan'),
    'setelah reset' => ada($detailReset153, 'href="../admin/laporan.php" class="text-decoration-none">Kembali ke daftar laporan'),
];
uji('TC-153', 'Daftar Laporan dan Indikator mengingat filter terakhir',
    $hasil153 === ['kembali indikator' => true, 'setelah simpan' => true, 'kembali laporan' => true, 'setelah reset' => true],
    json_encode($hasil153));

// TC-154 sampai TC-157 berasal dari uji perilaku pengguna sembarangan (04 bagian 9).
// TC-154 nama kategori dan kanal dirapikan sebelum disimpan. Dulu "Pencurian  akun" (dua spasi) tersimpan sebagai kategori
// kedua yang tampil sama persis di layar, karena peramban menampilkan spasi beruntun sebagai satu spasi.
$tambah154 = $admin->post('admin/kategori_form.php', ['name' => "  BB\u{200B}  Kategori\u{00A0} 154 ", 'description' => '']);
$hasil154 = [
    'tersimpan rapi' => $satu('SELECT name FROM categories WHERE name LIKE ?', ['BB%154']),
    'kembar NBSP' => ada($admin->post('admin/kategori_form.php', ['name' => "BB Kategori\u{00A0}154", 'description' => ''])['isi'], 'Nama kategori sudah ada.'),
    'kanal kembar spasi ganda' => ada($admin->post('admin/kanal_form.php', ['name' => 'Media  sosial'])['isi'], 'Nama kanal sudah ada.'),
    'jumlah kanal Media sosial' => (int) $satu('SELECT COUNT(*) FROM channels WHERE name LIKE ?', ['Media%sosial']),
];
uji('TC-154', 'Nama kategori dan kanal dirapikan sebelum disimpan',
    ada(teks($tambah154['isi']), 'Kategori "BB Kategori 154" berhasil ditambahkan.')
    && $hasil154 === ['tersimpan rapi' => 'BB Kategori 154', 'kembar NBSP' => true, 'kanal kembar spasi ganda' => true, 'jumlah kanal Media sosial' => 1],
    json_encode($hasil154));

// TC-155 nama kategori dan kanal "Lainnya" tidak bisa diganti. Dulu hanya diperingatkan (TC-150), dan nama "lainnya"
// (huruf kecil) membuat perlakuannya setengah-setengah: tetap paling bawah di daftar, tetapi peringatannya hilang.
// Deskripsi "Lainnya" disimpan ulang dengan isi yang sama, jadi datanya tidak berubah.
$deskLain155 = (string) $satu('SELECT description FROM categories WHERE category_id = ?', [$idKatLain]);
$hasil155 = [
    'kategori ditolak' => ada(teks($admin->post("admin/kategori_form.php?id=$idKatLain", ['name' => 'Lain-lain', 'description' => $deskLain155])['isi']), 'Nama "Lainnya" tidak bisa diganti.'),
    'kanal ditolak' => ada(teks($admin->post("admin/kanal_form.php?id=$idKanLain", ['name' => 'Lain-lain'])['isi']), 'Nama "Lainnya" tidak bisa diganti.'),
    'huruf kecil dibakukan' => ada(teks($admin->post("admin/kategori_form.php?id=$idKatLain", ['name' => 'lainnya', 'description' => $deskLain155])['isi']), 'Kategori "Lainnya" berhasil diperbarui.'),
    'nama di database' => [$satu('SELECT name FROM categories WHERE category_id = ?', [$idKatLain]), $satu('SELECT name FROM channels WHERE channel_id = ?', [$idKanLain])],
    'kolom terkunci' => (bool) preg_match('/id="name"[^>]*readonly/', $admin->get("admin/kategori_form.php?id=$idKatLain")['isi']),
    'kanal lain tidak terkunci' => !ada($admin->get("admin/kanal_form.php?id=$idKanLainBukan")['isi'], 'readonly'),
];
uji('TC-155', 'Nama kategori dan kanal Lainnya tidak bisa diganti',
    $hasil155 === ['kategori ditolak' => true, 'kanal ditolak' => true, 'huruf kecil dibakukan' => true, 'nama di database' => ['Lainnya', 'Lainnya'],
        'kolom terkunci' => true, 'kanal lain tidak terkunci' => true],
    json_encode($hasil155));

// TC-156 kronologi yang hanya berisi karakter tak terlihat (zero-width space) atau spasi NBSP ditolak, sama seperti
// kronologi berisi spasi saja. Dulu 12 zero-width space lolos dari batas minimal 10 karakter.
$jumlah156 = $hitung('reports');
$hasil156 = [
    'zero-width space' => ada($anon->post('lapor.php', bentuk_lapor(['chronology' => str_repeat("\u{200B}", 12)]))['isi'], 'Kronologi wajib diisi (minimal 10 karakter).'),
    'NBSP' => ada($anon->post('lapor.php', bentuk_lapor(['chronology' => str_repeat("\u{00A0}", 12)]))['isi'], 'Kronologi wajib diisi (minimal 10 karakter).'),
    'tidak tersimpan' => $hitung('reports') === $jumlah156,
];
uji('TC-156', 'Kronologi berisi karakter tak terlihat saja ditolak',
    $hasil156 === ['zero-width space' => true, 'NBSP' => true, 'tidak tersimpan' => true], json_encode($hasil156));

// TC-157 laporan yang sama tidak tersimpan dua kali dari browser yang sama. Dulu Back setelah terkirim lalu Kirim lagi
// membuat laporan kembar. Kiriman ulang diarahkan ke kode tiket laporan pertama; isi berbeda, atau browser lain, tetap diterima.
$pelapor157 = new Klien($BASE);
$isi157 = bentuk_lapor(['chronology' => 'Uji TC-157: kirim, tekan Back, lalu kirim lagi.', 'ind_value' => ['bb-uji-157.example/a']]);
$jumlah157 = fn() => (int) $satu('SELECT COUNT(*) FROM reports WHERE chronology LIKE ?', ['Uji TC-157:%']);
$kirim157 = $pelapor157->post('lapor.php', $isi157);
$ulang157 = $pelapor157->post('lapor.php', $isi157);
$hasil157 = [
    'pertama' => str_ends_with($kirim157['url'], 'terkirim.php') && count(tiket_di($kirim157['isi'])) === 1,
    'ulang ke tiket yang sama' => str_ends_with($ulang157['url'], 'terkirim.php') && tiket_di($ulang157['isi']) === tiket_di($kirim157['isi'])
        && ada(teks($ulang157['isi']), 'Laporan dengan isi yang sama sudah terkirim dari browser ini, jadi tidak dikirim dua kali.'),
    'tersimpan sekali' => $jumlah157(),
];
$pelapor157->post('lapor.php', ['chronology' => 'Uji TC-157: kirim, tekan Back, ubah sedikit, lalu kirim lagi.'] + $isi157);
$hasil157['isi berbeda'] = $jumlah157();
(new Klien($BASE))->post('lapor.php', $isi157);
$hasil157['browser lain'] = $jumlah157();
uji('TC-157', 'Laporan yang sama tidak tersimpan dua kali dari browser yang sama',
    $hasil157 === ['pertama' => true, 'ulang ke tiket yang sama' => true, 'tersimpan sekali' => 1, 'isi berbeda' => 2, 'browser lain' => 3],
    json_encode($hasil157));

// TC-158 sampai TC-160 berasal dari uji keamanan terarah (04 bagian 9).
// TC-158 XSS tersimpan: skrip yang dikirim pengunjung lewat Lapor dan catatan admin tidak dijalankan di halaman mana pun.
// TC-26 hanya menguji nilai yang langsung ditampilkan lagi di Cek; di sini isian disimpan dulu, lalu dibuka di halaman lain.
// Penanda berbeda per tempat masuk, dan bentuk ter-escape-nya harus ada (bukti isian sampai ke halaman, bukan dibuang).
$xss158 = fn(string $id) => "\"'><svg onload=alert('$id')><script>alert('$id')</script>";
$pelapor158 = new Klien($BASE);
$kirim158 = $pelapor158->post('lapor.php', bentuk_lapor([
    'chronology' => 'Uji TC-158 XSS tersimpan ' . $xss158('x158kron'), 'name' => $xss158('x158nama'),
    'ind_value' => ["https://bb-uji-158.example/a?q=\"><svg/onload=alert('x158raw')>"],
]));
$tiket158 = tiket_di($kirim158['isi'])[0] ?? '';
$id158 = $idLaporan($tiket158);
$admin->post("admin/laporan_detail.php?id=$id158", ['action' => 'status', 'status' => 'ditinjau', 'note' => $xss158('x158catatan')]);
$admin->post('admin/kategori_form.php', ['name' => 'BB Kategori 158', 'description' => $xss158('x158desk') . '" onmouseover="alert(\'x158atr\')']);
$mentah158 = fn(string $h): bool => (bool) preg_match("/<svg[^>]*onload=alert\('x158|<script>alert\('x158|\" onmouseover=\"alert\('x158/", $h);
$halaman158 = [
    'Lacak' => $pelapor158->post('lacak.php', ['ticket' => $tiket158])['isi'],
    'detail admin' => $admin->get("admin/laporan_detail.php?id=$id158")['isi'],
    'daftar admin' => $admin->get('admin/laporan.php?q=' . rawurlencode('Uji TC-158'))['isi'],
    'form Lapor' => $anon->get('lapor.php')['isi'],
];
$hasil158 = [
    'tersimpan' => $id158 > 0,
    'tidak dijalankan' => array_map(fn($h) => !$mentah158($h), $halaman158),
    'tampil ter-escape' => [
        ada($halaman158['Lacak'], '&lt;svg onload=alert(&#039;x158kron&#039;)') && ada($halaman158['Lacak'], 'x158catatan'),
        ada($halaman158['detail admin'], 'x158nama') && ada($halaman158['detail admin'], 'x158raw'),
        ada($halaman158['form Lapor'], '&quot; onmouseover=&quot;alert(&#039;x158atr&#039;)'),
    ],
];
uji('TC-158', 'Skrip yang disimpan lewat Lapor dan admin tidak dijalankan',
    $hasil158 === ['tersimpan' => true, 'tidak dijalankan' => ['Lacak' => true, 'detail admin' => true, 'daftar admin' => true, 'form Lapor' => true],
        'tampil ter-escape' => [true, true, true]],
    json_encode($hasil158));

// TC-159 POST dari alamat lain ditolak (CSRF). Dulu perlindungannya hanya cookie SameSite=Lax: halaman di alamat lain
// pada domain yang sama (di uji peramban: 127.0.0.1:8099) bisa menghapus laporan lewat browser admin, dan situs lain bisa
// memaksa admin logout karena kirimannya membuat session baru yang menimpa cookie admin. Skrip ini meniru header Origin
// yang dikirim peramban. Kiriman ditolak sebelum session dibuka, jadi session admin tetap utuh.
$id159 = (int) $satu('SELECT MIN(report_id) FROM reports');
$jumlah159 = $hitung('reports');
$asing159 = $admin->post("admin/laporan_detail.php?id=$id159", ['action' => 'delete', 'konfirmasi' => '1'], ['Origin: http://127.0.0.1:8099']);
$hasil159 = [
    'alamat lain ditolak' => [$asing159['kode'], ada($asing159['isi'], 'Formulir ini dikirim dari situs lain, jadi tidak diproses.')],
    'tanpa cookie baru' => !preg_match('/^Set-Cookie:/mi', $asing159['header']),
    'situs lain ditolak' => $admin->post('admin/logout.php', [], ['Origin: http://situs-lain.example'])['kode'],
    'Origin null ditolak' => $admin->post('cek.php', ['type' => 'url', 'value' => 'a.example'], ['Origin: null'])['kode'],
    'laporan tetap ada' => $hitung('reports') === $jumlah159,
    'admin tetap masuk' => str_ends_with($admin->get('admin/laporan.php')['url'], 'admin/laporan.php'),
    'alamat sendiri diterima' => $admin->post('cek.php', ['type' => 'url', 'value' => 'a.example'], ['Origin: ' . rtrim(preg_replace('#^(https?://[^/]+).*#', '$1', $BASE), '/')])['kode'],
];
uji('TC-159', 'POST dari alamat lain ditolak tanpa mengganggu session admin',
    $hasil159 === ['alamat lain ditolak' => [403, true], 'tanpa cookie baru' => true, 'situs lain ditolak' => 403, 'Origin null ditolak' => 403,
        'laporan tetap ada' => true, 'admin tetap masuk' => true, 'alamat sendiri diterima' => 200],
    json_encode($hasil159));

// TC-160 halaman tidak boleh dimuat di dalam iframe (clickjacking). Dulu tidak ada header, dan di uji peramban dashboard
// admin tampil dalam keadaan login di dalam iframe halaman lain di domain yang sama.
$hasil160 = [];
foreach (['index.php' => $anon, 'lapor.php' => $anon, 'admin/login.php' => new Klien($BASE), 'admin/index.php' => $admin] as $hal160 => $klien160) {
    $h160 = $klien160->get($hal160)['header'];
    $hasil160[$hal160] = (bool) preg_match('/^X-Frame-Options: DENY\r?$/mi', $h160) && (bool) preg_match("/^Content-Security-Policy: frame-ancestors 'none'\r?$/mi", $h160);
}
uji('TC-160', 'Halaman mengirim header anti-iframe',
    $hasil160 === ['index.php' => true, 'lapor.php' => true, 'admin/login.php' => true, 'admin/index.php' => true], json_encode($hasil160));

/* ================================================================== konfigurasi dan keamanan file */
foreach (['includes/config.php', 'includes/db.php', 'database/laphish.sql'] as $i => $f) {
    $kodeF[$f] = $anon->get($f)['kode'];
}
$kodeGit = $anon->get('.git/HEAD')['kode'];
uji('TC-56', 'Membuka file sensitif langsung dari peramban', array_values($kodeF) === [403, 403, 403] && $kodeGit !== 200, json_encode($kodeF) . " .git/HEAD=$kodeGit");

$cfgFile = $ROOT . '/includes/config.php';
$cadangan = file_get_contents($cfgFile);
$pulihkan = function () use ($cfgFile, $cadangan) {
    if (is_file($cfgFile . '.uji')) {
        @unlink($cfgFile . '.uji');
    }
    file_put_contents($cfgFile, $cadangan);
};
register_shutdown_function($pulihkan);
try {
    // TC-54 file konfigurasi belum dibuat
    unlink($cfgFile);
    $r = $anon->get('index.php');
    $pulihkan();
    uji('TC-54', 'File konfigurasi belum dibuat', $r['kode'] === 500 && ada($r['isi'], 'Konfigurasi belum dibuat') && !ada($r['isi'], 'Fatal error'));

    // TC-55 database tidak bisa dihubungi
    file_put_contents($cfgFile, preg_replace("/('name'\s*=>\s*)'[^']*'/", "$1'laphish_tidak_ada'", $cadangan, 1));
    $r = $anon->get('lapor.php');
    $pulihkan();
    uji('TC-55', 'Database tidak bisa dihubungi', ada($r['isi'], 'Database tidak dapat dihubungi') && !ada($r['isi'], 'SQLSTATE') && !ada($r['isi'], 'PDOException'), 'kode=' . $r['kode']);
} finally {
    $pulihkan();
}
$aman = file_get_contents($cfgFile) === $cadangan;
if (!$aman) {
    echo "PERINGATAN: includes/config.php tidak kembali seperti semula!\n";
}

/* ================================================================== ringkasan */
ksort($hasil, SORT_NATURAL);
$lulus = count(array_filter($hasil));
$gagal = array_keys(array_filter($hasil, fn($x) => !$x));
echo "\n== Ringkasan: $lulus dari " . count($hasil) . " kasus lulus.\n";
if ($gagal) {
    echo 'Gagal: ' . implode(', ', $gagal) . "\n";
}
echo "Pulihkan database: mysql -u root < database/laphish.sql\n";
exit($gagal ? 1 : 0);
