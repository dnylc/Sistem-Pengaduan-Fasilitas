<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/koneksi.php';

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function go(string $path): void {
    header('Location: ' . $path);
    exit;
}
function need_login(): void {
    if (empty($_SESSION['user_id'])) go('../auth/login.php');
}
function need_admin(): void {
    need_login();
    if (($_SESSION['role'] ?? '') !== 'Admin') {
        flash('Halaman tersebut khusus Admin.');
        go('../pelapor/index.php');
    }
}
function need_pelapor(): void {
    need_login();
    if (($_SESSION['role'] ?? '') !== 'Pelapor') {
        flash('Halaman tersebut khusus pelapor.');
        go('../admin/index.php');
    }
}
function flash(string $message): void {
    $_SESSION['flash'] = $message;
}
function show_flash(): void {
    if (isset($_SESSION['flash'])) {
        echo '<div class="alert">' . e($_SESSION['flash']) . '</div>';
        unset($_SESSION['flash']);
    }
}
function status_class(string $status): string {
    return match ($status) {
        'Selesai' => 'status-done',
        'Diproses' => 'status-process',
        default => 'status-wait',
    };
}

// Kode rahasia untuk mendaftar sebagai Admin lewat halaman daftar.
// Ganti nilainya sebelum website dipakai. Kosongkan ('') jika Admin boleh daftar tanpa kode.
const ADMIN_REGISTER_CODE = 'SIGAP-ADMIN-2026';

// Alamat dashboard sesuai role. $base = awalan path dari halaman pemanggil ('../' atau '').
function home_url(string $base = '../'): string {
    return $base . (($_SESSION['role'] ?? '') === 'Admin' ? 'admin/index.php' : 'pelapor/index.php');
}
function fmt_date($value): string {
    $time = strtotime((string)$value);
    return $time ? date('d M Y, H:i', $time) : '-';
}
