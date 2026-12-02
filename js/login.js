(function () {
  if (sesiAktif()) { location.replace('dashboard.html'); return; }
  const form = document.getElementById('form-login');
  const $ = (id) => document.getElementById(id);

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const u = $('username').value.trim();
    const p = $('password').value;
    $('err-username').textContent = u ? '' : 'Username wajib diisi.';
    $('err-password').textContent = p ? '' : 'Password wajib diisi.';
    $('err-login').textContent = '';
    if (!u || !p) return;

    const akun = PETUGAS.find(x => x.username === u && x.password === p);
    if (!akun) { $('err-login').textContent = 'Username atau password salah.'; return; }
    buatSesi(akun);
    location.replace('dashboard.html');
  });
})();
