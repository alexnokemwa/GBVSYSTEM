<?php
/**
 * header  inclusion.
 */
renderpublicHeader();
?>
<?php
/**
 * nav  inclusion.
 */
renderpublicNav();
?>
<main>
    <!-- Hero Section -->
    <section class="py-5 py-md-5 mt-md-5 mb-5">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <div class="hero-badge mb-4"><?= __('secure_help', 'Secure & Help for Survivors') ?></div>
                    <h1 class="display-1 fw-black text-on-surface mb-4 tracking-tighter">
                        <?= __('hero_title', 'You Are Not <span class="text-primary fst-italic">Alone</span>') ?>
                    </h1>
                    <p class="lead text-on-surface-variant fw-medium mb-5 col-xl-10">
                        <?= __('hero_subtitle', 'Report safely and anonymously. Access the support you deserve in a space designed for your protection.') ?>
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3 mb-5">
                        <a href="<?= ROOT ?>/reportcase"
                            class="btn btn-report-anon d-flex align-items-center justify-content-center gap-2">
                            <span class="material-symbols-outlined">shield_with_heart</span>
                            <?= __('report_now_anon', 'Report Now (Anonymous)') ?>
                        </a>
                        <a href="<?= ROOT ?>/signup"
                            class="btn btn-register-report d-flex align-items-center justify-content-center gap-2">
                            <span class="material-symbols-outlined">person_add</span>
                            <?= __('register_report', 'Register & Report') ?>
                        </a>
                    </div>
                    <div class="d-flex flex-wrap gap-4 border-top pt-4 border-light-subtle">
                        <div class="d-flex align-items-center gap-2 small fw-bold text-on-surface-variant">
                            <span class="material-symbols-outlined text-secondary"
                                style="font-variation-settings: 'FILL' 1;">verified_user</span>
                            <?= __('confidential', 'Confidential') ?>
                        </div>
                        <div class="d-flex align-items-center gap-2 small fw-bold text-on-surface-variant">
                            <span class="material-symbols-outlined text-secondary"
                                style="font-variation-settings: 'FILL' 1;">support_agent</span>
                            <?= __('support_24_7', '24/7 Support') ?>
                        </div>
                        <div class="d-flex align-items-center gap-2 small fw-bold text-on-surface-variant">
                            <span class="material-symbols-outlined text-secondary"
                                style="font-variation-settings: 'FILL' 1;">lock</span>
                            <?= __('encrypted', 'End-to-End Encrypted') ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block position-relative">
                    <div class="hero-img-container">
                        <img alt="Person in a peaceful setting" class="w-100 h-100 object-fit-cover"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBtpixVPpWxiYVuQs-_Yu909HDJTLXx-Ca2b0PLlRAQ12ewoOAy4Zz2aHOcJHNzRf5iR4sp9_-MMIr_d7w2usIJFaYXeI9XTzgMF-Ro6Em2aEOq6A7jCk4XbBfsWA7GdZDQGJwpG0w8BYVmSKP6H7vdDo99yyrhCqHE_bt3lODelW8P_9c3o4qG1Szr81E5TQKRt5jRdsex06UIsxeoDjTncbfolTSaJSIC17PuxkT_SmVHgpIF7cfIFjcqQtPSo104uccmlK1yzJdX" />
                        <div class="hero-img-overlay"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Process Section -->
    <section class="process-section">
        <div class="container">
            <div class="text-center mb-5 pb-3">
                <h2 class="display-5 fw-bold mb-3"><?= __('how_it_works', 'How It Works') ?></h2>
                <p class="text-on-surface-variant fw-medium mx-auto" style="max-width: 600px;">
                    <?= __('process_subtitle', 'Our streamlined process is built with your safety as the highest priority.') ?>
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-icon-bg" style="background-color: rgba(0, 93, 172, 0.1);">
                            <span class="material-symbols-outlined text-primary fs-2">edit_document</span>
                        </div>
                        <h3 class="h4 fw-bold mb-3"><?= __('step1_title', '1. Submit Report') ?></h3>
                        <p class="text-on-surface-variant mb-4">
                            <?= __('step1_desc', 'Provide details of the incident through our encrypted form. You choose how much information to share.') ?>
                        </p>
                        <div class="text-primary small fw-bold d-flex align-items-center gap-2">
                            <?= __('secure_submission', 'SECURE SUBMISSION') ?> <span
                                class="material-symbols-outlined fs-6">lock</span>
                        </div>
                        <span class="material-symbols-outlined bg-pattern-icon">description</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-icon-bg" style="background-color: rgba(145, 249, 144, 0.15);">
                            <span class="material-symbols-outlined text-secondary fs-2">key</span>
                        </div>
                        <h3 class="h4 fw-bold mb-3"><?= __('step2_title', '2. Get Case ID') ?></h3>
                        <p class="text-on-surface-variant mb-4">
                            <?= __('step2_desc', 'Receive a unique, anonymous code. This is your only access key—keep it safe to check updates later.') ?>
                        </p>
                        <div class="text-secondary small fw-bold d-flex align-items-center gap-2">
                            <?= __('anonymity_guaranteed', 'ANONYMITY GUARANTEED') ?> <span
                                class="material-symbols-outlined fs-6">incognito</span>
                        </div>
                        <span class="material-symbols-outlined bg-pattern-icon">fingerprint</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-icon-bg" style="background-color: rgba(80, 94, 104, 0.1);">
                            <span class="material-symbols-outlined text-muted fs-2">monitoring</span>
                        </div>
                        <h3 class="h4 fw-bold mb-3"><?= __('step3_title', '3. Track Progress') ?></h3>
                        <p class="text-on-surface-variant mb-4">
                            <?= __('step3_desc', 'Stay updated on investigations and available support. Connect with professional advocates securely.') ?>
                        </p>
                        <div class="text-muted small fw-bold d-flex align-items-center gap-2">
                            <?= __('real_time_updates', 'REAL-TIME UPDATES') ?> <span
                                class="material-symbols-outlined fs-6">update</span>
                        </div>
                        <span class="material-symbols-outlined bg-pattern-icon">track_changes</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Trust/CTA Section -->
    <section class="py-5 my-5">
        <div class="container">
            <div class="cta-card">
                <div class="cta-accent"></div>
                <div class="row align-items-center g-5 position-relative">
                    <div class="col-lg-7">
                        <h2 class="display-4 fw-bold mb-4"><?= __('safety_priority', 'Your safety is our priority.') ?>
                        </h2>
                        <p class="lead mb-5 opacity-75 fw-medium">
                            <?= __('safety_desc', 'We are committed to providing a secure, dignified experience for every survivor. No judgment, just support.') ?>
                        </p>
                        <a href="tel:1195"
                            class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-black text-primary shadow-lg border-0">
                            <?= __('emergency_call', 'Emergency? Call 1195 Now') ?>
                        </a>
                    </div>
                    <div class="col-lg-5">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="stat-card">
                                    <div class="display-6 fw-black">100%</div>
                                    <div class="small text-uppercase fw-bold opacity-75 tracking-widest">
                                        <?= __('confidential', 'Confidential') ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-card">
                                    <div class="display-6 fw-black">24h</div>
                                    <div class="small text-uppercase fw-bold opacity-75 tracking-widest">
                                        <?= __('turnaround', 'Turnaround') ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="stat-card d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined">verified</span>
                                    <span
                                        class="small fw-bold"><?= __('government_accredited', 'Government Accredited System') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php
/**
 *footer inclusion.
 */
renderpublicFooter();
?>