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

        $nilai[$key] = $_COOKIE[$cookieName] ?? "";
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
// Data lama hanya digunakan jika terdapat ralat
if (!empty($old)) {
    $nilai = array_merge($nilai, $old);
}
// Padam ralat selepas dipaparkan
unset($_SESSION["errors"]);
unset($_SESSION["old"]);


require 'borang.view.php';

?>
