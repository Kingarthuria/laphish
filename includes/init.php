<?php
/**
 * Dimuat di baris pertama setiap halaman.
 * Menyiapkan zona waktu, session, path relatif, dan semua fungsi bantu.
 */

declare(strict_types=1);

require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/auth.php';

date_default_timezone_set(app_config()['app']['timezone'] ?? 'Asia/Jakarta');

// Halaman di folder admin/ butuh '../' untuk menuju akar aplikasi.
// Cara ini membuat aplikasi tetap berjalan walaupun nama foldernya diganti. Yang dibandingkan adalah path lengkap
// folder admin/ milik aplikasi ini, bukan hanya nama folder terakhir: jika aplikasi dipasang di folder bernama
// "admin" (misalnya htdocs/admin/), halaman publik tidak ikut dianggap halaman admin.
define('ROOT_REL', realpath(dirname($_SERVER['SCRIPT_FILENAME'])) === realpath(dirname(__DIR__) . '/admin') ? '../' : '');

// Anti-clickjacking: halaman aplikasi tidak boleh dimuat di dalam iframe situs mana pun (termasuk subdomain lain
// di domain yang sama), agar klik admin tidak bisa dikelabui lewat bingkai tersembunyi. Dua header untuk peramban lama dan baru.
header('X-Frame-Options: DENY');
header("Content-Security-Policy: frame-ancestors 'none'");

// Anti-CSRF: POST dari alamat lain ditolak sebelum session dibuka. Cookie SameSite=Lax hanya menahan situs yang
// berbeda domain; halaman lain di domain yang sama (misalnya subdomain lain di *.kampus.ac.id) tetap ikut membawa
// cookie admin. Peramban modern selalu mengirim header Origin pada POST, jadi Origin dibandingkan dengan alamat
// (host dan port) aplikasi ini. Skema (http/https) tidak dibandingkan, karena di balik proxy HTTPS server bisa
// melihat http. Tanpa header Origin (peramban sangat lama, skrip uji), perlindungannya tetap SameSite seperti sebelumnya.
// Ditolak sebelum session_start(), agar kiriman itu juga tidak membuat session baru yang menimpa cookie admin.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_ORIGIN'])) {
    $asal = parse_url((string) $_SERVER['HTTP_ORIGIN']);
    $asalHost = isset($asal['host']) ? strtolower($asal['host']) . (isset($asal['port']) ? ':' . $asal['port'] : '') : '';
    if ($asalHost === '' || $asalHost !== strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''))) {
        http_response_code(403);
        exit('<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Permintaan ditolak | LaPhish</title></head><body style="font-family:sans-serif;max-width:560px;margin:40px auto">'
            . '<h1>Permintaan ditolak</h1><p>Formulir ini dikirim dari situs lain, jadi tidak diproses. Buka LaPhish langsung lalu ulangi.</p>'
            . '<p><a href="' . e(url('index.php')) . '">Ke beranda LaPhish</a></p></body></html>');
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_name('laphish');
    session_start();
}
