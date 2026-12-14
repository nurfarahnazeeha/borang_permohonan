<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Permohonan Asrama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* CSS sendiri untuk tema & gaya borang */
        body.tema-asrama {
            background: linear-gradient(135deg, #eef2f7 0%, #dce6f1 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container-borang {
            max-width: 650px;
        }

        .kad-borang {
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            border-top: 5px solid #0d6efd;
            background-color: #ffffff;
        }

        .tajuk-borang {
            font-weight: 700;
            color: #1e293b;
            letter-spacing: -0.3px;
        }

        .badge-sumber {
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            transition: transform 0.15s ease, opacity 0.15s ease;
        }

        .badge-sumber:hover {
            transform: translateY(-1px);
            opacity: 0.9;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }

        .btn-hantar-khas {
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 8px;
        }
    </style>
</head>
<body class="tema-asrama p-4">
<div class="container container-borang">

    <!-- Badge boleh klik untuk muatkan data ke dalam borang -->
    <div class="d-flex justify-content-between align-items-center mb-2">
        <small class="text-muted">Paparan semasa: <strong><?= strtoupper(htmlspecialchars($sumber)) ?></strong></small>
        <div>
            <a href="index.php?sumber=session" class="badge bg-primary text-decoration-none badge-sumber">Session</a>
            <a href="index.php?sumber=cookies" class="badge bg-warning text-dark text-decoration-none badge-sumber">Cookies</a>
            <a href="index.php?sumber=mysql" class="badge bg-success text-decoration-none badge-sumber">MySQL</a>
        </div>
    </div>

    <div class="card p-4 shadow-sm kad-borang">
        <h3 class="mb-3 tajuk-borang">Borang Permohonan Asrama</h3>

        <?php if ($status != ''): ?>
            <div class="alert alert-success py-2"><?= htmlspecialchars($status) ?></div>
        <?php endif; ?>

        <?php if ($error != ''): ?>
            <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="proses.php" method="POST">

            <!-- Nama Penuh -->
            <div class="mb-3">
                <label class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>">
            </div>

            <!-- No. Matrik & No. IC -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. Matrik <span class="text-danger">*</span></label>
                    <input type="text" name="no_matrik" class="form-control" value="<?= htmlspecialchars($data['no_matrik']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. Kad Pengenalan <span class="text-danger">*</span></label>
                    <input type="text" name="no_ic" class="form-control" value="<?= htmlspecialchars($data['no_ic']) ?>">
                </div>
            </div>

            <!-- No. Telefon & Semester -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. Telefon <span class="text-danger">*</span></label>
                    <input type="text" name="no_tel" class="form-control" value="<?= htmlspecialchars($data['no_tel']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Semester <span class="text-danger">*</span></label>
                    <select name="semester" class="form-select">
                        <option value="">-- Pilih Semester --</option>
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                            <option value="Semester <?= $i ?>" <?= ($data['semester'] == "Semester $i") ? 'selected' : '' ?>>
                                Semester <?= $i ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <!-- Jantina (Radio Button) -->
            <div class="mb-3">
                <label class="form-label d-block">Jantina <span class="text-danger">*</span></label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="jantina" id="lelaki" value="Lelaki" <?= ($data['jantina'] == 'Lelaki') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="lelaki">Lelaki</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="jantina" id="perempuan" value="Perempuan" <?= ($data['jantina'] == 'Perempuan') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="perempuan">Perempuan</label>
                </div>
            </div>

            <!-- Alamat Rumah -->
            <div class="mb-3">
                <label class="form-label">Alamat Rumah <span class="text-danger">*</span></label>
                <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($data['alamat']) ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-hantar-khas">Hantar</button>
                <a href="index.php?sumber=kosong" class="btn btn-outline-secondary">Kosongkan Borang</a>
            </div>

        </form>
    </div>

</div>
</body>
</html>
