/* Data bersama: konstanta, LocalStorage, helper */
const KEY_TRX = 'laundry_transaksi';
const KEY_SESI = 'laundry_sesi';

const LAYANAN = {
  cuci_lipat:   { nama: 'Wash, Dry & Fold (Cuci Lipat)',   harga: 6000 },
  cuci_setrika: { nama: 'Wash, Dry & Iron (Cuci Setrika)', harga: 7500 },
  express:      { nama: 'Express / Same-Day Service',      harga: 8000 }
};
const STATUS = ['Menunggu', 'Diproses', 'Selesai', 'Sudah Diambil'];
const PETUGAS = [{ username: 'admin', password: 'admin123', nama: 'Petugas Laundry' }];

function hitungTotal(berat, layanan) {
  return LAYANAN[layanan] ? Math.round(berat * LAYANAN[layanan].harga) : 0;
}
function formatRupiah(n) { return 'Rp' + Number(n).toLocaleString('id-ID'); }
function formatTanggal(s) {
  return new Date(s + 'T00:00:00').toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
}

function seedData() {
  const d = (id, kode, nama, berat, layanan, tanggal, status) =>
    ({ id, kode, nama, berat, layanan, tanggal, status, total: hitungTotal(berat, layanan) });
  return [
    d(1, 'LDR-001', 'Budi Santoso', 3.5, 'cuci_lipat', '2026-11-28', 'Sudah Diambil'),
    d(2, 'LDR-002', 'Siti Aminah', 5, 'cuci_setrika', '2026-11-29', 'Selesai'),
    d(3, 'LDR-003', 'Andi Pratama', 2.2, 'express', '2026-11-30', 'Diproses'),
    d(4, 'LDR-004', 'Dewi Lestari', 7, 'cuci_setrika', '2026-12-01', 'Diproses'),
    d(5, 'LDR-005', 'Rudi Hartono', 4, 'cuci_lipat', '2026-12-01', 'Menunggu'),
    d(6, 'LDR-006', 'Maya Sari', 1.5, 'express', '2026-12-02', 'Menunggu')
  ];
}
function ambilTransaksi() {
  try {
    const raw = localStorage.getItem(KEY_TRX);
    if (raw) return JSON.parse(raw);
  } catch (e) { /* data rusak: pakai seed */ }
  const s = seedData();
  simpanTransaksi(s);
  return s;
}
function simpanTransaksi(data) { localStorage.setItem(KEY_TRX, JSON.stringify(data)); }

function sesiAktif() {
  try { return JSON.parse(sessionStorage.getItem(KEY_SESI)); } catch (e) { return null; }
}
function buatSesi(p) { sessionStorage.setItem(KEY_SESI, JSON.stringify({ username: p.username, nama: p.nama })); }
function hapusSesi() { sessionStorage.removeItem(KEY_SESI); }
function esc(s) {
  return String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}
