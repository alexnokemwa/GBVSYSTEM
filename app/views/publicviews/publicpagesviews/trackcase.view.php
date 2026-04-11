<?php
/**
 * header  inclusion.
 */
renderpublicHeader();
?>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-md navbar-custom sticky-top">
<div class="container py-2">
<a class="navbar-brand fw-bold text-primary" href="#" style="font-size: 1.25rem;">GBV Support Kenya</a>
<button class="navbar-toggler" data-bs-target="#navbarNav" data-bs-toggle="collapse" type="button">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="navbarNav">
<ul class="navbar-nav mx-auto">
<?php
/**
 * nav  inclusion.
 */
renderpublicNav();
?>
</ul>
<button class="btn btn-primary-custom">Login</button>
</div>
</div>
</nav>
<!-- Main Content -->
<main class="container py-5" style="max-width: 960px;">
<!-- Header -->
<header class="text-center mb-5">
<h1 class="display-5 fw-bolder mb-3">Track Your Case</h1>
<p class="text-muted fs-5 mx-auto" style="max-width: 600px;">
                Enter your secure case number below to view the current status and historical updates of your report.
            </p>
<div class="mt-5">
<div class="search-bar-container">
<div class="ps-3 d-flex align-items-center text-muted">
<span class="material-symbols-outlined">search</span>
</div>
<input class="form-control" placeholder="Enter your Case Number (e.g. GBV-2026-00123)" type="text"/>
<button class="track-btn">
                        Track <span class="material-symbols-outlined fs-6">arrow_forward</span>
</button>
</div>
</div>
</header>
<!-- Case Dashboard -->
<div class="row g-4 mb-4">
<!-- Left Side: Status -->
<div class="col-lg-8">
<div class="card-custom h-100">
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
<div>
<div class="text-uppercase fw-bold text-primary small tracking-widest mb-1" style="letter-spacing: 0.1em;">Active Investigation</div>
<h2 class="h4 fw-bold mb-0">GBV-2026-00123</h2>
</div>
<div class="badge-progress">
<span class="dot-pulse"></span>
                            In Progress
                        </div>
</div>
<div class="mb-4">
<div class="d-flex justify-content-between small fw-bold text-muted mb-2">
<span>Overall Progress</span>
<span>75% Complete</span>
</div>
<div class="progress progress-bar-custom">
<div aria-valuemax="100" aria-valuemin="0" aria-valuenow="75" class="progress-bar progress-fill" role="progressbar" style="width: 75%"></div>
</div>
</div>
<div class="row g-3">
<div class="col-sm-6">
<div class="info-box">
<div class="small text-muted mb-1">Date Reported</div>
<div class="fw-bold">Oct 12, 2024</div>
</div>
</div>
<div class="col-sm-6">
<div class="info-box">
<div class="small text-muted mb-1">Assigned Officer</div>
<div class="fw-bold">Det. Sarah J.</div>
</div>
</div>
</div>
</div>
</div>
<!-- Right Side: Help & Security -->
<div class="col-lg-4">
<div class="d-flex flex-column gap-4 h-100">
<div class="help-card">
<div class="position-relative z-1">
<h3 class="h6 fw-bold mb-2">Need Immediate Help?</h3>
<p class="small opacity-75 mb-4">Our national helpline is available 24/7 for emergency support.</p>
<button class="btn btn-call">Call 1195 Now</button>
</div>
<span class="material-symbols-outlined bg-icon">support_agent</span>
</div>
<div class="info-box border border-light-subtle bg-white p-4">
<div class="d-flex align-items-center gap-2 mb-2">
<span class="material-symbols-outlined text-success" style="font-variation-settings: 'FILL' 1;">verified_user</span>
<h4 class="h6 fw-bold mb-0">Secure &amp; Private</h4>
</div>
<p class="small text-muted mb-0">
                            Your tracking data is encrypted. Only authorized personnel and you can view these updates.
                        </p>
</div>
</div>
</div>
</div>
<!-- Timeline Section -->
<div class="card-custom mt-2">
<h3 class="h5 fw-bold mb-5 d-flex align-items-center gap-2">
<span class="material-symbols-outlined text-primary">history</span>
                Case Updates
            </h3>
<div class="timeline-container">
<!-- Timeline Item 1 -->
<div class="timeline-item">
<div class="timeline-marker">
<span class="material-symbols-outlined text-white" style="font-size: 12px; font-weight: 700;">check</span>
</div>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-2">
<div>
<h4 class="h6 fw-bold mb-1">Support Services Contacted</h4>
<p class="small text-muted mb-0">Counseling referral sent to the local support center. A caseworker will reach out within 24 hours.</p>
</div>
<div class="time-badge">Today, 10:45 AM</div>
</div>
</div>
<!-- Timeline Item 2 -->
<div class="timeline-item">
<div class="timeline-marker">
<span class="material-symbols-outlined text-white" style="font-size: 12px; font-weight: 700;">check</span>
</div>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-2">
<div>
<h4 class="h6 fw-bold mb-1">Assigned to Officer</h4>
<p class="small text-muted mb-0">Case has been formally assigned to Detective Sarah J. from the Gender-Based Violence Unit.</p>
</div>
<div class="time-badge">Oct 14, 2:30 PM</div>
</div>
</div>
<!-- Timeline Item 3 -->
<div class="timeline-item">
<div class="timeline-marker">
<span class="material-symbols-outlined text-white" style="font-size: 12px; font-weight: 700;">check</span>
</div>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-2">
<div>
<h4 class="h6 fw-bold mb-1">Report Received</h4>
<p class="small text-muted mb-0">Your online report was successfully submitted and logged in our secure system.</p>
</div>
<div class="time-badge">Oct 12, 11:15 AM</div>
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