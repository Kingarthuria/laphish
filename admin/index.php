<?php
/**
 * A2: Dashboard rekap (FR-07)
 * Kartu jumlah laporan per status, grafik garis per bulan, dan batang per kategori serta kanal.
 * Semua angka dihitung langsung dengan kueri GROUP BY, tanpa tabel tambahan.
 * Grafik dibuat sendiri (SVG dan CSS) tanpa library, dan angkanya tetap tertulis sebagai teks.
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

// Enam bulan penuh terakhir berdasarkan tanggal laporan masuk (termasuk bulan tanpa laporan), ditambah bulan berjalan.
// Bulan berjalan tidak digambar di grafik: di awal bulan angkanya masih kecil dan garis akan terlihat anjlok.
// "Valid" dihitung dari status terakhir laporan (view v_report_status), menurut bulan laporan itu masuk.
$monthStart = (new DateTime('first day of this month'))->modify('-6 months')->setTime(0, 0);
$stmt = $pdo->prepare(
    "SELECT DATE_FORMAT(r.created_at, '%Y-%m') AS ym, COUNT(*) AS masuk, SUM(v.status = 'valid') AS valid
     FROM reports r JOIN v_report_status v ON v.report_id = r.report_id
     WHERE r.created_at >= ? GROUP BY ym"
);
$stmt->execute([$monthStart->format('Y-m-d H:i:s')]);
$monthRows = [];
foreach ($stmt as $row) {
    $monthRows[$row['ym']] = $row;
}
$monthNames = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$byMonth = [];
for ($i = 6; $i >= 1; $i--) {
    $m = (new DateTime('first day of this month'))->modify("-$i months");
    $row = $monthRows[$m->format('Y-m')] ?? null;
    $byMonth[] = [
        'bulan' => $monthNames[(int) $m->format('n')],
        'label' => $monthNames[(int) $m->format('n')] . ' ' . $m->format('Y'),
        'masuk' => (int) ($row['masuk'] ?? 0),
        'valid' => (int) ($row['valid'] ?? 0),
    ];
}
$bulanIni = new DateTime('first day of this month');
$masukBulanIni = (int) ($monthRows[$bulanIni->format('Y-m')]['masuk'] ?? 0);
$labelBulanIni = $monthNames[(int) $bulanIni->format('n')] . ' ' . $bulanIni->format('Y');

// [label, jumlah, tautan, kunci status]. Kartu status memakai titik warna status; kartu total hanya teks.
$cards = [
    ['Total laporan', $total, 'admin/laporan.php', null],
    ['Baru', $byStatus['baru'], 'admin/laporan.php?status=baru', 'baru'],
    ['Ditinjau', $byStatus['ditinjau'], 'admin/laporan.php?status=ditinjau', 'ditinjau'],
    ['Valid', $byStatus['valid'], 'admin/laporan.php?status=valid', 'valid'],
    ['Tidak valid', $byStatus['tidak_valid'], 'admin/laporan.php?status=tidak_valid', 'tidak_valid'],
];

/**
 * Grafik garis per bulan sebagai SVG: garis laporan masuk (tinta, utuh) dan laporan Valid (merah, putus-putus).
 * Angka masuk ditulis di atas titiknya, angka Valid di bawah titiknya. Seluruh data juga ditulis di <desc>
 * agar terbaca pembaca layar.
 */
