<?php
session_start();
$sumber = $_GET["sumber"] ?? "";
$nilai = [];
$ralat = $_SESSION["errors"] ?? [];
$old = $_SESSION["old"] ?? [];
// Papar data Session
if ($sumber === "session") {
    $nilai = $_SESSION["form_data"] ?? [];
}
// Papar data Cookies
elseif ($sumber === "cookies") {
    foreach (
        ["nama", "no_kp", "email", "matrik", "program", "tarikh", "tujuan"]
        as $key
    ) {
        $cookieName = "permohonan_" . $key;

        if (isset($_COOKIE[$cookieName])) {
            $nilai[$key] = $_COOKIE[$cookieName];
        }
    }
}
// Papar data MySQL
elseif ($sumber === "mysql") {
    $conn = new mysqli("localhost", "root", "", "permohonan_db");

    if (!$conn->connect_error) {
        $conn->set_charset("utf8mb4");

        $result = $conn->query(
            "SELECT * FROM permohonan WHERE id = 1"
        );

        if ($result && $result->num_rows > 0) {
            $nilai = $result->fetch_assoc();
        }

        $conn->close();
    }
}
// Data lama diutamakan jika ada ralat
$nilai = array_merge($nilai, $old);
// Padam ralat selepas dipaparkan
unset($_SESSION["errors"]);
unset($_SESSION["old"]);
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Cuti Sakit</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>
<body class="bg-light">
<div class="container mt-4">

    <div class="text-end mb-3">
        <a href="index.php?sumber=session" class="btn btn-primary">Session</a>
        <a href="index.php?sumber=cookies" class="btn btn-primary">Cookies</a>
        <a href="index.php?sumber=mysql" class="btn btn-primary">MySQL</a>
    </div>

    <h2 class="text-center mb-4">
        Borang Permohonan Cuti Sakit
    </h2>
    <?php if (!empty($ralat)): ?>
        <div class="alert alert-danger">
            <strong>Sila betulkan kesalahan berikut:</strong>
            <ul class="mb-0">
                <?php foreach ($ralat as $mesej): ?>
                    <li><?= htmlspecialchars($mesej) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form action="proses.php" method="POST" novalidate>
        <div class="mb-3">
            <label class="form-label">
                Nama <span class="text-danger">*</span>
            </label>
            <input
                type="text"
                name="nama"
                class="form-control <?= isset($ralat['nama']) ? 'is-invalid' : '' ?>"
                value="<?= htmlspecialchars($nilai['nama'] ?? '') ?>"
            >
            <?php if (isset($ralat["nama"])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($ralat["nama"]) ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label">
                No. Kad Pengenalan <span class="text-danger">*</span>
            </label>
            <input
                type="text"
                name="no_kp"
                maxlength="12"
                class="form-control <?= isset($ralat['no_kp']) ? 'is-invalid' : '' ?>"
                value="<?= htmlspecialchars($nilai['no_kp'] ?? '') ?>"
            >
            <?php if (isset($ralat["no_kp"])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($ralat["no_kp"]) ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label">
                Email <span class="text-danger">*</span>
            </label>
            <input
                type="text"
                name="email"
                class="form-control <?= isset($ralat['email']) ? 'is-invalid' : '' ?>"
                value="<?= htmlspecialchars($nilai['email'] ?? '') ?>"
            >
            <?php if (isset($ralat["email"])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($ralat["email"]) ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label">No. Matrik</label>
            <input
                type="text"
                name="matrik"
                class="form-control"
                value="<?= htmlspecialchars($nilai['matrik'] ?? '') ?>"
            >
        </div>
        <div class="mb-3">
            <label class="form-label">
                Program <span class="text-danger">*</span>
            </label>
            <input
                type="text"
                name="program"
                class="form-control <?= isset($ralat['program']) ? 'is-invalid' : '' ?>"
                value="<?= htmlspecialchars($nilai['program'] ?? '') ?>"
            >
            <?php if (isset($ralat["program"])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($ralat["program"]) ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label">
                Tarikh <span class="text-danger">*</span>
            </label>
            <input
                type="date"
                name="tarikh"
                class="form-control <?= isset($ralat['tarikh']) ? 'is-invalid' : '' ?>"
                value="<?= htmlspecialchars($nilai['tarikh'] ?? '') ?>"
            >
            <?php if (isset($ralat["tarikh"])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($ralat["tarikh"]) ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label">
                Tujuan <span class="text-danger">*</span>
            </label>
            <textarea
                name="tujuan"
                rows="3"
                class="form-control <?= isset($ralat['tujuan']) ? 'is-invalid' : '' ?>"
            ><?= htmlspecialchars($nilai['tujuan'] ?? '') ?></textarea>
            <?php if (isset($ralat["tujuan"])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($ralat["tujuan"]) ?>
                </div>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary mb-4">
            Submit
        </button>
    </form>
</div>
</body>
</html>
