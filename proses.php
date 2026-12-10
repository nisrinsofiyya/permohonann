<?php
session_start();
// Semak kaedah penghantaran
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
// Sediakan ralat
$ralat = [];
// Validasi nama
if ($data["nama"] === "") {
    $ralat["nama"] = "Sila isi nama penuh.";
}
// Validasi nombor kad pengenalan
if ($data["no_kp"] === "") {
    $ralat["no_kp"] = "Sila isi nombor kad pengenalan.";
} elseif (!preg_match("/^[0-9]{12}$/", $data["no_kp"])) {
    $ralat["no_kp"] = "Nombor kad pengenalan mestilah 12 digit.";
}
// Validasi email
if ($data["email"] === "") {
    $ralat["email"] = "Sila isi alamat email.";
} elseif (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
    $ralat["email"] = "Alamat email tidak sah.";
}
// Validasi program
if ($data["program"] === "") {
    $ralat["program"] = "Sila isi program.";
}
// Validasi tarikh
if ($data["tarikh"] === "") {
    $ralat["tarikh"] = "Sila pilih tarikh.";
}
// Validasi tujuan
if ($data["tujuan"] === "") {
    $ralat["tujuan"] = "Sila isi tujuan permohonan.";
}
// Jika ada ralat
if (!empty($ralat)) {
    $_SESSION["errors"] = $ralat;
    $_SESSION["old"] = $data;

    header("Location: index.php");
    exit;
}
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
// Sambungan MySQL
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
    // UPDATE rekod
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
// Padam ralat lama
unset($_SESSION["errors"]);
unset($_SESSION["old"]);
// Kembali ke borang
header("Location: index.php?sumber=session");
exit;

