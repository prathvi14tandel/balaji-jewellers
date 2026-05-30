<?php
session_start();
header('Content-Type: application/json');
require_once '../db.php';

$data = json_decode(file_get_contents("php://input"), true);
$name = $data['name'];
$category = $data['category'];
$price = $data['price'];
$desc = $data['description'];
$image = $data['image'];

$stmt = $conn->prepare("INSERT INTO products (name, category, price, description, image_url) VALUES (?,?,?,?,?)");
$stmt->bind_param("ssdss", $name, $category, $price, $desc, $image);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "id" => $stmt->insert_id]);
} else {
    echo json_encode(["status" => "error"]);
}
?>
