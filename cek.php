<?php
/**
 * P4: Cek indikator (FR-05)
 * Nilai dinormalisasi sesuai jenisnya lalu dicocokkan dengan tabel indicators.
 * Hasil ditentukan oleh verification_status (docs/02a_desain_database.md bagian 7).
 * Memakai POST agar nilai yang dicek tidak tersimpan di alamat URL atau riwayat browser.
 */
require __DIR__ . '/includes/init.php';

$type = 'url';
$value = '';
$error = null;
$result = null; // ['kind' => phishing|belum|bukan_phishing|none, 'value' => ..., 'reports' => n, 'domain' => null|[...]]

// Petunjuk dan contoh isian mengikuti jenis yang dipilih (diganti oleh assets/js/app.js saat pilihan berubah)
$cekPetunjuk = [
    'url'   => ['hint' => 'Jangan klik tautannya. Salin, lalu tempel di sini.', 'placeholder' => 'Contoh: https://contoh.example/login'],
    'email' => ['hint' => 'Jangan klik tautan atau lampiran di emailnya. Salin alamat pengirimnya, lalu tempel di sini.', 'placeholder' => 'Contoh: penipu@contoh.example'],
    'phone' => ['hint' => 'Jangan balas atau telepon nomornya. Salin nomornya, lalu tempel di sini. Nomor luar negeri ditulis lengkap dengan tanda +.', 'placeholder' => 'Contoh: 0812-3456-7890'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = teks_input($_POST, 'type', 'url');
    $value = trim(teks_input($_POST, 'value'));

    if (!isset(INDICATOR_TYPES[$type])) {
        $error = 'Pilih jenis yang tersedia.';
    } else {
        $normalized = normalize_indicator($type, $value);
        // Email yang ditempel saat jenis masih URL ditolak dengan petunjuk, bukan diperiksa sebagai domainnya saja.
        // Nomor telepon di jenis URL juga diberi petunjuk memilih jenis Nomor (pesan_url_mirip_nomor()).
        $error = pesan_url_mirip_email($type, $value) ?? pesan_url_mirip_nomor($type, $value) ?? validate_indicator($type, $normalized, $value);
        if (!$error) {
            $stmt = db()->prepare(
                'SELECT i.verification_status, COUNT(ri.report_id) AS total
                 FROM indicators i
                 LEFT JOIN report_indicators ri ON ri.indicator_id = i.indicator_id
                 WHERE i.type = ? AND i.value = ?
                 GROUP BY i.indicator_id, i.verification_status'
            );
            $stmt->execute([$type, $normalized]);
            $row = $stmt->fetch();
            $result = [
                'kind'    => $row ? $row['verification_status'] : 'none',
                'value'   => $normalized,
                'reports' => $row ? (int) $row['total'] : 0,
                'domain'  => null,
                'nomor'   => null,
                'tautanWa' => null,
            ];
            // Peringatan per domain (URL dan email) hanya untuk "Belum ada data" dan "masih ditinjau". Hasil "tidak terbukti
            // phishing" adalah keputusan admin untuk nilai persis ini, jadi tidak diberi peringatan yang bertentangan.
            if (in_array($result['kind'], ['none', 'belum'], true)) {
                $result['domain'] = domain_tercatat_phishing(db(), domain_indikator($type, $normalized), $type === 'url' ? $normalized : '');
                // Tautan chat WhatsApp (wa.me/628...): nomor tujuannya juga dicocokkan dengan indikator jenis Nomor.
                // Hanya Phishing dan Belum yang ditampilkan, sama seperti peringatan per domain.
                $nomorWa = $type === 'url' ? nomor_dari_tautan_wa($normalized) : null;
                if ($nomorWa !== null) {
                    $n = db()->prepare(
                        "SELECT i.verification_status, COUNT(ri.report_id) AS total
                         FROM indicators i LEFT JOIN report_indicators ri ON ri.indicator_id = i.indicator_id
                         WHERE i.type = 'phone' AND i.value = ? AND i.verification_status IN ('phishing', 'belum')
                         GROUP BY i.indicator_id, i.verification_status"
                    );
                    $n->execute([$nomorWa]);
                    if ($rowNomor = $n->fetch()) {
                        $result['nomor'] = ['value' => $nomorWa, 'status' => $rowNomor['verification_status'], 'reports' => (int) $rowNomor['total']];
                    }
                }
                // Arah sebaliknya: nomor yang dicek juga dicocokkan dengan tautan WhatsApp (wa.me/..., api.whatsapp.com/send?phone=...)
                // yang tercatat sebagai URL. Tanpa ini, nomor dari tautan wa.me yang sudah terverifikasi phishing dijawab
                // "Belum ada data" saat dicek sebagai Nomor. LIKE hanya mempersempit kandidat; kecocokan dipastikan nomor_dari_tautan_wa().
                if ($type === 'phone') {
                    $t = db()->prepare(
                        "SELECT value, verification_status FROM indicators
                         WHERE type = 'url' AND verification_status IN ('phishing', 'belum')
                           AND (value LIKE 'wa.me/%' OR value LIKE 'api.whatsapp.com/send%') AND value LIKE ?"
                    );
                    $t->execute(['%' . ltrim($normalized, '+') . '%']);
                    $jumlahWa = ['phishing' => 0, 'belum' => 0];
                    foreach ($t->fetchAll() as $rowWa) {
                        if (nomor_dari_tautan_wa($rowWa['value']) === $normalized) {
                            $jumlahWa[$rowWa['verification_status']]++;
                        }
                    }
                    // Jika ada yang Phishing, itu yang disebut; jika tidak, yang Belum
                    $statusWa = $jumlahWa['phishing'] > 0 ? 'phishing' : ($jumlahWa['belum'] > 0 ? 'belum' : null);
                    if ($statusWa) {
                        $result['tautanWa'] = ['status' => $statusWa, 'jumlah' => $jumlahWa[$statusWa]];
                    }
                }
            }
        }
    }
}

// Nilai yang diperiksa ditampilkan defanged. Untuk URL, alamat dibedah: bagian domain (pemilik situs) disorot.
$valueBlock = '';
if ($result) {
    if ($type === 'url') {
        $p = url_segments($result['value']);
        $valueBlock = '<div class="lp-url my-2">';
        foreach ([[$p['sub'], 'subdomain: bebas dibuat', 'dim'], [$p['domain'], label_domain($p), 'key'], [$p['port'], 'port', 'dim'], [$p['rest'], 'jalur', 'dim']] as [$text, $label, $cls]) {
            if ($text !== '') {
                $valueBlock .= '<div class="lp-seg ' . $cls . '"><code>' . e(defang($text)) . '</code><small>' . e($label) . '</small></div>';
            }
        }
        $valueBlock .= '</div>';
    } else {
        $valueBlock = '<div class="lp-defang my-1">' . e(defang($result['value'])) . '</div>';
    }
}
// Tombol "Laporkan nilai ini" membawa jenis dan nilai ke formulir Lapor (indikator pertama sudah terisi).
// Tampil di hasil "Belum ada data" dan "Tercatat, masih ditinjau": korban berikutnya dari alamat yang masih ditinjau
// juga perlu bisa melapor tanpa mengetik ulang, dan jumlah laporan membantu unit TI menentukan urutan pemeriksaan.
$laporBlock = '<form method="post" action="' . url('lapor.php') . '">'
    . '<input type="hidden" name="action" value="prefill">'
    . '<input type="hidden" name="type" value="' . e($type) . '">'
    . '<input type="hidden" name="value" value="' . e($value) . '">'
    . '<button class="btn btn-outline-primary btn-sm" type="submit">Laporkan nilai ini</button></form>';
$domainBlock = '';
if ($result && $result['domain']) {
    $namaDomain = '<span class="font-monospace fw-bold text-break">' . e(defang($result['domain']['domain'])) . '</span>';
    $domainBlock = '<div class="alert alert-err small mt-3 mb-0" role="alert"><strong>Waspada:</strong> '
        . ($type === 'email'
            ? $result['domain']['jumlah'] . ' tautan di domain ' . $namaDomain . ' sudah terverifikasi phishing.'
                . ' Jangan balas email dari alamat ini dan jangan buka tautan atau lampirannya sampai unit TI memeriksanya.'
            : $result['domain']['jumlah'] . ' alamat lain di domain ' . $namaDomain . ' sudah terverifikasi phishing.'
                . ' Jangan buka tautan ini sampai unit TI memeriksanya.')
        . '</div>';
}

// Nomor WhatsApp di dalam tautan yang sudah tercatat (Phishing atau Belum), ditampilkan di bawah peringatan per domain
if ($result && $result['nomor']) {
    $namaNomor = '<span class="font-monospace fw-bold text-break">' . e($result['nomor']['value']) . '</span>';
    $domainBlock .= $result['nomor']['status'] === 'phishing'
        ? '<div class="alert alert-err small mt-3 mb-0" role="alert"><strong>Waspada:</strong> tautan ini membuka chat WhatsApp ke nomor '
            . $namaNomor . ', yang sudah terverifikasi phishing. Jangan kirim pesan atau data apa pun ke nomor itu.</div>'
        : '<div class="alert alert-warn small mt-3 mb-0" role="alert">Tautan ini membuka chat WhatsApp ke nomor ' . $namaNomor
            . ', yang sudah tercatat dan belum diputuskan unit TI' . ($result['nomor']['reports'] > 0 ? ' (' . $result['nomor']['reports'] . ' laporan)' : '')
            . '. Tetap waspada.</div>';
}

// Nomor yang dicek menjadi tujuan tautan WhatsApp yang sudah tercatat (Phishing atau Belum)
if ($result && $result['tautanWa']) {
    $domainBlock .= $result['tautanWa']['status'] === 'phishing'
        ? '<div class="alert alert-err small mt-3 mb-0" role="alert"><strong>Waspada:</strong> ' . $result['tautanWa']['jumlah']
            . ' tautan WhatsApp ke nomor ini sudah terverifikasi phishing. Jangan kirim pesan atau data apa pun ke nomor ini.</div>'
        : '<div class="alert alert-warn small mt-3 mb-0" role="alert">' . $result['tautanWa']['jumlah']
            . ' tautan WhatsApp ke nomor ini sudah tercatat dan belum diputuskan unit TI. Tetap waspada.</div>';
}

$pageTitle = 'Cek indikator';
$activeNav = 'cek';
require __DIR__ . '/includes/layout_publik_atas.php';
?>
<div class="container py-5" style="max-width: 800px">
    <h1 class="h3 fw-bold">Cek Tautan, Email, atau Nomor</h1>
    <p class="text-muted-lp" id="cekHint"><?= e(($cekPetunjuk[$type] ?? $cekPetunjuk['url'])['hint']) ?></p>

    <div class="card p-4 mb-4">
        <form method="post" action="<?= url('cek.php') ?>" novalidate>
            <div class="row g-2 align-items-start">
                <div class="col-md-3">
                    <label class="form-label" for="type">Jenis <span class="req">*</span></label>
                    <select class="form-select" id="type" name="type" data-cek-petunjuk>
                        <?php foreach (INDICATOR_TYPES as $val => $label): ?>
                            <option value="<?= $val ?>" data-hint="<?= e($cekPetunjuk[$val]['hint']) ?>" data-placeholder="<?= e($cekPetunjuk[$val]['placeholder']) ?>"<?= $type === $val ? ' selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md">
                    <label class="form-label" for="value">Nilai <span class="req">*</span></label>
                    <input class="form-control<?= $error ? ' is-invalid' : '' ?>" id="value" name="value" maxlength="500" value="<?= e($value) ?>" placeholder="<?= e(($cekPetunjuk[$type] ?? $cekPetunjuk['url'])['placeholder']) ?>" required<?= $error ? ' aria-invalid="true" aria-describedby="galat_value"' : '' ?>>
                    <?php if ($error): ?><div class="invalid-feedback" id="galat_value"><?= e($error) ?></div><?php endif; ?>
                </div>
                <div class="col-md-auto"><span class="form-label d-none d-md-block invisible" aria-hidden="true">&nbsp;</span><button class="btn btn-primary w-100" type="submit">Cek</button></div>
            </div>
        </form>
    </div>

    <?php if ($result): ?>
        <?php if ($result['kind'] === 'phishing'): ?>
            <div class="res res-red" role="status">
                <div class="t fw-bold fs-5">Terverifikasi phishing</div>
                <?= $valueBlock ?>
                <div>Jangan klik, jangan isi data apa pun, dan jangan balas pesannya.<?= $result['reports'] > 0 ? ' Tercatat di ' . $result['reports'] . ' laporan.' : '' ?></div>
            </div>
        <?php elseif ($result['kind'] === 'belum'): ?>
            <div class="res res-orange" role="status">
                <div class="t fw-bold fs-5">Tercatat, masih ditinjau</div>
                <?= $valueBlock ?>
                <?php // Tanpa laporan (ditambah admin dari peringatan resmi, atau laporannya sudah dihapus) belum tentu sedang diperiksa ?>
                <div class="mb-2"><?= $result['reports'] > 0 ? 'Sudah dilaporkan (' . $result['reports'] . ' laporan) dan sedang diperiksa unit TI.' : 'Sudah tercatat, tetapi belum diputuskan unit TI.' ?> Tetap waspada.</div>
                <?php if ($domainBlock): ?><div class="mb-3"><?= $domainBlock ?></div><?php endif; ?>
                <div class="small mb-2">Anda juga menerima ini? Laporkan agar unit TI tahu ada korban lain.</div>
                <?= $laporBlock ?>
            </div>
        <?php elseif ($result['kind'] === 'bukan_phishing'): ?>
            <div class="res res-green" role="status">
                <div class="t fw-bold fs-5">Sudah diperiksa, tidak terbukti phishing</div>
                <?= $valueBlock ?>
                <div>Unit TI tidak menemukan tanda phishing. Tetap waspada terhadap permintaan data pribadi.</div>
            </div>
        <?php else: ?>
            <div class="res res-grey" role="status">
                <div class="t fw-bold fs-5">Belum ada data</div>
                <?= $valueBlock ?>
                <div class="mb-2">Belum ada laporan atau data tentang nilai ini. Ini <strong>bukan</strong> jaminan aman.</div>
                <?php if ($domainBlock): ?><div class="mb-3"><?= $domainBlock ?></div><?php endif; ?>
                <?= $laporBlock ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <h2 class="h5 fw-bold mt-5 mb-3">Arti setiap hasil</h2>
    <ul class="lp-keys">
        <li><span class="st st-red">Terverifikasi phishing</span><span class="text-muted-lp">Unit TI sudah memastikan ini berbahaya. Jangan dibuka.</span></li>
        <li><span class="st st-orange">Tercatat, masih ditinjau</span><span class="text-muted-lp">Sudah ada yang melapor, hasil belum final. Anggap berbahaya dulu.</span></li>
        <li><span class="st st-green">Sudah diperiksa, tidak terbukti phishing</span><span class="text-muted-lp">Sudah diperiksa dan tidak ditemukan bukti. Tetap periksa pengirimnya.</span></li>
        <li><span class="st st-grey">Belum ada data</span><span class="text-muted-lp">Belum pernah dilaporkan. Itu belum berarti aman.</span></li>
    </ul>
</div>
<?php require __DIR__ . '/includes/layout_publik_bawah.php'; ?>
