<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Biasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow p-4">

            <h2 class="text-center mb-4">
                Borang Permohonan Biasiswa
            </h2>

            <form action="proses.php" method="POST">

                <!-- Nama -->
                <div class="mb-3">
                    <label class="form-label">
                        Nama <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="nama" class="form-control"
                        value="<?php echo htmlspecialchars($_SESSION['nama'] ?? ''); ?>" required>
                </div>

                <!-- No Matriks -->
                <div class="mb-3">
                    <label class="form-label">
                        No Matriks <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="matrik" class="form-control"
                        value="<?php echo htmlspecialchars($_SESSION['matrik'] ?? ''); ?>" required>
                </div>

                <!-- Kursus -->
                <div class="mb-3">
                    <label class="form-label">
                        Nama Kursus <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="kursus" class="form-control"
                        value="<?php echo htmlspecialchars($_SESSION['kursus'] ?? ''); ?>" required>
                </div>

                <!-- Universiti -->
                <div class="mb-3">
                    <label class="form-label">
                        Nama Uni / Poli <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="universiti" class="form-control"
                        value="<?php echo htmlspecialchars($_SESSION['universiti'] ?? ''); ?>" required>
                </div>

                <p class="text-danger">* Wajib diisi</p>

                <button type="submit" name="submit" class="btn btn-primary w-100">
                    Hantar Permohonan
                </button>

            </form>

        </div>

    </div>

</body>

</html>