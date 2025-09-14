<?php
require_once __DIR__."/../inc/db.php";
require_once __DIR__."/../inc/functions.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editData = null;

if ($id > 0) {
  $stmt = $conn->prepare("SELECT * FROM inforemaja WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $editData = $stmt->get_result()->fetch_assoc();
}

$page_title = $editData ? ("Edit Data #".$editData['id']) : "Tambah Data";
include __DIR__."/../inc/header.php";
?>

<div class="card">
  <div class="card-header"><strong><?= h($page_title) ?></strong></div>
  <div class="card-body">
    <form method="post" action="save.php" class="row g-3">
      <input type="hidden" name="id" value="<?= h($editData['id'] ?? '') ?>">

      <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" required placeholder="Nama lengkap"
               value="<?= h($editData['nama'] ?? '') ?>">
        <div class="form-text">Gunakan nama sesuai KTP.</div>
      </div>

      <div class="col-md-6">
        <label class="form-label">Alias</label>
        <input type="text" name="alias" class="form-control" required placeholder="Nama panggilan"
               value="<?= h($editData['alias'] ?? '') ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label">Tgl. Lahir</label>
        <input type="date" name="lahir" class="form-control" required
               value="<?= h($editData['lahir'] ?? '') ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jk" class="form-select" required>
          <?php
            $opts = ['','Laki-Laki','Perempuan'];
            $cur  = $editData['jk'] ?? '';
            foreach($opts as $o){
              if($o===''){
                $sel = $editData ? '' : 'selected';
                echo "<option value='' disabled $sel>Pilih Jenis Kelamin</option>";
              } else {
                $sel = ($cur===$o)?'selected':'';
                echo "<option $sel>".h($o)."</option>";
              }
            }
          ?>
        </select>
      </div>

      <div class="col-12">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" required rows="2"
                  placeholder="Alamat sesuai KTP"><?= h($editData['alamat'] ?? '') ?></textarea>
      </div>

      <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-success">
          <?= $editData ? "Simpan Perubahan" : "Simpan" ?>
        </button>
        <a class="btn btn-secondary" href="index.php">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__."/../inc/footer.php"; ?>
