<?php

rendercaseworkerHeader();

if (!function_exists('policeStatusPillClass')) {
  function policeStatusPillClass($status)
  {
    $normalizedStatus = strtolower(trim((string) $status));

    if (in_array($normalizedStatus, ['closed', 'resolved'])) {
      return 'status-closed';
    }

    if (in_array($normalizedStatus, ['in progress', 'under investigation', 'active'])) {
      return 'status-in-progress';
    }

    return 'status-pending';
  }
}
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
      <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">
        <?= sprintf(__('welcome_officer', 'Welcome, police Officer %s'), esc($user->full_name ?? 'Officer')) ?>
      </h2>
      <h2 class="h6 fw-bold mb-0 text-primary d-sm-none"><?= __('dashboard', 'Dashboard') ?></h2>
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
          <h3 class="h5 fw-bold mb-2"><?= __('receive_new_case', 'Receive New Case') ?></h3>
          <p class="small text-white-50 mb-4">
            <?= __('receive_new_case_desc', 'Initiate official intake for a walk-in or emergency report.') ?>
          </p>
          <button class="btn text-white p-0 d-flex align-items-center gap-2 fw-bold mt-auto border-0"
            data-bs-toggle="modal" data-bs-target="#receiveCaseModal">
            <?= __('start_intake', 'Start Intake') ?> <span class="material-symbols-outlined fs-6">arrow_forward</span>
          </button>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card quick-action-card h-100 p-4 border-0">
          <div class="icon-box mb-4" style="background: rgba(76, 175, 80, 0.1);">
            <span class="material-symbols-outlined text-success">local_hospital</span>
          </div>
          <h3 class="h5 fw-bold mb-2"><?= __('refer_to_medical_ngo', 'Refer to Hospital/NGO') ?></h3>
          <p class="small text-muted mb-4">
            <?= __('refer_to_medical_ngo_desc', 'Coordinate immediate care or specialized counseling services.') ?>
          </p>
          <button class="btn text-success p-0 d-flex align-items-center gap-2 fw-bold mt-auto border-0"
            onclick="openReferModal('')">
            <?= __('refer_now', 'Refer Now') ?> <span class="material-symbols-outlined fs-6">handshake</span>
          </button>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card quick-action-card h-100 p-4 border-0">
          <div class="icon-box mb-4" style="background: rgba(0, 93, 172, 0.1);">
            <span class="material-symbols-outlined text-police-blue">search_check</span>
          </div>
          <h3 class="h5 fw-bold mb-2"><?= __('start_investigation', 'Start Investigation') ?></h3>
          <p class="small text-muted mb-4">
            <?= __('start_investigation_desc', 'Formalize a docket and assign investigating officers.') ?>
          </p>
          <div class="d-flex gap-3 mt-auto">
            <button class="btn text-police-blue p-0 d-flex align-items-center gap-2 fw-bold border-0"
              onclick="openInvestigationModal('')">
              <?= __('open_file', 'Open File') ?> <span class="material-symbols-outlined fs-6">history_edu</span>
            </button>

          </div>
        </div>
      </div>
    </div>
    <!-- New Incoming Cases Table -->
    <div class="card border-0 mb-4 mb-md-5">
      <div
        class="card-header bg-white border-bottom py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
        <h5 class="mb-0 fw-bold"><?= __('new_incoming_cases', 'New Incoming Cases') ?></h5>
        <div class="d-flex align-items-center gap-2 gap-md-3">
          <span
            class="badge badge-pending rounded-pill py-2 px-3"><?= sprintf(__('%d_pending', '%d PENDING'), $data['new_cases_total'] ?? count($data['new_cases'] ?? [])) ?></span>
          <div class="dropdown">
            <button class="btn btn-light btn-sm border-0 p-1" type="button" id="filterDropdown"
              data-bs-toggle="dropdown" aria-expanded="false">
              <span class="material-symbols-outlined text-muted">filter_list</span>
            </button>
            <ul class="dropdown-menu" aria-labelledby="filterDropdown">
              <li><a class="dropdown-item" href="#" onclick="filterCases('all')">All Cases</a></li>
              <li><a class="dropdown-item" href="#" onclick="filterCases('Critical')">Critical Priority</a></li>
              <li><a class="dropdown-item" href="#" onclick="filterCases('Urgent')">Urgent Priority</a></li>
              <li><a class="dropdown-item" href="#" onclick="filterCases('Standard')">Standard Priority</a></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="table-responsive">
        <table id="newCasesTable" class="table align-middle mb-0">
          <thead>
            <tr>
              <th class="px-3 px-md-4 py-3"><?= __('case_number', 'Case Number') ?></th>
              <th class="py-3 d-none d-md-table-cell"><?= __('date', 'Date') ?></th>
              <th class="py-3"><?= __('case_type', 'Case Type') ?></th>
              <th class="py-3 d-none d-lg-table-cell"><?= __('county', 'County') ?></th>
              <th class="py-3 d-none d-lg-table-cell"><?= __('priority', 'Priority') ?></th>
              <th class="px-3 px-md-4 py-3 text-end"><?= __('actions', 'Actions') ?></th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($data['new_cases'])): ?>
              <?php foreach ($data['new_cases'] as $case): ?>
                <tr>
                  <td class="px-3 px-md-4 font-monospace fw-bold small text-primary"><?= esc($case->case_number) ?></td>
                  <td class="small text-muted d-none d-md-table-cell">
                    <?= date("M d, H:i", strtotime($case->created_at)) ?>
                  </td>
                  <td><span class="fw-semibold small"><?= esc($case->incident_type) ?></span></td>
                  <td class="small d-none d-lg-table-cell"><?= esc($case->county) ?></td>
                  <td class="small d-none d-lg-table-cell">
                    <?php
                    $priority = $case->priority ?? 'Standard';
                    $priorityClass = '';
                    if ($priority == 'Critical')
                      $priorityClass = 'bg-danger';
                    elseif ($priority == 'Urgent')
                      $priorityClass = 'bg-warning';
                    else
                      $priorityClass = 'bg-secondary';
                    ?>
                    <span
                      class="badge <?= $priorityClass ?> rounded-pill px-2 py-1 small fw-semibold"><?= esc($priority) ?></span>
                  </td>
                  <td class="px-3 px-md-4 text-end">
                    <button class="btn btn-success-soft btn-sm mb-1 mb-md-0"
                      onclick="openInvestigationModal('<?= esc($case->caseid) ?>')"><?= __('investigate', 'Investigate') ?></button>
                    <button class="btn btn-primary-soft btn-sm"
                      onclick="openReferModal('<?= esc($case->caseid) ?>')"><?= __('refer', 'Refer') ?></button>
                    <button class="btn btn-light-soft btn-sm"
                      onclick="showCaseDetails('<?= esc($case->caseid) ?>')"><?= __('view', 'View') ?></button>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center py-4 text-muted">
                  <?= __('no_new_cases_area', 'No new cases in your area.') ?>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <?php if (!empty($data['new_cases_pager'])): ?>
        <div class="card-footer bg-white border-top py-3 px-3 px-md-4">
          <?php $data['new_cases_pager']->display(count($data['new_cases'] ?? [])); ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Active Investigations Section -->
    <div class="card border-0 mb-4 mb-md-5">
      <div
        class="card-header bg-white border-bottom py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
        <h5 class="mb-0 fw-bold"><?= __('active_investigations', 'Active Investigations') ?></h5>
        <span class="badge bg-primary rounded-pill"><?= count($data['active_files']) ?></span>
      </div>
      <div class="table-responsive">
        <table id="activeInvestigationsTable" class="table align-middle mb-0">
          <thead>
            <tr>
              <th class="px-4 py-3"><?= __('case_id', 'Case ID') ?></th>
              <th class="py-3"><?= __('status', 'Status') ?></th>
              <th class="py-3"><?= __('latest_update', 'Latest Update') ?></th>
              <th class="px-4 py-3 text-end"><?= __('actions', 'Actions') ?></th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($data['active_files'])): ?>
              <?php foreach ($data['active_files'] as $file): ?>
                <?php
                $latestStatus = $file->latest_update->status ?? 'Active';
                $latestDescription = $file->latest_update->update_description ?? 'No updates recorded';
                $truncatedDescription = strlen($latestDescription) > 50 ? substr($latestDescription, 0, 50) . '...' : $latestDescription;
                ?>
                <tr>
                  <td class="px-4 font-monospace fw-bold small text-primary" data-caseid="<?= esc($file->caseid) ?>">
                    <?= esc($file->case_number) ?></td>
                  <td><span
                      class="status-pill <?= esc(policeStatusPillClass($latestStatus)) ?>"><?= esc($latestStatus) ?></span>
                  </td>
                  <td class="small text-muted">
                    <?= esc($truncatedDescription) ?>
                  </td>
                  <td class="px-4 text-end">
                    <button class="btn btn-light btn-sm fw-bold border me-1"
                      onclick="openManageModal('<?= esc($file->caseid) ?>')">Manage</button>
                    <button class="btn btn-light-soft btn-sm"
                      onclick="showCaseDetails('<?= esc($file->caseid) ?>')">View</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" class="text-center py-4 text-muted small">No active investigations.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    <!-- Assigned Cases and Stats -->
    <div class="row g-4">
      <div class="col-12 col-lg-7">
        <div class="d-flex align-items-center justify-content-between mb-3 mb-md-4">
          <h5 class="mb-0 fw-bold"><?= __('my_active_files', 'My Active Files') ?></h5>
          <a class="text-decoration-none small fw-bold text-police-blue" href="#"><?= __('view_all', 'View All') ?></a>
        </div>
        <div class="d-flex flex-column gap-3">
          <?php if (!empty($data['active_files'])): ?>
            <?php foreach ($data['active_files'] as $file): ?>
              <?php
              $latestStatus = $file->latest_update->status ?? 'Active';
              $latestDescription = $file->latest_update->update_description ?? 'No updates recorded';
              ?>
              <div class="card p-3 p-md-4 border-0 shadow-sm">
                <div class="d-flex gap-3 gap-md-4 align-items-start">
                  <div class="icon-box" style="background: rgba(76, 175, 80, 0.1); flex-shrink: 0;">
                    <span class="material-symbols-outlined text-success">work</span>
                  </div>
                  <div class="flex-grow-1 overflow-hidden">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-1 gap-2">
                      <h6 class="mb-0 fw-bold text-truncate">
                        <?= sprintf(__('case_x', 'Case %s'), esc($file->case_number)) ?>
                      </h6>
                      <span class="status-pill <?= esc(policeStatusPillClass($latestStatus)) ?>"><?= esc($latestStatus) ?></span>
                    </div>
                    <p class="small text-muted mb-3 text-truncate-2">
                      <?= esc($latestDescription) ?>
                    </p>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                      <button class="btn btn-primary-soft btn-sm fw-bold"
                        onclick="openReferModal('<?= esc($file->caseid) ?>')">
                        <span class="material-symbols-outlined fs-6 align-middle">handshake</span>
                        <?= __('refer', 'Refer') ?>
                      </button>
                      <button class="btn btn-light-soft btn-sm fw-bold"
                        onclick="showCaseDetails('<?= esc($file->caseid) ?>')">
                        <span class="material-symbols-outlined fs-6 align-middle">visibility</span>
                        <?= __('view', 'View') ?>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="card p-4 border-0 text-center text-muted small shadow-sm">
              <?= __('no_active_files', 'You are not currently assigned to any active files.') ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-12 col-lg-5">
        <div class="card h-100 p-4 border-0 bg-white position-relative overflow-hidden"
          style="background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);">
          <h5 class="fw-bold mb-4"><?= __('monthly_impact_overview', 'Monthly Impact Overview') ?></h5>
          <div class="mb-4">
            <div class="d-flex justify-content-between mb-2 small fw-bold">
              <span class="text-muted"><?= __('cases_successfully_closed', 'Cases Successfully Closed') ?></span>
              <span class="text-success"><?= $data['resolved_percent'] ?? 0 ?>%</span>
            </div>
            <div class="progress" style="height: 8px;">
              <div aria-valuemax="100" aria-valuemin="0" aria-valuenow="<?= $data['resolved_percent'] ?? 0 ?>"
                class="progress-bar bg-success" role="progressbar"
                style="width: <?= $data['resolved_percent'] ?? 0 ?>%; box-shadow: 0 0 10px rgba(76,175,80,0.3);">
              </div>
            </div>
          </div>
          <div class="mb-5">
            <div class="d-flex justify-content-between mb-2 small fw-bold">
              <span class="text-muted"><?= __('total_active_response', 'Total Active Response') ?></span>
              <span
                class="text-police-blue"><?= sprintf(__('cases_count', '%d Cases'), count($data['active_files'] ?? [])) ?></span>
            </div>
            <div class="progress" style="height: 8px;">
              <div aria-valuemax="100" aria-valuemin="0" aria-valuenow="<?= $data['active_response_percent'] ?? 0 ?>"
                class="progress-bar bg-police-blue" role="progressbar"
                style="width: <?= $data['active_response_percent'] ?? 0 ?>%;"></div>
            </div>
          </div>
          <div class="row g-3">
            <div class="col-6">
              <div class="card p-3 border border-light bg-white shadow-sm">
                <h5 class="fw-bold text-dark mb-1"><?= __('critical_priority', 'Critical Priority') ?></h5>
                <p class="display-5 fw-bold text-dark mt-1 mb-1"><?= sprintf("%02d", $data['critical_count'] ?? 0) ?>
                </p>
                <p class="small text-dark opacity-75 mb-0">
                  <?= __('unassigned_high_risk', 'Unassigned high-risk.') ?>
                </p>
              </div>
            </div>
            <div class="col-6">
              <div class="card p-3 border border-light bg-white shadow-sm">
                <span class="h4 fw-black d-block mb-1 text-success"><?= $data['total_resolved'] ?? 0 ?></span>
                <span class="text-uppercase text-muted fw-bold"
                  style="font-size: 0.65rem;"><?= __('resolved', 'Resolved') ?></span>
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

// Include modals
include('../app/views/caseworkersviews/caseworkerpartials/modals.view.php');

rendercaseworkerFooter();
?>
