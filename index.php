
<?php
session_start();

// Tentukan jenis data yang hendak dipaparkan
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

    $conn = mysqli_connect("localhost", "root", "", "db_biasiswa");

    if (!$conn) {
        die("Database connection failed");
    }

    $result = mysqli_query(
        $conn,
        "SELECT * FROM permohonan ORDER BY id DESC LIMIT 1"
    );

    if ($row = mysqli_fetch_assoc($result)) {

        $data = [
            'nama' => $row['nama'],
            'matrik' => $row['matrik'],
            'kursus' => $row['kursus'],
            'universiti' => $row['universiti']
        ];

    } else {

        $data = [
            'nama' => '',
            'matrik' => '',
            'kursus' => '',
            'universiti' => ''
        ];

    }

    mysqli_close($conn);
}

// Panggil fail interface
require 'borang.view.php';
