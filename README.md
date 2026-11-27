# INFORA – Sistem Informasi Pengelolaan dan Pengaduan Fasilitas Program Studi Informatika

# Progress Pengembangan Tahap 1

Tahap 1 merupakan tahap awal pengembangan website INFORA. Pada tahap ini, kegiatan difokuskan pada identifikasi kebutuhan sistem, perancangan awal database, serta penyusunan struktur direktori proyek sebagai dasar pengembangan website.

### 1. Identifikasi Kebutuhan Sistem

- Mengidentifikasi permasalahan dalam proses pengelolaan dan penyampaian pengaduan fasilitas Program Studi Informatika.
- Menentukan tujuan pengembangan website sebagai media pengelolaan fasilitas dan penyampaian pengaduan.
- Mengidentifikasi kebutuhan awal sistem yang akan dikembangkan.
- Menentukan kebutuhan pengguna yang terdiri dari administrator dan pelapor.

### 2. Perancangan Struktur Folder Proyek

Menyusun struktur direktori awal website untuk mempermudah pengelolaan file dan proses pengembangan sistem.

Struktur folder awal:

```text
Sistem-Pengaduan-Fasilitas/
│
├── admin/
├── assets/
├── auth/
├── config/
├── database/
├── docs/
├── pelapor/
├── uploads/
└── index.php
```

Keterangan:

- `admin/` : Direktori untuk kebutuhan halaman administrator.
- `assets/` : Direktori untuk file pendukung tampilan website.
- `auth/` : Direktori untuk kebutuhan autentikasi pengguna.
- `config/` : Direktori untuk konfigurasi sistem.
- `database/` : Direktori untuk dokumentasi dan file basis data.
- `docs/` : Direktori untuk dokumentasi proyek.
- `pelapor/` : Direktori untuk kebutuhan halaman pelapor.
- `uploads/` : Direktori untuk penyimpanan file yang diunggah pengguna.
- `index.php` : File utama sebagai halaman awal website.

### 3. Perancangan Database

- Menentukan rancangan awal basis data yang dibutuhkan oleh sistem.
- Menyiapkan file SQL sebagai dokumentasi struktur database.
- Menyusun rancangan tabel yang akan digunakan dalam pengelolaan data fasilitas dan pengaduan.

### 4. Inisialisasi Proyek dan Pengelolaan Versi

- Membuat repository GitHub dengan nama `Sistem-Pengaduan-Fasilitas`.
- Menghubungkan proyek lokal dengan repository GitHub.
- Melakukan commit sebagai dokumentasi perkembangan pembuatan database dan struktur awal website.

### Teknologi dan Tools yang Digunakan

- **PHP** – Bahasa pemrograman untuk pengembangan website.
- **MySQL** – Sistem manajemen basis data.
- **Visual Studio Code** – Editor kode untuk pengembangan proyek.
- **Laragon** – Lingkungan pengembangan server lokal.
- **Git dan GitHub** – Pengelolaan versi dan dokumentasi perkembangan proyek.

### Repository GitHub

