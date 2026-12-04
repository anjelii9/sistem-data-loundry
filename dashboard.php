<?php
require __DIR__ . '/inc/config.php';
$kasir = wajibLogin();
$pdo = db();

/* Daftar layanan dari database */
$layananList = $pdo->query('SELECT id, kode, nama, harga_per_kg FROM layanan ORDER BY id')->fetchAll();
$layananById = [];
foreach ($layananList as $l) {
    $layananById[(int) $l['id']] = $l;
}

/* Setelah aksi, kembali ke halaman dengan filter yang sama */
function kembaliUrl(string $qs): string
{
    $qs = (string) preg_replace('/[^\w=&%+.\-\[\]]/', '', $qs);
    parse_str($qs, $p);
    unset($p['edit']);
    return $p ? '?' . http_build_query($p) : '';
}

$err = [];
$form = null;
$adaGalat = false;

/* ---------- Aksi (POST) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();
    $aksi = (string) ($_POST['aksi'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);
    $kembali = kembaliUrl((string) ($_POST['kembali'] ?? ''));

    if ($aksi === 'simpan') {
        $form = [
            'id'         => $id,
            'kode'       => strtoupper(trim((string) ($_POST['kode'] ?? ''))),
            'nama'       => trim((string) preg_replace('/\s+/', ' ', (string) ($_POST['nama'] ?? ''))),
            'berat'      => str_replace(',', '.', trim((string) ($_POST['berat'] ?? ''))),
            'layanan_id' => (int) ($_POST['layanan_id'] ?? 0),
            'tanggal'    => (string) ($_POST['tanggal'] ?? ''),
            'status'     => (string) ($_POST['status'] ?? 'Menunggu'),
        ];
        if (!in_array($form['status'], STATUS_LIST, true)) {
            $form['status'] = 'Menunggu';
        }

        if ($form['kode'] === '') {
            $err['kode'] = 'Kode transaksi wajib diisi.';
        } elseif (!preg_match('/^LDR-\d{3,}$/', $form['kode'])) {
            $err['kode'] = 'Format kode: LDR- diikuti angka, contoh LDR-007.';
        } else {
            $st = $pdo->prepare('SELECT id FROM transaksi WHERE kode = ? AND id <> ?');
            $st->execute([$form['kode'], $id]);
            if ($st->fetchColumn()) {
                $err['kode'] = 'Kode sudah dipakai transaksi lain.';
            }
        }

        if ($form['nama'] === '') {
            $err['nama'] = 'Nama pelanggan wajib diisi.';
        } elseif (mb_strlen($form['nama']) < 3) {
            $err['nama'] = 'Nama minimal 3 karakter.';
        } elseif (mb_strlen($form['nama']) > 80) {
            $err['nama'] = 'Nama maksimal 80 karakter.';
        }

        if ($form['berat'] === '' || !is_numeric($form['berat'])) {
            $err['berat'] = 'Berat wajib diisi dengan angka.';
        } elseif ((float) $form['berat'] <= 0) {
            $err['berat'] = 'Berat harus lebih dari 0 kg.';
        } elseif ((float) $form['berat'] > 100) {
            $err['berat'] = 'Berat maksimal 100 kg.';
        }

        if (!isset($layananById[$form['layanan_id']])) {
            $err['layanan_id'] = 'Pilih jenis layanan.';
        }

        $dt = DateTime::createFromFormat('Y-m-d', $form['tanggal']);
        if ($form['tanggal'] === '' || !$dt || $dt->format('Y-m-d') !== $form['tanggal']) {
            $err['tanggal'] = 'Tanggal masuk wajib diisi dengan benar.';
        }

        if (!$err) {
            $berat = round((float) $form['berat'], 1);
            $lama = null;
            if ($id > 0) {
                $st = $pdo->prepare('SELECT id, layanan_id, harga_per_kg FROM transaksi WHERE id = ?');
                $st->execute([$id]);
                $lama = $st->fetch();
                if (!$lama) {
                    flash('galat', 'Transaksi tidak ditemukan.');
                    redirect('dashboard.php');
                }
            }
            /* Edit tanpa ganti layanan: harga lama dipertahankan */
            if ($lama && (int) $lama['layanan_id'] === $form['layanan_id']) {
                $harga = (int) $lama['harga_per_kg'];
            } else {
                $harga = (int) $layananById[$form['layanan_id']]['harga_per_kg'];
            }
            $total = (int) round($berat * $harga);

            try {
                if ($id > 0) {
                    $st = $pdo->prepare(
                        'UPDATE transaksi SET kode = ?, nama_pelanggan = ?, berat = ?, layanan_id = ?,
                         harga_per_kg = ?, total = ?, tanggal_masuk = ?, status = ? WHERE id = ?'
                    );
                    $st->execute([
                        $form['kode'], $form['nama'], $berat, $form['layanan_id'],
                        $harga, $total, $form['tanggal'], $form['status'], $id,
                    ]);
                    flash('sukses', 'Transaksi ' . $form['kode'] . ' diperbarui.');
                } else {
                    $st = $pdo->prepare(
                        'INSERT INTO transaksi (kode, nama_pelanggan, berat, layanan_id, harga_per_kg,
                         total, tanggal_masuk, status, kasir_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
                    );
                    $st->execute([
                        $form['kode'], $form['nama'], $berat, $form['layanan_id'], $harga,
                        $total, $form['tanggal'], $form['status'], $kasir['id'],
                    ]);
                    flash('sukses', 'Transaksi ' . $form['kode'] . ' tersimpan.');
                }
                redirect('dashboard.php');
            } catch (PDOException $ex) {
                if ($ex->getCode() === '23000') {
                    $err['kode'] = 'Kode sudah dipakai transaksi lain.';
                } else {
                    throw $ex;
                }
            }
        }
        $adaGalat = true;

    } elseif ($aksi === 'status') {
        $s = (string) ($_POST['status'] ?? '');
        if ($id > 0 && in_array($s, STATUS_LIST, true)) {
            $st = $pdo->prepare('UPDATE transaksi SET status = ? WHERE id = ?');
            $st->execute([$s, $id]);
            flash('sukses', 'Status diubah menjadi ' . $s . '.');
        }
        redirect('dashboard.php' . $kembali);

    } elseif ($aksi === 'ambil') {
        $s = isset($_POST['ambil']) ? 'Sudah Diambil' : 'Selesai';
        if ($id > 0) {
            $st = $pdo->prepare('UPDATE transaksi SET status = ? WHERE id = ?');
            $st->execute([$s, $id]);
            flash('sukses', 'Status diubah menjadi ' . $s . '.');
        }
        redirect('dashboard.php' . $kembali);

    } elseif ($aksi === 'hapus') {
        if ($id > 0) {
            $st = $pdo->prepare('DELETE FROM transaksi WHERE id = ?');
            $st->execute([$id]);
            flash('sukses', 'Transaksi dihapus.');
        }
        redirect('dashboard.php' . $kembali);
    }
}

