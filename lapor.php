<?php
/**
 * P2: Formulir lapor (FR-02)
 * GET  : tampilkan formulir kosong.
 * POST : action=prefill (dari halaman Cek) mengisi indikator pertama;
 *        action=kirim memvalidasi lalu menyimpan laporan dalam SATU transaksi
 *        (reporters, reports, indicators, report_indicators, status_histories).
 */
require __DIR__ . '/includes/init.php';

const MAX_INDICATORS = 5;

// Urut sesuai urutan dibuat, kecuali "Lainnya" yang selalu paling bawah. Tanpa ini, kategori yang ditambah admin
// belakangan muncul setelah "Lainnya".
$categories = db()->prepare('SELECT category_id, name, description FROM categories ORDER BY name = ?, category_id');
$categories->execute([NAMA_LAINNYA]);
$categories = $categories->fetchAll();
$channels = db()->prepare('SELECT channel_id, name FROM channels ORDER BY name = ?, channel_id');
$channels->execute([NAMA_LAINNYA]);
$channels = $channels->fetchAll();

$old = [
    'channel_id'    => '',
    'category_id'   => '',
    'incident_date' => '',
    'chronology'    => '',
    'name'          => '',
    'email'         => '',
    'indicators'    => [['type' => 'url', 'value' => '']],
];
$errors = [];
// Tanggal kejadian paling lama 1 tahun yang lalu: phishing yang sudah lewat setahun jarang bisa ditindaklanjuti,
// dan tanggal seperti 1900-01-01 jelas salah ketik. Dipakai di validasi server dan atribut min kolom tanggal.
$tanggalPalingAwal = new DateTime('today -1 year');

$action = teks_input($_POST, 'action');

