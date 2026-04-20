<?php
/**
 * header  inclusion.
 */
renderpublicHeader();
?>
<!-- Navbar -->
<?php
/**
 * nav  inclusion.
 */
renderpublicNav();
?>
<!-- Hero Section -->
<header class="hero-section">
    <div class="container text-center text-md-start">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge-privacy"><?= __('privacy_policy', 'Privacy Policy') ?></span>
                <h1 class="display-4 fw-extrabold mb-3">
                    <?= __('privacy_hero_title', 'Your safety and confidentiality are our top priority') ?></h1>
                <p class="lead text-muted mb-0">
                    <?= __('privacy_hero_desc', 'At GBV Support Kenya, we understand that seeking help requires immense trust. This policy outlines how we handle your information with the highest standards of digital sanctuary and legal protection.') ?>
                </p>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <img alt="Privacy Illustration" class="img-fluid rounded-4 shadow-sm"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAlsspM8CwtQzFGEFOjNAKY8zssFPp-G5TkK2g9zjwv-MvHQVa6uwwOGIFZSsHmFe3_Zn18GI4VE4SUjYeTu-i7KqxMSucNQTCoQM7sr12Vna6q0eSJccVfgqS9yQVwz4QJY470iP6uCtfaQLZxMiXmp3wyfH8Q8wZeMJs28eHEuhzRQDM_Mi2wAEiFdvCHBTw7_G-N0hWXDwIZTVfOtMQ0JSj6aq1E3whXzZVuIatQ0QNscyo37sLw4evQIZWKKNdKPp3u8l2cgPGc" />
            </div>
        </div>
    </div>