/* ---------- Isi form: mode edit (GET ?edit=ID) atau transaksi baru ---------- */
if ($form === null) {
    $editId = (int) ($_GET['edit'] ?? 0);
    if ($editId > 0) {
        $st = $pdo->prepare('SELECT * FROM transaksi WHERE id = ?');
        $st->execute([$editId]);
        $r = $st->fetch();
        if ($r) {
            $form = [
                'id'         => (int) $r['id'],
                'kode'       => $r['kode'],
                'nama'       => $r['nama_pelanggan'],
                'berat'      => $r['berat'],
                'layanan_id' => (int) $r['layanan_id'],
                'tanggal'    => $r['tanggal_masuk'],
                'status'     => $r['status'],
            ];
        }
    }
}
if ($form === null) {
    $form = [
        'id' => 0, 'kode' => kodeBerikut(), 'nama' => '', 'berat' => '',
        'layanan_id' => 0, 'tanggal' => date('Y-m-d'), 'status' => 'Menunggu',
    ];
}

/* Saat edit, pratinjau total memakai harga yang tersimpan di transaksi itu */
$hargaLama = null;
if ($form['id'] > 0) {
    $st = $pdo->prepare('SELECT layanan_id, harga_per_kg FROM transaksi WHERE id = ?');
    $st->execute([$form['id']]);
    $hargaLama = $st->fetch() ?: null;
}

