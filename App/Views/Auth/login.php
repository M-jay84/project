<?php declare(strict_types=1); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle??'Staff sign in') ?></title><link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>"><link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>"></head>
<body class="admin-login"><main class="login-panel"><h1>Staff sign in</h1>
<?php if(!empty($flashError)): ?><p class="notice notice-error"><?= e($flashError) ?></p><?php endif; ?>
<?php if(!empty($error)): ?><p class="notice notice-error"><?= e($error) ?></p><?php endif; ?>
<form method="post" action="<?= e(url('auth/login')) ?>"><?= csrf_field() ?>
<label for="identity">Username or email</label><input id="identity" name="identity" type="text" autocomplete="username" required maxlength="190">
<label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required>
<button type="submit">Sign in</button></form><p><a href="<?= e(url('auth/forgot')) ?>">Forgot your password?</a></p></main></body></html>
