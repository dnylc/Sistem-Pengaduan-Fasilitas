<?php
require_once __DIR__ . '/../config/app.php';
need_admin();
$error = '';
$editId = (int)($_GET['edit'] ?? 0);
$conditions = ['Baik', 'Rusak Ringan', 'Rusak Berat'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'save';

    if ($action === 'delete') {
        $id = (int)($_POST['facility_id'] ?? 0);
        $used = $pdo->prepare('SELECT COUNT(*) FROM complaints WHERE facility_id = ?');
        $used->execute([$id]);
        if ((int)$used->fetchColumn() > 0) {
            flash('Fasilitas tidak dapat dihapus karena sudah dipakai pada pengaduan. Ubah kondisinya saja jika perlu.');
        } else {
            try {
                $pdo->prepare('DELETE FROM facilities WHERE facility_id = ?')->execute([$id]);
                flash('Fasilitas berhasil dihapus.');
            } catch (PDOException $e) {
                flash('Fasilitas tidak dapat dihapus.');
            }
        }
        go('fasilitas.php');
    }

    // Simpan: tambah baru (facility_id kosong) atau ubah.
    $id = (int)($_POST['facility_id'] ?? 0);
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $name = trim($_POST['facility_name'] ?? '');
    $location = trim($_POST['location_detail'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $condition = $_POST['condition_status'] ?? 'Baik';
    if (!$categoryId || $name === '' || $location === '') {
        $error = 'Kategori, nama fasilitas, dan lokasi wajib diisi.';
    } elseif (!in_array($condition, $conditions, true)) {
        $error = 'Kondisi fasilitas tidak valid.';
    } else {
        if ($id) {
            $q = $pdo->prepare('UPDATE facilities SET category_id = ?, facility_name = ?, location_detail = ?, description = ?, condition_status = ? WHERE facility_id = ?');
            $q->execute([$categoryId, $name, $location, $description, $condition, $id]);
            flash('Fasilitas berhasil diperbarui.');
        } else {
            $q = $pdo->prepare('INSERT INTO facilities (category_id, facility_name, location_detail, description, condition_status) VALUES (?, ?, ?, ?, ?)');
            $q->execute([$categoryId, $name, $location, $description, $condition]);
            flash('Fasilitas berhasil ditambahkan.');
        }
        go('fasilitas.php');
    }
    $editId = $id;
}

$editing = null;
if ($editId) {
    $e1 = $pdo->prepare('SELECT * FROM facilities WHERE facility_id = ?');
    $e1->execute([$editId]);
    $editing = $e1->fetch() ?: null;
}
$hasError = $_SERVER['REQUEST_METHOD'] === 'POST' && $error !== '';
$form = [
    'category_id' => $hasError ? (int)($_POST['category_id'] ?? 0) : (int)($editing['category_id'] ?? 0),
    'facility_name' => $hasError ? ($_POST['facility_name'] ?? '') : ($editing['facility_name'] ?? ''),
    'location_detail' => $hasError ? ($_POST['location_detail'] ?? '') : ($editing['location_detail'] ?? ''),
    'description' => $hasError ? ($_POST['description'] ?? '') : ($editing['description'] ?? ''),
    'condition_status' => $hasError ? ($_POST['condition_status'] ?? 'Baik') : ($editing['condition_status'] ?? 'Baik'),
];

$categories = $pdo->query('SELECT category_id, category_name FROM categories ORDER BY category_name')->fetchAll();
$rows = $pdo->query('SELECT f.*, c.category_name, (SELECT COUNT(*) FROM complaints k WHERE k.facility_id = f.facility_id) AS complaint_count FROM facilities f JOIN categories c ON c.category_id = f.category_id ORDER BY f.location_detail, f.facility_name')->fetchAll();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Kelola Fasilitas | INFORA</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="app-page">
<?php include __DIR__ . '/../includes/nav-user.php'; ?><main class="container"><h1>Kelola Fasilitas</h1><?php show_flash(); ?><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<section class="panel"><h2><?= $editing ? 'Ubah fasilitas' : 'Tambah fasilitas' ?></h2><form method="post" class="form-grid"><input type="hidden" name="action" value="save"><input type="hidden" name="facility_id" value="<?= $editing ? (int)$editing['facility_id'] : 0 ?>">
<div class="field"><label for="category_id">Kategori</label><select class="control" id="category_id" name="category_id" required><option value="">Pilih kategori</option><?php foreach ($categories as $c): ?><option value="<?= (int)$c['category_id'] ?>" <?= $form['category_id'] === (int)$c['category_id'] ? 'selected' : '' ?>><?= e($c['category_name']) ?></option><?php endforeach; ?></select></div>
<div class="field"><label for="facility_name">Nama fasilitas</label><input class="control" id="facility_name" name="facility_name" required maxlength="150" value="<?= e($form['facility_name']) ?>"></div>
<div class="field"><label for="location_detail">Lokasi detail</label><input class="control" id="location_detail" name="location_detail" placeholder="Contoh: Laboratorium Komputer" required maxlength="255" value="<?= e($form['location_detail']) ?>"></div>
<div class="field"><label for="condition_status">Kondisi</label><select class="control" id="condition_status" name="condition_status"><?php foreach ($conditions as $cond): ?><option <?= $form['condition_status'] === $cond ? 'selected' : '' ?>><?= e($cond) ?></option><?php endforeach; ?></select></div>
<div class="field field-wide"><label for="description">Deskripsi</label><textarea class="control" id="description" name="description"><?= e($form['description']) ?></textarea></div><div class="form-buttons"><button class="btn" type="submit"><?= $editing ? 'Simpan perubahan' : 'Simpan fasilitas' ?></button><?php if ($editing): ?><a class="btn alt" href="fasilitas.php">Batal</a><?php endif; ?></div>
</form></section>
<section class="panel"><h2>Data fasilitas</h2><div class="tablebox"><table class="table"><thead><tr><th>Nama</th><th>Kategori</th><th>Lokasi</th><th>Kondisi</th><th>Aksi</th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td><?= e($r['facility_name']) ?></td><td><?= e($r['category_name']) ?></td><td><?= e($r['location_detail']) ?></td><td><?= e($r['condition_status']) ?></td><td><div class="table-actions"><a class="btn btn-small alt" href="fasilitas.php?edit=<?= (int)$r['facility_id'] ?>">Ubah</a><form method="post"><input type="hidden" name="action" value="delete"><input type="hidden" name="facility_id" value="<?= (int)$r['facility_id'] ?>"><button class="btn btn-small danger" type="submit" data-confirm="Hapus fasilitas ini?"<?= (int)$r['complaint_count'] > 0 ? ' title="Sudah dipakai pada pengaduan"' : '' ?>>Hapus</button></form></div></td></tr><?php endforeach; ?><?php if (!$rows): ?><tr><td colspan="5" class="empty-cell">Belum ada data fasilitas.</td></tr><?php endif; ?></tbody></table></div></section>
</main><script src="../assets/js/app.js"></script></body></html>
