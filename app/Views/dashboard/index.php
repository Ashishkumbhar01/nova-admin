<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0 bg-primary bg-opacity-10 p-3 rounded text-primary fs-3">
                    <i class="bi bi-eye"></i>
                </div>
                <div class="ms-3">
                    <h6 class="text-muted mb-1">Total Views</h6>
                    <h3 class="fw-bold mb-0"><?= number_format($analytics['total_views']) ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0 bg-success bg-opacity-10 p-3 rounded text-success fs-3">
                    <i class="bi bi-people"></i>
                </div>
                <div class="ms-3">
                    <h6 class="text-muted mb-1">Unique Visitors</h6>
                    <h3 class="fw-bold mb-0"><?= number_format($analytics['unique_visitors']) ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0 bg-warning bg-opacity-10 p-3 rounded text-warning fs-3">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="ms-3">
                    <h6 class="text-muted mb-1">Published Posts</h6>
                    <h3 class="fw-bold mb-0"><?= number_format($postCount) ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3">Visitor Traffic Overview</h5>
            <canvas id="trafficChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3">Top Countries</h5>
            <ul class="list-group list-group-flush">
                <?php if (empty($analytics['top_countries'])): ?>
                    <li class="list-group-item text-muted small">No country data available yet.</li>
                <?php else: ?>
                    <?php foreach ($analytics['top_countries'] as $country): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><?= \App\Core\View::e($country['country']) ?></span>
                            <span class="badge bg-primary rounded-pill"><?= number_format($country['views']) ?> views</span>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('trafficChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Today'],
            datasets: [{
                label: 'Page Views',
                data: [12, 19, 3, 5, 2, 3, 9],
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });
});
</script>
