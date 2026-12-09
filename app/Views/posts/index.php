<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Posts</h2>
    <a href="/posts/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> New Post</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Title</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($posts)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">No posts found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($posts as $post): ?>
                            <tr>
                                <td class="ps-4 fw-semibold"><?= \App\Core\View::e($post['title']) ?></td>
                                <td><?= \App\Core\View::e($post['author_name'] ?? 'Unknown') ?></td>
                                <td>
                                    <span class="badge bg-<?= $post['status'] === 'published' ? 'success' : 'secondary' ?>">
                                        <?= \App\Core\View::e($post['status']) ?>
                                    </span>
                                </td>
                                <td><?= \App\Core\View::e($post['created_at']) ?></td>
                                <td class="text-end pe-4">
                                    <a href="/posts/edit/<?= $post['id'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                    <a href="/posts/delete/<?= $post['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
