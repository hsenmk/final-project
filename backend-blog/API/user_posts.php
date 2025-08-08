<?php
include '../db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data["user_id"])) {
    http_response_code(500);
    echo json_encode([
        "status" => "failed",
        "message" => "user_id is required"
    ]);
    exit;
}

$user_id = $data["user_id"];  

$statment = $connection->prepare("SELECT id, title, content, user_id FROM posts WHERE user_id = ? ORDER BY id DESC LIMIT 10");

$statment->bind_param("i", $user_id);

$statment->execute();

$result = $statment->get_result();

$posts = [];

while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}

echo json_encode([
    "status" => "success",
    "message" => "posts retrieved successfully",
    "data" => $posts
]);
