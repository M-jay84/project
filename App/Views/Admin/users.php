<?php declare(strict_types=1); ?>
<section class="admin-page"><div class="page-heading"><div><h1>Staff accounts</h1><p>Manage staff access and assign the least-privilege role required.</p></div></div>
<?php if(!empty($flashSuccess)): ?><p class="notice notice-success"><?= e($flashSuccess) ?></p><?php endif; ?>
<?php if(!empty($flashError)): ?><p class="notice notice-error"><?= e($flashError) ?></p><?php endif; ?>
<section class="admin-card"><h2>Create staff account</h2><form method="post" action="<?= e(url('admin/createUser')) ?>" class="admin-form-grid">
<?= csrf_field() ?>
<label>Username<input name="username" required minlength="3" maxlength="80" autocomplete="off"></label>
<label>Email<input name="email" type="email" required maxlength="190"></label>
<label>Display name<input name="display_name" required maxlength="120"></label>
<label>Temporary password<input name="password" type="password" required minlength="12" autocomplete="new-password"></label>
<label>Role<select name="role_id" required><option value="">Choose role</option><?php foreach($roles as $role): ?><option value="<?= e($role['id']) ?>"><?= e($role['name']) ?></option><?php endforeach; ?></select></label>
<div class="form-actions"><button type="submit">Create account</button></div></form></section>
<section class="admin-card"><h2>Existing staff</h2><div class="table-wrap"><table><thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Role(s)</th><th>Status</th><th>Last sign in</th><th></th></tr></thead><tbody>
<?php foreach($users as $staff): ?><tr><td><?= e($staff['display_name']) ?></td><td><?= e($staff['username']) ?></td><td><?= e($staff['email']) ?></td><td><?= e($staff['roles']??'No role') ?></td><td><?= e($staff['status']) ?></td><td><?= e($staff['last_login_at']??'—') ?></td><td><form method="post" action="<?= e(url('admin/toggleUser/'.$staff['id'])) ?>"><?= csrf_field() ?><button class="button-secondary" type="submit"><?= $staff['status']==='active'?'Disable':'Enable' ?></button></form></td></tr><?php endforeach; ?>
</tbody></table></div></section></section>
