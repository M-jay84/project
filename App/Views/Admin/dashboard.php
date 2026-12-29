<?php declare(strict_types=1); ?>
<section class="admin-page"><div class="page-heading"><div><h1>Dashboard</h1><p>Publishing platform overview.</p></div></div>
<?php if(!empty($flashSuccess)): ?><p class="notice notice-success"><?= e($flashSuccess) ?></p><?php endif; ?>
<?php if(!empty($flashError)): ?><p class="notice notice-error"><?= e($flashError) ?></p><?php endif; ?>
<div class="stat-grid">
<div class="stat-card"><span>Drafts</span><strong><?= e($counts['draft']) ?></strong></div>
<div class="stat-card"><span>Awaiting review</span><strong><?= e($counts['in_review']) ?></strong></div>
<div class="stat-card"><span>Published</span><strong><?= e($counts['published']) ?></strong></div>
<div class="stat-card"><span>Active staff</span><strong><?= e($counts['staff']) ?></strong></div></div>
<section class="admin-card"><h2>Recently updated content</h2>
<?php if($recent===[]): ?><p>No content has been created yet.</p><?php else: ?><div class="table-wrap"><table><thead><tr><th>Title</th><th>Section</th><th>Status</th><th>Updated</th></tr></thead><tbody>
<?php foreach($recent as $item): ?><tr><td><a href="<?= e(url('content/edit/'.$item['id'])) ?>"><?= e($item['title']) ?></a></td><td><?= e(ucfirst($item['section'])) ?></td><td><span class="status status-<?= e($item['status']) ?>"><?= e(str_replace('_',' ',$item['status'])) ?></span></td><td><?= e($item['updated_at']) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section></section>
