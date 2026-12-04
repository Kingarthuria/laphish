<?php
/**
 * A4: Detail laporan (FR-08 Read/Delete, FR-09, FR-10)
 * POST action=status : menambah baris riwayat status (tidak pernah mengubah riwayat lama).
 * POST action=verify : verifikasi cepat indikator milik laporan ini.
 * POST action=delete : menghapus laporan; penghubung dan riwayat ikut terhapus (CASCADE). Data pelapor ikut
 *                      dihapus jika pelapor itu tidak punya laporan lain.
 */
require __DIR__ . '/../includes/init.php';
require_admin();

$pdo = db();
$id = id_input($_GET, 'id');

$stmt = $pdo->prepare(
    'SELECT r.*, c.name AS category, ch.name AS channel, rp.name AS reporter_name, rp.email AS reporter_email, s.status
     FROM reports r
     JOIN categories c ON c.category_id = r.category_id
     JOIN channels ch ON ch.channel_id = r.channel_id
     LEFT JOIN reporters rp ON rp.reporter_id = r.reporter_id
     JOIN v_report_status s ON s.report_id = r.report_id
     WHERE r.report_id = ?'
);
$stmt->execute([$id]);
$report = $stmt->fetch();
if (!$report) {
    flash('galat', 'Laporan tidak ditemukan.');
    redirect('admin/laporan.php');
}

