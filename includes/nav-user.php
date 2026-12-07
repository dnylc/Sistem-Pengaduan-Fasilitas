<?php
/**
 * FUNGSI FILE: Komponen navigasi untuk halaman setelah login; menu yang ditampilkan menyesuaikan peran Admin atau Pelapor.
 * Baca bagian proses PHP untuk memahami validasi, akses database, dan alur halaman.
 */
 $navRole = $_SESSION['role'] ?? ''; ?>
<header class="navbar">
<a class="brand" href="../index.php"><div class="brand-logo">I</div><div><h2>INFORA</h2><span>Informatika UNTAN</span></div></a>
<nav>
<a href="../index.php">Beranda</a>
<?php if ($navRole === 'Admin'): ?>
<a href="../admin/index.php">Dashboard</a><a href="../admin/fasilitas.php">Fasilitas</a><a href="../admin/kategori.php">Kategori</a>
<?php else: ?>
<a href="../pelapor/index.php">Dashboard</a><a href="../pelapor/buat-pengaduan.php">Buat Pengaduan</a>
<?php endif; ?>
</nav>
<div class="nav-buttons"><span class="nav-user-name"><?= e($_SESSION['full_name'] ?? '') ?></span><span class="role-badge"><?= e($navRole) ?></span><a class="btn-login" href="../auth/logout.php">Keluar</a></div>
</header>
