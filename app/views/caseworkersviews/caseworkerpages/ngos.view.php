<?php
// reader caseworker header
rendercaseworkerHeader();
?>
<?php
//<!-- Desktop Sidebar (Hidden on Mobile) -->

//<!-- Offcanvas Sidebar for Mobile and  -->

rendercaseworkerNav();
?>
<!-- Main Content -->
<main class="main-content">
  <!-- Top Navbar -->
  <header class="top-navbar d-flex align-items-center justify-content-between px-3 px-lg-4">
    <div class="d-flex align-items-center gap-2">
      <button aria-controls="mobileSidebar" class="btn d-lg-none p-0 border-0 me-2" data-bs-target="#mobileSidebar"
        data-bs-toggle="offcanvas" type="button">
        <span class="material-symbols-outlined fs-2">menu</span>
      </button>
      <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">Welcome, NGO Officer</h2>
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
  <div class="container-fluid p-3 p-md-4">
    <!-- Hero Section -->
    <section class="row align-items-center mb-4 mb-md-5 g-3">
      <div class="col-12 col-md-8">
        <h3 class="display-6 fw-bold text-dark mb-2">Ethereal Guardian Dashboard</h3>
        <p class="text-muted mb-0">Your secure space for coordinating care, managing referrals, and protecting those
          in need. All data is end-to-end encrypted.</p>
      </div>
      <div class="col-12 col-md-4 text-md-end">
        <button
          class="btn btn-primary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2 w-100 w-md-auto justify-content-center">
          <span class="material-symbols-outlined">add</span> New Incident
        </button>
      </div>
    </section>
    <!-- Quick Action Cards -->
    <section class="row g-3 mb-4 mb-md-5">
      <div class="col-6 col-md-3">
        <div class="card sanctuary-card h-100 p-3 p-md-4">
          <div class="icon-box bg-primary bg-opacity-10 text-primary">
            <span class="material-symbols-outlined">volunteer_activism</span>
          </div>
          <h5 class="fw-bold mb-1 fs-6 fs-md-5">Provide Help</h5>
          <p class="small text-muted mb-0 d-none d-sm-block">Assign resources to pending cases</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card sanctuary-card h-100 p-3 p-md-4 border-success-thick">
          <div class="icon-box bg-success bg-opacity-10 text-success">
            <span class="material-symbols-outlined">night_shelter</span>
          </div>
          <h5 class="fw-bold mb-1 fs-6 fs-md-5">Offer Shelter</h5>
          <p class="small text-muted mb-0 d-none d-sm-block">Check current bed availability</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card sanctuary-card h-100 p-3 p-md-4">
          <div class="icon-box bg-warning bg-opacity-10 text-warning">
            <span class="material-symbols-outlined">gavel</span>
          </div>
          <h5 class="fw-bold mb-1 fs-6 fs-md-5">Legal Support</h5>
          <p class="small text-muted mb-0 d-none d-sm-block">Connect with pro-bono advocates</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card sanctuary-card h-100 p-3 p-md-4">
          <div class="icon-box bg-secondary bg-opacity-10 text-secondary">
            <span class="material-symbols-outlined">more_horiz</span>
          </div>
          <h5 class="fw-bold mb-1 fs-6 fs-md-5">Other Assistance</h5>
          <p class="small text-muted mb-0 d-none d-sm-block">View counseling and medical aid</p>
        </div>
      </div>
    </section>
    <!-- Data Grid -->
    <div class="row g-4">
      <!-- Referrals Table -->
      <div class="col-12 col-xl-8">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h4 class="h5 fw-bold d-flex align-items-center gap-2 mb-0">
            <span class="material-symbols-outlined text-primary">pending_actions</span> New Referrals
          </h4>
          <a class="text-primary text-decoration-none fw-bold small" href="#">View All</a>
        </div>
        <div class="card sanctuary-card overflow-hidden">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr class="small text-uppercase fw-bold text-muted">
                  <th class="ps-4 py-3">Case Number</th>
                  <th class="py-3 d-none d-md-table-cell">Date</th>
                  <th class="py-3">Needs</th>
                  <th class="py-3 d-none d-sm-table-cell">Status</th>
                  <th class="py-3 text-end pe-4">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="ps-4 fw-bold">#GBV-2024-0812</td>
                  <td class="text-muted d-none d-md-table-cell">Oct 24, 2023</td>
                  <td>
                    <div class="d-flex flex-wrap gap-1">
                      <span class="badge badge-custom bg-primary bg-opacity-10 text-primary">SHELTER</span>
                      <span class="badge badge-custom bg-success bg-opacity-10 text-success">LEGAL</span>
                    </div>
                  </td>
                  <td class="d-none d-sm-table-cell">
                    <span class="small fw-bold text-warning">
                      <span class="status-dot bg-warning"></span> Urgent
                    </span>
                  </td>
                  <td class="text-end pe-4">
                    <button class="btn btn-link btn-sm text-primary text-decoration-none fw-bold p-0">Review</button>
                  </td>
                </tr>
                <tr>
                  <td class="ps-4 fw-bold">#GBV-2024-0809</td>
                  <td class="text-muted d-none d-md-table-cell">Oct 23, 2023</td>
                  <td>
                    <span class="badge badge-custom bg-info bg-opacity-10 text-info">MEDICAL</span>
                  </td>
                  <td class="d-none d-sm-table-cell">
                    <span class="small fw-bold text-success">
                      <span class="status-dot bg-success"></span> Queued
                    </span>
                  </td>
                  <td class="text-end pe-4">
                    <button class="btn btn-link btn-sm text-primary text-decoration-none fw-bold p-0">Review</button>
                  </td>
                </tr>
                <tr>
                  <td class="ps-4 fw-bold">#GBV-2024-0795</td>
                  <td class="text-muted d-none d-md-table-cell">Oct 22, 2023</td>
                  <td>
                    <span class="badge badge-custom bg-primary bg-opacity-10 text-primary">SHELTER</span>
                  </td>
                  <td class="d-none d-sm-table-cell">
                    <span class="small fw-bold text-muted">
                      <span class="status-dot bg-secondary"></span> Pending
                    </span>
                  </td>
                  <td class="text-end pe-4">
                    <button class="btn btn-link btn-sm text-primary text-decoration-none fw-bold p-0">Review</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <!-- Supported Cases Sidebar -->
      <div class="col-12 col-xl-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h4 class="h5 fw-bold d-flex align-items-center gap-2 mb-0">
            <span class="material-symbols-outlined text-success">shield</span> Supported Cases
          </h4>
          <button class="btn btn-white btn-sm rounded-circle border shadow-sm"><span
              class="material-symbols-outlined fs-6">filter_list</span></button>
        </div>
        <div class="row g-3">
          <div class="col-12">
            <div class="card sanctuary-card p-3">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 1px;">Active
                  Monitoring</span>
                <span class="badge bg-success bg-opacity-10 text-success badge-custom">SAFE</span>
              </div>
              <h6 class="fw-bold mb-1">Case #2948-K - Nairobi Central</h6>
              <p class="small text-muted text-truncate mb-3">In legal transition. Currently at safe house alpha.</p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="avatar-stack">
                  <img alt="Staff"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuA2uPfQ-8HQsq9BQ4z7Vi4Oehgs-U_mak1hM66C9WA9C7tae9WoJ9Kxw5ONbDW2ApUhp37HcaqFUWllNBL-3oBP5UZHwNPrrHTHMIyKNeYzX9vWJ2bT09U-y03e8tQdGgfrZcSB2-WLhtdmpslFHrpW0fV1jZi6trAzlF_10JIy71-Qf1m7vRW-Bknkt1TH0tA_jJmtWFr0RDiKL-wpPhe5vdVV37Zrt2ft_M0mOVb4Vhzv21sSV26CuGtStcr0YW_shlgfoRhzWDBI" />
                  <img alt="Staff"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBrp2iApJJNVirQFUXGWTu03m49ve5YtAFvdoH2go9T-pNbKf4qZhXl-o8FuVDhGqA54h2NjPC2pXH-AMSP-1lKrXLVgzAtzXvxi5_VNw3kFeKTZjdGIqxYTlc_iU6l7bCbrU1WHFSMCBG9weoMLE2caOBHPESrPCj4ZR4yX_rNP1hBwp8duY-3VCVcg9GldtvLwtc3efjRf6msxHPIKJAjdk-qOFS41XGEUNLHAb1X4ymaorD7xy8qjO8JnYXn0j_vBz8085bmf3i0" />
                  <span class="badge bg-light text-dark rounded-circle border p-1"
                    style="font-size: 8px; vertical-align: middle;">+2</span>
                </div>
                <button class="btn btn-link btn-sm text-primary text-decoration-none fw-bold p-0">Update
                  Log</button>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="card sanctuary-card p-3">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-uppercase text-muted fw-bold"
                  style="font-size: 10px; letter-spacing: 1px;">Transitioning</span>
                <span class="badge bg-primary bg-opacity-10 text-primary badge-custom">RE-INTEGRATING</span>
              </div>
              <h6 class="fw-bold mb-1">Case #1104-M - Kiambu</h6>
              <p class="small text-muted text-truncate mb-3">Job placement successful. Monitoring environment.</p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="avatar-stack">
                  <img alt="Staff"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBVyxzpNNLlA6lRA4mKlZp89j6KO0Yi-C7oyNze9tn6xxEPxd9iSPf4ujwzo7BWcJ3HAlBFKj2uRoGGwRpEdLhs3fb_sV9DkLCkGKn3kO1swFBLKKWEIgKCh3t_urTyWX3Si9U5WEWpPYnHWilf_ATApTqaBgAIoRHOpHH1LYE7qBjNk-6MpGDamV82ZVgmWsYMRdv567KztoOj_MVKo-jQpH8qK7SuDfG30SE5o5KHPw-NUnmJw-AiqNYRy6wbnZMKNzOA0QbzvgMY" />
                </div>
                <button class="btn btn-link btn-sm text-primary text-decoration-none fw-bold p-0">Update
                  Log</button>
              </div>
            </div>
          </div>
          <!-- Trust Badge -->
          <div class="col-12 mt-2">
            <div class="card sanctuary-card border-0 bg-white p-4 shadow-none">
              <div class="d-flex align-items-center gap-3 mb-3">
                <span class="material-symbols-outlined text-primary fs-4"
                  style="font-variation-settings: 'FILL' 1;">verified_user</span>
                <h6 class="fw-bold mb-0">NGO Integrity Protocol</h6>
              </div>
              <p class="small text-muted lh-base mb-0">Your session is protected by 256-bit encryption. Always use
                the "Quick Exit" button when leaving your workstation.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php

rendercaseworkerFooter();
?>