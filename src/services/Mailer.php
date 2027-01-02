<?php
// Sends one HTML email.
//   MailerInterface : what every mailer can do
//   LogMailer       : writes the email to src/storage/mail.log (no internet needed)
//   SmtpMailer      : sends through SMTP with PHPMailer (Mailtrap)
//   make_mailer()   : picks one from src/config/mail.php
interface MailerInterface
{
    // Returns true when the email was accepted for sending
    public function send(string $to, string $subject, string $html): bool;
}

class LogMailer implements MailerInterface
{
    private string $file;

    public function __construct(?string $file = null)
    {
        $this->file = $file ?? __DIR__ . '/../storage/mail.log';
    }

    public function send(string $to, string $subject, string $html): bool
    {
        $entry = "==== " . date('Y-m-d H:i:s') . " ====\nTo: $to\nSubject: $subject\n\n$html\n\n";
        return file_put_contents($this->file, $entry, FILE_APPEND | LOCK_EX) !== false;
    }
}

class SmtpMailer implements MailerInterface
{
    private array $config;
    private bool $ready;

    public function __construct(array $config)
    {
        $this->config = $config;
        // PHPMailer is copied into src/lib/PHPMailer/src (see below)
        $dir = __DIR__ . '/../lib/PHPMailer/src/';
        $this->ready = is_file($dir . 'Exception.php') && is_file($dir . 'PHPMailer.php') && is_file($dir . 'SMTP.php');
        if ($this->ready) {
            require_once $dir . 'Exception.php';
            require_once $dir . 'PHPMailer.php';
            require_once $dir . 'SMTP.php';
        }
    }

    public function send(string $to, string $subject, string $html): bool
    {
        if (!$this->ready) {
            error_log('Mailer: PHPMailer files not found in src/lib/PHPMailer/src');
            return false;                                      // the page then shows "could not be sent"
        }
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);       // true = throw exceptions
        try {
            $mail->isSMTP();
            $mail->Host       = $this->config['host'];
            $mail->Port       = (int)$this->config['port'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $this->config['username'];
            $mail->Password   = $this->config['password'];
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom($this->config['from_email'], $this->config['from_name']);
            $mail->addAddress($to);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $html;
            $body = preg_replace('#<head>.*?</head>#is', '', $html);                  // drop the CSS in <head>
            $body = preg_replace('/<(br|\/p|\/tr|\/h1|\/h2)[^>]*>/i', "\n", $body);   // line breaks
            $mail->AltBody = trim(html_entity_decode(strip_tags($body)));             // plain text for old mail apps

            return $mail->send();
        } catch (Throwable $e) {
            return false;
        }
    }
}

// Choose the mailer from the settings file. Without src/config/mail.php the log mailer is used.
function make_mailer(): MailerInterface
{
    $file = __DIR__ . '/../config/mail.php';
    if (!is_file($file)) {
        return new LogMailer();
    }
    $config = require $file;
    if (($config['driver'] ?? 'log') === 'smtp') {
        return new SmtpMailer($config);
    }
    return new LogMailer();
}