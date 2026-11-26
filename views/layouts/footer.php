</main>

<div class="modal fade" id="trailerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary d-flex justify-content-between align-items-center">
                <h5 class="modal-title text-white mb-0" id="trailerModalTitle">
                    <i class="fas fa-play-circle text-danger me-2"></i>Official Trailer
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <a id="trailerExternalLink" href="#" target="_blank" class="btn btn-sm btn-outline-warning" title="<?= htmlspecialchars(__('trailer_open_youtube_title')) ?>">
                        <i class="fab fa-youtube me-1"></i><?= __('trailer_open_youtube_btn') ?> <i class="fas fa-external-link-alt ms-1 small"></i>
                    </a>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body p-0">
                <div id="trailerFallback" class="d-none text-center text-light p-5">
                    <i class="fas fa-exclamation-circle text-warning fa-2x mb-3 d-block"></i>
                    <p class="mb-0"><?= __('trailer_not_embeddable') ?></p>
                </div>
                <div class="ratio ratio-16x9">
                    <iframe id="trailerIframe" src="" title="Movie Trailer" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<footer style="background-color: #080a14; border-top: 1px solid rgba(255, 255, 255, 0.15); padding: 45px 0 25px; margin-top: 60px;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <h4 class="brand-logo mb-3"><i class="fas fa-film text-danger me-2"></i>CINE<span>BOOK</span></h4>
                <p class="small" style="color: #cbd5e1; line-height: 1.7;"><?= __('footer_about_desc') ?></p>
                <div class="d-flex gap-3 fs-5 mt-3">
                    <a href="#" style="color: #cbd5e1;"><i class="fab fa-facebook"></i></a>
                    <a href="#" style="color: #cbd5e1;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="color: #cbd5e1;"><i class="fab fa-youtube"></i></a>
                    <a href="#" style="color: #cbd5e1;"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6 class="text-white fw-bold mb-3 text-uppercase" style="letter-spacing: 0.5px;"><?= __('footer_explore') ?></h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="index.php?c=movie&a=index&status=now_showing" style="color: #cbd5e1; text-decoration: none;"><?= __('nav_now_showing') ?></a></li>
                    <li class="mb-2"><a href="index.php?c=movie&a=index&status=coming_soon" style="color: #cbd5e1; text-decoration: none;"><?= __('nav_coming_soon') ?></a></li>
                    <li class="mb-2"><a href="index.php?c=home&a=sitemap" style="color: #fbbf24; text-decoration: none; font-weight: 600;"><i class="fas fa-sitemap me-1"></i><?= __('nav_sitemap') ?></a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="text-white fw-bold mb-3 text-uppercase" style="letter-spacing: 0.5px;"><?= __('footer_policies') ?></h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="index.php?c=home&a=terms" style="color: #cbd5e1; text-decoration: none;"><?= __('footer_terms') ?></a></li>
                    <li class="mb-2"><a href="index.php?c=home&a=privacy" style="color: #cbd5e1; text-decoration: none;"><?= __('footer_privacy') ?></a></li>
                    <li class="mb-2"><a href="index.php?c=home&a=refund" style="color: #cbd5e1; text-decoration: none;"><?= __('footer_refund') ?></a></li>
                    <li class="mb-2"><a href="index.php?c=user&a=points" style="color: #cbd5e1; text-decoration: none;"><?= __('footer_points_policy') ?></a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="text-white fw-bold mb-3 text-uppercase" style="letter-spacing: 0.5px;"><?= __('footer_customer_service') ?></h6>
                <p class="small mb-2" style="color: #e2e8f0;"><i class="fas fa-headset text-danger me-2"></i><?= __('footer_hotline') ?>: <strong class="text-white">1900 6868</strong></p>
                <p class="small mb-2" style="color: #e2e8f0;"><i class="fas fa-envelope text-danger me-2"></i><?= __('footer_email') ?>: <span class="text-white">support@cinebook.vn</span></p>
                <p class="small mb-0" style="color: #e2e8f0;"><i class="fas fa-clock text-danger me-2"></i><?= __('footer_working_hours') ?></p>
            </div>
        </div>

        <hr style="border-color: rgba(255, 255, 255, 0.15);" class="my-4">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small gap-2" style="color: #cbd5e1;">
            <p class="mb-0">&copy; <?= date('Y') ?> <?= __('footer_copyright') ?></p>
            <div class="mt-2 mt-sm-0 text-sm-end" style="color: #cbd5e1;">
                <i class="fas fa-map-marker-alt text-danger me-1"></i><?= __('footer_address') ?>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">

</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js">

</script>

<script src="assets/js/main.js?v=<?= file_exists(__DIR__ . '/../../assets/js/main.js') ? filemtime(__DIR__ . '/../../assets/js/main.js') : time() ?>
">
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const userAlerts = document.querySelectorAll('.alert-dismissible');
    userAlerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(function () {
                alert.remove();
            }, 600);
        }, 4000);
    });
});
</script>
</body>
</html>
