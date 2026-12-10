
<?php
session_start();

// Semak borang dihantar menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Ambil data daripada borang
$nama = trim($_POST["nama"] ?? "");
$no_kp = trim($_POST["no_kp"] ?? "");
$email = trim($_POST["email"] ?? "");
$matrik = trim($_POST["matrik"] ?? "");
$program = trim($_POST["program"] ?? "");
$tarikh = trim($_POST["tarikh"] ?? "");
$tujuan = trim($_POST["tujuan"] ?? "");

// Simpan data dalam Session
$_SESSION["form_data"] = [
    "nama" => $nama,
    "no_kp" => $no_kp,
    "email" => $email,
    "matrik" => $matrik,
    "program" => $program,
    "tarikh" => $tarikh,
    "tujuan" => $tujuan
];

// Kembali ke borang
header("Location: index.php?sumber=session");
exit;
