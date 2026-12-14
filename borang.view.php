
<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Permohonan Biasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <!-- BUTTON SESSION, COOKIES DAN MYSQL -->
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="index.php?papar=session"
               class="btn btn-success">
                Session
            </a>

            <a href="index.php?papar=cookies"
               class="btn btn-warning">
                Cookies
            </a>

            <a href="index.php?papar=sql"
               class="btn btn-info">
                MySQL
            </a>

        </div>

        <h2 class="text-center mb-4">
            Permohonan Biasiswa
        </h2>

        <!-- BORANG -->
        <form action="proses.php" method="POST">

            <!-- NAMA -->
            <div class="mb-4">

                <label class="form-label">
                    Nama <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       placeholder="Masukkan nama"
                       value="<?php echo htmlspecialchars($data['nama']); ?>">

                <?php if (isset($errors['nama'])): ?>
                    <small class="text-danger">
                        <?php echo $errors['nama']; ?>
                    </small>
                <?php endif; ?>

            </div>

            <!-- NO MATRIKS -->
            <div class="mb-4">

                <label class="form-label">
                    No Matriks <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="matrik"
                       class="form-control"
                       placeholder="Masukkan no matriks"
                       value="<?php echo htmlspecialchars($data['matrik']); ?>">

                <?php if (isset($errors['matrik'])): ?>
                    <small class="text-danger">
                        <?php echo $errors['matrik']; ?>
                    </small>
                <?php endif; ?>

            </div>

            <!-- KURSUS -->
            <div class="mb-4">

                <label class="form-label">
                    Nama Kursus <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="kursus"
                       class="form-control"
                       placeholder="Masukkan nama kursus"
                       value="<?php echo htmlspecialchars($data['kursus']); ?>">

                <?php if (isset($errors['kursus'])): ?>
                    <small class="text-danger">
                        <?php echo $errors['kursus']; ?>
                    </small>
                <?php endif; ?>

            </div>

            <!-- UNIVERSITI -->
            <div class="mb-4">

                <label class="form-label">
                    Nama Uni / Poli <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="universiti"
                       class="form-control"
                       placeholder="Masukkan nama universiti"
                       value="<?php echo htmlspecialchars($data['universiti']); ?>">

                <?php if (isset($errors['universiti'])): ?>
                    <small class="text-danger">
                        <?php echo $errors['universiti']; ?>
                    </small>
                <?php endif; ?>

            </div>

            <p class="text-danger small">
                * Wajib diisi
            </p>

            <button type="submit" class="btn btn-primary w-100">
                Submit
            </button>

        </form>

    </div>

</div>

</body>
</html>
