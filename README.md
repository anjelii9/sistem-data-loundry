# Sistem Input Data Penjualan Laundry

Aplikasi web untuk petugas laundry mencatat transaksi pakaian pelanggan: login, dashboard ringkasan, input dan pengelolaan transaksi, perhitungan harga otomatis, sampai cetak struk. Dibangun dengan HTML5, CSS3, dan JavaScript murni. Data disimpan di LocalStorage sehingga tidak perlu database atau server.

> **Bukti kompetensi C1:** Menyusun struktur halaman menggunakan markup semantik yang sesuai dengan makna konten.

## Tech Stack

- HTML5 (markup semantik)
- CSS3 (stylesheet eksternal, tema biru-putih dengan gradient)
- JavaScript (logika aplikasi)
- LocalStorage (dummy database di browser)
- VS Code + Git/GitHub

## Screenshot

### Halaman login
<img width="1917" height="910" alt="Screenshot 2026-12-03 132649" src="https://github.com/user-attachments/assets/9dbab07c-c2d6-4fcd-b426-b2ee5e421ac4" />


### Halaman registrasi petugas baru
<img width="1916" height="912" alt="image" src="https://github.com/user-attachments/assets/a1b02401-78e5-4856-9645-5e16c35720f3" />

### Dashboard
<img width="1897" height="910" alt="Screenshot 2026-12-03 132504" src="https://github.com/user-attachments/assets/2853d37e-96ed-40fe-b8aa-e327a0c6893e" />

<img width="1901" height="913" alt="Screenshot 2026-12-03 132528" src="https://github.com/user-attachments/assets/a79ad871-2e77-4b40-9122-965617298b6c" />

### Struk transaksi
<img width="502" height="855" alt="Screenshot 2026-12-03 132546" src="https://github.com/user-attachments/assets/0baf2380-886d-46c6-bcd6-3612a6523667" />

### Tampilan di layar HP
<img width="372" height="805" alt="Screenshot 2026-12-03 132632" src="https://github.com/user-attachments/assets/42ce44aa-eec7-4f5c-a2c3-a593c7b52ca4" />


## Fitur

**Akun petugas**
- Login dengan username dan password
- Registrasi untuk kasir/petugas baru

**Dashboard**
- Ringkasan jumlah transaksi per status dan total pendapatan
- Tabel data transaksi yang rapi dan responsif

**Transaksi**
- Input kode transaksi, nama pelanggan, berat (kg), jenis layanan, dan tanggal masuk
- Tambah, ubah, dan hapus transaksi (CRUD)
- Total harga dihitung otomatis (berat x harga layanan)
- Status: Menunggu, Diproses, Selesai, Sudah Diambil, dengan checkbox penanda pakaian sudah diambil
- Pencarian (kode/nama) dan filter berdasarkan status
- Cetak struk untuk transaksi yang sudah selesai

**Jenis layanan**

| Layanan | Harga |
|---|---|
| Wash, Dry & Fold (Cuci Lipat) | Rp6.000/kg |
| Wash, Dry & Iron (Cuci Setrika) | Rp7.500/kg |
| Express / Same-Day Service | Rp8.000/kg |

## Cara Menjalankan

Tidak perlu install apa pun.

1. Download atau clone repository ini, lalu buka foldernya di VS Code.
2. Buka `index.html` di browser (klik dua kali), atau klik kanan lalu **Open with Live Server**.
3. Login dengan akun demo di bawah, atau daftar lewat halaman registrasi.

## Akun Demo

- Petugas: `admin` / `admin123`

## Struktur Folder

```
sistem-data-loundry/
├── index.html          (login)
├── register.html       (registrasi petugas baru)
├── dashboard.html      (dashboard, form, tabel; lokasi bukti C1)
├── css/
│   └── style.css
└── js/
    ├── data.js
    ├── login.js
    ├── register.js
    ├── dashboard.js
    └── efek.js
```

## Penyimpanan Data

Transaksi disimpan di LocalStorage browser, jadi tetap ada setelah halaman di-refresh. Beberapa data dummy disiapkan sebagai contoh. Untuk mengembalikan data awal, hapus data situs di browser.

---

# Bukti C1: Markup Semantik

## 1. Artefak hasil

| File | Isi |
|---|---|
| [`index.html`](index.html) | Halaman login |
| [`register.html`](register.html) | Halaman registrasi petugas baru |
| [`dashboard.html`](dashboard.html) | Dashboard, form input, tabel transaksi (**lokasi bukti utama**) |
| [`css/style.css`](css/style.css) | Stylesheet terpisah dari struktur |
| [`js/`](js) | Logika aplikasi |

