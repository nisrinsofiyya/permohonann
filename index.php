<?php
session_start();
$sumber = $_GET["sumber"] ?? "";
$nilai = [];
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
    $conn = new mysqli(
        "localhost",
        "root",
        "",
        "permohonan_db"
    );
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
    <!-- BUTANG SESSION, COOKIES DAN MYSQL -->
    <div class="text-end mb-3">
        <a href="index.php?sumber=session" class="btn btn-primary">
            Session
        </a>
        <a href="index.php?sumber=cookies" class="btn btn-primary">
            Cookies
        </a>
        <a href="index.php?sumber=mysql" class="btn btn-primary">
            MySQL
        </a>

    </div>
    <h2 class="text-center mb-4">
        Borang Permohonan Cuti Sakit
    </h2>
    <form action="proses.php" method="POST">
        <!-- NAMA -->
        <div class="mb-3">
            <label class="form-label">
                Nama <span class="text-danger">*</span>
            </label>
            <input
                type="text"
                name="nama"
                class="form-control"
                value="<?= htmlspecialchars($nilai['nama'] ?? '') ?>"
                required
            >
        </div>
        <!-- NO KAD PENGENALAN -->
        <div class="mb-3">
            <label class="form-label">
                No. Kad Pengenalan <span class="text-danger">*</span>
            </label>
            <input
                type="text"
                name="no_kp"
                class="form-control"
                maxlength="12"
                value="<?= htmlspecialchars($nilai['no_kp'] ?? '') ?>"
                required
            >
        </div>
        <!-- EMAIL -->
        <div class="mb-3">
            <label class="form-label">
                Email <span class="text-danger">*</span>
            </label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="<?= htmlspecialchars($nilai['email'] ?? '') ?>"
                required
            >
        </div>
    <!-- NO MATRIK -->
        <div class="mb-3">
            <label class="form-label">
                No. Matrik
            </label>
            <input
                type="text"
                name="matrik"
                class="form-control"
                value="<?= htmlspecialchars($nilai['matrik'] ?? '') ?>"
            >
        </div>
        <!-- PROGRAM -->
        <div class="mb-3">
            <label class="form-label">
                Program <span class="text-danger">*</span>
            </label>
            <input
                type="text"
                name="program"
                class="form-control"
                value="<?= htmlspecialchars($nilai['program'] ?? '') ?>"
                required
            >
        </div>
        <!-- TARIKH -->
        <div class="mb-3">
            <label class="form-label">
                Tarikh <span class="text-danger">*</span>
            </label>
            <input
                type="date"
                name="tarikh"
                class="form-control"
                value="<?= htmlspecialchars($nilai['tarikh'] ?? '') ?>"
                required
            >
        </div>
        <!-- TUJUAN -->
        <div class="mb-3">
            <label class="form-label">
                Tujuan <span class="text-danger">*</span>
            </label>
            <textarea
                name="tujuan"
                class="form-control"
                rows="3"
                required
            ><?= htmlspecialchars($nilai['tujuan'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary mb-4">
            Submit
        </button>
    </form>
</div>
</body>
</html>

