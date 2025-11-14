<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require "config.php";

$body = json_decode(file_get_contents("php://input"), true);
$email = trim($body['email'] ?? '');
$password = trim($body['password'] ?? '');

if ($email === '' || $password === '') {
    echo json_encode(["status" => "error", "message" => "Email dan password wajib diisi."]);
    exit;
}

$cek = $conn->prepare("SELECT id FROM akun WHERE email = ?");
$cek->bind_param("s", $email);
$cek->execute();
$res = $cek->get_result();

if ($res->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Email sudah digunakan."]);
    exit;
}

$tambah = $conn->prepare("INSERT INTO akun (email, password) VALUES (?, ?)");
$tambah->bind_param("ss", $email, $password);

if ($tambah->execute()) {
    echo json_encode(["status" => "success", "message" => "Akun berhasil dibuat."]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menambahkan akun."]);
}
?>
