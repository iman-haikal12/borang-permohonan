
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

// Simpan data dalam Session
$_SESSION['nama'] = $nama;
$_SESSION['matrik'] = $matrik;
$_SESSION['kursus'] = $kursus;
$_SESSION['universiti'] = $universiti;

// Simpan data dalam Cookies selama 10 saat
$cookie_time = time() + 10;

setcookie("nama", $nama, $cookie_time, "/");
setcookie("matrik", $matrik, $cookie_time, "/");
setcookie("kursus", $kursus, $cookie_time, "/");
setcookie("universiti", $universiti, $cookie_time, "/");

// Sambungan database
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_permohonan"
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// UPDATE rekod sedia ada
$sql = "UPDATE permohonan
        SET nama = ?,
            matrik = ?,
            kursus = ?,
            universiti = ?
        WHERE id = 1";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $nama,
    $matrik,
    $kursus,
    $universiti
);

mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

// Kembali ke index.php
header("Location: index.php?papar=session");
exit();
?>
