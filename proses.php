<?php
session_start();

$nama      = trim($_POST['nama'] ?? '');
$no_matrik = trim($_POST['no_matrik'] ?? '');
$no_ic     = trim($_POST['no_ic'] ?? '');
$no_tel    = trim($_POST['no_tel'] ?? '');
$jantina   = trim($_POST['jantina'] ?? '');
$semester  = trim($_POST['semester'] ?? '');
$alamat    = trim($_POST['alamat'] ?? '');

$errors = [];
if ($nama == '')      { $errors['nama'] = "Sila masukkan nama penuh."; }
if ($no_matrik == '') { $errors['no_matrik'] = "Sila masukkan no. matrik."; }
if ($no_ic == '')     { $errors['no_ic'] = "Sila masukkan no. kad pengenalan."; }
if ($no_tel == '')    { $errors['no_tel'] = "Sila masukkan no. telefon."; }
if ($jantina == '')   { $errors['jantina'] = "Sila pilih jantina."; }
if ($semester == '')  { $errors['semester'] = "Sila pilih semester."; }
if ($alamat == '')    { $errors['alamat'] = "Sila masukkan alamat rumah."; }

$rekod = [
    'nama'      => $nama,
    'no_matrik' => $no_matrik,
    'no_ic'     => $no_ic,
    'no_tel'    => $no_tel,
    'jantina'   => $jantina,
    'semester'  => $semester,
    'alamat'    => $alamat
];

if (!empty($errors)) {
    $_SESSION['form_old'] = $rekod;
    $_SESSION['form_errors'] = $errors;
    header("Location: index.php?sumber=ralat");
    exit;
}

$_SESSION['asrama'] = $rekod;

setcookie("asrama", json_encode($rekod), time() + 300, "/");

$conn = new mysqli("localhost", "root", "", "db_permohonan");

$cek = $conn->query("SELECT id FROM permohonan ORDER BY id ASC LIMIT 1");
if ($cek && ($row = $cek->fetch_assoc())) {
    $idRekod = (int)$row['id'];
    $stmt = $conn->prepare("UPDATE permohonan SET nama = ?, no_matrik = ?, no_ic = ?, no_tel = ?, jantina = ?, semester = ?, alamat = ? WHERE id = ?");
    $stmt->bind_param("sssssssi", $nama, $no_matrik, $no_ic, $no_tel, $jantina, $semester, $alamat, $idRekod);
    $stmt->execute();
    $stmt->close();
    $mesej = "Rekod berjaya dikemas kini (UPDATE) ke Session, Cookies dan MySQL!";
} else {
    $stmt = $conn->prepare("INSERT INTO permohonan (nama, no_matrik, no_ic, no_tel, jantina, semester, alamat) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $nama, $no_matrik, $no_ic, $no_tel, $jantina, $semester, $alamat);
    $stmt->execute();
    $stmt->close();
    $mesej = "Rekod berjaya disimpan (INSERT) ke Session, Cookies dan MySQL!";
}

$conn->close();

header("Location: index.php?sumber=session&status=" . urlencode($mesej));
exit;
