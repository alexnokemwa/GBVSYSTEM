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
        <?= __('welcome_medical_officer', 'Welcome, Medical Officer') ?> logged as <?= esc($user->full_name ?? '') ?>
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
  <div class="container-fluid p-3 p-lg-4">
    <div class="mx-auto" style="max-width: 1200px;">
      <!-- Immediate Response Actions -->
      <section class="mb-4 mb-lg-5">
        <h3 class="h4 fw-bold mb-4"><?= __('immediate_response', 'Immediate Response') ?></h3>
        <div class="row g-3 g-lg-4">
          <div class="col-12 col-md-4">
            <div class="card action-card h-100 p-4" style="border-bottom-color: var(--bs-primary); cursor: pointer;"
              onclick="window.location.href='<?= ROOTCASEWORKERS ?>/incidentreports'">
              <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center mb-3"
                style="width: 48px; height: 48px;">
                <span class="material-symbols-outlined text-primary"
                  style="font-variation-settings: 'FILL' 1;">inbox_customize</span>
              </div>
              <h5 class="fw-bold text-dark mb-1"><?= __('critical_priority', 'Critical Priority') ?></h5>
              <p class="display-5 fw-bold text-dark mt-1 mb-1"><?= sprintf("%02d", $stats['critical'] ?? 0) ?></p>
              <p class="small text-dark opacity-75 mb-0"><?= __('unassigned_high_risk', 'Unassigned high-risk.') ?></p>
              <p class="small text-muted mb-0">
                <?= __('receive_referral_desc', 'Process new medical legal cases from police stations.') ?>
              </p>
            </div>
          </div>
          <div class="col-12 col-md-4">
            <div class="card action-card h-100 p-4" style="border-bottom-color: var(--bs-success); cursor: pointer;"
              onclick="window.location.href='<?= ROOTCASEWORKERS ?>/medicallogs'">
              <div class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center mb-3"
                style="width: 48px; height: 48px;">
                <span class="material-symbols-outlined text-success"
                  style="font-variation-settings: 'FILL' 1;">medical_services</span>
              </div>
              <h4 class="h6 fw-bold mb-1"><?= __('record_treatment', 'Record Treatment') ?></h4>
              <p class="small text-muted mb-0">
                <?= __('record_treatment_desc', 'Document clinical findings and immediate care provided.') ?>
              </p>
            </div>
          </div>
          <div class="col-12 col-md-4">
            <div class="card action-card h-100 p-4" style="border-bottom-color: #6c757d; cursor: pointer;"
              onclick="window.location.href='<?= ROOTCASEWORKERS ?>/caserecords'">
              <div class="rounded-circle bg-secondary-subtle d-flex align-items-center justify-content-center mb-3"
                style="width: 48px; height: 48px;">
                <span class="material-symbols-outlined text-secondary"
                  style="font-variation-settings: 'FILL' 1;">assignment_turned_in</span>
              </div>
              <h4 class="h6 fw-bold mb-1"><?= __('follow_up_report', 'Follow-up Report') ?></h4>
              <p class="small text-muted mb-0">
                <?= __('follow_up_report_desc', 'Finalize patient recovery status and discharge notes.') ?>
              </p>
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
              <h3 class="h5 fw-bold mb-0"><?= __('new_referrals', 'New Referrals') ?></h3>
              <span
                class="badge bg-danger rounded-pill status-badge"><?= sprintf(__('%d_pending', '%d PENDING'), count($data['new_cases'] ?? [])) ?></span>
            </div>
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr class="text-uppercase small fw-bold text-muted" style="letter-spacing: 0.5px;">
                    <th class="px-3 px-lg-4 border-0"><?= __('case', 'Case') ?></th>
                    <th class="border-0 d-none d-sm-table-cell"><?= __('date', 'Date') ?></th>
                    <th class="border-0"><?= __('type', 'Type') ?></th>
                    <th class="px-3 px-lg-4 text-end border-0"><?= __('action', 'Action') ?></th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($data['new_cases'])): ?>
                    <?php foreach ($data['new_cases'] as $case): ?>
                      <tr>
                        <td class="px-3 px-lg-4 fw-semibold text-primary"><?= esc($case->case_number) ?></td>
                        <td class="small text-muted d-none d-sm-table-cell">
                          <?= date("M d, H:i", strtotime($case->created_at)) ?>
                        </td>
                        <td>
                          <span class="badge bg-danger rounded-pill px-2 py-0 small fw-bold"
                            style="font-size: 0.6rem;"><?= __('urgent', 'URGENT') ?></span>
                          <span class="badge bg-success-subtle text-success rounded-pill fw-bold"
                            style="font-size: 0.65rem;"><?= esc($case->incident_type) ?></span>
                        </td>
                        <td class="px-3 px-lg-4 text-end"><button
                            class="btn btn-link text-decoration-none fw-bold p-0 small"
                            onclick="openReceiveReferredModal('<?= esc($case->caseid ?? '') ?>', '<?= esc($case->referral->referral_id ?? '') ?>')"><?= __('accept', 'Accept') ?></button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="4" class="text-center py-4 text-muted">
                        <?= __('no_new_referrals_area', 'No new referrals in your area.') ?>
                      </td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
            <div class="card-footer bg-white border-0 py-3 text-center d-lg-none">
              <button
                class="btn btn-link text-decoration-none fw-bold small"><?= __('view_all_referrals', 'View All Referrals') ?></button>
            </div>
          </div>
        </div>
        <!-- Current Patients -->
        <div class="col-lg-4">
          <div class="card p-4 h-100 bg-white border">
            <h3 class="h6 fw-bold mb-4 d-flex align-items-center gap-2">
              <span class="material-symbols-outlined text-success">clinical_notes</span>
              <?= __('my_current_patients', 'My Current Patients') ?>
            </h3>
            <div class="patient-list d-flex flex-column gap-3">
              <?php if (!empty($data['active_files'])): ?>
                <?php foreach ($data['active_files'] as $file): ?>
                  <div
                    class="patient-card status-<?= strtolower(str_replace(' ', '-', $file->latest_update->status ?? 'Stable')) ?> bg-light p-3 rounded shadow-sm">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                      <h5 class="small fw-bold mb-0"><?= sprintf(__('case_x', 'Case %s'), esc($file->case_number)) ?></h5>
                      <span
                        class="badge bg-primary status-badge"><?= esc($file->latest_update->status ?? 'Active') ?></span>
                    </div>
                    <p class="mb-3 text-muted" style="font-size: 0.75rem;">
                      <?= esc(substr($file->latest_update->update_description ?? 'Ongoing medical care.', 0, 80)) ?>...
                    </p>
                    <div class="progress mb-1">
                      <div class="progress-bar bg-primary" role="progressbar" style="width: 50%"></div>
                    </div>
                    <div class="d-flex justify-content-between text-muted" style="font-size: 0.65rem;">
                      <span><?= sprintf(__('last_update_x', 'Last Update: %s'), ($file->latest_update ? date("M d", strtotime($file->latest_update->created_at)) : 'N/A')) ?></span>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <div class="card p-3 border-0 text-center text-muted small bg-light rounded">
                  <?= __('no_patients_active', 'No patients currently under active care.') ?>
                </div>
              <?php endif; ?>
            </div>
            <button
              class="btn btn-link w-100 mt-4 text-decoration-none fw-bold small"><?= __('view_all_active_cases', 'View All Active Cases') ?></button>
          </div>
        </div>
      </div>
      <!-- Footer Info Section -->
      <section class="row g-4 mt-4">
        <div class="col-12 col-md-6">
          <div class="card p-4 h-100 bg-white border position-relative overflow-hidden">
            <div class="position-relative z-1">
              <h3 class="h5 fw-bold mb-3"><?= __('patient_care_environment', 'Patient Care Environment') ?></h3>
              <p class="text-muted small mb-0" style="max-width: 400px;">
                <?= __('patient_care_env_desc', 'Our GBV System environment is designed to reduce secondary trauma. Use the soft visual cues to manage case pressure effectively.') ?>
              </p>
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
              <h3 class="h5 fw-bold mb-2"><?= __('privacy_protocol_active', 'Privacy Protocol Active') ?></h3>
              <p class="text-muted small mb-0">
                <?= __('privacy_protocol_desc', 'You are working in a secure clinical environment. All patient identities are masked in global views.') ?>
              </p>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</main>
<?php
// Include modals
include('../app/views/caseworkersviews/caseworkerpartials/modals.view.php');
?>

<?php

rendercaseworkerFooter();
?>