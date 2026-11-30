<?php
// Simple contact form handler using PHP's mail().
// NOTE: Configure your server's mail settings or use SMTP if mail() is disabled.

// Replace with the real receiving email address
$receiving_email_address = 'joshishikhar05@gmail.com';

function respond($status, $message) {
  header('Content-Type: application/json');
  echo json_encode(['status' => $status, 'message' => $message]);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  respond('error', 'Invalid request method');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? 'New message from portfolio contact form');
$message = trim($_POST['message'] ?? '');

if (!$name || !$email || !$message) {
  respond('error', 'Please complete all required fields.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  respond('error', 'Please provide a valid email address.');
}

$body = "You have a new message from your portfolio contact form:\n\n";
$body .= "Name: $name\n";
$body .= "Email: $email\n";
$body .= "Subject: $subject\n\n";
$body .= "Message:\n$message\n";

$headers = "From: $name <$email>\r\n";
$headers .= "Reply-To: $email\r\n";

// Try using PHPMailer if available (recommended for SMTP). If not available, fall back to mail().
$sent = false;

// Support Composer autoload if user installed dependencies
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
  require __DIR__ . '/../vendor/autoload.php';
}

if (class_exists('\PHPMailer\PHPMailer\PHPMailer')) {
  try {
    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    // Use SMTP if configured via environment variables or uncomment and set below
    $useSmtp = getenv('SMTP_HOST') ? true : false;
    if ($useSmtp) {
      $mail->isSMTP();
      $mail->Host = getenv('SMTP_HOST');
      $mail->SMTPAuth = true;
      $mail->Username = getenv('SMTP_USER');
      $mail->Password = getenv('SMTP_PASS');
      $mail->SMTPSecure = getenv('SMTP_SECURE') ?: 'tls';
      $mail->Port = getenv('SMTP_PORT') ?: 587;
    }

    $mail->setFrom($email, $name);
    $mail->addAddress($receiving_email_address);
    $mail->addReplyTo($email, $name);
    $mail->Subject = $subject;
    $mail->Body    = $body;
    $mail->AltBody = strip_tags($body);

    $sent = $mail->send();
  } catch (Exception $e) {
    $sent = false;
  }
} else {
  // Fallback to PHP mail()
  $sent = mail($receiving_email_address, $subject, $body, $headers);
}

if ($sent) {
  respond('success', 'Your message has been sent. Thank you!');
} else {
  respond('error', 'There was a problem sending your message. Please check mail configuration.');
}
?>
