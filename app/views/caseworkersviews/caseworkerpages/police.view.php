<?php

rendercaseworkerHeader();
?>
<!-- FAB -->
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
      <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">Welcome, police Officer</h2>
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
  <!-- Page Content -->
  <div class="container-fluid p-3 p-md-4">
    <!-- Quick Action Cards -->
    <div class="row g-3 g-md-4 mb-4 mb-md-5">
      <div class="col-12 col-md-4">
        <div
          class="card quick-action-card bg-police-blue text-white h-100 p-4 border-0 position-relative overflow-hidden">
          <div class="position-absolute opacity-10 d-none d-sm-block" style="bottom: -20px; right: -20px;">
            <span class="material-symbols-outlined" style="font-size: 120px;">add_moderator</span>
          </div>
          <div class="icon-box mb-4" style="background: rgba(255,255,255,0.2);">
            <span class="material-symbols-outlined">create_new_folder</span>
          </div>
          <h3 class="h5 fw-bold mb-2">Receive New Case</h3>
          <p class="small text-white-50 mb-4">Initiate official intake for a walk-in or emergency report.</p>
          <button class="btn text-white p-0 d-flex align-items-center gap-2 fw-bold mt-auto border-0">
            Start Intake <span class="material-symbols-outlined fs-6">arrow_forward</span>
          </button>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card quick-action-card h-100 p-4 border-0">
          <div class="icon-box mb-4" style="background: rgba(76, 175, 80, 0.1);">
            <span class="material-symbols-outlined text-success">local_hospital</span>
          </div>
          <h3 class="h5 fw-bold mb-2">Refer to Hospital/NGO</h3>
          <p class="small text-muted mb-4">Coordinate immediate care or specialized counseling services.</p>
          <button class="btn text-success p-0 d-flex align-items-center gap-2 fw-bold mt-auto border-0">
            Find Resources <span class="material-symbols-outlined fs-6">map</span>
          </button>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card quick-action-card h-100 p-4 border-0">
          <div class="icon-box mb-4" style="background: rgba(0, 93, 172, 0.1);">
            <span class="material-symbols-outlined text-police-blue">search_check</span>
          </div>
          <h3 class="h5 fw-bold mb-2">Start Investigation</h3>
          <p class="small text-muted mb-4">Formalize a docket and assign investigating officers.</p>
          <button class="btn text-police-blue p-0 d-flex align-items-center gap-2 fw-bold mt-auto border-0">
            Open File <span class="material-symbols-outlined fs-6">history_edu</span>
          </button>
        </div>
      </div>
    </div>
    <!-- New Incoming Cases Table -->
    <div class="card border-0 mb-4 mb-md-5">
      <div
        class="card-header bg-white border-bottom py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
        <h5 class="mb-0 fw-bold">New Incoming Cases</h5>
        <div class="d-flex align-items-center gap-2 gap-md-3">
          <span class="badge badge-pending rounded-pill py-2 px-3">4 PENDING</span>
          <span class="material-symbols-outlined text-muted cursor-pointer">filter_list</span>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th class="px-3 px-md-4 py-3">Case Number</th>
              <th class="py-3 d-none d-md-table-cell">Date</th>
              <th class="py-3">Case Type</th>
              <th class="py-3 d-none d-lg-table-cell">County</th>
              <th class="px-3 px-md-4 py-3 text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="px-3 px-md-4 font-monospace fw-bold small text-primary">#KE-2023-8912</td>
              <td class="small text-muted d-none d-md-table-cell">Oct 24, 09:15</td>
              <td><span class="fw-semibold small">Physical Assault</span></td>
              <td class="small d-none d-lg-table-cell">Nairobi</td>
              <td class="px-3 px-md-4 text-end">
                <button class="btn btn-success-soft btn-sm mb-1 mb-md-0">Accept</button>
                <button class="btn btn-light-soft btn-sm">View</button>
              </td>
            </tr>
            <tr>
              <td class="px-3 px-md-4 font-monospace fw-bold small text-primary">#KE-2023-8915</td>
              <td class="small text-muted d-none d-md-table-cell">Oct 24, 11:30</td>
              <td><span class="fw-semibold small">Domestic Conflict</span></td>
              <td class="small d-none d-lg-table-cell">Mombasa</td>
              <td class="px-3 px-md-4 text-end">
                <button class="btn btn-success-soft btn-sm mb-1 mb-md-0">Accept</button>
                <button class="btn btn-light-soft btn-sm">View</button>
              </td>
            </tr>
            <tr>
              <td class="px-3 px-md-4 font-monospace fw-bold small text-primary">#KE-2023-8918</td>
              <td class="small text-muted d-none d-md-table-cell">Oct 24, 14:02</td>
              <td><span class="fw-semibold small">Harassment</span></td>
              <td class="small d-none d-lg-table-cell">Kisumu</td>
              <td class="px-3 px-md-4 text-end">
                <button class="btn btn-success-soft btn-sm mb-1 mb-md-0">Accept</button>
                <button class="btn btn-light-soft btn-sm">View</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <!-- Assigned Cases and Stats -->
    <div class="row g-4">
      <div class="col-12 col-lg-7">
        <div class="d-flex align-items-center justify-content-between mb-3 mb-md-4">
          <h5 class="mb-0 fw-bold">My Active Files</h5>
          <a class="text-decoration-none small fw-bold text-police-blue" href="#">View All</a>
        </div>
        <div class="d-flex flex-column gap-3">
          <!-- Case Card -->
          <div class="card p-3 p-md-4 border-0">
            <div class="d-flex gap-3 gap-md-4 align-items-start">
              <div class="icon-box" style="background: rgba(76, 175, 80, 0.1); flex-shrink: 0;">
                <span class="material-symbols-outlined text-success">work</span>
              </div>
              <div class="flex-grow-1 overflow-hidden">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-1 gap-2">
                  <h6 class="mb-0 fw-bold text-truncate">Case #KE-2023-7721</h6>
                  <span class="status-pill status-in-progress">In Progress</span>
                </div>
                <p class="small text-muted mb-3 text-truncate-2">Update: Witness statements recorded. DNA results
                  pending from referral hospital.</p>
                <div class="d-flex gap-4 small text-muted">
                  <span class="d-flex align-items-center gap-1"><span
                      class="material-symbols-outlined fs-6">schedule</span> 2h ago</span>
                  <span class="d-flex align-items-center gap-1"><span
                      class="material-symbols-outlined fs-6">chat_bubble</span> 3 Updates</span>
                </div>
              </div>
            </div>
          </div>
          <!-- Case Card -->
          <div class="card p-3 p-md-4 border-0">
            <div class="d-flex gap-3 gap-md-4 align-items-start">
              <div class="icon-box" style="background: rgba(0, 93, 172, 0.1); flex-shrink: 0;">
                <span class="material-symbols-outlined text-police-blue">emergency</span>
              </div>
              <div class="flex-grow-1">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-1 gap-2">
                  <h6 class="mb-0 fw-bold text-truncate">Case #KE-2023-8804</h6>
                  <span class="status-pill status-new">New</span>
                </div>
                <p class="small text-muted mb-3">Assigned: Initial report filed at Central Police Station.</p>
                <div class="d-flex gap-4 small text-muted">
                  <span class="d-flex align-items-center gap-1"><span
                      class="material-symbols-outlined fs-6">schedule</span> 15m ago</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-lg-5">
        <div class="card h-100 p-4 border-0 bg-white position-relative overflow-hidden"
          style="background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);">
          <h5 class="fw-bold mb-4">Monthly Impact Overview</h5>
          <div class="mb-4">
            <div class="d-flex justify-content-between mb-2 small fw-bold">
              <span class="text-muted">Cases Successfully Closed</span>
              <span class="text-success">72%</span>
            </div>
            <div class="progress" style="height: 8px;">
              <div aria-valuemax="100" aria-valuemin="0" aria-valuenow="72" class="progress-bar bg-success"
                role="progressbar" style="width: 72%; box-shadow: 0 0 10px rgba(76,175,80,0.3);"></div>
            </div>
          </div>
          <div class="mb-5">
            <div class="d-flex justify-content-between mb-2 small fw-bold">
              <span class="text-muted">Average Response Time</span>
              <span class="text-police-blue">18 mins</span>
            </div>
            <div class="progress" style="height: 8px;">
              <div aria-valuemax="100" aria-valuemin="0" aria-valuenow="85" class="progress-bar bg-police-blue"
                role="progressbar" style="width: 85%;"></div>
            </div>
          </div>
          <div class="row g-3">
            <div class="col-6">
              <div class="card p-3 border border-light bg-white shadow-sm">
                <span class="h4 fw-black d-block mb-1">124</span>
                <span class="text-uppercase text-muted fw-bold" style="font-size: 0.65rem;">Total Reports</span>
              </div>
            </div>
            <div class="col-6">
              <div class="card p-3 border border-light bg-white shadow-sm">
                <span class="h4 fw-black d-block mb-1 text-success">42</span>
                <span class="text-uppercase text-muted fw-bold" style="font-size: 0.65rem;">Saved Lives</span>
              </div>
            </div>
          </div>
          <div class="position-absolute d-none d-lg-block" style="bottom: -20px; right: -20px; opacity: 0.05;">
            <span class="material-symbols-outlined" style="font-size: 150px;">security</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php

rendercaseworkerFooter();
?>