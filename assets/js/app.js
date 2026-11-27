document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('submit', () => {
      const submit = form.querySelector('button[type="submit"], button:not([type])');
      if (submit && !submit.dataset.noLoading) {
        submit.dataset.originalText = submit.textContent;
        submit.disabled = true;
        submit.textContent = 'Memproses...';
      }
    });
  });

  document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    button.addEventListener('click', () => {
      const input = document.getElementById(button.dataset.togglePassword);
      if (!input) return;
      const showing = input.type === 'password';
      input.type = showing ? 'text' : 'password';
      button.textContent = showing ? '◉̸' : '◉';
      button.setAttribute('aria-label', showing ? 'Sembunyikan password' : 'Tampilkan password');
    });
  });

  // Pilih role Admin pada halaman daftar -> tampilkan kolom kode pendaftaran Admin.
  document.querySelectorAll('[data-admin-toggle]').forEach((select) => {
    const target = document.getElementById(select.dataset.adminToggle);
    if (!target) return;
    const input = target.querySelector('input');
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

  document.querySelectorAll('[data-confirm]').forEach((element) => {
    element.addEventListener('click', (event) => {
      if (!window.confirm(element.dataset.confirm || 'Lanjutkan tindakan ini?')) {
        event.preventDefault();
      }
    });
  });
});

// Tombol yang sempat berubah menjadi "Memproses..." dipulihkan saat halaman dibuka lewat tombol Kembali.
window.addEventListener('pageshow', (event) => {
  if (!event.persisted) return;
  document.querySelectorAll('button[disabled][data-original-text]').forEach((button) => {
    button.disabled = false;
    button.textContent = button.dataset.originalText;
  });
});
