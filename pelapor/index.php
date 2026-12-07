<?php
/**
 * FUNGSI FILE: Dashboard pelapor untuk melihat ringkasan dan riwayat pengaduan yang dibuat oleh akun yang sedang login.
 * Baca bagian proses PHP untuk memahami validasi, akses database, dan alur halaman.
 */
require_once __DIR__ . '/../config/app.php';
need_pelapor();
$q = $pdo->prepare("SELECT 
                        c.complaint_id, 
                        c.complaint_title, 
                        c.complaint_description, 
                        c.status, 
                        c.complaint_date,
                        COALESCE(f.facility_name, c.custom_facility_name) AS facility_name,
                        NULLIF(c.reported_location, '') AS location_detail
                    FROM complaints c 
                    LEFT JOIN facilities f ON f.facility_id = c.facility_id
                    WHERE c.reporter_id = ?
                    ORDER BY c.complaint_date DESC");

$q->execute([$_SESSION['user_id']]);
$rows = $q->fetchAll();

$count = ['Menunggu Verifikasi' => 0, 'Diproses' => 0, 'Selesai' => 0];
foreach ($rows as $r) {
    if (isset($count[$r['status']])) $count[$r['status']]++;
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Dashboard Pelapor | INFORA</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="app-page">
<?php include __DIR__ . '/../includes/nav-user.php'; ?><main class="container"><div class="page-heading"><div><p class="eyebrow">RUANG PELAPOR</p><h1>Halo, <?= e($_SESSION['full_name']) ?>!</h1><p class="muted">Pantau perkembangan pengaduan fasilitasmu.</p></div><a class="btn" href="buat-pengaduan.php">+ Buat pengaduan</a></div><?php show_flash(); ?>
<div class="stats-grid">
<div class="stat-card"><span>Total pengaduan</span><strong><?= count($rows) ?></strong></div>
<div class="stat-card"><span>Menunggu verifikasi</span><strong><?= $count['Menunggu Verifikasi'] ?></strong></div>
<div class="stat-card"><span>Sedang diproses</span><strong><?= $count['Diproses'] ?></strong></div>
<div class="stat-card"><span>Selesai</span><strong><?= $count['Selesai'] ?></strong></div>
</div>
<section class="panel"><div class="panel-heading"><h2>Riwayat Pengaduan</h2><span class="muted"><?= count($rows) ?> laporan</span></div><div class="tablebox"><table class="table"><thead><tr><th>Judul</th><th>Fasilitas / Lokasi</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['complaint_title']) ?><br><small><?= e(mb_strimwidth($r['complaint_description'], 0, 90, '…')) ?></small></td><td><?= e($r['facility_name'] ?? '-') ?><br><small><?= e($r['location_detail'] ?? '-') ?></small></td><td><?= e(fmt_date($r['complaint_date'])) ?></td><td><span class="status <?= status_class($r['status']) ?>"><?= e($r['status']) ?></span></td><td><a class="btn btn-small alt" href="detail.php?id=<?= (int)$r['complaint_id'] ?>">Lihat detail</a></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="5" class="empty-cell">Kamu belum mengirim pengaduan. <a href="buat-pengaduan.php">Buat pengaduan pertama</a>.</td></tr><?php endif; ?>
</tbody></table></div></section></main><script src="../assets/js/app.js"></script></body></html>
