<?php
session_start();

$d = [
    'nama' => '',
    'matrik' => '',
    'kp' => '',
    'emel' => '',
    'telefon' => '',
    'nama_perniagaan' => '',
    'jenis_perniagaan' => ''
];

$err = $_SESSION['err'] ?? [];
$sumber = $_GET['sumber'] ?? 'Session';

if ($sumber === 'Session' && isset($_SESSION['simpan'])) {
    $d = array_merge($d, $_SESSION['simpan']);
}
elseif ($sumber === 'Cookies' && isset($_COOKIE['simpan'])) {
    $c = json_decode($_COOKIE['simpan'], true);
    if (is_array($c)) {
        $d = array_merge($d, $c);
    }
}
elseif ($sumber === 'MySQL') {
    $conn = mysqli_connect('localhost', 'root', '', 'borangpermohonan');
    if ($conn) {
        $res = mysqli_query($conn, "SELECT * FROM permohonan WHERE id=1");
        if ($res && mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_assoc($res);
            $d = array_merge($d, $row);
        }
        mysqli_close($conn);
    }
}

if (isset($_SESSION['old'])) {
    $d = array_merge($d, $_SESSION['old']);
}

unset($_SESSION['err'], $_SESSION['old']);

function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

require 'borang.view.php';