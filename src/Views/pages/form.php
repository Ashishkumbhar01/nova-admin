<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><?= $page ? 'Edit Page' : 'Create Page' ?></h2>
    <a href="/pages" class="btn btn-outline-secondary">Back to Pages</a>
</div>

<form method="POST" action="<?= $page ? '/pages/update/' . $page['id'] : '/pages/store' ?>">
    <?= \App\Core\Security::csrfField() ?>
    <div class="card border-0 shadow-sm p-4 mb-4">
        <div class="mb-3">
            <label class="form-label fw-bold">Title</label>
            <input type="text" name="title" class="form-control" required value="<?= \App\Core\View::e($page['title'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Slug</label>
            <input type="text" name="slug" class="form-control" required value="<?= \App\Core\View::e($page['slug'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Content (HTML supported)</label>
            <textarea name="content" class="form-control" rows="8"><?= \App\Core\View::e($page['content'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Status</label>
            <select name="status" class="form-select">
                <option value="draft" <?= ($page['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="published" <?= ($page['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary fw-bold py-2">Save Page</button>
    </div>
</form>
