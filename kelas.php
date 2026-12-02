
<?php
require_once "functions.php";
wajib_role('admin');

// PROSES HAPUS KELAS
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    // Cek apakah kelas masih memiliki siswa
    $stmt = mysqli_prepare($conn,
        "SELECT COUNT(*) AS total FROM users WHERE kelas_id=?"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $cek = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($cek['total'] > 0) {
        pesan("Kelas tidak bisa dihapus karena masih memiliki siswa.", "error");
    } else {
        $stmt = mysqli_prepare($conn, "DELETE FROM kelas WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            pesan("Kelas berhasil dihapus.", "success");
        } else {
            pesan("Gagal menghapus kelas.", "error");
        }
    }

    header("Location: kelas.php");
    exit;
}

// PROSES TAMBAH DAN EDIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $nama = trim($_POST['nama_kelas'] ?? '');
    $jurusan_id = (int) ($_POST['jurusan_id'] ?? 0);
    $tingkat = $_POST['tingkat'] ?? '';
    $tahun = trim($_POST['tahun_ajaran'] ?? '');

    $tingkat_valid = ['X', 'XI', 'XII'];

    if (
        $nama === '' ||
        $tahun === '' ||
        $jurusan_id <= 0 ||
        !in_array($tingkat, $tingkat_valid, true)
    ) {
        pesan("Semua data kelas wajib diisi dengan benar.", "error");
    } else {
        // Pastikan jurusan tersedia
        $cek = mysqli_prepare($conn,
            "SELECT id FROM jurusan WHERE id=?"
        );
        mysqli_stmt_bind_param($cek, "i", $jurusan_id);
        mysqli_stmt_execute($cek);
        $jurusan_ada = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($jurusan_ada) === 0) {
            pesan("Jurusan tidak ditemukan.", "error");
        } else {
            if ($id > 0) {
                $stmt = mysqli_prepare($conn,
                    "UPDATE kelas
                     SET nama_kelas=?, jurusan_id=?, tingkat=?, tahun_ajaran=?
                     WHERE id=?"
                );
                mysqli_stmt_bind_param(
                    $stmt, "sissi",
                    $nama, $jurusan_id, $tingkat, $tahun, $id
                );
            } else {
                $stmt = mysqli_prepare($conn,
                    "INSERT INTO kelas
                     (nama_kelas, jurusan_id, tingkat, tahun_ajaran)
                     VALUES (?, ?, ?, ?)"
                );
                mysqli_stmt_bind_param(
                    $stmt, "siss",
                    $nama, $jurusan_id, $tingkat, $tahun
                );
            }

            if (mysqli_stmt_execute($stmt)) {
                pesan("Data kelas berhasil disimpan.", "success");
            } else {
                pesan("Gagal menyimpan data kelas.", "error");
            }
        }
    }

    header("Location: kelas.php");
    exit;
}

// DATA UNTUK EDIT
$edit = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM kelas WHERE id=?"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// DAFTAR JURUSAN
$jurusan = mysqli_query($conn,
    "SELECT * FROM jurusan ORDER BY nama_jurusan ASC"
);

// DAFTAR KELAS
$daftar = mysqli_query($conn, "
    SELECT
        k.*,
        j.nama_jurusan,
        COUNT(u.id) AS jumlah_siswa
    FROM kelas k
    LEFT JOIN jurusan j ON k.jurusan_id = j.id
    LEFT JOIN users u
        ON u.kelas_id = k.id AND u.role = 'siswa'
    GROUP BY k.id
    ORDER BY k.tingkat, k.nama_kelas
");

header_halaman("Kelola Kelas");
?>

<div class="panel">
    <h2><?php echo $edit ? 'Edit Kelas' : 'Tambah Kelas'; ?></h2>

    <form method="post" class="form-grid">

        <input type="hidden" name="id"
        value="<?php echo e($edit['id'] ?? 0); ?>">

        <div>
            <label>Nama Kelas</label>
            <input
                type="text"
                name="nama_kelas"
                required
                placeholder="Contoh: XI PPLG 1"
                value="<?php echo e($edit['nama_kelas'] ?? ''); ?>">
        </div>

        <div>
            <label>Jurusan</label>
            <select name="jurusan_id" required>
                <option value="">-- Pilih Jurusan --</option>

                <?php while ($j = mysqli_fetch_assoc($jurusan)) { ?>
                    <option
                        value="<?php echo $j['id']; ?>"
                        <?php echo (($edit['jurusan_id'] ?? '') == $j['id']) ? 'selected' : ''; ?>>
                        <?php echo e($j['nama_jurusan']); ?>
                    </option>
                <?php } ?>

            </select>
        </div>

        <div>
            <label>Tingkat</label>
            <select name="tingkat" required>
                <option value="">-- Pilih Tingkat --</option>

                <?php
                $tingkatan = ['X', 'XI', 'XII'];
                foreach ($tingkatan as $t) {
                ?>
                    <option value="<?php echo $t; ?>"
                        <?php echo (($edit['tingkat'] ?? '') === $t) ? 'selected' : ''; ?>>
                        <?php echo $t; ?>
                    </option>
                <?php } ?>

            </select>
        </div>

        <div>
            <label>Tahun Ajaran</label>
            <input
                type="text"
                name="tahun_ajaran"
                required
                placeholder="Contoh: 2026/2027"
                value="<?php echo e($edit['tahun_ajaran'] ?? '2026/2027'); ?>">
        </div>

        <div class="form-action">
            <button type="submit" class="btn">Simpan Kelas</button>
            <a href="kelas.php" class="btn btn-secondary">Batal</a>
        </div>

    </form>
</div>

<div class="panel">
    <h2>Daftar Kelas</h2>

    <div class="table-wrap">
        <table>
            <tr>
                <th>No</th>
                <th>Nama Kelas</th>
                <th>Jurusan</th>
                <th>Tingkat</th>
                <th>Tahun Ajaran</th>
                <th>Jumlah Siswa</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            while ($k = mysqli_fetch_assoc($daftar)) {
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo e($k['nama_kelas']); ?></td>
                    <td><?php echo e($k['nama_jurusan'] ?? 'Belum diatur'); ?></td>
                    <td><?php echo e($k['tingkat'] ?? '-'); ?></td>
                    <td><?php echo e($k['tahun_ajaran']); ?></td>
                    <td><?php echo $k['jumlah_siswa']; ?></td>
                    <td>
                        <a href="kelas.php?edit=<?php echo $k['id']; ?>">Edit</a>
                        |
                        <a
                            class="link-hapus"
                            onclick="return confirm('Yakin ingin menghapus kelas ini?')"
                            href="kelas.php?hapus=<?php echo $k['id']; ?>">
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php } ?>

        </table>
    </div>
</div>

<?php footer_halaman(); ?>
