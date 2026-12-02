
<?php
require_once "functions.php";
wajib_login();
header_halaman("Dashboard");

$role = $_SESSION['role'];

if ($role === 'admin') {

    $total_siswa = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) AS total FROM users WHERE role='siswa'"
    ))['total'];

    $total_guru = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) AS total FROM users WHERE role='guru'"
    ))['total'];

    $total_kelas = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) AS total FROM kelas"
    ))['total'];

    $menunggu = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) AS total FROM pengajuan WHERE status='Menunggu'"
    ))['total'];
?>

<div class="welcome-panel">
    <div>
        <span class="welcome-label">DASHBOARD ADMIN</span>
        <h2>Selamat datang, <?php echo e($_SESSION['nama']); ?>!</h2>
        <p>Kelola data sekolah dan pantau aktivitas presensi dari sini.</p>
    </div>
    <div class="welcome-date">
        <?php echo date('d-m-Y'); ?>
    </div>
</div>

<div class="cards">
    <div class="stat">
        <span>Jumlah Siswa</span>
        <strong><?php echo $total_siswa; ?></strong>
    </div>
    <div class="stat">
        <span>Jumlah Guru</span>
        <strong><?php echo $total_guru; ?></strong>
    </div>
    <div class="stat">
        <span>Jumlah Kelas</span>
        <strong><?php echo $total_kelas; ?></strong>
    </div>
    <div class="stat">
        <span>Pengajuan Menunggu</span>
        <strong><?php echo $menunggu; ?></strong>
    </div>
</div>

<div class="quick-section">
    <h2>Akses Cepat</h2>
    <p>Pilih menu untuk mengelola sistem presensi.</p>

    <div class="quick-grid">
        <a class="quick-card" href="users.php">
            <strong>Data Pengguna</strong>
            <span>Kelola akun siswa dan guru</span>
        </a>

        <a class="quick-card" href="kelas.php">
            <strong>Data Kelas</strong>
            <span>Kelola kelas dan jurusan</span>
        </a>

        <a class="quick-card" href="jadwal.php">
            <strong>Jadwal Pelajaran</strong>
            <span>Atur jadwal sekolah</span>
        </a>

        <a class="quick-card" href="rekap.php">
            <strong>Rekap Presensi</strong>
            <span>Lihat laporan kehadiran</span>
        </a>
    </div>
</div>

<?php
} elseif ($role === 'guru') {

    $menunggu = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) AS total FROM pengajuan WHERE status='Menunggu'"
    ))['total'];
?>

<div class="welcome-panel">
    <div>
        <span class="welcome-label">DASHBOARD GURU</span>
        <h2>Selamat datang, <?php echo e($_SESSION['nama']); ?>!</h2>
        <p>Silakan kelola presensi dan periksa pengajuan siswa.</p>
    </div>
    <div class="welcome-date">
        <?php echo date('d-m-Y'); ?>
    </div>
</div>

<div class="cards">
    <div class="stat">
        <span>Pengajuan Menunggu</span>
        <strong><?php echo $menunggu; ?></strong>
    </div>
    <div class="stat">
        <span>Tanggal Hari Ini</span>
        <strong class="date-stat"><?php echo date('d-m-Y'); ?></strong>
    </div>
</div>

<div class="quick-section">
    <h2>Akses Cepat</h2>
    <p>Pilih kegiatan yang ingin dilakukan.</p>

    <div class="quick-grid">
        <a class="quick-card" href="presensi.php">
            <strong>Isi Presensi</strong>
            <span>Catat kehadiran siswa</span>
        </a>

        <a class="quick-card" href="pengajuan.php">
            <strong>Periksa Pengajuan</strong>
            <span>Periksa izin dan sakit siswa</span>
        </a>

        <a class="quick-card" href="rekap.php">
            <strong>Rekap Kelas</strong>
            <span>Lihat data kehadiran kelas</span>
        </a>
    </div>
</div>

<?php
} else {

    $id = (int) $_SESSION['user_id'];

    $stmt = mysqli_prepare($conn,
        "SELECT COUNT(*) AS total FROM presensi WHERE siswa_id=? AND status='Hadir'"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $hadir = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];

    $stmt = mysqli_prepare($conn,
        "SELECT COUNT(*) AS total FROM pengajuan WHERE siswa_id=? AND status='Menunggu'"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $menunggu = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
?>

<div class="welcome-panel">
    <div>
        <span class="welcome-label">DASHBOARD SISWA</span>
        <h2>Selamat datang, <?php echo e($_SESSION['nama']); ?>!</h2>
        <p>Pantau kehadiran dan pengajuan izin atau sakitmu di sini.</p>
    </div>
    <div class="welcome-date">
        <?php echo date('d-m-Y'); ?>
    </div>
</div>

<div class="cards">
    <div class="stat">
        <span>Total Hadir Tercatat</span>
        <strong><?php echo $hadir; ?></strong>
    </div>
    <div class="stat">
        <span>Pengajuan Menunggu</span>
        <strong><?php echo $menunggu; ?></strong>
    </div>
</div>

<div class="quick-section">
    <h2>Akses Cepat</h2>
    <p>Pilih menu yang ingin kamu buka.</p>

    <div class="quick-grid">
        <a class="quick-card" href="ajukan.php">
            <strong>Ajukan Izin / Sakit</strong>
            <span>Kirim pengajuan kepada guru</span>
        </a>

        <a class="quick-card" href="riwayat.php">
            <strong>Riwayat Presensi</strong>
            <span>Lihat catatan kehadiranmu</span>
        </a>
    </div>
</div>

<?php
}

footer_halaman();
?>
