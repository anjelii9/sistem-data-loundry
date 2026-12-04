<?php
require __DIR__ . '/inc/config.php';
$kasir = wajibLogin();

$id = (int) ($_GET['id'] ?? 0);
$st = db()->prepare(
    'SELECT t.*, l.nama AS layanan_nama
     FROM transaksi t JOIN layanan l ON l.id = t.layanan_id
     WHERE t.id = ?'
);
$st->execute([$id]);
$t = $st->fetch();

if (!$t) {
    http_response_code(404);
    exit('Transaksi tidak ditemukan.');
}
if (!in_array($t['status'], ['Selesai', 'Sudah Diambil'], true)) {
    exit('Struk hanya bisa dicetak setelah status transaksi Selesai.');
}

function baris(string $k, string $v): string
{
    return '<div class="b"><span>' . e($k) . '</span><span class="r">' . e($v) . '</span></div>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Struk <?= e($t['kode']) ?></title>
<style>
  @page { size: 80mm auto; margin: 4mm; }
  * { box-sizing: border-box; }
  body { margin: 0 auto; padding: 14px; max-width: 320px; background: #fff; color: #000; font: 13px/1.5 "Courier New", monospace; }
  h1 { font-size: 18px; text-align: center; margin: 0; }
  p { margin: 0; }
  .c { text-align: center; }
  hr { border: 0; border-top: 1px dashed #000; margin: 8px 0; }
  .b { display: flex; justify-content: space-between; gap: 8px; }
  .r { text-align: right; }
  .total { font-size: 15px; font-weight: 700; }
  .alamat { font-size: 11px; }
  .tombol { display: flex; gap: 8px; margin-top: 16px; }
  .tombol button { flex: 1; padding: 8px; font: inherit; cursor: pointer; }
  @media print { body { padding: 0; max-width: none; } .tombol { display: none; } }
</style>
</head>
<body>
  <h1><?= e(TOKO_NAMA) ?></h1>
  <p class="c">Struk Laundry</p>
  <hr>
  <?= baris('Kode', $t['kode']) ?>
  <?= baris('Pelanggan', $t['nama_pelanggan']) ?>
  <?= baris('Tgl masuk', tanggal($t['tanggal_masuk'])) ?>
  <?= baris('Tgl cetak', tanggal(date('Y-m-d'))) ?>
  <?= baris('Kasir', $kasir['nama']) ?>
  <hr>
  <?= baris('Layanan', $t['layanan_nama']) ?>
  <?= baris('Berat', fmtBerat($t['berat']) . ' kg') ?>
  <?= baris('Harga/kg', rupiah($t['harga_per_kg'])) ?>
  <hr>
  <div class="b total"><span>Total</span><span><?= e(rupiah($t['total'])) ?></span></div>
  <p class="c" style="margin-top:6px">Status: <?= e($t['status']) ?></p>
  <p class="c" style="margin-top:6px">Terima kasih telah mencuci di <?= e(TOKO_NAMA) ?>.</p>
  <hr>
  <p class="c alamat"><?= e(TOKO_ALAMAT) ?><?php if (TOKO_TELEPON !== ''): ?><br>Telp/WA: <?= e(TOKO_TELEPON) ?><?php endif; ?></p>
  <div class="tombol">
    <button type="button" onclick="window.print()">Cetak</button>
    <button type="button" onclick="window.close()">Tutup</button>
  </div>
  <script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 300); });</script>
</body>
</html>
