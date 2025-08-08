<?php
include '../db.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['post_id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'failed', 'message' => 'post_id is required']);
    exit;
}

$post_id = $data['post_id'];

$delete_Comments = $connection->prepare("DELETE FROM comments WHERE post_id = ?");
$delete_Comments->bind_param("i", $post_id);
$delete_Comments->execute();

$delete_Post = $connection->prepare("DELETE FROM posts WHERE id = ?");
$delete_Post->bind_param("i", $post_id);
$delete_Post->execute();

echo json_encode(['status' => 'success', '
message' => 'post deleted ']);
