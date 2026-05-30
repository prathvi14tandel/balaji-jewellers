<?php
header('Content-Type: application/json');
require_once '../db.php';

$result = $conn->query("SELECT * FROM reviews ORDER BY id DESC");
$reviews = [];
while ($row = $result->fetch_assoc()) {
    $reviews[] = $row;
}
echo json_encode($reviews);
?>
