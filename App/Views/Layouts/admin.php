<?php
declare(strict_types=1);
use App\Libs\Auth;
$pageTitle=$pageTitle??'Administration';$user=Auth::user();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($pageTitle) ?> | Admin</title><link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>"><link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>"></head>
<body class="admin-site"><header class="admin-header"><a href="<?= e(url('admin')) ?>" class="admin-brand">Administration</a><nav>
<a href="<?= e(url('admin')) ?>">Dashboard</a>
<?php if(Auth::can('content.view')): ?><a href="<?= e(url('content')) ?>">Content</a><?php endif; ?>
<?php if(Auth::can('media.manage')): ?><a href="<?= e(url('media')) ?>">Media</a><?php endif; ?>
<?php if(Auth::can('taxonomy.manage')): ?><a href="<?= e(url('taxonomy')) ?>">Topics &amp; categories</a><?php endif; ?>
<?php if(Auth::can('users.manage')): ?><a href="<?= e(url('admin/users')) ?>">Staff</a><?php endif; ?>
<?php if(Auth::can('audit.view')): ?><a href="<?= e(url('admin/audit')) ?>">Audit log</a><?php endif; ?>
</nav><div class="admin-account"><span><?= e($user['display_name']??'') ?></span><form method="post" action="<?= e(url('auth/logout')) ?>"><?= csrf_field() ?><button type="submit" class="link-button">Sign out</button></form></div></header><main class="admin-main"><?= $content ?></main></body></html>
