<?php
require_once __DIR__ . '/../config/app.php';
need_admin();
$id = (int)($_GET['id'] ?? 0);
$q = $pdo->prepare("SELECT 
                        c.*, 
                        u.full_name, 
                        u.email, 
                        COALESCE(f.facility_name, c.custom_facility_name) AS facility_name,
                        cat.category_name, 
                        COALESCE(NULLIF(c.reported_location, ''), f.location_detail) AS location_detail
                    FROM complaints c 
                    JOIN users u ON u.user_id = c.reporter_id
                    LEFT JOIN facilities f ON f.facility_id = c.facility_id
                    LEFT JOIN categories cat ON cat.category_id = f.category_id
                    WHERE c.complaint_id = ?");

$q->execute([$id]);
$complaint = $q->fetch();
if (!$complaint) { http_response_code(404); exit('Pengaduan tidak ditemukan.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? '';
    $note = trim($_POST['follow_up_note'] ?? '');
    $published = isset($_POST['is_published']) ? 1 : 0;
    if (!in_array($status, ['Menunggu Verifikasi', 'Diproses', 'Selesai'], true)) {
        flash('Status tidak valid.');
    } else {
        $pdo->beginTransaction();
        try {
            $update = $pdo->prepare('UPDATE complaints SET status=?, is_published=?, verified_by=?, verified_at=NOW() WHERE complaint_id=?');
            $update->execute([$status, $published, $_SESSION['user_id'], $id]);
            $history = $pdo->prepare('INSERT INTO complaint_updates (complaint_id, admin_id, status, follow_up_note, updated_at) VALUES (?, ?, ?, ?, NOW())');
            $history->execute([$id, $_SESSION['user_id'], $status, $note]);
            $pdo->commit();
            flash('Status dan catatan pengaduan berhasil diperbarui.');
            go('detail.php?id=' . $id);
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
$photos = $pdo->prepare('SELECT photo_path FROM complaint_photos WHERE complaint_id=? ORDER BY photo_id DESC');
$photos->execute([$id]);
$photoRows = $photos->fetchAll();
$history = $pdo->prepare('SELECT cu.*, u.full_name FROM complaint_updates cu JOIN users u ON u.user_id=cu.admin_id WHERE cu.complaint_id=? ORDER BY cu.updated_at DESC, cu.update_id DESC');
$history->execute([$id]);
$historyRows = $history->fetchAll();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Detail Pengaduan | INFORA</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="app-page">
<?php include __DIR__ . '/../includes/nav-user.php'; ?><main class="container"><p class="back-link-wrap"><a class="back-link" href="index.php">← Kembali ke dashboard</a></p><div class="page-heading"><div><p class="eyebrow">DETAIL PENGADUAN</p><h1><?= e($complaint['complaint_title']) ?></h1></div><span class="status <?= status_class($complaint['status']) ?>"><?= e($complaint['status']) ?></span></div><?php show_flash(); ?>
<section class="panel"><p><strong>Kategori:</strong> <?= e($complaint['category_name'] ?? '-') ?></p><p><strong>Pelapor:</strong> <?= e($complaint['full_name']) ?> (<?= e($complaint['email']) ?>)</p><p><strong>Fasilitas:</strong> <?= e($complaint['facility_name'] ?? '-') ?></p><p><strong>Lokasi:</strong> <?= e($complaint['location_detail'] ?? '-') ?></p><p><strong>Tanggal:</strong> <?= e(fmt_date($complaint['complaint_date'])) ?></p><p><strong>Publikasi:</strong> <?= $complaint['is_published'] ? 'Ditampilkan di halaman utama' : 'Belum dipublikasikan' ?></p><p><strong>Deskripsi:</strong><br><?= nl2br(e($complaint['complaint_description'])) ?></p>
<?php if ($photoRows): ?><div class="photo-grid"><?php foreach ($photoRows as $photo): ?><a href="../uploads/<?= rawurlencode(basename($photo['photo_path'])) ?>" target="_blank" rel="noopener"><img src="../uploads/<?= rawurlencode(basename($photo['photo_path'])) ?>" alt="Foto pendukung pengaduan"></a><?php endforeach; ?></div><?php endif; ?>
</section>
<section class="panel"><h2>Verifikasi dan tindak lanjut</h2><form method="post"><div class="field"><label>Status pengaduan</label><select class="control" name="status"><?php foreach (['Menunggu Verifikasi','Diproses','Selesai'] as $s): ?><option value="<?= e($s) ?>" <?= $complaint['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select></div><div class="field"><label>Catatan tindak lanjut</label><textarea class="control" name="follow_up_note" rows="4" placeholder="Tuliskan hasil verifikasi atau tindak lanjut..." required></textarea></div><label class="check-line"><input type="checkbox" name="is_published" <?= $complaint['is_published'] ? 'checked' : '' ?>> Tampilkan ringkasan pengaduan di halaman utama tanpa identitas pelapor</label><button class="btn">Simpan perubahan</button></form></section>
<section class="panel"><h2>Riwayat tindak lanjut</h2><?php foreach ($historyRows as $h): ?><article class="history-item"><strong><?= e($h['status']) ?></strong><small><?= e(fmt_date($h['updated_at'])) ?> · <?= e($h['full_name']) ?></small><p><?= nl2br(e($h['follow_up_note'])) ?></p></article><?php endforeach; ?><?php if (!$historyRows): ?><p class="muted">Belum ada riwayat.</p><?php endif; ?></section>
</main><script src="../assets/js/app.js"></script></body></html>
