<?php
defined('BNS_INIT') or die('Direct access not allowed.');

/**
 * Send an email using SMTP credentials stored in mail_settings.
 *
 * @param string $to        Recipient email address.
 * @param string $to_name   Recipient display name.
 * @param string $subject   Email subject.
 * @param string $html_body HTML body.
 * @param array  $cc        Optional CC addresses.
 * @param string $account   Which SMTP account to use: 'application' (default) or 'contact'.
 */
function send_mail(string $to, string $to_name, string $subject, string $html_body, array $cc = [], string $account = 'application'): bool {
    try {
        $db   = get_db();
        $rows = $db->query("SELECT setting_key, setting_value FROM mail_settings")->fetchAll();
        $s    = array_column($rows, 'setting_value', 'setting_key');

        // Determine prefix for contact account, fall back to default keys when key not present.
        if ($account === 'contact') {
            $host     = $s['contact_smtp_host']   ?? $s['smtp_host']   ?? 'bnsconsultancy.com';
            $port     = (int)($s['contact_smtp_port']   ?? $s['smtp_port']   ?? 465);
            $user     = $s['contact_smtp_user']   ?? $s['smtp_user']   ?? '';
            $pass     = $s['contact_smtp_pass']   ?? $s['smtp_pass']   ?? '';
            $secure   = $s['contact_smtp_secure'] ?? $s['smtp_secure'] ?? 'ssl';
            $from     = $s['contact_from_email']  ?? $s['from_email']  ?? 'contact@bnsconsultancy.com';
            $name     = $s['contact_from_name']   ?? $s['from_name']   ?? 'BNS Consultancy';
            $reply    = $s['contact_reply_to']    ?? $s['reply_to']    ?? 'contact@bnsconsultancy.com';
        } else {
            $host     = $s['smtp_host']   ?? 'bnsconsultancy.com';
            $port     = (int)($s['smtp_port']   ?? 465);
            $user     = $s['smtp_user']   ?? '';
            $pass     = $s['smtp_pass']   ?? '';
            $secure   = $s['smtp_secure'] ?? 'ssl';
            $from     = $s['from_email']  ?? 'application@bnsconsultancy.com';
            $name     = $s['from_name']   ?? 'BNS Consultancy';
            $reply    = $s['reply_to']    ?? 'application@bnsconsultancy.com';
        }

        require_once __DIR__ . '/PHPMailer/Exception.php';
        require_once __DIR__ . '/PHPMailer/PHPMailer.php';
        require_once __DIR__ . '/PHPMailer/SMTP.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $host;
        $mail->SMTPAuth   = true;
        $mail->Username   = $user;
        $mail->Password   = $pass;
        $mail->SMTPSecure = $secure;
        $mail->Port       = $port;
        $mail->setFrom($from, $name);
        $mail->addAddress($to, $to_name);
        $mail->addReplyTo($reply, $name);
        foreach ($cc as $cc_email) {
            $mail->addCC($cc_email);
        }
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $html_body;
        $mail->AltBody = strip_tags($html_body);
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Mailer error: ' . $e->getMessage());
        return false;
    }
}
