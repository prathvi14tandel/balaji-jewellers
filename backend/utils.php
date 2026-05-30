<?php
/**
 * Send a JSON response with status and message.
 */
function jsonResponse($status, $message, $extra = []) {
    $response = array_merge(["status" => $status, "message" => $message], $extra);
    echo json_encode($response);
    exit;
}

/**
 * Sanitize input strings to avoid basic XSS/SQL injection.
 */
function sanitize($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}
?>
