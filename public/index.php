<?php
require_once __DIR__."/../inc/db.php";
require_once __DIR__."/../inc/functions.php";

$page_title = "Daftar Peserta";
$list = $conn->query("SELECT * FROM inforemaja ORDER BY id DESC");
$status = $_GET['status'] ?? null;

include __DIR__."/../inc/header.php";
?>

<?php if($status): ?>
  <?php
    $map = [
      'created' => 'Data berhasil ditambahkan.',
      'updated' => 'Data berhasil diubah.',
      'deleted' => 'Data berhasil dihapus.'
    ];
  ?>
  <div class="alert alert-success"><?= h($map[$status] ?? '') ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <strong>Data Tersimpan</strong>
    <a class="btn btn-sm btn-primary" href="index.php"><i class="fa fa-rotate"></i> Muat Ulang</a>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-light">
          <tr class="text-center">
            <th style="width:70px;">No</th>
            <th>Nama</th>
            <th>Alias</th>
            <th>Tgl. Lahir</th>
            <th>JK</th>
            <th>Alamat</th>
            <th style="width:160px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if($list && $list->num_rows>0): ?>
            <?php while($row = $list->fetch_assoc()): ?>
              <tr>
                <td class="text-center"><?= h($row['id']) ?></td>
                <td><?= h($row['nama']) ?></td>
                <td><?= h($row['alias']) ?></td>
                <td><?= h($row['lahir']) ?></td>
                <td><?= h($row['jk']) ?></td>
                <td><?= h($row['alamat']) ?></td>
                <td class="text-center">
                  <a class="btn btn-sm btn-warning" href="form.php?id=<?= h($row['id']) ?>">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                  </a>
                  <a class="btn btn-sm btn-danger"
                     onclick="return confirm('Hapus data ini?')"
                     href="delete.php?id=<?= h($row['id']) ?>">
                    <i class="fa-solid fa-trash"></i> Hapus
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="7" class="text-center text-muted">Belum ada data</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__."/../inc/footer.php"; ?>
