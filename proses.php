<?php
session_start();

// Sambungan MySQL
$conn = mysqli_connect("localhost", "root", "", "db_biasiswa");

if (!$conn) {
    die("Database connection failed");
}

// Terima data daripada borang
if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $matrik = $_POST['matrik'];
    $kursus = $_POST['kursus'];
    $universiti = $_POST['universiti'];

    // Simpan SESSION
    $_SESSION['nama'] = $nama;
    $_SESSION['matrik'] = $matrik;
    $_SESSION['kursus'] = $kursus;
    $_SESSION['universiti'] = $universiti;

    // Simpan COOKIES selama 60 saat
    setcookie("nama", $nama, time() + 60, "/");
    setcookie("matrik", $matrik, time() + 60, "/");
    setcookie("kursus", $kursus, time() + 60, "/");
    setcookie("universiti", $universiti, time() + 60, "/");

    // Simpan MYSQL
    $sql = "INSERT INTO permohonan
    (nama, matrik, kursus, universiti)
    VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $nama,
        $matrik,
        $kursus,
        $universiti
    );

    if (mysqli_stmt_execute($stmt)) {

        $_SESSION['id'] = mysqli_insert_id($conn);

        $berjaya = true;

    } else {

        $berjaya = false;

    }

} else {

    // Jika bukan penghantaran borang, semak SESSION
    if (!isset($_SESSION['nama'])) {
        header("Location: index.php");
        exit();
    }

    $nama = $_SESSION['nama'];
    $matrik = $_SESSION['matrik'];
    $kursus = $_SESSION['kursus'];
    $universiti = $_SESSION['universiti'];

    $berjaya = true;
}

// Pilihan paparan
$papar = $_GET['papar'] ?? 'semua';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Output Permohonan Biasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow p-4">

            <h2 class="text-center mb-4">
                Output Permohonan Biasiswa
            </h2>

            <?php if ($berjaya) { ?>

                <div class="alert alert-success">
                    Permohonan berjaya dihantar!
                </div>

            <?php } else { ?>

                <div class="alert alert-danger">
                    Permohonan gagal disimpan dalam MySQL.
                </div>

            <?php } ?>

            <!-- BUTTON -->
            <div class="d-flex gap-2 flex-wrap mb-4">

                <a href="proses.php?papar=session" class="btn btn-primary">
                    Session
                </a>

                <a href="proses.php?papar=cookies" class="btn btn-warning">
                    Cookies
                </a>

                <a href="proses.php?papar=mysql" class="btn btn-success">
                    MySQL
                </a>

            </div>

            <hr>

            <?php

            // SESSION
            if ($papar == "session") {

                echo "<h4>Data Session</h4>";

                if (isset($_SESSION['nama'])) {

                    echo "Nama: " . htmlspecialchars($_SESSION['nama']) . "<br>";
                    echo "No Matriks: " . htmlspecialchars($_SESSION['matrik']) . "<br>";
                    echo "Nama Kursus: " . htmlspecialchars($_SESSION['kursus']) . "<br>";
                    echo "Nama Uni / Poli: " . htmlspecialchars($_SESSION['universiti']);

                } else {

                    echo "Tiada data Session.";

                }

            }

            // COOKIES
            elseif ($papar == "cookies") {

                echo "<h4>Data Cookies</h4>";

                if (isset($_COOKIE['nama'])) {

                    echo "Nama: " . htmlspecialchars($_COOKIE['nama']) . "<br>";
                    echo "No Matriks: " . htmlspecialchars($_COOKIE['matrik']) . "<br>";
                    echo "Nama Kursus: " . htmlspecialchars($_COOKIE['kursus']) . "<br>";
                    echo "Nama Uni / Poli: " . htmlspecialchars($_COOKIE['universiti']);

                } else {

                    echo "Cookies telah tamat tempoh atau tiada data.";

                }

            }

            // MYSQL
            elseif ($papar == "mysql") {

                echo "<h4>Data MySQL</h4>";

                $sql = "SELECT * FROM permohonan ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);

                ?>

                <table class="table table-bordered table-striped mt-3">

                    <tr class="table-dark">
                        <th>ID</th>
                        <th>Nama</th>
                        <th>No Matriks</th>
                        <th>Kursus</th>
                        <th>Uni / Poli</th>
                    </tr>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['nama']); ?></td>
                            <td><?php echo htmlspecialchars($row['matrik']); ?></td>
                            <td><?php echo htmlspecialchars($row['kursus']); ?></td>
                            <td><?php echo htmlspecialchars($row['universiti']); ?></td>
                        </tr>

                    <?php } ?>

                </table>

                <?php
            }

            // PAPARAN AWAL
            else {

                echo "<h4>Maklumat Permohonan</h4>";

                echo "Nama: " . htmlspecialchars($nama) . "<br>";
                echo "No Matriks: " . htmlspecialchars($matrik) . "<br>";
                echo "Nama Kursus: " . htmlspecialchars($kursus) . "<br>";
                echo "Nama Uni / Poli: " . htmlspecialchars($universiti);

            }

            ?>

            <hr>

            <!-- BUTTON KEMBALI -->
            <a href="index.php" class="btn btn-secondary">
                Kembali ke Borang
            </a>

        </div>

    </div>

</body>

</html>