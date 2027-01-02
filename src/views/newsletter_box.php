<?php
// The sign-up box (included in the footer)
$base = $base ?? '';
$msg  = $_SESSION['newsletter_msg'] ?? null;          // [type, text] left by subscribe.php, shown once
unset($_SESSION['newsletter_msg']);
$here = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
?>
<div class="newsletter" id="newsletter">
    <h3>Subscribe to our newsletter</h3>
    <?php if ($msg): ?>
        <p class="newsletter_msg newsletter_<?= $msg[0] === 'ok' ? 'ok' : 'err' ?>"><?= htmlspecialchars($msg[1]) ?></p>
    <?php endif; ?>
    <form method="post" action="<?= $base ?>subscribe.php">
        <input type="email" name="email" placeholder="Your email" required>
        <input type="hidden" name="back" value="<?= htmlspecialchars($here) ?>">
        <button type="submit">Subscribe</button>
    </form>
</div>