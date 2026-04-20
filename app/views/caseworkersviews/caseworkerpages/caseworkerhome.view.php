<?php
// reader caseworker header
rendercaseworkerHeader();
?>
<!-- Navigation -->
<?php
rendercaseworkerTopNavnotsignedin();
?>
<!-- Hero Section -->
<section class="hero-section mt-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="d-flex gap-2 mb-4">
                    <span
                        class="badge badge-pill badge-confidential"><?= __('fully_confidential', 'Fully Confidential') ?></span>
                    <span
                        class="badge badge-pill badge-encrypted"><?= __('end_to_end_encrypted', 'End-to-End Encrypted') ?></span>
                </div>
                <h1 class="display-4 mb-4"><?= __('caseworker_welcome_title', 'Welcome to GBV caseworker support Kenya') ?></h1>
                <p class="lead mb-5 text-secondary" style="line-height: 1.8;">
                    <?= __('caseworker_hero_desc', 'Join our secure network to provide professional support. the gbv support system is designed to protect, guide, and empower survivors register as a professional under an organization or register organization as an administrator.') ?>
                </p>
                <div class="d-flex gap-3">
                    <a class="col-12 btn btn-primary btn-lg px-5" href="#caseworkerregistration"><?= __('get_help_now', 'Get Help Now') ?></a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image-container">
                    <img alt="Sanctuary Office" class="img-fluid"
                        data-alt="minimalist and calm professional therapy office with soft natural lighting and warm wood accents to evoke serenity"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBOHtig68UnlUtnYXlhgyJz1Ucv7X7WKom_Mvc28qStD0OE2ikTilr0lJF0TxxlKrJhQcNJ-k9mU_toScJDS7jBwSFw02E6dPGt0nxTO6lOmJIocyTWHm5qZUY-YdWltOJfwly9tgMst07HGvnspZdJ2wGzoB_sJdCfnqzJBlfkLwuXMYijcELcUrAu2TmJspcc5KhmJiNJ4J6CkDTDr2DPKx5sibEqv6-2ECJ8ipto6Vc1kBL9RoFxLU1NRyvP6Ip0TbJznNmSkOSX" />
                </div>
            </div>
        </div>
    </div>
</section>
<!-- CTA Cards Bento -->
<section class="py-5 my-5" id="caseworkerregistration">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="bento-card">
                    <div class="mb-4">
                        <span class="material-symbols-outlined p-3 rounded-circle bg-primary-subtle text-primary"
                            style="font-size: 2rem;">person</span>
                    </div>
                    <h3><?= __('individual_signup_title', 'Sign Up as an Individual') ?></h3>
                    <p class="text-muted mb-4">
                        <?= __('individual_signup_desc', 'Become a verified partner in our mission to provide safety and . Register to access our secure resource distribution network.') ?>
                    </p>
                    <a class="btn btn-primary w-100"
                        href="<?= ROOTCASEWORKERS ?>/caseworkerindividualsignup"><?= __('create_account', 'Create Account') ?></a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="bento-card" style="background-color: var(--surface-container-low);">
                    <div class="mb-4">
                        <span class="material-symbols-outlined p-3 rounded-circle bg-success-subtle text-success"
                            style="font-size: 2rem;">corporate_fare</span>
                    </div>
                    <h3><?= __('org_signup_title', 'Sign Up as an Organization') ?></h3>
                    <p class="text-muted mb-4">
                        <?= __('org_signup_desc', 'For NGOs, Hospitals, and Law Enforcement. Partner with us to streamline your case management and victim support.') ?>
                    </p>
                    <a class="btn btn-secondary-custom w-100"
                        href="<?= ROOTCASEWORKERS ?>/caseworkerorganizationsignup"><?= __('register_organization', 'Register Organization') ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Trust Badges Section -->
<section class="container mb-5">
    <div class="trust-section">
        <div class="container text-center">
            <h6 class="text-primary fw-bold mb-5 ls-widest" style="letter-spacing: 0.2em;">
                <?= __('secure_confidential', 'SECURE & CONFIDENTIAL') ?>
            </h6>
            <div class="row g-5">
                <div class="col-6 col-lg-3">
                    <span class="material-symbols-outlined trust-icon">encrypted</span>
                    <h5 class="fw-bold"><?= __('data_encryption', 'Data Encryption') ?></h5>
                    <p class="small text-muted"><?= __('military_grade_protection', 'Military-grade protection') ?></p>
                </div>
                <div class="col-6 col-lg-3">
                    <span class="material-symbols-outlined trust-icon">visibility_off</span>
                    <h5 class="fw-bold"><?= __('private_reporting', 'Private Reporting') ?></h5>
                    <p class="small text-muted"><?= __('identity_shielded_default', 'Identity shielded by default') ?>
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <span class="material-symbols-outlined trust-icon">admin_panel_settings</span>
                    <h5 class="fw-bold"><?= __('legal_protection_dash', 'Legal Protection') ?></h5>
                    <p class="small text-muted"><?= __('verified_legal_guidance', 'Verified legal guidance') ?></p>
                </div>
                <div class="col-6 col-lg-3">
                    <span class="material-symbols-outlined trust-icon">support_agent</span>
                    <h5 class="fw-bold"><?= __('response_24_7', '24/7 Response') ?></h5>
                    <p class="small text-muted"><?= __('immediate_crisis_support', 'Immediate crisis support') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Footer -->
<footer class="footer">
    <div class="container">

        <div class="row align-items-center">
            <div class="col-md-4 text-center text-md-start">
                <p class="small text-muted mb-0">
                    <?= __('copyright_text', '© 2026 GBV Support Kenya. The Digital Sanctuary.') ?></p>
            </div>
            <div class="col-md-4 text-center ">
                <a class="small text-muted mb-0" href="#"><?= __('privacy_policy', 'Privacy Policy') ?></a>
                <a class="small text-muted mb-0" href="#"><?= __('terms_of_service', 'Terms of Service') ?></a>
            </div>
            <div class="col-md-4 text-center text-md-end">
                <div class="d-flex justify-content-center justify-content-md-end gap-3 mt-3 mt-md-0">

                    <a class="text-muted" href="#"><span class="material-symbols-outlined">public</span></a>
                    <a class="text-muted" href="#"><span class="material-symbols-outlined">mail</span></a>
                </div>
            </div>
        </div>
    </div>
</footer>
<?php

rendercaseworkerFooter();
?>