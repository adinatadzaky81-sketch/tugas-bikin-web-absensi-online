
<?php
require_once "functions.php";

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM users
 WHERE username = ?
 AND aktif = 1
 AND status_pendaftaran = 'disetujui'
 LIMIT 1"
    );

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        $hash = $user['password'];

        // Mendukung password hash dan password lama
        $valid = password_verify($password, $hash);

        if (!$valid && hash_equals($hash, $password)) {
            $valid = true;

            // Perbarui password lama menjadi hash
            $newHash = password_hash($password, PASSWORD_DEFAULT);

            $update = mysqli_prepare(
                $conn,
                "UPDATE users SET password = ? WHERE id = ?"
            );

            mysqli_stmt_bind_param($update, "si", $newHash, $user['id']);
            mysqli_stmt_execute($update);
            mysqli_stmt_close($update);
        }

        if ($valid) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['kelas_id'] = $user['kelas_id'];

            header("Location: dashboard.php");
            exit;
        }
    }

    $pesan = "Username atau password salah!";
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login PPLG - SMK Negeri 1 Depok</title>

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
    grid-template-columns: 1.2fr .8fr;
    gap: 55px;
    align-items: center;
}

.left {
    position: relative;
    min-height: 500px;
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
}

.left small {
    color: #77847b;
}

.login-card {
    background: white;
    border: 1px solid #dce6dc;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 35px #263f3210;
}

.card-header {
    background: #f0f5ee;
    padding: 28px;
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
}

.card-body {
    padding: 28px;
}

.error {
    background: #fff0ed;
    color: #b53b30;
    padding: 12px;
    border-radius: 7px;
    font-size: 13px;
    margin-bottom: 18px;
}

.form-group {
    margin-bottom: 22px;
}

label {
    display: block;
    font-size: 12px;
    margin-bottom: 10px;
}

input[type="text"],
input[type="password"] {
    width: 100%;
    padding: 14px;
    border: 1px solid #d4dfd5;
    border-radius: 9px;
    outline: none;
    background: #fbfcfa;
    font-size: 12px;
}

input:focus {
    border-color: #286343;
}

.remember {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 11px;
    margin: 5px 0 25px;
}

.remember label {
    display: flex;
    align-items: center;
    gap: 7px;
    margin: 0;
}

button {
    width: 100%;
    padding: 15px;
    background: #285b3d;
    color: white;
    border: none;
    border-radius: 9px;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #19452d;
}

.bottom {
    border-top: 1px solid #edf0eb;
    margin-top: 25px;
    padding-top: 22px;
    text-align: center;
    font-size: 11px;
    color: #849087;
    line-height: 2;
}

.bottom strong {
    color: #285b3d;
}

footer {
    display: flex;
    justify-content: space-between;
    margin-top: 50px;
    font-size: 10px;
    color: #879087;
}

@media(max-width: 800px) {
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
        min-height: 350px;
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
}.bottom a {
    color: #285b3d;
    font-weight: bold;
    text-decoration: none;
}

.bottom a:hover {
    text-decoration: underline;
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

            <img src="WhatsApp Image 2026-07-10 at 12.40.23 (4).jpeg"
                 class="watermark" >
           <span class="tag">Ruang belajar PPLG</span>

            <h1>
                Satu langkah<br>
                untuk mulai belajar.
            </h1>

            <p class="desc">
                Masuk ke akunmu untuk mengakses informasi
                dan kegiatan pembelajaran jurusan PPLG.
            </p>

            <div class="line"></div>

            <h4>Pengembangan Perangkat Lunak dan Gim</h4>
            <small>SMK Negeri 1 Depok · Jawa Barat</small>

        </div>

        <div class="login-card">

            <div class="card-header">
                <div class="line"></div>
                <small>PPLG / AKUN SEKOLAH</small>

                <h2>Selamat datang kembali</h2>
                <p>Silakan masuk menggunakan akun sekolahmu.</p>
            </div>

            <div class="card-body">

                <?php if ($pesan !== ""): ?>
                    <div class="error">
                        <?= e($pesan) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text"
                               name="username"
                               placeholder="Masukkan username"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Kata sandi</label>
                        <input type="password"
                               name="password"
                               placeholder="Masukkan kata sandi"
                               required>
                    </div>

                    <div class="remember">
                        <input type="checkbox" name="ingat">
                        <span>Ingat saya</span>
                    </div>

                    <button type="submit">Masuk</button>

                </form>

                <div class="bottom">
        Belum punya akun?<br>
       <a href="daftar.php">Daftar akun siswa</a>
       <br>
      <small>Sudah punya akun? Silakan login.</small>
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
