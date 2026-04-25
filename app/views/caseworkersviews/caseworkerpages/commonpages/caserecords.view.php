<?php
rendercaseworkerHeader();
?>
<?php
rendercaseworkerNav();
?>

<?php
$reportCases = $all_cases ?? [];
$reportCasesPayload = [];

if (!empty($reportCases)) {
  foreach ($reportCases as $reportCase) {
    $reportStatus = $reportCase->status ?? 'Pending';
    $normalizedReportStatus = strtolower(trim((string) $reportStatus));
    $reportStatusGroup = 'Pending';

    if ($normalizedReportStatus === 'closed') {
      $reportStatusGroup = 'Resolved';
    } elseif ($normalizedReportStatus !== 'pending') {
      $reportStatusGroup = 'Under Review';
    }

    $reportCasesPayload[] = [
      'case_number' => $reportCase->case_number ?? '',
      'incident_date' => !empty($reportCase->incident_date) ? date("M d, Y", strtotime($reportCase->incident_date)) : 'N/A',
      'incident_type' => $reportCase->incident_type ?? '',
      'status' => $reportStatus,
      'status_group' => $reportStatusGroup,
      'latest_description' => $reportCase->latest_description ?? 'No updates recorded',
      'county' => $reportCase->county ?? '',
      'ward' => $reportCase->ward ?? '',
      'village' => $reportCase->village ?? '',
      'latitude' => $reportCase->latitude ?? '',
      'longitude' => $reportCase->longitude ?? '',
    ];
  }
}
?>
<!-- Main Content Area -->
<main class="main-content">

  <?php
  if (!function_exists('caseRecordStatusClasses')) {
    function caseRecordStatusClasses($status)
    {
      $normalizedStatus = strtolower(trim((string) $status));

      if ($normalizedStatus === 'closed') {
        return ['text-success bg-success-subtle', 'bg-success'];
      }

      if (in_array($normalizedStatus, ['under review', 'under investigation', 'in progress', 'active'])) {
        return ['text-primary bg-primary-subtle', 'bg-primary'];
      }

      return ['text-warning bg-warning-subtle', 'bg-warning'];
    }
  }
  ?>

  <!-- Top Navbar (from reference) -->
  <header class="top-navbar d-flex align-items-center justify-content-between px-3 px-lg-4">
    <div class="d-flex align-items-center gap-2">
      <button aria-controls="mobileSidebar" class="btn d-lg-none p-0 border-0 me-2" data-bs-target="#mobileSidebar"
        data-bs-toggle="offcanvas" type="button">
        <span class="material-symbols-outlined fs-2">menu</span>
      </button>
      <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">
        <?= __('case_records_repository', 'Case Records Repository') ?> logged as <?= esc($user->full_name ?? '') ?>
      </h2>
      <h2 class="h6 fw-bold mb-0 text-primary d-sm-none"><?= __('repository_short', 'Repository') ?></h2>
    </div>
    <div class="d-flex align-items-center gap-2 gap-md-4">
      <div class="search-bar d-none d-md-flex align-items-center">
        <span class="material-symbols-outlined text-muted fs-5">search</span>
        <input class="form-control form-control-sm" placeholder="<?= __('search_case_id', 'Search case ID...') ?>"
          type="text" />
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
        <h1 class="display-6 fw-bold text-dark mb-2"><?= __('case_records_repository', 'Case Records Repository') ?>
        </h1>
        <div class="d-flex align-items-center gap-2 text-muted small">
          <span class="fw-medium"><?= __('vault_label', 'Vault') ?></span>
          <span class="material-symbols-outlined fs-6">chevron_right</span>
          <span class="text-primary fw-semibold"><?= __('active_monitoring', 'Active Monitoring') ?></span>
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
              <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                <?= __('pending_cases', 'Pending Cases') ?>
              </p>
              <h2 class="display-5 fw-bold text-dark mb-0"><?= $stats['open'] ?? 0 ?></h2>
              <div class="mt-3 bg-light rounded-pill overflow-hidden" style="height: 4px;">
                <div class="bg-primary h-100 rounded-pill"
                  style="width: <?= min(100, (($stats['open'] ?? 0) * 2)) ?>%;"></div>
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
              <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                <?= __('resolved_cases', 'Resolved Cases') ?>
              </p>
              <h2 class="display-5 fw-bold text-dark mb-0"><?= $stats['resolved'] ?? 0 ?></h2>
              <div class="mt-3 bg-light rounded-pill overflow-hidden" style="height: 4px;">
                <div class="bg-success h-100 rounded-pill"
                  style="width: <?= min(100, (($stats['resolved'] ?? 0) * 2)) ?>%;"></div>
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
              <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                <?= __('under_review', 'Under Review') ?>
              </p>
              <h2 class="display-5 fw-bold text-dark mb-0"><?= $stats['under_review'] ?? 0 ?></h2>
              <div class="mt-3 bg-light rounded-pill overflow-hidden" style="height: 4px;">
                <div class="bg-info h-100 rounded-pill"
                  style="width: <?= min(100, (($stats['under_review'] ?? 0) * 2)) ?>%;"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Registry Table Section -->
      <div class="card border-0 shadow-sm p-3 p-lg-4" style="border-radius: 0.75rem; background-color: #f8f9fa;">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
          <div>
            <h5 class="fw-bold text-dark mb-1"><?= __('active_surveillance_registry', 'Active Surveillance Registry') ?>
            </h5>
            <p class="small text-muted mb-0">
              <?= __('real_time_encryption_enabled', 'Real-time encryption enabled for all visual fields.') ?>
            </p>
          </div>
          <div class="d-flex gap-2 mt-3 mt-sm-0">
            <div class="dropdown">
              <button
                class="btn btn-light border rounded-pill d-flex align-items-center gap-2 px-3 py-1 small fw-semibold"
                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="material-symbols-outlined fs-6">filter_list</span> <?= __('filter', 'Filter') ?>
              </button>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#" onclick="filterCaseRecords('all'); return false;">All Cases</a>
                </li>
                <li><a class="dropdown-item" href="#" onclick="filterCaseRecords('Pending'); return false;">Pending</a>
                </li>
                <li><a class="dropdown-item" href="#" onclick="filterCaseRecords('Under Review'); return false;">Under
                    Review</a></li>
                <li><a class="dropdown-item" href="#"
                    onclick="filterCaseRecords('Resolved'); return false;">Resolved</a></li>
              </ul>
            </div>
            <button class="btn btn-primary rounded-pill px-4 py-1 small fw-bold shadow-sm" type="button"
              onclick="generateSecureReport()">
              <?= __('generate_secure_report', 'Generate Secure Report') ?>
            </button>
          </div>

          <!-- Table Container -->
          <div class="bg-white rounded-3 overflow-hidden">
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0" id="caseRecordsTable">
                <thead class="bg-light">
                  <tr class="small text-muted text-uppercase fw-bold"
                    style="letter-spacing: 0.5px; font-size: 0.65rem;">
                    <th class="ps-4 py-3 border-0"><?= __('case_id', 'Case ID') ?></th>
                    <th class="px-3 py-3 border-0"><?= __('victim_initials', 'Victim Initials') ?></th>
                    <th class="px-3 py-3 border-0"><?= __('incident_date', 'Incident Date') ?></th>
                    <th class="px-3 py-3 border-0"><?= __('category', 'Category') ?></th>
                    <th class="px-3 py-3 border-0"><?= __('latest_update', 'Latest Update') ?></th>
                    <th class="px-3 py-3 border-0"><?= __('status', 'Status') ?></th>
                    <th class="pe-4 py-3 border-0 text-end"><?= __('actions', 'Actions') ?></th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($cases)): ?>
                    <?php foreach ($cases as $case): ?>
                      <?php
                      [$statusClass, $bulletClass] = caseRecordStatusClasses($case->status ?? 'Pending');
                      $latestDescription = $case->latest_description ?? 'No updates recorded';
                      $truncatedDescription = strlen($latestDescription) > 70 ? substr($latestDescription, 0, 70) . '...' : $latestDescription;
                      $normalizedStatus = strtolower(trim((string) ($case->status ?? 'Pending')));
                      $filterStatus = 'Pending';
                      if ($normalizedStatus === 'closed') {
                        $filterStatus = 'Resolved';
                      } elseif ($normalizedStatus !== 'pending') {
                        $filterStatus = 'Under Review';
                      }
                      ?>
                      <tr class="border-bottom" data-status="<?= esc($filterStatus) ?>">
                        <td class="ps-4 py-3 font-monospace small fw-semibold text-primary"><?= esc($case->case_number) ?>
                        </td>
                        <td class="px-3 py-3 small fw-medium">
                          <?php
                          // Simple initials generator or just use a placeholder if name isn't available
                          echo "none";
                          ?>
                        </td>
                        <td class="px-3 py-3 small text-muted"><?= date("M d, Y", strtotime($case->incident_date)) ?></td>
                        <td class="px-3 py-3">
                          <span
                            class="badge bg-light text-secondary rounded-pill px-3 py-1 small fw-semibold"><?= strtoupper(esc($case->incident_type)) ?></span>
                        </td>
                        <td class="px-3 py-3 small text-muted">
                          <?= esc($truncatedDescription) ?>
                        </td>
                        <td class="px-3 py-3">
                          <span
                            class="d-inline-flex align-items-center gap-1 small fw-semibold <?= $statusClass ?> px-3 py-1 rounded-pill">
                            <span class="<?= $bulletClass ?> rounded-circle" style="width: 6px; height: 6px;"></span>
                            <?= __(strtolower(str_replace(' ', '_', $case->status)), esc($case->status)) ?>
                          </span>
                        </td>
                        <td class="pe-4 py-3 text-end">
                          <button class="btn btn-sm btn-link text-secondary p-1 border-0"
                            onclick="showCaseDetails('<?= esc($case->caseid) ?>')">
                            <span class="material-symbols-outlined fs-6">visibility</span>
                          </button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="7" class="text-center py-5 text-muted small">
                        <?= __('no_cases_found', 'No cases found in your locality.') ?>
                      </td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Pagination -->
          <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 px-2">
            <span
              class="small text-muted mb-2 mb-sm-0"><?= sprintf(__('showing_cases_in_locality', 'Showing %d cases in your locality'), $total_cases ?? count($cases ?? [])) ?></span>
            <?php if (!empty($pager)): ?>
              <div>
                <?php
                $pager->ul_class = 'pagination mb-0';
                $pager->li_class = 'page-item';
                $pager->a_class = 'page-link';
                $pager->display(count($cases ?? []));
                ?>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Security Footer -->
        <footer class="mt-5 d-flex justify-content-center">
          <div class="bg-light bg-opacity-50 backdrop-blur-sm px-4 py-2 rounded-pill d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-success fs-6"
              style="font-variation-settings: 'FILL' 1;">verified_user</span>
            <p class="small fw-bold text-muted text-uppercase mb-0" style="letter-spacing: 0.5px; font-size: 0.65rem;">
              <?= __('session_encrypted_monitored', 'Your Session is Encrypted & Monitored for Anomalies') ?>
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
<script>
  const secureReportCases = <?= json_encode($reportCasesPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

  function filterCaseRecords(status) {
    const rows = document.querySelectorAll('#caseRecordsTable tbody tr[data-status]');

    rows.forEach((row) => {
      if (status === 'all' || row.dataset.status === status) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  }

  function escapeHtml(value) {
    return String(value ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function generateSecureReport() {
    const reportWindow = window.open('', '_blank', 'width=1100,height=800');
    if (!reportWindow) {
      alert('Unable to open the report window. Please allow pop-ups and try again.');
      return;
    }

    const totalCases = secureReportCases.length;
    const pendingCases = secureReportCases.filter((item) => item.status_group === 'Pending').length;
    const resolvedCases = secureReportCases.filter((item) => item.status_group === 'Resolved').length;
    const underReviewCases = secureReportCases.filter((item) => item.status_group === 'Under Review').length;

    const rowsHtml = secureReportCases.length
      ? secureReportCases.map((item) => `
          <tr>
            <td>${escapeHtml(item.case_number)}</td>
            <td>${escapeHtml(item.incident_date)}</td>
            <td>${escapeHtml(item.incident_type)}</td>
            <td>${escapeHtml(item.status)}</td>
            <td>${escapeHtml(item.latest_description)}</td>
            <td>${escapeHtml([item.village, item.ward, item.county].filter(Boolean).join(', '))}
              <div style="margin-top:6px; font-size:12px; color:#64748b;">
                ${item.latitude && item.longitude
          ? 'Available coordinates login required'
          : 'No coordinates found'}
              </div>
            </td>
          </tr>
        `).join('')
      : `<tr><td colspan="6" style="text-align:center; color:#64748b;">No cases found in this locality.</td></tr>`;

    reportWindow.document.write(`
      <!DOCTYPE html>
      <html lang="en">
      <head>
        <meta charset="UTF-8">
        <title>Secure Case Report</title>
        <style>
          body { font-family: Arial, sans-serif; margin: 32px; color: #0f172a; }
          .header { display:flex; justify-content:space-between; align-items:flex-start; gap:24px; margin-bottom:24px; }
          .title { font-size: 28px; font-weight: 700; margin: 0 0 8px; }
          .subtitle { color:#475569; margin:0; }
          .badge { display:inline-block; padding:6px 12px; border-radius:999px; background:#dbeafe; color:#1d4ed8; font-weight:700; font-size:12px; text-transform:uppercase; }
          .summary { display:grid; grid-template-columns: repeat(3, 1fr); gap:16px; margin:24px 0; }
          .card { border:1px solid #e2e8f0; border-radius:16px; padding:16px; background:#f8fafc; }
          .card-label { font-size:12px; text-transform:uppercase; color:#64748b; font-weight:700; margin-bottom:8px; }
          .card-value { font-size:28px; font-weight:700; }
          table { width:100%; border-collapse:collapse; margin-top:24px; }
          th, td { border:1px solid #e2e8f0; padding:12px; text-align:left; vertical-align:top; }
          th { background:#f8fafc; font-size:12px; text-transform:uppercase; letter-spacing:0.05em; color:#475569; }
          .footer { margin-top:24px; color:#64748b; font-size:12px; }
          @media print {
            body { margin: 16px; }
          }
        </style>
      </head>
      <body>
        <div class="header">
          <div>
            <p class="badge">Secure Case Report</p>
            <h1 class="title">Case Records Repository Printout</h1>
            <p class="subtitle">Generated on ${escapeHtml(new Date().toLocaleString())}</p>
          </div>
          <div>
            <button onclick="window.print()">Print Report</button>
          </div>
        </div>

        <div class="summary">
          <div class="card">
            <div class="card-label">Pending Cases</div>
            <div class="card-value">${pendingCases}</div>
          </div>
          <div class="card">
            <div class="card-label">Resolved Cases</div>
            <div class="card-value">${resolvedCases}</div>
          </div>
          <div class="card">
            <div class="card-label">Under Review</div>
            <div class="card-value">${underReviewCases}</div>
          </div>
        </div>

        <table>
          <thead>
            <tr>
              <th>Case ID</th>
              <th>Incident Date</th>
              <th>Category</th>
              <th>Status</th>
              <th>Latest Update</th>
              <th>Location</th>
            </tr>
          </thead>
          <tbody>${rowsHtml}</tbody>
        </table>

        <p class="footer">This document is intended for authorized caseworkers and reflects the latest case updates available at generation time.</p>
      </body>
      </html>
    `);
    reportWindow.document.close();
  }
</script>
<?php

rendercaseworkerFooter();
?>