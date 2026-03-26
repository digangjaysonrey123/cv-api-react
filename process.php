<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
if (empty($data['name'])) {
    echo json_encode([
        "message" => "Name is required"
    ]);
} else {
    echo json_encode([
        "message" => "Hello " . $data['name']
    ]);
}
?>