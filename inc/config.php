<?php
declare(strict_types=1);

/* ---------- Pengaturan database (bawaan Laragon: user root, tanpa password) ---------- */
const DB_HOST = '127.0.0.1';
const DB_NAMA = 'laundry_app';
const DB_USER = 'root';
const DB_PASS = '';

/* ---------- Data toko: tampil di struk. Ubah sesuai laundry kamu. ---------- */
const TOKO_NAMA    = 'LaundryKu';
const TOKO_ALAMAT  = 'Jl. Contoh No. 1, Kota Anda';
const TOKO_TELEPON = '';

const STATUS_LIST = ['Menunggu', 'Diproses', 'Selesai', 'Sudah Diambil'];

date_default_timezone_set('Asia/Jakarta');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

/* ---------- Database ---------- */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAMA . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            exit('Tidak bisa terhubung ke database. Pastikan MySQL di Laragon sudah berjalan, '
                . 'database "' . DB_NAMA . '" sudah diimpor dari database.sql, '
                . 'dan pengaturan di inc/config.php sudah benar.');
        }
    }
    return $pdo;
}

/* ---------- Helper tampilan ---------- */
function e($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function rupiah($n): string
{
    return 'Rp' . number_format((float) $n, 0, ',', '.');
}

function tanggal(string $ymd): string
{
    $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($ymd);
    if ($t === false) {
        return $ymd;
    }
    return date('d', $t) . ' ' . $bulan[(int) date('n', $t) - 1] . ' ' . date('Y', $t);
}

function fmtBerat($v): string
{
    $s = number_format((float) $v, 1, ',', '');
    return (string) preg_replace('/,0$/', '', $s);
}

function badgeKelas(string $status): string
{
    return 'badge badge-' . strtolower(str_replace(' ', '-', $status));
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/* ---------- Pesan sekali tampil ---------- */
function flash(string $tipe, string $teks): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'teks' => $teks];
}

function ambilFlash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
}

/* ---------- Keamanan formulir (CSRF) ---------- */
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function cekCsrf(): void
{
    $t = $_POST['csrf'] ?? '';
    if (!is_string($t) || !hash_equals(csrfToken(), $t)) {
        http_response_code(419);
        exit('Sesi formulir sudah kedaluwarsa. Kembali ke halaman sebelumnya dan muat ulang.');
    }
}

/* ---------- Login kasir ---------- */
function kasirLogin(): ?array
{
    return isset($_SESSION['kasir']) ? $_SESSION['kasir'] : null;
}

function wajibLogin(): array
{
    $k = kasirLogin();
    if ($k === null) {
        redirect('index.php');
    }
    return $k;
}

function masukkanKasir(array $row): void
{
    session_regenerate_id(true);
    $_SESSION['kasir'] = [
        'id'       => (int) $row['id'],
        'username' => (string) $row['username'],
        'nama'     => (string) $row['nama'],
    ];
}

/* Akun awal: dibuat otomatis sekali saja kalau tabel kasir masih kosong */
function pastikanAdmin(): void
{
    $jumlah = (int) db()->query('SELECT COUNT(*) FROM kasir')->fetchColumn();
    if ($jumlah === 0) {
        $st = db()->prepare('INSERT INTO kasir (username, password_hash, nama) VALUES (?, ?, ?)');
        $st->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'Admin Laundry']);
    }
}

/* ---------- Kode transaksi berikutnya (LDR-001, LDR-002, ...) ---------- */
function kodeBerikut(): string
{
    $maks = 0;
    foreach (db()->query('SELECT kode FROM transaksi') as $r) {
        $n = (int) preg_replace('/\D/', '', (string) $r['kode']);
        if ($n > $maks) {
            $maks = $n;
        }
    }
    return 'LDR-' . str_pad((string) ($maks + 1), 3, '0', STR_PAD_LEFT);
}
