# Email Configuration Guide for XAMPP

## Current Status ✅
- ✅ Customer details are saved to database
- ✅ Email notification system is implemented
- ⚠️ Email sending requires SMTP configuration

## Quick Setup for Gmail SMTP

### 1. Enable Gmail App Password
1. Go to your Google Account settings
2. Enable 2-Factor Authentication
3. Generate an App Password for "Mail"
4. Copy the 16-character password

### 2. Update .env file
Add these lines to your `.env` file:
```
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=your-gmail@gmail.com
SMTP_PASS=your-16-char-app-password
SMTP_ENCRYPTION=tls
```

### 3. Update mail_config.php
Replace the email functions with SMTP version:

```php
<?php
// mail_config.php - SMTP Version

require_once __DIR__ . '/db_config.php';

function sendContactNotification($name, $email, $subject, $message) {
    $notifier = defined('NOTIFY_EMAIL') ? NOTIFY_EMAIL : getenv('NOTIFY_EMAIL');

    if (empty($notifier)) {
        return false;
    }

    $mailSubject = 'New Portfolio Contact: ' . $subject;
    $mailBody = "You have received a new contact form submission:\n\n" .
                "Name: $name\nEmail: $email\nSubject: $subject\nMessage:\n$message\n\n" .
                "Sent at: " . date('Y-m-d H:i:s');

    return sendSMTPEmail($notifier, $mailSubject, $mailBody);
}

function sendCustomerConfirmation($customerEmail, $customerName) {
    $confirmationEnabled = defined('SEND_CONFIRMATION') ? SEND_CONFIRMATION : getenv('SEND_CONFIRMATION');

    if (!$confirmationEnabled) {
        return false;
    }

    $subject = "Thank you for contacting me!";
    $body = "Dear $customerName,\n\nThank you for reaching out! I've received your message and will get back to you soon.\n\nBest regards,\nRaj Babu Goswami";

    return sendSMTPEmail($customerEmail, $subject, $body, 'Raj Babu Goswami <rajbabugoswami43@gmail.com>');
}

function sendSMTPEmail($to, $subject, $body, $from = null) {
    if (!$from) {
        $serverName = $_SERVER['SERVER_NAME'] ?? 'localhost';
        $from = "Portfolio Contact Form <noreply@$serverName>";
    }

    $smtpHost = defined('SMTP_HOST') ? SMTP_HOST : getenv('SMTP_HOST');
    $smtpPort = defined('SMTP_PORT') ? SMTP_PORT : getenv('SMTP_PORT');
    $smtpUser = defined('SMTP_USER') ? SMTP_USER : getenv('SMTP_USER');
    $smtpPass = defined('SMTP_PASS') ? SMTP_PASS : getenv('SMTP_PASS');
    $smtpEncryption = defined('SMTP_ENCRYPTION') ? SMTP_ENCRYPTION : getenv('SMTP_ENCRYPTION');

    if (!$smtpHost || !$smtpUser || !$smtpPass) {
        return false; // SMTP not configured
    }

    // Use stream socket for SMTP
    $socket = fsockopen($smtpHost, $smtpPort, $errno, $errstr, 30);
    if (!$socket) {
        return false;
    }

    // SMTP conversation
    $responses = [];
    $responses[] = fgets($socket, 515);

    fwrite($socket, "EHLO localhost\r\n");
    while ($line = fgets($socket, 515)) {
        $responses[] = $line;
        if (substr($line, 3, 1) == ' ') break;
    }

    if ($smtpEncryption == 'tls') {
        fwrite($socket, "STARTTLS\r\n");
        $responses[] = fgets($socket, 515);
    }

    fwrite($socket, "AUTH LOGIN\r\n");
    $responses[] = fgets($socket, 515);

    fwrite($socket, base64_encode($smtpUser) . "\r\n");
    $responses[] = fgets($socket, 515);

    fwrite($socket, base64_encode($smtpPass) . "\r\n");
    $responses[] = fgets($socket, 515);

    fwrite($socket, "MAIL FROM: <$smtpUser>\r\n");
    $responses[] = fgets($socket, 515);

    fwrite($socket, "RCPT TO: <$to>\r\n");
    $responses[] = fgets($socket, 515);

    fwrite($socket, "DATA\r\n");
    $responses[] = fgets($socket, 515);

    $emailContent = "From: $from\r\n";
    $emailContent .= "To: $to\r\n";
    $emailContent .= "Subject: $subject\r\n";
    $emailContent .= "MIME-Version: 1.0\r\n";
    $emailContent .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $emailContent .= "\r\n";
    $emailContent .= $body;
    $emailContent .= "\r\n.\r\n";

    fwrite($socket, $emailContent);
    $responses[] = fgets($socket, 515);

    fwrite($socket, "QUIT\r\n");
    $responses[] = fgets($socket, 515);

    fclose($socket);

    // Check if email was sent successfully
    foreach ($responses as $response) {
        if (substr($response, 0, 3) == '250' || substr($response, 0, 3) == '354' || substr($response, 0, 3) == '221') {
            continue;
        }
        if (substr($response, 0, 1) == '5' || substr($response, 0, 1) == '4') {
            return false; // Error
        }
    }

    return true;
}
?>
```

## Alternative: Use SendGrid or Mailgun
For production, consider using:
- SendGrid (free tier: 100 emails/day)
- Mailgun (free tier: 5,000 emails/month)
- AWS SES

## Testing Email
After setup, test by submitting the contact form on your website. You should receive:
1. Database record in `contacts` table
2. Email notification to your email
3. Confirmation email to the customer (if enabled)