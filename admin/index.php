<?php
/**
 * FUNGSI FILE: Dashboard admin untuk melihat ringkasan, daftar pengaduan, pencarian, dan penyaringan berdasarkan status.
 * Baca bagian proses PHP untuk memahami validasi, akses database, dan alur halaman.
 */
require_once __DIR__ . '/../config/app.php';
need_admin();

$total = (int)$pdo->query('SELECT COUNT(*) FROM complaints')->fetchColumn();
$waiting = (int)$pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Menunggu Verifikasi'")->fetchColumn();
$progress = (int)$pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Diproses'")->fetchColumn();
$done = (int)$pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Selesai'")->fetchColumn();

// Filter status dan pencarian (opsional).
$validStatuses = ['Menunggu Verifikasi', 'Diproses', 'Selesai'];
$statusFilter = $_GET['status'] ?? '';
if (!in_array($statusFilter, $validStatuses, true)) $statusFilter = '';
$search = trim($_GET['q'] ?? '');

$where = [];
$params = [];
if ($statusFilter !== '') {
    $where[] = 'c.status = ?';
    $params[] = $statusFilter;
}

if ($search !== '') {
    $where[] = '(c.complaint_title LIKE ? OR u.full_name LIKE ? OR f.facility_name LIKE ? OR c.custom_facility_name LIKE ? OR c.reported_location LIKE ?)';
    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like, $like, $like);
}

$sql = "SELECT 
            c.complaint_id, 
            c.complaint_title, 
            c.status, 
            c.complaint_date, 
            c.is_published,
            u.full_name,
            COALESCE(f.facility_name, c.custom_facility_name) AS facility_name,
            NULLIF(c.reported_location, '') AS location_detail
        FROM complaints c
        JOIN users u ON u.user_id = c.reporter_id
        LEFT JOIN facilities f ON f.facility_id = c.facility_id"
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . ' ORDER BY c.complaint_date DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Dashboard Admin | INFORA</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="app-page"><?php include __DIR__ . '/../includes/nav-user.php'; ?>
<main class="container">
<div class="page-heading"><div><p class="eyebrow">PUSAT KENDALI</p><h1>Dashboard Admin</h1><p class="muted">Pantau dan tindak lanjuti laporan fasilitas.</p></div></div>
<?php show_flash(); ?>
<div class="stats-grid">
<div class="stat-card"><span>Total pengaduan</span><strong><?= $total ?></strong></div>
<div class="stat-card"><span>Menunggu verifikasi</span><strong><?= $waiting ?></strong></div>
<div class="stat-card"><span>Sedang diproses</span><strong><?= $progress ?></strong></div>
<div class="stat-card"><span>Selesai</span><strong><?= $done ?></strong></div>
</div>
<div class="toolbar"><a class="btn" href="fasilitas.php">Kelola fasilitas</a><a class="btn alt" href="kategori.php">Kelola kategori</a></div>
<section class="panel"><div class="panel-heading"><h2>Daftar Pengaduan</h2><span class="muted"><?= count($rows) ?> laporan<?= ($statusFilter !== '' || $search !== '') ? ' (hasil filter)' : '' ?></span></div>
<form class="filter-bar" method="get">
<div class="field"><label for="q">Cari</label><input class="control" id="q" name="q" value="<?= e($search) ?>" placeholder="Judul, pelapor, fasilitas, atau lokasi"></div>
<div class="field"><label for="status">Status</label><select class="control" id="status" name="status"><option value="">Semua status</option><?php foreach ($validStatuses as $s): ?><option value="<?= e($s) ?>" <?= $statusFilter === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select></div>
<div class="filter-actions"><button class="btn" type="submit">Terapkan</button><?php if ($statusFilter !== '' || $search !== ''): ?><a class="btn alt" href="index.php">Reset</a><?php endif; ?></div>
</form>
<div class="tablebox"><table class="table"><thead><tr><th>Judul</th><th>Pelapor</th><th>Fasilitas / Lokasi</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
<td><?= e($r['complaint_title']) ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['facility_name'] ?? '-') ?><br><small><?= e($r['location_detail'] ?? '-') ?></small></td>
<td><?= e(fmt_date($r['complaint_date'])) ?></td><td><span class="status <?= status_class($r['status']) ?>"><?= e($r['status']) ?></span><?php if ($r['is_published']): ?><br><span class="badge-pub">Dipublikasikan</span><?php endif; ?></td>
<td><a class="btn btn-small" href="detail.php?id=<?= (int)$r['complaint_id'] ?>">Periksa</a></td></tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6" class="empty-cell"><?= ($statusFilter !== '' || $search !== '') ? 'Tidak ada pengaduan yang cocok dengan filter.' : 'Belum ada pengaduan.' ?></td></tr><?php endif; ?>
</tbody></table></div></section></main><script src="../assets/js/app.js"></script></body></html>
