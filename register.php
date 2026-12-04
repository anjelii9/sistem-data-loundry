<?php
require __DIR__ . '/inc/config.php';
if (kasirLogin() !== null) {
    redirect('dashboard.php');
}

$nilai = ['nama' => '', 'username' => ''];
$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();
    $nama = trim((string) preg_replace('/\s+/', ' ', (string) ($_POST['nama'] ?? '')));
    $username = strtolower(trim((string) ($_POST['username'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $konfirmasi = (string) ($_POST['konfirmasi'] ?? '');
    $nilai = ['nama' => $nama, 'username' => $username];

    if ($nama === '') {
        $err['nama'] = 'Nama lengkap wajib diisi.';
    } elseif (mb_strlen($nama) < 3) {
        $err['nama'] = 'Nama minimal 3 karakter.';
    } elseif (mb_strlen($nama) > 60) {
        $err['nama'] = 'Nama maksimal 60 karakter.';
    }

    if ($username === '') {
        $err['username'] = 'Username wajib diisi.';
    } elseif (!preg_match('/^[a-z0-9_]{4,20}$/', $username)) {
        $err['username'] = 'Username 4-20 karakter: huruf, angka, atau garis bawah.';
    } else {
        $st = db()->prepare('SELECT 1 FROM kasir WHERE username = ?');
        $st->execute([$username]);
        if ($st->fetchColumn()) {
            $err['username'] = 'Username sudah dipakai kasir lain.';
        }
    }

    if ($password === '') {
        $err['password'] = 'Password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $err['password'] = 'Password minimal 6 karakter.';
    }

    if ($konfirmasi === '') {
        $err['konfirmasi'] = 'Ulangi password kamu.';
    } elseif ($konfirmasi !== $password) {
        $err['konfirmasi'] = 'Password tidak sama.';
    }

    if (!$err) {
        try {
            $st = db()->prepare('INSERT INTO kasir (username, password_hash, nama) VALUES (?, ?, ?)');
            $st->execute([$username, password_hash($password, PASSWORD_DEFAULT), $nama]);
            masukkanKasir(['id' => (int) db()->lastInsertId(), 'username' => $username, 'nama' => $nama]);
            redirect('dashboard.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $err['username'] = 'Username sudah dipakai kasir lain.';
            } else {
                throw $ex;
            }
        }
    }
}

function salah(array $err, string $k): string
{
    return isset($err[$k]) ? 'true' : 'false';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Kasir | <?= e(TOKO_NAMA) ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="halaman-login">
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="i-kaos" viewBox="0 0 24 24"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></symbol>
  </svg>

  <main class="login-wrap">
    <section class="login-info" aria-label="Tentang pendaftaran">
      <p class="brand"><span class="logo-kotak ikon"><svg aria-hidden="true"><use href="#i-kaos"/></svg></span> <?= e(TOKO_NAMA) ?></p>
      <h2>Satu kasir, satu akun.</h2>
      <p>Nama kasir akan tercetak otomatis di setiap struk yang kamu cetak.</p>
    </section>

    <section class="login-form-wrap">
      <section class="card login-card" aria-labelledby="judul-daftar">
        <h1 id="judul-daftar">Daftar sebagai kasir</h1>
        <p class="muted">Buat username dan password milikmu sendiri.</p>

        <form method="post" action="register.php" novalidate>
          <?= csrfField() ?>
          <label class="field">
            <span>Nama lengkap</span>
            <input type="text" name="nama" autocomplete="name" placeholder="Nama yang tampil di struk" value="<?= e($nilai['nama']) ?>" aria-invalid="<?= salah($err, 'nama') ?>" required>
            <small class="error" role="alert"><?= e($err['nama'] ?? '') ?></small>
          </label>
          <label class="field">
            <span>Username</span>
            <input type="text" name="username" autocomplete="username" placeholder="huruf kecil, angka, atau _" value="<?= e($nilai['username']) ?>" aria-invalid="<?= salah($err, 'username') ?>" required>
            <small class="error" role="alert"><?= e($err['username'] ?? '') ?></small>
          </label>
          <label class="field">
            <span>Password</span>
            <input type="password" name="password" autocomplete="new-password" placeholder="minimal 6 karakter" aria-invalid="<?= salah($err, 'password') ?>" required>
            <small class="error" role="alert"><?= e($err['password'] ?? '') ?></small>
          </label>
          <label class="field">
            <span>Ulangi password</span>
            <input type="password" name="konfirmasi" autocomplete="new-password" aria-invalid="<?= salah($err, 'konfirmasi') ?>" required>
            <small class="error" role="alert"><?= e($err['konfirmasi'] ?? '') ?></small>
          </label>
          <button type="submit" class="btn btn-utama btn-penuh">Daftar dan masuk</button>
        </form>

        <p class="pindah">Sudah punya akun? <a href="index.php">Masuk</a></p>
      </section>
    </section>
  </main>
</body>
</html>
