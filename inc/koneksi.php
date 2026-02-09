<?php
$conn = mysqli_connect("localhost", "root", "", "peminjaman_alat");
if (!$conn) {
    die("Koneksi gagal");
}
