<?php
// reader caseworker header
rendercaseworkerHeader();
?>
<?php
//<!-- Desktop Sidebar (Hidden on Mobile) -->

//<!-- Offcanvas Sidebar for Mobile and  -->

rendercaseworkerNav();
?>
<!-- Main Content Area -->
<main class="main-content">
  <!-- Top Navbar -->
  <header class="top-navbar d-flex align-items-center justify-content-between px-3 px-lg-4">
    <div class="d-flex align-items-center gap-2">
      <button aria-controls="mobileSidebar" class="btn d-lg-none p-0 border-0 me-2" data-bs-target="#mobileSidebar"
        data-bs-toggle="offcanvas" type="button">
        <span class="material-symbols-outlined fs-2">menu</span>
      </button>
      <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">Welcome, Medical Officer</h2>
      <h2 class="h6 fw-bold mb-0 text-primary d-sm-none">Dashboard</h2>
    </div>
    <div class="d-flex align-items-center gap-2 gap-md-4">
      <div class="search-bar d-none d-md-flex align-items-center">
        <span class="material-symbols-outlined text-muted fs-5">search</span>
        <input class="form-control form-control-sm" placeholder="Search case ID..." type="text" />
      </div>
      <div class="d-flex align-items-center gap-2 gap-md-3">
        <button class="btn p-0 text-muted border-0"><span
            class="material-symbols-outlined">notifications</span></button>
        <button class="btn p-0 text-muted border-0 d-none d-sm-block"><span
            class="material-symbols-outlined">help_outline</span></button>
        <div class="rounded-circle overflow-hidden bg-light" style="width: 32px; height: 32px;">
          <img alt="Profile" class="w-100 h-100 object-fit-cover"
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCj3T1--qwHklSTMCblRgXEPWSWL7w0Orek9F4qlM6h-J6p5Od4IlibTUSq89RWEYxtU8kIGuDOzazEMSWAl1HFf1_IymcKGq7wG6tNZrgIWhINPG9qIpxNIt0EWgcohcT3qUtZvAIGI9f1IcGDQuWkQI7Z0ldQm1H3E2aPFLNMZQ7aA1n5FCXzvV_5F_KeZuyX9LMUzy9P9R6fJ6tla7LubkDvtmMF1OrxD_6FEQs2ddf2cscH_KGptEoGGdxq99kfP6cNneZKgnKa" />
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid p-3 p-lg-4">
    <div class="mx-auto" style="max-width: 1200px;">
      <!-- Immediate Response Actions -->
      <section class="mb-4 mb-lg-5">
        <h3 class="h4 fw-bold mb-4">Immediate Response</h3>
        <div class="row g-3 g-lg-4">
          <div class="col-12 col-md-4">
            <div class="card action-card h-100 p-4" style="border-bottom-color: var(--bs-primary);">
              <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center mb-3"
                style="width: 48px; height: 48px;">
                <span class="material-symbols-outlined text-primary"
                  style="font-variation-settings: 'FILL' 1;">inbox_customize</span>
              </div>
              <h4 class="h6 fw-bold mb-1">Receive Referral</h4>
              <p class="small text-muted mb-0">Process new medical legal cases from police stations.</p>
            </div>
          </div>
          <div class="col-12 col-md-4">
            <div class="card action-card h-100 p-4" style="border-bottom-color: var(--bs-success);">
              <div class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center mb-3"
                style="width: 48px; height: 48px;">
                <span class="material-symbols-outlined text-success"
                  style="font-variation-settings: 'FILL' 1;">medical_services</span>
              </div>
              <h4 class="h6 fw-bold mb-1">Record Treatment</h4>
              <p class="small text-muted mb-0">Document clinical findings and immediate care provided.</p>
            </div>
          </div>
          <div class="col-12 col-md-4">
            <div class="card action-card h-100 p-4" style="border-bottom-color: #6c757d;">
              <div class="rounded-circle bg-secondary-subtle d-flex align-items-center justify-content-center mb-3"
                style="width: 48px; height: 48px;">
                <span class="material-symbols-outlined text-secondary"
                  style="font-variation-settings: 'FILL' 1;">assignment_turned_in</span>
              </div>
              <h4 class="h6 fw-bold mb-1">Follow-up Report</h4>
              <p class="small text-muted mb-0">Finalize patient recovery status and discharge notes.</p>
            </div>
          </div>
        </div>
      </section>
      <div class="row g-4">
        <!-- Referrals Table -->
        <div class="col-lg-8">
          <div class="card h-100 overflow-hidden">
            <div
              class="card-header bg-white border-bottom py-3 px-3 px-lg-4 d-flex align-items-center justify-content-between">
              <h3 class="h5 fw-bold mb-0">New Referrals</h3>
              <span class="badge bg-danger rounded-pill status-badge">3 PENDING</span>
            </div>
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr class="text-uppercase small fw-bold text-muted" style="letter-spacing: 0.5px;">
                    <th class="px-3 px-lg-4 border-0">Case</th>
                    <th class="border-0 d-none d-sm-table-cell">Date</th>
                    <th class="border-0">Type</th>
                    <th class="px-3 px-lg-4 text-end border-0">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="px-3 px-lg-4 fw-semibold text-primary">#PL-88291</td>
                    <td class="small text-muted d-none d-sm-table-cell">Oct 24, 09:15 AM</td>
                    <td><span class="badge bg-success-subtle text-success rounded-pill fw-bold"
                        style="font-size: 0.65rem;">Domestic</span></td>
                    <td class="px-3 px-lg-4 text-end"><button
                        class="btn btn-link text-decoration-none fw-bold p-0 small">Accept</button></td>
                  </tr>
                  <tr>
                    <td class="px-3 px-lg-4 fw-semibold text-primary">#PL-88294</td>
                    <td class="small text-muted d-none d-sm-table-cell">Oct 24, 11:30 AM</td>
                    <td><span class="badge bg-info-subtle text-info rounded-pill fw-bold"
                        style="font-size: 0.65rem;">Assault</span></td>
                    <td class="px-3 px-lg-4 text-end"><button
                        class="btn btn-link text-decoration-none fw-bold p-0 small">Accept</button></td>
                  </tr>
                  <tr>
                    <td class="px-3 px-lg-4 fw-semibold text-primary">#PL-88301</td>
                    <td class="small text-muted d-none d-sm-table-cell">Oct 24, 02:45 PM</td>
                    <td><span class="badge bg-danger-subtle text-danger rounded-pill fw-bold"
                        style="font-size: 0.65rem;">Sexual Violence</span></td>
                    <td class="px-3 px-lg-4 text-end"><button
                        class="btn btn-link text-decoration-none fw-bold p-0 small">Accept</button></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="card-footer bg-white border-0 py-3 text-center d-lg-none">
              <button class="btn btn-link text-decoration-none fw-bold small">View All Referrals</button>
            </div>
          </div>
        </div>
        <!-- Current Patients -->
        <div class="col-lg-4">
          <div class="card p-4 h-100 bg-white border">
            <h3 class="h6 fw-bold mb-4 d-flex align-items-center gap-2">
              <span class="material-symbols-outlined text-success">clinical_notes</span>
              My Current Patients
            </h3>
            <div class="patient-card stable bg-light p-3 rounded shadow-sm">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <h5 class="small fw-bold mb-0">Mariam Wanjiku</h5>
                <span class="badge bg-success status-badge">Stable</span>
              </div>
              <p class="mb-3 text-muted" style="font-size: 0.75rem;">Post-traumatic care, Observation unit.</p>
              <div class="progress mb-1">
                <div class="progress-bar bg-success" role="progressbar" style="width: 75%"></div>
              </div>
              <div class="d-flex justify-content-between text-muted" style="font-size: 0.65rem;">
                <span>Recovery Phase</span>
                <span>75%</span>
              </div>
            </div>
            <div class="patient-card treatment bg-light p-3 rounded shadow-sm mt-3">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <h5 class="small fw-bold mb-0">Sarah Oloo</h5>
                <span class="badge bg-primary status-badge">Treatment</span>
              </div>
              <p class="mb-3 text-muted" style="font-size: 0.75rem;">Diagnostic tests pending results.</p>
              <div class="progress mb-1">
                <div class="progress-bar bg-primary" role="progressbar" style="width: 30%"></div>
              </div>
              <div class="d-flex justify-content-between text-muted" style="font-size: 0.65rem;">
                <span>Intake Phase</span>
                <span>30%</span>
              </div>
            </div>
            <div class="patient-card discharge bg-light p-3 rounded shadow-sm mt-3">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <h5 class="small fw-bold mb-0">Grace Adhiambo</h5>
                <span class="badge bg-secondary status-badge">Discharge</span>
              </div>
              <p class="mb-3 text-muted" style="font-size: 0.75rem;">Waiting for social worker clearance.</p>
              <div class="progress mb-1">
                <div class="progress-bar bg-secondary" role="progressbar" style="width: 95%"></div>
              </div>
              <div class="d-flex justify-content-between text-muted" style="font-size: 0.65rem;">
                <span>Final Review</span>
                <span>95%</span>
              </div>
            </div>
            <button class="btn btn-link w-100 mt-4 text-decoration-none fw-bold small">View All Active Cases</button>
          </div>
        </div>
      </div>
      <!-- Footer Info Section -->
      <section class="row g-4 mt-4">
        <div class="col-12 col-md-6">
          <div class="card p-4 h-100 bg-white border position-relative overflow-hidden">
            <div class="position-relative z-1">
              <h3 class="h5 fw-bold mb-3">Patient Care Environment</h3>
              <p class="text-muted small mb-0" style="max-width: 400px;">Our digital sanctuary is designed to reduce
                secondary trauma. Use the soft visual cues to manage case pressure effectively.</p>
            </div>
            <div class="position-absolute d-none d-sm-block"
              style="right: -40px; bottom: -40px; width: 150px; height: 150px; background: rgba(76, 175, 80, 0.1); border-radius: 50%; filter: blur(40px);">
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6">
          <div
            class="card p-4 h-100 bg-light border-0 d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3 gap-sm-4">
            <div class="bg-white rounded-circle p-3 shadow-sm flex-shrink-0">
              <span class="material-symbols-outlined text-primary fs-1">shield_with_heart</span>
            </div>
            <div>
              <h3 class="h5 fw-bold mb-2">Privacy Protocol Active</h3>
              <p class="text-muted small mb-0">You are working in a secure clinical environment. All patient
                identities are masked in global views.</p>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</main>
<?php

rendercaseworkerFooter();
?>