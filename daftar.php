<?php
require_once "config.php";

$pesan = "";
$jenis_pesan = "";
$nama = "";
$nis = "";
$username = "";
$kelas_id = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $nis = trim($_POST["nis"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $kelas_id = (int)($_POST["kelas_id"] ?? 0);
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || $nis === "" || $username === "" || $kelas_id <= 0 || $password === "") {
        $pesan = "Semua data wajib diisi.";
        $jenis_pesan = "error";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
        $jenis_pesan = "error";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
        $jenis_pesan = "error";
    } else {
        $cek_kelas = mysqli_prepare($conn, "SELECT id FROM kelas WHERE id = ?");
        mysqli_stmt_bind_param($cek_kelas, "i", $kelas_id);
        mysqli_stmt_execute($cek_kelas);
        mysqli_stmt_store_result($cek_kelas);

        if (mysqli_stmt_num_rows($cek_kelas) === 0) {
            $pesan = "Kelas yang dipilih tidak ditemukan.";
            $jenis_pesan = "error";
        } else {
            $cek_nis = mysqli_prepare($conn, "SELECT id FROM users WHERE nis = ?");
            mysqli_stmt_bind_param($cek_nis, "s", $nis);
            mysqli_stmt_execute($cek_nis);
            mysqli_stmt_store_result($cek_nis);

            $cek_username = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
            mysqli_stmt_bind_param($cek_username, "s", $username);
            mysqli_stmt_execute($cek_username);
            mysqli_stmt_store_result($cek_username);

            if (mysqli_stmt_num_rows($cek_nis) > 0) {
                $pesan = "NIS sudah terdaftar.";
                $jenis_pesan = "error";
            } elseif (mysqli_stmt_num_rows($cek_username) > 0) {
                $pesan = "Username sudah digunakan.";
                $jenis_pesan = "error";
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = mysqli_prepare($conn, "
                    INSERT INTO users
                    (nama, nis, username, password, role, kelas_id, aktif, status_pendaftaran)
                    VALUES (?, ?, ?, ?, 'siswa', ?, 1, 'menunggu')
                ");

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssssi",
                    $nama,
                    $nis,
                    $username,
                    $password_hash,
                    $kelas_id
                );

                if (mysqli_stmt_execute($stmt)) {
                    $pesan = "Pendaftaran berhasil! Silakan tunggu persetujuan admin.";
                    $jenis_pesan = "success";

                    $nama = "";
                    $nis = "";
                    $username = "";
                    $kelas_id = "";
                } else {
                    $pesan = "Pendaftaran gagal. Silakan coba lagi.";
                    $jenis_pesan = "error";
                }
            }
        }
    }
}

$daftar_kelas = mysqli_query($conn, "
    SELECT k.id, k.nama_kelas, j.nama_jurusan
    FROM kelas k
    LEFT JOIN jurusan j ON k.jurusan_id = j.id
    ORDER BY j.nama_jurusan, k.nama_kelas
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Akun Siswa - PPLG</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f5f3;
    color: #263f32;
    min-height: 100vh;
    padding: 30px;
}

.container {
    max-width: 1200px;
    min-height: 730px;
    margin: auto;
    padding: 35px 50px;
    background: #fafbf7;
    position: relative;
}

.top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 14px;
}

.brand img {
    width: 65px;
    height: 65px;
    object-fit: contain;
}

.brand h3 {
    font-size: 18px;
}

.brand p {
    font-size: 12px;
    color: #718078;
    margin-top: 5px;
}

.portal {
    font-size: 10px;
    letter-spacing: 1px;
}

.content {
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    gap: 45px;
    align-items: center;
}

