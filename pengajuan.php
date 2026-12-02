<?php
require_once "functions.php";
wajib_role('guru');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id=(int)($_POST['id']??0); $status=$_POST['status']??''; $catatan=trim($_POST['catatan']??'');
    if(!in_array($status,['Disetujui','Ditolak'],true)) pesan("Status tidak valid.","error");
    else {
        $guru_id=(int)$_SESSION['user_id'];
        $stmt=mysqli_prepare($conn,"UPDATE pengajuan SET status=?,catatan_guru=?,diproses_oleh=? WHERE id=? AND status='Menunggu'");
        mysqli_stmt_bind_param($stmt,"ssii",$status,$catatan,$guru_id,$id);
        mysqli_stmt_execute($stmt);
        if(mysqli_stmt_affected_rows($stmt)>0 && $status==='Disetujui') {
            $s=mysqli_prepare($conn,"SELECT siswa_id,tanggal,jenis FROM pengajuan WHERE id=?");
            mysqli_stmt_bind_param($s,"i",$id);mysqli_stmt_execute($s);
            $data=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
            if($data) {
                $cat="Pengajuan ".$data['jenis']." disetujui";
                $stmt2=mysqli_prepare($conn,"INSERT INTO presensi (siswa_id,tanggal,status,catatan,dicatat_oleh) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status),catatan=VALUES(catatan),dicatat_oleh=VALUES(dicatat_oleh)");
                $guru_id=(int)$_SESSION['user_id'];
                mysqli_stmt_bind_param($stmt2,"isssi",$data['siswa_id'],$data['tanggal'],$data['jenis'],$cat,$guru_id);
                mysqli_stmt_execute($stmt2);
            }
        }
        pesan("Pengajuan telah diproses.","success");
    }
    header("Location: pengajuan.php");exit;
}
$daftar=mysqli_query($conn,"SELECT p.*,u.nama,k.nama_kelas FROM pengajuan p JOIN users u ON p.siswa_id=u.id LEFT JOIN kelas k ON u.kelas_id=k.id ORDER BY FIELD(p.status,'Menunggu','Disetujui','Ditolak'),p.dibuat_pada DESC");
header_halaman("Pengajuan Izin / Sakit");
?>
<div class="panel"><p>Periksa foto surat siswa. Jika disetujui, status Izin/Sakit akan masuk ke presensi secara otomatis.</p>
<div class="table-wrap"><table><tr><th>Siswa</th><th>Kelas</th><th>Tanggal</th><th>Jenis</th><th>Alasan</th><th>Surat</th><th>Status</th><th>Proses</th></tr>
<?php while($p=mysqli_fetch_assoc($daftar)){?>
<tr><td><?php echo e($p['nama']);?></td><td><?php echo e($p['nama_kelas']??'-');?></td><td><?php echo e(format_tanggal($p['tanggal']));?></td><td><?php echo e($p['jenis']);?></td><td><?php echo e($p['alasan']);?></td><td><a href="lihat_surat.php?id=<?php echo $p['id'];?>" target="_blank">Lihat foto</a></td><td><span class="status"><?php echo e($p['status']);?></span><?php if($p['catatan_guru']) echo '<br><small>'.e($p['catatan_guru']).'</small>';?></td><td>
<?php if($p['status']==='Menunggu'){?><form method="post" class="proses-form"><input type="hidden" name="id" value="<?php echo $p['id'];?>"><input name="catatan" placeholder="Catatan (opsional)"><button class="btn btn-small" name="status" value="Disetujui">Setujui</button><button class="btn btn-danger btn-small" name="status" value="Ditolak">Tolak</button></form><?php }else{echo '-';}?>
</td></tr>
<?php }?></table></div></div>
<?php footer_halaman(); ?>
