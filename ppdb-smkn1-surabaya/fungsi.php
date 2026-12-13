<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/koneksi.php';

const NAMA_SEKOLAH = 'SMK Negeri 1 Surabaya';
const TAHUN_AJARAN = '2026/2027';
const STATUS_LABEL = [
    'menunggu'      => 'Menunggu Verifikasi',
    'terverifikasi' => 'Terverifikasi',
    'ditolak'       => 'Ditolak',
];

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function t($s) {
    return mb_convert_encoding((string)$s, 'ISO-8859-1', 'UTF-8');
}

function ambil($sql, $types = '', $vals = []) {
    global $connect;
    $st = mysqli_prepare($connect, $sql);
    if ($types !== '') mysqli_stmt_bind_param($st, $types, ...$vals);
    mysqli_stmt_execute($st);
    return mysqli_fetch_all(mysqli_stmt_get_result($st), MYSQLI_ASSOC);
}

function jalankan($sql, $types = '', $vals = []) {
    global $connect;
    $st = mysqli_prepare($connect, $sql);
    if ($types !== '') mysqli_stmt_bind_param($st, $types, ...$vals);
    mysqli_stmt_execute($st);
    return mysqli_stmt_affected_rows($st);
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_valid() {
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

function pengguna() {
    return $_SESSION['pengguna'] ?? null;
}

function wajib_peran(array $peran) {
    $p = pengguna();
    if (!$p || !in_array($p['role'], $peran, true)) {
        header('Location: login.php');
        exit;
    }
    return $p;
}

function label_peran($role) {
    return ['admin' => 'Admin', 'pengurus' => 'Pengurus', 'pegawai' => 'Pegawai'][$role] ?? $role;
}

function tgl_indo($tgl) {
    $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $ts = strtotime($tgl);
    return date('j', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}
