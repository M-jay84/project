<?php declare(strict_types=1); ?>
<section class="admin-page"><div class="page-heading"><div><h1>Audit log</h1><p>Recent sign-ins and administrative actions.</p></div></div>
<section class="admin-card"><div class="table-wrap"><table><thead><tr><th>Date (UTC)</th><th>Staff member</th><th>Action</th><th>Record</th><th>Details</th></tr></thead><tbody>
<?php foreach($logs as $log): ?><tr><td><?= e($log['created_at']) ?></td><td><?= e($log['display_name']??'System') ?> <small><?= e($log['username']??'') ?></small></td><td><?= e($log['action']) ?></td><td><?= e(($log['entity_type']??'').' '.($log['entity_id']??'')) ?></td><td><?= e($log['details']??'') ?></td></tr><?php endforeach; ?>
<?php if($logs===[]): ?><tr><td colspan="5">No audit records yet.</td></tr><?php endif; ?>
</tbody></table></div></section></section>
