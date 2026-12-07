
<?php

session_start();

// Sambungan MySQL
$conn = mysqli_connect("localhost", "root", "", "db_biasiswa");

if (!$conn) {
    die("Database tidak berjaya disambungkan");
}

if (isset($_POST['hantar'])) {

    // Mengambil data borang
    $nama = $_POST['nama'];
    $matrik = $_POST['matrik'];
    $kursus = $_POST['kursus'];
    $universiti = $_POST['universiti'];

    // Cookies selama 30 saat
    setcookie("nama", $nama, time() + 30, "/");

    // Session
    $_SESSION['nama'] = $nama;

    // Simpan data dalam MySQL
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

        echo "<!DOCTYPE html>";
        echo "<html>";
        echo "<head>";
        echo "<title>Result Biasiswa</title>";
        echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>";
        echo "</head>";

        echo "<body class='bg-light'>";

        echo "<div class='container mt-5'>";
        echo "<div class='card shadow p-4'>";

        echo "<h3 class='text-success text-center'>Permohonan Berjaya!</h3>";

        echo "<p class='text-center'>Maklumat permohonan biasiswa anda telah diterima.</p>";

        echo "<hr>";

        echo "<p>Nama Penuh: " . htmlspecialchars($nama) . "</p>";

        echo "<p>Nombor Matriks: " . htmlspecialchars($matrik) . "</p>";

        echo "<p>Nama Kursus: " . htmlspecialchars($kursus) . "</p>";

        echo "<p>Nama Universiti / Politeknik: " . htmlspecialchars($universiti) . "</p>";

        echo "<div class='alert alert-success'>";
        echo "Data berjaya disimpan dalam MySQL!";
        echo "</div>";

        echo "<a href='index.php' class='btn btn-primary'>Kembali</a>";

        echo "</div>";
        echo "</div>";

        echo "</body>";
        echo "</html>";

    } else {
        echo "Ralat: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);

?>
