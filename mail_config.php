<?php
// mail_config.php
// Email configuration for sending notifications

require_once __DIR__ . '/db_config.php';

// Function to send email notifications
function sendContactNotification($name, $email, $subject, $message) {
    $notifier = defined('NOTIFY_EMAIL') ? NOTIFY_EMAIL : getenv('NOTIFY_EMAIL');

    if (empty($notifier)) {
        return false; // No email configured
    }

    // Email content
    $mailSubject = 'New Portfolio Contact: ' . $subject;
    $mailBody = "You have received a new contact form submission:\n\n" .
                "Name: $name\n" .
                "Email: $email\n" .
                "Subject: $subject\n" .
                "Message:\n$message\n\n" .
                "Sent at: " . date('Y-m-d H:i:s') . "\n" .
                "---\nPortfolio Contact Form";

    // Email headers for better deliverability
    $serverName = $_SERVER['SERVER_NAME'] ?? 'localhost';
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "From: Portfolio Contact Form <noreply@$serverName>\r\n";
    $headers .= "Reply-To: $name <$email>\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "X-Priority: 1\r\n"; // High priority

    // Send email
    $result = @mail($notifier, $mailSubject, $mailBody, $headers);

    return $result;
}

// Function to send confirmation email to customer (optional)
function sendCustomerConfirmation($customerEmail, $customerName) {
    $confirmationEnabled = defined('SEND_CONFIRMATION') ? SEND_CONFIRMATION : getenv('SEND_CONFIRMATION');

    if (!$confirmationEnabled) {
        return false;
    }

    $subject = "Thank you for contacting me!";
    $body = "Dear $customerName,\n\n" .
            "Thank you for reaching out! I've received your message and will get back to you soon.\n\n" .
            "Best regards,\n" .
            "Raj Babu Goswami\n" .
            "Web Developer\n" .
            "rajbabugoswami43@gmail.com";

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "From: Raj Babu Goswami <rajbabugoswami43@gmail.com>\r\n";
    $headers .= "Reply-To: rajbabugoswami43@gmail.com\r\n";

    return @mail($customerEmail, $subject, $body, $headers);
}
?>