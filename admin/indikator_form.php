<?php
/**
 * A7: Form indikator (FR-10 Create/Update)
 * Mode tambah : jenis, nilai, status verifikasi, catatan sumber.
 * Mode edit   : jenis dan nilai dikunci; hanya status verifikasi dan catatan yang bisa diubah
 *               (aturan integritas nomor 8 di docs/02a_desain_database.md).
 *               Di bawah form ada bagian Hapus: tombolnya hanya untuk indikator yang belum dipakai laporan,
 *               selain itu ditulis alasan tidak bisa dihapus.
 */
require __DIR__ . '/../includes/init.php';
require_admin();

$pdo = db();
$id = id_input($_GET, 'id');
// ?id= yang ada tetapi bukan angka (misalnya ?id=abc atau ?id[]=1) berarti data tidak ditemukan, bukan mode Tambah.
// Tanpa ini, admin yang membuka tautan rusak mengira sedang mengedit, padahal Simpan menambah data baru.
$editing = isset($_GET['id']);
$admin = current_admin()['id'];

$item = ['type' => 'url', 'value' => '', 'verification_status' => 'belum', 'note' => '', 'verified_at' => null, 'verifier' => null];
if ($editing) {
    $stmt = $pdo->prepare('SELECT i.*, a.full_name AS verifier FROM indicators i LEFT JOIN admins a ON a.admin_id = i.verified_by WHERE i.indicator_id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if (!$item) {
        flash('galat', 'Indikator tidak ditemukan.');
        redirect('admin/indikator.php');
    }
    // Menentukan isi bagian Hapus di bawah form: hanya indikator yang belum dipakai laporan yang bisa dihapus
    $n = $pdo->prepare('SELECT COUNT(*) FROM report_indicators WHERE indicator_id = ?');
    $n->execute([$id]);
    $dipakai = (int) $n->fetchColumn();
}

$errors = [];
$existingId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vs = teks_input($_POST, 'verification_status');
    $note = trim(teks_input($_POST, 'note'));
    $item['verification_status'] = $vs;
    $item['note'] = $note;
    if (!isset(VERIFICATION_STATUSES[$vs])) {
        $errors['verification_status'] = 'Pilih status verifikasi.';
    }
    if (mb_strlen($note) > 255) {
        $errors['note'] = 'Catatan terlalu panjang (maksimal 255 karakter).';
    }

    if (!$editing) {
        $item['type'] = teks_input($_POST, 'type');
        $item['value'] = trim(teks_input($_POST, 'value'));
        if (!isset(INDICATOR_TYPES[$item['type']])) {
            $errors['type'] = 'Pilih jenis indikator.';
        } else {
            $normalized = normalize_indicator($item['type'], $item['value']);
            if ($msg = pesan_url_mirip_email($item['type'], $item['value']) ?? pesan_url_mirip_nomor($item['type'], $item['value']) ?? validate_indicator($item['type'], $normalized, $item['value'])) {
                $errors['value'] = $msg;
            } else {
                $check = $pdo->prepare('SELECT indicator_id FROM indicators WHERE type = ? AND value = ?');
                $check->execute([$item['type'], $normalized]);
                $existingId = $check->fetchColumn() ?: null;
                if ($existingId) {
                    $errors['value'] = 'Indikator ini sudah tercatat.';
                }
            }
        }
    }

    if (!$errors) {
        $verified = $vs !== 'belum';
        try {
            if ($editing) {
                // Pencatat verifikasi (verified_by/at) hanya diperbarui jika statusnya berubah,
                // dan dikosongkan jika status kembali ke "belum".
                // MySQL/MariaDB mengevaluasi SET dari kiri ke kanan, jadi kolom verified_* dihitung
                // memakai status lama sebelum verification_status diubah.
                $stmt = $pdo->prepare(
                    'UPDATE indicators SET
                        verified_by = CASE WHEN ? = 0 THEN NULL WHEN verification_status = ? THEN verified_by ELSE ? END,
                        verified_at = CASE WHEN ? = 0 THEN NULL WHEN verification_status = ? THEN verified_at ELSE NOW() END,
                        verification_status = ?, note = ?
                     WHERE indicator_id = ?'
                );
                $stmt->execute([(int) $verified, $vs, $admin, (int) $verified, $vs, $vs, $note !== '' ? $note : null, $id]);
                flash('sukses', 'Indikator berhasil diperbarui.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO indicators (type, value, verification_status, note, verified_by, verified_at) VALUES (?, ?, ?, ?, ?, ' . ($verified ? 'NOW()' : 'NULL') . ')');
                $stmt->execute([$item['type'], $normalized, $vs, $note !== '' ? $note : null, $verified ? $admin : null]);
                flash('sukses', 'Indikator berhasil ditambahkan.');
            }
            redirect(daftar_terakhir('admin/indikator.php'));
        } catch (PDOException $e) {
            error_log('[LaPhish] Simpan indikator gagal: ' . $e->getMessage());
            $errors['sistem'] = 'Indikator gagal disimpan karena gangguan sistem.';
        }
    }
}

