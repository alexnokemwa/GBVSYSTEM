<?php
/**
 * header  inclusion.
 */
renderpublicHeader();
?>
<!-- Navigation -->
<nav class="navbar navbar-expand-md sticky-top py-3">
<div class="container ">
<a class="navbar-brand fw-bold text-primary" href="<?=ROOT?>/home">GBV Support Kenya</a>
<button class="navbar-toggler border-0" data-bs-target="#navbarNav" data-bs-toggle="collapse" type="button">
<span class="material-symbols-outlined">menu</span>
</button>
<div class="collapse navbar-collapse justify-content-center" id="navbarNav">
<ul class="navbar-nav mx-auto">
<?php
/**
 * nav  inclusion.
 */
renderpublicNav();
?>
</ul>
<button class="btn btn-outline-primary-custom px-4">Login</button>
</div>
</div>
</nav>
<main class="container py-5" style="max-width: 900px;">
<!-- Header -->
<header class="mb-5 text-center text-md-start">
<h1 class="display-5 fw-black text-primary mb-3">Report Gender-Based Violence</h1>
<p class="fs-5 text-on-surface-variant fw-medium">
            Your safety is our priority. Please provide as much detail as you feel comfortable sharing. 
            <span class="text-secondary fw-bold">Your report is completely confidential.</span>
</p>
</header>
<!-- Reporting Mode Tabs -->
<div class="tab-container d-flex mb-5">
<button class="tab-btn active d-flex align-items-center justify-content-center gap-2">
<span class="material-symbols-outlined">visibility_off</span>
            Report Anonymously
        </button>
<button class="tab-btn d-flex align-items-center justify-content-center gap-2">
<span class="material-symbols-outlined">person</span>
            Report as Registered User
        </button>
</div>
<!-- Form Canvas -->
<div class="form-card">
<div class="form-content">
<!-- Progress -->
<div class="mb-5">
<div class="d-flex justify-content-between align-items-center mb-2">
<span class="small fw-bold text-secondary text-uppercase tracking-wider">Step 1 of 3: Incident Details</span>
<span class="small fw-bold text-muted">35% Complete</span>
</div>
<div class="progress-bar-custom">
<div class="progress-fill"></div>
</div>
</div>
<form>
<!-- Section 1: Incident Details -->
<section class="mb-5">
<div class="d-flex align-items-center gap-3 mb-4">
<div class="icon-box">
<span class="material-symbols-outlined">info</span>
</div>
<h2 class="h5 fw-bold mb-0">Incident Details</h2>
</div>
<div class="row g-4 mb-4">
<div class="col-md-6">
<div class="d-flex justify-content-between mb-1">
<label class="form-label mb-0">Incident Type</label>
<a class="text-decoration-underline small text-primary" href="#">Why we ask this?</a>
</div>
<select class="form-select form-control-custom shadow-none">
<option disabled="" selected="">Select the type of incident</option>
<option>Physical Abuse</option>
<option>Sexual Harassment</option>
<option>Emotional/Psychological Abuse</option>
<option>Economic Abuse</option>
<option>Stalking/Cyber-harassment</option>
</select>
</div>
<div class="col-md-6">
<div class="d-flex justify-content-between mb-1">
<label class="form-label mb-0">Date of Incident</label>
<a class="text-decoration-underline small text-primary" href="#">Why we ask this?</a>
</div>
<input class="form-control form-control-custom shadow-none" type="date"/>
</div>
</div>
<div class="mb-4">
<label class="form-label mb-2">Description of what happened</label>
<textarea class="form-control textarea-custom shadow-none" placeholder="Share as much as you can. Your story is safe with us." rows="5"></textarea>
</div>
</section>
<!-- Section 2: Location -->
<section class="mb-5">
<div class="d-flex align-items-center gap-3 mb-4">
<div class="icon-box">
<span class="material-symbols-outlined">location_on</span>
</div>
<h2 class="h5 fw-bold mb-0">Incident Location</h2>
</div>
<div class="row g-4">
<div class="col-md-4">
<label class="form-label">County</label>
<select class="form-select form-control-custom shadow-none">
<option disabled="" selected="">Select County</option>
<option>Nairobi</option>
<option>Mombasa</option>
<option>Kisumu</option>
</select>
</div>
<div class="col-md-4">
<label class="form-label">Ward</label>
<input class="form-control form-control-custom shadow-none" placeholder="Enter Ward" type="text"/>
</div>
<div class="col-md-4">
<label class="form-label">Village/Street</label>
<input class="form-control form-control-custom shadow-none" placeholder="Enter Village" type="text"/>
</div>
</div>
</section>
<!-- Section 3: Evidence -->
<section class="mb-5">
<div class="d-flex align-items-center gap-3 mb-4">
<div class="icon-box">
<span class="material-symbols-outlined">attach_file</span>
</div>
<h2 class="h5 fw-bold mb-0">Evidence (Optional)</h2>
</div>
<div class="upload-area">
<div class="upload-icon">
<span class="material-symbols-outlined fs-2">cloud_upload</span>
</div>
<p class="fw-bold mb-0">Upload Photos, Documents, or Audio Files</p>
<p class="text-muted small">Drag and drop or click to browse</p>
</div>
</section>
<!-- Footer Action -->
<div class="pt-5 border-top d-flex flex-column flex-md-row align-items-center justify-content-between gap-4">
<div class="d-flex align-items-center gap-3" style="max-width: 350px;">
<div class="bg-success-subtle p-3 rounded-circle text-success">
<span class="material-symbols-outlined">verified_user</span>
</div>
<p class="small text-muted mb-0">Your data is encrypted and handled by trained professionals. We never share your identity without your explicit consent.</p>
</div>
<button class="submit-btn d-flex align-items-center gap-2" type="submit">
                        Submit Report
                        <span class="material-symbols-outlined">send</span>
</button>
</div>
</form>
</div>
</div>
<!-- Supportive Resources -->
<div class="row g-4 mt-5">
<div class="col-md-6">
<div class="resource-card-primary d-flex gap-4">
<span class="material-symbols-outlined text-primary fs-2">call</span>
<div>
<h3 class="h6 fw-bold mb-1">Immediate Danger?</h3>
<p class="small text-dark opacity-75 mb-3">Call the National GBV Helpline 1195. Available 24/7, toll-free.</p>
<a class="btn btn-primary rounded-pill px-4 py-1 small fw-bold" href="tel:1195">Call Now</a>
</div>
</div>
</div>
<div class="col-md-6">
<div class="resource-card-secondary d-flex gap-4">
<span class="material-symbols-outlined text-success fs-2">shield</span>
<div>
<h3 class="h6 fw-bold mb-1">Stay Safe Online</h3>
<p class="small text-dark opacity-75 mb-3">Use the "Emergency Exit" button to quickly leave this page if needed.</p>
<button class="btn btn-success rounded-pill px-4 py-1 small fw-bold">Emergency Exit</button>
</div>
</div>
</div>
</div>
</main>
<?php
/**
 *footer inclusion.
 */
renderpublicFooter();
?>