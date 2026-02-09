<?php
if (!isset($conn)) {
    include '../inc/koneksi.php';
}

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    // Tidak bisa redirect, jadi tampilkan error di halaman
    echo '<div class="alert alert-danger">ID katagori tidak valid.</div>';
    return;
}

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tbl_katagori WHERE id_katagori = " . (int)$id));
if (!$row) {
    echo '<div class="alert alert-warning">Data katagori tidak ditemukan.</div>';
    return;
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_katagori']);
    $nama = trim($_POST['katagori']);

    if ($kode && $nama) {
        $cek = mysqli_query($conn, "SELECT * FROM tbl_katagori WHERE (kode_katagori = '$kode' OR katagori = '$nama') AND id_katagori != " . (int)$id);
        if (mysqli_num_rows($cek) > 0) {
            $error = "Kode atau nama katagori sudah digunakan!";
        } else {
            $query = "UPDATE tbl_katagori SET kode_katagori = '$kode', katagori = '$nama' WHERE id_katagori = " . (int)$id;
            if (mysqli_query($conn, $query)) {
                $success = true;
            } else {
                $error = "Gagal memperbarui data.";
            }
        }
    } else {
        $error = "Semua field wajib diisi.";
    }
}
?>

<?php if ($success): ?>
  <div class="alert alert-success alert-dismissible fade show">
    <strong>Berhasil!</strong> Data katagori telah diperbarui.
    <button type="button" class="close" data-dismiss="alert">&times;</button>
  </div>
  <script>
    setTimeout(function() {
      window.location.href = 'index.php?page=kategori';
    }, 1500);
  </script>
<?php else: ?>
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Edit Katagori</h3>
    </div>
    <div class="card-body">
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Kode Katagori</label>
          <input type="text" name="kode_katagori" class="form-control" required maxlength="20" 
                 value="<?= htmlspecialchars($row['kode_katagori']) ?>">
        </div>
        <div class="form-group">
          <label>Nama Katagori</label>
          <input type="text" name="katagori" class="form-control" required maxlength="100"
                 value="<?= htmlspecialchars($row['katagori']) ?>">
        </div>
        <button type="submit" class="btn btn-warning"><i class="fas fa-sync-alt"></i> Perbarui</button>
        <a href="index.php?page=kategori" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Batal</a>
      </form>
    </div>
  </div>
<?php endif; ?>