// Mode Tambah: contoh isian dan teks bantuan mengikuti jenis yang dipilih, sama seperti Cek dan Lapor
// (assets/js/app.js menggantinya saat jenis berubah). Sebelumnya contohnya selalu URL, juga saat jenis Nomor dipilih.
$bantuanNilai = [
    'url'   => 'Nilai otomatis dinormalisasi: http/https dan www dibuang, nama domain menjadi huruf kecil. Jalur alamat tetap dibedakan huruf besar-kecilnya.',
    'email' => 'Nilai otomatis dinormalisasi: huruf kecil, dan bentuk seperti [.] atau [at] dikembalikan menjadi titik dan @.',
    'phone' => 'Nilai otomatis dinormalisasi: 0812-... disimpan 62812..., nomor luar negeri ditulis lengkap dengan tanda +. Tulis nomornya saja, tanpa keterangan.',
];
$jenisTampil = isset(INDICATOR_TYPES[$item['type']]) ? $item['type'] : 'url';

// Galat disimpan per kolom dan ditampilkan di bawah kolomnya, sama seperti form Lapor dan form kategori.
// Galat sistem tidak menunjuk kolom mana pun, jadi tampil sebagai kotak di atas form.
$kelasGalat = fn(string $kolom): string => isset($errors[$kolom]) ? ' is-invalid' : '';
$ariaGalat = fn(string $kolom): string => isset($errors[$kolom]) ? ' aria-invalid="true" aria-describedby="galat_' . $kolom . '"' : '';
$pesanGalat = fn(string $kolom): string => isset($errors[$kolom]) ? '<div class="invalid-feedback" id="galat_' . $kolom . '">' . e($errors[$kolom]) . '</div>' : '';

$pageTitle = $editing ? 'Edit indikator' : 'Tambah indikator';
$activeMenu = 'indikator';
require __DIR__ . '/../includes/layout_admin_atas.php';
?>
<div class="small mb-2"><a href="<?= e(url(daftar_terakhir('admin/indikator.php'))) ?>" class="text-decoration-none">Kembali ke daftar indikator</a></div>
<div class="page-head"><h1 class="h4 fw-bold mb-0"><?= $editing ? 'Edit Indikator' : 'Tambah Indikator' ?></h1></div>

