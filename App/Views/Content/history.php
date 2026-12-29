<?php declare(strict_types=1); ?>
<section class="admin-page"><div class="page-heading"><div><h1>Revision history</h1><p><?= e($content['title']) ?></p></div><a href="<?= e(url('content/edit/'.$content['id'])) ?>">Back to editor</a></div>
<section class="admin-card"><div class="table-wrap"><table><thead><tr><th>Date</th><th>Editor</th><th>Note</th><th>Title at revision</th><th>Summary</th></tr></thead><tbody>
<?php foreach($revisions as $revision): ?><tr><td><?= e($revision['created_at']) ?></td><td><?= e($revision['display_name']??'System') ?></td><td><?= e($revision['revision_note']??'') ?></td><td><?= e($revision['title']) ?></td><td><?= e($revision['summary']??'') ?></td></tr><?php endforeach; ?>
<?php if($revisions===[]): ?><tr><td colspan="5">No revisions recorded.</td></tr><?php endif; ?>
</tbody></table></div></section></section>
