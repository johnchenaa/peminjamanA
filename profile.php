<?php
session_start();
if (!isset($_SESSION['id_users'])) {
    header("Location: login.php");
    exit;
}


include 'inc/koneksi.php';

$id = $_SESSION['id_users'];

// ambil data user
$query = mysqli_query($conn, "SELECT * FROM users WHERE id_users='$id'");
$user  = mysqli_fetch_assoc($query);

// update profile
if (isset($_POST['update'])) {
    $nama   = $_POST['nama_lengkap'];
    $alamat = $_POST['alamat'];
    $notlp  = $_POST['notlp'];
    $email  = $_POST['email'];
    $jk     = $_POST['jenis_kelamin'];

    mysqli_query($conn, "UPDATE users SET
        nama_lengkap='$nama',
        alamat='$alamat',
        notlp='$notlp',
        email='$email',
        jenis_kelamin='$jk'
        WHERE id_users='$id'
    ");

    header("Location: profile.php?success=1");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Profile | AdminLTE</title>
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

<?php include 'partial/navbar.php'; ?>
<?php include 'partial/sidebar.php'; ?>

<div class="content-wrapper">
<section class="content-header">
  <div class="container-fluid">
    <h1>Profile</h1>
  </div>
</section>

<section class="content">
<div class="container-fluid">

<?php if (isset($_GET['success'])) { ?>
<div class="alert alert-success">
  Profile berhasil diperbarui
</div>
<?php } ?>

<div class="row">
  <div class="col-md-6">

    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Data Profil</h3>
      </div>

      <form method="post">
        <div class="card-body">

          <div class="form-group">
            <label>Username</label>
            <input type="text" class="form-control" value="<?=$user['username'];?>" readonly>
          </div>

          <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control"
                   value="<?=$user['nama_lengkap'];?>" required>
          </div>

          <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"><?=$user['alamat'];?></textarea>
          </div>

          <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="notlp" class="form-control"
                   value="<?=$user['notlp'];?>">
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                   value="<?=$user['email'];?>">
          </div>

          <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control">
              <option value="">- Pilih -</option>
              <option value="Laki-laki" <?=$user['jenis_kelamin']=='Laki-laki'?'selected':'';?>>Laki-laki</option>
              <option value="Perempuan" <?=$user['jenis_kelamin']=='Perempuan'?'selected':'';?>>Perempuan</option>
            </select>
          </div>

        </div>

        <div class="card-footer">
          <button type="submit" name="update" class="btn btn-primary">
            <i class="fas fa-save"></i> Simpan
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

</div>
</section>
</div>

<?php include 'partial/footer.php'; ?>

</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
