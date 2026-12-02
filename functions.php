<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/config.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function wajib_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit;
    }
}

function wajib_role($roles) {
    wajib_login();
    if (!in_array($_SESSION['role'], (array)$roles, true)) {
        header("Location: dashboard.php");
        exit;
    }
}

function pesan($teks, $jenis = "info") {
    $_SESSION['pesan'] = ['teks' => $teks, 'jenis' => $jenis];
}

function tampil_pesan() {
    if (isset($_SESSION['pesan'])) {
        $p = $_SESSION['pesan'];
        echo '<div class="alert '.e($p['jenis']).'">'.e($p['teks']).'</div>';
        unset($_SESSION['pesan']);
    }
}

function header_halaman($judul) {
    $nama = $_SESSION['nama'] ?? 'Pengguna';
    $role = $_SESSION['role'] ?? '';
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>'.e($judul).'</title><link rel="stylesheet" href="style.css"></head><body>';
    echo '<header class="topbar"><div class="brand">Presensi Siswa</div>';
    echo '<div class="user-info">'.e($nama).' <span class="role">'.e(ucfirst($role)).'</span> <a href="logout.php">Keluar</a></div></header>';
    echo '<div class="layout"><aside class="sidebar"><a href="dashboard.php">Dashboard</a>';
    if ($role === 'admin') {
        echo '<a href="users.php">Data Pengguna</a><a href="kelas.php">Data Kelas</a><a href="jadwal.php">Jadwal Pelajaran</a><a href="rekap.php">Rekap Presensi</a>';
    } elseif ($role === 'guru') {
        echo '<a href="presensi.php">Input Presensi</a><a href="pengajuan.php">Pengajuan Izin/Sakit</a><a href="rekap.php">Rekap Kelas</a>';
    } else {
        echo '<a href="ajukan.php">Ajukan Izin/Sakit</a><a href="riwayat.php">Riwayat Saya</a>';
    }
    echo '</aside><main class="content"><h1>'.e($judul).'</h1>';
    tampil_pesan();
}

function footer_halaman() {
    echo '</main></div><footer class="footer">Sistem Presensi dan Pengajuan Izin/Sakit Siswa</footer></body></html>';
}

function format_tanggal($tanggal) {
    return date('d-m-Y', strtotime($tanggal));
}