/* ---------- Ringkasan ---------- */
$ringkas = array_fill_keys(STATUS_LIST, 0);
$jumlahTotal = 0;
$pendapatan = 0;
foreach ($pdo->query('SELECT status, COUNT(*) AS n, COALESCE(SUM(total), 0) AS t FROM transaksi GROUP BY status') as $r) {
    $ringkas[$r['status']] = (int) $r['n'];
    $jumlahTotal += (int) $r['n'];
    $pendapatan += (int) $r['t'];
}

/* ---------- Daftar transaksi (cari + filter) ---------- */
$q = trim((string) ($_GET['q'] ?? ''));
$filter = (string) ($_GET['status'] ?? '');
$sql = 'SELECT t.*, l.nama AS layanan_nama FROM transaksi t JOIN layanan l ON l.id = t.layanan_id WHERE 1 = 1';
$par = [];
if ($q !== '') {
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $sql .= ' AND (t.kode LIKE ? OR t.nama_pelanggan LIKE ?)';
    $par[] = $like;
    $par[] = $like;
}
if (in_array($filter, STATUS_LIST, true)) {
    $sql .= ' AND t.status = ?';
    $par[] = $filter;
}
$sql .= ' ORDER BY t.id DESC LIMIT 500';
$st = $pdo->prepare($sql);
$st->execute($par);
$baris = $st->fetchAll();

$qs = (string) ($_SERVER['QUERY_STRING'] ?? '');
$pesan = ambilFlash();
$judul = 'Dashboard';

include __DIR__ . '/inc/header.php';

