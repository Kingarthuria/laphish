<?php
/**
 * A2: Dashboard rekap (FR-07)
 * Kartu "Total laporan" yang dibagi menjadi "Perlu tindakan" dan "Sudah diputuskan", grafik garis per bulan beserta keterangan angka yang belum final, dan batang per kategori
 * serta kanal. Semua angka dihitung langsung dengan kueri GROUP BY, tanpa tabel tambahan.
 * Grafik dibuat sendiri (SVG, HTML, dan CSS) tanpa library, dan angkanya tetap tertulis sebagai teks.
 */
require __DIR__ . '/../includes/init.php';
require_admin();

$pdo = db();

$byStatus = array_fill_keys(array_keys(REPORT_STATUSES), 0);
foreach ($pdo->query('SELECT status, COUNT(*) AS n FROM v_report_status GROUP BY status') as $row) {
    $byStatus[$row['status']] = (int) $row['n'];
}
$total = array_sum($byStatus);

$byCategory = $pdo->query(
    'SELECT c.name, COUNT(r.report_id) AS n
     FROM categories c LEFT JOIN reports r ON r.category_id = c.category_id
     GROUP BY c.category_id, c.name ORDER BY n DESC, c.name'
)->fetchAll();

$byChannel = $pdo->query(
    'SELECT ch.name, COUNT(r.report_id) AS n
     FROM channels ch LEFT JOIN reports r ON r.channel_id = ch.channel_id
     GROUP BY ch.channel_id, ch.name ORDER BY n DESC, ch.name'
)->fetchAll();

// Dua belas bulan penuh terakhir berdasarkan tanggal laporan masuk (termasuk bulan tanpa laporan).
// Bulan berjalan tidak digambar: di awal bulan angkanya masih kecil dan garis akan terlihat anjlok.
// "Valid" dihitung dari status terakhir laporan (view v_report_status), menurut bulan laporan itu masuk.
const BULAN_GRAFIK = 12;
$monthStart = (new DateTime('first day of this month'))->modify('-' . BULAN_GRAFIK . ' months')->setTime(0, 0);
$stmt = $pdo->prepare(
    "SELECT DATE_FORMAT(r.created_at, '%Y-%m') AS ym, COUNT(*) AS masuk, SUM(v.status = 'valid') AS valid,
            SUM(v.status IN ('baru', 'ditinjau')) AS proses
     FROM reports r JOIN v_report_status v ON v.report_id = r.report_id
     WHERE r.created_at >= ? GROUP BY ym"
);
$stmt->execute([$monthStart->format('Y-m-d H:i:s')]);
$monthRows = [];
foreach ($stmt as $row) {
    $monthRows[$row['ym']] = $row;
}
$monthNames = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$monthFull = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$byMonth = [];
for ($i = BULAN_GRAFIK; $i >= 1; $i--) {
    $m = (new DateTime('first day of this month'))->modify("-$i months");
    $row = $monthRows[$m->format('Y-m')] ?? null;
    $byMonth[] = [
        'bulan' => $monthNames[(int) $m->format('n')],
        'label' => $monthNames[(int) $m->format('n')] . ' ' . $m->format('Y'),
        'nama' => $monthFull[(int) $m->format('n')],
        'tahun' => $m->format('Y'),
        'masuk' => (int) ($row['masuk'] ?? 0),
        'valid' => (int) ($row['valid'] ?? 0),
        'proses' => (int) ($row['proses'] ?? 0),
    ];
}

// Kartu "Perlu tindakan": laporan yang belum diputuskan (Baru atau Ditinjau), itu pekerjaan utama admin.
// Umur laporan tertua di antaranya menunjukkan berapa lama laporan sudah menunggu keputusan.
$perluTindakan = $byStatus['baru'] + $byStatus['ditinjau'];
$tertua = $pdo->query(
    "SELECT MIN(r.created_at) FROM reports r JOIN v_report_status v ON v.report_id = r.report_id
     WHERE v.status IN ('baru', 'ditinjau')"
)->fetchColumn();
if (!$tertua) {
    $ketTindakan = 'Semua laporan sudah diputuskan.';
} else {
    $hariTunggu = (new DateTime($tertua))->diff(new DateTime())->days;
    $ketTindakan = $hariTunggu === 0
        ? 'Yang tertua masuk kurang dari sehari lalu.'
        : 'Yang tertua sudah ' . $hariTunggu . ' hari belum diputuskan.';
}

/** Tautan berbentuk pil ke daftar laporan dengan satu status: titik warna, nama status, jumlah, dan tanda panah. */
function pil_status(string $kunci, int $n): string
{
    return '<a class="lp-pil" href="' . url('admin/laporan.php?status=' . $kunci) . '">'
        . '<span class="lp-titik lp-titik-' . e($kunci) . '" aria-hidden="true"></span>'
        . e(REPORT_STATUSES[$kunci]['label']) . ' <strong>' . $n . '</strong><span class="panah" aria-hidden="true"></span></a>';
}

