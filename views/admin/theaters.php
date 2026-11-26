<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <h2 class="h3 fw-bold text-white mb-0"><i class="fas fa-building text-danger me-2"></i><?= __('admin_theaters_title') ?></h2>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#addRoomModal">
            <i class="fas fa-door-open me-1"></i><?= __('admin_theaters_add_room') ?>
        </button>
        <button class="btn btn-cinema btn-sm" data-bs-toggle="modal" data-bs-target="#addTheaterModal">
            <i class="fas fa-plus me-1"></i><?= __('admin_theaters_add_theater') ?>
        </button>
    </div>
</div>

<div class="modal fade" id="addTheaterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title"><i class="fas fa-plus-circle text-danger me-2"></i><?= __('admin_theaters_modal_theater_title') ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?c=admin&a=theaters" method="POST">
                <?= Helper::csrfField() ?>
                <input type="hidden" name="action" value="create_theater">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_theaters_name_label') ?></label>
                        <input type="text" name="name" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('admin_theater_name_placeholder')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_theaters_city_label') ?></label>
                        <select name="city_id" class="form-select bg-dark text-white border-secondary" required>
                            <option value=""><?= __('select_all_cities') ?></option>
                            <?php foreach ($cities as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars(Language::translateCity($c['name'])) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_theaters_address_label') ?></label>
                        <input type="text" name="address" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('admin_theater_address_placeholder')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_theaters_phone_label') ?></label>
                        <input type="text" name="phone" class="form-control bg-dark text-white border-secondary" placeholder="1900xxxx">
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= __('btn_cancel') ?></button>
                    <button type="submit" class="btn btn-danger btn-sm"><?= __('admin_theaters_add_theater') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addRoomModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title"><i class="fas fa-door-open text-warning me-2"></i><?= __('admin_theaters_modal_room_title') ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?c=admin&a=theaters" method="POST">
                <?= Helper::csrfField() ?>
                <input type="hidden" name="action" value="create_room">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_theaters_theater_select_label') ?></label>
                        <select name="theater_id" id="roomTheaterSelect" class="form-select bg-dark text-white border-secondary" required>
                            <?php foreach ($theaters as $t): ?>
                                <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?> (<?= htmlspecialchars(Language::translateCity($t['city_name'])) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_theaters_room_name_label') ?></label>
                        <input type="text" name="name" class="form-control bg-dark text-white border-secondary" placeholder="Cinema 03" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_theaters_screen_type_label') ?></label>
                        <select name="screen_type" class="form-select bg-dark text-white border-secondary">
                            <option value="2D">Standard 2D</option>
                            <option value="3D">Digital 3D</option>
                            <option value="IMAX">IMAX Laser</option>
                        </select>
                    </div>
                    <div class="alert alert-warning border-secondary small mb-0">
                        <i class="fas fa-chair me-1"></i><?= __('admin_theaters_room_notice') ?>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= __('btn_cancel') ?></button>
                    <button type="submit" class="btn btn-warning btn-sm text-dark fw-bold"><?= __('admin_theaters_btn_create_room') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card-cinema p-3 mb-4 shadow-sm border border-secondary">
    <form action="index.php" method="GET" class="row g-2 align-items-center">
        <input type="hidden" name="c" value="admin">
        <input type="hidden" name="a" value="theaters">
        <div class="col-md-6">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-dark text-muted border-secondary"><i class="fas fa-search"></i></span>
                <input type="text" name="keyword" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('admin_theaters_search_placeholder')) ?>" value="<?= htmlspecialchars($filterKeyword ?? '') ?>">
            </div>
        </div>
        <div class="col-md-4">
            <select name="city_id" class="form-select form-select-sm bg-dark text-white border-secondary">
                <option value=""><?= __('select_all_cities') ?></option>
                <?php foreach ($cities as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= (!empty($filterCityId) && $filterCityId == $c['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars(Language::translateCity($c['name'])) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-danger flex-fill"><i class="fas fa-filter me-1"></i><?= __('btn_filter') ?></button>
            <a href="index.php?c=admin&a=theaters" class="btn btn-sm btn-outline-secondary" title="<?= htmlspecialchars(__('btn_clear_filter')) ?>"><i class="fas fa-redo"></i></a>
        </div>
    </form>
</div>

<div class="card-cinema p-4 shadow">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="text-muted small"><i class="fas fa-info-circle text-warning me-1"></i><?= __('admin_theaters_click_hint') ?></span>
    </div>
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="text-muted small">
                    <th style="width: 50px;"><?= __('admin_reviews_th_no') ?></th>
                    <th><?= __('admin_theaters_th_name') ?></th>
                    <th><?= __('admin_theaters_th_city') ?></th>
                    <th><?= __('admin_theaters_th_address') ?></th>
                    <th><?= __('admin_theaters_th_rooms') ?></th>
                    <th><?= __('admin_theater_phone') ?></th>
                    <th class="text-end"><?= __('admin_reviews_th_action') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($theaters)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fas fa-building fa-2x mb-2 d-block"></i><?= __('admin_theater_empty') ?>
                        </td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($theaters as $idx => $t): ?>
                    <tr style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#theaterRoomsRow<?= $t['id'] ?>" aria-expanded="false">
                        <td class="text-muted small fw-bold"><?= $idx + 1 ?></td>
                        <td>
                            <strong class="text-white d-block"><?= htmlspecialchars($t['name']) ?></strong>
                            <span class="text-info small" style="font-size: 11px;"><i class="fas fa-chevron-circle-down me-1"></i><?= __('admin_theaters_view_rooms') ?></span>
                        </td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars(Language::translateCity($t['city_name'])) ?></span></td>
                        <td class="small text-muted"><?= htmlspecialchars($t['address']) ?></td>
                        <td>
                            <span class="badge bg-danger"><?= __('admin_theaters_rooms_count', ['count' => $t['room_count']]) ?></span>
                        </td>
                        <td class="small"><?= htmlspecialchars($t['phone'] ?? '1900 6868') ?></td>
                        <td class="text-end text-nowrap" style="min-width: 140px;" onclick="event.stopPropagation();">
                            <div class="d-inline-flex align-items-center justify-content-end gap-1">
                                <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="collapse" data-bs-target="#theaterRoomsRow<?= $t['id'] ?>" title="<?= htmlspecialchars(__('admin_theaters_view_rooms')) ?>">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editTheaterModal<?= $t['id'] ?>" title="<?= htmlspecialchars(__('admin_theaters_edit_theater')) ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="index.php?c=admin&a=theaters" method="POST" class="d-inline m-0 p-0" onsubmit="return confirm('<?= addslashes(__('admin_theater_confirm_delete')) ?>');">
                                    <?= Helper::csrfField() ?>
                                    <input type="hidden" name="action" value="delete_theater">
                                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="<?= htmlspecialchars(__('admin_theaters_delete_theater')) ?>"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <tr class="collapse bg-black border-bottom border-secondary" id="theaterRoomsRow<?= $t['id'] ?>">
                        <td colspan="7" class="p-3">
                            <div class="card bg-dark border-secondary p-3 shadow-inner">
                                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom border-secondary">
                                    <div class="fw-bold text-warning small">
                                        <i class="fas fa-door-open me-2"></i><?= __('admin_theaters_th_rooms') ?>: <span class="text-white"><?= htmlspecialchars($t['name']) ?></span>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-warning text-dark fw-bold btn-add-room-quick" data-theater-id="<?= $t['id'] ?>" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                                        <i class="fas fa-plus me-1"></i><?= __('admin_theaters_add_room') ?>
                                    </button>
                                </div>

                                <?php if (empty($t['rooms'])): ?>
                                    <div class="text-muted small py-3 text-center">
                                        <i class="fas fa-info-circle me-1"></i><?= __('admin_theater_empty') ?>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-dark table-bordered align-middle mb-0">
                                             <thead>
                                                <tr class="text-muted small" style="background: rgba(255,255,255,0.05);">
                                                    <th style="width: 40px;"><?= __('admin_reviews_th_no') ?></th>
                                                    <th><?= __('admin_theaters_room_name_label') ?></th>
                                                    <th style="width: 110px;"><?= __('admin_theaters_screen_type_label') ?></th>
                                                    <th style="width: 90px;"><?= __('seat_legend_selected') ?></th>
                                                    <th class="text-center" style="width: 200px;"><?= __('admin_reviews_th_action') ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($t['rooms'] as $rIdx => $rm): ?>
                                                    <tr>
                                                        <td class="text-muted small"><?= $rIdx + 1 ?></td>
                                                        <td class="text-white fw-bold"><i class="fas fa-tv text-secondary me-2"></i><?= htmlspecialchars($rm['name']) ?></td>
                                                        <td>
                                                            <span class="badge bg-primary text-uppercase"><?= htmlspecialchars($rm['screen_type']) ?></span>
                                                        </td>
                                                        <td class="small text-light">
                                                            <span class="badge bg-secondary"><?= (int)($rm['total_seats'] ?? 0) ?></span>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="d-flex align-items-center justify-content-center gap-1 flex-nowrap">
                                                                <a href="index.php?c=admin&a=room_seats&id=<?= $rm['id'] ?>" class="btn btn-sm btn-outline-info py-1 px-2" title="<?= htmlspecialchars(__('admin_theaters_manage_seats_btn')) ?>">
                                                                    <i class="fas fa-couch me-1"></i><?= __('admin_theaters_manage_seats_btn') ?>
                                                                </a>
                                                                <form action="index.php?c=admin&a=theaters" method="POST" class="d-inline m-0" onsubmit="return confirm('<?= addslashes(__('admin_theater_confirm_delete')) ?>');">
                                                                    <?= Helper::csrfField() ?>
                                                                    <input type="hidden" name="action" value="delete_room">
                                                                    <input type="hidden" name="room_id" value="<?= $rm['id'] ?>">
                                                                    <input type="hidden" name="id" value="<?= $rm['id'] ?>">
                                                                    <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="<?= htmlspecialchars(__('btn_delete')) ?>"><i class="fas fa-trash-alt"></i></button>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php foreach ($theaters as $t): ?>
    <div class="modal fade text-start" id="editTheaterModal<?= $t['id'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border-secondary shadow-lg">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title"><i class="fas fa-edit text-warning me-2"></i><?= __('admin_theaters_modal_edit_title') ?> - <?= htmlspecialchars($t['name']) ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="index.php?c=admin&a=theaters" method="POST">
                    <?= Helper::csrfField() ?>
                    <input type="hidden" name="action" value="update_theater">
                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small"><?= __('admin_theaters_name_label') ?></label>
                            <input type="text" name="name" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($t['name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small"><?= __('admin_theaters_city_label') ?></label>
                            <select name="city_id" class="form-select bg-dark text-white border-secondary" required>
                                <?php foreach ($cities as $c): ?>
                                    <option value="<?= $c['id'] ?>" <?= ($t['city_id'] ?? 0) == $c['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars(Language::translateCity($c['name'])) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small"><?= __('admin_theaters_address_label') ?></label>
                            <input type="text" name="address" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($t['address']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small"><?= __('admin_theaters_phone_label') ?></label>
                            <input type="text" name="phone" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($t['phone'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= __('btn_cancel') ?></button>
                        <button type="submit" class="btn btn-warning btn-sm text-dark fw-bold"><?= __('btn_confirm') ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-add-room-quick').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var theaterId = this.getAttribute('data-theater-id');
            var select = document.getElementById('roomTheaterSelect');
            if (select && theaterId) {
                select.value = theaterId;
            }
        });
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
