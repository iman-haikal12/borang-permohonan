<?php
session_start();

// Ambil data daripada borang
$nama = trim($_POST['nama'] ?? '');
$matrik = trim($_POST['matrik'] ?? '');
$kursus = trim($_POST['kursus'] ?? '');
$universiti = trim($_POST['universiti'] ?? '');

// Validation PHP
$errors = [];

if ($nama == '') {
    $errors['nama'] = "Nama wajib diisi";
}

if ($matrik == '') {
    $errors['matrik'] = "No matriks wajib diisi";
}

if ($kursus == '') {
    $errors['kursus'] = "Nama kursus wajib diisi";
}

if ($universiti == '') {
    $errors['universiti'] = "Nama universiti wajib diisi";
}

// Jika terdapat error
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;

    $_SESSION['old_data'] = [
        'nama' => $nama,
        'matrik' => $matrik,
        'kursus' => $kursus,
        'universiti' => $universiti
    ];

    header("Location: index.php");
    exit();
}

// Simpan data dalam SESSION
$_SESSION['nama'] = $nama;
$_SESSION['matrik'] = $matrik;
$_SESSION['kursus'] = $kursus;
$_SESSION['universiti'] = $universiti;

// Simpan COOKIES selama 5 minit
$cookie_time = time() + 300;

setcookie("nama", $nama, $cookie_time, "/");
setcookie("matrik", $matrik, $cookie_time, "/");
setcookie("kursus", $kursus, $cookie_time, "/");
setcookie("universiti", $universiti, $cookie_time, "/");

// Sambungan DATABASE
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_permohonan"
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// UPDATE SAHAJA - TIADA INSERT
$sql = "UPDATE permohonan
        SET nama = ?,
            matrik = ?,
            kursus = ?,
            universiti = ?
        WHERE id = 1";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $nama,
    $matrik,
    $kursus,
    $universiti
);

if (!mysqli_stmt_execute($stmt)) {
    die("Update failed: " . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

// Kembali ke index
header("Location: index.php?papar=session");
exit();
?>