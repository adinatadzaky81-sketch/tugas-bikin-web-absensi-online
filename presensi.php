<?php
require_once "functions.php";
wajib_role('guru');
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $tanggal=$_POST['tanggal']??date('Y-m-d');
    $statuses=$_POST['status']??[];
    $catatan=$_POST['catatan']??[];
    foreach($statuses as $siswa_id=>$status) {
        $siswa_id=(int)$siswa_id;
        if(!in_array($status,['Hadir','Izin','Sakit','Alpa'],true)) continue;
        $cat=trim($catatan[$siswa_id]??'');
        $guru_id=(int)$_SESSION['user_id'];
        $stmt=mysqli_prepare($conn,"INSERT INTO presensi (siswa_id,tanggal,status,catatan,dicatat_oleh) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status),catatan=VALUES(catatan),dicatat_oleh=VALUES(dicatat_oleh)");
        mysqli_stmt_bind_param($stmt,"isssi",$siswa_id,$tanggal,$status,$cat,$guru_id);
        mysqli_stmt_execute($stmt);
    }
    pesan("Presensi berhasil disimpan.","success");
    header("Location: presensi.php?tanggal=".urlencode($tanggal)); exit;
}
$siswa=mysqli_query($conn,"SELECT u.id,u.nama,k.nama_kelas FROM users u LEFT JOIN kelas k ON u.kelas_id=k.id WHERE u.role='siswa' AND u.aktif=1 ORDER BY k.nama_kelas,u.nama");
$tercatat=[];
$stmt=mysqli_prepare($conn,"SELECT siswa_id,status,catatan FROM presensi WHERE tanggal=?");
mysqli_stmt_bind_param($stmt,"s",$tanggal);mysqli_stmt_execute($stmt);
$r=mysqli_stmt_get_result($stmt);while($p=mysqli_fetch_assoc($r))$tercatat[$p['siswa_id']]=$p;
header_halaman("Input Presensi Harian");
?>
<div class="panel"><form method="get" class="filter-form"><label>Pilih tanggal</label><input type="date" name="tanggal" value="<?php echo e($tanggal);?>"><button class="btn">Tampilkan</button></form>
<p class="hint">Pilih status kehadiran setiap siswa, lalu tekan Simpan Presensi.</p>
<form method="post"><input type="hidden" name="tanggal" value="<?php echo e($tanggal);?>">
<div class="table-wrap"><table><tr><th>No</th><th>Nama Siswa</th><th>Kelas</th><th>Status</th><th>Catatan</th></tr>
<?php $no=1;while($s=mysqli_fetch_assoc($siswa)){ $p=$tercatat[$s['id']]??[]; ?>
<tr><td><?php echo $no++;?></td><td><?php echo e($s['nama']);?></td><td><?php echo e($s['nama_kelas']??'-');?></td><td><select name="status[<?php echo $s['id'];?>]"><?php foreach(['Hadir','Izin','Sakit','Alpa'] as $st){?><option <?php echo (($p['status']??'Hadir')===$st)?'selected':'';?>><?php echo $st;?></option><?php }?></select></td><td><input name="catatan[<?php echo $s['id'];?>]" value="<?php echo e($p['catatan']??'');?>" placeholder="Opsional"></td></tr>
<?php }?></table></div><p><button class="btn">Simpan Presensi</button></p></form></div>
<?php footer_halaman(); ?>