/**
 * Grafik garis per bulan: laporan masuk (tinta, utuh) dan laporan Valid (merah, putus-putus).
 * Garis digambar SVG berkoordinat 0 sampai 100 yang melar mengikuti lebar kartu. Titik, angka, dan label berupa
 * teks HTML yang diletakkan dengan persen, jadi ukuran hurufnya tetap di semua lebar layar.
 * Setiap titik sudah diberi angka, jadi tidak ada sumbu Y dan kisi; hanya satu garis dasar di angka 0.
 * Angka masuk di atas titiknya, angka Valid di bawah titiknya (Valid tidak pernah lebih besar dari masuk, jadi
 * keduanya tidak bertumpuk). Nama seri ditulis di ujung kanan garis; di layar HP tempatnya tidak cukup, jadi
 * diganti legenda di atas grafik. Titik Valid di bulan yang masih punya laporan Baru atau Ditinjau digambar sebagai
 * belah ketupat abu-abu: angkanya belum final dan masih bisa bertambah.
 * Di layar HP hanya angka bulan terakhir dan label setiap dua bulan yang ditampilkan (kelas "akhir" dan "jarang"),
 * karena 12 bulan tidak muat. Seluruh data juga ditulis sebagai kalimat untuk pembaca layar.
 */
function grafik_bulanan(array $bulan): string
{
    $puncak = max(1, max(array_column($bulan, 'masuk')));
    $y = fn(int $n): float => round(100 - $n / $puncak * 100, 2);
    $x = fn(int $i): float => round(($i + 0.5) * 100 / count($bulan), 2);

    $kisi = '<line class="kisi" x1="0" x2="100" y1="100" y2="100"/>';
    $teks = '';
    $garis = '';
    foreach (['masuk', 'valid'] as $seri) {
        $titik = [];
        foreach ($bulan as $i => $b) {
            $titik[] = $x($i) . ',' . $y($b[$seri]);
        }
        $garis .= '<polyline class="garis-' . $seri . '" points="' . implode(' ', $titik) . '"/>';
    }
    $terakhir = count($bulan) - 1;
    foreach ($bulan as $i => $b) {
        $akhir = $i === $terakhir ? ' akhir' : '';
        foreach (['masuk', 'valid'] as $seri) {
            $sementara = $seri === 'valid' && $b['proses'] > 0 ? ' sementara' : '';
            $posisi = 'left: ' . $x($i) . '%; top: ' . $y($b[$seri]) . '%';
            $teks .= '<span class="titik titik-' . $seri . $sementara . $akhir . '" style="' . $posisi . '"></span>'
                . '<span class="nilai nilai-' . $seri . $sementara . $akhir . '" style="' . $posisi . '">' . $b[$seri] . '</span>';
        }
        // Label setiap dua bulan dihitung mundur dari bulan terakhir, jadi bulan terakhir selalu berlabel.
        $teks .= '<span class="label-x' . (($terakhir - $i) % 2 ? ' jarang' : '') . '" style="left: ' . $x($i) . '%">' . e($b['bulan']) . '</span>';
    }
    // Nama seri di ujung kanan garis. Nama Valid selalu di bawah nama masuk; jika kedua angka berdekatan,
    // nama Valid didorong turun setinggi satu baris (max() CSS) supaya keduanya tidak bertumpuk.
    $ujung = $bulan[$terakhir];
    $kiri = 'left: calc(' . $x($terakhir) . '% + .9rem)';
    $teks .= '<span class="nama-seri" style="' . $kiri . '; top: ' . $y($ujung['masuk']) . '%">Laporan masuk</span>'
        . '<span class="nama-seri" style="' . $kiri . '; top: max(' . $y($ujung['valid']) . '%, calc(' . $y($ujung['masuk']) . '% + 1.15rem))">Terbukti phishing</span>';

    $data = implode(' ', array_map(fn($b) => $b['label'] . ': ' . $b['masuk'] . ' laporan masuk, ' . $b['valid'] . ' terbukti phishing'
        . ($b['proses'] > 0 ? ', ' . $b['proses'] . ' masih diproses' : '') . '.', $bulan));
    return '<div class="lp-grafik" role="img" aria-labelledby="grafikJudul grafikPeriode grafikData"><div class="bidang">'
        . '<svg viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">' . $kisi . $garis . '</svg>'
        . $teks . '</div></div>'
        . '<p id="grafikData" class="visually-hidden">' . e($data) . '</p>';
}

/**
 * Keterangan di bawah grafik: hanya hal yang tidak terlihat dari grafik, yaitu bulan yang angka Valid-nya belum final
 * karena masih ada laporan Baru atau Ditinjau. Garis Valid di bulan itu bisa tampak turun padahal laporannya
 * belum diputuskan. Jika tidak ada bulan seperti itu, keterangan tidak ditampilkan (string kosong).
 */
