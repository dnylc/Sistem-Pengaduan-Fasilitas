<?php
/**
 * FUNGSI FILE: File konfigurasi aplikasi yang memuat sesi, koneksi database, fungsi bantuan, pemeriksaan hak akses, dan format data.
 * Baca bagian proses PHP untuk memahami validasi, akses database, dan alur halaman.
 */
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


/**
 * Memeriksa kata kasar pada teks pengaduan.
 * Pemeriksaan dilakukan di server agar tidak dapat dilewati dengan mengubah HTML.
 */
function mengandung_kata_kasar(string $teks): bool
{
    $daftarKataKasar = [
        'anjing', 'asu', 'bangsat', 'bajingan', 'brengsek', 'kampret',
        'goblok', 'tolol', 'kontol', 'memek', 'ngentot', 'jancuk',
        'tai', 'fuck', 'shit', 'bitch','kimak'
    ];

    foreach ($daftarKataKasar as $kata) {
        $pola = '/(?<![\\p{L}\\p{N}_])' . preg_quote($kata, '/') . '(?![\\p{L}\\p{N}_])/iu';
        if (preg_match($pola, $teks) === 1) {
            return true;
        }
    }
    return false;
}

/**
 * Status hanya boleh bergerak satu tahap ke depan.
 * Status Selesai adalah status final dan tidak dapat dibuka kembali.
 */
function validasi_perubahan_status(string $statusLama, string $statusBaru): bool
{
    $alurStatus = [
        'Menunggu Verifikasi' => 'Diproses',
        'Diproses' => 'Selesai',
    ];

    return isset($alurStatus[$statusLama])
        && $alurStatus[$statusLama] === $statusBaru;
}

/** Membuat token CSRF untuk melindungi formulir yang mengubah data. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Memastikan permintaan POST berasal dari formulir sesi pengguna yang sah. */
function csrf_valid(): bool
{
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && is_string($_POST['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}
