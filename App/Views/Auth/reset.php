<?php declare(strict_types=1); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Choose a new password</title><link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>"></head>
<body class="admin-login"><main class="login-panel"><h1>Choose a new password</h1>
<?php if(!empty($message)): ?><p class="notice <?= $success?'notice-success':'notice-error' ?>"><?= e($message) ?></p><?php endif; ?>
<?php if(!$success): ?><form method="post" action="<?= e(url('auth/reset/'.rawurlencode($token))) ?>"><?= csrf_field() ?>
<label>New password<input name="password" type="password" minlength="12" autocomplete="new-password" required></label>
<label>Confirm password<input name="password_confirm" type="password" minlength="12" autocomplete="new-password" required></label>
<button type="submit">Update password</button></form><?php endif; ?>
<p><a href="<?= e(url('auth/login')) ?>">Back to sign in</a></p></main></body></html>
