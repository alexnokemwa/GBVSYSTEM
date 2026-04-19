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

  <header class="top-navbar d-flex align-items-center justify-content-between px-3 px-lg-4">
    <div class="d-flex align-items-center gap-2">
      <button aria-controls="mobileSidebar" class="btn d-lg-none p-0 border-0 me-2" data-bs-target="#mobileSidebar"
        data-bs-toggle="offcanvas" type="button">
        <span class="material-symbols-outlined fs-2">menu</span>
      </button>
      <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">Welcome, Counselor</h2>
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
    <!-- Top Action Cards (Quick Actions) -->
    <div class="row g-4 mb-5">
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 p-4 action-card">
          <div class="icon-box text-primary">
            <span class="material-symbols-outlined fs-2">person_add</span>
          </div>
          <h4 class="fw-bold mb-2">Receive Victim</h4>
          <p class="text-muted small">Onboard new individuals and initiate the intake process securely.</p>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 p-4 action-card">
          <div class="icon-box text-success">
            <span class="material-symbols-outlined fs-2">play_circle</span>
          </div>
          <h4 class="fw-bold mb-2">Start Session</h4>
          <p class="text-muted small">Access active management tools for ongoing counseling sessions.</p>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 p-4 action-card">
          <div class="icon-box text-dark">
            <span class="material-symbols-outlined fs-2">task_alt</span>
          </div>
          <h4 class="fw-bold mb-2">Close Case</h4>
          <p class="text-muted small">Finalize documentation and transition cases to resource library.</p>
        </div>
      </div>
    </div>
    <div class="row g-4 mb-5">
      <!-- New Victims Table Section -->
      <div class="col-12 col-xl-8">
        <div class="card p-3 p-md-4">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold fs-4 mb-0">New Victims Needing Counseling</h3>
            <a class="text-primary text-decoration-none fw-bold small" href="#">View All</a>
          </div>
          <div class="table-responsive">
            <table class="table table-borderless align-middle" style="min-width: 600px;">
              <thead class="text-muted small fw-bold">
                <tr>
                  <th class="pb-3">Case Number</th>
                  <th class="pb-3">Date</th>
                  <th class="pb-3">Case Type</th>
                  <th class="pb-3">Priority</th>
                  <th class="pb-3 text-end">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($data['new_cases'])): ?>
                  <?php foreach ($data['new_cases'] as $case): ?>
                    <tr class="border-top border-light">
                      <td class="py-4"><span
                          class="font-monospace text-muted small fw-bold"><?= esc($case->case_number) ?></span></td>
                      <td class="py-4 small"><?= date("M d, Y", strtotime($case->date_created)) ?></td>
                      <td class="py-4 small"><?= esc($case->incident_type) ?></td>
                      <td class="py-4">
                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 fw-bold text-uppercase"
                          style="font-size: 10px;">Pending</span>
                      </td>
                      <td class="py-4 text-end">
                        <button class="btn btn-light btn-sm text-primary">
                          <span class="material-symbols-outlined fs-6">open_in_new</span>
                        </button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No new victims needing counseling in your area.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <!-- Stats & Upcoming Section -->
      <div class="col-12 col-xl-4">
        <div class="row g-4">
          <!-- Current Sessions -->
          <div class="col-12 col-md-6 col-xl-12">
            <div class="card p-4 h-100">
              <h4 class="fw-bold mb-4 fs-5">My Current Sessions</h4>
              <div class="list-group list-group-flush border-0">
                <?php if (!empty($data['active_files'])): ?>
                  <?php foreach ($data['active_files'] as $file): ?>
                    <div class="list-group-item border-0 px-0 d-flex align-items-center mb-3 bg-transparent">
                      <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center me-3"
                        style="width: 40px; height: 40px;">
                        <span class="material-symbols-outlined text-primary">person</span>
                      </div>
                      <div class="flex-grow-1">
                        <h6 class="fw-bold mb-0">Case <?= esc($file->case_number) ?></h6>
                        <small class="text-muted"><?= esc($file->latest_update->status ?? 'Counseling') ?></small>
                      </div>
                      <div class="bg-success rounded-circle" style="width: 10px; height: 10px;"></div>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="text-muted small py-3">No active counseling sessions.</div>
                <?php endif; ?>
              </div>
              <button class="btn btn-outline-primary rounded-pill w-100 py-2 mt-auto fw-bold small">Manage All
                Sessions</button>
            </div>
          </div>
          <!-- Upcoming Task -->
          <div class="col-12 col-md-6 col-xl-12">
            <div class="card p-4 bg-primary text-white shadow-lg h-100 d-flex flex-column">
              <span
                class="badge bg-white bg-opacity-25 rounded-pill text-uppercase fw-bold ls-wider mb-3 align-self-start"
                style="font-size: 10px;">Upcoming Task</span>
              <h3 class="fw-bold mb-2">Weekly Case Review</h3>
              <p class="text-white-50 small mb-4">Collaborative review with the legal advocacy team regarding
                high-priority intakes.</p>
              <div class="d-flex align-items-center gap-2 small fw-medium mt-auto">
                <span class="material-symbols-outlined fs-5">schedule</span>
                Today, 4:30 PM
              </div>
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