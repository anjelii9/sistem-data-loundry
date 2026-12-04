# Sistem Input Data Penjualan Laundry

Aplikasi web untuk kasir laundry mencatat transaksi pakaian pelanggan: login dan registrasi kasir, dashboard ringkasan, input dan pengelolaan transaksi, perhitungan harga otomatis, sampai cetak struk. Dibangun dengan **PHP**, **MySQL**, HTML5, CSS3, dan JavaScript. Data disimpan di database MySQL (Laragon), jadi tidak lagi bergantung pada LocalStorage browser.

> Versi sebelumnya (HTML + JavaScript murni dengan LocalStorage) masih tersimpan di riwayat commit repo ini.

**Bukti kompetensi C1:** Menyusun struktur halaman menggunakan markup semantik yang sesuai dengan makna konten.

## Tech Stack

- PHP 8 (PDO, prepared statement, session)
- MySQL / MariaDB (dijalankan lewat Laragon)
- HTML5 (markup semantik)
- CSS3 (stylesheet eksternal, tema pink gradasi putih dengan efek glossy)
- JavaScript (pratinjau total harga, konfirmasi hapus, efek muncul saat scroll)
- Laragon + VS Code + Git/GitHub

## Screenshot

Halaman login

<img width="1917" height="910" alt="Screenshot 2026-12-03 132649" src="https://github.com/user-attachments/assets/69a076f7-123c-489f-9253-76b8906156a6" />


Halaman registrasi kasir baru

<img width="1916" height="912" alt="Screenshot 2026-12-03 132705" src="https://github.com/user-attachments/assets/296b1bcd-1fca-47af-a853-96f81a67f4ef" />


Dashboard

<img width="1897" height="910" alt="Screenshot 2026-12-03 132504" src="https://github.com/user-attachments/assets/e1a3d74d-89ce-416f-bee5-a7e2cd0f4aee" />
<img width="1901" height="913" alt="Screenshot 2026-12-03 132528" src="https://github.com/user-attachments/assets/7c9f4d77-b0bb-4ae9-8716-91a0d462104f" />



Struk transaksi

<img width="502" height="855" alt="Screenshot 2026-12-03 132546" src="https://github.com/user-attachments/assets/9eb02d31-122a-4e89-9b87-eca7bf8f3854" />

Tampilan di layar HP

<img width="372" height="805" alt="Screenshot 2026-12-03 132632" src="https://github.com/user-attachments/assets/871ccd3d-afad-4626-8524-85b1689a7a26" />


## Fitur

**Akun kasir**

- Login dengan username dan password
- Registrasi untuk kasir baru: setiap kasir punya username dan password sendiri
- Password disimpan sebagai hash (`password_hash`), bukan teks asli
- Nama kasir yang sedang login tampil di dashboard dan tercetak di struk

**Dashboard**

- Ringkasan jumlah transaksi per status dan total pendapatan
- Tabel data transaksi yang rapi dan responsif

**Transaksi**

- Input kode transaksi, nama pelanggan, berat (kg), jenis layanan, dan tanggal masuk
- Kode transaksi berikutnya (LDR-001, LDR-002, dan seterusnya) terisi otomatis
- Tambah, ubah, dan hapus transaksi (CRUD) yang tersimpan di MySQL
- Total harga dihitung otomatis (berat x harga layanan) dan dipratinjau langsung di formulir
- Status: Menunggu, Diproses, Selesai, Sudah Diambil, dengan checkbox penanda pakaian sudah diambil
- Pencarian (kode/nama) dan filter berdasarkan status
- Cetak struk untuk transaksi yang sudah selesai: berisi kode, nama pelanggan, jenis layanan, berat, harga per kg, total, nama kasir, dan alamat toko di bagian paling bawah

**Jenis layanan**

| Layanan | Harga |
|---|---|
| Wash, Dry & Fold (Cuci Lipat) | Rp6.000/kg |
| Wash, Dry & Iron (Cuci Setrika) | Rp7.500/kg |
| Express / Same-Day Service | Rp8.000/kg |

Harga disimpan di tabel `layanan`. Saat transaksi dibuat, harga per kg disalin ke transaksi, sehingga struk lama tidak berubah kalau harga layanan diganti di kemudian hari.

