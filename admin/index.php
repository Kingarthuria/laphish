<?php
/**
 * A2: Dashboard rekap (FR-07)
 * Kartu jumlah laporan per status, grafik garis per bulan beserta satu kalimat ringkasan, dan batang per kategori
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

// [label, jumlah, tautan, kunci status]. Kartu status memakai titik warna status; kartu total hanya teks.
$cards = [
    ['Total laporan', $total, 'admin/laporan.php', null],
    ['Baru', $byStatus['baru'], 'admin/laporan.php?status=baru', 'baru'],
    ['Ditinjau', $byStatus['ditinjau'], 'admin/laporan.php?status=ditinjau', 'ditinjau'],
    ['Valid', $byStatus['valid'], 'admin/laporan.php?status=valid', 'valid'],
    ['Tidak valid', $byStatus['tidak_valid'], 'admin/laporan.php?status=tidak_valid', 'tidak_valid'],
];

/**
 * Grafik garis per bulan: laporan masuk (tinta, utuh) dan laporan Valid (merah, putus-putus).
 * Kisi dan garis digambar SVG berkoordinat 0 sampai 100 yang melar mengikuti lebar kartu. Titik, angka, dan label
 * berupa teks HTML yang diletakkan dengan persen, jadi ukuran hurufnya tetap di semua lebar layar.
 * Angka masuk di atas titiknya, angka Valid di bawah titiknya (Valid tidak pernah lebih besar dari masuk, jadi
 * keduanya tidak bertumpuk). Di layar HP hanya angka bulan terakhir dan label setiap dua bulan yang ditampilkan
 * (kelas "akhir" dan "jarang"), karena 12 bulan tidak muat. Seluruh data juga ditulis sebagai kalimat untuk pembaca layar.
 */
function grafik_bulanan(array $bulan): string
{
    // Skala sumbu Y: 4 langkah bilangan bulat yang mencakup nilai terbesar.
    $langkah = max(1, (int) ceil(max(array_column($bulan, 'masuk')) / 4));
    $puncak = $langkah * 4;
    $y = fn(int $n): float => round(100 - $n / $puncak * 100, 2);
    $x = fn(int $i): float => round(($i + 0.5) * 100 / count($bulan), 2);

    $kisi = $teks = '';
    for ($t = 0; $t <= $puncak; $t += $langkah) {
        $kisi .= '<line class="kisi" x1="0" x2="100" y1="' . $y($t) . '" y2="' . $y($t) . '"/>';
        $teks .= '<span class="label-y" style="top: ' . $y($t) . '%">' . $t . '</span>';
    }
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
        foreach (['masuk', 'valid'] as $seri) {
            $posisi = 'left: ' . $x($i) . '%; top: ' . $y($b[$seri]) . '%';
            $teks .= '<span class="titik titik-' . $seri . '" style="' . $posisi . '"></span>'
                . '<span class="nilai nilai-' . $seri . ($i === $terakhir ? ' akhir' : '') . '" style="' . $posisi . '">' . $b[$seri] . '</span>';
        }
        // Label setiap dua bulan dihitung mundur dari bulan terakhir, jadi bulan terakhir selalu berlabel.
        $teks .= '<span class="label-x' . (($terakhir - $i) % 2 ? ' jarang' : '') . '" style="left: ' . $x($i) . '%">' . e($b['bulan']) . '</span>';
    }

    $data = implode(' ', array_map(fn($b) => $b['label'] . ': ' . $b['masuk'] . ' laporan masuk, ' . $b['valid'] . ' terbukti phishing.', $bulan));
    return '<div class="lp-grafik" role="img" aria-labelledby="grafikJudul grafikData"><div class="bidang">'
        . '<svg viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">' . $kisi . $garis . '</svg>'
        . $teks . '</div></div>'
        . '<p id="grafikData" class="visually-hidden">' . e($data) . '</p>';
}

/**
 * Satu kalimat ringkasan untuk bulan terakhir di grafik, dihitung dari data yang sama dengan grafik:
 * jumlah masuk dibanding bulan sebelumnya, apakah tertinggi di periode grafik, lalu berapa yang terbukti phishing
 * dan berapa yang masih diproses (Baru atau Ditinjau). Bagian terakhir ini sekaligus menjelaskan kenapa garis Valid
 * di bulan terakhir bisa lebih rendah: sebagian laporannya belum diputuskan.
 */
function ringkasan_bulan(array $bulan): string
{
    $akhir = $bulan[count($bulan) - 1];
    $sebelum = $bulan[count($bulan) - 2];
    $kepala = '<strong>' . e($akhir['nama'] . ' ' . $akhir['tahun']) . ':</strong> ';
    if ($akhir['masuk'] === 0) {
        return $kepala . 'tidak ada laporan masuk.';
    }
    $kalimat = $akhir['masuk'] . ' laporan masuk';
    if ($akhir['masuk'] > $sebelum['masuk']) {
        $kalimat .= ', naik dari ' . $sebelum['masuk'] . ' di ' . $sebelum['nama'];
    } elseif ($akhir['masuk'] < $sebelum['masuk']) {
        $kalimat .= ', turun dari ' . $sebelum['masuk'] . ' di ' . $sebelum['nama'];
    } else {
        $kalimat .= ', sama dengan ' . $sebelum['nama'];
    }
    $lainnya = array_column(array_slice($bulan, 0, -1), 'masuk');
    if ($akhir['masuk'] > max($lainnya)) {
        $kalimat .= ', tertinggi dalam ' . count($bulan) . ' bulan terakhir';
    }
    $kalimat .= '. ' . $akhir['valid'] . ' terbukti phishing';
    if ($akhir['proses'] > 0) {
        $kalimat .= ', ' . $akhir['proses'] . ' masih diproses';
    }
    return $kepala . e($kalimat) . '.';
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

// Tahun cukup ditulis sekali jika bulan pertama dan terakhir ada di tahun yang sama ("Jun sampai Nov 2026").
$akhirGrafik = $byMonth[count($byMonth) - 1];
$periode = ($byMonth[0]['tahun'] === $akhirGrafik['tahun'] ? $byMonth[0]['bulan'] : $byMonth[0]['label'])
    . ' sampai ' . $akhirGrafik['label'];

$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';
require __DIR__ . '/../includes/layout_admin_atas.php';
?>
<div class="page-head"><h1 class="h4 fw-bold mb-0">Dashboard</h1><span class="small text-muted-lp">Data per <?= e(date('d/m/Y H.i')) ?></span></div>

<div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
    <?php foreach ($cards as [$label, $n, $href, $statusKey]): ?>
        <div class="col">
            <a href="<?= url($href) ?>" class="text-decoration-none">
                <div class="card stat p-3 h-100"><div class="lab"><?php if ($statusKey): ?><span class="lp-titik lp-titik-<?= e($statusKey) ?>" aria-hidden="true"></span><?php endif; ?><?= e($label) ?></div><div class="num"><?= $n ?></div></div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="card p-3 mb-3">
    <h2 class="fs-6 fw-bold mb-2" id="grafikJudul">Laporan masuk dan terbukti phishing per bulan, <?= e($periode) ?></h2>
    <div class="lp-legenda small" aria-hidden="true"><span class="masuk">Laporan masuk</span><span class="valid">Terbukti phishing (Valid)</span></div>
    <?= grafik_bulanan($byMonth) ?>
    <p class="mb-0 mt-2"><?= ringkasan_bulan($byMonth) ?></p>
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
