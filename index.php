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
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Buat Perniagaan dalam Kawasan Asrama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="index.php?sumber=Session" class="btn btn-outline-primary btn-sm">Session</a>
        <a href="index.php?sumber=Cookies" class="btn btn-outline-success btn-sm">Cookies</a>
        <a href="index.php?sumber=MySQL" class="btn btn-outline-dark btn-sm">MySQL</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="mb-3">Permohonan Buat Perniagaan dalam Kawasan Asrama</h4>

            <?php if (isset($_SESSION['mesej'])): ?>
                <div class="alert alert-info">
                    <?= e($_SESSION['mesej']) ?>
                </div>
                <?php unset($_SESSION['mesej']); ?>
            <?php endif; ?>

            <form action="proses.php" method="POST" novalidate>
                <div class="mb-3">
                    <label class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" value="<?= e($d['nama']) ?>">
                    <?php if (isset($err['nama'])): ?>
                        <div class="text-danger small mt-1"><?= e($err['nama']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Matrik <span class="text-danger">*</span></label>
                    <input type="text" name="matrik" class="form-control" value="<?= e($d['matrik']) ?>">
                    <?php if (isset($err['matrik'])): ?>
                        <div class="text-danger small mt-1"><?= e($err['matrik']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Kad Pengenalan <span class="text-danger">*</span></label>
                    <input type="text" name="kp" class="form-control" maxlength="12" value="<?= e($d['kp']) ?>">
                    <?php if (isset($err['kp'])): ?>
                        <div class="text-danger small mt-1"><?= e($err['kp']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">E-mel <span class="text-danger">*</span></label>
                    <input type="text" name="emel" class="form-control" value="<?= e($d['emel']) ?>">
                    <?php if (isset($err['emel'])): ?>
                        <div class="text-danger small mt-1"><?= e($err['emel']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Telefon <span class="text-danger">*</span></label>
                    <input type="text" name="telefon" class="form-control" value="<?= e($d['telefon']) ?>">
                    <?php if (isset($err['telefon'])): ?>
                        <div class="text-danger small mt-1"><?= e($err['telefon']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Perniagaan <span class="text-danger">*</span></label>
                    <input type="text" name="nama_perniagaan" class="form-control" value="<?= e($d['nama_perniagaan']) ?>">
                    <?php if (isset($err['nama_perniagaan'])): ?>
                        <div class="text-danger small mt-1"><?= e($err['nama_perniagaan']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Perniagaan <span class="text-danger">*</span></label>
                    <input type="text" name="jenis_perniagaan" class="form-control" value="<?= e($d['jenis_perniagaan']) ?>">
                    <?php if (isset($err['jenis_perniagaan'])): ?>
                        <div class="text-danger small mt-1"><?= e($err['jenis_perniagaan']) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>