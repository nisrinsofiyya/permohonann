<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}
// Ambil data borang
$data = [
    "nama" => trim($_POST["nama"] ?? ""),
    "no_kp" => trim($_POST["no_kp"] ?? ""),
    "email" => trim($_POST["email"] ?? ""),
    "matrik" => trim($_POST["matrik"] ?? ""),
    "program" => trim($_POST["program"] ?? ""),
    "tarikh" => trim($_POST["tarikh"] ?? ""),
    "tujuan" => trim($_POST["tujuan"] ?? "")
];
// Simpan dalam Session
$_SESSION["form_data"] = $data;
// Simpan dalam Cookies selama 5 minit
foreach ($data as $key => $value) {
    setcookie(
        "permohonan_" . $key,
        $value,
        time() + 300,
        "/"
    );
}
// Kembali ke borang
header("Location: index.php?sumber=session");
exit;
