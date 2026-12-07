<?php
/**
 * FUNGSI FILE: Halaman admin untuk mengelola kategori fasilitas yang digunakan saat pelapor membuat pengaduan.
 * Baca bagian proses PHP untuk memahami validasi, akses database, dan alur halaman.
 */
require_once __DIR__ . '/../config/app.php';
need_admin();
$error = '';
$editId = (int)($_GET['edit'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lindungi aksi tambah, ubah, dan hapus kategori dari permintaan lintas situs.
    if (!csrf_valid()) {
        http_response_code(403);
        $error = 'Sesi formulir tidak valid atau sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.';
    } else {
    $action = $_POST['action'] ?? 'save';

    if ($action === 'delete') {
        $id = (int)($_POST['category_id'] ?? 0);
        $used = $pdo->prepare('SELECT COUNT(*) FROM facilities WHERE category_id = ?');
        $used->execute([$id]);
        if ((int)$used->fetchColumn() > 0) {
            flash('Kategori tidak dapat dihapus karena masih dipakai oleh fasilitas.');
        } else {
            try {
                $pdo->prepare('DELETE FROM categories WHERE category_id = ?')->execute([$id]);
                flash('Kategori berhasil dihapus.');
            } catch (PDOException $e) {
                flash('Kategori tidak dapat dihapus.');
            }
        }
        go('kategori.php');
    }

    // Simpan: tambah baru (category_id kosong) atau ubah.
    $id = (int)($_POST['category_id'] ?? 0);
    $name = trim($_POST['category_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($name === '' || mb_strlen($name) > 100) {
        $error = 'Nama kategori wajib diisi (maksimal 100 karakter).';
        $editId = $id;
    } else {
        try {
            if ($id) {
                $q = $pdo->prepare('UPDATE categories SET category_name = ?, description = ? WHERE category_id = ?');
                $q->execute([$name, $description, $id]);
                flash('Kategori berhasil diperbarui.');
            } else {
                $q = $pdo->prepare('INSERT INTO categories (category_name, description) VALUES (?, ?)');
                $q->execute([$name, $description]);
                flash('Kategori berhasil ditambahkan.');
            }
            go('kategori.php');
        } catch (PDOException $e) {
            $error = 'Nama kategori tersebut sudah tersedia.';
            $editId = $id;
        }
    }
    }
}

$editing = null;
if ($editId) {
    $e1 = $pdo->prepare('SELECT * FROM categories WHERE category_id = ?');
    $e1->execute([$editId]);
    $editing = $e1->fetch() ?: null;
}
$formName = $_SERVER['REQUEST_METHOD'] === 'POST' && $error ? ($_POST['category_name'] ?? '') : ($editing['category_name'] ?? '');
$formDesc = $_SERVER['REQUEST_METHOD'] === 'POST' && $error ? ($_POST['description'] ?? '') : ($editing['description'] ?? '');

$rows = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM facilities f WHERE f.category_id = c.category_id) AS facility_count FROM categories c ORDER BY c.category_name')->fetchAll();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Kelola Kategori | INFORA</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="app-page"><?php include __DIR__ . '/../includes/nav-user.php'; ?><main class="container"><h1>Kelola Kategori</h1><?php show_flash(); ?><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<section class="panel"><h2><?= $editing ? 'Ubah kategori' : 'Tambah kategori' ?></h2><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="category_id" value="<?= $editing ? (int)$editing['category_id'] : 0 ?>"><div class="field"><label for="category_name">Nama kategori</label><input class="control" id="category_name" name="category_name" required maxlength="100" value="<?= e($formName) ?>"></div><div class="field"><label for="description">Deskripsi</label><textarea class="control" id="description" name="description"><?= e($formDesc) ?></textarea></div><div class="form-buttons"><button class="btn" type="submit"><?= $editing ? 'Simpan perubahan' : 'Tambah kategori' ?></button><?php if ($editing): ?><a class="btn alt" href="kategori.php">Batal</a><?php endif; ?></div></form></section>
<section class="panel"><h2>Daftar kategori</h2><div class="tablebox"><table class="table"><thead><tr><th>Nama kategori</th><th>Deskripsi</th><th>Fasilitas</th><th>Aksi</th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td><?= e($r['category_name']) ?></td><td><?= e($r['description']) ?></td><td><?= (int)$r['facility_count'] ?></td><td><div class="table-actions"><a class="btn btn-small alt" href="kategori.php?edit=<?= (int)$r['category_id'] ?>">Ubah</a><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="category_id" value="<?= (int)$r['category_id'] ?>"><button class="btn btn-small danger" type="submit" data-confirm="Yakin ingin menghapus kategori <?= e($r['category_name']) ?>? Kategori yang masih digunakan oleh fasilitas tidak dapat dihapus.">Hapus</button></form></div></td></tr><?php endforeach; ?><?php if (!$rows): ?><tr><td colspan="4" class="empty-cell">Belum ada kategori.</td></tr><?php endif; ?></tbody></table></div></section>
</main><script src="../assets/js/app.js"></script></body></html>
