<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><?= $post ? 'Edit Post' : 'Create Post' ?></h2>
    <a href="/posts" class="btn btn-outline-secondary">Back to Posts</a>
</div>

<form method="POST" action="<?= $post ? '/posts/update/' . $post['id'] : '/posts/store' ?>">
    <?= \App\Core\Security::csrfField() ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Title</label>
                    <input type="text" name="title" class="form-control" required value="<?= \App\Core\View::e($post['title'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Slug</label>
                    <input type="text" name="slug" class="form-control" required value="<?= \App\Core\View::e($post['slug'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Excerpt</label>
                    <textarea name="excerpt" class="form-control" rows="3"><?= \App\Core\View::e($post['excerpt'] ?? '') ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Content (HTML supported)</label>
                    <textarea name="content" class="form-control" rows="8"><?= \App\Core\View::e($post['content'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3">SEO Metadata</h5>
                <div class="mb-3">
                    <label class="form-label small fw-bold">SEO Title</label>
                    <input type="text" name="seo[seo_title]" class="form-control" value="<?= \App\Core\View::e($seo['seo_title'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Meta Description</label>
                    <textarea name="seo[meta_description]" class="form-control" rows="2"><?= \App\Core\View::e($seo['meta_description'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-3">Publishing</h5>
                <div class="mb-3">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select">
                        <option value="draft" <?= ($post['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= ($post['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Save Post</button>
            </div>
        </div>
    </div>
</form>
