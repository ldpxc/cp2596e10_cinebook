<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <h2 class="h3 fw-bold text-white mb-0"><i class="fas fa-tachometer-alt text-danger me-2"></i><?= __('admin_dashboard_title') ?></h2>
    <div class="btn-toolbar mb-2 mb-md-0 gap-2">
        <a href="index.php?c=admin&a=exportCsv" class="btn btn-sm btn-success">
            <i class="fas fa-file-excel me-1"></i><?= __('admin_export_csv') ?>
        </a>
        <a href="index.php?c=admin&a=reports" class="btn btn-sm btn-outline-danger">
            <i class="fas fa-chart-line me-1"></i><?= __('admin_view_detailed_reports') ?>
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="card-cinema p-3 border-danger">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small d-block"><?= __('admin_total_revenue') ?></span>
                    <h3 class="fw-bold text-danger mb-0"><?= Helper::formatMoney($summary['total_revenue']) ?></h3>
                </div>
                <div class="bg-danger bg-opacity-25 p-3 rounded-circle text-danger fs-4">
                    <i class="fas fa-coins"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-cinema p-3 border-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small d-block"><?= __('admin_total_bookings') ?></span>
                    <h3 class="fw-bold text-warning mb-0"><?= number_format($summary['total_bookings']) ?></h3>
                </div>
                <div class="bg-warning bg-opacity-25 p-3 rounded-circle text-warning fs-4">
                    <i class="fas fa-ticket-alt"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-cinema p-3 border-info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small d-block"><?= __('admin_total_customers') ?></span>
                    <h3 class="fw-bold text-info mb-0"><?= number_format($summary['total_users']) ?></h3>
                </div>
                <div class="bg-info bg-opacity-25 p-3 rounded-circle text-info fs-4">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-cinema p-3 border-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small d-block"><?= __('admin_now_showing_movies') ?></span>
                    <h3 class="fw-bold text-success mb-0"><?= number_format($summary['total_movies']) ?></h3>
                </div>
                <div class="bg-success bg-opacity-25 p-3 rounded-circle text-success fs-4">
                    <i class="fas fa-video"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">

    <div class="col-lg-7">
        <div class="card-cinema p-4 shadow h-100">
            <h5 class="text-white fw-bold mb-3"><i class="fas fa-chart-bar text-danger me-2"></i><?= __('admin_revenue_by_theater') ?></h5>
            <canvas id="theaterRevenueChart" height="220"></canvas>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-cinema p-4 shadow h-100">
            <h5 class="text-white fw-bold mb-3"><i class="fas fa-trophy text-warning me-2"></i><?= __('admin_top_movies') ?></h5>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($topMovies as $idx => $m): ?>
                    <div class="d-flex align-items-center justify-content-between p-2 bg-dark rounded border border-secondary">
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-danger rounded-circle p-2" style="width: 28px; height: 28px;"><?= $idx + 1 ?></span>
                            <div>
                                <h6 class="text-white fw-bold mb-0 text-truncate" style="max-width: 180px;"><?= htmlspecialchars(Language::translateMovieTitle((int)$m['id'], $m['title'])) ?></h6>
                                <span class="text-muted small"><?= __('admin_tickets_sold', ['count' => $m['tickets_sold']]) ?></span>
                            </div>
                        </div>
                        <strong class="text-warning small"><?= Helper::formatMoney($m['total_revenue']) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="card-cinema p-4 shadow">
    <h5 class="text-white fw-bold mb-3"><i class="fas fa-list-alt text-info me-2"></i><?= __('admin_recent_bookings') ?></h5>
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="text-muted small">
                    <th><?= __('admin_col_code') ?></th>
                    <th><?= __('admin_col_customer') ?></th>
                    <th><?= __('admin_col_movie') ?></th>
                    <th><?= __('admin_col_theater') ?></th>
                    <th><?= __('admin_col_showtime') ?></th>
                    <th><?= __('admin_col_total') ?></th>
                    <th><?= __('admin_col_status') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentBookings as $b): ?>
                    <tr>
                        <td class="font-monospace text-warning fw-bold"><?= htmlspecialchars($b['booking_code']) ?></td>
                        <td><?= htmlspecialchars($b['user_name']) ?></td>
                        <td><?= htmlspecialchars(Language::translateMovieTitle((int)($b['movie_id'] ?? 0), $b['movie_title'])) ?></td>
                        <td><?= htmlspecialchars($b['theater_name']) ?></td>
                        <td class="small"><?= Helper::formatTime($b['start_time']) ?> (<?= Helper::formatDate($b['show_date']) ?>)</td>
                        <td class="fw-bold text-danger"><?= Helper::formatMoney($b['total_amount']) ?></td>
                        <td><span class="badge bg-success"><?= __('admin_status_confirmed') ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const theaterLabels = <?= json_encode(array_column($theaterRevenue, 'theater_name')) ?>;
    const theaterData = <?= json_encode(array_column($theaterRevenue, 'total_revenue')) ?>;

    const ctx = document.getElementById('theaterRevenueChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: theaterLabels,
                datasets: [{
                    label: '<?= __('stat_revenue') ?> (VNĐ)',
                    data: theaterData,
                    backgroundColor: 'rgba(229, 9, 20, 0.7)',
                    borderColor: '#e50914',
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { color: '#9aa0a6' },
                        grid: { color: 'rgba(255, 255, 255, 0.1)' }
                    },
                    x: {
                        ticks: { color: '#9aa0a6' },
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { labels: { color: '#fff' } }
                }
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