## 2. Bukti kode: lokasi elemen semantik (`dashboard.html`)

| Elemen | Baris | Fungsi |
|---|---|---|
| `<header>` | 20 | Kepala halaman (logo, menu, tombol keluar) |
| `<nav aria-label="Navigasi utama">` | 25-26 | **Lokasi bukti keputusan teknis** |
| `<main>` | 38 | Konten utama |
| `<h1>` | 39 | Judul halaman (hanya satu) |
| `<section>` + `<h2>` | 41-42, 53-54, 99-100 | Tiga bagian utama |
| `<ul>` | 43 | Daftar kartu ringkasan |
| `<form>`, `<fieldset>`, `<label>` | 55-96 | Formulir input |
| `<table>`, `<caption>`, `<thead>`, `<th scope>` | 113-127 | Tabel data |
| `<footer>` | 135 | Kaki halaman |

### Elemen yang dipilih dan fungsinya

| Elemen | Dipakai untuk | Kenapa bukan `<div>` |
|---|---|---|
| `<header>` | Kepala halaman (logo, menu, tombol keluar) | Menandai area pengantar halaman |
| `<nav>` | Menu antar bagian halaman | Pembaca layar mengenalinya sebagai navigasi |
| `<main>` | Konten utama (satu per halaman) | Pengguna keyboard/pembaca layar bisa langsung lompat ke isi |
| `<section>` + `<h2>` | Bagian Ringkasan, Input, Daftar | Tiap bagian punya judul dan topik sendiri |
| `<ul>` / `<li>` | Menu dan kartu ringkasan | Kumpulan item yang setara |
| `<form>`, `<label>`, `<fieldset>` | Form transaksi dan registrasi | Setiap field terhubung ke labelnya |
| `<table>`, `<th scope>` | Data transaksi | Data berbentuk baris dan kolom |
| `<footer>` | Kaki halaman | Menandai area penutup |

### Hierarki heading

```
h1  Dashboard Penjualan Laundry
 ├─ h2  Ringkasan
 ├─ h2  Input Transaksi
 └─ h2  Daftar Transaksi
```

Hanya ada satu `<h1>` per halaman dan tidak ada level yang dilompati.

## 3. Riwayat proses

Riwayat commit: [lihat di GitHub](https://github.com/anjelii9/sistem-data-loundry/commits/main)

Langkah pengerjaan:
1. Menyiapkan struktur folder (`index.html`, `dashboard.html`, `css/`, `js/`).
2. Menyusun kerangka semantik `dashboard.html` (header, nav, main, section, footer).
3. Menambahkan form dan tabel dengan elemen yang sesuai.
4. Memisahkan tampilan ke `css/style.css` dan logika ke `js/`.
5. Menambahkan halaman registrasi petugas dan fitur cetak struk.
6. Menguji login, CRUD, pencarian, filter, dan cetak struk di browser.

## 4. Penjelasan singkat

**Yang saya bangun/amati**
Sistem input penjualan laundry dengan halaman login, registrasi, dan dashboard. Dashboard tersusun dari `<header>`, `<nav>`, `<main>` berisi tiga `<section>`, dan `<footer>`. Data transaksi ditampilkan dalam `<table>`.

**Kontribusi saya**
Menyusun kerangka HTML, memilih elemen sesuai fungsi konten, menjaga urutan heading, memisahkan HTML, CSS, dan JavaScript, serta menambahkan fitur registrasi dan cetak struk.

**Satu keputusan teknis**
Struktur: Saya memakai `<nav>` untuk menu "Ringkasan, Input Transaksi, Daftar Transaksi" dan bukan `<div>`. Elemen `<nav>` memberi tahu browser dan pembaca layar bahwa isinya adalah navigasi, sehingga pengguna bisa langsung melompat ke menu. `<div>` tidak punya makna apa pun, jadi fungsi itu tidak akan terbaca.

**Lokasi bukti:** `dashboard.html`, baris 25-26, `<nav aria-label="Navigasi utama">` di dalam `<header>`.

## 5. Penggunaan AI

Kerangka awal kode dibuat dengan bantuan Claude (Anthropic). Saya menjalankan, mempelajari, dan memahami struktur serta alasan pemilihan elemen sebelum mengumpulkannya.

## Catatan

Data bersifat lokal di browser masing-masing, jadi tidak dibagikan antar perangkat. Aplikasi ini dibuat sebagai latihan magang dan tidak dimaksudkan untuk keamanan produksi (akun disimpan tanpa enkripsi).
