<?php
// public/Register.php: the registration form (Lab 4)
include_once __DIR__ . '/../src/views/Navbar.php';   // also starts the session

// Messages and typed values left by register_process.php (shown once)
$errors = $_SESSION['form_errors'] ?? [];
$old    = $_SESSION['old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['old']);
?>
<div class="page">
<div class="container">
    <div class="form_box">
        <h2>Register</h2>

        <?php if ($errors): ?>
            <ul class="form_errors">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form action="register_process.php" method="post" onsubmit="return validate()">
            <label>UserName</label>
            <input type="text" placeholder="Full Name" name="username" id="name"
                   value="<?= htmlspecialchars($old['username'] ?? '') ?>">
            <span id="name_error" class="field_error"></span>

            <label>E-mail</label>
            <input type="email" placeholder="Email" name="email" id="email" required
                   value="<?= htmlspecialchars($old['email'] ?? '') ?>">
            <span id="email_error" class="field_error"></span>

            <label>Password</label>
            <input type="password" placeholder="Password (8+ characters, letters and numbers)"
                   name="password" id="password" required>
            <span id="password_error" class="field_error"></span>

            <label>Confirm password</label>
            <input type="password" placeholder="Repeat the password"
                   name="confirm_password" id="confirm_password" required>
            <span id="confirm_error" class="field_error"></span>

            <div class="terms_row">
                <input type="checkbox" name="terms" id="terms">
                <label for="terms">I agree to all the terms and conditions</label>
            </div>
            <span id="checkbox_error" class="field_error"></span>

            <button type="submit">Register</button>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>
</div>
</div>

<script src="assets/auth.js"></script>
<?php
include_once __DIR__ . '/../src/views/footer.php';
?>