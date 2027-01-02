<?php
// Data tier: the newsletter_subscribers table.
class SubscriberRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Returns false when the email is already there (the UNIQUE key stops duplicates)
    public function add(string $email): bool
    {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO newsletter_subscribers (email) VALUES (:e)");
            $stmt->execute([':e' => $email]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return false;
            }
            throw $e;
        }
    }

    public function allEmails(): array
    {
        return $this->pdo->query("SELECT email FROM newsletter_subscribers ORDER BY subscriber_id")
                         ->fetchAll(PDO::FETCH_COLUMN);
    }

    public function count(): int
    {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM newsletter_subscribers")->fetchColumn();
    }
}