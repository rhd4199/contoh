<?php
// Pastikan file ini di-include setelah inc/functions.php bila perlu fungsi helper
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= h($page_title ?? 'CRUD Remaja Sederhana') ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <style>
    body{ background:#f8fafc; }
    .navbar-brand{ font-weight:700; }
    .card{ box-shadow:0 8px 24px rgba(18,38,63,.06); border-radius:16px; }
  </style>
</head>
<body class="pb-5">
<nav class="navbar navbar-expand-lg bg-white border-bottom mb-4">
  <div class="container">
    <a class="navbar-brand text-primary" href="index.php">CRUD Remaja</a>
    <div class="d-flex gap-2">
      <a class="btn btn-sm btn-success" href="form.php"><i class="fa fa-plus me-1"></i>Tambah</a>
    </div>
  </div>
</nav>
<div class="container">
