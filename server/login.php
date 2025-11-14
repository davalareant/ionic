<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS, GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require "config.php";

$payload = json_decode(file_get_contents("php://input"), true);
$email = trim($payload['email'] ?? '');
$password = trim($payload['password'] ?? '');

if ($email === '' || $password === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Email dan password wajib diisi."
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM akun WHERE email = ? AND password = ?");
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$query = $stmt->get_result();

if ($query->num_rows > 0) {
    $userData = $query->fetch_assoc();
    echo json_encode([
        "status" => "success",
        "message" => "Login berhasil.",
        "user" => ["email" => $userData['email']],
        "api_key" => "123"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Email atau password tidak sesuai."
    ]);
}
?>
