<?php
$server = "localhost";
$userDB = "root";
$passDB = "";
$db = "db_ionic";

$conn = new mysqli($server, $userDB, $passDB, $db);

if ($conn->connect_error) {
    die("Gagal terhubung ke database: " . $conn->connect_error);
}
?>
