<?php
/**
 * NutriVision AI - Send Test Notification Endpoint
 *
 * Allows a logged-in user to send a test push notification to their own
 * devices.  Useful for verifying that the FCM integration is working.
 *
 * Request:
 *   POST /api/send_test_notification.php
 *   Content-Type: application/json
 *   Body: { "title": "Test", "body": "Hello" }   (optional — defaults provided)
 *
 * Response:
 *   { "success": true, "result": { ... } }  or  { "success": false, "error": "..." }
 */

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../firebase-config.php';
require_once __DIR__ . '/../includes/fcm_service.php';

// --- Authentication check ---
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$userId = (int)$_SESSION['user_id'];

// --- Only accept POST ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// --- Check Firebase is configured ---
if (!firebase_is_configured()) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error'   => 'Firebase is not configured. Please set up .env and service account JSON.',
    ]);
    exit;
}

// --- Read optional JSON body ---
$rawInput = file_get_contents('php://input');
$input    = json_decode($rawInput, true);
if (!is_array($input)) {
    $input = [];
}

$title = trim($input['title'] ?? '🔔 Test Notification');
$body  = trim($input['body']  ?? 'This is a test push notification from NutriVision AI.');

// --- Send to the logged-in user's devices ---
$result = fcm_send_to_user($userId, $title, $body, ['type' => 'test']);

echo json_encode([
    'success' => true,
    'result'  => $result,
    'message' => "Sent to {$result['sent']} device(s). Success: {$result['succeeded']}, Failed: {$result['failed']}",
]);