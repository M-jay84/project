<?php declare(strict_types=1); ?>
<section class="admin-page"><div class="page-heading"><div><h1><?= $editing?'Edit content':'Create content' ?></h1><p>Save as a draft, then submit it for review when ready.</p></div><div><?php if($editing): ?><a href="<?= e(url('content/preview/'.$content['id'])) ?>">Preview</a> · <a href="<?= e(url('content/history/'.$content['id'])) ?>">Revision history</a> · <?php endif; ?><a href="<?= e(url('content')) ?>">Back to content</a> · <a href="<?= e(url('taxonomy')) ?>">Manage topics/categories</a></div></div>
<?php if(!empty($flashError)): ?><p class="notice notice-error"><?= e($flashError) ?></p><?php endif; ?>
<form method="post" action="<?= e(url('content/save')) ?>" class="admin-card content-form"><?= csrf_field() ?>
<?php if($editing): ?><input type="hidden" name="id" value="<?= e($content['id']) ?>"><?php endif; ?>
<div class="admin-form-grid">
<label>Website section<select name="section"><option value="adult" <?= $content['section']==='adult'?'selected':'' ?>>Adult</option><option value="kids" <?= $content['section']==='kids'?'selected':'' ?>>Children's</option></select></label>
<label>Content type<select name="content_type"><?php foreach(['article','ancient_text','biography','mythology','philosophy','book','documentary','video','podcast','story','activity','puzzle','download'] as $type): ?><option value="<?= e($type) ?>" <?= $content['content_type']===$type?'selected':'' ?>><?= e(ucfirst(str_replace('_',' ',$type))) ?></option><?php endforeach; ?></select></label>
<label class="field-wide">Title<input name="title" value="<?= e($content['title']) ?>" required maxlength="255"></label>
<label class="field-wide">URL slug<input name="slug" value="<?= e($content['slug']) ?>" maxlength="220" placeholder="Generated from title if blank"></label>
<label class="field-wide">Summary<textarea name="summary" rows="3" maxlength="5000"><?= e($content['summary']) ?></textarea></label>
<label class="field-wide">Body<textarea name="body" rows="18"><?= e($content['body']) ?></textarea></label>
<label>SEO title<input name="seo_title" value="<?= e($content['seo_title']??'') ?>" maxlength="255"></label>
<label>SEO description<textarea name="seo_description" rows="3" maxlength="320"><?= e($content['seo_description']??'') ?></textarea></label>
<label class="field-wide">Canonical URL<input name="canonical_url" type="url" value="<?= e($content['canonical_url']??'') ?>" maxlength="500"></label>
<label>Featured image<select name="featured_media_id"><option value="">None</option><?php foreach($media as $file): ?><option value="<?= e($file['id']) ?>" <?= (string)($content['featured_media_id']??'')===(string)$file['id']?'selected':'' ?>><?= e($file['original_name']) ?></option><?php endforeach; ?></select></label>
</div>
<div class="form-columns">
<fieldset><legend>Topics</legend><?php foreach($topics as $topic): ?><label class="check-label"><input type="checkbox" name="topic_ids[]" value="<?= e($topic['id']) ?>" <?= in_array((int)$topic['id'],$selectedTopics,true)?'checked':'' ?>> <?= e($topic['name']) ?></label><?php endforeach; ?><?php if($topics===[]): ?><p class="muted">No topics have been added yet.</p><?php endif; ?></fieldset>
<fieldset><legend>Categories</legend><?php foreach($categories as $category): ?><label class="check-label"><input type="checkbox" name="category_ids[]" value="<?= e($category['id']) ?>" <?= in_array((int)$category['id'],$selectedCategories,true)?'checked':'' ?>> <?= e($category['name']) ?> <small>(<?= e($category['section']) ?>)</small></label><?php endforeach; ?><?php if($categories===[]): ?><p class="muted">No categories have been added yet.</p><?php endif; ?></fieldset></div>
<label>Tags (comma separated)<input name="tag_names" value="<?= e($content['tag_names']??'') ?>" placeholder="history, philosophy, mythology"></label>
<label>Sources (one per line: Title | URL)<textarea name="sources" rows="4"><?= e($content['sources']??'') ?></textarea></label>
<fieldset><legend>Rights and licence</legend><div class="admin-form-grid">
<label>Rights status<select name="rights_status"><?php foreach(['unknown','original','public_domain','licensed','permission_pending'] as $right): ?><option value="<?= e($right) ?>" <?= ($content['rights_status']??'unknown')===$right?'selected':'' ?>><?= e(ucwords(str_replace('_',' ',$right))) ?></option><?php endforeach; ?></select></label>
<label>Licence name<input name="licence_name" value="<?= e($content['licence_name']??'') ?>"></label>
<label>Rights holder<input name="rights_holder" value="<?= e($content['rights_holder']??'') ?>"></label>
<label>Attribution<textarea name="attribution" rows="2"><?= e($content['attribution']??'') ?></textarea></label>
</div></fieldset>
<div class="form-actions"><button type="submit">Save draft</button><a class="button-secondary-link" href="<?= e(url('content')) ?>">Cancel</a></div></form></section>