$self = 'admin/laporan_detail.php?id=' . $id;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = teks_input($_POST, 'action');
    $admin = current_admin()['id'];
    try {
        if ($action === 'status') {
            $newStatus = teks_input($_POST, 'status');
            $note = trim(teks_input($_POST, 'note'));
            if ($newStatus === 'baru') {
                flash('galat', 'Status Baru hanya diberikan sistem saat laporan masuk. Pilih Ditinjau, Valid, atau Tidak valid.');
            } elseif (!isset(STATUS_PILIHAN_ADMIN[$newStatus])) {
                flash('galat', 'Pilih status yang tersedia.');
            } elseif (mb_strlen($note) > 1000) {
                flash('galat', 'Catatan terlalu panjang (maksimal 1.000 karakter).');
            } else {
                // Kotak centang "ikut tandai indikator" hanya berlaku untuk status akhir: Valid -> Phishing,
                // Tidak valid -> Bukan phishing. Hanya indikator yang masih "Belum" yang diubah, karena satu
                // indikator bisa dipakai laporan lain dan hasil verifikasi yang sudah ada tidak boleh tertimpa.
                $ikutMinta = !empty($_POST['ikut_indikator']);
                $vsIkut = ['valid' => 'phishing', 'tidak_valid' => 'bukan_phishing'][$newStatus] ?? null;
                // Status sama dengan status sekarang: baris riwayat hanya ditambah jika ada catatan baru untuk pelapor,
                // supaya halaman Lacak tidak berisi baris kembar tanpa keterangan.
                $sama = $newStatus === $report['status'];
                $tambahRiwayat = !$sama || $note !== '';
                if (!$tambahRiwayat && !($ikutMinta && $vsIkut)) {
                    flash('info', 'Status sudah "' . REPORT_STATUSES[$newStatus]['label'] . '", jadi tidak ada yang disimpan. Isi catatan jika ingin menambah keterangan untuk pelapor.');
                    redirect($self);
                }
                $pdo->beginTransaction();
                if ($tambahRiwayat) {
                    $pdo->prepare('INSERT INTO status_histories (report_id, status, note, admin_id) VALUES (?, ?, ?, ?)')
                        ->execute([$id, $newStatus, $note !== '' ? $note : null, $admin]);
                }
                $diubah = 0;
                if ($ikutMinta && $vsIkut) {
                    $u = $pdo->prepare(
                        "UPDATE indicators SET verification_status = ?, verified_by = ?, verified_at = NOW()
                         WHERE verification_status = 'belum'
                           AND indicator_id IN (SELECT indicator_id FROM report_indicators WHERE report_id = ?)"
                    );
                    $u->execute([$vsIkut, $admin, $id]);
                    $diubah = $u->rowCount();
                }
                $pdo->commit();
                $label = REPORT_STATUSES[$newStatus]['label'];
                $pesan = !$sama ? 'Status berhasil diubah menjadi "' . $label . '".'
                    : ($tambahRiwayat ? 'Catatan baru ditambahkan, status tetap "' . $label . '".' : 'Status tetap "' . $label . '".');
                if ($ikutMinta && $vsIkut) {
                    $pesan .= ' ' . $diubah . ' indikator ditandai "' . VERIFICATION_STATUSES[$vsIkut]['label'] . '".';
                } elseif ($ikutMinta) {
                    $pesan .= ' Indikator tidak diubah karena status baru bukan Valid atau Tidak valid.';
                }
                flash('sukses', $pesan);
            }
        } elseif ($action === 'verify') {
            $indicatorId = id_input($_POST, 'indicator_id');
            $vs = teks_input($_POST, 'verification_status');
            $owned = $pdo->prepare('SELECT 1 FROM report_indicators WHERE report_id = ? AND indicator_id = ?');
            $owned->execute([$id, $indicatorId]);
            if (!isset(VERIFICATION_STATUSES[$vs]) || !$owned->fetchColumn()) {
                flash('galat', 'Verifikasi tidak valid.');
            } else {
                // Sama dengan form indikator: pencatat verifikasi (verified_by/at) hanya berubah jika statusnya berubah.
                // Memilih status yang sama tidak menimpa siapa dan kapan indikator itu pertama kali diverifikasi.
                $u = $vs === 'belum'
                    ? $pdo->prepare('UPDATE indicators SET verification_status = ?, verified_by = NULL, verified_at = NULL WHERE indicator_id = ? AND verification_status <> ?')
                    : $pdo->prepare('UPDATE indicators SET verification_status = ?, verified_by = ' . (int) $admin . ', verified_at = NOW() WHERE indicator_id = ? AND verification_status <> ?');
                $u->execute([$vs, $indicatorId, $vs]);
                $label = VERIFICATION_STATUSES[$vs]['label'];
                flash('sukses', $u->rowCount() > 0
                    ? 'Status verifikasi indikator diperbarui menjadi "' . $label . '".'
                    : 'Status verifikasi indikator tetap "' . $label . '".');
            }
        } elseif ($action === 'delete' && !hapus_dikonfirmasi()) {
            flash('galat', 'Belum dihapus: centang "Ya, hapus" lalu tekan Hapus lagi.');
        } elseif ($action === 'delete') {
            // Nama dan email pelapor tidak disimpan lebih lama dari yang diperlukan: setelah laporannya dihapus,
            // baris pelapor ikut dihapus jika tidak dipakai laporan lain (satu email bisa punya beberapa laporan).
            $pdo->beginTransaction();
            // Indikator "Belum" yang hanya dipakai laporan ini tetap tersimpan tanpa laporan, dan Cek tetap menjawab
            // "Tercatat, masih ditinjau". Jumlahnya disebut di pesan agar admin bisa menandai atau menghapusnya.
            $sisa = $pdo->prepare(
                "SELECT COUNT(*) FROM report_indicators ri JOIN indicators i ON i.indicator_id = ri.indicator_id
                 WHERE ri.report_id = ? AND i.verification_status = 'belum'
                   AND NOT EXISTS (SELECT 1 FROM report_indicators r2 WHERE r2.indicator_id = ri.indicator_id AND r2.report_id <> ?)"
            );
            $sisa->execute([$id, $id]);
            $belumTanpaLaporan = (int) $sisa->fetchColumn();
            $pdo->prepare('DELETE FROM reports WHERE report_id = ?')->execute([$id]);
            $pelaporTerhapus = false;
            if ($report['reporter_id'] !== null) {
                $hapusPelapor = $pdo->prepare('DELETE FROM reporters WHERE reporter_id = ? AND NOT EXISTS (SELECT 1 FROM reports WHERE reporter_id = ?)');
                $hapusPelapor->execute([$report['reporter_id'], $report['reporter_id']]);
                $pelaporTerhapus = $hapusPelapor->rowCount() > 0;
            }
            $pdo->commit();
            flash('sukses', 'Laporan ' . $report['ticket_code'] . ' berhasil dihapus beserta riwayatnya'
                . ($pelaporTerhapus ? ' dan data pelapornya' : '') . '. Indikatornya tetap tersimpan.'
                . ($belumTanpaLaporan > 0 ? ' ' . $belumTanpaLaporan . ' indikator berstatus Belum kini tidak punya laporan dan masih tampil "Tercatat, masih ditinjau" di Cek. Tandai atau hapus di halaman Indikator (saring status Belum).' : ''));
            redirect(daftar_terakhir('admin/laporan.php'));
        }
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('[LaPhish] Aksi detail laporan gagal: ' . $e->getMessage());
        flash('galat', 'Perubahan gagal disimpan karena gangguan sistem.');
    }
    redirect($self);
}

