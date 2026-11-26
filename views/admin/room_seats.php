<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<?php

$typeColors = [1 => 'warning', 2 => 'primary', 3 => 'danger'];
$typeNames  = [1 => 'Gold', 2 => 'Platinum VIP', 3 => 'Sweetbox'];
$statusColors = ['active' => 'success', 'maintenance' => 'warning', 'broken' => 'danger'];
$statusIcons  = ['active' => 'fa-check-circle', 'maintenance' => 'fa-tools', 'broken' => 'fa-times-circle'];
$statusLabels = [
    'active' => __('admin_seats_active'),
    'maintenance' => __('admin_seats_maintenance'),
    'broken' => __('admin_seats_broken')
];
?>

<div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="index.php?c=admin&a=theaters" class="text-danger"><?= __('admin_seats_back_theaters') ?></a></li>
                <li class="breadcrumb-item text-muted"><?= htmlspecialchars($room['theater_name']) ?></li>
                <li class="breadcrumb-item active text-white"><?= htmlspecialchars($room['name']) ?></li>
            </ol>
        </nav>
        <h2 class="h3 fw-bold text-white mb-0">
            <i class="fas fa-couch text-warning me-2"></i><?= __('admin_seats_manage_title') ?> <span class="text-warning"><?= htmlspecialchars($room['name']) ?></span>
        </h2>
        <span class="text-muted small"><i class="fas fa-building me-1"></i><?= htmlspecialchars($room['theater_name']) ?> &nbsp;|&nbsp; <span class="badge bg-primary"><?= htmlspecialchars($room['screen_type']) ?></span></span>
    </div>
    <a href="index.php?c=admin&a=theaters" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i><?= __('btn_back') ?>
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-cinema p-3 text-center shadow border border-secondary">
            <div class="fs-2 fw-bold text-white"><?= $totalSeats ?></div>
            <div class="text-muted small"><?= __('admin_seats_total') ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-cinema p-3 text-center shadow border border-success">
            <div class="fs-2 fw-bold text-success"><?= $activeSeats ?></div>
            <div class="text-muted small"><?= __('admin_seats_active') ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-cinema p-3 text-center shadow border border-warning">
            <div class="fs-2 fw-bold text-warning"><?= $maintenanceSeats ?></div>
            <div class="text-muted small"><?= __('admin_seats_maintenance') ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-cinema p-3 text-center shadow border border-danger">
            <div class="fs-2 fw-bold text-danger"><?= $brokenSeats ?></div>
            <div class="text-muted small"><?= __('admin_seats_broken') ?></div>
        </div>
    </div>
</div>

<div class="card-cinema p-3 mb-4 shadow">
    <div class="d-flex flex-wrap gap-3 align-items-center">
        <span class="text-muted small fw-bold"><i class="fas fa-palette me-1"></i><?= __('admin_seats_legend') ?></span>
        <span class="badge bg-warning text-dark"><i class="fas fa-couch me-1"></i>Gold</span>
        <span class="badge bg-primary"><i class="fas fa-couch me-1"></i>Platinum VIP</span>
        <span class="badge bg-danger"><i class="fas fa-couch me-1"></i>Sweetbox</span>
        <span class="vr text-secondary"></span>
        <span class="badge" style="background:#1a7a3a;"><i class="fas fa-check-circle me-1"></i><?= __('admin_seats_active') ?></span>
        <span class="badge" style="background:#7a5c1a;"><i class="fas fa-tools me-1"></i><?= __('admin_seats_maintenance') ?></span>
        <span class="badge" style="background:#7a1a1a;"><i class="fas fa-times-circle me-1"></i><?= __('admin_seats_broken') ?></span>
    </div>
</div>

