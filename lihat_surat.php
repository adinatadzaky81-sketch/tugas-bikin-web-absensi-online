<?php
require_once "functions.php";
wajib_role(['guru','admin']);
$id=(int)($_GET['id']??0);
$stmt=mysqli_prepare($conn,"SELECT foto_surat FROM pengajuan WHERE id=?");
mysqli_stmt_bind_param($stmt,"i",$id);mysqli_stmt_execute($stmt);
$p=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$p){http_response_code(404);exit("Pengajuan tidak ditemukan.");}
$path=__DIR__.'/uploads/'.$p['foto_surat'];
if(!is_file($path)){http_response_code(404);exit("File surat tidak ditemukan.");}
$ext=strtolower(pathinfo($path,PATHINFO_EXTENSION));
header('Content-Type: '.($ext==='png'?'image/png':'image/jpeg'));
header('X-Content-Type-Options: nosniff');
readfile($path);
