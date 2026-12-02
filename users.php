<?php
require_once "functions.php";
wajib_role('admin');

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    if ($id !== (int)$_SESSION['user_id']) {
        $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        pesan("Data pengguna dihapus.", "success");
    } else {
        pesan("Akun yang sedang digunakan tidak bisa dihapus.", "error");
    }
    header("Location: users.php"); exit;
}

// Proses persetujuan pendaftaran siswa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi_pendaftaran'])) {
    $id = (int)($_POST['id'] ?? 0);
    $aksi = $_POST['aksi_pendaftaran'];

    if ($id > 0 && in_array($aksi, ['setujui', 'tolak'], true)) {
        $status = ($aksi === 'setujui') ? 'disetujui' : 'ditolak';

        $stmt = mysqli_prepare($conn, "
            UPDATE users
            SET status_pendaftaran=?
            WHERE id=? AND role='siswa'
        ");

        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        mysqli_stmt_execute($stmt);

        pesan(
            $status === 'disetujui'
                ? 'Pendaftaran siswa berhasil disetujui.'
                : 'Pendaftaran siswa ditolak.',
            'success'
        );
    }

    header("Location: users.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'siswa';
    $kelas_id = ($_POST['kelas_id'] ?? '') !== '' ? (int)$_POST['kelas_id'] : null;
    $id = (int)($_POST['id'] ?? 0);

    if ($nama === '' || $username === '' || !in_array($role, ['admin','guru','siswa'], true)) {
        pesan("Nama, username, dan role wajib diisi.", "error");
    } elseif ($id > 0) {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "UPDATE users SET nama=?, username=?, password=?, role=?, kelas_id=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssssii", $nama, $username, $hash, $role, $kelas_id, $id);
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE users SET nama=?, username=?, role=?, kelas_id=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssii", $nama, $username, $role, $kelas_id, $id);
        }
        if (mysqli_stmt_execute($stmt)) pesan("Data pengguna berhasil diubah.", "success");
        else pesan("Gagal menyimpan. Username mungkin sudah digunakan.", "error");
    } else {
        if ($password === '') $password = 'password';
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (nama, username, password, role, kelas_id) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssssi", $nama, $username, $hash, $role, $kelas_id);
        if (mysqli_stmt_execute($stmt)) pesan("Pengguna berhasil ditambahkan.", "success");
        else pesan("Gagal menambah pengguna. Cek apakah username sudah dipakai.", "error");
    }
    header("Location: users.php"); exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}
$kelas = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas");
$pendaftar = mysqli_query($conn, "
    SELECT u.id, u.nama, u.nis, u.username, k.nama_kelas
    FROM users u
    LEFT JOIN kelas k ON u.kelas_id = k.id
    WHERE u.role='siswa'
    AND u.status_pendaftaran='menunggu'
    ORDER BY u.dibuat_pada ASC
");
$daftar = mysqli_query($conn, "
    SELECT u.*, k.nama_kelas
    FROM users u
    LEFT JOIN kelas k ON u.kelas_id = k.id
    WHERE u.status_pendaftaran = 'disetujui'
    ORDER BY u.role, u.nama
");
header_halaman("Data Pengguna");
?>
<div class="panel">
<h2><?php echo $edit ? 'Ubah Pengguna' : 'Tambah Pengguna'; ?></h2>
<form method="post" class="form-grid">
    <input type="hidden" name="id" value="<?php echo e($edit['id'] ?? 0); ?>">
    <div><label>Nama lengkap</label><input name="nama" required value="<?php echo e($edit['nama'] ?? ''); ?>"></div>
    <div><label>Username</label><input name="username" required value="<?php echo e($edit['username'] ?? ''); ?>"></div>
    <div><label>Password <?php echo $edit ? '(kosongkan jika tidak diganti)' : '(default: password)'; ?></label><input type="password" name="password" <?php echo $edit ? '' : ''; ?>></div>
    <div><label>Role</label><select name="role">
        <?php foreach (['admin'=>'Admin','guru'=>'Guru','siswa'=>'Siswa'] as $val=>$label) { ?>
        <option value="<?php echo $val; ?>" <?php echo (($edit['role'] ?? 'siswa')===$val)?'selected':''; ?>><?php echo $label; ?></option>
        <?php } ?>
    </select></div>
    <div><label>Kelas (untuk siswa)</label><select name="kelas_id"><option value="">- Tidak ada -</option>
        <?php while ($k = mysqli_fetch_assoc($kelas)) { ?><option value="<?php echo $k['id']; ?>" <?php echo (($edit['kelas_id'] ?? '')==$k['id'])?'selected':''; ?>><?php echo e($k['nama_kelas'].' - '.$k['tahun_ajaran']); ?></option><?php } ?>
    </select></div>
    <div class="form-action"><button class="btn">Simpan</button> <a class="btn btn-secondary" href="users.php">Bersihkan</a></div>
</form>
<p class="hint">Jika password saat menambah pengguna dikosongkan, password awalnya adalah <b>password</b>. Minta pengguna menggantinya setelah login.</p>
</div>
<div class="panel">
    <h2>Pendaftaran Menunggu Persetujuan</h2>

    <div class="table-wrap">
        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIS</th>
                <th>Username</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>

            <?php $no=1; while ($p = mysqli_fetch_assoc($pendaftar)) { ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo e($p['nama']); ?></td>
                <td><?php echo e($p['nis']); ?></td>
                <td><?php echo e($p['username']); ?></td>
                <td><?php echo e($p['nama_kelas'] ?? '-'); ?></td>
                <td>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="id"
                               value="<?php echo $p['id']; ?>">
                        <button class="btn" name="aksi_pendaftaran"
                                value="setujui">Setujui</button>
                        <button class="btn btn-secondary"
                                name="aksi_pendaftaran"
                                value="tolak">Tolak</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>
<div class="panel">
<h2>Daftar Pengguna</h2>
<div class="table-wrap"><table><tr><th>No</th><th>Nama</th><th>Username</th><th>Role</th><th>Kelas</th><th>Aksi</th></tr>
<?php $no=1; while ($u = mysqli_fetch_assoc($daftar)) { ?>
<tr><td><?php echo $no++; ?></td><td><?php echo e($u['nama']); ?></td><td><?php echo e($u['username']); ?></td><td><?php echo e(ucfirst($u['role'])); ?></td><td><?php echo e($u['nama_kelas'] ?? '-'); ?></td><td><a href="users.php?edit=<?php echo $u['id']; ?>">Edit</a> | <a class="link-hapus" onclick="return confirm('Hapus pengguna ini?')" href="users.php?hapus=<?php echo $u['id']; ?>">Hapus</a></td></tr>
<?php } ?>
</table></div></div>
<?php footer_halaman(); ?>
