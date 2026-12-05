<?php
/**
 * Site mail helper: sends via Gmail SMTP as myciti.bidadi@gmail.com.
 * Credentials live outside the web root in
 * domains/mycitibidadi.com/mail-config.php (see PHPMAILER-SETUP.md).
 */

require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

define('MAIL_RECIPIENT_NAME', 'MyCiti Owners Association');
define('MAIL_RECIPIENT_EMAIL', 'mycitilayout@gmail.com');

/**
 * Send a plain-text email to the association inbox.
 * Body and subject must be plain text (not HTML-encoded).
 * Returns true on success; failures are written to the PHP error log.
 */
function sendSiteMail($subject, $body, $replyEmail = null, $replyName = '') {
    $mailConfig = __DIR__ . '/../../mail-config.php';
    if (!is_readable($mailConfig)) {
        error_log("Site mail: mail-config.php not found at " . $mailConfig);
        return false;
    }
    require_once $mailConfig;

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->Timeout    = 15;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom(SMTP_USERNAME, 'MyCiti Website');
        $mail->addAddress(MAIL_RECIPIENT_EMAIL, MAIL_RECIPIENT_NAME);
        if ($replyEmail) {
            $mail->addReplyTo($replyEmail, $replyName);
        }

        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (PHPMailer\PHPMailer\Exception $e) {
        error_log("Site mail: SMTP send failed: " . $mail->ErrorInfo);
        return false;
    }
}