<div class="row g-4">

    <div class="col-lg-8">
        <?php if (empty($seatsByRow)): ?>
            <div class="card-cinema p-5 text-center shadow border border-secondary">
                <i class="fas fa-chair fa-4x text-muted mb-3"></i>
                <h5 class="text-white"><?= __('admin_seats_empty_title') ?></h5>
                <p class="text-muted"><?= __('admin_seats_empty_desc') ?></p>
            </div>
        <?php else: ?>

            <div class="text-center mb-3">
                <div class="bg-secondary text-dark rounded-3 py-2 px-5 d-inline-block small fw-bold" style="background: linear-gradient(to bottom, #666, #333) !important; color: #fff !important; letter-spacing: 3px; font-size: 11px; min-width: 320px;">
                    ▬▬▬▬▬ <?= __('admin_seats_screen') ?> ▬▬▬▬▬
                </div>
                <div class="mt-1 text-muted" style="font-size: 10px;">↑ <?= __('admin_seats_screen_front') ?> ↑</div>
            </div>

            <?php foreach ($seatsByRow as $rowName => $rowSeats): ?>
                <div class="card-cinema border border-secondary p-3 mb-2 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-dark border border-secondary text-white fw-bold fs-6 me-2" style="min-width: 32px;"><?= htmlspecialchars($rowName) ?></span>
                        <div class="d-flex flex-wrap gap-1 flex-grow-1">
                            <?php foreach ($rowSeats as $seat): ?>
                                <?php
                                $status = $seat['status'] ?? 'active';
                                $typeId = (int)($seat['seat_type_id'] ?? 1);
                                $typeColor = $typeColors[$typeId] ?? 'secondary';
                                $statusBg = match($status) {
                                    'active' => "bg-{$typeColor}",
                                    'maintenance' => 'bg-warning bg-opacity-25 border border-warning',
                                    'broken' => 'bg-danger bg-opacity-25 border border-danger',
                                    default => 'bg-secondary'
                                };
                                $textColor = ($status === 'active') ? 'text-dark' : 'text-white';
                                ?>
                                <button type="button"
                                    class="seat-btn btn btn-sm py-1 px-2 <?= $statusBg ?> <?= $textColor ?>"
                                    style="min-width: 46px; font-size: 11px; font-weight: 600;"
                                    title="<?= htmlspecialchars($seat['seat_code']) ?> | <?= $typeNames[$typeId] ?? '?' ?> | <?= $statusLabels[$status] ?? $status ?>"
                                    data-seat-id="<?= $seat['id'] ?>"
                                    data-seat-code="<?= htmlspecialchars($seat['seat_code']) ?>"
                                    data-seat-type="<?= $typeId ?>"
                                    data-seat-status="<?= htmlspecialchars($status) ?>"
                                    data-bs-toggle="modal" data-bs-target="#seatActionModal"
                                >
                                    <?= htmlspecialchars($seat['seat_code']) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>

                        <form action="index.php?c=admin&a=room_seats&id=<?= $room['id'] ?>" method="POST" class="ms-2 d-inline" onsubmit="return confirm('<?= addslashes(__('admin_seats_delete_row_confirm', ['row' => htmlspecialchars($rowName)])) ?>');">
                            <?= Helper::csrfField() ?>
                            <input type="hidden" name="action" value="delete_row">
                            <input type="hidden" name="seat_row" value="<?= htmlspecialchars($rowName) ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="<?= htmlspecialchars(__('admin_seats_delete_btn')) ?>">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($seats)): ?>
        <div class="card-cinema p-3 mt-4 shadow">
            <h6 class="text-warning mb-3"><i class="fas fa-list me-1"></i><?= __('admin_seats_table_title') ?></h6>
            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                <table class="table table-sm table-dark table-hover align-middle mb-0">
                    <thead class="sticky-top" style="background: #1a1a2e;">
                        <tr class="text-muted small">
                            <th><?= __('admin_seats_col_code') ?></th>
                            <th><?= __('admin_seats_col_row') ?></th>
                            <th><?= __('admin_seats_col_num') ?></th>
                            <th><?= __('admin_seats_col_type') ?></th>
                            <th><?= __('admin_seats_col_status') ?></th>
                            <th class="text-end"><?= __('admin_st_col_actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($seats as $seat): ?>
                            <?php
                            $st = $seat['status'] ?? 'active';
                            $typeId = (int)($seat['seat_type_id'] ?? 1);
                            ?>
                            <tr>
                                <td><strong class="text-white font-monospace"><?= htmlspecialchars($seat['seat_code']) ?></strong></td>
                                <td><span class="badge bg-dark border border-secondary"><?= htmlspecialchars($seat['seat_row']) ?></span></td>
                                <td class="text-muted"><?= (int)$seat['seat_number'] ?></td>
                                <td><span class="badge bg-<?= $typeColors[$typeId] ?? 'secondary' ?> text-dark"><?= htmlspecialchars($seat['type_name'] ?? '?') ?></span></td>
                                <td>
                                    <span class="badge bg-<?= $statusColors[$st] ?? 'secondary' ?>">
                                        <i class="fas <?= $statusIcons[$st] ?? 'fa-circle' ?> me-1"></i><?= $statusLabels[$st] ?? $st ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-info py-0 px-2"
                                        data-seat-id="<?= $seat['id'] ?>"
                                        data-seat-code="<?= htmlspecialchars($seat['seat_code']) ?>"
                                        data-seat-type="<?= $typeId ?>"
                                        data-seat-status="<?= htmlspecialchars($st) ?>"
                                        data-bs-toggle="modal" data-bs-target="#seatActionModal"
                                        title="<?= htmlspecialchars(__('admin_seats_modal_title')) ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">

        <div class="card-cinema p-4 shadow mb-3 border border-warning">
            <h6 class="text-warning mb-3"><i class="fas fa-th me-2"></i><?= __('admin_seats_bulk_title') ?></h6>
            <form action="index.php?c=admin&a=room_seats&id=<?= $room['id'] ?>" method="POST">
                <?= Helper::csrfField() ?>
                <input type="hidden" name="action" value="bulk_add">
                <div class="mb-2">
                    <label class="form-label small text-white"><?= __('admin_seats_row_label') ?></label>
                    <input type="text" name="seat_row" class="form-control form-control-sm bg-dark text-white border-secondary text-uppercase"
                           placeholder="A" maxlength="3" pattern="[A-Za-z]{1,3}" required
                           style="text-transform: uppercase;">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small text-white"><?= __('admin_seats_start_num') ?></label>
                        <input type="number" name="start_number" class="form-control form-control-sm bg-dark text-white border-secondary" value="1" min="1" max="99" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-white"><?= __('admin_seats_count') ?></label>
                        <input type="number" name="seat_count" class="form-control form-control-sm bg-dark text-white border-secondary" value="10" min="1" max="50" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small text-white"><?= __('admin_seats_col_type') ?></label>
                    <select name="seat_type_id" class="form-select form-select-sm bg-dark text-white border-secondary">
                        <?php foreach ($seatTypes as $st): ?>
                            <option value="<?= $st['id'] ?>"><?= htmlspecialchars($st['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-white"><?= __('admin_seats_initial_status') ?></label>
                    <select name="status" class="form-select form-select-sm bg-dark text-white border-secondary">
                        <option value="active">✅ <?= __('admin_seats_active') ?></option>
                        <option value="maintenance">🔧 <?= __('admin_seats_maintenance') ?></option>
                        <option value="broken">❌ <?= __('admin_seats_broken') ?></option>
                    </select>
                </div>
                <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold text-dark">
                    <i class="fas fa-plus me-1"></i><?= __('admin_seats_bulk_submit') ?>
                </button>
            </form>
        </div>

        <div class="card-cinema p-4 shadow mb-3 border border-secondary">
            <h6 class="text-info mb-3"><i class="fas fa-plus-circle me-2"></i><?= __('admin_seats_single_title') ?></h6>
            <form action="index.php?c=admin&a=room_seats&id=<?= $room['id'] ?>" method="POST">
                <?= Helper::csrfField() ?>
                <input type="hidden" name="action" value="add_seat">
                <div class="row g-2 mb-2">
                    <div class="col-4">
                        <label class="form-label small text-white"><?= __('admin_seats_col_row') ?></label>
                        <input type="text" name="seat_row" class="form-control form-control-sm bg-dark text-white border-secondary text-uppercase"
                               placeholder="A" maxlength="3" required style="text-transform: uppercase;">
                    </div>
                    <div class="col-4">
                        <label class="form-label small text-white"><?= __('admin_seats_seat_num') ?></label>
                        <input type="number" name="seat_number" class="form-control form-control-sm bg-dark text-white border-secondary" value="1" min="1" max="99" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label small text-white"><?= __('admin_seats_col_code') ?></label>
                        <input type="text" name="seat_code" id="singleSeatCode" class="form-control form-control-sm bg-dark text-white border-secondary text-uppercase"
                               placeholder="A1" maxlength="10" required style="text-transform: uppercase;">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small text-white"><?= __('admin_seats_col_type') ?></label>
                    <select name="seat_type_id" class="form-select form-select-sm bg-dark text-white border-secondary">
                        <?php foreach ($seatTypes as $st): ?>
                            <option value="<?= $st['id'] ?>"><?= htmlspecialchars($st['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-white"><?= __('admin_seats_col_status') ?></label>
                    <select name="status" class="form-select form-select-sm bg-dark text-white border-secondary">
                        <option value="active">✅ <?= __('admin_seats_active') ?></option>
                        <option value="maintenance">🔧 <?= __('admin_seats_maintenance') ?></option>
                        <option value="broken">❌ <?= __('admin_seats_broken') ?></option>
                    </select>
                </div>
                <button type="submit" class="btn btn-info btn-sm w-100 text-dark fw-bold">
                    <i class="fas fa-chair me-1"></i><?= __('admin_seats_single_submit') ?>
                </button>
            </form>
        </div>

        <div class="alert alert-secondary border-secondary small">
            <i class="fas fa-lightbulb text-warning me-1"></i>
            <strong><?= __('admin_seats_tip_title') ?></strong><br>
            • <?= __('admin_seats_tip_1') ?><br>
            • <?= __('admin_seats_tip_2') ?><br>
            • <?= __('admin_seats_tip_3') ?>
        </div>
    </div>
</div>

<div class="modal fade" id="seatActionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white border-secondary shadow-lg">
            <div class="modal-header border-secondary">
                <h5 class="modal-title"><i class="fas fa-couch text-warning me-2"></i><?= __('admin_seats_modal_title') ?> <span id="modalSeatCode" class="text-warning font-monospace"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="modalSeatId">

                <form id="updateStatusForm" action="index.php?c=admin&a=room_seats&id=<?= $room['id'] ?>" method="POST">
                    <?= Helper::csrfField() ?>
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="seat_id" id="statusSeatId">
                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_seats_status_label') ?></label>
                        <div class="d-flex gap-2">
                            <button type="submit" name="status" value="active" class="btn btn-success btn-sm flex-fill">
                                <i class="fas fa-check-circle me-1"></i><?= __('admin_seats_active') ?>
                            </button>
                            <button type="submit" name="status" value="maintenance" class="btn btn-warning btn-sm flex-fill text-dark">
                                <i class="fas fa-tools me-1"></i><?= __('admin_seats_maintenance') ?>
                            </button>
                            <button type="submit" name="status" value="broken" class="btn btn-danger btn-sm flex-fill">
                                <i class="fas fa-times-circle me-1"></i><?= __('admin_seats_broken') ?>
                            </button>
                        </div>
                    </div>
                </form>

                <hr class="border-secondary">

                <form id="updateTypeForm" action="index.php?c=admin&a=room_seats&id=<?= $room['id'] ?>" method="POST">
                    <?= Helper::csrfField() ?>
                    <input type="hidden" name="action" value="update_type">
                    <input type="hidden" name="seat_id" id="typeSeatId">
                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_seats_col_type') ?></label>
                        <div class="input-group input-group-sm">
                            <select name="seat_type_id" id="typeSelectModal" class="form-select bg-dark text-white border-secondary">
                                <?php foreach ($seatTypes as $st): ?>
                                    <option value="<?= $st['id'] ?>"><?= htmlspecialchars($st['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm"><?= __('btn_save') ?></button>
                        </div>
                    </div>
                </form>

                <hr class="border-secondary">

                <form id="deleteSeatForm" action="index.php?c=admin&a=room_seats&id=<?= $room['id'] ?>" method="POST" onsubmit="return confirm('<?= addslashes(__('admin_seats_delete_confirm')) ?>');">
                    <?= Helper::csrfField() ?>
                    <input type="hidden" name="action" value="delete_seat">
                    <input type="hidden" name="seat_id" id="deleteSeatId">
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="fas fa-trash me-1"></i><?= __('admin_seats_delete_btn') ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const seatActionModal = document.getElementById('seatActionModal');
    if (seatActionModal) {
        seatActionModal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;
            const seatId = btn.getAttribute('data-seat-id');
            const seatCode = btn.getAttribute('data-seat-code');
            const seatType = btn.getAttribute('data-seat-type');
            const seatStatus = btn.getAttribute('data-seat-status');

            document.getElementById('modalSeatCode').textContent = seatCode;
            document.getElementById('statusSeatId').value = seatId;
            document.getElementById('typeSeatId').value = seatId;
            document.getElementById('deleteSeatId').value = seatId;

            const typeSelect = document.getElementById('typeSelectModal');
            if (typeSelect) typeSelect.value = seatType;
        });
    }

    const singleRowInput = document.querySelector('form [name="seat_row"]:not([name="seat_row"]~*)');
    const singleForm = document.querySelector('form input[name="action"][value="add_seat"]')?.closest('form');
    if (singleForm) {
        const rowInput = singleForm.querySelector('[name="seat_row"]');
        const numInput = singleForm.querySelector('[name="seat_number"]');
        const codeInput = singleForm.querySelector('[name="seat_code"]');
        function autoCode() {
            const r = (rowInput.value || '').toUpperCase().trim();
            const n = numInput.value || '1';
            if (r && n) codeInput.value = r + n;
        }
        rowInput?.addEventListener('input', autoCode);
        numInput?.addEventListener('input', autoCode);
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
