<?php
require __DIR__ . '/inc/config.php';
pastikanAdmin();
if (kasirLogin() !== null) {
    redirect('dashboard.php');
}

$username = '';
$errUser = $errPass = $errLogin = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();
    $username = strtolower(trim((string) ($_POST['username'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '') {
        $errUser = 'Username wajib diisi.';
    }
    if ($password === '') {
        $errPass = 'Password wajib diisi.';
    }

    if ($errUser === '' && $errPass === '') {
        $st = db()->prepare('SELECT id, username, password_hash, nama FROM kasir WHERE username = ?');
        $st->execute([$username]);
        $row = $st->fetch();
        if ($row && password_verify($password, $row['password_hash'])) {
            masukkanKasir($row);
            redirect('dashboard.php');
        }
        $errLogin = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk | <?= e(TOKO_NAMA) ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="halaman-login">
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="i-kaos" viewBox="0 0 24 24"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></symbol>
  </svg>

  <main class="login-wrap">
    <section class="login-info" aria-label="Tentang aplikasi">
      <p class="brand"><span class="logo-kotak ikon"><svg aria-hidden="true"><use href="#i-kaos"/></svg></span> <?= e(TOKO_NAMA) ?></p>
      <h2>Catat cucian masuk, pantau sampai diambil.</h2>
      <p>Kode transaksi, berat, layanan, dan status tersimpan rapi di satu tempat.</p>
    </section>

    <section class="login-form-wrap">
      <section class="card login-card" aria-labelledby="judul-login">
        <h1 id="judul-login">Masuk sebagai kasir</h1>
        <p class="muted">Gunakan akun kasir untuk mencatat transaksi.</p>

        <form method="post" action="index.php" novalidate>
          <?= csrfField() ?>
          <label class="field">
            <span>Username</span>
            <input type="text" name="username" autocomplete="username" placeholder="admin" value="<?= e($username) ?>" aria-invalid="<?= $errUser !== '' ? 'true' : 'false' ?>" required>
            <small class="error" role="alert"><?= e($errUser) ?></small>
          </label>
          <label class="field">
            <span>Password</span>
            <input type="password" name="password" autocomplete="current-password" aria-invalid="<?= $errPass !== '' ? 'true' : 'false' ?>" required>
            <small class="error" role="alert"><?= e($errPass) ?></small>
          </label>
          <p class="error error-umum" role="alert"><?= e($errLogin) ?></p>
          <button type="submit" class="btn btn-utama btn-penuh">Masuk</button>
        </form>

        <p class="pindah">Belum punya akun? <a href="register.php">Daftar sebagai kasir</a></p>
        <p class="hint">Akun awal: <strong>admin</strong> / <strong>admin123</strong></p>
      </section>
    </section>
  </main>
</body>
</html>
