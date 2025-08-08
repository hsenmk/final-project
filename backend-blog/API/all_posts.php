<?php
include '../db.php';

$result = $connection->query("SELECT 
    posts.id,
    posts.title,
    posts.content,
    users.name AS author,
    COUNT(comments.id) AS comment_count
FROM posts
JOIN users ON posts.user_id = users.id
LEFT JOIN comments ON comments.post_id = posts.id
GROUP BY posts.id
ORDER BY posts.id DESC;
 ") ;

$all_posts = [];
$row = $result->fetch_assoc();
while($row){
    $all_posts[] = $row;
    $row = $result->fetch_assoc();
}

echo json_encode([
    "status" => "success",
    "message" => "got vote results successfully",
    "data" => $all_posts
]);