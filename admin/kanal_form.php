<?php
/**
 * A11: Form kanal (FR-12 Create/Update)
 */
require __DIR__ . '/../includes/init.php';
require_admin();

$pdo = db();
$id = id_input($_GET, 'id');
// ?id= yang ada tetapi bukan angka (misalnya ?id=abc atau ?id[]=1) berarti data tidak ditemukan, bukan mode Tambah.
// Tanpa ini, admin yang membuka tautan rusak mengira sedang mengedit, padahal Simpan menambah data baru.
$editing = isset($_GET['id']);
$item = ['name' => ''];

if ($editing) {
    $stmt = $pdo->prepare('SELECT name FROM channels WHERE channel_id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if (!$item) {
        flash('galat', 'Kanal tidak ditemukan.');
        redirect('admin/kanal.php');
    }
}
// Nama di database (bukan isian form), untuk peringatan saat yang diedit adalah "Lainnya".
$namaAsli = $editing ? $item['name'] : '';

// Galat nama ditampilkan di bawah kolom Nama. Galat sistem tidak menunjuk kolom, jadi tampil sebagai kotak di atas form.
$error = null;
$errorSistem = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item['name'] = rapikan_nama(teks_input($_POST, 'name'));
    if ($item['name'] === '' || mb_strlen($item['name']) > 50) {
        $error = 'Nama kanal wajib diisi (maksimal 50 karakter).';
    } elseif ($namaAsli === NAMA_LAINNYA && $item['name'] !== NAMA_LAINNYA) {
        // Dulu hanya diperingatkan, dan nama "lainnya" (huruf kecil) membuat perlakuannya setengah-setengah
        $error = 'Nama "Lainnya" tidak bisa diganti.';
        $item['name'] = NAMA_LAINNYA;
    } else {
        try {
            if ($editing) {
                $pdo->prepare('UPDATE channels SET name = ? WHERE channel_id = ?')->execute([$item['name'], $id]);
                flash('sukses', 'Kanal "' . $item['name'] . '" berhasil diperbarui.');
            } else {
                $pdo->prepare('INSERT INTO channels (name) VALUES (?)')->execute([$item['name']]);
                flash('sukses', 'Kanal "' . $item['name'] . '" berhasil ditambahkan.');
            }
            redirect('admin/kanal.php');
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) {
                $error = 'Nama kanal sudah ada.';
            } else {
                error_log('[LaPhish] Simpan kanal gagal: ' . $e->getMessage());
                $errorSistem = 'Kanal gagal disimpan karena gangguan sistem.';
            }
        }
    }
}

$pageTitle = $editing ? 'Edit kanal' : 'Tambah kanal';
$activeMenu = 'kanal';
require __DIR__ . '/../includes/layout_admin_atas.php';
?>
<div class="small mb-2"><a href="<?= url('admin/kanal.php') ?>" class="text-decoration-none">Kembali ke daftar kanal</a></div>
<div class="page-head"><h1 class="h4 fw-bold mb-0"><?= $editing ? 'Edit Kanal' : 'Tambah Kanal' ?></h1></div>
<div class="card p-4" style="max-width: 480px">
    <?php if ($errorSistem): ?><div class="alert alert-err small" role="alert"><?= e($errorSistem) ?></div><?php endif; ?>
    <?php // Aplikasi mengenali "Lainnya" dari namanya (NAMA_LAINNYA), jadi namanya dikunci di sini dan ditolak di server. ?>
    <?php if ($namaAsli === NAMA_LAINNYA): ?><div class="alert alert-warn small" role="note">Ini kanal "Lainnya". Aplikasi mengenalinya dari namanya dan selalu menaruhnya paling bawah di setiap daftar, jadi namanya tidak bisa diganti.</div><?php endif; ?>
    <form method="post" action="<?= url('admin/kanal_form.php' . ($editing ? '?id=' . $id : '')) ?>" novalidate>
        <div class="mb-3">
            <label class="form-label" for="name">Nama <span class="req">*</span></label>
            <input class="form-control<?= $error ? ' is-invalid' : '' ?>" id="name" name="name" maxlength="50" value="<?= e($item['name']) ?>" required<?= $namaAsli === NAMA_LAINNYA ? ' readonly' : '' ?><?= $error ? ' aria-invalid="true" aria-describedby="galat_name"' : '' ?>>
            <?php if ($error): ?><div class="invalid-feedback" id="galat_name"><?= e($error) ?></div><?php else: ?><div class="form-text">Harus unik.</div><?php endif; ?>
        </div>
        <div class="d-flex gap-2 justify-content-end">
            <a class="btn btn-outline-secondary" href="<?= url('admin/kanal.php') ?>">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan</button>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/layout_admin_bawah.php'; ?>
