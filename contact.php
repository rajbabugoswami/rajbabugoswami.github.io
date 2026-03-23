<?php
require_once __DIR__ . '/db_config.php';
require_once __DIR__ . '/mail_config.php';

header('Content-Type: application/json; charset=UTF-8');

$raw = file_get_contents('php://input');
if (!$raw) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No payload received.']);
    exit;
}

$data = json_decode($raw, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON received.']);
    exit;
}

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$subject = trim($data['subject'] ?? 'New message from portfolio');
$message = trim($data['message'] ?? '');

if (empty($name) || empty($email) || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Name, email, and message fields are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Email is invalid.']);
    exit;
}

try {
    $pdo = getDatabaseConnection();
    $stmt = $pdo->prepare('INSERT INTO contacts (name, email, subject, message, created_at) VALUES (:name, :email, :subject, :message, NOW())');
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':subject' => $subject,
        ':message' => $message,
    ]);

    // Get the inserted record ID
    $contactId = $pdo->lastInsertId();

    // Send email notification to owner
    $emailSent = sendContactNotification($name, $email, $subject, $message);

    // Send confirmation email to customer
    $confirmationSent = sendCustomerConfirmation($email, $name);

    $responseMessage = 'Message stored in database successfully';
    if ($emailSent) {
        $responseMessage .= ' and notification email sent';
    }
    if ($confirmationSent) {
        $responseMessage .= ' and confirmation email sent to customer';
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => $responseMessage,
        'contact_id' => $contactId,
        'email_sent' => $emailSent,
        'confirmation_sent' => $confirmationSent
    ]);
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error saving message: ' . $e->getMessage()]);
    exit;
}
?>