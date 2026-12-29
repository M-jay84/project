<?php declare(strict_types=1); ?>
<section class="admin-page"><div class="page-heading"><div><h1>Topics and categories</h1><p>Organise content for browsing and filtering.</p></div></div>
<?php if(!empty($flashSuccess)): ?><p class="notice notice-success"><?= e($flashSuccess) ?></p><?php endif; ?>
<?php if(!empty($flashError)): ?><p class="notice notice-error"><?= e($flashError) ?></p><?php endif; ?>
<div class="form-columns"><section class="admin-card"><h2>Add topic</h2><form method="post" action="<?= e(url('taxonomy/save')) ?>" class="admin-form-grid"><?= csrf_field() ?><input type="hidden" name="type" value="topic">
<label>Name<input name="name" maxlength="160" required></label><label>Slug (optional)<input name="slug" maxlength="180"></label><label class="field-wide">Description<textarea name="description" rows="3"></textarea></label><div class="form-actions"><button type="submit">Add topic</button></div></form>
<h3>Topics</h3><ul><?php foreach($topics as $topic): ?><li><?= e($topic['name']) ?> <small><?= e($topic['slug']) ?></small></li><?php endforeach; ?></ul></section>
<section class="admin-card"><h2>Add category</h2><form method="post" action="<?= e(url('taxonomy/save')) ?>" class="admin-form-grid"><?= csrf_field() ?><input type="hidden" name="type" value="category">
<label>Name<input name="name" maxlength="160" required></label><label>Section<select name="section"><option value="adult">Adult</option><option value="kids">Kids</option></select></label><label class="field-wide">Slug (optional)<input name="slug" maxlength="180"></label><label class="field-wide">Description<textarea name="description" rows="3"></textarea></label><div class="form-actions"><button type="submit">Add category</button></div></form>
<h3>Categories</h3><ul><?php foreach($categories as $category): ?><li><?= e($category['name']) ?> <small><?= e($category['section']) ?> · <?= e($category['slug']) ?></small></li><?php endforeach; ?></ul></section></div></section>