<div class="card p-4" style="max-width: 640px">
    <?php if (isset($errors['sistem'])): ?><div class="alert alert-err small" role="alert"><?= e($errors['sistem']) ?></div><?php endif; ?>
    <form method="post" action="<?= url('admin/indikator_form.php' . ($editing ? '?id=' . $id : '')) ?>" novalidate>
        <div class="row g-3">
            <div class="col-6">
                <label class="form-label" for="type">Jenis<?= $editing ? '' : ' <span class="req">*</span>' ?></label>
                <select class="form-select<?= $kelasGalat('type') ?>" id="type" name="type"<?= $editing ? ' disabled' : ' data-cek-petunjuk' ?><?= $ariaGalat('type') ?>>
                    <?php foreach (INDICATOR_TYPES as $k => $l): ?><option value="<?= $k ?>" data-hint="<?= e($bantuanNilai[$k]) ?>" data-placeholder="<?= e(CONTOH_INDIKATOR[$k]) ?>"<?= $item['type'] === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?>
                </select>
                <?= $pesanGalat('type') ?>
            </div>
            <div class="col-6">
                <label class="form-label" for="verification_status">Verifikasi <span class="req">*</span></label>
                <select class="form-select<?= $kelasGalat('verification_status') ?>" id="verification_status" name="verification_status"<?= $ariaGalat('verification_status') ?>>
                    <?php foreach (VERIFICATION_STATUSES as $k => $v): ?><option value="<?= $k ?>"<?= $item['verification_status'] === $k ? ' selected' : '' ?>><?= e($v['label']) ?></option><?php endforeach; ?>
                </select>
                <?= $pesanGalat('verification_status') ?>
            </div>
            <div class="col-12">
                <label class="form-label" for="value">Nilai<?= $editing ? '' : ' <span class="req">*</span>' ?></label>
                <?php if ($editing): ?>
                    <input class="form-control font-monospace" id="value" value="<?= e(defang($item['value'])) ?>" disabled>
                    <div class="form-text">Jenis dan nilai tidak bisa diubah. Jika salah, tambahkan indikator baru.</div>
                <?php else: ?>
                    <input class="form-control<?= $kelasGalat('value') ?>" id="value" name="value" maxlength="500" value="<?= e($item['value']) ?>" placeholder="<?= e(CONTOH_INDIKATOR[$jenisTampil]) ?>"<?= $ariaGalat('value') ?>>
                    <?= $pesanGalat('value') ?>
                    <?php if ($existingId): ?><div class="small mt-1"><a href="<?= url('admin/indikator_form.php?id=' . (int) $existingId) ?>">Lihat data yang sudah ada</a></div><?php endif; ?>
                    <div class="form-text" id="cekHint"><?= e($bantuanNilai[$jenisTampil]) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-12">
                <label class="form-label" for="note">Catatan / sumber</label>
                <input class="form-control<?= $kelasGalat('note') ?>" id="note" name="note" maxlength="255" value="<?= e((string) $item['note']) ?>" placeholder="Contoh: peringatan resmi unit TI"<?= $ariaGalat('note') ?>>
                <?= $pesanGalat('note') ?>
            </div>
        </div>
        <?php if ($editing && $item['verified_at']): ?>
            <div class="small text-muted-lp mt-3">Diverifikasi oleh <?= e($item['verifier'] ?? '(akun dihapus)') ?> pada <?= e(format_datetime($item['verified_at'])) ?></div>
        <?php endif; ?>
        <div class="d-flex gap-2 justify-content-end mt-4">
            <a class="btn btn-outline-secondary" href="<?= e(url(daftar_terakhir('admin/indikator.php'))) ?>">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan</button>
        </div>
    </form>
    <?php if ($editing): ?>
        <?php // Hapus dipisah dari Simpan: tindakan langka yang tidak bisa dibatalkan. Pemrosesnya tetap di indikator.php. ?>
        <section class="border-top mt-4 pt-3" aria-labelledby="judulHapus">
            <h2 class="h6 fw-bold mb-1" id="judulHapus">Hapus indikator</h2>
            <?php if ($dipakai > 0): ?>
                <p class="small text-muted-lp mb-0">Dipakai <?= $dipakai ?> laporan, jadi tidak bisa dihapus. Jika ternyata aman, ubah verifikasinya menjadi Bukan phishing.</p>
            <?php else: ?>
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <p class="small text-muted-lp mb-0">Indikator ini belum dipakai laporan mana pun.</p>
                    <form method="post" action="<?= url('admin/indikator.php') ?>" data-confirm="Hapus indikator ini? Tindakan ini tidak bisa dibatalkan.">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <?= kolom_konfirmasi_hapus() ?>
                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus indikator</button>
                    </form>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/layout_admin_bawah.php'; ?>
