<?php
// Logic tier: sign someone up and send the welcome email.
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../repositories/SubscriberRepository.php';
require_once __DIR__ . '/Mailer.php';

class NewsletterService
{
    private SubscriberRepository $subscribers;
    private MailerInterface $mailer;

    public function __construct(PDO $pdo, MailerInterface $mailer)
    {
        $this->subscribers = new SubscriberRepository($pdo);
        $this->mailer      = $mailer;
    }

    // Returns one of: 'subscribed', 'exists', 'invalid', 'mail_failed'
    // ('mail_failed' still means the address was saved; only the welcome email did not go out)
    public function subscribe(string $email): string
    {
        $email = strtolower(trim($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            return 'invalid';
        }
        if (!$this->subscribers->add($email)) {
            return 'exists';
        }
        $sent = $this->mailer->send($email, 'Welcome to ' . site_name() . '!', $this->render('welcome', [
            'shopUrl' => site_url('products.php'),
        ]));
        return $sent ? 'subscribed' : 'mail_failed';
    }

    // Send a promotion to every subscriber. Returns [sent, failed].
    public function sendPromo(string $subject, string $message): array
    {
        $html = $this->render('promo', [
            'subject' => $subject,
            'message' => $message,
            'shopUrl' => site_url('products.php'),
        ]);
        $sent = 0;
        $failed = 0;
        foreach ($this->subscribers->allEmails() as $to) {
            $this->mailer->send($to, $subject, $html) ? $sent++ : $failed++;
        }
        return [$sent, $failed];
    }

    // Load an email template from src/views/emails/ and return the finished HTML
    private function render(string $template, array $vars): string
    {
        extract($vars);
        ob_start();
        include __DIR__ . '/../views/emails/' . $template . '.php';
        return ob_get_clean();
    }
}