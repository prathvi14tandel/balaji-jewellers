<?php
header('Content-Type: application/json');
require_once 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$order_number = "BJS" . time();
$name = $data['name'];
$email = $data['email'];
$phone = $data['phone'];
$address = $data['address'];
$payment = $data['payment'];
$total = $data['total'];
$items = $data['items'];

$stmt = $conn->prepare("INSERT INTO orders (order_number, customer_name, customer_email, customer_phone, customer_address, payment_method, total_amount) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param("ssssssd", $order_number, $name, $email, $phone, $address, $payment, $total);
$stmt->execute();
$order_id = $stmt->insert_id;

$itemStmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
foreach ($items as $item) {
    $itemStmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
    $itemStmt->execute();
}

echo json_encode(["status" => "success", "order_number" => $order_number]);
?>
