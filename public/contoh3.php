<?php
require_once __DIR__."/../inc/db.php";
require_once __DIR__."/../inc/functions.php";

$page_title = "Daftar Peserta";
$list = $conn->query("SELECT * FROM inforemaja ORDER BY id DESC");
$status = $_GET['status'] ?? null;

include __DIR__."/../inc/header.php";
?>

<?php include __DIR__."/../inc/footer.php"; ?>