.left {
    position: relative;
    min-height: 570px;
    padding: 35px 25px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.watermark {
    position: absolute;
    width: 420px;
    max-width: 90%;
    opacity: .10;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    pointer-events: none;
}

.tag {
    background: #e8eee4;
    padding: 7px 15px;
    border-radius: 20px;
    font-size: 12px;
    width: fit-content;
    margin-bottom: 25px;
    position: relative;
}

.left h1 {
    font-size: 38px;
    line-height: 1.2;
    margin-bottom: 20px;
    position: relative;
}

.desc {
    color: #69776e;
    font-size: 14px;
    line-height: 1.7;
    max-width: 390px;
    position: relative;
}

.line {
    width: 32px;
    height: 3px;
    background: #e5ad3d;
    margin: 28px 0 20px;
}

.left h4 {
    font-size: 12px;
    margin-bottom: 10px;
    position: relative;
}

.left small {
    color: #77847b;
    position: relative;
}

.register-card {
    background: white;
    border: 1px solid #dce6dc;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 35px #263f3210;
}

.card-header {
    background: #f0f5ee;
    padding: 25px 28px;
}

.card-header .line {
    margin: 0 0 18px;
}

.card-header small {
    font-size: 10px;
    color: #42614a;
}

.card-header h2 {
    font-size: 23px;
    margin: 15px 0 10px;
}

.card-header p {
    color: #77847b;
    font-size: 12px;
    line-height: 1.5;
}

.card-body {
    padding: 25px 28px;
}

.pesan {
    padding: 12px;
    border-radius: 7px;
    font-size: 13px;
    margin-bottom: 18px;
    line-height: 1.5;
}

.error {
    background: #fff0ed;
    color: #b53b30;
}

.success {
    background: #e8f5e9;
    color: #286343;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    font-size: 12px;
    margin-bottom: 8px;
    font-weight: bold;
}

input[type="text"],
input[type="password"],
select {
    width: 100%;
    padding: 12px 13px;
    border: 1px solid #d4dfd5;
    border-radius: 9px;
    outline: none;
    background: #fbfcfa;
    font-size: 13px;
    color: #263f32;
}

input:focus,
select:focus {
    border-color: #286343;
    box-shadow: 0 0 0 3px #28634312;
}

button {
    width: 100%;
    padding: 14px;
    background: #285b3d;
    color: white;
    border: none;
    border-radius: 9px;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 5px;
}

button:hover {
    background: #19452d;
}

.bottom {
    border-top: 1px solid #edf0eb;
    margin-top: 20px;
    padding-top: 18px;
    text-align: center;
    font-size: 11px;
    color: #849087;
    line-height: 2;
}

.bottom a {
    color: #285b3d;
    font-weight: bold;
    text-decoration: none;
}

.bottom a:hover {
    text-decoration: underline;
}

footer {
    display: flex;
    justify-content: space-between;
    margin-top: 40px;
    font-size: 10px;
    color: #879087;
}

@media(max-width: 900px) {
    body {
        padding: 12px;
    }

    .container {
        padding: 25px 18px;
    }

    .content {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .left {
        min-height: 300px;
        padding: 20px 5px;
    }

    .left h1 {
        font-size: 30px;
    }

    .watermark {
        width: 300px;
    }

    .portal {
        display: none;
    }

    footer {
        gap: 15px;
        flex-wrap: wrap;
    }
}

@media(max-width: 480px) {
    .card-header,
    .card-body {
        padding: 20px;
    }

    .brand img {
        width: 52px;
        height: 52px;
    }
}
</style>
</head>

<body>
<div class="container">

    <div class="top">
        <div class="brand">
            <img src="WhatsApp Image 2026-07-10 at 12.40.23 (4).jpeg" alt="Logo PPLG">
            <div>
                <h3>PPLG</h3>
                <p>SMK Negeri 1 Depok</p>
            </div>
        </div>
        <div class="portal">PORTAL AKADEMIK</div>
    </div>

    <div class="content">

        <div class="left">
            <img
                src="WhatsApp Image 2026-07-10 at 12.40.23 (4).jpeg"
                class="watermark"
                alt=""
            >

            <span class="tag">Pendaftaran Siswa PPLG</span>

            <h1>
                Mulai langkah<br>
                belajarmu bersama kami.
            </h1>

            <p class="desc">
                Daftarkan akun sekolahmu untuk mengakses informasi,
                presensi, dan kegiatan pembelajaran jurusan PPLG.
            </p>

            <div class="line"></div>

            <h4>Pengembangan Perangkat Lunak dan Gim</h4>
            <small>SMK Negeri 1 Depok · Jawa Barat</small>
        </div>

        <div class="register-card">

            <div class="card-header">
                <div class="line"></div>
                <small>PPLG / PENDAFTARAN AKUN</small>
                <h2>Daftar Akun Siswa</h2>
                <p>Silakan isi data diri dengan benar untuk membuat akun.</p>
            </div>

            <div class="card-body">

                <?php if ($pesan !== ""): ?>
                    <div class="pesan <?php echo htmlspecialchars($jenis_pesan); ?>">
                        <?php echo htmlspecialchars($pesan); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" required
                               placeholder="Masukkan nama lengkap"
                               value="<?php echo htmlspecialchars($nama); ?>">
                    </div>

                    <div class="form-group">
                        <label>NIS</label>
                        <input type="text" name="nis" required
                               placeholder="Masukkan NIS"
                               value="<?php echo htmlspecialchars($nis); ?>">
                    </div>

                    <div class="form-group">
                        <label>Kelas</label>
                        <select name="kelas_id" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php while ($k = mysqli_fetch_assoc($daftar_kelas)): ?>
                                <option value="<?php echo $k['id']; ?>"
                                    <?php echo ((string)$kelas_id === (string)$k['id']) ? 'selected' : ''; ?>>
                                    <?php
                                    echo htmlspecialchars(
                                        $k['nama_kelas'] . " - " .
                                        ($k['nama_jurusan'] ?? 'Jurusan belum diatur')
                                    );
                                    ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required
                               placeholder="Buat username"
                               value="<?php echo htmlspecialchars($username); ?>">
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required
                               placeholder="Minimal 8 karakter">
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="konfirmasi" required
                               placeholder="Ulangi password">
                    </div>

                    <button type="submit">Daftar Sekarang</button>

                </form>

                <div class="bottom">
                    Sudah punya akun?
                    <a href="index.php">Login di sini</a>
                    <br>
                    <small>Pendaftaran akan menunggu persetujuan admin.</small>
                </div>

            </div>
        </div>

    </div>

    <footer>
        <span>© 2026 PPLG · SMK Negeri 1 Depok</span>
        <span>Portal pembelajaran sekolah</span>
    </footer>

</div>
</body>
</html>