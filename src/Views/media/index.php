<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Media Library</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal"><i class="bi bi-upload me-1"></i> Upload File</button>
</div>

<div class="row g-4">
    <?php if (empty($mediaList)): ?>
        <div class="col-12"><div class="card border-0 shadow-sm p-5 text-center text-muted">No media files uploaded yet.</div></div>
    <?php else: ?>
        <?php foreach ($mediaList as $m): ?>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="p-3 bg-light text-center" style="height: 140px; display: flex; align-items: center; justify-content: center;">
                        <?php if (str_starts_with($m['mime_type'], 'image/')): ?>
                            <img src="/<?= \App\Core\View::e($m['path']) ?>" alt="" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                        <?php else: ?>
                            <i class="bi bi-file-earmark-text fs-1 text-muted"></i>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title text-truncate" title="<?= \App\Core\View::e($m['name']) ?>"><?= \App\Core\View::e($m['name']) ?></h6>
                        <p class="card-text small text-muted mb-2"><?= number_format($m['size'] / 1024, 1) ?> KB</p>
                        <a href="/media/delete/<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Delete this file?')"><i class="bi bi-trash me-1"></i> Delete</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/media/upload" enctype="multipart/form-data">
                <?= \App\Core\Security::csrfField() ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Upload Media</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Select File</label>
                        <input type="file" name="file" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Alt Text</label>
                        <input type="text" name="alt_text" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>
