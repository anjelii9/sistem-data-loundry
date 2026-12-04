/* Skrip kecil untuk dashboard: pratinjau total, kirim otomatis, konfirmasi hapus */
(function () {
  /* Total harga langsung berubah saat berat atau layanan diisi */
  var berat = document.getElementById('berat');
  var layanan = document.getElementById('layanan_id');
  var out = document.getElementById('total-preview');

  function rupiah(n) {
    return 'Rp' + Math.round(n).toLocaleString('id-ID');
  }
  function hargaTerpilih() {
    if (!layanan) return 0;
    /* Saat edit dan layanan tidak diganti, pakai harga yang tersimpan di transaksi */
    if (layanan.dataset.layananLama && layanan.value === layanan.dataset.layananLama) {
      return Number(layanan.dataset.hargaLama) || 0;
    }
    var opsi = layanan.options[layanan.selectedIndex];
    return opsi ? Number(opsi.dataset.harga) || 0 : 0;
  }
  function hitung() {
    if (!berat || !layanan || !out) return;
    var b = parseFloat(String(berat.value).replace(',', '.'));
    out.textContent = rupiah((isNaN(b) ? 0 : b) * hargaTerpilih());
  }
  if (berat && layanan) {
    berat.addEventListener('input', hitung);
    layanan.addEventListener('change', hitung);
    hitung();
  }

  /* Status dan kotak "Diambil" langsung tersimpan saat diubah */
  document.querySelectorAll('[data-otomatis]').forEach(function (el) {
    el.addEventListener('change', function () { el.form.submit(); });
  });

  /* Konfirmasi sebelum menghapus */
  document.querySelectorAll('form[data-konfirmasi]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!window.confirm(f.dataset.konfirmasi)) e.preventDefault();
    });
  });

  /* Kalau simpan gagal karena isian salah, gulir ke formulir */
  if (document.body.dataset.galat) {
    var form = document.getElementById('input');
    if (form) form.scrollIntoView({ behavior: 'smooth' });
  }
})();
