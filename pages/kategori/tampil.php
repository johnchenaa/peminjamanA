<?php
// Pastikan koneksi tersedia
if (!isset($conn)) {
    include '../inc/koneksi.php';
}

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    echo '<div class="alert alert-danger">ID katagori tidak valid.</div>';
    return;
}

// Ambil data kategori
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tbl_katagori WHERE id_katagori = " . (int)$id));

if (!$row) {
    echo '<div class="alert alert-warning">Data katagori tidak ditemukan.</div>';
    return;
}
?>

<div class="card">
  <div class="card-header bg-info">
    <h3 class="card-title">Detail Katagori</h3>
  </div>
  <div class="card-body">
    <table class="table table-bordered">
      <tr>
        <th width="20%">Kode Katagori</th>
        <td><?= htmlspecialchars($row['kode_katagori']) ?></td>
      </tr>
      <tr>
        <th>Nama Katagori</th>
        <td><?= htmlspecialchars($row['katagori']) ?></td>
      </tr>
    </table>

    <div class="mt-3">
      <a href="index.php?page=kategori_edit&id=<?= $row['id_katagori'] ?>" class="btn btn-warning">
        <i class="fas fa-edit"></i> Edit
      </a>
      <a href="index.php?page=kategori" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
      </a>
    </div>
  </div>
</div>