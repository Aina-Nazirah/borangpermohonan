<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$matrik = trim($_POST['matrik'] ?? '');
$kp = trim($_POST['kp'] ?? '');
$emel = trim($_POST['emel'] ?? '');
$telefon = trim($_POST['telefon'] ?? '');
$nama_perniagaan = trim($_POST['nama_perniagaan'] ?? '');
$jenis_perniagaan = trim($_POST['jenis_perniagaan'] ?? '');

$err = [];

if ($nama === '') {
    $err['nama'] = 'Sila isi nama penuh.';
}

if ($matrik === '') {
    $err['matrik'] = 'Sila isi no. matrik.';
}

if ($kp === '') {
    $err['kp'] = 'Sila isi no. kad pengenalan.';
} elseif (!ctype_digit($kp)) {
    $err['kp'] = 'Nombor kad pengenalan mestilah angka semata-mata.';
} elseif (strlen($kp) !== 12) {
    $err['kp'] = 'Nombor kad pengenalan mestilah 12 digit.';
}

if ($emel === '') {
    $err['emel'] = 'Sila isi e-mel.';
} elseif (!filter_var($emel, FILTER_VALIDATE_EMAIL)) {
    $err['emel'] = 'Format e-mel tidak sah.';
}

if ($telefon === '') {
    $err['telefon'] = 'Sila isi no. telefon.';
}

if ($nama_perniagaan === '') {
    $err['nama_perniagaan'] = 'Sila isi nama perniagaan.';
}

if ($jenis_perniagaan === '') {
    $err['jenis_perniagaan'] = 'Sila isi jenis perniagaan.';
}

$d = [
    'nama' => $nama,
    'matrik' => $matrik,
    'kp' => $kp,
    'emel' => $emel,
    'telefon' => $telefon,
    'nama_perniagaan' => $nama_perniagaan,
    'jenis_perniagaan' => $jenis_perniagaan
];

if (!empty($err)) {
    $_SESSION['err'] = $err;
    $_SESSION['old'] = $d;
    header('Location: index.php');
    exit;
}

$_SESSION['simpan'] = $d;
$_SESSION['sumber'] = 'Session';

setcookie('simpan', json_encode($d), time() + 120, '/');

$conn = mysqli_connect('localhost', 'root', '', 'borangpermohonan');

if (!$conn) {
    $_SESSION['mesej'] = 'Sambungan MySQL gagal: ' . mysqli_connect_error();
    header('Location: index.php');
    exit;
}

$sql = "INSERT INTO permohonan
        (id, nama, matrik, kp, emel, telefon, nama_perniagaan, jenis_perniagaan)
        VALUES (1, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
        nama = VALUES(nama),
        matrik = VALUES(matrik),
        kp = VALUES(kp),
        emel = VALUES(emel),
        telefon = VALUES(telefon),
        nama_perniagaan = VALUES(nama_perniagaan),
        jenis_perniagaan = VALUES(jenis_perniagaan)";

$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sssssss", $nama, $matrik, $kp, $emel, $telefon, $nama_perniagaan, $jenis_perniagaan);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['mesej'] = 'Data berjaya disimpan!';
    } else {
        $_SESSION['mesej'] = 'Data gagal disimpan.';
    }

    mysqli_stmt_close($stmt);
} else {
    $_SESSION['mesej'] = 'Ralat SQL: ' . mysqli_error($conn);
}

mysqli_close($conn);

header('Location: index.php');
exit;
?>