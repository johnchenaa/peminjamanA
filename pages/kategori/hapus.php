<?php
// Tentukan path ke root proyek
$root = $_SERVER['DOCUMENT_ROOT'] . '/latihan_ukknative';
require_once $root . '/inc/koneksi.php';

$id = $_GET['id'] ?? null;

if ($id && is_numeric($id)) {
    // Hindari SQL injection dasar dengan casting
    $id = (int)$id;
    mysqli_query($conn, "DELETE FROM tbl_katagori WHERE id_katagori = $id");
}

// Redirect ke halaman kategori
header("Location: http://localhost/latihan_ukknative/index.php?page=kategori&success=delete");
exit;
?>