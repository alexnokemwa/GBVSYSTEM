<?php
/**
 * header  inclusion.
 */
renderpublicHeader();
?>
<!-- Navigation -->
<?php
/**
 * nav  inclusion.
 */
renderpublicNav();
?>
<main class="container py-5 mt-5">
    <!-- Header -->
    <header class="mb-5 text-center text-md-start">
        <div class="legal-badge mb-3 text-uppercase">Legal Clarity</div>
        <h1 class="display-4 fw-bolder text-primary mb-3">Terms of Service</h1>
        <p class="lead text-muted col-lg-7">Please read these terms carefully. We have designed them to be simple,
            supportive, and fair to everyone in our community.</p>
    </header>
    <div class="row g-5">
        <!-- Sidebar -->
        <aside class="col-md-3 d-none d-md-block">
            <div class="sticky-top" style="top: 100px;">
                <p class="small fw-bold text-uppercase text-muted mb-3 ls-wide">Quick Links</p>
                <nav class="nav flex-column">
                    <a class="sidebar-link active" href="#acceptance">Acceptance of Terms</a>
                    <a class="sidebar-link" href="#accounts">User Accounts</a>
                    <a class="sidebar-link" href="#reporting">Anonymous Reporting</a>
                    <a class="sidebar-link" href="#use">Acceptable Use</a>
                    <a class="sidebar-link" href="#privacy">Confidentiality</a>
                </nav>
            </div>
        </aside>
        <!-- Content -->
        <div class="col-md-9">
            <!-- Acceptance -->
            <section class="card p-4 border-start border-success border-4" id="acceptance">
                <div class="d-flex gap-3">
                    <div class="icon-box flex-shrink-0">
                        <span class="material-symbols-outlined"
                            style="font-variation-settings: 'FILL' 1;">handshake</span>
                    </div>
                    <div>
                        <h2 class="h4 fw-bold mb-3">Acceptance of Terms</h2>
                        <p class="text-muted mb-0">By using the GBV Support Kenya platform, you agree to follow these
                            guidelines. We are here to support you, and these rules ensure that our platform remains a
                            safe, effective space for everyone seeking help or reporting incidents.</p>
                    </div>
                </div>
            </section>
            <!-- Accounts -->
            <section class="card p-4 bg-light border" id="accounts">
                <h2 class="h4 fw-bold mb-3">User Accounts &amp; Registration</h2>
                <p class="text-muted mb-4">While many of our resources are public, certain reporting features may
                    require creating an account. You agree to provide accurate information to the best of your ability.
                </p>
                <div class="card p-3 border-0 bg-white d-flex flex-row align-items-center gap-3">
                    <span class="material-symbols-outlined text-primary">security</span>
                    <p class="small fw-medium text-muted mb-0">Your credentials are encrypted and stored with the
                        highest security standards.</p>
                </div>
            </section>
            <!-- Anonymous -->
            <section class="card p-4" id="reporting">
                <h2 class="h4 fw-bold text-success mb-3 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined">visibility_off</span> Anonymous Reporting
                </h2>
                <p class="text-muted mb-0">We respect your choice to remain anonymous. Our platform allows you to submit
                    reports without revealing your identity. However, please be aware that certain legal or medical
                    follow-ups may be limited if we do not have a way to reach you.</p>
            </section>
            <!-- Use -->
            <section class="card p-4 bg-light" id="use">
                <h2 class="h4 fw-bold mb-4">Acceptable Use</h2>
                <div class="d-flex gap-3 mb-3">
                    <span class="material-symbols-outlined text-success">check_circle</span>
                    <p class="text-muted mb-0">Use this platform for its intended purpose: seeking help, reporting GBV,
                        and accessing support resources.</p>
                </div>
                <div class="d-flex gap-3">
                    <span class="material-symbols-outlined text-danger">cancel</span>
                    <p class="text-muted mb-0">Do not submit false reports or use the platform to harass or intimidate
                        others.</p>
                </div>
            </section>
            <!-- Privacy -->
            <section class="card p-4 border-0" id="privacy"
                style="background-color: rgba(var(--bs-primary-rgb), 0.05);">
                <h2 class="h4 fw-bold text-primary mb-3">Confidentiality &amp; Privacy</h2>
                <p class="text-muted mb-4">Your privacy is our foundation. We use state-of-the-art encryption to protect
                    your reports. Our team of advocates is bound by strict confidentiality agreements.</p>
                <a class="text-primary fw-bold text-decoration-none small d-flex align-items-center gap-1"
                    href="<?= ROOT ?>/privacypolicy">
                    Read our Full Privacy Policy <span class="material-symbols-outlined fs-6">arrow_forward</span>
                </a>
            </section>
            <!-- Liability -->
            <section class="card p-4" id="liability">
                <h2 class="h4 fw-bold mb-3">Limitation of Liability</h2>
                <p class="text-muted mb-0">While we strive for 100% accuracy and availability, GBV Support Kenya is a
                    tool to assist you. In case of immediate life-threatening danger, always contact local emergency
                    services immediately.</p>
            </section>
            <!-- Changes -->
            <section class="card p-4 bg-light" id="changes">
                <h2 class="h4 fw-bold mb-3">Changes to Terms</h2>
                <p class="text-muted mb-0">We may update these terms to reflect new features or legal requirements. If
                    we make significant changes, we will notify you through the platform.</p>
            </section>
            <!-- Safe Exit -->
            <div
                class="safe-exit-banner mt-5 d-flex flex-column flex-md-row align-items-center justify-content-between gap-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="material-symbols-outlined text-danger display-6">exit_to_app</span>
                    <div>
                        <h3 class="h5 fw-bold mb-1">Need to leave quickly?</h3>
                        <p class="small mb-0 opacity-75">Clicking 'Safe Exit' will immediately redirect you to a neutral
                            page.</p>
                    </div>
                </div>
                <button class="btn btn-danger-custom shadow">Safe Exit Now</button>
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