function keterangan_sementara(array $bulan): string
{
    $belum = array_values(array_filter($bulan, fn($b) => $b['proses'] > 0));
    if (!$belum) {
        return '';
    }
    if (count($belum) === 1) {
        $isi = $belum[0]['proses'] . ' laporan ' . $belum[0]['nama'] . ' ' . $belum[0]['tahun']
            . ' masih diproses, jadi angka terbukti phishing di bulan itu bisa bertambah.';
    } else {
        $daftar = array_map(fn($b) => $b['nama'] . ' ' . $b['tahun'] . ' (' . $b['proses'] . ')', $belum);
        $isi = 'masih ada laporan yang diproses di ' . implode(', ', array_slice($daftar, 0, -1)) . ' dan ' . end($daftar)
            . ', jadi angka terbukti phishing di bulan tersebut bisa bertambah.';
    }
    return '<p class="lp-ket-sementara small mb-0 mt-2"><span class="tanda" aria-hidden="true"></span>'
        . '<span><strong>Belum final:</strong> ' . e($isi) . '</span></p>';
}

/** Daftar batang mendatar: nama dan angka sebagai teks, batang hanya hiasan (lebarnya relatif terhadap nilai terbesar). */
function daftar_batang(array $baris): string
{
    $max = max(1, (int) max(array_column($baris, 'n') ?: [0]));
    $html = '<ul class="lp-batang">';
    foreach ($baris as $b) {
        $n = (int) $b['n'];
        $html .= '<li><div class="baris"><span>' . e($b['name']) . '</span><span class="angka">' . $n . '</span></div>'
            . '<div class="trek" aria-hidden="true"><div class="isi" style="width: ' . round($n / $max * 100, 1) . '%"></div></div></li>';
    }
    return $html . '</ul>';
}

// Periode grafik sebagai subjudul. Tahun cukup ditulis sekali jika bulan pertama dan terakhir ada di tahun yang sama.
$awalGrafik = $byMonth[0];
$akhirGrafik = $byMonth[count($byMonth) - 1];
$periode = $awalGrafik['nama'] . ($awalGrafik['tahun'] === $akhirGrafik['tahun'] ? '' : ' ' . $awalGrafik['tahun'])
    . ' sampai ' . $akhirGrafik['nama'] . ' ' . $akhirGrafik['tahun'];

$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';
require __DIR__ . '/../includes/layout_admin_atas.php';
?>
<div class="page-head"><h1 class="h4 fw-bold mb-0">Dashboard</h1><span class="small text-muted-lp">Data per <?= e(date('d/m/Y H.i')) ?></span></div>

<?php // Satu kartu: total di atas, batang komposisi, lalu total dibagi dua kelompok (belum dan sudah diputuskan).
      // Setiap status hanya muncul sekali. Kelompok "Perlu tindakan" diberi latar dan angka terbesar: titik baca pertama. ?>
<div class="card stat lp-ringkasan p-3 mb-4">
    <div class="lp-total"><h2 class="lab">Total laporan</h2><span class="num-total"><?= $total ?></span></div>
    <?php // Batang komposisi hanya gambaran; jumlah tiap status ditulis di pil di bawahnya. ?>
    <div class="lp-komposisi" aria-hidden="true">
        <?php foreach ($byStatus as $kunci => $n): if ($n > 0): ?>
            <span class="lp-titik-<?= e($kunci) ?>" style="flex-grow: <?= $n ?>"></span>
        <?php endif; endforeach; ?>
    </div>
    <div class="row g-3">
        <div class="col-sm-6">
            <div class="lp-kelompok lp-kelompok-tindakan">
                <h3 class="lab">Perlu tindakan</h3>
                <div class="num"><?= $perluTindakan ?></div>
                <p class="ket"><?= e($ketTindakan) ?></p>
                <div class="lp-pil-baris"><?= pil_status('baru', $byStatus['baru']) ?><?= pil_status('ditinjau', $byStatus['ditinjau']) ?></div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="lp-kelompok">
                <h3 class="lab">Sudah diputuskan</h3>
                <div class="num"><?= $byStatus['valid'] + $byStatus['tidak_valid'] ?></div>
                <div class="lp-pil-baris"><?= pil_status('valid', $byStatus['valid']) ?><?= pil_status('tidak_valid', $byStatus['tidak_valid']) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card p-3 mb-3">
    <h2 class="fs-6 fw-bold mb-0" id="grafikJudul">Laporan masuk dan terbukti phishing per bulan</h2>
    <p class="small text-muted-lp mb-2" id="grafikPeriode"><?= e($periode) ?></p>
    <div class="lp-legenda small d-sm-none" aria-hidden="true"><span class="masuk">Laporan masuk</span><span class="valid">Terbukti phishing (Valid)</span></div>
    <?= grafik_bulanan($byMonth) ?>
    <?= keterangan_sementara($byMonth) ?>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card p-3 h-100">
            <h2 class="fs-6 fw-bold mb-3">Jumlah laporan menurut kategori (semua status)</h2>
            <?= daftar_batang($byCategory) ?>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3 h-100">
            <h2 class="fs-6 fw-bold mb-3">Jumlah laporan menurut kanal (semua status)</h2>
            <?= daftar_batang($byChannel) ?>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/layout_admin_bawah.php'; ?>
