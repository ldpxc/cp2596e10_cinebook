<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-4">

    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="index.php" class="text-danger text-decoration-none"><i class="fas fa-home me-1"></i><?= __('nav_home') ?></a></li>
            <li class="breadcrumb-item text-white active" aria-current="page"><?= __('policy_title') ?></li>
        </ol>
    </nav>

    <div class="card-cinema p-4 mb-4 shadow" style="background-color: #151828; border: 1px solid #2d3356;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h3 class="text-white fw-bold mb-1">
                    <i class="fas fa-shield-alt text-danger me-2"></i><?= __('policy_title') ?>
                </h3>
                <p class="text-light small mb-0" style="color: #cbd5e1 !important;">
                    <?= __('policy_subtitle') ?>
                </p>
            </div>
            <div class="small text-muted text-md-end">
                <span><?= __('policy_last_updated') ?></span>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-3">
            <div class="card-cinema p-3 sticky-top shadow" style="top: 85px; background-color: #151828; border: 1px solid #2d3356;">
                <h6 class="text-white fw-bold mb-3 px-2 text-uppercase small" style="letter-spacing: 0.5px;"><?= __('policy_category_title') ?></h6>
                <div class="nav flex-column nav-pills gap-2" id="policyTabs" role="tablist">
                    <a class="nav-link py-2 px-3 rounded text-start <?= ($activeTab === 'terms') ? 'active' : '' ?>"
                       href="index.php?c=home&a=terms"
                       style="<?= ($activeTab === 'terms') ? 'background: linear-gradient(135deg, #e50914, #990000) !important; color: #ffffff !important; border-left: 4px solid #ffb800 !important; font-weight: 700;' : 'background: #1a1e36; color: #e2e8f0 !important; border: 1px solid #2d3356;' ?> text-decoration: none;">
                        <i class="fas fa-file-contract me-2 <?= ($activeTab === 'terms') ? 'text-warning' : 'text-danger' ?>"></i><?= __('policy_tab_terms') ?>
                    </a>
                    <a class="nav-link py-2 px-3 rounded text-start <?= ($activeTab === 'privacy') ? 'active' : '' ?>"
                       href="index.php?c=home&a=privacy"
                       style="<?= ($activeTab === 'privacy') ? 'background: linear-gradient(135deg, #e50914, #990000) !important; color: #ffffff !important; border-left: 4px solid #ffb800 !important; font-weight: 700;' : 'background: #1a1e36; color: #e2e8f0 !important; border: 1px solid #2d3356;' ?> text-decoration: none;">
                        <i class="fas fa-user-shield me-2 <?= ($activeTab === 'privacy') ? 'text-warning' : 'text-danger' ?>"></i><?= __('policy_tab_privacy') ?>
                    </a>
                    <a class="nav-link py-2 px-3 rounded text-start <?= ($activeTab === 'refund') ? 'active' : '' ?>"
                       href="index.php?c=home&a=refund"
                       style="<?= ($activeTab === 'refund') ? 'background: linear-gradient(135deg, #e50914, #990000) !important; color: #ffffff !important; border-left: 4px solid #ffb800 !important; font-weight: 700;' : 'background: #1a1e36; color: #e2e8f0 !important; border: 1px solid #2d3356;' ?> text-decoration: none;">
                        <i class="fas fa-undo-alt me-2 <?= ($activeTab === 'refund') ? 'text-warning' : 'text-danger' ?>"></i><?= __('policy_tab_refund') ?>
                    </a>
                    <a class="nav-link py-2 px-3 rounded text-start"
                       href="index.php?c=user&a=points"
                       style="background: #1a1e36; color: #e2e8f0 !important; border: 1px solid #2d3356; text-decoration: none;">
                        <i class="fas fa-coins text-warning me-2"></i><?= __('policy_tab_points') ?>
                    </a>
                </div>

                <hr class="border-secondary my-3">
                <div class="p-2 bg-dark rounded border border-secondary small text-light" style="color: #cbd5e1 !important;">
                    <strong class="text-white d-block mb-1"><i class="fas fa-headset text-danger me-1"></i><?= __('policy_support_title') ?></strong>
                    Hotline: <strong class="text-warning">1900 6868</strong><br>
                    Email: support@cinebook.vn
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="card-cinema p-4 p-md-5 shadow" style="background-color: #151828; border: 1px solid #2d3356; color: #e2e8f0; line-height: 1.8;">

                <?php if ($activeTab === 'terms'): ?>

                    <div id="terms-section">
                        <div class="d-flex align-items-center mb-4 pb-2 border-bottom border-secondary">
                            <i class="fas fa-file-contract text-danger fa-2x me-3"></i>
                            <div>
                                <h4 class="text-white fw-bold mb-0"><?= __('policy_terms_header') ?></h4>
                                <span class="small text-muted"><?= __('policy_terms_sub') ?></span>
                            </div>
                        </div>

                        <h5 class="text-white fw-bold mt-4"><i class="fas fa-check-circle text-danger me-2"></i><?= __('policy_terms_sec1_title') ?></h5>
                        <p><?= __('policy_terms_sec1_desc') ?></p>

                        <h5 class="text-white fw-bold mt-4"><i class="fas fa-check-circle text-danger me-2"></i><?= __('policy_terms_sec2_title') ?></h5>
                        <ul class="ps-3">
                            <li><?= __('policy_terms_sec2_li1') ?></li>
                            <li><?= __('policy_terms_sec2_li2') ?></li>
                            <li><?= __('policy_terms_sec2_li3') ?></li>
                        </ul>

                        <h5 class="text-white fw-bold mt-4"><i class="fas fa-check-circle text-danger me-2"></i><?= __('policy_terms_sec3_title') ?></h5>
                        <ul class="ps-3">
                            <li><?= __('policy_terms_sec3_li1') ?></li>
                            <li><?= __('policy_terms_sec3_li2') ?></li>
                            <li><?= __('policy_terms_sec3_li3') ?></li>
                        </ul>

                        <h5 class="text-white fw-bold mt-4"><i class="fas fa-check-circle text-danger me-2"></i><?= __('policy_terms_sec4_title') ?></h5>
                        <p><?= __('policy_terms_sec4_intro') ?></p>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <div class="p-2 rounded bg-dark border border-secondary small">
                                    <span class="badge bg-success me-2">P</span> <strong><?= __('policy_terms_age_p') ?></strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-2 rounded bg-dark border border-secondary small">
                                    <span class="badge bg-info text-dark me-2">K</span> <strong><?= __('policy_terms_age_k') ?></strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-2 rounded bg-dark border border-secondary small">
                                    <span class="badge bg-warning text-dark me-2">T13 (C13)</span> <strong><?= __('policy_terms_age_t13') ?></strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-2 rounded bg-dark border border-secondary small">
                                    <span class="badge bg-warning text-dark me-2">T16 (C16)</span> <strong><?= __('policy_terms_age_t16') ?></strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-2 rounded bg-dark border border-secondary small">
                                    <span class="badge bg-danger me-2">T18 (C18)</span> <strong><?= __('policy_terms_age_t18') ?></strong>
                                </div>
                            </div>
                        </div>
                        <p class="small text-warning"><i class="fas fa-exclamation-triangle me-1"></i><?= __('policy_terms_age_note') ?></p>

                        <h5 class="text-white fw-bold mt-4"><i class="fas fa-check-circle text-danger me-2"></i><?= __('policy_terms_sec5_title') ?></h5>
                        <ul class="ps-3">
                            <li><?= __('policy_terms_sec5_li1') ?></li>
                            <li><?= __('policy_terms_sec5_li2') ?></li>
                            <li><?= __('policy_terms_sec5_li3') ?></li>
                        </ul>
                    </div>

                <?php elseif ($activeTab === 'privacy'): ?>

                    <div id="privacy-section">
                        <div class="d-flex align-items-center mb-4 pb-2 border-bottom border-secondary">
                            <i class="fas fa-user-shield text-danger fa-2x me-3"></i>
                            <div>
                                <h4 class="text-white fw-bold mb-0"><?= __('policy_privacy_header') ?></h4>
                                <span class="small text-muted"><?= __('policy_privacy_sub') ?></span>
                            </div>
                        </div>

                        <h5 class="text-white fw-bold mt-4"><i class="fas fa-shield-alt text-danger me-2"></i><?= __('policy_privacy_sec1_title') ?></h5>
                        <p><?= __('policy_privacy_sec1_intro') ?></p>
                        <ul class="ps-3">
                            <li><?= __('policy_privacy_sec1_li1') ?></li>
                            <li><?= __('policy_privacy_sec1_li2') ?></li>
                            <li><?= __('policy_privacy_sec1_li3') ?></li>
                            <li><?= __('policy_privacy_sec1_li4') ?></li>
                        </ul>

                        <h5 class="text-white fw-bold mt-4"><i class="fas fa-shield-alt text-danger me-2"></i><?= __('policy_privacy_sec2_title') ?></h5>
                        <p><?= __('policy_privacy_sec2_intro') ?></p>
                        <ul class="ps-3">
                            <li><?= __('policy_privacy_sec2_li1') ?></li>
                            <li><?= __('policy_privacy_sec2_li2') ?></li>
                            <li><?= __('policy_privacy_sec2_li3') ?></li>
                        </ul>

                        <h5 class="text-white fw-bold mt-4"><i class="fas fa-shield-alt text-danger me-2"></i><?= __('policy_privacy_sec3_title') ?></h5>
                        <ul class="ps-3">
                            <li><?= __('policy_privacy_sec3_li1') ?></li>
                            <li><?= __('policy_privacy_sec3_li2') ?></li>
                            <li><?= __('policy_privacy_sec3_li3') ?></li>
                        </ul>

                        <h5 class="text-white fw-bold mt-4"><i class="fas fa-shield-alt text-danger me-2"></i><?= __('policy_privacy_sec4_title') ?></h5>
                        <p><?= __('policy_privacy_sec4_intro') ?></p>
                        <ul class="ps-3">
                            <li><?= __('policy_privacy_sec4_li1') ?></li>
                            <li><?= __('policy_privacy_sec4_li2') ?></li>
                        </ul>
                    </div>

                <?php elseif ($activeTab === 'refund'): ?>

                    <div id="refund-section">
                        <div class="d-flex align-items-center mb-4 pb-2 border-bottom border-secondary">
                            <i class="fas fa-undo-alt text-danger fa-2x me-3"></i>
                            <div>
                                <h4 class="text-white fw-bold mb-0"><?= __('policy_refund_header') ?></h4>
                                <span class="small text-muted"><?= __('policy_refund_sub') ?></span>
                            </div>
                        </div>

                        <div class="p-3 mb-4 rounded-3 shadow" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.15), rgba(229, 9, 20, 0.1)); border: 1px solid #f59e0b; border-left: 5px solid #f59e0b;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: rgba(245, 158, 11, 0.25); border: 1px solid #f59e0b;">
                                    <i class="fas fa-exclamation-triangle text-warning fs-5"></i>
                                </div>
                                <div>
                                    <strong class="text-warning fs-6 d-block mb-1 text-uppercase" style="letter-spacing: 0.5px;">
                                        <i class="fas fa-bell me-1"></i><?= __('policy_refund_notice_title') ?>
                                    </strong>
                                    <span style="color: #f8fafc; font-size: 0.95rem; line-height: 1.6;">
                                        <?= __('policy_refund_notice_desc') ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <h5 class="text-white fw-bold mt-4"><i class="fas fa-exchange-alt text-danger me-2"></i><?= __('policy_refund_sec1_title') ?></h5>
                        <ul class="ps-3">
                            <li><?= __('policy_refund_sec1_li1') ?></li>
                            <li><?= __('policy_refund_sec1_li2') ?></li>
                            <li><?= __('policy_refund_sec1_li3') ?></li>
                            <li><?= __('policy_refund_sec1_li4') ?></li>
                        </ul>

                        <h5 class="text-white fw-bold mt-4"><i class="fas fa-ban text-danger me-2"></i><?= __('policy_refund_sec2_title') ?></h5>
                        <div class="table-responsive my-3">
                            <table class="table table-bordered table-dark border-secondary small text-light align-middle">
                                <thead style="background-color: #0b0d19;">
                                    <tr>
                                        <th class="text-white"><?= __('policy_refund_th_time') ?></th>
                                        <th class="text-white"><?= __('policy_refund_th_tier') ?></th>
                                        <th class="text-white"><?= __('policy_refund_th_policy') ?></th>
                                        <th class="text-white"><?= __('policy_refund_th_method') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td rowspan="2" class="align-middle"><?= __('policy_refund_row1_time') ?></td>
                                        <td><span class="badge bg-danger">Diamond</span> / <span class="badge bg-warning text-dark">VIP</span></td>
                                        <td class="text-success fw-bold"><?= __('policy_refund_row1_policy') ?></td>
                                        <td><?= __('policy_refund_row1_method') ?></td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-secondary"><?= __('policy_refund_row2_tier') ?></span></td>
                                        <td class="text-warning fw-bold"><?= __('policy_refund_row2_policy') ?></td>
                                        <td><?= __('policy_refund_row2_method') ?></td>
                                    </tr>
                                    <tr>
                                        <td><?= __('policy_refund_row3_time') ?></td>
                                        <td><?= __('policy_refund_row3_tier') ?></td>
                                        <td class="text-warning fw-bold"><?= __('policy_refund_row3_policy') ?></td>
                                        <td><?= __('policy_refund_row2_method') ?></td>
                                    </tr>
                                    <tr>
                                        <td><?= __('policy_refund_row4_time') ?></td>
                                        <td><?= __('policy_refund_row3_tier') ?></td>
                                        <td class="text-danger fw-bold"><?= __('policy_refund_row4_policy') ?></td>
                                        <td><?= __('policy_refund_row4_method') ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h5 class="text-white fw-bold mt-4"><i class="fas fa-exclamation-circle text-danger me-2"></i><?= __('policy_refund_sec3_title') ?></h5>
                        <p><?= __('policy_refund_sec3_intro') ?></p>
                        <ul class="ps-3">
                            <li><?= __('policy_refund_sec3_li1') ?></li>
                            <li><?= __('policy_refund_sec3_li2') ?></li>
                            <li><?= __('policy_refund_sec3_li3') ?></li>
                        </ul>

                        <h5 class="text-white fw-bold mt-4"><i class="fas fa-phone-volume text-danger me-2"></i><?= __('policy_refund_sec4_title') ?></h5>
                        <p><?= __('policy_refund_sec4_intro') ?></p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 bg-dark rounded border border-secondary">
                                    <strong class="text-white d-block mb-1"><i class="fas fa-headset text-danger me-2"></i><?= __('policy_refund_sec4_hotline') ?></strong>
                                    <span class="fs-5 text-warning fw-bold">1900 6868</span> <?= __('policy_refund_sec4_hotline_hours') ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 bg-dark rounded border border-secondary">
                                    <strong class="text-white d-block mb-1"><i class="fas fa-envelope text-danger me-2"></i><?= __('policy_refund_sec4_email') ?></strong>
                                    <span class="text-white fw-bold">support@cinebook.vn</span> <?= __('policy_refund_sec4_email_note') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
