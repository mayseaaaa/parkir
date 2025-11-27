<?php
session_start();
require_once 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Hapus data dari tabel histori
    $sql = "DELETE FROM histori WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        $message = "Data histori berhasil dihapus";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
} else {
    $message = "ID tidak valid";
}

header("Location: histori.php?message=" . urlencode($message));
exit();