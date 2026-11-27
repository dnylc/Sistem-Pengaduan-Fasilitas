<?php
require_once __DIR__ . '/config/app.php';
$loggedIn = !empty($_SESSION['user_id']);
// Tombol "Buat pengaduan": pelapor ke formulir, admin ke dashboard, tamu ke halaman masuk.
$startLink = !$loggedIn ? 'auth/login.php' : (($_SESSION['role'] ?? '') === 'Pelapor' ? 'pelapor/buat-pengaduan.php' : home_url(''));
$published = $pdo->query("SELECT c.complaint_title, c.complaint_description, c.status, c.complaint_date,
                                  COALESCE(NULLIF(c.reported_location, ''), f.location_detail) AS public_location,
                                  f.facility_name
                           FROM complaints c LEFT JOIN facilities f ON f.facility_id=c.facility_id
                           WHERE c.is_published=1 ORDER BY c.complaint_date DESC LIMIT 6")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INFORA | Sistem Pengaduan Fasilitas Informatika</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="brand">
        <div class="brand-logo">I</div>
        <div>
            <h2>INFORA</h2>
            <span>Informatika UNTAN</span>
        </div>
    </a>

    <nav>
        <a href="#beranda">Beranda</a>
        <a href="#tentang">Tentang</a>
        <a href="#pengaduan">Pengaduan</a>
    </nav>

    <div class="nav-buttons">
        <?php if ($loggedIn): ?>
        <a href="<?= e(home_url('')) ?>" class="btn-login">Dashboard</a>
        <a href="auth/logout.php" class="btn-register">Keluar</a>
        <?php else: ?>
        <a href="auth/login.php" class="btn-login">Masuk</a>
        <a href="auth/register.php" class="btn-register">Daftar</a>
        <?php endif; ?>
    </div>
</header>

<main>
    <section class="hero" id="beranda">
        <div class="hero-content">
            <span class="eyebrow">SISTEM INFORMASI INFORMATIKA UNTAN</span>
            <h1>Laporkan Kerusakan Fasilitas, <span>Kami Siap Menindaklanjuti.</span></h1>
            <p>
                Sampaikan pengaduan fasilitas di lingkungan Program Studi
                Informatika dengan mudah. Pantau proses penanganannya
                melalui satu platform.
            </p>
            <div class="hero-buttons">
                <a href="<?= e($startLink) ?>" class="btn-primary">Buat Pengaduan</a>
                <a href="#tentang" class="btn-outline">Pelajari INFORA</a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="visual-card">
                <div class="visual-icon">✓</div>
                <h3>Pengaduan Lebih Terarah</h3>
                <p>Laporkan fasilitas dan pantau tindak lanjutnya.</p>
                <div class="visual-line"></div>
                <div class="visual-status">
                    <span></span> Sistem Pengaduan Fasilitas
                </div>
            </div>
        </div>
    </section>

    <section class="about section" id="tentang">
        <div class="section-heading">
            <span class="eyebrow">TENTANG INFORA</span>
            <h2>Satu Platform untuk Pengelolaan Fasilitas</h2>
            <p>
                INFORA merupakan sistem informasi berbasis web yang
                membantu mahasiswa dan dosen menyampaikan pengaduan
                fasilitas serta memantau tindak lanjutnya.
            </p>
        </div>

        <div class="feature-grid">
            <article class="feature-card">
                <div class="feature-icon">01</div>
                <h3>Pengaduan Mudah</h3>
                <p>Sampaikan laporan kerusakan fasilitas melalui formulir online.</p>
            </article>

            <article class="feature-card">
                <div class="feature-icon">02</div>
                <h3>Pemantauan Status</h3>
                <p>Pantau perkembangan pengaduan dari proses verifikasi hingga selesai.</p>
            </article>

            <article class="feature-card">
                <div class="feature-icon">03</div>
                <h3>Pengelolaan Terpusat</h3>
                <p>Admin dapat mengelola data fasilitas dan menindaklanjuti laporan.</p>
            </article>
        </div>
    </section>

    <section class="complaints section" id="pengaduan">
        <div class="section-heading">
            <span class="eyebrow">INFORMASI PENGADUAN</span>
            <h2>Pantau Pengaduan Fasilitas</h2>
            <p>Informasi pengaduan yang telah dipublikasikan oleh sistem.</p>
        </div>

        <?php if ($published): ?>
        <div class="public-complaint-grid">
            <?php foreach ($published as $item): ?>
            <article class="public-complaint-card">
                <div class="public-card-top">
                    <span class="public-status <?= e(status_class($item['status'])) ?>"><?= e($item['status']) ?></span>
                    <span class="public-date"><?= e(date('d M Y', strtotime($item['complaint_date']))) ?></span>
                </div>
                <h3><?= e($item['complaint_title']) ?></h3>
                <p><?= e(mb_strimwidth($item['complaint_description'], 0, 150, '…')) ?></p>
                <div class="public-location"><span>⌖</span><?= e($item['public_location'] ?: $item['facility_name']) ?></div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state"><div class="empty-icon">i</div><h3>Belum Ada Pengaduan Dipublikasikan</h3><p>Pengaduan yang telah dipublikasikan admin akan muncul di bagian ini.</p></div>
        <?php endif; ?>
    </section>

    <section class="cta">
        <h2>Menemukan Fasilitas yang Bermasalah?</h2>
        <p>Bantu kami menjaga fasilitas Program Studi Informatika tetap berfungsi dengan baik.</p>
        <a href="<?= e($startLink) ?>" class="btn-light">Mulai Buat Pengaduan</a>
    </section>
</main>

<footer>
    <div class="footer-brand">
        <h3>INFORA</h3>
        <p>Sistem Informasi Pengelolaan dan Pengaduan Fasilitas</p>
    </div>
    <p>© 2026 Program Studi Informatika. All rights reserved.</p>
</footer>

<script src="assets/js/app.js"></script></body>
</html>
