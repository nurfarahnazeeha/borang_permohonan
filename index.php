<?php
session_start();
$conn = new mysqli("localhost", "root", "", "db_permohonan");

$sumber = $_GET['sumber'] ?? 'session';
$status = $_GET['status'] ?? '';

$data = [
    'nama'      => '',
    'no_matrik' => '',
    'no_ic'     => '',
    'no_tel'    => '',
    'jantina'   => '',
    'semester'  => '',
    'alamat'    => ''
];

$errors = [
    'nama'      => '',
    'no_matrik' => '',
    'no_ic'     => '',
    'no_tel'    => '',
    'jantina'   => '',
    'semester'  => '',
    'alamat'    => ''
];

if ($sumber == 'ralat' && isset($_SESSION['form_errors'])) {
    $errors = array_merge($errors, $_SESSION['form_errors']);
    if (isset($_SESSION['form_old'])) {
        $data = array_merge($data, $_SESSION['form_old']);
    }
    unset($_SESSION['form_errors'], $_SESSION['form_old']);
    $sumber = 'input semasa';
} elseif ($sumber == 'kosong') {
    // Biarkan $data kosong
} elseif ($sumber == 'session' && isset($_SESSION['asrama'])) {
    $data = array_merge($data, $_SESSION['asrama']);
} elseif ($sumber == 'cookies' && isset($_COOKIE['asrama'])) {
    $data = array_merge($data, json_decode($_COOKIE['asrama'], true) ?? []);
} elseif ($sumber == 'mysql') {
    $res = $conn->query("SELECT * FROM permohonan ORDER BY id DESC LIMIT 1");
    if ($res && ($row = $res->fetch_assoc())) {
        $data = array_merge($data, $row);
    }
}

require 'borang.view.php';
