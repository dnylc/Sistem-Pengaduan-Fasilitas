/**
 * JAVASCRIPT UMUM INFORA
 * File ini menambahkan interaksi kecil di sisi browser tanpa menggantikan
 * proses utama yang tetap ditangani oleh PHP dan database.
 */

// Menunggu struktur HTML selesai dimuat sebelum mencari elemen halaman.
document.addEventListener('DOMContentLoaded', () => {
  // Mencegah tombol submit ditekan berkali-kali ketika form sedang diproses.
  document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('submit', () => {
      const submit = form.querySelector('button[type="submit"], button:not([type])');
      if (submit && !submit.dataset.noLoading) {
        // Simpan teks awal agar dapat dikembalikan ketika halaman dipulihkan.
        submit.dataset.originalText = submit.textContent;
        submit.disabled = true;
        submit.textContent = 'Memproses...';
      }
    });
  });

  // Mengubah tipe input password agar pengguna dapat melihat/menyembunyikannya.
 // Mengubah tipe input password dan ikon mata saat tombol diklik.
document.querySelectorAll('[data-toggle-password]').forEach((button) => {
  const input = document.getElementById(button.dataset.togglePassword);
  if (!input) return;

  button.addEventListener('click', () => {
    const showing = input.type === 'password';

    // Mengubah tipe input password.
    input.type = showing ? 'text' : 'password';

    // Mengganti ikon mata tanpa menghapus elemen SVG.
    button.classList.toggle('is-visible', showing);

    // Memperbarui keterangan tombol untuk aksesibilitas.
    button.setAttribute(
      'aria-label',
      showing ? 'Sembunyikan password' : 'Tampilkan password'
    );

    button.setAttribute(
      'title',
      showing ? 'Sembunyikan password' : 'Tampilkan password'
    );
  });
});

  // Pada formulir daftar, kolom kode admin hanya muncul jika role Admin dipilih.
  document.querySelectorAll('[data-admin-toggle]').forEach((select) => {
    const target = document.getElementById(select.dataset.adminToggle);
    if (!target) return;
    const input = target.querySelector('input');

    // Menyamakan tampilan dan aturan wajib isi dengan pilihan role saat ini.
    const sync = () => {
      const isAdmin = select.value === 'Admin';
      target.hidden = !isAdmin;
      if (input) {
        input.required = isAdmin;
        if (!isAdmin) input.value = '';
      }
    };

    select.addEventListener('change', sync);
    sync();
  });

  // Menampilkan konfirmasi sebelum pengguna menjalankan aksi yang berisiko.
  document.querySelectorAll('[data-confirm]').forEach((element) => {
    element.addEventListener('click', (event) => {
      if (!window.confirm(element.dataset.confirm || 'Lanjutkan tindakan ini?')) {
        event.preventDefault();
      }
    });
  });
});

// Ketika pengguna kembali ke halaman melalui tombol Back browser,
// pulihkan tombol submit yang sebelumnya berubah menjadi "Memproses...".
window.addEventListener('pageshow', (event) => {
  if (!event.persisted) return;
  document.querySelectorAll('button[disabled][data-original-text]').forEach((button) => {
    button.disabled = false;
    button.textContent = button.dataset.originalText;
  });
});
