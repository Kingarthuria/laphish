<?php
/**
 * A9: Form kategori (FR-11 Create/Update)
 * Deskripsi tampil sebagai teks bantuan di formulir lapor publik.
 */
require __DIR__ . '/../includes/init.php';
require_admin();

$pdo = db();
$id = id_input($_GET, 'id');
// ?id= yang ada tetapi bukan angka (misalnya ?id=abc atau ?id[]=1) berarti data tidak ditemukan, bukan mode Tambah.
// Tanpa ini, admin yang membuka tautan rusak mengira sedang mengedit, padahal Simpan menambah data baru.
$editing = isset($_GET['id']);
$item = ['name' => '', 'description' => ''];

if ($editing) {
    $stmt = $pdo->prepare('SELECT name, description FROM categories WHERE category_id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if (!$item) {
        flash('galat', 'Kategori tidak ditemukan.');
        redirect('admin/kategori.php');
    }
}
// Nama di database (bukan isian form), untuk peringatan saat yang diedit adalah "Lainnya".
$namaAsli = $editing ? $item['name'] : '';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item['name'] = rapikan_nama(teks_input($_POST, 'name'));
    $item['description'] = trim(teks_input($_POST, 'description'));

    if ($item['name'] === '' || mb_strlen($item['name']) > 100) {
        $errors['name'] = 'Nama kategori wajib diisi (maksimal 100 karakter).';
    } elseif ($namaAsli === NAMA_LAINNYA && $item['name'] !== NAMA_LAINNYA) {
        // Dulu hanya diperingatkan, dan nama "lainnya" (huruf kecil) membuat perlakuannya setengah-setengah
        $errors['name'] = 'Nama "Lainnya" tidak bisa diganti. Deskripsinya tetap bisa diubah.';
        $item['name'] = NAMA_LAINNYA;
    }
    if (mb_strlen($item['description']) > 500) {
        $errors['description'] = 'Deskripsi terlalu panjang (maksimal 500 karakter).';
    }

    if (!$errors) {
        $desc = $item['description'] !== '' ? $item['description'] : null;
        try {
            if ($editing) {
                $pdo->prepare('UPDATE categories SET name = ?, description = ? WHERE category_id = ?')->execute([$item['name'], $desc, $id]);
                flash('sukses', 'Kategori "' . $item['name'] . '" berhasil diperbarui.');
            } else {
                $pdo->prepare('INSERT INTO categories (name, description) VALUES (?, ?)')->execute([$item['name'], $desc]);
                flash('sukses', 'Kategori "' . $item['name'] . '" berhasil ditambahkan.');
            }
            redirect('admin/kategori.php');
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) {
                $errors['name'] = 'Nama kategori sudah ada.';
            } else {
                error_log('[LaPhish] Simpan kategori gagal: ' . $e->getMessage());
                $errors['sistem'] = 'Kategori gagal disimpan karena gangguan sistem.';
            }
        }
    }
}

// Galat disimpan per kolom dan ditampilkan di bawah kolomnya (sama seperti form Lapor). Galat sistem tidak menunjuk
// kolom mana pun, jadi tampil sebagai kotak di atas form.
$kelasGalat = fn(string $kolom): string => isset($errors[$kolom]) ? ' is-invalid' : '';
$ariaGalat = fn(string $kolom): string => isset($errors[$kolom]) ? ' aria-invalid="true" aria-describedby="galat_' . $kolom . '"' : '';
$pesanGalat = fn(string $kolom): string => isset($errors[$kolom]) ? '<div class="invalid-feedback" id="galat_' . $kolom . '">' . e($errors[$kolom]) . '</div>' : '';

$pageTitle = $editing ? 'Edit kategori' : 'Tambah kategori';
$activeMenu = 'kategori';
require __DIR__ . '/../includes/layout_admin_atas.php';
?>
<div class="small mb-2"><a href="<?= url('admin/kategori.php') ?>" class="text-decoration-none">Kembali ke daftar kategori</a></div>
<div class="page-head"><h1 class="h4 fw-bold mb-0"><?= $editing ? 'Edit Kategori' : 'Tambah Kategori' ?></h1></div>
<div class="card p-4" style="max-width: 560px">
    <?php if (isset($errors['sistem'])): ?><div class="alert alert-err small" role="alert"><?= e($errors['sistem']) ?></div><?php endif; ?>
    <?php // Aplikasi mengenali "Lainnya" dari namanya (NAMA_LAINNYA), jadi namanya dikunci di sini dan ditolak di server. ?>
    <?php if ($namaAsli === NAMA_LAINNYA): ?><div class="alert alert-warn small" role="note">Ini kategori "Lainnya". Aplikasi mengenalinya dari namanya dan selalu menaruhnya paling bawah di setiap daftar, jadi namanya tidak bisa diganti. Deskripsinya tetap bisa diubah.</div><?php endif; ?>
    <form method="post" action="<?= url('admin/kategori_form.php' . ($editing ? '?id=' . $id : '')) ?>" novalidate>
        <div class="mb-3">
            <label class="form-label" for="name">Nama <span class="req">*</span></label>
            <input class="form-control<?= $kelasGalat('name') ?>" id="name" name="name" maxlength="100" value="<?= e($item['name']) ?>" required<?= $namaAsli === NAMA_LAINNYA ? ' readonly' : '' ?><?= $ariaGalat('name') ?>>
            <?= $pesanGalat('name') ?><?php if (!isset($errors['name'])): ?><div class="form-text">Harus unik.</div><?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label" for="description">Deskripsi</label>
            <textarea class="form-control<?= $kelasGalat('description') ?>" id="description" name="description" rows="3" maxlength="500"<?= $ariaGalat('description') ?>><?= e((string) $item['description']) ?></textarea>
            <?= $pesanGalat('description') ?>
            <div class="form-text">Tampil sebagai teks bantuan di formulir lapor.</div>
        </div>
        <div class="d-flex gap-2 justify-content-end">
            <a class="btn btn-outline-secondary" href="<?= url('admin/kategori.php') ?>">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan</button>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/layout_admin_bawah.php'; ?>
