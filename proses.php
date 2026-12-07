<?php

if (isset($_POST['hantar'])) {

    $nama = $_POST['nama'];
    $matrik = $_POST['matrik'];
    $kursus = $_POST['kursus'];
    $universiti = $_POST['universiti'];

    // Cookies selama 7 hari
    setcookie("nama", $nama, time() + 30, "/");

}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Result Biasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow p-4">

            <h3 class="text-success text-center">
                Permohonan Berjaya!
            </h3>

            <p class="text-center">
                Maklumat permohonan biasiswa anda telah diterima.
            </p>

            <hr>

            <p>Nama Penuh: <?php echo htmlspecialchars($nama); ?></p>

            <p>Nombor Matriks: <?php echo htmlspecialchars($matrik); ?></p>

            <p>Nama Kursus: <?php echo htmlspecialchars($kursus); ?></p>

            <p>Nama Universiti / Politeknik: <?php echo htmlspecialchars($universiti); ?></p>

            <a href="index.php" class="btn btn-primary">
                Kembali
            </a>

        </div>

    </div>

</body>

</html>