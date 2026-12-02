<?php
require_once "functions.php";
wajib_role(['admin','guru']);
$bulan=$_GET['bulan']??date('Y-m');
$kelas_id=(int)($_GET['kelas_id']??0);
$kelas=mysqli_query($conn,"SELECT * FROM kelas ORDER BY nama_kelas");
$where="DATE_FORMAT(p.tanggal,'%Y-%m')=?";
if($_SESSION['role']==='guru' && $kelas_id>0) $where.=" AND u.kelas_id=".(int)$kelas_id;
elseif($_SESSION['role']==='admin' && $kelas_id>0) $where.=" AND u.kelas_id=".(int)$kelas_id;
$sql="SELECT u.id,u.nama,k.nama_kelas,
SUM(p.status='Hadir') AS hadir,SUM(p.status='Izin') AS izin,SUM(p.status='Sakit') AS sakit,SUM(p.status='Alpa') AS alpa,COUNT(p.id) AS total
FROM users u LEFT JOIN kelas k ON u.kelas_id=k.id
LEFT JOIN presensi p ON p.siswa_id=u.id AND DATE_FORMAT(p.tanggal,'%Y-%m')=?
WHERE u.role='siswa' AND u.status_pendaftaran='disetujui'";
if($kelas_id>0) $sql.=" AND u.kelas_id=".(int)$kelas_id;
$sql.=" GROUP BY u.id ORDER BY k.nama_kelas,u.nama";
$stmt=mysqli_prepare($conn,$sql);mysqli_stmt_bind_param($stmt,"s",$bulan);mysqli_stmt_execute($stmt);$daftar=mysqli_stmt_get_result($stmt);

if(isset($_GET['csv'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="rekap-presensi-'.$bulan.'.csv"');
    $out=fopen('php://output','w');
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($out,['Nama Siswa','Kelas','Hadir','Izin','Sakit','Alpa','Total Tercatat','Persentase Hadir']);
    while($r=mysqli_fetch_assoc($daftar)){
        $persen=$r['total']>0?round(($r['hadir']/$r['total'])*100,2):0;
        fputcsv($out,[$r['nama'],$r['nama_kelas']??'-',$r['hadir']??0,$r['izin']??0,$r['sakit']??0,$r['alpa']??0,$r['total']??0,$persen.'%']);
    }
    fclose($out);exit;
}
header_halaman($_SESSION['role']==='admin'?'Rekap Presensi Sekolah':'Rekap Presensi Siswa');
?>
<div class="panel"><form method="get" class="filter-form"><label>Bulan</label><input type="month" name="bulan" value="<?php echo e($bulan);?>">
<label>Kelas</label><select name="kelas_id"><option value="0">Semua kelas</option><?php while($k=mysqli_fetch_assoc($kelas)){?><option value="<?php echo $k['id'];?>" <?php echo $kelas_id===$k['id']?'selected':'';?>><?php echo e($k['nama_kelas']);?></option><?php }?></select>
<button class="btn">Tampilkan</button><button class="btn btn-secondary" name="csv" value="1">Ekspor CSV/Excel</button></form>
<p class="hint">Persentase dihitung dari jumlah status Hadir dibagi semua presensi yang tercatat pada bulan tersebut.</p>
<div class="table-wrap"><table><tr><th>No</th><th>Nama Siswa</th><th>Kelas</th><th>Hadir</th><th>Izin</th><th>Sakit</th><th>Alpa</th><th>Total</th><th>Hadir (%)</th></tr>
<?php $no=1;while($r=mysqli_fetch_assoc($daftar)){ $total=(int)$r['total'];$hadir=(int)$r['hadir'];$persen=$total>0?round(($hadir/$total)*100,1):0;?>
<tr><td><?php echo $no++;?></td><td><?php echo e($r['nama']);?></td><td><?php echo e($r['nama_kelas']??'-');?></td><td><?php echo $hadir;?></td><td><?php echo (int)$r['izin'];?></td><td><?php echo (int)$r['sakit'];?></td><td><?php echo (int)$r['alpa'];?></td><td><?php echo $total;?></td><td><?php echo $persen;?>%</td></tr>
<?php }?></table></div></div>
<?php footer_halaman(); ?>
