<?php
/* Variabel yang dipakai: $kasir (array), $judul (string), $adaGalat (bool, opsional) */
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($judul ?? 'Dashboard') ?> | <?= e(TOKO_NAMA) ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body<?= !empty($adaGalat) ? ' data-galat="1"' : '' ?>>
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="i-kaos" viewBox="0 0 24 24"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></symbol>
    <symbol id="i-nota" viewBox="0 0 24 24"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><line x1="10" x2="8" y1="9" y2="9"/></symbol>
    <symbol id="i-jam" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></symbol>
    <symbol id="i-proses" viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/></symbol>
    <symbol id="i-selesai" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></symbol>
    <symbol id="i-paket" viewBox="0 0 24 24"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></symbol>
    <symbol id="i-dompet" viewBox="0 0 24 24"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></symbol>
  </svg>

  <header class="topbar">
    <p class="brand">
      <span class="logo-kotak ikon"><svg aria-hidden="true"><use href="#i-kaos"/></svg></span>
      <?= e(TOKO_NAMA) ?>
    </p>
    <nav aria-label="Navigasi utama">
      <ul class="menu">
        <li><a href="dashboard.php#ringkasan">Ringkasan</a></li>
        <li><a href="dashboard.php#input">Input Transaksi</a></li>
        <li><a href="dashboard.php#transaksi">Daftar Transaksi</a></li>
      </ul>
    </nav>
    <div class="user">
      <span><?= e($kasir['nama']) ?></span>
      <form method="post" action="logout.php">
        <?= csrfField() ?>
        <button type="submit" class="btn btn-kecil btn-outline-putih">Keluar</button>
      </form>
    </div>
  </header>
