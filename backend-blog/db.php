<?php
$servername = "127.0.0.1";
$username = "root";
$password = "Hsen123@321@123";
$dbname = "final_project";

$connection = new mysqli($servername, $username, $password, $dbname);

if ($connection->connect_error) {
    http_response_code(500);
    header('content-Type:application/json');
    
    echo json_encode(["error :" =>"db connection failed."]);
    exit;
}

