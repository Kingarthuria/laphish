<?php
/**
 * Logout admin: mengakhiri session lalu kembali ke halaman login.
 */
require __DIR__ . '/../includes/init.php';

// Hanya lewat POST (tombol Keluar di menu). Membuka alamat ini lewat tautan atau GET tidak mengeluarkan admin,
// karena GET bisa dipicu situs lain (misalnya lewat gambar atau tautan) tanpa sepengetahuan admin.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/index.php');
}

logout();
// Mulai session baru (ID baru) hanya untuk membawa pesan "sudah keluar" ke halaman login
session_start();
session_regenerate_id(true);
flash('info', 'Anda sudah keluar.');
redirect('admin/login.php');
