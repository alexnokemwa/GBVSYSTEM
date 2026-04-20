<footer class="footer">
    <div class="container">
        <div class="row align-items-center gy-4 text-center text-md-start">
            <div class="col-md-4">
                <h5 class="text-primary fw-bold mb-2"><?= __('brand_name', 'GBV Support Kenya') ?></h5>
                <p class="small text-muted mb-0">
                    <?= __('footer_copyright', '© 2024 GBV Support Kenya. Confidential and Secure.') ?>
                </p>
            </div>
            <div class="col-md-5">
                <div class="d-flex flex-wrap justify-content-center gap-4">
                    <a class="text-primary fw-bold text-decoration-underline small"
                        href="tel:1195"><?= __('national_gbv_helpline', 'National GBV Helpline: 1195') ?></a>
                    <a class="text-muted fw-medium text-decoration-none small"
                        href="<?= ROOT ?>/privacypolicy"><?= __('privacy_policy', 'Privacy Policy') ?></a>
                    <a class="text-muted fw-medium text-decoration-none small"
                        href="<?= ROOT ?>/termsofservice"><?= __('terms_of_service', 'Terms of Service') ?></a>
                    <a class="text-muted fw-medium text-decoration-none small"
                        href="<?= ROOT ?>/contactus"><?= __('contact_us', 'Contact Us') ?></a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="d-flex justify-content-center justify-content-md-end gap-3 text-secondary">
                    <span class="material-symbols-outlined opacity-50">security</span>
                    <span class="material-symbols-outlined opacity-50">gavel</span>
                </div>
            </div>
        </div>
    </div>
</footer>
<?php
use app\models\Session;
$session = new Session();

?>
<?php if (!$session->isLoggedIn()): ?>
    <!-- Floating Emergency Exit -->
    <div class="emergency-exit">
        <button class="btn btn-emergency" onclick="emergencyExit()">
            <span class="material-symbols-outlined">logout</span>
            <span><?= __('emergency_exit_btn', 'Emergency Exit') ?></span>
        </button>
    </div>

    <script>
        function emergencyExit() {
            // Replaces current history state so the back button won't return to the GBV site
            window.location.replace("https://www.google.com");
        }

        // Optionally map the Escape key to trigger the emergency exit
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                emergencyExit();
            }
        });
    </script>
<?php endif; ?>
<!-- Bootstrap 5 JS Bundle -->
<script crossorigin="anonymous" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>