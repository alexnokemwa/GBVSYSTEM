<?php

use app\models\Session;
$caseworkerses = new Session();
?>
<?php if (!$caseworkerses->isLoggedIn()): ?>
    <footer class="bg-light py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    © 2024
                    <?= __('digital_sanctuary_tagline', 'Digital Sanctuary. Atmospheric Professionalism for Care.') ?>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <nav class="d-flex justify-content-center justify-content-md-end gap-4">
                        <a class="text-muted text-decoration-none"
                            href="#"><?= __('privacy_policy', 'Privacy Policy') ?></a>
                        <a class="text-muted text-decoration-none"
                            href="#"><?= __('terms_of_service', 'Terms of Service') ?></a>
                        <a class="text-muted text-decoration-none"
                            href="#"><?= __('agency_support', 'Agency Support') ?></a>
                    </nav>
                </div>
            </div>
        </div>
    </footer>
<?php else: ?>
    <!-- Footer -->
    <footer class="footer-section mt-5">
        <div class="container-fluid px-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
                <div class="d-flex align-items-center gap-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-success rounded-circle" style="width: 8px; height: 8px;"></div>
                        <span class="text-uppercase fw-bold text-muted"
                            style="font-size: 10px;"><?= __('system_operational', 'System Operational') ?></span>
                    </div>
                    <span class="text-uppercase fw-bold opacity-50" style="font-size: 10px;">v4.2.0-secure</span>
                </div>
                <div class="text-uppercase fw-bold text-muted text-center" style="font-size: 10px;">
                    © 2026 THE GBV SYSTEM. ALL RIGHTS RESERVED.
                </div>
                <div class="d-flex gap-4">
                    <a class="text-decoration-none text-primary text-uppercase fw-bold" href="#"
                        style="font-size: 10px;"><?= __('privacy_policy', 'Privacy Policy') ?></a>
                    <a class="text-decoration-none text-primary text-uppercase fw-bold" href="#"
                        style="font-size: 10px;"><?= __('security_protocols', 'Security Protocols') ?></a>
                </div>
            </div>
        </div>
    </footer>
<?php endif; ?>
<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>