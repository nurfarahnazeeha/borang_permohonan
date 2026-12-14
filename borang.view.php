<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Permohonan Asrama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
<div class="row justify-content-center">
<div class="col-12 col-md-8 col-lg-6">

    <div class="d-flex justify-content-end mb-2">
        <div>
            <a href="index.php?sumber=session" class="badge bg-primary text-decoration-none">Session</a>
            <a href="index.php?sumber=cookies" class="badge bg-warning text-dark text-decoration-none">Cookies</a>
            <a href="index.php?sumber=mysql" class="badge bg-success text-decoration-none">MySQL</a>
        </div>
    </div>

    <div class="card p-4 shadow-sm">
        <h3 class="mb-3">Borang Permohonan Asrama</h3>

        <?php if ($status != ''): ?>
            <div class="alert alert-success py-2"><?= htmlspecialchars($status) ?></div>
        <?php endif; ?>

        <form action="proses.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control <?= ($errors['nama'] != '') ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($data['nama']) ?>">
                <?php if ($errors['nama'] != ''): ?>
                    <div class="text-danger small mt-1"><?= htmlspecialchars($errors['nama']) ?></div>
                <?php endif; ?>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. Matrik <span class="text-danger">*</span></label>
                    <input type="text" name="no_matrik" class="form-control <?= ($errors['no_matrik'] != '') ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($data['no_matrik']) ?>">
                    <?php if ($errors['no_matrik'] != ''): ?>
                        <div class="text-danger small mt-1"><?= htmlspecialchars($errors['no_matrik']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. Kad Pengenalan <span class="text-danger">*</span></label>
                    <input type="text" name="no_ic" class="form-control <?= ($errors['no_ic'] != '') ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($data['no_ic']) ?>">
                    <?php if ($errors['no_ic'] != ''): ?>
                        <div class="text-danger small mt-1"><?= htmlspecialchars($errors['no_ic']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. Telefon <span class="text-danger">*</span></label>
                    <input type="text" name="no_tel" class="form-control <?= ($errors['no_tel'] != '') ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($data['no_tel']) ?>">
                    <?php if ($errors['no_tel'] != ''): ?>
                        <div class="text-danger small mt-1"><?= htmlspecialchars($errors['no_tel']) ?></div>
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
                        <div class="text-danger small mt-1"><?= htmlspecialchars($errors['semester']) ?></div>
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
                    <div class="text-danger small mt-1"><?= htmlspecialchars($errors['jantina']) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Rumah <span class="text-danger">*</span></label>
                <textarea name="alamat" class="form-control <?= ($errors['alamat'] != '') ? 'is-invalid' : '' ?>" rows="2"><?= htmlspecialchars($data['alamat']) ?></textarea>
                <?php if ($errors['alamat'] != ''): ?>
                    <div class="text-danger small mt-1"><?= htmlspecialchars($errors['alamat']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">Hantar</button>

        </form>
    </div>

</div>
</div>
</div>
</body>
</html>
