
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "db_biasiswa");

if (!$conn) {
    die("Database connection failed");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama'];
    $matrik = $_POST['matrik'];
    $kursus = $_POST['kursus'];
    $universiti = $_POST['universiti'];

    // Simpan data dalam Session
    $_SESSION['nama'] = $nama;
    $_SESSION['matrik'] = $matrik;
    $_SESSION['kursus'] = $kursus;
    $_SESSION['universiti'] = $universiti;

    // Simpan data dalam Cookies selama 30 saat
    setcookie("nama", $nama, time() + 30, "/");
    setcookie("matrik", $matrik, time() + 30, "/");
    setcookie("kursus", $kursus, time() + 30, "/");
    setcookie("universiti", $universiti, time() + 30, "/");

    // Simpan data dalam MySQL
    $stmt = mysqli_prepare($conn, "INSERT INTO permohonan (nama, matrik, kursus, universiti) VALUES (?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "ssss", $nama, $matrik, $kursus, $universiti);

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    // Kembali ke index.php
    header("Location: index.php");
    exit();
}

mysqli_close($conn);
?>
