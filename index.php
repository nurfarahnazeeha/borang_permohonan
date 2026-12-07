<?php
session_start();

// Connect to MySQL
$conn = new mysqli("localhost", "root", "", "db_permohonan");

// Get error message (if any) from URL or Session
$error = $_GET['error'] ?? "";

// Read Session & Cookie values
$sessionData = $_SESSION['nama'] ?? "data hilang selepas tutup browser";
$cookieData  = $_COOKIE['nama'] ?? "data hilang selepas tamat tempoh";

// Get latest record from MySQL
$res = $conn->query("SELECT nama FROM permohonan ORDER BY id DESC LIMIT 1");
$mysqlData = ($row = $res->fetch_assoc()) ? $row['nama'] : "data kekal";
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Permohonan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container" style="max-width: 600px;">

    <!-- Top navigation badges -->
    <div class="text-end mb-2">
        <span class="badge bg-primary">Session</span>
        <span class="badge bg-warning text-dark">Cookies</span>
        <span class="badge bg-success">MySQL</span>
    </div>

    <div class="card p-4 shadow-sm">
        <h3 class="mb-3">Borang Permohonan</h3>

        <form action="proses.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Nama <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control">
                <?php if ($error != ""): ?>
                    <div class="text-danger small mt-1"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">Hantar</button>
        </form>
    </div>

    <!-- Display Session, Cookies, and MySQL -->
    <div class="card p-4 shadow-sm mt-3">
        <h5>Paparan Data</h5>
        <p class="mb-1"><strong>Session:</strong> <?= htmlspecialchars($sessionData) ?></p>
        <p class="mb-1"><strong>Cookies (30s):</strong> <?= htmlspecialchars($cookieData) ?></p>
        <p class="mb-0"><strong>MySQL:</strong> <?= htmlspecialchars($mysqlData) ?></p>
    </div>

</div>
</body>
</html>
