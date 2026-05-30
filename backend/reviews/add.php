<?php
header('Content-Type: application/json');
require_once '../db.php';

$data = json_decode(file_get_contents("php://input"), true);
$name = $data['name'];
$rating = $data['rating'];
$text = $data['text'];

$stmt = $conn->prepare("INSERT INTO reviews (user_name, rating, review_text) VALUES (?,?,?)");
$stmt->bind_param("sis", $name, $rating, $text);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
?>
