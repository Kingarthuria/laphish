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

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_name('laphish');
    session_start();
}