function grafik_bulanan(array $bulan): string
{
    $w = 420; $h = 240;                       // ukuran viewBox; SVG melebar mengikuti kartu
    $kiri = 34; $kanan = 10; $atas = 24; $bawah = 46;
    $lebarPlot = $w - $kiri - $kanan;
    $tinggiPlot = $h - $atas - $bawah;
    $dasar = $atas + $tinggiPlot;              // garis nol

    // Skala sumbu Y: 4 langkah bilangan bulat yang mencakup nilai terbesar.
    $langkah = max(1, (int) ceil(max(array_column($bulan, 'masuk')) / 4));
    $puncak = $langkah * 4;
    $y = fn(int $n): float => round($dasar - $n / $puncak * $tinggiPlot, 1);
    $x = fn(int $i): float => round($kiri + ($i + 0.5) * $lebarPlot / count($bulan), 1);

    $desc = implode(' ', array_map(fn($b) => $b['label'] . ': ' . $b['masuk'] . ' laporan masuk, ' . $b['valid'] . ' terbukti phishing.', $bulan));
    $svg = '<svg class="lp-grafik" viewBox="0 0 ' . $w . ' ' . $h . '" role="img" aria-labelledby="grafikJudul grafikData">'
        . '<title id="grafikJudul">Laporan masuk dan laporan terbukti phishing per bulan</title>'
        . '<desc id="grafikData">' . e($desc) . '</desc>';

    for ($t = 0; $t <= $puncak; $t += $langkah) {
        $svg .= '<line class="kisi" x1="' . $kiri . '" x2="' . ($w - $kanan) . '" y1="' . $y($t) . '" y2="' . $y($t) . '"/>'
            . '<text class="sumbu" x="' . ($kiri - 8) . '" y="' . ($y($t) + 4) . '" text-anchor="end">' . $t . '</text>';
    }
    foreach (['masuk', 'valid'] as $seri) {
        $titik = [];
        foreach ($bulan as $i => $b) {
            $titik[] = $x($i) . ',' . $y($b[$seri]);
        }
        $svg .= '<polyline class="garis-' . $seri . '" points="' . implode(' ', $titik) . '"/>';
    }
    foreach ($bulan as $i => $b) {
        $svg .= '<circle class="titik-masuk" cx="' . $x($i) . '" cy="' . $y($b['masuk']) . '" r="3.5"/>'
            . '<circle class="titik-valid" cx="' . $x($i) . '" cy="' . $y($b['valid']) . '" r="3.5"/>'
            . '<text class="angka-masuk" x="' . $x($i) . '" y="' . ($y($b['masuk']) - 10) . '" text-anchor="middle">' . $b['masuk'] . '</text>'
            . '<text class="angka-valid" x="' . $x($i) . '" y="' . ($y($b['valid']) + 20) . '" text-anchor="middle">' . $b['valid'] . '</text>'
            . '<text class="sumbu" x="' . $x($i) . '" y="' . ($h - 6) . '" text-anchor="middle">' . e($b['bulan']) . '</text>';
    }
    return $svg . '</svg>';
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

// Tahun cukup ditulis sekali jika keenam bulan ada di tahun yang sama ("Jun sampai Nov 2026").
$periode = (substr($byMonth[0]['label'], -4) === substr($byMonth[5]['label'], -4) ? $byMonth[0]['bulan'] : $byMonth[0]['label'])
    . ' sampai ' . $byMonth[5]['label'];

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

<div class="row g-3">
    <div class="col-xl-6">
        <div class="card p-3 h-100">
            <div class="fw-bold">Per bulan</div>
            <div class="small text-muted-lp mb-2"><?= e($periode) ?>, menurut bulan laporan masuk</div>
            <div class="lp-legenda small" aria-hidden="true"><span class="masuk">Laporan masuk</span><span class="valid">Terbukti phishing (Valid)</span></div>
            <?= grafik_bulanan($byMonth) ?>
            <div class="small text-muted-lp mt-1">Bulan berjalan (<?= e($labelBulanIni) ?>): <?= $masukBulanIni ?> laporan masuk sejauh ini. Angka Valid di bulan terakhir bisa bertambah, karena sebagian laporannya masih Baru atau Ditinjau.</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card p-3 h-100">
            <div class="fw-bold mb-3">Per kategori</div>
            <?= daftar_batang($byCategory) ?>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card p-3 h-100">
            <div class="fw-bold mb-3">Per kanal</div>
            <?= daftar_batang($byChannel) ?>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/layout_admin_bawah.php'; ?>
