<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Pages</h2>
    <a href="/pages/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> New Page</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Title</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pages)): ?>
                        <tr><td colspan="4" class="text-center py-4 text-muted">No pages found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($pages as $p): ?>
                            <tr>
                                <td class="ps-4 fw-semibold"><?= \App\Core\View::e($p['title']) ?></td>
                                <td>/<?= \App\Core\View::e($p['slug']) ?></td>
                                <td><span class="badge bg-secondary"><?= \App\Core\View::e($p['status']) ?></span></td>
                                <td class="text-end pe-4">
                                    <a href="/pages/edit/<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                    <a href="/pages/delete/<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