[https://github.com/dnylc/Sistem-Pengaduan-Fasilitas](https://github.com/dnylc/Sistem-Pengaduan-Fasilitas)

---

**Status: Progress Tahap 1 – Identifikasi kebutuhan sistem, perancangan database, dan penyusunan struktur awal proyek.**

---

# Progress Pengembangan Tahap 2

Tahap 2 merupakan tahap lanjutan pengembangan website INFORA. Pada tahap ini, pengembangan difokuskan pada implementasi rancangan sistem yang telah disusun sebelumnya, meliputi penyempurnaan struktur proyek, implementasi database, autentikasi pengguna, pengembangan fitur utama, serta pembuatan tampilan awal website.

### 1. Penyempurnaan Struktur Folder Proyek

Melengkapi struktur direktori website untuk mendukung proses implementasi dan pengembangan fitur sistem.

Struktur folder proyek:

```text
Sistem-Pengaduan-Fasilitas/
│
├── admin/
│   ├── detail.php
│   ├── fasilitas.php
│   ├── index.php
│   └── kategori.php
│
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── images/
│   └── js/
│       └── app.js
│
├── auth/
│   ├── login.php
│   ├── logout.php
│   └── register.php
│
├── config/
│   ├── app.php
│   ├── koneksi.php
│   └── koneksi.local.php
│
├── database/
│   └── migrasi_database.sql
│
├── includes/
│   └── nav-user.php
│
├── pelapor/
│   ├── buat-pengaduan.php
│   ├── detail.php
│   └── index.php
│
├── uploads/
├── .gitignore
└── index.php
```

Keterangan:

- `admin/` : Halaman administrator untuk mengelola fasilitas, kategori, dan pengaduan.
- `assets/` : File pendukung tampilan website berupa CSS, JavaScript, dan gambar.
- `auth/` : File untuk proses login, registrasi, dan logout pengguna.
- `config/` : File konfigurasi aplikasi dan koneksi database.
- `database/` : File SQL untuk migrasi database.
- `includes/` : Komponen halaman yang digunakan kembali.
- `pelapor/` : Halaman pelapor untuk membuat dan memantau pengaduan.
- `uploads/` : Direktori penyimpanan file yang diunggah pengguna.
- `.gitignore` : Mengatur file yang tidak disertakan dalam repository Git.
- `index.php` : Halaman utama website.

### 2. Perancangan dan Implementasi Database

- Menyiapkan file SQL untuk pembuatan dan migrasi struktur database.
- Menyusun tabel yang digunakan untuk menyimpan data pengguna, kategori, fasilitas, pengaduan, foto pengaduan, dan pembaruan pengaduan.
- Menyiapkan konfigurasi koneksi database untuk lingkungan pengembangan lokal.
- Memisahkan konfigurasi database lokal agar informasi koneksi tidak disertakan dalam repository.


### 3. Implementasi Autentikasi Pengguna

Mengembangkan fitur autentikasi sebagai mekanisme akses pengguna ke dalam sistem.

Fitur yang telah dikembangkan:

- Registrasi akun pengguna.
- Login pengguna.
- Logout pengguna.
- Pengaturan akses berdasarkan peran pengguna, yaitu administrator dan pelapor.

### 4. Implementasi Fitur Utama Sistem

Pengembangan fitur utama website dibagi berdasarkan peran pengguna.

**Administrator:**

- Mengakses halaman dashboard administrator.
- Mengelola data kategori fasilitas.
- Mengelola data fasilitas.
- Melihat dan memeriksa pengaduan yang masuk.
- Melihat detail pengaduan.

**Pelapor:**

- Mengakses halaman pelapor.
- Membuat pengaduan fasilitas.
- Mengunggah foto sebagai bukti pengaduan.
- Melihat daftar pengaduan yang telah dibuat.
- Memantau detail dan status pengaduan.

### 5. Pengembangan Tampilan Website

- Menyusun tampilan halaman utama website.
- Mengembangkan tampilan menggunakan HTML, CSS, JavaScript, dan PHP.
- Menerapkan identitas aplikasi dengan nama **INFORA (Informatics Facility Reporting)**.
- Mengembangkan tampilan halaman login dan registrasi.
- Menyesuaikan tampilan dashboard administrator dan pelapor agar lebih mudah digunakan.

### 6. Penyesuaian Konfigurasi dan Keamanan Sistem

- Menyiapkan konfigurasi aplikasi pada `config/app.php`.
- Mengatur koneksi database melalui konfigurasi lokal.
- Menggunakan `.gitignore` untuk mengecualikan file konfigurasi lokal dan file unggahan pengguna dari repository.
- Menambahkan pengaturan pada direktori uploads untuk mendukung keamanan penyimpanan file.

### 7. Pengelolaan Versi Proyek

- Melanjutkan pengembangan melalui repository GitHub `Sistem-Pengaduan-Fasilitas`.
- Menggunakan branch `progress-1` untuk mendokumentasikan perkembangan pengembangan tahap kedua.
- Melakukan commit secara bertahap berdasarkan kelompok pekerjaan.
- Memisahkan commit implementasi autentikasi, fitur pengelolaan fasilitas dan pengaduan, serta pengembangan tampilan antarmuka website.

### Teknologi dan Tools yang Digunakan

- **PHP Native** – Bahasa pemrograman untuk pengembangan sisi server website.
- **MySQL** – Sistem manajemen basis data.
- **HTML** – Struktur halaman website.
- **CSS** – Pengaturan tampilan website.
- **JavaScript** – Pengembangan interaksi pada halaman website.
- **Visual Studio Code** – Editor kode untuk pengembangan proyek.
- **Laragon** – Lingkungan pengembangan server lokal.
- **Git dan GitHub** – Pengelolaan versi dan dokumentasi perkembangan proyek.

### Repository GitHub

[https://github.com/dnylc/Sistem-Pengaduan-Fasilitas]

---

**Status: Progress Tahap 2 – Implementasi autentikasi pengguna, pengembangan fitur administrator dan pelapor, konfigurasi database, serta tampilan awal website INFORA.**