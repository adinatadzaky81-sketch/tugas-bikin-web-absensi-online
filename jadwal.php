<?php
require_once "functions.php";
wajib_role('admin');
if (isset($_GET['hapus'])) {
    $id=(int)$_GET['hapus']; $stmt=mysqli_prepare($conn,"DELETE FROM jadwal WHERE id=?");
    mysqli_stmt_bind_param($stmt,"i",$id); mysqli_stmt_execute($stmt);
    pesan("Jadwal dihapus.","success"); header("Location: jadwal.php"); exit;
}
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $kelas_id=(int)($_POST['kelas_id']??0); $hari=$_POST['hari']??'Senin';
    $mulai=$_POST['jam_mulai']??''; $selesai=$_POST['jam_selesai']??'';
    $mapel=trim($_POST['mata_pelajaran']??''); $guru_id=($_POST['guru_id']??'')!==''?(int)$_POST['guru_id']:null;
    $id=(int)($_POST['id']??0);
    if (!$kelas_id || !$mulai || !$selesai || $mapel==='') pesan("Semua data wajib diisi kecuali guru.","error");
    else {
        if($id){
            $stmt=mysqli_prepare($conn,"UPDATE jadwal SET kelas_id=?,hari=?,jam_mulai=?,jam_selesai=?,mata_pelajaran=?,guru_id=? WHERE id=?");
            mysqli_stmt_bind_param($stmt,"issssii",$kelas_id,$hari,$mulai,$selesai,$mapel,$guru_id,$id);
        } else {
            $stmt=mysqli_prepare($conn,"INSERT INTO jadwal (kelas_id,hari,jam_mulai,jam_selesai,mata_pelajaran,guru_id) VALUES (?,?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt,"issssi",$kelas_id,$hari,$mulai,$selesai,$mapel,$guru_id);
        }
        if(mysqli_stmt_execute($stmt)) pesan("Jadwal disimpan.","success"); else pesan("Gagal menyimpan jadwal.","error");
    }
    header("Location: jadwal.php"); exit;
}
$edit=null;
if(isset($_GET['edit'])){$id=(int)$_GET['edit'];$s=mysqli_prepare($conn,"SELECT * FROM jadwal WHERE id=?");mysqli_stmt_bind_param($s,"i",$id);mysqli_stmt_execute($s);$edit=mysqli_fetch_assoc(mysqli_stmt_get_result($s));}
$kelas=mysqli_query($conn,"SELECT * FROM kelas ORDER BY nama_kelas");
$guru=mysqli_query($conn,"SELECT id,nama FROM users WHERE role='guru' ORDER BY nama");
$daftar=mysqli_query($conn,"SELECT j.*,k.nama_kelas,u.nama AS nama_guru FROM jadwal j JOIN kelas k ON j.kelas_id=k.id LEFT JOIN users u ON j.guru_id=u.id ORDER BY FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'),j.jam_mulai");
header_halaman("Jadwal Pelajaran");
?>
<div class="panel"><h2><?php echo $edit?'Ubah Jadwal':'Tambah Jadwal'; ?></h2><form method="post" class="form-grid">
<input type="hidden" name="id" value="<?php echo e($edit['id']??0); ?>">
<div><label>Kelas</label><select name="kelas_id" required><?php while($k=mysqli_fetch_assoc($kelas)){?><option value="<?php echo $k['id'];?>" <?php echo (($edit['kelas_id']??'')==$k['id'])?'selected':'';?>><?php echo e($k['nama_kelas']);?></option><?php } ?></select></div>
<div><label>Hari</label><select name="hari"><?php foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $h){?><option <?php echo (($edit['hari']??'Senin')===$h)?'selected':'';?>><?php echo $h;?></option><?php } ?></select></div>
<div><label>Jam mulai</label><input type="time" name="jam_mulai" required value="<?php echo e($edit['jam_mulai']??'07:00');?>"></div>
<div><label>Jam selesai</label><input type="time" name="jam_selesai" required value="<?php echo e($edit['jam_selesai']??'08:00');?>"></div>
<div><label>Mata pelajaran</label><input name="mata_pelajaran" required value="<?php echo e($edit['mata_pelajaran']??'');?>"></div>
<div><label>Guru</label><select name="guru_id"><option value="">- Pilih guru -</option><?php while($g=mysqli_fetch_assoc($guru)){?><option value="<?php echo $g['id'];?>" <?php echo (($edit['guru_id']??'')==$g['id'])?'selected':'';?>><?php echo e($g['nama']);?></option><?php } ?></select></div>
<div class="form-action"><button class="btn">Simpan Jadwal</button> <a class="btn btn-secondary" href="jadwal.php">Batal</a></div>
</form></div>
<div class="panel"><h2>Daftar Jadwal</h2><div class="table-wrap"><table><tr><th>No</th><th>Hari</th><th>Jam</th><th>Kelas</th><th>Mata Pelajaran</th><th>Guru</th><th>Aksi</th></tr>
<?php $no=1;while($j=mysqli_fetch_assoc($daftar)){?><tr><td><?php echo $no++;?></td><td><?php echo e($j['hari']);?></td><td><?php echo substr($j['jam_mulai'],0,5).' - '.substr($j['jam_selesai'],0,5);?></td><td><?php echo e($j['nama_kelas']);?></td><td><?php echo e($j['mata_pelajaran']);?></td><td><?php echo e($j['nama_guru']??'-');?></td><td><a href="jadwal.php?edit=<?php echo $j['id'];?>">Edit</a> | <a class="link-hapus" onclick="return confirm('Hapus jadwal?')" href="jadwal.php?hapus=<?php echo $j['id'];?>">Hapus</a></td></tr><?php }?></table></div></div>
<?php footer_halaman(); ?>
