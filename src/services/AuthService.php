<?php
// ============================================================
// Logic tier: registration, login, logout and "who may see this page".
// The logged-in user is kept in the session:
//   $_SESSION['user'] = ['id' => 3, 'username' => '...', 'email' => '...', 'role' => 'customer']
// Passwords are never stored or compared as plain text: they are saved with
// password_hash() and checked with password_verify().
// ============================================================
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/../repositories/UserRepository.php';

class AuthService
{
    private UserRepository $users;

    public function __construct(PDO $pdo)
    {
        $this->users = new UserRepository($pdo);
        start_session();
    }

    // ---------------- registration ----------------

    // Try to create an account. Returns a list of error messages (empty list = success).
    public function register(string $username, string $email, string $password, string $confirm, bool $acceptedTerms): array
    {
        $errors   = [];
        $username = trim($username);
        $email    = strtolower(trim($email));

        if (strlen($username) < 2 || strlen($username) > 50) {
            $errors[] = 'Name must be 2 to 50 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one letter and one number.';
        }
        if ($password !== $confirm) {
            $errors[] = 'The two passwords do not match.';
        }
        if (!$acceptedTerms) {
            $errors[] = 'You must accept the terms and conditions.';
        }
        if ($errors) {
            return $errors;
        }

        if ($this->users->findByEmail($email) !== null) {
            return ['That email is already registered.'];
        }

        try {
            // password_hash() adds its own random salt; the result is safe to store
            $this->users->create($username, $email, password_hash($password, PASSWORD_DEFAULT), 'customer');
        } catch (PDOException $e) {
            // two people registering the same email at the same moment: the UNIQUE key stops the second
            if ($e->getCode() === '23000') {
                return ['That email is already registered.'];
            }
            throw $e;
        }
        return [];
    }

    // ---------------- login / logout ----------------

    // Returns true when the email and password are right, and logs the user in.
    public function login(string $email, string $password): bool
    {
        $user = $this->users->findByEmail(strtolower(trim($email)));

        // Always run password_verify, even for an unknown email, against a real (made-up) hash,
        // so "no such email" and "wrong password" take about the same time
        $hash = $user['password_hash'] ?? '$2y$10$HVR/d.xk6nEEdea9j295E.FhPsFmcWuMjMOg4vfsLyXnTRk4EJ0xS';
        $ok   = password_verify($password, $hash);

        if ($user === null || !$ok) {
            return false;
        }

        session_regenerate_id(true);      // a new session id after login stops "session fixation"
        $_SESSION['user'] = [
            'id'       => (int)$user['user_id'],
            'username' => $user['username'],
            'email'    => $user['email'],
            'role'     => $user['role'],
        ];
        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $c = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $c['path'], $c['domain'], $c['secure'], $c['httponly']);
        }
        session_destroy();
    }

    // ---------------- who is logged in ----------------

    public function check(): bool
    {
        return !empty($_SESSION['user']);
    }

    public function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public function isAdmin(): bool
    {
        return $this->check() && $_SESSION['user']['role'] === 'admin';
    }

    // Send visitors who are not logged in to the login page.
    // The page they wanted is remembered, so login can bring them back.
    public function requireLogin(string $loginPage = 'login.php'): void
    {
        if (!$this->check()) {
            $_SESSION['after_login'] = basename($_SERVER['SCRIPT_NAME']);
            $_SESSION['flash_error'] = 'Please log in first.';
            header('Location: ' . $loginPage);
            exit;
        }
    }

    // Only admins pass. Visitors who are not logged in go to login; customers get "403 Forbidden".
    public function requireAdmin(string $loginPage = '../login.php'): void
    {
        if (!$this->check()) {
            $_SESSION['flash_error'] = 'Please log in first.';
            header('Location: ' . $loginPage);
            exit;
        }
        if (!$this->isAdmin()) {
            http_response_code(403);
            $base = '../';
            include __DIR__ . '/../views/Navbar.php';
            echo '<div class="page"><h1>Access denied</h1><p class="note">This page is for administrators only.</p></div>';
            include __DIR__ . '/../views/footer.php';
            exit;
        }
    }

    // Where to go after a successful login: the page they wanted, or a sensible default.
    // Only a short list of our own pages is allowed, so the redirect cannot be abused.
    public function afterLoginPage(): string
    {
        $wanted = $_SESSION['after_login'] ?? '';
        unset($_SESSION['after_login']);

        if ($this->isAdmin()) {
            return 'admin/dashboard.php';
        }
        if (preg_match('/^(checkout|orders|cart|products|index)\.php$/', $wanted)) {
            return $wanted;
        }
        return 'products.php';
    }
}