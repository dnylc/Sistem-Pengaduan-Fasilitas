<?php
/**
 * FUNGSI FILE: Memproses autentikasi pengguna dengan email dan password, lalu mengarahkan pengguna ke dashboard sesuai perannya.
 * Baca bagian proses PHP untuk memahami validasi, akses database, dan alur halaman.
 */
require_once __DIR__ . '/../config/app.php';
if (!empty($_SESSION['user_id'])) go(home_url('../'));
$error = '';
$selectedRole = $_POST['login_as'] ?? (($_GET['as'] ?? '') === 'admin' ? 'Admin' : 'Pelapor');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';
    $loginAs = $_POST['login_as'] ?? '';

    if ($identity === '' || $password === '') {
        $error = 'Masukkan email dan password.';
    } elseif (!in_array($loginAs, ['Admin', 'Pelapor'], true)) {
        $error = 'Pilih jenis akun yang benar.';
    } else {
        $stmt = $pdo->prepare("SELECT user_id, full_name, email, password_hash, role FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$identity]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            if ($user['role'] === $loginAs) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$user['user_id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $user['email'] ?? '';
                $_SESSION['role'] = $user['role'];
                go($user['role'] === 'Admin' ? '../admin/index.php' : '../pelapor/index.php');
            }
            $error = 'Akun ini terdaftar sebagai ' . ($user['role'] === 'Admin' ? 'Admin' : 'Pelapor (Mahasiswa/Dosen)') . '. Pilih jenis akun yang sesuai.';
        } else {
            $error = 'Email atau password tidak sesuai.';
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk | INFORA</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="auth-page"><main class="auth-layout">
<section class="auth-side"><a class="auth-brand" href="../index.php">INFORA<span>.</span></a><p class="auth-eyebrow">SISTEM INFORMASI INFORMATIKA</p>
<h1>Fasilitas terjaga, <span>aktivitas lebih nyaman.</span></h1><p class="auth-lead">Masuk untuk mengelola fasilitas atau menyampaikan pengaduan fasilitas Program Studi Informatika.</p>
<div class="auth-info"><span>i</span><div><b>Belum memiliki akun?</b><p>Mahasiswa, dosen, dan admin dapat mendaftar sendiri. Akun langsung aktif setelah pendaftaran berhasil.</p></div></div>
<a class="auth-back" href="../index.php">← Kembali ke halaman utama</a></section>
<section class="auth-card"><div class="auth-card-head"><p class="auth-eyebrow">SELAMAT DATANG KEMBALI</p><h2>Masuk ke INFORA</h2><p>Pilih jenis akun, lalu masuk menggunakan email dan password.</p></div>
<?php if ($error): ?><div class="auth-alert auth-alert-error"><?= e($error) ?></div><?php endif; ?><?php show_flash(); ?>
<form class="auth-form" method="post">
<div class="auth-role-options">
<label class="auth-role"><input type="radio" name="login_as" value="Pelapor" <?= $selectedRole === 'Pelapor' ? 'checked' : '' ?>><span><b>◎</b><div><strong>Pelapor</strong><small>Mahasiswa / Dosen</small></div></span></label>
<label class="auth-role"><input type="radio" name="login_as" value="Admin" <?= $selectedRole === 'Admin' ? 'checked' : '' ?>><span><b>▦</b><div><strong>Admin</strong><small>Administrator Prodi</small></div></span></label>
</div>
<div class="auth-field"><label for="identity">Email</label><input id="identity" name="identity" value="<?= e($_POST['identity'] ?? '') ?>" placeholder="nama@email.com" required autocomplete="username"></div>
<div class="auth-field"><label for="password">Password</label><div class="password-wrap"><input id="password" type="password" name="password" placeholder="Masukkan password" required autocomplete="current-password"><button
    class="password-toggle"
    type="button"
    data-toggle-password="password"
    aria-label="Tampilkan password"
    title="Tampilkan password"
>
    <!-- Ikon mata terbuka -->
    <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg"
         width="22" height="22" viewBox="0 0 24 24"
         fill="none" stroke="currentColor" stroke-width="2"
         stroke-linecap="round" stroke-linejoin="round">
        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>
        <circle cx="12" cy="12" r="3"/>
    </svg>

    <!-- Ikon mata dicoret -->
    <svg class="icon-eye-off" xmlns="http://www.w3.org/2000/svg"
         width="22" height="22" viewBox="0 0 24 24"
         fill="none" stroke="currentColor" stroke-width="2"
         stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 3l18 18"/>
        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
        <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a14.5 14.5 0 0 1-3 3.8"/>
        <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6"/>
    </svg>
</button></div></div>
<button class="auth-submit" type="submit">Masuk <span>→</span></button>
</form><p class="auth-switch">Belum punya akun? <a href="register.php">Daftar di sini</a></p><p class="auth-foot">INFORA · Program Studi Informatika</p></section>
</main><script src="../assets/js/app.js"></script></body></html>
