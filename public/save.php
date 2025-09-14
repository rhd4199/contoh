<?php
require_once __DIR__."/../inc/db.php";
require_once __DIR__."/../inc/functions.php";

$id     = (int)($_POST['id'] ?? 0);
$nama   = $_POST['nama']   ?? '';
$alias  = $_POST['alias']  ?? '';
$lahir  = $_POST['lahir']  ?? '';
$jk     = $_POST['jk']     ?? '';
$alamat = $_POST['alamat'] ?? '';

// Validasi sangat dasar
if ($nama==='' || $alias==='' || $lahir==='' || $jk==='' || $alamat==='') {
  redirect("form.php".($id? "?id=$id":""), ['error'=>'Lengkapi semua field']);
}

if ($id > 0) {
  // UPDATE
  $sql = "UPDATE inforemaja SET nama=?, alias=?, lahir=?, jk=?, alamat=? WHERE id=?";
  $stmt= $conn->prepare($sql);
  $stmt->bind_param("sssssi", $nama,$alias,$lahir,$jk,$alamat,$id);
  $stmt->execute();
  redirect("index.php", ['status'=>'updated']);
} else {
  // INSERT
  $sql = "INSERT INTO inforemaja(nama,alias,lahir,jk,alamat) VALUES (?,?,?,?,?)";
  $stmt= $conn->prepare($sql);
  $stmt->bind_param("sssss", $nama,$alias,$lahir,$jk,$alamat);
  $stmt->execute();
  redirect("index.php", ['status'=>'created']);
}
