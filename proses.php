<?php
session_start();

$nama = trim($_POST['nama'] ?? "");

// Check if empty
if ($nama == "") {
    header("Location: index.php?error=Sila isi ruangan ini.");
    exit;
}

// 1. Session: hilang selepas tutup browser
$_SESSION['nama'] = $nama;

// 2. Cookies: hilang selepas tamat tempoh (30 saat)
setcookie("nama", $nama, time() + 30, "/");

// 3. MySQL: data kekal
$conn = new mysqli("localhost", "root", "", "db_permohonan");
$conn->query("INSERT INTO permohonan (nama) VALUES ('$nama')");
$conn->close();

header("Location: index.php");
exit;
