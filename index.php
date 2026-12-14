<?php
session_start();

// Paparan default
$papar = $_GET['papar'] ?? 'session';

// Data kosong
$data = [
    'nama' => '',
    'matrik' => '',
    'kursus' => '',
    'universiti' => ''
];

// Papar SESSION
if ($papar == 'session') {

    $data = [
        'nama' => $_SESSION['nama'] ?? '',
        'matrik' => $_SESSION['matrik'] ?? '',
        'kursus' => $_SESSION['kursus'] ?? '',
        'universiti' => $_SESSION['universiti'] ?? ''
    ];

}

// Papar COOKIES
elseif ($papar == 'cookies') {

    $data = [
        'nama' => $_COOKIE['nama'] ?? '',
        'matrik' => $_COOKIE['matrik'] ?? '',
        'kursus' => $_COOKIE['kursus'] ?? '',
        'universiti' => $_COOKIE['universiti'] ?? ''
    ];

}

// Papar MYSQL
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

    $sql = "SELECT * FROM permohonan WHERE id = 1";

    $result = mysqli_query($conn, $sql);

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

// Ambil error validation
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

// Papar semula data jika validation gagal
if (isset($_SESSION['old_data'])) {

    $data = $_SESSION['old_data'];

    unset($_SESSION['old_data']);

}

// Papar borang
require 'borang.view.php';
?>