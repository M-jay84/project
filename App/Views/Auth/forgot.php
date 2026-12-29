<?php declare(strict_types=1); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Password reset</title><link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>"></head>
<body class="admin-login"><main class="login-panel"><h1>Reset password</h1>
<?php if(!empty($flashError)): ?><p class="notice notice-error"><?= e($flashError) ?></p><?php endif; ?>
<?php if(!empty($message)): ?><p class="notice notice-success"><?= e($message) ?></p><?php endif; ?>
<form method="post" action="<?= e(url('auth/forgot')) ?>"><?= csrf_field() ?><label>Email address<input name="email" type="email" maxlength="190" required></label><button type="submit">Send reset link</button></form>
<p><a href="<?= e(url('auth/login')) ?>">Back to sign in</a></p></main></body></html>
