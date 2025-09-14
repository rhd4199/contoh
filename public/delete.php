<?php
require_once __DIR__."/../inc/db.php";
require_once __DIR__."/../inc/functions.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
  $stmt = $conn->prepare("DELETE FROM inforemaja WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
}
redirect("index.php", ['status'=>'deleted']);
