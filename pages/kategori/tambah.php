<?php
if (!isset($conn)) {
    include '../inc/koneksi.php';
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_katagori']);
    $nama = trim($_POST['katagori']);

    if ($kode && $nama) {
        $cek = mysqli_query($conn, "SELECT * FROM tbl_katagori WHERE kode_katagori = '$kode' OR katagori = '$nama'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Kode atau nama katagori sudah digunakan!";
        } else {
            $query = "INSERT INTO tbl_katagori (kode_katagori, katagori) VALUES ('$kode', '$nama')";
            if (mysqli_query($conn, $query)) {
                $success = true;
                // Tidak pakai header(), cukup tandai sukses
            } else {
                $error = "Gagal menyimpan data.";
            }
        }
    } else {
        $error = "Semua field wajib diisi.";
    }
}
?>

<?php if ($success): ?>
  <div class="alert alert-success alert-dismissible fade show">
    <strong>Berhasil!</strong> Data katagori telah ditambahkan.
    <button type="button" class="close" data-dismiss="alert">&times;</button>
  </div>
  <script>
    // Redirect otomatis setelah 1.5 detik
    setTimeout(function() {
      window.location.href = 'index.php?page=kategori';
    }, 1500);
  </script>
<?php else: ?>
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Tambah Katagori Baru</h3>
    </div>
    <div class="card-body">
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Kode Katagori</label>
          <input type="text" name="kode_katagori" class="form-control" required maxlength="20" 
                 value="<?= htmlspecialchars($_POST['kode_katagori'] ?? '') ?>" placeholder="Contoh: KT001">
        </div>
        <div class="form-group">
          <label>Nama Katagori</label>
          <input type="text" name="katagori" class="form-control" required maxlength="100"
                 value="<?= htmlspecialchars($_POST['katagori'] ?? '') ?>" placeholder="Contoh: Alat Lab">
        </div>
        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
        <a href="index.php?page=kategori" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Batal</a>
      </form>
    </div>
  </div>
<?php endif; ?>