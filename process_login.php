 <?php
session_start();
include 'inc/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username'"
);

$data = mysqli_fetch_assoc($query);

if ($data && password_verify($password, $data['password'])) {

    $_SESSION['username'] = $data['username'];
    $_SESSION['nama']     = $data['nama_lengkap'];

    header("Location: index.php");
    exit;

} else {
    echo "<script>
        alert('Username atau password salah!');
        window.location='login.php';
    </script>";
}