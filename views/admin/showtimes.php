<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <h2 class="h3 fw-bold text-white mb-0"><i class="fas fa-calendar-alt text-danger me-2"></i><?= __('admin_st_title') ?></h2>
    <button class="btn btn-cinema btn-sm" data-bs-toggle="modal" data-bs-target="#addShowtimeModal">
        <i class="fas fa-plus me-1"></i><?= __('admin_st_add_btn') ?>
    </button>
</div>

<div class="modal fade" id="addShowtimeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title"><?= __('admin_st_modal_create_title') ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?c=admin&a=showtimes" method="POST" id="createShowtimeForm">
                <?= Helper::csrfField() ?>
                <input type="hidden" name="action" value="create">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_st_select_movie') ?></label>
                        <select name="movie_id" id="createMovieSelect" class="form-select bg-dark text-white border-secondary" required>
                            <?php foreach ($movies as $m): ?>
                                <option value="<?= $m['id'] ?>" data-duration="<?= $m['duration_minutes'] ?>"><?= htmlspecialchars(Language::translateMovieTitle($m['title'])) ?> (<?= $m['duration_minutes'] ?> <?= __('movie_duration_minutes') ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_st_select_room') ?></label>
                        <select name="room_id" class="form-select bg-dark text-white border-secondary" required>
                            <?php foreach ($rooms as $r): ?>
                                <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['theater_name']) ?> - <?= htmlspecialchars($r['name']) ?> (<?= htmlspecialchars($r['screen_type']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold"><?= __('admin_st_date') ?></label>
                        <div class="input-group">
                            <input type="text" id="createShowDateDisplay" class="form-control bg-dark text-white border-secondary" placeholder="dd/mm/yyyy" value="<?= date('d/m/Y') ?>" required>
                            <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('createShowDate').showPicker ? document.getElementById('createShowDate').showPicker() : document.getElementById('createShowDate').focus();" title="<?= htmlspecialchars(__('admin_choose_date')) ?>">
                                <i class="fas fa-calendar-alt text-warning"></i>
                            </button>
                            <input type="date" name="show_date" id="createShowDate" class="position-absolute" style="opacity: 0; pointer-events: none; width: 0; height: 0;" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="form-text text-light small"><i class="fas fa-check-circle text-success me-1"></i><?= __('admin_st_date_hint') ?></div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small"><?= __('admin_st_start_time') ?></label>
                            <input type="time" name="start_time" id="createStartTime" class="form-control bg-dark text-white border-secondary" value="19:00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small"><?= __('admin_st_end_time') ?></label>
                            <input type="time" name="end_time" id="createEndTime" class="form-control bg-dark text-white border-secondary" value="21:15" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_st_base_price') ?></label>
                        <input type="number" name="base_price" class="form-control bg-dark text-white border-secondary" value="85000" step="5000" required>
                        <span class="text-muted small"><?= __('admin_st_price_hint') ?></span>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= __('btn_cancel') ?></button>
                    <button type="submit" class="btn btn-danger btn-sm"><?= __('admin_st_btn_create') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card-cinema p-3 mb-4 shadow-sm border border-secondary">
    <form action="index.php" method="GET" class="row g-2 align-items-center">
        <input type="hidden" name="c" value="admin">
        <input type="hidden" name="a" value="showtimes">
        <div class="col-md-4">
            <select name="movie_id" class="form-select form-select-sm bg-dark text-white border-secondary">
                <option value=""><?= __('admin_st_filter_all_movies') ?></option>
                <?php foreach ($movies as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= (!empty($filterMovieId) && $filterMovieId == $m['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars(Language::translateMovieTitle($m['title'])) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="theater_id" class="form-select form-select-sm bg-dark text-white border-secondary">
                <option value=""><?= __('admin_st_filter_all_theaters') ?></option>
                <?php foreach ($theaters as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= (!empty($filterTheaterId) && $filterTheaterId == $t['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($t['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" name="show_date" class="form-control form-control-sm bg-dark text-white border-secondary" value="<?= htmlspecialchars($filterShowDate ?? '') ?>" placeholder="<?= htmlspecialchars(__('admin_choose_date')) ?>">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-danger flex-fill"><i class="fas fa-filter me-1"></i><?= __('admin_st_filter_btn') ?></button>
            <a href="index.php?c=admin&a=showtimes" class="btn btn-sm btn-outline-secondary" title="<?= htmlspecialchars(__('btn_clear_filter')) ?>"><i class="fas fa-redo"></i></a>
        </div>
    </form>
</div>

<div class="card-cinema p-4 shadow">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="text-muted small">
                    <th style="width: 50px;"><?= __('admin_st_col_no') ?></th>
                    <th><?= __('admin_st_col_movie') ?></th>
                    <th><?= __('admin_st_col_theater_room') ?></th>
                    <th><?= __('admin_st_col_date') ?></th>
                    <th><?= __('admin_st_col_time') ?></th>
                    <th><?= __('admin_st_col_pricing') ?></th>
                    <th class="text-end"><?= __('admin_st_col_actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($showtimes)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fas fa-calendar-times fa-2x mb-2 d-block"></i><?= __('admin_st_empty') ?>
                        </td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($showtimes as $idx => $st): ?>
                    <tr>
                        <td class="small text-muted fw-bold"><?= $idx + 1 ?></td>
                        <td><strong class="text-white"><?= htmlspecialchars(Language::translateMovieTitle($st['movie_title'])) ?></strong></td>
                        <td class="small text-light"><?= htmlspecialchars($st['theater_name']) ?> - <?= htmlspecialchars($st['room_name']) ?></td>
                        <td class="small"><?= Helper::formatDate($st['show_date']) ?></td>
                        <td>
                            <span class="text-warning fw-bold"><?= Helper::formatTime($st['start_time']) ?></span> ~ <?= Helper::formatTime($st['end_time']) ?>
                        </td>
                        <td>
                            <?php if ($st['is_weekend']): ?>
                                <span class="badge bg-danger" style="font-size: 10px;"><?= __('admin_st_weekend_badge') ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary" style="font-size: 10px;"><?= __('admin_st_weekday_badge') ?></span>
                            <?php endif; ?>

                            <?php if ($st['is_peak_hour']): ?>
                                <span class="badge bg-warning text-dark" style="font-size: 10px;"><?= __('admin_st_peak_badge') ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end text-nowrap" style="min-width: 105px;">
                            <div class="d-inline-flex align-items-center justify-content-end gap-1">
                                <?php $started = Showtime::hasStarted($st['show_date'], $st['start_time']); ?>
                                <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editShowtimeModal<?= $st['id'] ?>" title="<?= htmlspecialchars(__($started ? 'admin_st_already_started' : 'admin_st_btn_edit')) ?>" <?= $started ? 'disabled' : '' ?>>
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="index.php?c=admin&a=showtimes" method="POST" class="d-inline m-0 p-0" onsubmit="return confirm('<?= addslashes(__('admin_st_confirm_delete')) ?>');">
                                    <?= Helper::csrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $st['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="<?= htmlspecialchars(__('admin_st_btn_delete')) ?>"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php foreach ($showtimes as $st): ?>
    <div class="modal fade text-start" id="editShowtimeModal<?= $st['id'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border-secondary shadow-lg">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title"><i class="fas fa-edit text-warning me-2"></i><?= __('admin_st_modal_edit_title') ?> - <?= htmlspecialchars(Language::translateMovieTitle($st['movie_title'])) ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="index.php?c=admin&a=showtimes" method="POST">
                    <?= Helper::csrfField() ?>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $st['id'] ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small"><?= __('admin_st_select_movie') ?></label>
                            <select name="movie_id" class="form-select bg-dark text-white border-secondary" required>
                                <?php foreach ($movies as $m): ?>
                                    <option value="<?= $m['id'] ?>" <?= $st['movie_id'] == $m['id'] ? 'selected' : '' ?>><?= htmlspecialchars(Language::translateMovieTitle($m['title'])) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small"><?= __('admin_st_select_room') ?></label>
                            <select name="room_id" class="form-select bg-dark text-white border-secondary" required>
                                <?php foreach ($rooms as $r): ?>
                                    <option value="<?= $r['id'] ?>" <?= $st['room_id'] == $r['id'] ? 'selected' : '' ?>><?= htmlspecialchars($r['theater_name']) ?> - <?= htmlspecialchars($r['name']) ?> (<?= htmlspecialchars($r['screen_type']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold"><?= __('admin_st_date') ?></label>
                            <div class="input-group">
                                <input type="text" id="editShowDateDisplay<?= $st['id'] ?>" class="form-control bg-dark text-white border-secondary" placeholder="dd/mm/yyyy" value="<?= Helper::formatDate($st['show_date']) ?>" onchange="syncEditDateInput(<?= $st['id'] ?>)" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('editShowDate<?= $st['id'] ?>').showPicker ? document.getElementById('editShowDate<?= $st['id'] ?>').showPicker() : document.getElementById('editShowDate<?= $st['id'] ?>').focus();" title="<?= htmlspecialchars(__('admin_choose_date')) ?>">
                                    <i class="fas fa-calendar-alt text-warning"></i>
                                </button>
                                <input type="date" name="show_date" id="editShowDate<?= $st['id'] ?>" class="position-absolute" style="opacity: 0; pointer-events: none; width: 0; height: 0;" value="<?= htmlspecialchars($st['show_date']) ?>" min="<?= date('Y-m-d') ?>" onchange="syncEditPickerInput(<?= $st['id'] ?>)" required>
                            </div>
                            <div class="form-text text-light small"><?= __('admin_st_date_hint') ?></div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small"><?= __('admin_st_start_time') ?></label>
                                <input type="time" name="start_time" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars(substr($st['start_time'], 0, 5)) ?>" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small"><?= __('admin_st_end_time') ?></label>
                                <input type="time" name="end_time" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars(substr($st['end_time'], 0, 5)) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small"><?= __('admin_st_base_price') ?></label>
                            <input type="number" name="base_price" class="form-control bg-dark text-white border-secondary" value="85000" step="5000" required>
                            <span class="text-muted small"><?= __('admin_st_price_hint') ?></span>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= __('btn_cancel') ?></button>
                        <button type="submit" class="btn btn-warning btn-sm text-dark fw-bold"><?= __('admin_st_btn_update') ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const movieSelect = document.getElementById('createMovieSelect');
    const startTimeInput = document.getElementById('createStartTime');
    const endTimeInput = document.getElementById('createEndTime');
    const showDateInput = document.getElementById('createShowDate');

    function validateShowtimeDateTime() {
        if (!showDateInput || !startTimeInput) return true;
        const today = new Date();
        const todayStr = '<?= date('Y-m-d') ?>';
        const selectedDate = showDateInput.value;

        if (selectedDate < todayStr) {
            alert('<?= addslashes(__('admin_st_start_past')) ?>');
            return false;
        }

        if (selectedDate === todayStr) {
            const nowHour = today.getHours();
            const nowMin = today.getMinutes();
            const [selHour, selMin] = startTimeInput.value.split(':').map(Number);
            const nowTotal = nowHour * 60 + nowMin;
            const selTotal = selHour * 60 + selMin;
            if (selTotal <= nowTotal) {
                alert(`<?= __('js_alert_start_time_past') ?> (${startTimeInput.value})`);
                return false;
            }
        }

        if (endTimeInput && endTimeInput.value === startTimeInput.value) {
            alert('<?= __('js_alert_end_before_start') ?>');
            return false;
        }
        return true;
    }

    const createForm = document.querySelector('#addShowtimeModal form');
    if (createForm) {
        createForm.addEventListener('submit', function(e) {
            if (!validateShowtimeDateTime()) {
                e.preventDefault();
            }
        });
    }

    function calculateEndTime() {
        if (!movieSelect || !startTimeInput || !endTimeInput) return;
        const selectedOption = movieSelect.options[movieSelect.selectedIndex];
        const duration = parseInt(selectedOption?.getAttribute('data-duration') || 120);
        const startTime = startTimeInput.value;

        if (startTime) {
            const [hours, minutes] = startTime.split(':').map(Number);
            const totalMinutes = (hours * 60) + minutes + duration + 15;
            const endHours = Math.floor((totalMinutes / 60) % 24);
            const endMins = totalMinutes % 60;

            const formattedEnd = String(endHours).padStart(2, '0') + ':' + String(endMins).padStart(2, '0');
            endTimeInput.value = formattedEnd;
        }
    }

    if (movieSelect) movieSelect.addEventListener('change', calculateEndTime);
    if (startTimeInput) startTimeInput.addEventListener('change', calculateEndTime);

    const showDateDisplay = document.getElementById('createShowDateDisplay');
    if (showDateDisplay && showDateInput) {
        showDateInput.addEventListener('change', function() {
            if (this.value) {
                const parts = this.value.split('-');
                if (parts.length === 3) {
                    showDateDisplay.value = `${parts[2]}/${parts[1]}/${parts[0]}`;
                }
            }
        });
        showDateDisplay.addEventListener('change', function() {
            const val = this.value.trim();
            const match = val.match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/);
            if (match) {
                const d = match[1].padStart(2, '0');
                const m = match[2].padStart(2, '0');
                const y = match[3];
                showDateInput.value = `${y}-${m}-${d}`;
            }
        });
    }
});

function syncEditPickerInput(id) {
    const picker = document.getElementById('editShowDate' + id);
    const display = document.getElementById('editShowDateDisplay' + id);
    if (picker && display && picker.value) {
        const parts = picker.value.split('-');
        if (parts.length === 3) {
            display.value = `${parts[2]}/${parts[1]}/${parts[0]}`;
        }
    }
}

function syncEditDateInput(id) {
    const picker = document.getElementById('editShowDate' + id);
    const display = document.getElementById('editShowDateDisplay' + id);
    if (picker && display) {
        const match = display.value.trim().match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/);
        if (match) {
            picker.value = `${match[3]}-${match[2].padStart(2, '0')}-${match[1].padStart(2, '0')}`;
        }
    }
}
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
