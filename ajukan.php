
<?php
require_once "functions.php";
wajib_role('siswa');

// Ambil nama dan kelas dari akun yang sedang login
$siswa_id = (int) $_SESSION['user_id'];

$stmtProfil = mysqli_prepare($conn, "
    SELECT u.nama, k.nama_kelas
    FROM users u
    LEFT JOIN kelas k ON u.kelas_id = k.id
    WHERE u.id = ?
    LIMIT 1
");

mysqli_stmt_bind_param($stmtProfil, "i", $siswa_id);
mysqli_stmt_execute($stmtProfil);
$profil = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtProfil));

if (!$profil) {
    die("Data siswa tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = $_POST['tanggal'] ?? '';
    $jenis = $_POST['jenis'] ?? 'Izin';
    $alasan = trim($_POST['alasan'] ?? '');

    if (!in_array($jenis, ['Izin', 'Sakit'], true) || !$tanggal || $alasan === '') {
        pesan("Tanggal, jenis, dan alasan wajib diisi.", "error");
    } elseif (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        pesan("Foto surat wajib diunggah.", "error");
    } else {
        $foto = $_FILES['foto'];
        $ukuranMaks = 2 * 1024 * 1024;
        $info = @getimagesize($foto['tmp_name']);
        $mime = $info['mime'] ?? '';

        $ext = ($mime === 'image/jpeg') ? 'jpg' :
               (($mime === 'image/png') ? 'png' : '');

        if ($ext === '' || $foto['size'] > $ukuranMaks) {
            pesan("Foto harus JPG/PNG dan maksimal 2 MB.", "error");
        } else {
            $folder = __DIR__ . '/uploads';

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $namaFile = 'surat_' . $siswa_id . '_' .
                        bin2hex(random_bytes(6)) . '.' . $ext;

            if (move_uploaded_file($foto['tmp_name'], $folder . '/' . $namaFile)) {
                $stmt = mysqli_prepare($conn, "
                    INSERT INTO pengajuan
                    (siswa_id, tanggal, jenis, alasan, foto_surat)
                    VALUES (?, ?, ?, ?, ?)
                ");

                mysqli_stmt_bind_param(
                    $stmt, "issss",
                    $siswa_id, $tanggal, $jenis, $alasan, $namaFile
                );

                if (mysqli_stmt_execute($stmt)) {
                    pesan("Pengajuan berhasil dikirim.", "success");
                } else {
                    @unlink($folder . '/' . $namaFile);
                    pesan("Pengajuan gagal disimpan.", "error");
                }
            } else {
                pesan("Foto gagal diunggah.", "error");
            }
        }
    }

    header("Location: ajukan.php");
    exit;
}

header_halaman("Pengajuan Izin / Sakit");
?>

<div class="panel narrow">
    <p>Isi formulir berikut untuk mengajukan izin atau sakit.</p>

    <label>Nama Siswa</label>
    <input type="text"
           value="<?php echo e($profil['nama']); ?>"
           readonly>

    <label>Kelas</label>
    <input type="text"
           value="<?php echo e($profil['nama_kelas'] ?? 'Belum diatur'); ?>"
           readonly>

    <form method="post" enctype="multipart/form-data">

        <label>Tanggal izin/sakit</label>
        <input type="date" name="tanggal" required
               value="<?php echo date('Y-m-d'); ?>">

        <label>Jenis pengajuan</label>
        <select name="jenis">
            <option value="Izin">Izin</option>
            <option value="Sakit">Sakit</option>
        </select>

        <label>Alasan</label>
        <textarea name="alasan" rows="4" required
                  placeholder="Tulis alasan izin atau sakit"></textarea>

        <label>Foto surat (JPG/PNG, maksimal 2 MB)</label>
        <input type="file" name="foto"
               accept=".jpg,.jpeg,.png,image/jpeg,image/png"
               required>

        <button class="btn">Kirim Pengajuan</button>
    </form>
</div>

<?php footer_halaman(); ?>
