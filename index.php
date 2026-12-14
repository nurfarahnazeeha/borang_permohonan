<?php
session_start();
$conn = new mysqli("localhost", "root", "", "db_permohonan");

// Tentukan sumber paparan (default: session)
$sumber = $_GET['sumber'] ?? 'session';
$error  = $_GET['error'] ?? '';
$status = $_GET['status'] ?? '';

// Sediakan pemboleh ubah kosong
$data = [
    'nama'      => '',
    'no_matrik' => '',
    'no_ic'     => '',
    'no_tel'    => '',
    'jantina'   => '',
    'semester'  => '',
    'alamat'    => ''
];

// Ambil data mengikut pilihan badge: Session, Cookies, atau MySQL
if ($sumber == 'session' && isset($_SESSION['asrama'])) {
    $data = $_SESSION['asrama'];
} elseif ($sumber == 'cookies' && isset($_COOKIE['asrama'])) {
    $data = json_decode($_COOKIE['asrama'], true) ?? $data;
} elseif ($sumber == 'mysql') {
    // Ambil rekod paling baharu yang di-INSERT ke MySQL
    $res = $conn->query("SELECT * FROM permohonan ORDER BY id DESC LIMIT 1");
    if ($row = $res->fetch_assoc()) {
        $data = $row;
    }
}

require 'borang.view.php';