</header>
<!-- Main Content Area -->
<main class="container pb-5">
    <div class="row">
        <!-- Main cards -->
        <div class="col-lg-10 mx-auto">
            <!-- Introduction -->
            <div class="card p-4 p-md-5" id="introduction">
                <div class="card-body">
                    <h2 class="section-title h3">
                        <span class="material-symbols-outlined accent-icon">favorite</span>
                        <?= __('intro_title', 'Introduction') ?>
                    </h2>
                    <p><?= __('intro_desc1', 'This Privacy Policy describes how GBV Support Kenya collects, uses, and protects your personal information when you use our platform. Our mission is to provide a safe space for survivors of gender-based violence (GBV) to report incidents, access resources, and find support without fear.') ?>
                    </p>
                    <p class="mb-0">
                        <?= __('intro_desc2', 'We are committed to transparency. This policy is written in simple language because we believe you deserve to understand exactly what happens to the data you share with us.') ?>
                    </p>
                </div>
            </div>
            <div class="row">
                <!-- Information We Collect -->
                <div class="col-md-6">
                    <div class="card p-4 h-100" id="collection">
                        <div class="card-body">
                            <h3 class="section-title h5">
                                <span class="material-symbols-outlined accent-icon">database</span>
                                <?= __('info_collect_title', 'Information We Collect') ?>
                            </h3>
                            <ul class="list-unstyled">
                                <li class="mb-3 d-flex align-items-start">
                                    <span class="material-symbols-outlined text-success me-2">check_circle</span>
                                    <span><?= __('info_collect_item1', 'Anonymous metadata for platform optimization.') ?></span>
                                </li>
                                <li class="mb-3 d-flex align-items-start">
                                    <span class="material-symbols-outlined text-success me-2">check_circle</span>
                                    <span><?= __('info_collect_item2', 'Contact details (only if you choose to provide them).') ?></span>
                                </li>
                                <li class="d-flex align-items-start">
                                    <span class="material-symbols-outlined text-success me-2">check_circle</span>
                                    <span><?= __('info_collect_item3', 'Incident reports (encrypted and pseudonymized).') ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- How We Use Information -->
                <div class="col-md-6">
                    <div class="card p-4 h-100" id="usage">
                        <div class="card-body">
                            <h3 class="section-title h5">
                                <span class="material-symbols-outlined accent-icon">hub</span>
                                <?= __('how_use_info_title', 'How We Use Your Info') ?>
                            </h3>
                            <ul class="list-unstyled">
                                <li class="mb-3 d-flex align-items-start">
                                    <span class="material-symbols-outlined text-success me-2">check_circle</span>
                                    <span><?= __('how_use_item1', 'To facilitate emergency response services.') ?></span>
                                </li>
                                <li class="mb-3 d-flex align-items-start">
                                    <span class="material-symbols-outlined text-success me-2">check_circle</span>
                                    <span><?= __('how_use_item2', 'To improve support resources and legal advice.') ?></span>
                                </li>
                                <li class="d-flex align-items-start">
                                    <span class="material-symbols-outlined text-success me-2">check_circle</span>
                                    <span><?= __('how_use_item3', 'For non-identifiable statistical reporting.') ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Data Security & Anonymity -->
            <div class="card p-4 p-md-5 bg-primary text-white" id="security">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="section-title h3">
                                <span class="material-symbols-outlined text-white">security</span>
                                <?= __('security_anonymity_title', 'Data Security & Anonymity') ?>
                            </h2>
                            <p class="mb-4 opacity-90">
                                <?= __('security_anonymity_desc', 'We utilize military-grade end-to-end encryption for all incident reports. Your data is fragmented across secure servers so that no single piece of information can be used to identify you without your explicit consent.') ?>
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <span
                                    class="badge bg-white text-primary rounded-pill px-3 py-2"><?= __('encrypted', 'End-to-End Encryption') ?></span>
                                <span
                                    class="badge bg-white text-primary rounded-pill px-3 py-2"><?= __('zero_log_policy', 'Zero-Log Policy') ?></span>
                                <span
                                    class="badge bg-white text-primary rounded-pill px-3 py-2"><?= __('mfa_auth', 'Multi-Factor Auth') ?></span>
                            </div>
                        </div>
                        <div class="col-md-4 text-center d-none d-md-block">
                            <span class="material-symbols-outlined display-1 opacity-25">encrypted</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- Data Retention -->
                <div class="col-md-6">
                    <div class="card p-4 h-100" id="retention">
                        <div class="card-body">
                            <h3 class="section-title h5"><?= __('data_retention_title', 'Data Retention') ?></h3>
                            <p class="text-muted mb-0">
                                <?= __('data_retention_desc', 'We only keep your data for as long as necessary to provide requested services. Inactive reports are purged after 24 months unless legal proceedings require a longer hold. You may request immediate deletion at any time.') ?>
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Your Rights -->
                <div class="col-md-6">
                    <div class="card p-4 h-100" id="rights">
                        <div class="card-body">
                            <h3 class="section-title h5"><?= __('your_rights_title', 'Your Rights') ?></h3>
                            <p class="text-muted mb-0">
                                <?= __('your_rights_desc', 'You have the right to access your data, correct inaccuracies, and withdraw consent. You also have the "Right to be Forgotten," allowing you to wipe all traces of your identity from our systems with a single request.') ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Contact Section -->
            <div class="card p-4 p-md-5 text-center bg-light" id="contact">
                <div class="card-body">
                    <h2 class="h3 fw-bold mb-3"><?= __('privacy_concerns_title', 'Privacy Concerns?') ?></h2>
                    <p class="text-muted mb-4 mx-auto" style="max-width: 600px;">
                        <?= __('privacy_concerns_desc', 'Our dedicated Privacy Advocacy Team is here to listen and assist with any questions regarding your data safety and anonymity.') ?>
                    </p>
                    <button onclick="location.href='<?= ROOT ?>/contactus'"
                        class="btn btn-green shadow-sm d-inline-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">mail</span>
                        <?= __('contact_privacy_support', 'Contact Privacy Support') ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>
<!-- Footer -->
<?php
/**
 *footer inclusion.
 */
renderpublicFooter();
?>