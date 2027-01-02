<?php
// The welcome email (HTML). Variable: $shopUrl
$shop = htmlspecialchars(site_name());
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Welcome to <?= $shop ?></title>
<style>
    @media only screen and (max-width: 620px) {
        .wrap   { width: 100% !important; }
        .pad    { padding: 20px !important; }
        .button { display: block !important; }
    }
</style>
</head>
<body style="margin:0;padding:0;background:#f2f2f2;font-family:Arial,Helvetica,sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f2f2f2;">
  <tr><td align="center" style="padding:20px 10px;">

    <table role="presentation" class="wrap" width="600" cellpadding="0" cellspacing="0" style="width:600px;max-width:100%;background:#ffffff;">
      <tr>
        <td style="background:#710404;color:#ffffff;padding:24px;text-align:center;font-size:24px;font-weight:bold;">
          <?= $shop ?>
        </td>
      </tr>
      <tr>
        <td class="pad" style="padding:32px;color:#333333;font-size:16px;line-height:1.5;">
          <h1 style="margin:0 0 16px;font-size:22px;color:#222222;">Welcome, and thank you for subscribing!</h1>
          <p style="margin:0 0 16px;">You are now on our list. We will send you news about new arrivals, seasonal sales and special offers.</p>
          <p style="margin:0 0 24px;">Have a look at what is in the shop right now:</p>
          <a class="button" href="<?= htmlspecialchars($shopUrl) ?>"
             style="background:#710404;color:#ffffff;text-decoration:none;padding:12px 28px;display:inline-block;text-align:center;">
            Browse the shop
          </a>
        </td>
      </tr>
      <tr>
        <td class="pad" style="padding:16px 32px;background:#fafafa;color:#888888;font-size:12px;text-align:center;">
          You received this email because you signed up for the <?= $shop ?> newsletter.
        </td>
      </tr>
    </table>

  </td></tr>
</table>
</body>
</html>