$kartu = [
    ['i-nota',    (string) $jumlahTotal,              'Total transaksi',  true],
    ['i-jam',     (string) $ringkas['Menunggu'],      'Menunggu',         false],
    ['i-proses',  (string) $ringkas['Diproses'],      'Diproses',         false],
    ['i-selesai', (string) $ringkas['Selesai'],       'Selesai',          false],
    ['i-paket',   (string) $ringkas['Sudah Diambil'], 'Sudah diambil',    false],
    ['i-dompet',  rupiah($pendapatan),                'Total pendapatan', true],
];
?>

  <main class="konten">
    <h1>Dashboard Penjualan Laundry</h1>

    <?php if ($pesan): ?>
      <p class="pesan pesan-<?= e($pesan['tipe']) ?>" role="status"><?= e($pesan['teks']) ?></p>
    <?php endif; ?>

    <section id="ringkasan" aria-labelledby="h-ringkasan">
      <h2 id="h-ringkasan">Ringkasan</h2>
      <ul class="ringkasan">
        <?php foreach ($kartu as [$ikon, $angka, $label, $utama]): ?>
          <li class="stat<?= $utama ? ' stat-utama' : '' ?>"><span class="ikon" aria-hidden="true"><svg><use href="#<?= e($ikon) ?>"/></svg></span><strong><?= e($angka) ?></strong><span class="label"><?= e($label) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section id="input" class="card" aria-labelledby="h-input">
      <h2 id="h-input"><?= $form['id'] > 0 ? 'Edit Transaksi' : 'Input Transaksi' ?></h2>
      <form method="post" action="dashboard.php" novalidate>
        <?= csrfField() ?>
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="id" value="<?= (int) $form['id'] ?>">
        <fieldset class="grid-form">
          <legend class="sr-only">Data transaksi laundry</legend>
          <label class="field">
            <span>Kode Transaksi</span>
            <input type="text" name="kode" placeholder="LDR-007" value="<?= e($form['kode']) ?>" aria-invalid="<?= isset($err['kode']) ? 'true' : 'false' ?>" required>
            <small class="error" role="alert"><?= e($err['kode'] ?? '') ?></small>
          </label>
          <label class="field">
            <span>Nama Pelanggan</span>
            <input type="text" name="nama" placeholder="Nama pelanggan" value="<?= e($form['nama']) ?>" aria-invalid="<?= isset($err['nama']) ? 'true' : 'false' ?>" required>
            <small class="error" role="alert"><?= e($err['nama'] ?? '') ?></small>
          </label>
          <label class="field">
            <span>Berat Pakaian (kg)</span>
            <input type="number" id="berat" name="berat" min="0.1" max="100" step="0.1" placeholder="0.0" value="<?= e($form['berat']) ?>" aria-invalid="<?= isset($err['berat']) ? 'true' : 'false' ?>" required>
            <small class="error" role="alert"><?= e($err['berat'] ?? '') ?></small>
          </label>
          <label class="field">
            <span>Jenis Layanan</span>
            <select id="layanan_id" name="layanan_id" aria-invalid="<?= isset($err['layanan_id']) ? 'true' : 'false' ?>"
              <?php if ($hargaLama): ?>data-layanan-lama="<?= (int) $hargaLama['layanan_id'] ?>" data-harga-lama="<?= (int) $hargaLama['harga_per_kg'] ?>"<?php endif; ?> required>
              <option value="" data-harga="0">-- Pilih layanan --</option>
              <?php foreach ($layananList as $l): ?>
                <option value="<?= (int) $l['id'] ?>" data-harga="<?= (int) $l['harga_per_kg'] ?>" <?= (int) $l['id'] === (int) $form['layanan_id'] ? 'selected' : '' ?>>
                  <?= e($l['nama']) ?> - <?= e(rupiah($l['harga_per_kg'])) ?>/kg
                </option>
              <?php endforeach; ?>
            </select>
            <small class="error" role="alert"><?= e($err['layanan_id'] ?? '') ?></small>
          </label>
          <label class="field">
            <span>Tanggal Masuk</span>
            <input type="date" name="tanggal" value="<?= e($form['tanggal']) ?>" aria-invalid="<?= isset($err['tanggal']) ? 'true' : 'false' ?>" required>
            <small class="error" role="alert"><?= e($err['tanggal'] ?? '') ?></small>
          </label>
          <label class="field">
            <span>Status</span>
            <select name="status">
              <?php foreach (STATUS_LIST as $s): ?>
                <option <?= $s === $form['status'] ? 'selected' : '' ?>><?= e($s) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        </fieldset>
        <p class="total-preview">Total harga: <output id="total-preview" for="berat layanan_id">Rp0</output></p>
        <p class="aksi-form">
          <button type="submit" class="btn btn-utama"><?= $form['id'] > 0 ? 'Perbarui Transaksi' : 'Simpan Transaksi' ?></button>
          <?php if ($form['id'] > 0): ?>
            <a class="btn btn-outline" href="dashboard.php<?= e(kembaliUrl($qs)) ?>#input">Batal Edit</a>
          <?php endif; ?>
        </p>
      </form>
    </section>

    <section id="transaksi" class="card" aria-labelledby="h-transaksi">
      <h2 id="h-transaksi">Daftar Transaksi</h2>
      <form class="toolbar" method="get" action="dashboard.php#transaksi" role="search">
        <label class="field">
          <span>Cari</span>
          <input type="search" name="q" placeholder="Kode atau nama pelanggan" value="<?= e($q) ?>">
        </label>
        <label class="field">
          <span>Filter Status</span>
          <select name="status">
            <option value="">Semua status</option>
            <?php foreach (STATUS_LIST as $s): ?>
              <option <?= $s === $filter ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <div class="aksi-filter">
          <button type="submit" class="btn btn-utama">Terapkan</button>
          <?php if ($q !== '' || $filter !== ''): ?>
            <a class="btn btn-outline" href="dashboard.php#transaksi">Reset</a>
          <?php endif; ?>
        </div>
      </form>

      <section class="tabel-wrap" tabindex="0" aria-label="Tabel transaksi, dapat digulir">
        <table>
          <caption class="sr-only">Daftar transaksi laundry</caption>
          <thead>
            <tr>
              <th scope="col">Kode</th>
              <th scope="col">Pelanggan</th>
              <th scope="col">Berat</th>
              <th scope="col">Layanan</th>
              <th scope="col">Total</th>
              <th scope="col">Tanggal Masuk</th>
              <th scope="col">Status</th>
              <th scope="col">Diambil</th>
              <th scope="col">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($baris as $r): ?>
              <?php $selesai = in_array($r['status'], ['Selesai', 'Sudah Diambil'], true); ?>
              <tr>
                <th scope="row" data-label="Kode"><?= e($r['kode']) ?></th>
                <td data-label="Pelanggan"><?= e($r['nama_pelanggan']) ?></td>
                <td data-label="Berat"><?= e(fmtBerat($r['berat'])) ?> kg</td>
                <td data-label="Layanan"><?= e($r['layanan_nama']) ?></td>
                <td data-label="Total"><strong><?= e(rupiah($r['total'])) ?></strong></td>
                <td data-label="Tanggal Masuk"><?= e(tanggal($r['tanggal_masuk'])) ?></td>
                <td data-label="Status">
                  <form method="post" action="dashboard.php" class="inline">
                    <?= csrfField() ?>
                    <input type="hidden" name="aksi" value="status">
                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <input type="hidden" name="kembali" value="<?= e($qs) ?>">
                    <select name="status" class="status-select <?= e(badgeKelas($r['status'])) ?>" data-otomatis aria-label="Ubah status <?= e($r['kode']) ?>">
                      <?php foreach (STATUS_LIST as $s): ?>
                        <option <?= $s === $r['status'] ? 'selected' : '' ?>><?= e($s) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <noscript><button type="submit" class="btn btn-kecil btn-outline">Ubah</button></noscript>
                  </form>
                </td>
                <td data-label="Diambil">
                  <form method="post" action="dashboard.php" class="inline">
                    <?= csrfField() ?>
                    <input type="hidden" name="aksi" value="ambil">
                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <input type="hidden" name="kembali" value="<?= e($qs) ?>">
                    <input type="checkbox" name="ambil" value="1" class="cek-ambil" data-otomatis aria-label="Sudah diambil <?= e($r['kode']) ?>" <?= $r['status'] === 'Sudah Diambil' ? 'checked' : '' ?>>
                    <noscript><button type="submit" class="btn btn-kecil btn-outline">Simpan</button></noscript>
                  </form>
                </td>
                <td data-label="Aksi">
                  <?php if ($selesai): ?>
                    <a class="btn btn-kecil btn-utama" href="struk.php?id=<?= (int) $r['id'] ?>" target="_blank" rel="noopener">Cetak Struk</a>
                  <?php endif; ?>
                  <a class="btn btn-kecil btn-outline" href="dashboard.php?edit=<?= (int) $r['id'] ?>#input">Edit</a>
                  <form method="post" action="dashboard.php" class="inline" data-konfirmasi="Hapus transaksi <?= e($r['kode']) ?> (<?= e($r['nama_pelanggan']) ?>)?">
                    <?= csrfField() ?>
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <input type="hidden" name="kembali" value="<?= e($qs) ?>">
                    <button type="submit" class="btn btn-kecil btn-bahaya">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
      <?php if (!$baris): ?>
        <p class="kosong">Tidak ada transaksi yang cocok.</p>
      <?php endif; ?>
    </section>
  </main>

<?php include __DIR__ . '/inc/footer.php'; ?>
