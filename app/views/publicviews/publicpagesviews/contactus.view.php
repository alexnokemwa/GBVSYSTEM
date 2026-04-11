<?php
/**
 * header  inclusion.
 */
renderpublicHeader();
?>
<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top px-3">
<div class="container-xl">
<a class="navbar-brand fw-bold text-primary fs-4" href="#">Sanctuary</a>
<button class="navbar-toggler border-0" data-bs-target="#navbarNav" data-bs-toggle="collapse" type="button">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse justify-content-center" id="navbarNav">
<ul class="navbar-nav gap-lg-3">
<?php
/**
 * nav  inclusion.
 */
renderpublicNav();
?>
</ul>
</div>
<div class="d-none d-lg-flex align-items-center gap-3">
<span class="material-symbols-outlined text-primary cursor-pointer">security</span>
<button class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">Quick Exit</button>
</div>
</div>
</nav>
<!-- Hero Section -->
<main class="container-xl py-5">
<div class="row justify-content-center mb-5">
<div class="col-lg-8 text-center">
<h1 class="display-4 fw-extrabold mb-4">Contact Us</h1>
<p class="lead text-muted fw-light px-md-5">
                We are here to listen and support you safely and confidentially. Your voice matters in this digital sanctuary.
            </p>
</div>
</div>
<!-- Main Content -->
<div class="row g-4 align-items-start">
<!-- Left Side: Contact Information -->
<div class="col-lg-5">
<div class="card p-4 h-100">
<div class="card-body">
<div class="d-flex align-items-center mb-4">
<div class="icon-box">
<span class="material-symbols-outlined">support_agent</span>
</div>
<h3 class="h4 fw-bold m-0">Get in Touch</h3>
</div>
<div class="mb-4">
<label class="text-uppercase small fw-bold text-muted d-block mb-1">Emergency Helpline</label>
<div class="d-flex align-items-center">
<span class="material-symbols-outlined text-success me-2">call</span>
<span class="h3 fw-bold text-success mb-0">1195</span>
</div>
<p class="text-muted small">Toll-free, 24/7 service</p>
</div>
<div class="mb-4">
<label class="text-uppercase small fw-bold text-muted d-block mb-1">Email Address</label>
<div class="d-flex align-items-center">
<span class="material-symbols-outlined text-success me-2">mail</span>
<span class="fw-medium">help@gbvkenya.org</span>
</div>
</div>
<div class="mb-4">
<label class="text-uppercase small fw-bold text-muted d-block mb-1">Availability</label>
<div class="d-flex align-items-center">
<span class="material-symbols-outlined text-success me-2">schedule</span>
<span class="fw-medium">Available 24 hours, 7 days a week</span>
</div>
</div>
<div class="bg-light p-3 rounded-3 mt-4 border-start border-success border-4">
<div class="d-flex">
<span class="material-symbols-outlined text-success me-2">encrypted</span>
<p class="small mb-0 text-dark">
                                Your communication with us is protected by <strong>strict confidentiality protocols</strong>. We use end-to-end encryption for all digital messages.
                            </p>
</div>
</div>
</div>
</div>
</div>
<!-- Right Side: Contact Form -->
<div class="col-lg-7">
<div class="card p-4 p-md-5">
<form>
<div class="row g-3 mb-3">
<div class="col-md-6">
<label class="form-label small fw-semibold">Full Name</label>
<input class="form-control" placeholder="Your name (optional)" type="text"/>
</div>
<div class="col-md-6">
<label class="form-label small fw-semibold">Phone Number</label>
<input class="form-control" placeholder="+254 --- --- ---" type="tel"/>
</div>
</div>
<div class="mb-3">
<label class="form-label small fw-semibold">Email Address (Optional)</label>
<input class="form-control" placeholder="email@example.com" type="email"/>
</div>
<div class="mb-3">
<label class="form-label small fw-semibold">How can we help?</label>
<select class="form-select">
<option selected="">General Inquiry</option>
<option>Technical Issue</option>
<option>Feedback</option>
<option>Other Support</option>
</select>
</div>
<div class="mb-4">
<label class="form-label small fw-semibold">Your Message</label>
<textarea class="form-control" placeholder="Tell us how we can support you..." rows="5"></textarea>
</div>
<div class="d-grid d-md-flex gap-3 mb-4">
<button class="btn btn-success btn-lg flex-grow-1 rounded-pill fw-bold d-flex align-items-center justify-content-center gap-2" type="submit">
<span class="material-symbols-outlined">send</span>
                            Send Message
                        </button>
<button class="btn btn-outline-secondary btn-lg flex-grow-1 rounded-pill fw-bold d-flex align-items-center justify-content-center gap-2" type="button">
<span class="material-symbols-outlined">warning</span>
                            Report Now
                        </button>
</div>
<p class="text-center small text-muted fst-italic mb-0">
<span class="material-symbols-outlined fs-6 text-success me-1">verified_user</span>
                        All messages are treated with strict confidentiality and respect.
                    </p>
</form>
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