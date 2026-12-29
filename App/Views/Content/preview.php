<?php declare(strict_types=1); ?>
<article class="admin-card"><div class="page-heading"><div><p><?= e(strtoupper($content['section'])) ?> · <?= e(str_replace('_',' ',$content['content_type'])) ?></p><h1><?= e($content['title']) ?></h1></div><a href="<?= e(url('content/edit/'.$content['id'])) ?>">Edit draft</a></div>
<?php if($content['summary']): ?><p class="lead"><?= e($content['summary']) ?></p><?php endif; ?>
<div class="content-preview"><?= nl2br(e($content['body']??'')) ?></div>
<p class="muted">This is an escaped admin preview. Formatting and the final public page layout may differ.</p></article>
