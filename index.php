<?php
session_start();

$papar = $_GET['papar'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Permohonan Biasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <!-- BORANG PERMOHONAN -->
        <div class="card p-4 shadow">

            <h2 class="text-center mb-4">Permohonan Biasiswa</h2>

            <form action="proses.php" method="POST" id="borang" novalidate>

                <!-- NAMA -->
                <div class="mb-4">

                    <label class="form-label">
                        Nama <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama"
                        value="<?php echo htmlspecialchars($_SESSION['nama'] ?? ''); ?>" required>

                    <small class="text-danger error-message"></small>

                </div>

                <!-- NO MATRIKS -->
                <div class="mb-4">

                    <label class="form-label">
                        No Matriks <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="matrik" class="form-control" placeholder="Masukkan no matriks"
                        value="<?php echo htmlspecialchars($_SESSION['matrik'] ?? ''); ?>" required>

                    <small class="text-danger error-message"></small>

                </div>

                <!-- NAMA KURSUS -->
                <div class="mb-4">

                    <label class="form-label">
                        Nama Kursus <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="kursus" class="form-control" placeholder="Masukkan nama kursus"
                        value="<?php echo htmlspecialchars($_SESSION['kursus'] ?? ''); ?>" required>

                    <small class="text-danger error-message"></small>

                </div>

                <!-- NAMA UNI / POLI -->
                <div class="mb-4">

                    <label class="form-label">
                        Nama Uni / Poli <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="universiti" class="form-control" placeholder="Masukkan nama universiti"
                        value="<?php echo htmlspecialchars($_SESSION['universiti'] ?? ''); ?>" required>

                    <small class="text-danger error-message"></small>

                </div>

                <p class="text-danger small">* Wajib diisi</p>

                <button type="submit" class="btn btn-primary w-100">
                    Hantar
                </button>

            </form>

        </div>


        <!-- PAPAR MAKLUMAT -->
        <?php if ($papar != '') { ?>

            <div class="card p-4 mt-4 shadow">

                <h4>Maklumat Permohonan</h4>

                <?php

                // PAPAR SESSION
                if ($papar == 'session') {

                    echo "<h5>Data Session</h5>";

                    echo "Nama: " . htmlspecialchars($_SESSION['nama'] ?? '') . "<br>";

                    echo "No Matriks: " . htmlspecialchars($_SESSION['matrik'] ?? '') . "<br>";

                    echo "Kursus: " . htmlspecialchars($_SESSION['kursus'] ?? '') . "<br>";

                    echo "Universiti: " . htmlspecialchars($_SESSION['universiti'] ?? '');

                }

                // PAPAR COOKIES
                elseif ($papar == 'cookies') {

                    echo "<h5>Data Cookies</h5>";

                    echo "Nama: " . htmlspecialchars($_COOKIE['nama'] ?? '') . "<br>";

                    echo "No Matriks: " . htmlspecialchars($_COOKIE['matrik'] ?? '') . "<br>";

                    echo "Kursus: " . htmlspecialchars($_COOKIE['kursus'] ?? '') . "<br>";

                    echo "Universiti: " . htmlspecialchars($_COOKIE['universiti'] ?? '');

                }

                // PAPAR SQL
                elseif ($papar == 'sql') {

                    echo "<h5>Data MySQL</h5>";

                    $conn = mysqli_connect("localhost", "root", "", "db_biasiswa");

                    if (!$conn) {
                        die("Database connection failed");
                    }

                    $result = mysqli_query($conn, "SELECT * FROM permohonan ORDER BY id DESC");

                    while ($row = mysqli_fetch_assoc($result)) {

                        echo "Nama: " . htmlspecialchars($row['nama']) . "<br>";

                        echo "No Matriks: " . htmlspecialchars($row['matrik']) . "<br>";

                        echo "Kursus: " . htmlspecialchars($row['kursus']) . "<br>";

                        echo "Universiti: " . htmlspecialchars($row['universiti']) . "<hr>";

                    }

                    mysqli_close($conn);

                }

                ?>

                <a href="index.php" class="btn btn-secondary mt-3">
                    Kembali
                </a>

            </div>

        <?php } ?>


        <!-- BUTTON SESSION COOKIES SQL -->
        <div class="text-center mt-4 mb-4">

            <a href="index.php?papar=session" class="btn btn-success">
                Session
            </a>

            <a href="index.php?papar=cookies" class="btn btn-warning">
                Cookies
            </a>

            <a href="index.php?papar=sql" class="btn btn-info">
                SQL
            </a>

        </div>

    </div>


    <!-- JAVASCRIPT VALIDATION -->
    <script>

        document.getElementById("borang").addEventListener("submit", function (event) {

            let inputs = this.querySelectorAll("input[required]");

            let valid = true;

            inputs.forEach(function (input) {

                let error = input.parentElement.querySelector(".error-message");

                if (input.value.trim() === "") {

                    error.textContent = "Ruangan ini wajib diisi";

                    valid = false;

                } else {

                    error.textContent = "";

                }

            });

            // Halang submit jika ada input kosong
            if (!valid) {

                event.preventDefault();

            }

        }); 


        // Hilangkan mesej merah apabila pengguna mula menaip
        document.querySelectorAll("#borang input").forEach(function (input) {

            input.addEventListener("input", function () {

                let error = this.parentElement.querySelector(".error-message");

                if (this.value.trim() !== "") {

                    error.textContent = "";

                }

            });

        });

    </script>

</body>

</html>