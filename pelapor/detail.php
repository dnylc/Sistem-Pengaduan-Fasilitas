<?php
/**
 * FUNGSI FILE: Menampilkan detail pengaduan milik pelapor, termasuk status dan catatan tindak lanjut dari admin.
 * Baca bagian proses PHP untuk memahami validasi, akses database, dan alur halaman.
 */
require_once __DIR__ . '/../config/app.php';
need_pelapor();
$id = (int)($_GET['id'] ?? 0);

// Hanya pengaduan milik akun yang sedang masuk yang dapat dibuka.
$q = $pdo->prepare("SELECT c.complaint_id, c.complaint_title, c.complaint_description, c.status, c.complaint_date, c.is_published,
                           f.facility_name, cat.category_name,
                           NULLIF(c.reported_location, '') AS location_detail
                    FROM complaints c
                    LEFT JOIN facilities f ON f.facility_id = c.facility_id
                    LEFT JOIN categories cat ON cat.category_id = f.category_id
                    WHERE c.complaint_id = ? AND c.reporter_id = ?");
$q->execute([$id, $_SESSION['user_id']]);
$complaint = $q->fetch();
if (!$complaint) { http_response_code(404); exit('Pengaduan tidak ditemukan.'); }

$photos = $pdo->prepare('SELECT photo_path FROM complaint_photos WHERE complaint_id = ? ORDER BY photo_id DESC');
$photos->execute([$id]);
$photoRows = $photos->fetchAll();

$history = $pdo->prepare('SELECT status, follow_up_note, updated_at FROM complaint_updates WHERE complaint_id = ? ORDER BY updated_at DESC, update_id DESC');
$history->execute([$id]);
$historyRows = $history->fetchAll();

$steps = ['Menunggu Verifikasi', 'Diproses', 'Selesai'];
$currentStep = array_search($complaint['status'], $steps, true);
if ($currentStep === false) $currentStep = 0;
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Detail Pengaduan | INFORA</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="app-page">
<?php include __DIR__ . '/../includes/nav-user.php'; ?>
<main class="container"><p class="back-link-wrap"><a class="back-link" href="index.php">← Kembali ke dashboard</a></p>
<div class="page-heading"><div><p class="eyebrow">DETAIL PENGADUAN</p><h1><?= e($complaint['complaint_title']) ?></h1><p class="muted">Dikirim pada <?= e(fmt_date($complaint['complaint_date'])) ?></p></div><span class="status <?= status_class($complaint['status']) ?>"><?= e($complaint['status']) ?></span></div>
<?php show_flash(); ?>

<section class="panel"><h2>Progres penanganan</h2>
<ol class="progress-steps">
<?php foreach ($steps as $i => $label): ?><li class="<?= $i < $currentStep ? 'is-done' : ($i === $currentStep ? 'is-current' : '') ?>"><span class="step-dot"><?= $i < $currentStep ? '✓' : $i + 1 ?></span><span class="step-label"><?= e($label) ?></span></li><?php endforeach; ?>
</ol></section>

<section class="panel"><h2>Informasi pengaduan</h2>
<dl class="detail-list">
<dt>Kategori</dt><dd><?= e($complaint['category_name'] ?? '-') ?></dd>
<dt>Fasilitas</dt><dd><?= e($complaint['facility_name'] ?? '-') ?></dd>
<dt>Lokasi</dt><dd><?= e($complaint['location_detail'] ?? '-') ?></dd>
<dt>Deskripsi</dt><dd><?= nl2br(e($complaint['complaint_description'])) ?></dd>
<dt>Publikasi</dt><dd><?= $complaint['is_published'] ? 'Ringkasan ditampilkan di halaman utama tanpa identitasmu.' : 'Belum dipublikasikan.' ?></dd>
</dl>
<?php if ($photoRows): ?><h3 class="sub-title">Foto pendukung</h3><div class="photo-grid"><?php foreach ($photoRows as $photo): ?><a href="../uploads/<?= rawurlencode(basename($photo['photo_path'])) ?>" target="_blank" rel="noopener"><img src="../uploads/<?= rawurlencode(basename($photo['photo_path'])) ?>" alt="Foto pendukung pengaduan"></a><?php endforeach; ?></div><?php endif; ?>
</section>

<section class="panel"><h2>Tindak lanjut dari admin</h2>
<?php foreach ($historyRows as $h): ?><article class="history-item"><strong><?= e($h['status']) ?></strong><small><?= e(fmt_date($h['updated_at'])) ?> · Admin Prodi</small><?php if (trim((string)$h['follow_up_note']) !== ''): ?><p><?= nl2br(e($h['follow_up_note'])) ?></p><?php endif; ?></article><?php endforeach; ?>
<?php if (!$historyRows): ?><p class="muted">Belum ada tindak lanjut. Pengaduanmu menunggu diperiksa admin.</p><?php endif; ?>
</section>
</main><script src="../assets/js/app.js"></script></body></html>