// Datang dari halaman Cek ("Laporkan nilai ini"): isi indikator pertama saja
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'prefill') {
    $type = teks_input($_POST, 'type', 'url');
    $old['indicators'] = [['type' => isset(INDICATOR_TYPES[$type]) ? $type : 'url', 'value' => trim(teks_input($_POST, 'value'))]];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'kirim') {
    // ---------- Ambil input ----------
    // Nomor id dibaca dengan id_input(), sama seperti halaman admin: "2abc" atau " 1.9" menjadi 0 (ditolak), bukan 2 atau 1.
    $channelId = id_input($_POST, 'channel_id');
    $categoryId = id_input($_POST, 'category_id');
    $old['channel_id'] = $channelId > 0 ? (string) $channelId : '';
    $old['category_id'] = $categoryId > 0 ? (string) $categoryId : '';
    $old['incident_date'] = trim(teks_input($_POST, 'incident_date'));
    $old['chronology'] = trim(teks_input($_POST, 'chronology'));
    $old['name'] = trim(teks_input($_POST, 'name'));
    $old['email'] = trim(teks_input($_POST, 'email'));
    $types = (array) ($_POST['ind_type'] ?? []);
    $values = (array) ($_POST['ind_value'] ?? []);
    $old['indicators'] = [];
    foreach ($values as $i => $v) {
        // Baris yang dikirim sebagai array (form diubah sendiri) dianggap kosong, sama seperti teks_input()
        $old['indicators'][] = ['type' => teks_input($types, (string) $i, 'url'), 'value' => is_string($v) ? trim($v) : ''];
    }
    if (!$old['indicators']) {
        $old['indicators'] = [['type' => 'url', 'value' => '']];
    }

    // ---------- Validasi (NFR-07) ----------
    // Kunci $errors = nama kolom, agar kolom yang salah bisa ditandai di form (indikator: ind_<nomor baris>).
    $channelIds = array_column($channels, 'channel_id');
    $categoryIds = array_column($categories, 'category_id');
    if (!in_array($channelId, array_map('intval', $channelIds), true)) {
        $errors['channel_id'] = 'Pilih kanal.';
    }
    if (!in_array($categoryId, array_map('intval', $categoryIds), true)) {
        $errors['category_id'] = 'Pilih kategori.';
    }
    $date = DateTime::createFromFormat('!Y-m-d', $old['incident_date']);
    if (!$date || $date->format('Y-m-d') !== $old['incident_date']) {
        $errors['incident_date'] = 'Tanggal kejadian wajib diisi dengan format yang benar.';
    } elseif ($date > new DateTime('today')) {
        $errors['incident_date'] = 'Tanggal kejadian tidak boleh di masa depan.';
    } elseif ($date < $tanggalPalingAwal) {
        $errors['incident_date'] = 'Tanggal kejadian paling lama 1 tahun yang lalu (sejak ' . format_date($tanggalPalingAwal->format('Y-m-d')) . ').';
    }
    // Batas minimal dihitung dari karakter yang terlihat: karakter tak terlihat (zero-width space dan sejenisnya) dan
    // spasi NBSP di awal atau akhir tidak dihitung, agar kronologi tanpa isi terbaca ditolak seperti kronologi berisi spasi saja.
    $chronoTerlihat = mb_strlen(preg_replace(['/\p{Cf}+/u', '/^[\p{Z}\s]+|[\p{Z}\s]+$/u'], '', $old['chronology']) ?? '');
    if ($chronoTerlihat < 10) {
        $errors['chronology'] = 'Kronologi wajib diisi (minimal 10 karakter).';
    } elseif (mb_strlen($old['chronology']) > 3000) {
        $errors['chronology'] = 'Kronologi terlalu panjang (maksimal 3.000 karakter).';
    }

    // Indikator: buang baris kosong, normalisasi, validasi, dan hilangkan duplikat.
    // Indeks asli baris dipertahankan, jadi "Indikator 2" berarti baris kedua di form walau baris pertama kosong.
    $cleanIndicators = [];
    $filled = array_filter($old['indicators'], fn($r) => $r['value'] !== '');
    if (count($filled) < 1) {
        $errors['ind_0'] = 'Isi minimal 1 indikator (tautan, email, atau nomor).';
    } elseif (count($filled) > MAX_INDICATORS) {
        $errors['indicators'] = 'Maksimal ' . MAX_INDICATORS . ' indikator per laporan.';
    } else {
        foreach ($filled as $n => $row) {
            if (!isset(INDICATOR_TYPES[$row['type']])) {
                $errors['ind_' . $n] = 'Indikator ' . ($n + 1) . ': jenis tidak dikenal.';
                continue;
            }
            $normalized = normalize_indicator($row['type'], $row['value']);
            // Email di baris berjenis URL ditolak, agar tidak tersimpan sebagai URL domainnya saja (penipu@gmail.com -> gmail.com).
            // Nomor telepon di baris berjenis URL diberi petunjuk memilih jenis Nomor.
            if ($msg = pesan_url_mirip_email($row['type'], $row['value']) ?? pesan_url_mirip_nomor($row['type'], $row['value']) ?? validate_indicator($row['type'], $normalized, $row['value'])) {
                $errors['ind_' . $n] = 'Indikator ' . ($n + 1) . ': ' . $msg;
                continue;
            }
            $key = $row['type'] . '|' . $normalized;
            // Jika indikator yang sama diisi dua kali, simpan teks asli dari isian pertama saja
            $cleanIndicators[$key] ??=['type' => $row['type'], 'value' => $normalized, 'raw' => mb_substr($row['value'], 0, 500)];
        }
    }

    if (mb_strlen($old['name']) > 100) {
        $errors['name'] = 'Nama terlalu panjang (maksimal 100 karakter).';
    }
    $emailNorm = mb_strtolower($old['email']);
    if ($emailNorm !== '' && (!filter_var($emailNorm, FILTER_VALIDATE_EMAIL) || mb_strlen($emailNorm) > 150)) {
        $errors['email'] = 'Format email pelapor tidak valid.';
    }

    // ---------- Cegah laporan kembar ----------
    // Setelah laporan terkirim, tombol Back peramban menampilkan lagi formulir yang masih terisi, dan Kirim untuk kedua
    // kalinya dulu membuat laporan kembar. Sidik isi laporan (tanpa identitas pelapor) disimpan bersama kode tiket di
    // session; kiriman berikutnya dari browser yang sama dengan isi yang sama diarahkan ke halaman kode tiket laporan itu.
    $sidik = hash('sha256', json_encode([$channelId, $categoryId, $old['incident_date'], $old['chronology'], array_keys($cleanIndicators)], JSON_INVALID_UTF8_SUBSTITUTE));
    $terakhir = $_SESSION['last_ticket'] ?? null;
    if (!$errors && is_array($terakhir) && hash_equals((string) ($terakhir['sidik'] ?? ''), $sidik)) {
        flash('info', 'Laporan dengan isi yang sama sudah terkirim dari browser ini, jadi tidak dikirim dua kali.');
        redirect('terkirim.php');
    }

    // ---------- Simpan dalam satu transaksi ----------
    if (!$errors) {
        $pdo = db();
        try {
            $pdo->beginTransaction();

            // 1. Pelapor (opsional). Email yang sama memakai baris yang sudah ada (nama lama tidak ditimpa).
            $reporterId = null;
            if ($emailNorm !== '') {
                $stmt = $pdo->prepare('SELECT reporter_id FROM reporters WHERE email = ?');
                $stmt->execute([$emailNorm]);
                $reporterId = $stmt->fetchColumn() ?: null;
            }
            if ($reporterId === null && ($old['name'] !== '' || $emailNorm !== '')) {
                $stmt = $pdo->prepare('INSERT INTO reporters (name, email) VALUES (?, ?)');
                $stmt->execute([$old['name'] !== '' ? $old['name'] : null, $emailNorm !== '' ? $emailNorm : null]);
                $reporterId = (int) $pdo->lastInsertId();
            }

            // 2. Laporan dengan kode tiket acak (dibuat ulang jika kebetulan sudah dipakai)
            $insertReport = $pdo->prepare('INSERT INTO reports (ticket_code, reporter_id, category_id, channel_id, incident_date, chronology) VALUES (?, ?, ?, ?, ?, ?)');
            $ticket = null;
            for ($try = 0; $try < 5 && $ticket === null; $try++) {
                $candidate = generate_ticket();
                $check = $pdo->prepare('SELECT 1 FROM reports WHERE ticket_code = ?');
                $check->execute([$candidate]);
                if (!$check->fetchColumn()) {
                    $ticket = $candidate;
                }
            }
            if ($ticket === null) {
                throw new RuntimeException('Gagal membuat kode tiket unik.');
            }
            $insertReport->execute([$ticket, $reporterId, $categoryId, $channelId, $old['incident_date'], $old['chronology']]);
            $reportId = (int) $pdo->lastInsertId();

            // 3. Indikator (pakai yang sudah ada jika sama) + 4. penghubung
            $findInd = $pdo->prepare('SELECT indicator_id FROM indicators WHERE type = ? AND value = ?');
            $addInd = $pdo->prepare('INSERT INTO indicators (type, value) VALUES (?, ?)');
            $link = $pdo->prepare('INSERT INTO report_indicators (report_id, indicator_id, raw_value) VALUES (?, ?, ?)');
            foreach ($cleanIndicators as $ind) {
                $findInd->execute([$ind['type'], $ind['value']]);
                $indicatorId = $findInd->fetchColumn();
                if (!$indicatorId) {
                    $addInd->execute([$ind['type'], $ind['value']]);
                    $indicatorId = $pdo->lastInsertId();
                }
                $link->execute([$reportId, (int) $indicatorId, $ind['raw']]);
            }

            // 5. Status awal "baru" (dibuat oleh sistem, admin_id NULL)
            $pdo->prepare("INSERT INTO status_histories (report_id, status, note) VALUES (?, 'baru', NULL)")->execute([$reportId]);

            $pdo->commit();
            // Waktu kirim dicatat agar halaman tiket hanya bisa dibuka ulang sebentar (lihat terkirim.php)
            // Jumlah isian yang digabung karena sama dengan isian lain di form ini (misalnya 0812-... dan +62 812-...),
            // agar halaman tiket bisa menjelaskan kenapa indikator yang tersimpan lebih sedikit dari yang diisi.
            $_SESSION['last_ticket'] = ['code' => $ticket, 'at' => time(), 'gabung' => count($filled) - count($cleanIndicators), 'indikator' => count($cleanIndicators), 'sidik' => $sidik];
            redirect('terkirim.php');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('[LaPhish] Gagal menyimpan laporan: ' . $e->getMessage());
            $errors['sistem'] = 'Laporan gagal disimpan karena gangguan sistem. Silakan coba lagi.';
        }
    }
}

