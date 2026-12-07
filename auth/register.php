<?php
/**
 * FUNGSI FILE: Menangani pendaftaran akun baru, validasi data, penyimpanan password hash, dan pemilihan peran.
 * Baca bagian proses PHP untuk memahami validasi, akses database, dan alur halaman.
 */
require_once __DIR__ . '/../config/app.php';
if (!empty($_SESSION['user_id'])) go(home_url('../'));
$error = '';
$roleOptions = ['Mahasiswa', 'Dosen', 'Admin'];
$selectedRole = $_POST['account_role'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $accountRole = $_POST['account_role'] ?? '';
    $adminCode = trim($_POST['admin_code'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '' || mb_strlen($name) > 100) {
        $error = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $error = 'Masukkan alamat email yang valid.';
    } elseif (!in_array($accountRole, $roleOptions, true)) {
        $error = 'Pilih role: Mahasiswa, Dosen, atau Admin.';
    } elseif ($accountRole === 'Admin' && ADMIN_REGISTER_CODE !== '' && !hash_equals(ADMIN_REGISTER_CODE, $adminCode)) {
        $error = 'Kode pendaftaran Admin tidak sesuai.';
    } elseif (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $error = 'Password minimal 8 karakter dan harus mengandung huruf serta angka.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        $check = $pdo->prepare('SELECT user_id FROM users WHERE email = ? LIMIT 1');
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'Email tersebut sudah terdaftar. Silakan gunakan email lain atau masuk.';
        } else {
            $isAdmin = $accountRole === 'Admin';
            try {
                $insert = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role, user_type, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
                $insert->execute([
                    $name,
                    $email,
                    password_hash($password, PASSWORD_DEFAULT),
                    $isAdmin ? 'Admin' : 'Pelapor',
                    $isAdmin ? null : $accountRole,
                ]);
                flash($isAdmin
                    ? 'Akun Admin berhasil dibuat. Masuk menggunakan email dan password kamu.'
                    : 'Pendaftaran berhasil. Akun kamu langsung aktif, silakan masuk.');
                go('login.php' . ($isAdmin ? '?as=admin' : ''));
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $error = 'Email tersebut sudah terdaftar. Silakan gunakan email lain atau masuk.';
                } else {
                    throw $e;
                }
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar Akun | INFORA</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="auth-page">
<main class="auth-layout">
  <section class="auth-side">
    <a class="auth-brand" href="../index.php">INFORA<span>.</span></a>
    <p class="auth-eyebrow">SISTEM INFORMASI INFORMATIKA</p>
    <h1>Mulai laporkan fasilitas dengan <span>lebih mudah.</span></h1>
    <p class="auth-lead">Buat akun untuk menyampaikan pengaduan fasilitas dan memantau perkembangan penanganannya.</p>
    <div class="auth-info"><span>✓</span><div><b>Akun langsung aktif</b><p>Pilih role sebagai Mahasiswa, Dosen, atau Admin. Setelah berhasil, kamu bisa langsung masuk.</p></div></div>
    <a class="auth-back" href="../index.php">← Kembali ke halaman utama</a>
  </section>
  <section class="auth-card">
    <div class="auth-card-head"><p class="auth-eyebrow">PENDAFTARAN AKUN</p><h2>Buat akun INFORA</h2><p>Isi data berikut dengan benar.</p></div>
    <?php if ($error): ?><div class="auth-alert auth-alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php show_flash(); ?>
    <form class="auth-form" method="post" autocomplete="on">
      <div class="auth-field"><label for="full_name">Nama lengkap</label><input id="full_name" name="full_name" maxlength="100" value="<?= e($_POST['full_name'] ?? '') ?>" placeholder="Nama sesuai identitas" required autocomplete="name"></div>
      <div class="auth-field"><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="nama@email.com" required autocomplete="email"></div>
      <div class="auth-field"><label for="account_role">Role</label><select id="account_role" name="account_role" data-admin-toggle="admin-code-field" required><option value="">Pilih role</option><option value="Mahasiswa" <?= $selectedRole === 'Mahasiswa' ? 'selected' : '' ?>>Mahasiswa</option><option value="Dosen" <?= $selectedRole === 'Dosen' ? 'selected' : '' ?>>Dosen</option><option value="Admin" <?= $selectedRole === 'Admin' ? 'selected' : '' ?>>Admin</option></select></div>
<?php if (ADMIN_REGISTER_CODE !== ''): ?>
      <div class="auth-field" id="admin-code-field" <?= $selectedRole === 'Admin' ? '' : 'hidden' ?>><label for="admin_code">Kode pendaftaran Admin</label><input id="admin_code" type="password" name="admin_code" placeholder="Masukkan kode dari pengelola sistem" autocomplete="off"><small>Kode ini hanya diperlukan untuk role Admin.</small></div>
<?php endif; ?>
      <div class="auth-field"><label for="password">Password</label><div class="password-wrap"><input id="password" type="password" name="password" minlength="8" placeholder="Minimal 8 karakter" required autocomplete="new-password"><button class="password-toggle" type="button" data-toggle-password="password" aria-label="Tampilkan password">◉</button></div><small>Minimal 8 karakter dan wajib mengandung huruf serta angka.</small></div>
      <div class="auth-field"><label for="confirm_password">Konfirmasi password</label><div class="password-wrap"><input id="confirm_password" type="password" name="confirm_password" minlength="8" placeholder="Ulangi password" required autocomplete="new-password"><button class="password-toggle" type="button" data-toggle-password="confirm_password" aria-label="Tampilkan konfirmasi password">◉</button></div></div>
      <button class="auth-submit" type="submit">Buat akun <span>→</span></button>
    </form>
    <p class="auth-switch">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
    <p class="auth-foot">INFORA · Program Studi Informatika</p>
  </section>
</main>
<script src="../assets/js/app.js"></script></body></html>
