<?php
// send.php - processes appointment and sends confirmation email to the user via Gmail SMTP using PHPMailer
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// --- Configuration (change APP_PASSWORD after generating a Google App Password) ---
$smtpHost = 'smtp.gmail.com';
$smtpPort = 587;
$smtpUser = 'zozboss103@gmail.com'; // your Gmail address (provided)
$smtpPass = 'mdfz tkuo epyh tfvy'; // <-- REPLACE with your Google App Password before using
$fromEmail = $smtpUser;
$fromName = 'Appointments';
// ----------------------------------------------------------------------------------

function h($s){ return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); echo 'Method not allowed'; exit;
}

$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$date = trim($_POST['date'] ?? '');
$time = trim($_POST['time'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];
if (strlen($full_name) < 2) $errors[] = 'Full name is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
if (empty($date) || empty($time)) $errors[] = 'Date and time are required.';

if (!empty($errors)) {
    echo '<h3>Errors</h3><ul>';
    foreach ($errors as $err) echo '<li>' . h($err) . '</li>';
    echo '</ul><p><a href="index.php">Back</a></p>';
    exit;
}

// Build confirmation email to the user
$subject = 'Appointment confirmation';
$bodyHtml = "<html><body>
<h2>Appointment confirmed</h2>
<p>Hi " . h($full_name) . ",</p>
<p>Thanks — your appointment has been reserved with the following details:</p>
<ul>
<li><strong>Date:</strong> " . h($date) . "</li>
<li><strong>Time:</strong> " . h($time) . "</li>
<li><strong>Phone:</strong> " . h($phone) . "</li>
</ul>
<p><strong>Message you provided:</strong><br>" . nl2br(h($message)) . "</p>
<p>If you need to change or cancel, please reply to this email.</p>
<p>Regards,<br>The Team</p>
</body></html>";

$bodyPlain = "Appointment confirmed\n\n" . "Name: {$full_name}\nDate: {$date}\nTime: {$time}\nPhone: {$phone}\n\nMessage:\n{$message}\n";

$mail = new PHPMailer(true);
try {
    //Server settings
    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUser;
    $mail->Password = $smtpPass;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $smtpPort;
    $mail->SMTPDebug = SMTP::DEBUG_OFF;

    //Recipients
    $mail->setFrom($fromEmail, $fromName);
    $mail->addAddress($email, $full_name);     // send to user only

    // Content
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $bodyHtml;
    $mail->AltBody = $bodyPlain;

    $sent = $mail->send();
    if ($sent) {
        echo '<h3>Appointment reserved</h3><p>A confirmation email was sent to ' . h($email) . '.</p><p><a href="index.php">Make another reservation</a></p>';
    } else {
        echo '<h3>Failed to send</h3><p>Mailer reported false but no exception.</p>';
    }
} catch (Exception $e) {
    echo '<h3>Failed to send</h3>';
    echo '<p>Mailer Error: ' . h($mail->ErrorInfo) . '</p>';
    echo '<p>Please ensure you set a correct Google App Password in <code>send.php</code> and that your server can connect to smtp.gmail.com.</p>';
    echo '<p><a href="index.php">Back</a></p>';
    exit;
}
?>
