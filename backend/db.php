<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "balaji_jewellers";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "DB Connection failed: " . $conn->connect_error]));
}
?>
