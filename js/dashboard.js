(function () {
  const sesi = sesiAktif();
  if (!sesi) { location.replace('index.html'); return; }

  const $ = (id) => document.getElementById(id);
  let data = ambilTransaksi();
  const FIELD = ['kode', 'nama', 'berat', 'layanan', 'tanggal'];

  $('nama-petugas').textContent = sesi.nama;
  $('logout').addEventListener('click', () => { hapusSesi(); location.replace('index.html'); });

  Object.entries(LAYANAN).forEach(([k, v]) =>
    $('layanan').add(new Option(`${v.nama} - ${formatRupiah(v.harga)}/kg`, k)));
  STATUS.forEach(s => { $('status').add(new Option(s, s)); $('filter').add(new Option(s, s)); });

  const hariIni = () => new Date().toISOString().slice(0, 10);
  const badge = (s) => 'badge badge-' + s.toLowerCase().replace(/\s/g, '-');

  /* ---------- Ringkasan ---------- */
  function renderRingkasan() {
    $('sum-total').textContent = data.length;
    STATUS.forEach((s, i) => { $('sum-' + i).textContent = data.filter(t => t.status === s).length; });
    $('sum-pendapatan').textContent = formatRupiah(data.reduce((a, t) => a + t.total, 0));
  }

  /* ---------- Tabel ---------- */
  function renderTabel() {
    const q = $('cari').value.trim().toLowerCase();
    const f = $('filter').value;
    const hasil = data.filter(t =>
      (!f || t.status === f) &&
      (t.kode.toLowerCase().includes(q) || t.nama.toLowerCase().includes(q)));

    $('tbody').innerHTML = hasil.map(t => `
      <tr>
        <th scope="row" data-label="Kode">${esc(t.kode)}</th>
        <td data-label="Pelanggan">${esc(t.nama)}</td>
        <td data-label="Berat">${t.berat} kg</td>
        <td data-label="Layanan">${esc(LAYANAN[t.layanan].nama)}</td>
        <td data-label="Total"><strong>${formatRupiah(t.total)}</strong></td>
        <td data-label="Tanggal Masuk">${formatTanggal(t.tanggal)}</td>
        <td data-label="Status">
          <select class="status-select ${badge(t.status)}" data-id="${t.id}" aria-label="Ubah status ${esc(t.kode)}">
            ${STATUS.map(s => `<option ${s === t.status ? 'selected' : ''}>${s}</option>`).join('')}
          </select>
        </td>
        <td data-label="Diambil">
          <input type="checkbox" class="cek-ambil" data-id="${t.id}" aria-label="Sudah diambil ${esc(t.kode)}" ${t.status === 'Sudah Diambil' ? 'checked' : ''}>
        </td>
        <td data-label="Aksi">
          <button type="button" class="btn btn-kecil btn-outline" data-aksi="edit" data-id="${t.id}">Edit</button>
          <button type="button" class="btn btn-kecil btn-bahaya" data-aksi="hapus" data-id="${t.id}">Hapus</button>
        </td>
      </tr>`).join('');
    $('kosong').hidden = hasil.length > 0;
  }
  function renderSemua() { renderRingkasan(); renderTabel(); }

  /* ---------- Form ---------- */
  function nilai() {
    return {
      id: $('trx-id').value ? Number($('trx-id').value) : null,
      kode: $('kode').value.trim().toUpperCase(),
      nama: $('nama').value.trim(),
      berat: parseFloat($('berat').value),
      layanan: $('layanan').value,
      tanggal: $('tanggal').value,
      status: $('status').value
    };
  }
  function updatePreview() {
    const v = nilai();
    $('total-preview').textContent = formatRupiah(hitungTotal(isNaN(v.berat) ? 0 : v.berat, v.layanan));
  }
  function validasi(v) {
    const e = {};
    if (!v.kode) e.kode = 'Kode transaksi wajib diisi.';
    else if (!/^LDR-\d{3,}$/.test(v.kode)) e.kode = 'Format kode: LDR- diikuti angka, contoh LDR-007.';
    else if (data.some(t => t.kode === v.kode && t.id !== v.id)) e.kode = 'Kode sudah dipakai transaksi lain.';
    if (!v.nama) e.nama = 'Nama pelanggan wajib diisi.';
    else if (v.nama.length < 3) e.nama = 'Nama minimal 3 karakter.';
    if (isNaN(v.berat)) e.berat = 'Berat wajib diisi dengan angka.';
    else if (v.berat <= 0) e.berat = 'Berat harus lebih dari 0 kg.';
    else if (v.berat > 100) e.berat = 'Berat maksimal 100 kg.';
    if (!v.layanan) e.layanan = 'Pilih jenis layanan.';
    if (!v.tanggal) e.tanggal = 'Tanggal masuk wajib diisi.';
    FIELD.forEach(f => {
      $('err-' + f).textContent = e[f] || '';
      $(f).setAttribute('aria-invalid', e[f] ? 'true' : 'false');
    });
    return e;
  }
  function resetForm() {
    $('form-trx').reset();
    $('trx-id').value = '';
    $('tanggal').value = hariIni();
    $('status').value = 'Menunggu';
    FIELD.forEach(f => { $('err-' + f).textContent = ''; $(f).removeAttribute('aria-invalid'); });
    $('btn-simpan').textContent = 'Simpan Transaksi';
    $('btn-batal').hidden = true;
    updatePreview();
  }
  function kodeBerikut() {
    const maks = data.reduce((m, t) => Math.max(m, parseInt(t.kode.replace(/\D/g, ''), 10) || 0), 0);
    return 'LDR-' + String(maks + 1).padStart(3, '0');
  }

  $('form-trx').addEventListener('submit', (e) => {
    e.preventDefault();
    const v = nilai();
    if (Object.keys(validasi(v)).length) return;
    v.total = hitungTotal(v.berat, v.layanan);
    if (v.id) {
      data = data.map(t => (t.id === v.id ? v : t));
    } else {
      v.id = Date.now();
      data.push(v);
    }
    simpanTransaksi(data);
    renderSemua();
    resetForm();
    $('kode').value = kodeBerikut();
  });
  $('btn-batal').addEventListener('click', () => { resetForm(); $('kode').value = kodeBerikut(); });
  ['berat', 'layanan'].forEach(id => $(id).addEventListener('input', updatePreview));

  /* ---------- Aksi tabel ---------- */
  $('tbody').addEventListener('click', (e) => {
    const btn = e.target.closest('button[data-aksi]');
    if (!btn) return;
    const id = Number(btn.dataset.id);
    const t = data.find(x => x.id === id);
    if (btn.dataset.aksi === 'edit') {
      $('trx-id').value = t.id;
      $('kode').value = t.kode; $('nama').value = t.nama; $('berat').value = t.berat;
      $('layanan').value = t.layanan; $('tanggal').value = t.tanggal; $('status').value = t.status;
      $('btn-simpan').textContent = 'Perbarui Transaksi';
      $('btn-batal').hidden = false;
      updatePreview();
      $('input').scrollIntoView({ behavior: 'smooth' });
      $('nama').focus();
    } else if (confirm(`Hapus transaksi ${t.kode} (${t.nama})?`)) {
      data = data.filter(x => x.id !== id);
      simpanTransaksi(data);
      renderSemua();
    }
  });
  $('tbody').addEventListener('change', (e) => {
    const el = e.target;
    const t = data.find(x => x.id === Number(el.dataset.id));
    if (!t) return;
    if (el.classList.contains('status-select')) t.status = el.value;
    else if (el.classList.contains('cek-ambil')) t.status = el.checked ? 'Sudah Diambil' : 'Selesai';
    else return;
    simpanTransaksi(data);
    renderSemua();
  });

  $('cari').addEventListener('input', renderTabel);
  $('filter').addEventListener('change', renderTabel);

  resetForm();
  $('kode').value = kodeBerikut();
  renderSemua();
})();
