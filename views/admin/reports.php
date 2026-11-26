<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <h2 class="h3 fw-bold text-white mb-0"><i class="fas fa-file-invoice-dollar text-danger me-2"></i><?= __('admin_reports_title') ?></h2>

    <div class="d-flex align-items-center gap-2">
        <a href="index.php?c=admin&a=exportCsv" class="btn btn-sm btn-success">
            <i class="fas fa-file-excel me-1"></i><?= __('admin_reports_export_csv') ?>
        </a>
        <div class="btn-group">
            <a href="index.php?c=admin&a=reports&period=daily" class="btn btn-sm <?= $period === 'daily' ? 'btn-danger' : 'btn-outline-secondary' ?>"><?= __('admin_report_daily') ?></a>
            <a href="index.php?c=admin&a=reports&period=weekly" class="btn btn-sm <?= $period === 'weekly' ? 'btn-danger' : 'btn-outline-secondary' ?>"><?= __('admin_reports_weekly') ?></a>
            <a href="index.php?c=admin&a=reports&period=monthly" class="btn btn-sm <?= $period === 'monthly' ? 'btn-danger' : 'btn-outline-secondary' ?>"><?= __('admin_report_monthly') ?></a>
        </div>
    </div>
</div>

<div class="card-cinema p-4 shadow mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="text-white fw-bold mb-0">
            <i class="fas fa-chart-area text-danger me-2"></i><?= __('admin_reports_chart_title') ?> (<?= ucfirst($period) ?>)
        </h5>
        <span class="badge bg-secondary"><?= __('admin_reports_unit_vnd') ?></span>
    </div>
    <div style="height: 280px;">
        <canvas id="periodRevenueChart"></canvas>
    </div>
</div>

<div class="row g-4 mb-4">

    <div class="col-lg-8">
        <div class="card-cinema p-4 shadow h-100">
            <h5 class="text-white fw-bold mb-3"><i class="fas fa-chart-line text-danger me-2"></i><?= __('admin_reports_table1_title') ?> (<?= ucfirst($period) ?>)</h5>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-muted small">
                            <th><?= __('admin_reports_th_timegroup') ?></th>
                            <th><?= __('admin_reports_th_orders') ?></th>
                            <th><?= __('admin_reports_th_ticket_rev') ?></th>
                            <th><?= __('admin_reports_th_food_rev') ?></th>
                            <th class="text-end"><?= __('admin_reports_th_total_rev') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($periodRevenue)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3"><?= __('admin_reports_empty_period') ?></td></tr>
                        <?php else: ?>
                            <?php foreach ($periodRevenue as $r): ?>
                                <tr>
                                    <td class="font-monospace fw-bold text-light"><?= htmlspecialchars($r['time_group']) ?></td>
                                    <td><span class="badge bg-secondary"><?= $r['booking_count'] ?></span></td>
                                    <td class="small"><?= Helper::formatMoney($r['ticket_revenue']) ?></td>
                                    <td class="small text-warning"><?= Helper::formatMoney($r['food_revenue']) ?></td>
                                    <td class="text-end fw-bold text-danger"><?= Helper::formatMoney($r['revenue']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-cinema p-4 shadow h-100">
            <h5 class="text-white fw-bold mb-3"><i class="fas fa-building text-warning me-2"></i><?= __('admin_reports_table2_title') ?></h5>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($theaterRevenue as $t): ?>
                    <div class="p-3 bg-dark rounded border border-secondary">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <strong class="text-white"><?= htmlspecialchars($t['theater_name']) ?></strong>
                            <span class="badge bg-secondary"><?= htmlspecialchars(Language::translateCity($t['city_name'])) ?></span>
                        </div>
                        <div class="d-flex justify-content-between text-muted small mt-2">
                            <span><?= __('admin_reports_sold_tickets', ['count' => $t['ticket_count']]) ?></span>
                            <strong class="text-danger fs-6"><?= Helper::formatMoney($t['total_revenue']) ?></strong>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="card-cinema p-4 shadow">
    <h5 class="text-white fw-bold mb-3"><i class="fas fa-trophy text-warning me-2"></i><?= __('admin_reports_table3_title') ?></h5>
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="text-muted small">
                    <th><?= __('admin_reports_th_rank') ?></th>
                    <th><?= __('admin_reports_th_movie') ?></th>
                    <th><?= __('admin_reports_th_rating') ?></th>
                    <th><?= __('admin_reports_th_booking_count') ?></th>
                    <th><?= __('admin_reports_th_ticket_count') ?></th>
                    <th class="text-end"><?= __('admin_reports_th_total_rev') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($topMovies as $idx => $m): ?>
                    <tr>
                        <td>
                            <span class="badge <?= $idx === 0 ? 'bg-warning text-dark' : ($idx === 1 ? 'bg-secondary' : 'bg-dark border border-secondary') ?> fs-6">
                                #<?= $idx + 1 ?>
                            </span>
                        </td>
                        <td><strong class="text-white"><?= htmlspecialchars(Language::translateMovieTitle((int)($m['id'] ?? 0), $m['title'])) ?></strong></td>
                        <td class="text-warning small"><i class="fas fa-star me-1"></i><?= $m['average_rating'] ?> / 5.0</td>
                        <td><?= $m['booking_count'] ?></td>
                        <td><strong class="text-info"><?= $m['tickets_sold'] ?></strong></td>
                        <td class="text-end fw-bold text-danger"><?= Helper::formatMoney($m['total_revenue']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    <?php
    $labels = array_reverse(array_column($periodRevenue, 'time_group'));
    $totalRevs = array_reverse(array_map('floatval', array_column($periodRevenue, 'revenue')));
    $ticketRevs = array_reverse(array_map('floatval', array_column($periodRevenue, 'ticket_revenue')));
    $foodRevs = array_reverse(array_map('floatval', array_column($periodRevenue, 'food_revenue')));
    ?>
    const ctx = document.getElementById('periodRevenueChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [
                    {
                        label: '<?= __('admin_reports_th_ticket_rev') ?> (VNĐ)',
                        data: <?= json_encode($ticketRevs) ?>,
                        backgroundColor: 'rgba(229, 9, 20, 0.8)',
                        borderColor: '#e50914',
                        borderWidth: 1,
                        borderRadius: 4
                    },
                    {
                        label: '<?= __('admin_reports_th_food_rev') ?> (VNĐ)',
                        data: <?= json_encode($foodRevs) ?>,
                        backgroundColor: 'rgba(255, 193, 7, 0.8)',
                        borderColor: '#ffc107',
                        borderWidth: 1,
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        stacked: true,
                        ticks: { color: '#9aa0a6' },
                        grid: { display: false }
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        ticks: {
                            color: '#9aa0a6',
                            callback: function(val) {
                                return new Intl.NumberFormat('vi-VN').format(val) + ' đ';
                            }
                        },
                        grid: { color: 'rgba(255, 255, 255, 0.1)' }
                    }
                },
                plugins: {
                    legend: {
                        labels: { color: '#ffffff' }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + new Intl.NumberFormat('vi-VN').format(context.raw) + ' ₫';
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
