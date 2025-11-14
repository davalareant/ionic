<?php
session_start();

session_unset();
session_destroy();

$response = [
    "status" => "success",
    "message" => "Logout berhasil dilakukan."
];

echo json_encode($response);
?>
