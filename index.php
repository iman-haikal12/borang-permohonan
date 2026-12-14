
<?php
session_start();

// Paparan data
$papar = $_GET['papar'] ?? 'session';

// Data asal daripada Session
$data = [
    'nama' => $_SESSION['nama'] ?? '',
    'matrik' => $_SESSION['matrik'] ?? '',
    'kursus' => $_SESSION['kursus'] ?? '',
    'universiti' => $_SESSION['universiti'] ?? ''
];

// Papar data Cookies
if ($papar == 'cookies') {

    $data = [
        'nama' => $_COOKIE['nama'] ?? '',
        'matrik' => $_COOKIE['matrik'] ?? '',
        'kursus' => $_COOKIE['kursus'] ?? '',
        'universiti' => $_COOKIE['universiti'] ?? ''
    ];

}

// Papar data MySQL
elseif ($papar == 'sql') {

    $conn = mysqli_connect(
        "localhost",
        "root",
        "",
        "db_permohonan"
    );

    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    $result = mysqli_query(
        $conn,
        "SELECT * FROM permohonan WHERE id = 1"
    );

    if ($row = mysqli_fetch_assoc($result)) {

        $data = [
            'nama' => $row['nama'],
            'matrik' => $row['matrik'],
            'kursus' => $row['kursus'],
            'universiti' => $row['universiti']
        ];

    }

    mysqli_close($conn);
}

// Papar error validation
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

// Papar semula data jika validation gagal
if (isset($_SESSION['old_data'])) {

    $data = $_SESSION['old_data'];
    unset($_SESSION['old_data']);

}

// Panggil fail interface
require 'borang.view.php';
?>