// Penanda kolom yang salah (pola is-invalid Bootstrap, sama dengan Cek dan Lacak).
// $kolom selalu nama tetap dari kode ini, bukan masukan pengguna, jadi aman dipakai sebagai id.
$kelasGalat = fn(string $kolom): string => isset($errors[$kolom]) ? ' is-invalid' : '';
$ariaGalat = fn(string $kolom): string => isset($errors[$kolom]) ? ' aria-invalid="true" aria-describedby="galat_' . $kolom . '"' : '';
$pesanGalat = fn(string $kolom): string => isset($errors[$kolom]) ? '<div class="invalid-feedback" id="galat_' . $kolom . '">' . e($errors[$kolom]) . '</div>' : '';

$pageTitle = 'Laporkan Phishing';
$activeNav = 'lapor';
require __DIR__ . '/includes/layout_publik_atas.php';
?>
<div class="container py-5" style="max-width: 800px">
    <h1 class="h3 fw-bold">Laporkan Phishing</h1>
    <p class="text-muted-lp">Kolom bertanda <span class="req">*</span> wajib diisi.</p>

    <?php if ($errors): ?>
        <div class="alert alert-err" role="alert">
            <div class="fw-semibold mb-1">Laporan belum bisa dikirim:</div>
            <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= url('lapor.php') ?>" novalidate>
        <input type="hidden" name="action" value="kirim">

        <div class="card p-4 mb-4">
            <h2 class="lp-sec mb-3"><span class="lp-no">1</span>Detail kejadian</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="channel_id">Kanal <span class="req">*</span></label>
                    <select class="form-select<?= $kelasGalat('channel_id') ?>" id="channel_id" name="channel_id" required<?= $ariaGalat('channel_id') ?>>
                        <option value="">Pilih kanal</option>
                        <?php foreach ($channels as $ch): ?>
                            <option value="<?= (int) $ch['channel_id'] ?>"<?= (string) $ch['channel_id'] === $old['channel_id'] ? ' selected' : '' ?>><?= e($ch['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= $pesanGalat('channel_id') ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="incident_date">Tanggal kejadian <span class="req">*</span></label>
                    <input type="date" class="form-control<?= $kelasGalat('incident_date') ?>" id="incident_date" name="incident_date" min="<?= $tanggalPalingAwal->format('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" value="<?= e($old['incident_date']) ?>" required<?= $ariaGalat('incident_date') ?>>
                    <?= $pesanGalat('incident_date') ?>
                    <div class="form-text">Paling lama 1 tahun yang lalu, tidak boleh di masa depan.</div>
                </div>
                <div class="col-12">
                    <label class="form-label" for="category_id">Kategori <span class="req">*</span></label>
                    <select class="form-select<?= $kelasGalat('category_id') ?>" id="category_id" name="category_id" required data-help-target="categoryHelp"<?= $ariaGalat('category_id') ?>>
                        <option value="" data-desc="Pilih jenis phishing yang paling sesuai.">Pilih kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int) $cat['category_id'] ?>" data-desc="<?= e($cat['description']) ?>"<?= (string) $cat['category_id'] === $old['category_id'] ? ' selected' : '' ?>><?= e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= $pesanGalat('category_id') ?>
                    <div class="form-text"><span id="categoryHelp">Pilih jenis phishing yang paling sesuai.</span></div>
                </div>
                <div class="col-12">
                    <label class="form-label" for="chronology">Kronologi <span class="req">*</span></label>
                    <textarea class="form-control<?= $kelasGalat('chronology') ?>" id="chronology" name="chronology" rows="3" maxlength="3000" required<?= $ariaGalat('chronology') ?> placeholder="Ceritakan singkat: pesan apa yang diterima, dari siapa, dan apa yang diminta."><?= e($old['chronology']) ?></textarea>
                    <?= $pesanGalat('chronology') ?>
                    <?php // Kronologi tampil lagi di Lacak bagi siapa pun yang memegang kode tiket, dan korban pencurian akun wajar menulis kata sandinya ?>
                    <div class="form-text">Minimal 10 karakter. Jangan tulis kata sandi, kode OTP, atau nomor identitas: kronologi bisa dibaca lagi oleh siapa pun yang memegang kode tiket.</div>
                </div>
            </div>
        </div>

        <div class="card p-4 mb-4">
            <h2 class="lp-sec mb-1"><span class="lp-no">2</span>Indikator <span class="req">*</span></h2>
            <p class="small text-muted-lp">Tempel tautan, email, atau nomor dari pesan tersebut. Minimal 1, maksimal <?= MAX_INDICATORS ?>.</p>
            <div id="indicatorRows" data-max="<?= MAX_INDICATORS ?>">
                <?php foreach (array_slice($old['indicators'], 0, MAX_INDICATORS) as $i => $row): ?>
                    <div class="row g-2 mb-2 align-items-start indicator-row">
                        <div class="col-4 col-md-3">
                            <select class="form-select" name="ind_type[]" aria-label="Jenis indikator">
                                <?php foreach (INDICATOR_TYPES as $val => $label): ?>
                                    <option value="<?= $val ?>" data-placeholder="<?= e(CONTOH_INDIKATOR[$val]) ?>"<?= $row['type'] === $val ? ' selected' : '' ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col"><input class="form-control<?= $kelasGalat('ind_' . $i) ?>" name="ind_value[]" maxlength="500" value="<?= e($row['value']) ?>" placeholder="<?= e(CONTOH_INDIKATOR[$row['type']] ?? CONTOH_INDIKATOR['url']) ?>" aria-label="Nilai indikator"<?= $ariaGalat('ind_' . $i) ?>><?= $pesanGalat('ind_' . $i) ?></div>
                        <div class="col-auto" style="width: 52px">
                            <button type="button" class="btn btn-outline-secondary remove-indicator<?= $i === 0 ? ' invisible' : '' ?>" title="Hapus baris" aria-label="Hapus baris"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div>
                <button type="button" class="btn btn-outline-primary btn-sm" id="addIndicator">Tambah indikator</button>
                <span class="small text-muted-lp ms-2"><span id="indicatorCount"><?= min(count($old['indicators']), MAX_INDICATORS) ?></span> dari <?= MAX_INDICATORS ?></span>
            </div>
        </div>

        <div class="card p-4 mb-4">
            <h2 class="lp-sec mb-1"><span class="lp-no">3</span>Identitas pelapor <span class="fw-normal text-muted-lp fs-6">(opsional)</span></h2>
            <p class="small text-muted-lp">Hanya dipakai unit TI untuk menghubungi Anda. Tidak ditampilkan di halaman publik.</p>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="name">Nama</label><input class="form-control<?= $kelasGalat('name') ?>" id="name" name="name" maxlength="100" value="<?= e($old['name']) ?>" placeholder="Boleh dikosongkan"<?= $ariaGalat('name') ?>><?= $pesanGalat('name') ?></div>
                <div class="col-md-6"><label class="form-label" for="email">Email</label><input type="email" class="form-control<?= $kelasGalat('email') ?>" id="email" name="email" maxlength="150" value="<?= e($old['email']) ?>" placeholder="Boleh dikosongkan"<?= $ariaGalat('email') ?>><?= $pesanGalat('email') ?></div>
            </div>
        </div>

        <button class="btn btn-primary btn-lg w-100" type="submit">Kirim laporan</button>
    </form>
</div>
<?php require __DIR__ . '/includes/layout_publik_bawah.php'; ?>
