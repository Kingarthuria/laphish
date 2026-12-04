<?php
/**
 * P3: Laporan terkirim (FR-03)
 * Menampilkan kode tiket laporan terakhir yang dikirim dari browser ini.
 * Kode hanya bisa dibuka ulang selama TIKET_TAMPIL_DETIK sejak laporan dikirim, lalu dihapus dari session.
 * Tujuannya: di komputer bersama (misalnya lab), pengguna berikutnya tidak bisa membuka halaman ini
 * lalu memakai kodenya di Lacak untuk membaca kronologi laporan orang lain.
 */
require __DIR__ . '/includes/init.php';

const TIKET_TAMPIL_DETIK = 600; // 10 menit

$last = $_SESSION['last_ticket'] ?? null;
$ticket = is_array($last) ? (string) ($last['code'] ?? '') : '';
$sentAt = is_array($last) ? (int) ($last['at'] ?? 0) : 0;
// Isian indikator yang digabung karena sama dengan isian lain (lihat lapor.php). 0 untuk data session lama.
$digabung = is_array($last) ? (int) ($last['gabung'] ?? 0) : 0;
$tersimpan = is_array($last) ? (int) ($last['indikator'] ?? 0) : 0;

if ($ticket === '' || time() - $sentAt > TIKET_TAMPIL_DETIK) {
    $expired = $last !== null;
    unset($_SESSION['last_ticket']);
    if ($expired) {
        flash('info', 'Halaman kode tiket hanya bisa dibuka 10 menit setelah laporan dikirim. Gunakan kode yang sudah Anda simpan di halaman Lacak.');
    }
    redirect('lapor.php');
}

$pageTitle = 'Laporan terkirim';
$activeNav = 'lapor';
require __DIR__ . '/includes/layout_publik_atas.php';
?>
<div class="container py-5 text-center">
    <div class="card mx-auto p-4 p-md-5" style="max-width: 620px">
        <h1 class="h3 fw-bold">Laporan berhasil dikirim</h1>
        <p class="text-muted-lp">Terima kasih. Simpan kode tiket berikut untuk melacak tindak lanjut laporan Anda.</p>
        <?php // Tombol Salin disembunyikan secara bawaan dan dimunculkan app.js. Tanpa JavaScript, kode disalin manual. ?>
        <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap">
            <span class="lp-ticket" id="kodeTiket"><?= e($ticket) ?></span>
            <button class="btn btn-outline-primary" type="button" data-salin="kodeTiket" data-salin-status="salinStatus" hidden>Salin kode</button>
        </div>
        <div class="small text-muted-lp mt-2" id="salinStatus" role="status"></div>
        <?php if ($digabung > 0): ?>
            <p class="small text-muted-lp mt-3 mb-0"><?= $digabung ?> isian indikator sama dengan isian lain setelah dirapikan (misalnya 0812-... dan +62 812-...), jadi disimpan satu kali. Tersimpan <?= $tersimpan ?> indikator.</p>
        <?php endif; ?>
        <div class="alert alert-warn text-start small mt-4 mb-4">
            <strong>Penting:</strong> kode tiket tidak bisa dipulihkan jika hilang. Salin atau screenshot halaman ini. Halaman ini hanya bisa dibuka ulang selama 10 menit.
        </div>
        <div class="d-flex gap-2 justify-content-center flex-wrap">
            <form method="post" action="<?= url('lacak.php') ?>">
                <input type="hidden" name="ticket" value="<?= e($ticket) ?>">
                <button class="btn btn-primary" type="submit">Lacak laporan ini</button>
            </form>
            <a class="btn btn-outline-primary" href="<?= url('index.php') ?>">Kembali ke beranda</a>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/layout_publik_bawah.php'; ?>
