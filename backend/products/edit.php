<?php
session_start();
header('Content-Type: application/json');
require_once '../db.php';

// (Optional) Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);

$id          = $data['id'];
$name        = $data['name'];
$category    = $data['category'];
$price       = $data['price'];
$description = $data['description'];
$image       = $data['image'];

$stmt = $conn->prepare("UPDATE products SET name=?, category=?, price=?, description=?, image_url=? WHERE id=?");
$stmt->bind_param("ssdssi", $name, $category, $price, $description, $image, $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Product updated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Update failed"]);
}
?>
