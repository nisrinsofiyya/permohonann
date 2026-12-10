<?php
session_start();
// Semak borang dihantar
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
// Simpan Session
$_SESSION["form_data"] = $data;
// Simpan Cookies selama 5 minit
foreach ($data as $key => $value) {
    setcookie(
        "permohonan_" . $key,
        $value,
        time() + 300,
        "/"
    );
}
// Sambung ke MySQL
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "permohonan_db"
);
if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
// Semak rekod sedia ada
$check = $conn->query(
    "SELECT id FROM permohonan WHERE id = 1"
);
if ($check->num_rows > 0) {
    // UPDATE rekod sedia ada
    $stmt = $conn->prepare(
        "UPDATE permohonan SET
        nama = ?, no_kp = ?, email = ?, matrik = ?,
        program = ?, tarikh = ?, tujuan = ?
        WHERE id = 1"
    );
} else {
    // INSERT rekod pertama
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (id, nama, no_kp, email, matrik, program, tarikh, tujuan)
        VALUES (1, ?, ?, ?, ?, ?, ?, ?)"
    );
}
$stmt->bind_param(
    "sssssss",
    $data["nama"],
    $data["no_kp"],
    $data["email"],
    $data["matrik"],
    $data["program"],
    $data["tarikh"],
    $data["tujuan"]
);
$stmt->execute();
$stmt->close();
$conn->close();
// Kembali ke borang
header("Location: index.php?sumber=session");
exit;
