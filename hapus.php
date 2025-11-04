<?php
include 'koneksi.php';

$id = $_GET['id'];

if (mysqli_query($koneksi, "DELETE FROM laptop WHERE id=$id")) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>
