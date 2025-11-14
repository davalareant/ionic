<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, X-API-KEY");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$API_KEY = "123";
$headers = getallheaders();
$key = $headers['X-API-KEY'] ?? $headers['x-api-key'] ?? '';

if ($key !== $API_KEY) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "API Key tidak valid."]);
    exit;
}

include "config.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'POST':
        $body = json_decode(file_get_contents("php://input"), true);
        $judul = $conn->real_escape_string($body['judul'] ?? '');
        $deskripsi = $conn->real_escape_string($body['deskripsi'] ?? '');

        if ($conn->query("INSERT INTO item (judul, deskripsi) VALUES ('$judul', '$deskripsi')")) {
            echo json_encode(["status" => "success", "message" => "Item berhasil ditambahkan."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal menambah item."]);
        }
        break;

    case 'GET':
        $hasil = $conn->query("SELECT * FROM item ORDER BY id DESC");
        $data = [];
        while ($row = $hasil->fetch_assoc()) $data[] = $row;
        echo json_encode(["status" => "success", "items" => $data]);
        break;

    case 'PUT':
        $body = json_decode(file_get_contents("php://input"), true);
        $id = intval($body['id'] ?? 0);
        $judul = $conn->real_escape_string($body['judul'] ?? '');
        $deskripsi = $conn->real_escape_string($body['deskripsi'] ?? '');

        if ($conn->query("UPDATE item SET judul='$judul', deskripsi='$deskripsi' WHERE id=$id")) {
            echo json_encode(["status" => "success", "message" => "Data berhasil diperbarui."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal memperbarui data."]);
        }
        break;

    case 'DELETE':
        $body = json_decode(file_get_contents("php://input"), true);
        $id = intval($body['id'] ?? 0);
        if ($conn->query("DELETE FROM item WHERE id=$id")) {
            echo json_encode(["status" => "success", "message" => "Data berhasil dihapus."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal menghapus data."]);
        }
        break;
}

$conn->close();
?>
