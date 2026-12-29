<?php declare(strict_types=1); ?>
<section class="admin-page"><div class="page-heading"><div><h1>Content library</h1><p>Manage articles, texts, stories and other publishing records.</p></div>
<?php if($canCreate): ?><a class="button-link" href="<?= e(url('content/create')) ?>">Create content</a><?php endif; ?></div>
<?php if(!empty($flashSuccess)): ?><p class="notice notice-success"><?= e($flashSuccess) ?></p><?php endif; ?>
<?php if(!empty($flashError)): ?><p class="notice notice-error"><?= e($flashError) ?></p><?php endif; ?>
<form method="get" action="<?= e(url('content')) ?>" class="filter-bar"><input name="q" value="<?= e($search) ?>" placeholder="Search title or summary">
<select name="section"><option value="">All sections</option><option value="adult" <?= $section==='adult'?'selected':'' ?>>Adult</option><option value="kids" <?= $section==='kids'?'selected':'' ?>>Kids</option></select>
<select name="status"><option value="">All statuses</option><?php foreach(['draft','in_review','approved','scheduled','published','archived'] as $option): ?><option value="<?= e($option) ?>" <?= $status===$option?'selected':'' ?>><?= e(ucfirst(str_replace('_',' ',$option))) ?></option><?php endforeach; ?></select><button type="submit">Filter</button></form>
<section class="admin-card"><div class="table-wrap"><table><thead><tr><th>Title</th><th>Section</th><th>Type</th><th>Status</th><th>Author</th><th>Updated</th><th>Actions</th></tr></thead><tbody>
<?php foreach($items as $item): ?><tr><td><?= e($item['title']) ?></td><td><?= e($item['section']) ?></td><td><?= e(str_replace('_',' ',$item['content_type'])) ?></td><td><span class="status status-<?= e($item['status']) ?>"><?= e(str_replace('_',' ',$item['status'])) ?></span></td><td><?= e($item['author_name']??'—') ?></td><td><?= e($item['updated_at']) ?></td><td class="action-cell">
<a href="<?= e(url('content/preview/'.$item['id'])) ?>">Preview</a>
<?php if(\App\Libs\Auth::can('content.view')): ?><a href="<?= e(url('content/history/'.$item['id'])) ?>">History</a><?php endif; ?>
<?php if(\App\Libs\Auth::can('content.edit')): ?><a href="<?= e(url('content/edit/'.$item['id'])) ?>">Edit</a><?php endif; ?>
<?php if($canCreate): ?><form method="post" action="<?= e(url('content/duplicate/'.$item['id'])) ?>"><?= csrf_field() ?><button type="submit" class="text-action">Duplicate</button></form><?php endif; ?>
<?php
$actions=[];
if($canReview&&$item['status']==='in_review')$actions[]=['approve','Approve'];
if($canPublish&&$item['status']==='approved')$actions[]=['publish','Publish'];
if(in_array($item['status'],['draft','in_review'],true)&&\App\Libs\Auth::can('content.edit'))$actions[]=['submit','Submit'];
if($canArchive&&$item['status']!=='archived')$actions[]=['archive','Archive'];
if($canArchive&&$item['status']==='archived')$actions[]=['restore','Restore'];
?>
<?php foreach($actions as [$action,$label]): ?><form method="post" action="<?= e(url('content/action/'.$item['id'].'/'.$action)) ?>"><?= csrf_field() ?><button type="submit" class="text-action"><?= e($label) ?></button></form><?php endforeach; ?>
<?php if($canPublish&&$item['status']==='approved'): ?><form method="post" action="<?= e(url('content/action/'.$item['id'].'/schedule')) ?>"><?= csrf_field() ?><input type="datetime-local" name="scheduled_at" required aria-label="Schedule publication time"><button type="submit" class="text-action">Schedule</button></form><?php endif; ?>
</td></tr><?php endforeach; ?>
<?php if($items===[]): ?><tr><td colspan="7">No matching content found.</td></tr><?php endif; ?>
</tbody></table></div></section></section>
