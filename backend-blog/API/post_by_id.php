<?php
include '../db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data["post_id"])) {
    http_response_code(400);
    echo json_encode([
        "status" => "failed",
        "message" => "post_id is required"
    ]);
    exit;
}

$post_id = (int)$data["post_id"]; 
$result = $connection->query("SELECT * FROM posts WHERE id = $post_id");
if (!$result) {
    http_response_code(500);
    echo json_encode([
        "status" => "failed",
        "message" => "Database query failed: " . $connection->error
    ]);
    exit;
}

$post = $result->fetch_assoc();

if (!$post) {
    http_response_code(404);
    echo json_encode([
        "status" => "failed",
        "message" => "No post found with id $post_id"
    ]);
    exit;
}

$comments_result = $connection->query("
    SELECT comments.content, comments.created_at, users.name AS commenter
    FROM comments 
    JOIN users ON comments.user_id = users.id 
    WHERE comments.post_id = $post_id 
    ORDER BY comments.created_at DESC 
    LIMIT 15
");

$comments = [];
while ($row = $comments_result->fetch_assoc()) {
    $comments[] = $row;
}

header('Content-Type: application/json');
echo json_encode([
    "status" => "success",
    "message" => "success",
    "data" => [
        "post" => $post,
        "comments" => $comments
    ]
]);


