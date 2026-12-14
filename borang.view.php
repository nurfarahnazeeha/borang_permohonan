<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Permohonan Asrama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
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

        .ralat-input {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: 4px;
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

        <form action="proses.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control <?= ($errors['nama'] != '') ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($data['nama']) ?>">
                <?php if ($errors['nama'] != ''): ?>
                    <div class="ralat-input"><?= htmlspecialchars($errors['nama']) ?></div>
                <?php endif; ?>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. Matrik <span class="text-danger">*</span></label>
                    <input type="text" name="no_matrik" class="form-control <?= ($errors['no_matrik'] != '') ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($data['no_matrik']) ?>">
                    <?php if ($errors['no_matrik'] != ''): ?>
                        <div class="ralat-input"><?= htmlspecialchars($errors['no_matrik']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. Kad Pengenalan <span class="text-danger">*</span></label>
                    <input type="text" name="no_ic" class="form-control <?= ($errors['no_ic'] != '') ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($data['no_ic']) ?>">
                    <?php if ($errors['no_ic'] != ''): ?>
                        <div class="ralat-input"><?= htmlspecialchars($errors['no_ic']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. Telefon <span class="text-danger">*</span></label>
                    <input type="text" name="no_tel" class="form-control <?= ($errors['no_tel'] != '') ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($data['no_tel']) ?>">
                    <?php if ($errors['no_tel'] != ''): ?>
                        <div class="ralat-input"><?= htmlspecialchars($errors['no_tel']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Semester <span class="text-danger">*</span></label>
                    <select name="semester" class="form-select <?= ($errors['semester'] != '') ? 'is-invalid' : '' ?>">
                        <option value="">-- Pilih Semester --</option>
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                            <option value="Semester <?= $i ?>" <?= ($data['semester'] == "Semester $i") ? 'selected' : '' ?>>
                                Semester <?= $i ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                    <?php if ($errors['semester'] != ''): ?>
                        <div class="ralat-input"><?= htmlspecialchars($errors['semester']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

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
                <?php if ($errors['jantina'] != ''): ?>
                    <div class="ralat-input"><?= htmlspecialchars($errors['jantina']) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Rumah <span class="text-danger">*</span></label>
                <textarea name="alamat" class="form-control <?= ($errors['alamat'] != '') ? 'is-invalid' : '' ?>" rows="2"><?= htmlspecialchars($data['alamat']) ?></textarea>
                <?php if ($errors['alamat'] != ''): ?>
                    <div class="ralat-input"><?= htmlspecialchars($errors['alamat']) ?></div>
                <?php endif; ?>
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
