<?php
header("Content-Type: application/json");
include "db.php"; 
if (!isset($_SERVER['PHP_AUTH_USER'])) {
    header('WWW-Authenticate: Basic realm="My API"');
    http_response_code(401);
    echo json_encode(["error" => "Authentication required"]);
    exit;
}

$username = $_SERVER['PHP_AUTH_USER'];
$password = $_SERVER['PHP_AUTH_PW'];

$sql = "SELECT * FROM users WHERE username='$username' LIMIT 1";
$result = mysqli_query($conn, $sql);
// echo $sql;

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    if ($row['password'] === md5($password)) {
        echo json_encode(["message" => "Welcome, $username!"]);
    } else {
        http_response_code(403);
        echo json_encode(["error" => "Invalid credentials"]);
    }
} else {
    http_response_code(403);
    echo json_encode(["error" => "Invalid credentials"]);
}


