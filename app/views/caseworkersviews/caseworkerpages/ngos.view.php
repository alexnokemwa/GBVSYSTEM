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
      <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">
        <?= __('welcome_ngo_officer', 'Welcome, NGO Officer') ?> logged as <?= esc($user->full_name ?? '') ?>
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
  <div class="container-fluid p-3 p-md-4">
    <!-- Hero Section -->
    <section class="row align-items-center mb-4 mb-md-5 g-3">
      <div class="col-12 col-md-8">
        <h3 class="display-6 fw-bold text-dark mb-2">
          <?= __('ethereal_guardian_dashboard', 'Ethereal Guardian Dashboard') ?>
        </h3>
        <p class="text-muted mb-0">
          <?= __('ethereal_guardian_desc', 'Your secure space for coordinating care, managing referrals, and protecting those in need. All data is end-to-end encrypted.') ?>
        </p>
      </div>
      <div class="col-12 col-md-4 text-md-end">
        <button
          class="btn btn-primary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2 w-100 w-md-auto justify-content-center">
          <span class="material-symbols-outlined">add</span> <?= __('new_incident', 'New Incident') ?>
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
          <h5 class="fw-bold mb-1 fs-6 fs-md-5"><?= __('provide_help', 'Provide Help') ?></h5>
          <p class="small text-muted mb-0 d-none d-sm-block">
            <?= __('provide_help_desc', 'Assign resources to pending cases') ?>
          </p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card sanctuary-card h-100 p-3 p-md-4 border-success-thick">
          <div class="icon-box bg-success bg-opacity-10 text-success">
            <span class="material-symbols-outlined">night_shelter</span>
          </div>
          <h5 class="fw-bold mb-1 fs-6 fs-md-5"><?= __('offer_shelter', 'Offer Shelter') ?></h5>
          <p class="small text-muted mb-0 d-none d-sm-block">
            <?= __('offer_shelter_desc', 'Check current bed availability') ?>
          </p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card sanctuary-card h-100 p-3 p-md-4">
          <div class="icon-box bg-warning bg-opacity-10 text-warning">
            <span class="material-symbols-outlined">gavel</span>
          </div>
          <h5 class="fw-bold mb-1 fs-6 fs-md-5"><?= __('legal_aid', 'Legal Aid') ?></h5>
          <p class="small text-muted mb-0 d-none d-sm-block">
            <?= __('legal_aid_desc', 'Guidance on reporting procedures and survivor rights under the law.') ?>
          </p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card sanctuary-card h-100 p-3 p-md-4">
          <div class="icon-box bg-secondary bg-opacity-10 text-secondary">
            <span class="material-symbols-outlined">more_horiz</span>
          </div>
          <h5 class="fw-bold mb-1 fs-6 fs-md-5"><?= __('other_assistance', 'Other Assistance') ?></h5>
          <p class="small text-muted mb-0 d-none d-sm-block">
            <?= __('other_assistance_desc', 'View counseling and medical aid') ?>
          </p>
        </div>
      </div>
    </section>
    <!-- Data Grid -->
    <div class="row g-4">
      <!-- Referrals Table -->
      <div class="col-12 col-xl-8">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h4 class="h5 fw-bold d-flex align-items-center gap-2 mb-0">
            <span class="material-symbols-outlined text-primary">pending_actions</span>
            <?= __('new_referrals', 'New Referrals') ?>
          </h4>
          <a class="text-primary text-decoration-none fw-bold small" href="#"><?= __('view_all', 'View All') ?></a>
        </div>
        <div class="card sanctuary-card overflow-hidden">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                 <tr class="small text-uppercase fw-bold text-muted">
                   <th class="ps-4 py-3"><?= __('case_number', 'Case Number') ?></th>
                   <th class="py-3 d-none d-md-table-cell"><?= __('date', 'Date') ?></th>
                   <th class="py-3"><?= __('referral_type', 'Referral Type') ?></th>
                   <th class="py-3 d-none d-sm-table-cell"><?= __('status', 'Status') ?></th>
                   <th class="pe-4 py-3 text-end"><?= __('action', 'Action') ?></th>
                 </tr>
              </thead>
              <tbody>
                 <?php if (!empty($data['new_cases'])): ?>
                   <?php foreach ($data['new_cases'] as $case): ?>
                     <tr>
                       <td class="ps-4 fw-bold"><?= esc($case->case_number) ?></td>
                       <td class="text-muted d-none d-md-table-cell"><?= date("M d, Y", strtotime($case->created_at)) ?></td>
                       <td>
                         <span class="badge bg-primary bg-opacity-10 text-primary fw-bold">
                           <?= esc(ucfirst($case->referral->referral_type ?? 'NGO Support')) ?>
                         </span>
                       </td>
                       <td class="d-none d-sm-table-cell">
                         <span class="small fw-bold text-warning">
                           <span class="status-dot bg-warning"></span> <?= __('pending', 'Pending') ?>
                         </span>
                       </td>
                       <td class="text-end pe-4">
                         <button class="btn btn-link text-decoration-none fw-bold p-0 small"
                           onclick="openReceiveReferredModal('<?= esc($case->caseid ?? '') ?>', '<?= esc($case->referral->referral_id ?? '') ?>')">
                           <?= __('accept', 'Accept') ?>
                         </button>
                       </td>
                     </tr>
                   <?php endforeach; ?>
                 <?php else: ?>
                  <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                      <?= __('no_new_referrals_area', 'No new referrals in your area.') ?>
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <!-- Supported Cases Sidebar -->
      <div class="col-12 col-xl-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h4 class="h5 fw-bold d-flex align-items-center gap-2 mb-0">
            <span class="material-symbols-outlined text-success">shield</span>
            <?= __('supported_cases', 'Supported Cases') ?>
          </h4>
          <button class="btn btn-white btn-sm rounded-circle border shadow-sm"><span
              class="material-symbols-outlined fs-6">filter_list</span></button>
        </div>
        <div class="row g-3">
          <?php if (!empty($data['active_files'])): ?>
            <?php foreach ($data['active_files'] as $file): ?>
              <div class="col-12">
                <div class="card sanctuary-card p-3 shadow-sm">
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge bg-danger rounded-pill px-2 py-0 small fw-bold"
                      style="font-size: 0.6rem;"><?= __('urgent', 'URGENT') ?></span>
                    <span class="text-uppercase text-muted fw-bold"
                      style="font-size: 10px; letter-spacing: 1px;"><?= __('supported_case', 'Supported Case') ?></span>
                    <span
                      class="badge bg-success bg-opacity-10 text-success badge-custom"><?= esc(strtoupper($file->latest_update->status ?? 'SAFE')) ?></span>
                  </div>
                  <h6 class="fw-bold mb-1">Case <?= esc($file->case_number) ?></h6>
                  <p class="small text-muted text-truncate mb-3">
                    <?= esc($file->latest_update->update_description ?? 'Case support in progress.') ?>
                  </p>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="avatar-stack">
                      <div class="rounded-circle bg-light d-flex align-items-center justify-content-center border"
                        style="width: 24px; height: 24px;">
                        <span class="material-symbols-outlined text-primary" style="font-size: 14px;">person</span>
                      </div>
                    </div>
                    <button
                      class="btn btn-link btn-sm text-primary text-decoration-none fw-bold p-0"><?= __('update_log', 'Update Log') ?></button>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12">
              <div class="card sanctuary-card p-4 text-center text-muted small bg-light border-0 shadow-none">
                <?= __('no_cases_ngo', 'No cases currently receiving active NGO support.') ?>
              </div>
            </div>
          <?php endif; ?>
        </div>
        <!-- Trust Badge -->
        <div class="col-12 mt-2">
          <div class="card sanctuary-card border-0 bg-white p-4 shadow-none">
            <div class="d-flex align-items-center gap-3 mb-3">
              <span class="material-symbols-outlined text-primary fs-4"
                style="font-variation-settings: 'FILL' 1;">verified_user</span>
              <h6 class="fw-bold mb-0"><?= __('ngo_integrity_protocol', 'NGO Integrity Protocol') ?></h6>
            </div>
            <p class="small text-muted lh-base mb-0">
              <?= __('ngo_integrity_protocol_desc', 'Your session is protected by 256-bit encryption. Always use the "Quick Exit" button when leaving your workstation.') ?>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
   </div>
 </main>

<?php
// Set the accept referral URL for NGO
$acceptReferralUrl = ROOTCASEWORKERS . '/ngos/accept_referral';
// Include modals
include('../app/views/caseworkersviews/caseworkerpartials/modals.view.php');
?>

<?php

rendercaseworkerFooter();
?>