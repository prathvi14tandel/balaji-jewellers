<?php
header('Content-Type: application/json');
require_once 'db.php';
require_once 'utils.php';

// Read POST data (JSON)
$data = json_decode(file_get_contents("php://input"), true);

$name    = sanitize($data['name'] ?? '');
$email   = sanitize($data['email'] ?? '');
$phone   = sanitize($data['phone'] ?? '');
$message = sanitize($data['message'] ?? '');

if (empty($name) || empty($email) || empty($message)) {
    jsonResponse("error", "Name, email and message are required");
}

// Option 1: Store in database
$stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, message) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    jsonResponse("error", "DB Error: " . $conn->error);
}
$stmt->bind_param("ssss", $name, $email, $phone, $message);
if ($stmt->execute()) {
    jsonResponse("success", "Message received! We'll get back to you soon.");
} else {
    jsonResponse("error", "Failed to save your message");
}

// Option 2 (optional): You could also send an email to admin here using PHP mail()
?>
