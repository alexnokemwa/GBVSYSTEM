<?php
/**
 * header  inclusion.
 */
renderpublicHeader();
?>
<!-- Top Navbar -->
<?php
/**
 * nav  inclusion.
 */
renderpublicNav();
?>
<main>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="display-3 fw-bold mb-4"><?= __('about_title', 'About GBV Support Kenya') ?></h1>
                    <p class="lead text-muted mb-0">
                        <?= __('about_desc', 'Empowering survivors with safe, confidential, and fast help. We are dedicated to providing a secure digital sanctuary for those seeking justice and healing.') ?>
                    </p>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <img alt="Supportive team" class="img-fluid rounded-4 shadow"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBn_0Z5LgdEOt-fwyOCYAzqEya8iA_vuwJRh-uCarIOl0zBCOXfAXRqk1NXgegPqpBSnV3OzL5Zx67QBd2mS8F49T3cBCx2fpCXtxf6xKZU_1GeDioHF92w2CGdxKpuZg2j0vmazSYNVCb15iZ9cM87HBKCypgJkwkG8eYu1zD_pG8LpnVjlK1b9RxRSRvKS47SVJLZtrRX56_iksJyr16wArp2smKnkEMUxFC72xshCcYkUkMpmXWUgFbKvcedRm86vNdEGOHL0rLI" />
                </div>
            </div>
        </div>
    </section>
    <!-- Mission Statement -->
    <section class="py-5">
        <div class="container">
            <div class="card mission-card p-4 p-md-5 text-center">
                <div class="card-body">
                    <h2 class="fst-italic fw-normal mb-0">
                        <?= __('mission_title', '"Our mission is to make reporting gender-based violence simple, anonymous, and effective."') ?>
                    </h2>
                </div>
            </div>
        </div>
    </section>
    <!-- Why We Exist -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h3 class="fw-bold"><?= __('why_we_exist', 'Why We Exist') ?></h3>
                <div class="bg-primary mx-auto" style="height: 3px; width: 60px;"></div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <div class="mb-3"><span class="material-symbols-outlined">visibility_off</span></div>
                        <h4 class="h5 fw-bold"><?= __('breaking_silence_title', 'Breaking the Silence') ?></h4>
                        <p class="text-muted">
                            <?= __('breaking_silence_desc', 'Many survivors fear social stigma. We provide a space where your voice is heard without your identity being compromised.') ?>
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <div class="mb-3"><span class="material-symbols-outlined">timer</span></div>
                        <h4 class="h5 fw-bold"><?= __('immediate_response_title', 'Immediate Response') ?></h4>
                        <p class="text-muted">
                            <?= __('immediate_response_desc', 'Traditional systems can be slow. Our platform bridges the gap, connecting you to help in real-time when it matters most.') ?>
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <div class="mb-3"><span class="material-symbols-outlined">shield_with_heart</span></div>
                        <h4 class="h5 fw-bold"><?= __('safety_title', 'End-to-End Safety') ?></h4>
                        <p class="text-muted">
                            <?= __('safety_desc_about', 'From reporting to resolution, every step is guarded by encryption and compassionate professional oversight.') ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- How It Works -->
    <section class="py-5 bg-white bg-opacity-50">
        <div class="container">
            <div class="text-center mb-5">
                <h3 class="fw-bold"><?= __('how_it_works', 'How It Works') ?></h3>
                <p class="text-muted">
                    <?= __('how_it_works_subtitle', 'A simple four-step journey to justice and support.') ?></p>
            </div>
            <div class="row g-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100 p-4 text-center border-0 bg-white">
                        <div class="step-number mx-auto">1</div>
                        <h5 class="fw-bold"><?= __('step_report', 'Report') ?></h5>
                        <p class="small text-muted mb-0">
                            <?= __('step_report_desc', 'Fill out our secure, guided form completely anonymously.') ?>
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100 p-4 text-center border-0 bg-white">
                        <div class="step-number mx-auto">2</div>
                        <h5 class="fw-bold"><?= __('step_secure_storage', 'Secure Storage') ?></h5>
                        <p class="small text-muted mb-0">
                            <?= __('step_secure_storage_desc', 'Data is encrypted and safely locked in our secure vault.') ?>
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100 p-4 text-center border-0 bg-white">
                        <div class="step-number mx-auto">3</div>
                        <h5 class="fw-bold"><?= __('step_case_assignment', 'Case Assignment') ?></h5>
                        <p class="small text-muted mb-0">
                            <?= __('step_case_assignment_desc', 'A dedicated advocate is assigned to guide your case.') ?>
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100 p-4 text-center border-0 bg-white">
                        <div class="step-number mx-auto">4</div>
                        <h5 class="fw-bold"><?= __('step_resolution', 'Resolution') ?></h5>
                        <p class="small text-muted mb-0">
                            <?= __('step_resolution_desc', 'Ongoing legal, medical, and mental health support.') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Trust & Impact -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="stat-box shadow-sm">
                        <div class="display-5 fw-bold text-primary">10,000+</div>
                        <div class="text-uppercase tracking-wider small fw-bold text-muted">
                            <?= __('stat_reports_handled', 'Reports Handled') ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box shadow-sm">
                        <div class="display-5 fw-bold text-primary">24/7</div>
                        <div class="text-uppercase tracking-wider small fw-bold text-muted">
                            <?= __('stat_helpline_access', 'Helpline Access') ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box shadow-sm">
                        <div class="display-5 fw-bold text-primary">AES-256</div>
                        <div class="text-uppercase tracking-wider small fw-bold text-muted">
                            <?= __('stat_encryption', 'Encryption') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Final CTA -->
    <section class="py-5 text-center">
        <div class="container py-4">
            <h3 class="fw-bold mb-3"><?= __('cta_ready', 'Ready to take the first step?') ?></h3>
            <p class="lead text-muted mb-5">
                <?= __('cta_ready_desc', 'We are here to listen, support, and protect. Your safety is our only priority.') ?>
            </p>
            <div class="d-grid d-sm-flex justify-content-center gap-3">
                <button onclick="location.href='reportcase'"
                    class="btn btn-success btn-lg rounded-pill px-5 py-3 fw-bold"><?= __('report_now_anon', 'Report Now (Anonymous)') ?></button>
                <button onclick="location.href='trackcase'"
                    class="btn btn-outline-primary btn-lg rounded-pill px-5 py-3 fw-bold"><?= __('track_your_case', 'Track Your Case') ?></button>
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