$ind = $pdo->prepare(
    'SELECT i.indicator_id, i.type, i.value, i.verification_status, ri.raw_value
     FROM report_indicators ri JOIN indicators i ON i.indicator_id = ri.indicator_id
     WHERE ri.report_id = ? ORDER BY i.indicator_id'
);
$ind->execute([$id]);
$indicators = $ind->fetchAll();
// Laporan sudah berstatus akhir tetapi indikatornya belum diverifikasi: Cek masih menampilkan "masih ditinjau"
$belumDiverifikasi = count(array_filter($indicators, fn($i) => $i['verification_status'] === 'belum'));
$perluPengingat = in_array($report['status'], ['valid', 'tidak_valid'], true) && $belumDiverifikasi > 0;
// Laporan Tidak valid (misalnya dibalik dari Valid) yang indikatornya masih "Phishing": Cek tetap menampilkan
// "Terverifikasi phishing". Indikator tidak diubah otomatis, karena bisa jadi bukti laporan lain yang Valid;
// pengingat menyebut berapa yang dipakai laporan Valid lain agar admin memeriksanya dulu.
$phishingTidakValid = 0;
$dipakaiValidLain = 0;
if ($report['status'] === 'tidak_valid') {
    $idPhishing = array_column(array_filter($indicators, fn($i) => $i['verification_status'] === 'phishing'), 'indicator_id');
    $phishingTidakValid = count($idPhishing);
    if ($idPhishing) {
        $lain = $pdo->prepare(
            "SELECT COUNT(DISTINCT ri.indicator_id)
             FROM report_indicators ri JOIN v_report_status s ON s.report_id = ri.report_id
             WHERE ri.report_id <> ? AND s.status = 'valid'
               AND ri.indicator_id IN (" . implode(',', array_fill(0, count($idPhishing), '?')) . ')'
        );
        $lain->execute(array_merge([$id], $idPhishing));
        $dipakaiValidLain = (int) $lain->fetchColumn();
    }
}

$hist = $pdo->prepare(
    'SELECT h.status, h.note, h.changed_at, a.full_name
     FROM status_histories h LEFT JOIN admins a ON a.admin_id = h.admin_id
     WHERE h.report_id = ? ORDER BY h.history_id DESC'
);
$hist->execute([$id]);
$history = $hist->fetchAll();

$pageTitle = 'Laporan ' . $report['ticket_code'];
$activeMenu = 'laporan';
require __DIR__ . '/../includes/layout_admin_atas.php';
?>
<div class="small mb-2"><a href="<?= e(url(daftar_terakhir('admin/laporan.php'))) ?>" class="text-decoration-none">Kembali ke daftar laporan</a></div>
<div class="page-head">
    <h1 class="h4 fw-bold mb-0">Laporan <span class="font-monospace"><?= e($report['ticket_code']) ?></span> <span class="align-middle ms-1 lp-st-besar"><?= status_badge($report['status']) ?></span></h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-primary" href="<?= url('admin/laporan_edit.php?id=' . $id) ?>">Ubah kategori dan kanal</a>
        <form method="post" action="<?= url($self) ?>" data-confirm="Hapus laporan <?= e($report['ticket_code']) ?>? Riwayat status ikut terhapus, begitu juga data pelapor jika tidak punya laporan lain. Indikator tetap tersimpan.">
            <input type="hidden" name="action" value="delete">
            <?= kolom_konfirmasi_hapus() ?>
            <button class="btn btn-outline-danger" type="submit">Hapus</button>
        </form>
    </div>
</div>
<?php // Data pelengkap diringkas satu baris di bawah judul, agar kronologi dan indikator (bahan keputusan) yang menonjol. ?>
<dl class="lp-meta">
    <div><dt>Kategori</dt><dd><?= e($report['category']) ?></dd></div>
    <div><dt>Kanal</dt><dd><?= e($report['channel']) ?></dd></div>
    <div><dt>Kejadian</dt><dd><?= e(format_date($report['incident_date'])) ?></dd></div>
    <div><dt>Masuk</dt><dd><?= e(format_datetime($report['created_at'])) ?></dd></div>
    <?php if ($report['updated_at']): ?><div><dt>Diedit</dt><dd><?= e(format_datetime($report['updated_at'])) ?></dd></div><?php endif; ?>
    <div><dt>Pelapor</dt><dd>
        <?php if ($report['reporter_id']): ?>
            <?= e($report['reporter_name'] ?: '(tanpa nama)') ?><?php if ($report['reporter_email']): ?>, <span class="fw-normal"><?= e($report['reporter_email']) ?></span><?php endif; ?>
        <?php else: ?>Anonim<?php endif; ?>
    </dd></div>
</dl>

<?php if ($perluPengingat): ?>
    <div class="alert alert-warn small" role="status">
        Laporan ini berstatus <?= e(REPORT_STATUSES[$report['status']]['label']) ?>, tetapi <?= $belumDiverifikasi ?> indikatornya masih "Belum". Halaman Cek masih menampilkannya sebagai "Tercatat, masih ditinjau". Verifikasi di tabel Indikator di bawah.
    </div>
<?php endif; ?>
<?php if ($phishingTidakValid > 0): ?>
    <div class="alert alert-warn small" role="status">
        Laporan ini berstatus Tidak valid, tetapi <?= $phishingTidakValid ?> indikatornya masih "Phishing". Halaman Cek menampilkannya sebagai "Terverifikasi phishing". Jika memang bukan phishing, ubah di tabel Indikator di bawah.<?php if ($dipakaiValidLain > 0): ?> <?= $dipakaiValidLain ?> di antaranya juga dipakai laporan lain yang berstatus Valid.<?php endif; ?>
    </div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-3 mb-3">
            <div class="fw-bold mb-2">Kronologi</div>
            <p class="mb-0 lp-kronologi"><?= e($report['chronology']) ?></p>
        </div>

        <div class="card lp-ind-kartu">
            <div class="p-3 pb-2 fw-bold">Indikator (<?= count($indicators) ?>)</div>
            <div class="table-responsive">
                <table class="table align-middle lp-ind-tabel">
                    <thead><tr><th class="ps-3">Jenis</th><th>Nilai</th><th class="pe-3" style="width: 250px">Verifikasi cepat</th></tr></thead>
                    <tbody>
                    <?php foreach ($indicators as $i): ?>
                        <tr>
                            <td class="ps-3"><?= e(INDICATOR_TYPES[$i['type']]) ?></td>
                            <td class="lp-defang small"><?= e(defang($i['value'])) ?>
                                <?php // Teks asli pelapor hanya ditampilkan jika memuat informasi yang hilang saat dinormalisasi (misalnya bagian sebelum @). ?>
                                <?php if (teks_asli_bermakna($i['type'], $i['raw_value'], $i['value'])): ?>
                                    <div class="text-muted-lp mt-1"><span class="lp-label-asli">Ditulis pelapor:</span> <?= e(defang(refang(trim($i['raw_value'])))) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="pe-3">
                                <form method="post" action="<?= url($self) ?>" class="input-group input-group-sm">
                                    <input type="hidden" name="action" value="verify">
                                    <input type="hidden" name="indicator_id" value="<?= (int) $i['indicator_id'] ?>">
                                    <select class="form-select" name="verification_status" aria-label="Status verifikasi">
                                        <?php foreach (VERIFICATION_STATUSES as $key => $v): ?><option value="<?= $key ?>"<?= $i['verification_status'] === $key ? ' selected' : '' ?>><?= e($v['label']) ?></option><?php endforeach; ?>
                                    </select>
                                    <?php // Tombol garis: satu-satunya tombol ungu penuh di halaman ini adalah "Simpan status". ?>
                                    <button class="btn btn-outline-primary" type="submit">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="px-3 pb-3 small text-muted-lp">Catatan verifikasi bisa diisi lewat menu <a href="<?= url('admin/indikator.php') ?>">Indikator</a>.</div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card p-3 mb-3">
            <div class="fw-bold mb-2">Ubah status</div>
            <form method="post" action="<?= url($self) ?>">
                <input type="hidden" name="action" value="status">
                <label class="form-label small" for="status">Status baru <span class="req">*</span></label>
                <select class="form-select mb-2" id="status" name="status">
                    <?php foreach (STATUS_PILIHAN_ADMIN as $key => $s): ?><option value="<?= $key ?>"<?= $report['status'] === $key ? ' selected' : '' ?>><?= e($s['label']) ?></option><?php endforeach; ?>
                </select>
                <label class="form-label small" for="note">Catatan</label>
                <textarea class="form-control mb-1" id="note" name="note" rows="3" maxlength="1000"></textarea>
                <div class="form-text mb-3">Tampil ke pelapor di halaman Lacak. Jangan menulis informasi internal.</div>
                <?php if ($belumDiverifikasi > 0): ?>
                    <?php // Hanya ada jika masih ada indikator "Belum". Dengan JavaScript, hanya tampil saat status Valid atau Tidak valid dipilih. ?>
                    <div class="form-check mb-3" data-ikut-indikator="<?= $belumDiverifikasi ?>">
                        <input class="form-check-input" type="checkbox" id="ikut_indikator" name="ikut_indikator" value="1">
                        <label class="form-check-label small" for="ikut_indikator">Tandai juga <?= $belumDiverifikasi ?> indikator "Belum": Phishing jika Valid, Bukan phishing jika Tidak valid</label>
                    </div>
                <?php endif; ?>
                <button class="btn btn-primary w-100" type="submit">Simpan status</button>
            </form>
        </div>
        <div class="card p-3">
            <div class="fw-bold mb-3">Riwayat status</div>
            <div class="timeline">
                <?php foreach ($history as $h): ?>
                    <div class="item">
                        <?= status_badge($h['status']) ?>
                        <span class="small text-muted-lp ms-1"><?= e(format_datetime($h['changed_at'])) ?>, oleh <?= e($h['full_name'] ?? 'Sistem') ?></span>
                        <?php if ($h['note']): ?><div class="small mt-1"><?= e($h['note']) ?></div><?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/layout_admin_bawah.php'; ?>
