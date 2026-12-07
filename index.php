<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Permohonan Biasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                <h3 class="text-center">Borang Permohonan Biasiswa</h3>
            </div>

            <div class="card-body">

                <?php
                // Cookies
                if (isset($_COOKIE['nama'])) {
                    echo "<div class='alert alert-success'>";
                    echo "Selamat datang semula, " . htmlspecialchars($_COOKIE['nama']);
                    echo "</div>";
                }

                // Session
                if (isset($_SESSION['nama'])) {
                    echo "<div class='alert alert-info'>";
                    echo "Session aktif untuk: " . htmlspecialchars($_SESSION['nama']);
                    echo "</div>";
                }
                ?>

                <form action="proses.php" method="POST">

                    <label>Nama Penuh <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control mb-3" required>

                    <label>Nombor Matriks <span class="text-danger">*</span></label>
                    <input type="text" name="matrik" class="form-control mb-3" required>

                    <label>Nama Kursus <span class="text-danger">*</span></label>
                    <input type="text" name="kursus" class="form-control mb-3" required>

                    <label>Nama Universiti / Politeknik <span class="text-danger">*</span></label>
                    <input type="text" name="universiti" class="form-control mb-3" required>

                    <p class="text-danger small">* Wajib diisi</p>

                    <button type="submit" name="hantar" class="btn btn-primary w-100">
                        Hantar
                    </button>

                </form>

            </div>
        </div>

    </div>

</body>

</html>