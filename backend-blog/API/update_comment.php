<?php
include '../db.php';
header('content-Type:application/json');
$data = json_decode(file_get_contents("php://input"), true);

if(!isset($data["comment_id"])){
    http_response_code(500);
    echo json_encode(["status" => "failed", 
    "message" => "comment_id is required"]);
    exit;
}

if(!isset($data["content"])){
    http_response_code(500);
    echo json_encode(["status" => "failed", 
    "message" => "content is required"]);
    exit;
} 

$comment_id = $data["comment_id"];
$content = $data["content"];
$result = $connection->query("SELECT * from comments where id = $comment_id");
$row = $result->fetch_assoc();

if(isset($row)){
    $statment = $connection->prepare("UPDATE comments set `content` = ? where id = ?");
    $statment->bind_param("si", $content, $row["id"]);
    $statment->execute();
}
else{
    $statment = $connection->prepare("INSERT into comments(comment_id, `content`) values(?, ?)");
    $statment->bind_param("is", $comment_id, $content);
    $statment->execute();
}

echo json_encode(["status" => "success", 
    "message" => "  comment added  successfully"]);