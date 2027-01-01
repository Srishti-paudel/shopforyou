<?php
// public/login.php: the login form (Lab 4)
include_once __DIR__ . '/../src/views/Navbar.php';
?>
<div class="page">
<?php include __DIR__ . '/../src/views/flash.php'; ?>

<div class="container">
    <h2>Login</h2>

    <form action="login_process.php" method="post">
        <label>E-mail</label>
        <input type="email" name="email" placeholder="Email" required>
        <label>Password</label>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="Register.php">Register</a></p>
    <p class="note">Name: Srishti Paudel | Lab No. 4 | Roll No. 05</p>
</div>
</div>
<?php
include_once __DIR__ . '/../src/views/footer.php';
?>