<?php
require_once "functions.php";
wajib_role('siswa');
$id=(int)$_SESSION['user_id'];
$stmt=mysqli_prepare($conn,"SELECT tanggal,status,catatan FROM presensi WHERE siswa_id=? ORDER BY tanggal DESC LIMIT 100");
mysqli_stmt_bind_param($stmt,"i",$id);mysqli_stmt_execute($stmt);$presensi=mysqli_stmt_get_result($stmt);
$stmt2=mysqli_prepare($conn,"SELECT tanggal,jenis,alasan,status,catatan_guru FROM pengajuan WHERE siswa_id=? ORDER BY dibuat_pada DESC");
mysqli_stmt_bind_param($stmt2,"i",$id);mysqli_stmt_execute($stmt2);$pengajuan=mysqli_stmt_get_result($stmt2);
header_halaman("Riwayat Kehadiran Saya");
?>
<div class="panel"><h2>Riwayat Presensi</h2><div class="table-wrap"><table><tr><th>Tanggal</th><th>Status</th><th>Catatan</th></tr>
<?php while($p=mysqli_fetch_assoc($presensi)){?><tr><td><?php echo e(format_tanggal($p['tanggal']));?></td><td><?php echo e($p['status']);?></td><td><?php echo e($p['catatan']??'-');?></td></tr><?php }?></table></div></div>
<div class="panel"><h2>Riwayat Pengajuan</h2><div class="table-wrap"><table><tr><th>Tanggal</th><th>Jenis</th><th>Alasan</th><th>Status</th><th>Catatan Guru</th></tr>
<?php while($p=mysqli_fetch_assoc($pengajuan)){?><tr><td><?php echo e(format_tanggal($p['tanggal']));?></td><td><?php echo e($p['jenis']);?></td><td><?php echo e($p['alasan']);?></td><td><?php echo e($p['status']);?></td><td><?php echo e($p['catatan_guru']??'-');?></td></tr><?php }?></table></div></div>
<?php footer_halaman(); ?>
