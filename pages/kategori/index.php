<?php
// Tidak perlu include koneksi lagi — sudah di-load di index.php induk
// Tapi untuk keamanan, pastikan $conn tersedia
if (!isset($conn)) {
    include '../inc/koneksi.php';
}

$result = mysqli_query($conn, "SELECT * FROM tbl_katagori ORDER BY kode_katagori ASC");
$daftar = [];
while ($row = mysqli_fetch_assoc($result)) {
    $daftar[] = $row;
}
?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Daftar Katagori</h3>
    <div class="card-tools">
      <a href="index.php?page=kategori_tambah" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Tambah Katagori
      </a>
    </div>
  </div>
  <div class="card-body">
    <?php if (isset($_GET['success'])): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        Data berhasil <?= $_GET['success'] == 'add' ? 'ditambahkan' : ($_GET['success'] == 'edit' ? 'diperbarui' : 'dihapus') ?>.
        <button type="button" class="close" data-dismiss="alert">&times;</button>
      </div>
    <?php endif; ?>

    <?php if (empty($daftar)): ?>
      <div class="alert alert-info">Belum ada data katagori.</div>
    <?php else: ?>
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>No</th>
            <th>Kode Katagori</th>
            <th>Nama Katagori</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; foreach ($daftar as $row): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['kode_katagori']) ?></td>
            <td><?= htmlspecialchars($row['katagori']) ?></td>
            <td>
          <a href="index.php?page=kategori_tampil&id=<?= $row['id_katagori'] ?>" class="btn btn-info btn-sm">
           <i class="fas fa-eye"></i> Lihat
          </a>
         <a href="index.php?page=kategori_edit&id=<?= $row['id_katagori'] ?>" class="btn btn-warning btn-sm">
         <i class="fas fa-edit"></i> Edit
      </a>
       <a href="pages/kategori/hapus.php?id=<?= $row['id_katagori'] ?>" 
         class="btn btn-danger btn-sm" 
         onclick="return confirm('Yakin ingin menghapus?')">
       <i class="fas fa-trash"></i> Hapus
     </a>
      </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>  