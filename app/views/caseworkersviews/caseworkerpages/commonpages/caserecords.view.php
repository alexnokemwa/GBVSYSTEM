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
  <!-- Top Navbar (from reference) -->
  <header class="top-navbar d-flex align-items-center justify-content-between px-3 px-lg-4">
    <div class="d-flex align-items-center gap-2">
      <button aria-controls="mobileSidebar" class="btn d-lg-none p-0 border-0 me-2" data-bs-target="#mobileSidebar"
        data-bs-toggle="offcanvas" type="button">
        <span class="material-symbols-outlined fs-2">menu</span>
      </button>
      <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">Case Records Repository</h2>
      <h2 class="h6 fw-bold mb-0 text-primary d-sm-none">Repository</h2>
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
    <div class="mx-auto" style="max-width: 1400px;">

      <!-- Page Heading & Breadcrumb -->
      <div class="mb-4 mb-lg-5">
        <h1 class="display-6 fw-bold text-dark mb-2">Case Records Repository</h1>
        <div class="d-flex align-items-center gap-2 text-muted small">
          <span class="fw-medium">Vault</span>
          <span class="material-symbols-outlined fs-6">chevron_right</span>
          <span class="text-primary fw-semibold">Active Monitoring</span>
        </div>
      </div>

      <!-- Summary Statistics (Bento Style) - 3 Cards -->
      <div class="row g-4 mb-5">
        <!-- Stat Card 1 - Open Cases -->
        <div class="col-md-4">
          <div class="card border-0 h-100 p-1" style="border-radius: 0.75rem; background-color: #f8f9fa;">
            <div class="card-body bg-white p-3 p-lg-4 rounded-3 shadow-sm">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="bg-primary bg-opacity-10 rounded-3 p-2">
                  <span class="material-symbols-outlined text-primary">pending_actions</span>
                </div>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 small fw-bold">+4%</span>
              </div>
              <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">Open Cases</p>
              <h2 class="display-5 fw-bold text-dark mb-0">42</h2>
              <div class="mt-3 bg-light rounded-pill overflow-hidden" style="height: 4px;">
                <div class="bg-primary h-100 rounded-pill" style="width: 42%;"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Stat Card 2 - Resolved Cases -->
        <div class="col-md-4">
          <div class="card border-0 h-100 p-1" style="border-radius: 0.75rem; background-color: #f8f9fa;">
            <div class="card-body bg-white p-3 p-lg-4 rounded-3 shadow-sm">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="bg-success bg-opacity-10 rounded-3 p-2">
                  <span class="material-symbols-outlined text-success">task_alt</span>
                </div>
                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 small fw-bold">Secure</span>
              </div>
              <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">Resolved Cases
              </p>
              <h2 class="display-5 fw-bold text-dark mb-0">128</h2>
              <div class="mt-3 bg-light rounded-pill overflow-hidden" style="height: 4px;">
                <div class="bg-success h-100 rounded-pill" style="width: 88%;"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Stat Card 3 - Active Safety Plans -->
        <div class="col-md-4">
          <div class="card border-0 h-100 p-1" style="border-radius: 0.75rem; background-color: #f8f9fa;">
            <div class="card-body bg-white p-3 p-lg-4 rounded-3 shadow-sm">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="bg-info bg-opacity-10 rounded-3 p-2">
                  <span class="material-symbols-outlined text-info">security</span>
                </div>
                <span class="badge bg-info-subtle text-info rounded-pill px-2 py-1 small fw-bold">Active</span>
              </div>
              <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">Active Safety
                Plans</p>
              <h2 class="display-5 fw-bold text-dark mb-0">89</h2>
              <div class="mt-3 bg-light rounded-pill overflow-hidden" style="height: 4px;">
                <div class="bg-info h-100 rounded-pill" style="width: 65%;"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Registry Table Section -->
      <div class="card border-0 shadow-sm p-3 p-lg-4" style="border-radius: 0.75rem; background-color: #f8f9fa;">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
          <div>
            <h5 class="fw-bold text-dark mb-1">Active Surveillance Registry</h5>
            <p class="small text-muted mb-0">Real-time encryption enabled for all visual fields.</p>
          </div>
          <div class="d-flex gap-2 mt-3 mt-sm-0">
            <button
              class="btn btn-light border rounded-pill d-flex align-items-center gap-2 px-3 py-1 small fw-semibold">
              <span class="material-symbols-outlined fs-6">filter_list</span> Filter
            </button>
            <button class="btn btn-primary rounded-pill px-4 py-1 small fw-bold shadow-sm">
              Generate Secure Report
            </button>
          </div>
        </div>

        <!-- Table Container -->
        <div class="bg-white rounded-3 overflow-hidden">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="bg-light">
                <tr class="small text-muted text-uppercase fw-bold" style="letter-spacing: 0.5px; font-size: 0.65rem;">
                  <th class="ps-4 py-3 border-0">Case ID</th>
                  <th class="px-3 py-3 border-0">Victim Initials</th>
                  <th class="px-3 py-3 border-0">Incident Date</th>
                  <th class="px-3 py-3 border-0">Category</th>
                  <th class="px-3 py-3 border-0">Status</th>
                  <th class="pe-4 py-3 border-0 text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                <!-- Row 1 -->
                <tr class="border-bottom">
                  <td class="ps-4 py-3 font-monospace small fw-semibold text-primary">GBV-2023-8821</td>
                  <td class="px-3 py-3 small fw-medium">A.M.K.</td>
                  <td class="px-3 py-3 small text-muted">Oct 12, 2023</td>
                  <td class="px-3 py-3">
                    <span class="badge bg-light text-secondary rounded-pill px-3 py-1 small fw-semibold">PHYSICAL</span>
                  </td>
                  <td class="px-3 py-3">
                    <span
                      class="d-inline-flex align-items-center gap-1 small fw-semibold text-warning bg-warning-subtle px-3 py-1 rounded-pill">
                      <span class="bg-warning rounded-circle" style="width: 6px; height: 6px;"></span>
                      Open
                    </span>
                  </td>
                  <td class="pe-4 py-3 text-end">
                    <button class="btn btn-sm btn-link text-secondary p-1 border-0">
                      <span class="material-symbols-outlined fs-6">visibility</span>
                    </button>
                  </td>
                </tr>
                <!-- Row 2 -->
                <tr class="border-bottom">
                  <td class="ps-4 py-3 font-monospace small fw-semibold text-primary">GBV-2023-8902</td>
                  <td class="px-3 py-3 small fw-medium">J.D.W.</td>
                  <td class="px-3 py-3 small text-muted">Oct 10, 2023</td>
                  <td class="px-3 py-3">
                    <span
                      class="badge bg-light text-secondary rounded-pill px-3 py-1 small fw-semibold">EMOTIONAL</span>
                  </td>
                  <td class="px-3 py-3">
                    <span
                      class="d-inline-flex align-items-center gap-1 small fw-semibold text-success bg-success-subtle px-3 py-1 rounded-pill">
                      <span class="bg-success rounded-circle" style="width: 6px; height: 6px;"></span>
                      Resolved
                    </span>
                  </td>
                  <td class="pe-4 py-3 text-end">
                    <button class="btn btn-sm btn-link text-secondary p-1 border-0">
                      <span class="material-symbols-outlined fs-6">visibility</span>
                    </button>
                  </td>
                </tr>
                <!-- Row 3 -->
                <tr class="border-bottom">
                  <td class="ps-4 py-3 font-monospace small fw-semibold text-primary">GBV-2023-8945</td>
                  <td class="px-3 py-3 small fw-medium">S.O.T.</td>
                  <td class="px-3 py-3 small text-muted">Oct 08, 2023</td>
                  <td class="px-3 py-3">
                    <span
                      class="badge bg-light text-secondary rounded-pill px-3 py-1 small fw-semibold">FINANCIAL</span>
                  </td>
                  <td class="px-3 py-3">
                    <span
                      class="d-inline-flex align-items-center gap-1 small fw-semibold text-primary bg-primary-subtle px-3 py-1 rounded-pill">
                      <span class="bg-primary rounded-circle" style="width: 6px; height: 6px;"></span>
                      Under Review
                    </span>
                  </td>
                  <td class="pe-4 py-3 text-end">
                    <button class="btn btn-sm btn-link text-secondary p-1 border-0">
                      <span class="material-symbols-outlined fs-6">visibility</span>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pagination -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 px-2">
          <span class="small text-muted mb-2 mb-sm-0">Showing 1-10 of 259 cases</span>
          <div class="d-flex gap-1">
            <button class="btn btn-light border rounded-3 d-flex align-items-center justify-content-center"
              style="width: 32px; height: 32px;">
              <span class="material-symbols-outlined fs-6">chevron_left</span>
            </button>
            <button class="btn btn-primary rounded-3 d-flex align-items-center justify-content-center mx-1 shadow-sm"
              style="width: 32px; height: 32px;">1</button>
            <button class="btn btn-light border rounded-3 d-flex align-items-center justify-content-center"
              style="width: 32px; height: 32px;">2</button>
            <button class="btn btn-light border rounded-3 d-flex align-items-center justify-content-center"
              style="width: 32px; height: 32px;">3</button>
            <button class="btn btn-light border rounded-3 d-flex align-items-center justify-content-center"
              style="width: 32px; height: 32px;">
              <span class="material-symbols-outlined fs-6">chevron_right</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Security Footer -->
      <footer class="mt-5 d-flex justify-content-center">
        <div class="bg-light bg-opacity-50 backdrop-blur-sm px-4 py-2 rounded-pill d-flex align-items-center gap-2">
          <span class="material-symbols-outlined text-success fs-6"
            style="font-variation-settings: 'FILL' 1;">verified_user</span>
          <p class="small fw-bold text-muted text-uppercase mb-0" style="letter-spacing: 0.5px; font-size: 0.65rem;">
            Your Session is Encrypted & Monitored for Anomalies
          </p>
          <div class="d-flex gap-1 ms-2">
            <div class="bg-success rounded-circle" style="width: 5px; height: 5px;"></div>
            <div class="bg-success opacity-50 rounded-circle" style="width: 5px; height: 5px;"></div>
            <div class="bg-success opacity-25 rounded-circle" style="width: 5px; height: 5px;"></div>
          </div>
        </div>
      </footer>

    </div>
  </div>
</main>
<?php

rendercaseworkerFooter();
?>