## Cara Menjalankan (Laragon)

Yang dibutuhkan: [Laragon](https://laragon.org) (sudah berisi Apache, PHP, dan MySQL).

1. Download atau clone repository ini ke `C:\laragon\www\`, misalnya menjadi `C:\laragon\www\sistem-data-loundry`.
2. Buka Laragon, klik **Start All**. Pastikan Apache dan MySQL berstatus hijau.
3. Buat database: buka **HeidiSQL** dari Laragon, masuk ke server MySQL, pilih **File**, **Run SQL file**, lalu pilih `database.sql`. Atau lewat Terminal Laragon:
   ```
   cd C:\laragon\www\sistem-data-loundry
   mysql -u root < database.sql
   ```
4. Buka `http://localhost/sistem-data-loundry/` di browser (atau `http://sistem-data-loundry.test` kalau auto virtual host Laragon aktif).
5. Login dengan akun awal di bawah, atau daftar lewat halaman registrasi.

**Pengaturan** ada di `inc/config.php`:

- `DB_USER` dan `DB_PASS`: akun MySQL (bawaan Laragon: `root` tanpa password)
- `TOKO_NAMA`, `TOKO_ALAMAT`, `TOKO_TELEPON`: data toko yang tampil di struk

## Akun Awal

Kasir: `admin` / `admin123` (dibuat otomatis saat halaman login pertama kali dibuka). Kasir lain bisa mendaftar sendiri lewat halaman registrasi.

## Struktur Folder

```
sistem-data-loundry/
├── index.php          (login)
├── register.php       (registrasi kasir baru)
├── dashboard.php      (dashboard, form, tabel; lokasi bukti C1)
├── struk.php          (cetak struk)
├── logout.php         (keluar)
├── database.sql       (struktur tabel + data layanan)
├── inc/
│   ├── config.php     (koneksi database, pengaturan toko, fungsi bantu)
│   ├── header.php     (header dan navigasi)
│   ├── footer.php     (footer dan pemanggil script)
│   └── .htaccess      (melarang akses langsung ke folder ini)
├── css/
│   └── style.css
└── js/
    ├── app.js         (pratinjau total, konfirmasi hapus, kirim otomatis)
    └── efek.js        (efek muncul saat scroll)
```

## Database

| Tabel | Isi |
|---|---|
| `kasir` | Akun kasir: username (unik), password hash, nama lengkap |
| `layanan` | Jenis layanan dan harga per kg |
| `transaksi` | Data transaksi: kode (unik), pelanggan, berat, layanan, harga per kg, total, tanggal masuk, status, dan kasir yang mencatat |

Relasi: `transaksi.layanan_id` mengacu ke `layanan.id`, dan `transaksi.kasir_id` mengacu ke `kasir.id`.

## Keamanan Dasar

- Semua query memakai prepared statement (PDO)
- Password di-hash dengan `password_hash` dan dicek dengan `password_verify`
- Setiap formulir POST memakai token CSRF
- Semua teks yang ditampilkan di-escape (`htmlspecialchars`)
- Hapus data hanya lewat POST dengan konfirmasi
- Folder `inc/` tidak bisa dibuka langsung dari browser (Apache)

## Bukti C1: Markup Semantik

### 1. Artefak hasil

| File | Isi |
|---|---|
| `index.php` | Halaman login |
| `register.php` | Halaman registrasi kasir baru |
| `dashboard.php` | Dashboard, form input, tabel transaksi (lokasi bukti utama) |
| `inc/header.php`, `inc/footer.php` | Header, navigasi, dan footer yang dipakai dashboard |
| `struk.php` | Halaman struk |
| `css/style.css` | Stylesheet terpisah dari struktur |
| `js/` | Skrip tampilan |

### 2. Bukti kode: lokasi elemen semantik

| Elemen | File dan baris | Fungsi |
|---|---|---|
| `<header>` | `inc/header.php` baris 23 | Kepala halaman (logo, menu, nama kasir, tombol keluar) |
| `<nav aria-label="Navigasi utama">` | `inc/header.php` baris 28 | Lokasi bukti keputusan teknis |
| `<main>` | `dashboard.php` baris 246 | Konten utama |
| `<h1>` | `dashboard.php` baris 247 | Judul halaman (hanya satu) |
| `<section>` + `<h2>` | `dashboard.php` baris 253-254, 262-263, 322-323 | Tiga bagian utama |
| `<ul>` | `dashboard.php` baris 255 | Daftar kartu ringkasan |
| `<form>`, `<fieldset>`, `<label>` | `dashboard.php` baris 264-319 | Formulir input |
| `<table>`, `<caption>`, `<thead>`, `<th scope>` | `dashboard.php` baris 347-361 | Tabel data |
| `<footer>` | `inc/footer.php` baris 1 | Kaki halaman |

### Elemen yang dipilih dan fungsinya

| Elemen | Dipakai untuk | Kenapa bukan `<div>` |
|---|---|---|
| `<header>` | Kepala halaman (logo, menu, tombol keluar) | Menandai area pengantar halaman |
| `<nav>` | Menu antar bagian halaman | Pembaca layar mengenalinya sebagai navigasi |
| `<main>` | Konten utama (satu per halaman) | Pengguna keyboard/pembaca layar bisa langsung lompat ke isi |
| `<section>` + `<h2>` | Bagian Ringkasan, Input, Daftar | Tiap bagian punya judul dan topik sendiri |
| `<ul>` / `<li>` | Menu dan kartu ringkasan | Kumpulan item yang setara |
| `<form>`, `<label>`, `<fieldset>` | Form transaksi, login, dan registrasi | Setiap field terhubung ke labelnya |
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

### 3. Riwayat proses

Riwayat commit: lihat di GitHub.

Langkah pengerjaan:

1. Menyiapkan struktur folder dan kerangka semantik halaman (header, nav, main, section, footer).
2. Menambahkan form dan tabel dengan elemen yang sesuai.
3. Memisahkan tampilan ke `css/style.css` dan logika ke `js/`.
4. Menambahkan halaman registrasi kasir dan fitur cetak struk.
5. Memindahkan penyimpanan dari LocalStorage ke database MySQL dan mengubah halaman HTML menjadi PHP (Laragon).
6. Menambahkan nama kasir dan alamat toko di struk.
7. Menguji login, registrasi, CRUD, pencarian, filter, dan cetak struk di browser.

### 4. Penjelasan singkat

**Yang saya bangun/amati**
Sistem input penjualan laundry dengan halaman login, registrasi, dan dashboard. Dashboard tersusun dari `<header>`, `<nav>`, `<main>` berisi tiga `<section>`, dan `<footer>`. Data transaksi ditampilkan dalam `<table>` dan disimpan di MySQL.

**Kontribusi saya**
Menyusun kerangka HTML, memilih elemen sesuai fungsi konten, menjaga urutan heading, memisahkan HTML, CSS, dan JavaScript, menambahkan fitur registrasi dan cetak struk, serta memindahkan penyimpanan data ke database MySQL dengan PHP.

**Satu keputusan teknis**
Struktur: Saya memakai `<nav>` untuk menu "Ringkasan, Input Transaksi, Daftar Transaksi" dan bukan `<div>`. Elemen `<nav>` memberi tahu browser dan pembaca layar bahwa isinya adalah navigasi, sehingga pengguna bisa langsung melompat ke menu. `<div>` tidak punya makna apa pun, jadi fungsi itu tidak akan terbaca.

Lokasi bukti: `inc/header.php`, baris 28, `<nav aria-label="Navigasi utama">` di dalam `<header>`.

### 5. Penggunaan AI

Kerangka awal kode dibuat dengan bantuan Claude (Anthropic). Saya menjalankan, mempelajari, dan memahami struktur serta alasan pemilihan elemen sebelum mengumpulkannya.

## Catatan

- Aplikasi ini dibuat sebagai latihan magang. Pengamanan dasar sudah ada (lihat bagian Keamanan Dasar), tetapi belum dimaksudkan untuk produksi: belum ada pembatasan percobaan login, dan registrasi kasir terbuka untuk siapa saja yang bisa membuka aplikasi.
- Nomor baris di bagian Bukti C1 mengikuti isi file saat ini. Kalau file diubah, perbarui nomor barisnya.
