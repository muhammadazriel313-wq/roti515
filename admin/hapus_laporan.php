<?php
// Memulai session untuk memeriksa status login admin
session_start();

// Jika admin tidak login, arahkan ke halaman login
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

// Sertakan file koneksi database
include('../database/koneksi.php');

// Periksa apakah ID ada di URL dan apakah ID tersebut adalah angka
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Siapkan query untuk mencegah SQL Injection
    $stmt = $koneksi->prepare("DELETE FROM laporan WHERE id = ?");
    
    // Hubungkan parameter ID ke query
    $stmt->bind_param("i", $id);

    // Jalankan query
    if ($stmt->execute()) {
        // Jika berhasil, set pesan sukses
        $_SESSION['message'] = "Data laporan berhasil dihapus.";
    } else {
        // Jika gagal, set pesan error
        $_SESSION['error'] = "Gagal menghapus data laporan.";
    }

    // Tutup statement
    $stmt->close();
} else {
    // Jika ID tidak valid, set pesan error
    $_SESSION['error'] = "ID tidak valid.";
}

// Tutup koneksi
 $koneksi->close();

// Arahkan kembali ke halaman laporan.php
header("Location: laporan.php");
exit;
?>