<?php declare(strict_types=1); ?>
<section class="admin-page"><div class="page-heading"><div><h1>Media library</h1><p>Images are stored outside the public web directory.</p></div></div>
<?php if(!empty($flashSuccess)): ?><p class="notice notice-success"><?= e($flashSuccess) ?></p><?php endif; ?>
<?php if(!empty($flashError)): ?><p class="notice notice-error"><?= e($flashError) ?></p><?php endif; ?>
<section class="admin-card"><h2>Upload image</h2><form method="post" action="<?= e(url('media/upload')) ?>" enctype="multipart/form-data" class="admin-form-grid"><?= csrf_field() ?>
<label>Image<input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" required></label>
<label>Website section<select name="section"><option value="adult">Adult</option><option value="kids">Children's</option></select></label>
<label>Alternative text<input name="alt_text" maxlength="500" placeholder="Describe the image for accessibility"></label>
<div class="form-actions"><button type="submit">Upload image</button></div></form><p class="muted">JPG, PNG, WebP and GIF. Maximum 5 MB. SVG files are not accepted.</p></section>
<section class="admin-card"><h2>Recent uploads</h2><div class="table-wrap"><table><thead><tr><th>File</th><th>Section</th><th>Type</th><th>Size</th><th>Alt text</th><th>Uploaded</th></tr></thead><tbody>
<?php foreach($media as $file): ?><tr><td><?= e($file['original_name']) ?></td><td><?= e($file['section']) ?></td><td><?= e($file['mime_type']) ?></td><td><?= e(number_format((int)$file['file_size']/1024,1)) ?> KB</td><td><?= e($file['alt_text']??'—') ?></td><td><?= e($file['created_at']) ?></td></tr><?php endforeach; ?>
<?php if($media===[]): ?><tr><td colspan="6">No media uploaded yet.</td></tr><?php endif; ?>
</tbody></table></div></section></section>
