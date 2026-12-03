(function () {
  if (sesiAktif()) { location.replace('dashboard.html'); return; }
  const $ = (id) => document.getElementById(id);
  const FIELD = ['nama', 'username', 'password', 'konfirmasi'];

  $('form-register').addEventListener('submit', (e) => {
    e.preventDefault();
    const nama = $('nama').value.trim().replace(/\s+/g, ' ');
    const username = $('username').value.trim().toLowerCase();
    const password = $('password').value;
    const konfirmasi = $('konfirmasi').value;
    const err = {};

    if (!nama) err.nama = 'Nama lengkap wajib diisi.';
    else if (nama.length < 3) err.nama = 'Nama minimal 3 karakter.';

    if (!username) err.username = 'Username wajib diisi.';
    else if (!/^[a-z0-9_]{4,20}$/.test(username)) err.username = 'Username 4-20 karakter: huruf, angka, atau garis bawah.';
    else if (usernameTerpakai(username)) err.username = 'Username sudah dipakai kasir lain.';

    if (!password) err.password = 'Password wajib diisi.';
    else if (password.length < 6) err.password = 'Password minimal 6 karakter.';

    if (!konfirmasi) err.konfirmasi = 'Ulangi password kamu.';
    else if (konfirmasi !== password) err.konfirmasi = 'Password tidak sama.';

    FIELD.forEach((f) => {
      $('err-' + f).textContent = err[f] || '';
      $(f).setAttribute('aria-invalid', err[f] ? 'true' : 'false');
    });
    if (Object.keys(err).length) return;

    const akun = { username, password, nama };
    tambahPetugas(akun);
    buatSesi(akun);
    location.replace('dashboard.html');
  });
})();