<?php
renderadminHeader();
$summary = $summary ?? (object) [
    'total_cases' => 0,
    'critical_cases' => 0,
    'urgent_cases' => 0,
    'counties_covered' => 0,
];
$cases = $cases ?? [];
$caseworkers = $caseworkers ?? [];
?>
<?php
renderadminNav();
?>
<!-- Main Content -->
<div id="main-content">
    <!-- Top Nav -->
    <?php
    renderadminTopnav();
    ?>
    <!-- Page Content -->
    <div class="p-4 p-lg-5">
        <!-- Header Section -->
        <div class="row align-items-end mb-5 gy-4">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2" style="font-size: 12px; font-weight: 500;">
                        <li class="breadcrumb-item text-muted">Console</li>
                        <li aria-current="page" class="breadcrumb-item active text-primary">Case Management</li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black mb-2" style="font-weight: 900;">Case Management</h1>
                <p class="text-muted mb-0" style="max-width: 600px;">Monitoring and coordinating all GBV System
                    protocols
                    and active cases across the platform.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex gap-2 justify-content-lg-end">
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-lg border-0"
                        style="background: linear-gradient(to right, #005dac, #1976d2);">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">add</span> New Case
                    </button>
                </div>
            </div>
        </div>
        <!-- Stats Grid -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card primary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Total Cases</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format(count($cases)) ?></h3>
                    <div class="d-flex align-items-center text-success small fw-bold">
                        <span class="material-symbols-outlined me-1" style="font-size: 16px;">trending_up</span>
                        Live directory snapshot
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card secondary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Critical Cases</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($summary->critical_cases ?? 0)) ?>
                    </h3>
                    <div class="text-danger small fw-bold">High priority</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card tertiary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Urgent Cases</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($summary->urgent_cases ?? 0)) ?>
                    </h3>
                    <div class="text-warning small fw-bold">Needs attention</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card error">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Counties Covered</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($summary->counties_covered ?? 0)) ?>
                    </h3>
                    <div class="text-primary small fw-bold">Geographic reach</div>
                </div>
            </div>
        </div>
        <!-- Table Container -->
        <div class="table-container shadow-sm">
            <div class="table-inner">
                <!-- Filters Row -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mb-4">
                    <div class="d-flex p-1 bg-light rounded-pill" style="background-color: #f1f3f5 !important;">
                        <button class="filter-pill active" type="button" data-filter="all">All Cases</button>
                        <button class="filter-pill" type="button" data-filter="critical">Critical</button>
                        <button class="filter-pill" type="button" data-filter="urgent">Urgent</button>
                    </div>
                    <div class="position-relative w-100" style="max-width: 320px;">
                        <span class="material-symbols-outlined search-icon">filter_list</span>
                        <input class="form-control border-0 rounded-3 py-2 ps-5" id="caseSearchInput"
                            placeholder="Filter by case number or county..."
                            style="background-color: #f1f3f5; font-size: 14px;" type="text" />
                    </div>
                </div>
                <?php if ($msg = message('', true)): ?>
                    <div class="alert alert-success py-2 px-3 mb-3 small fw-semibold"><?= esc($msg) ?></div>
                <?php endif; ?>
                <!-- Bootstrap Table -->
                <div class="table-responsive">
                    <table class="table custom-table mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Case Number</th>
                                <th>Assigned Worker</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>County</th>
                                <th>Date Created</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($cases)): ?>
                                <?php foreach ($cases as $case): ?>
                                    <?php
                                    $status = strtolower((string) ($case->latest_status ?? 'pending'));
                                    $priority = strtolower((string) ($case->priority ?? 'standard'));
                                    $badgeClass = $priority === 'critical' ? 'bg-critical' : ($priority === 'urgent' ? 'bg-urgent' : 'bg-standard');
                                    $name = $case->caseworker_name ?: 'Unassigned';
                                    $initials = '';
                                    foreach (preg_split('/\s+/', trim((string) $name)) as $part) {
                                        if ($part !== '') {
                                            $initials .= strtoupper(substr($part, 0, 1));
                                        }
                                    }
                                    $initials = substr($initials, 0, 2) ?: 'NA';
                                    ?>
                                    <tr data-filter-type="<?= $priority ?>"
                                        data-search="<?= esc(strtolower((string) ($case->case_number ?: ('Case #' . $case->caseid)) . ' ' . $case->county . ' ' . $name)) ?>">
                                        <td class="ps-3 fw-bold text-primary">
                                            <?= esc($case->case_number ?: ('CASE-' . $case->caseid)) ?>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar-circle bg-primary bg-opacity-10 text-primary">
                                                    <?= esc($initials) ?>
                                                </div>
                                                <span class="fw-medium"><?= esc($name) ?></span>
                                            </div>
                                        </td>
                                        <td><span class="status-badge <?= $badgeClass ?>"><?= ucfirst($priority) ?></span></td>
                                        <td>
                                            <div
                                                class="<?= $status === 'resolved' || $status === 'closed' ? 'status-active' : ($status === 'pending' ? 'status-pending' : 'status-suspended text-danger') ?> small fw-bold">
                                                <span class="status-dot"></span>
                                                <?= ucfirst($status) ?>
                                            </div>
                                        </td>
                                        <td class="text-muted fw-medium"><?= esc($case->county) ?></td>
                                        <td class="text-muted small">
                                            <?= date('M d, Y', strtotime((string) $case->created_at)) ?>
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="d-flex justify-content-end gap-1">
                                                <button class="action-btn" title="View Case" type="button">
                                                    <span class="material-symbols-outlined">visibility</span>
                                                </button>
                                                <button class="action-btn" title="Edit Case" type="button">
                                                    <span class="material-symbols-outlined">edit</span>
                                                </button>
                                                <button class="action-btn" title="Refer Case" type="button"
                                                    data-bs-toggle="modal" data-bs-target="#referModal"
                                                    data-caseid="<?= (int) $case->caseid ?>"
                                                    data-casenumber="<?= esc($case->case_number ?: ('CASE-' . $case->caseid)) ?>">
                                                    <span class="material-symbols-outlined">forward</span>
                                                </button>
                                                <button class="action-btn" title="Reassign Case" type="button"
                                                    data-bs-toggle="modal" data-bs-target="#reassignModal"
                                                    data-caseid="<?= (int) $case->caseid ?>"
                                                    data-casenumber="<?= esc($case->case_number ?: ('CASE-' . $case->caseid)) ?>">
                                                    <span class="material-symbols-outlined">swap_horiz</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td class="ps-3 py-4 text-muted" colspan="7">No cases have been reported yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div
                    class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-4 border-top border-light">
                    <p class="text-muted small fw-medium mb-0">Showing <?= count($cases) ?>
                        case<?= count($cases) === 1 ? '' : 's' ?> in the current snapshot</p>
                    <nav aria-label="Page navigation" class="mt-3 mt-md-0">
                        <ul class="pagination pagination-sm mb-0 gap-1 border-0">
                            <li class="page-item">
                                <a class="page-link border-0 rounded-3 text-muted" href="#"
                                    style="background-color: #f1f3f5;">
                                    <span class="material-symbols-outlined"
                                        style="font-size: 14px;">arrow_back_ios</span>
                                </a>
                            </li>
                            <li class="page-item"><a class="page-link border-0 rounded-3 active fw-bold" href="#"
                                    style="background-color: var(--bs-primary); width: 32px; height: 32px; text-align: center;">1</a>
                            </li>
                            <li class="page-item"><a class="page-link border-0 rounded-3 text-dark fw-bold" href="#"
                                    style="width: 32px; height: 32px; text-align: center; background: transparent;">2</a>
                            </li>
                            <li class="page-item px-2 d-flex align-items-center text-muted">...</li>
                            <li class="page-item">
                                <a class="page-link border-0 rounded-3 text-muted" href="#"
                                    style="background-color: #f1f3f5;">
                                    <span class="material-symbols-outlined"
                                        style="font-size: 14px;">arrow_forward_ios</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Refer Case Modal -->
    <div class="modal fade" id="referModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Refer Case</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="referForm" method="post">
                    <div class="modal-body pt-3">
                        <p class="text-muted small mb-3">Transfer this case from the current caseworker to another
                            caseworker. A referral record will be created.</p>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Case</label>
                            <input type="text" id="referCaseNumber" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Receiving Caseworker <span
                                    class="text-danger">*</span></label>
                            <select name="to_caseworker_id" class="form-select" required>
                                <option value="">-- Select Caseworker --</option>
                                <?php foreach ($caseworkers as $cw): ?>
                                    <option value="<?= (int) $cw->caseworkerid ?>">
                                        <?= esc($cw->full_name) ?> (<?= esc($cw->professional_role ?: 'N/A') ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Referral Notes</label>
                            <textarea name="referral_notes" class="form-control" rows="3"
                                placeholder="Reason for referral..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button class="btn btn-light" data-bs-dismiss="modal" type="button">Cancel</button>
                        <button class="btn btn-primary" type="submit">
                            <span class="material-symbols-outlined me-1" style="font-size: 18px;">forward</span> Refer
                            Case
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reassign Case Modal -->
    <div class="modal fade" id="reassignModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Reassign Case</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="reassignForm" method="post">
                    <div class="modal-body pt-3">
                        <p class="text-muted small mb-3">Directly reassign this case to a different caseworker. The case
                            record will be updated immediately.</p>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Case</label>
                            <input type="text" id="reassignCaseNumber" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">New Caseworker <span
                                    class="text-danger">*</span></label>
                            <select name="new_caseworker_id" class="form-select" required>
                                <option value="">-- Select Caseworker --</option>
                                <?php foreach ($caseworkers as $cw): ?>
                                    <option value="<?= (int) $cw->caseworkerid ?>">
                                        <?= esc($cw->full_name) ?> (<?= esc($cw->professional_role ?: 'N/A') ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Reason for Reassignment</label>
                            <textarea name="reassign_reason" class="form-control" rows="3"
                                placeholder="Why is this case being reassigned?"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button class="btn btn-light" data-bs-dismiss="modal" type="button">Cancel</button>
                        <button class="btn btn-warning" type="submit">
                            <span class="material-symbols-outlined me-1" style="font-size: 18px;">swap_horiz</span>
                            Reassign Case
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer
        class="mt-auto py-4 px-5 border-top border-light d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <div class="text-muted text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 1px;">© 2024 GBV
            Support Kenya - Admin Console</div>
        <div class="d-flex gap-4">
            <a class="text-decoration-none text-muted text-uppercase fw-bold" href="#"
                style="font-size: 10px; letter-spacing: 1px;">Privacy Protocol</a>
            <a class="text-decoration-none text-muted text-uppercase fw-bold" href="#"
                style="font-size: 10px; letter-spacing: 1px;">Security Audit</a>
            <a class="text-decoration-none text-muted text-uppercase fw-bold" href="#"
                style="font-size: 10px; letter-spacing: 1px;">System Health: 99.9%</a>
        </div>
    </footer>
</div>
<script>
    (function () {
        // Refer modal - populate case data
        const referModal = document.getElementById('referModal');
        if (referModal) {
            referModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const caseId = button.getAttribute('data-caseid');
                const caseNumber = button.getAttribute('data-casenumber');
                document.getElementById('referCaseNumber').value = caseNumber + ' (ID: ' + caseId + ')';
                document.getElementById('referForm').action = '<?= ROOTADMIN ?>/managecases/refer/' + caseId;
            });
        }

        // Reassign modal - populate case data
        const reassignModal = document.getElementById('reassignModal');
        if (reassignModal) {
            reassignModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const caseId = button.getAttribute('data-caseid');
                const caseNumber = button.getAttribute('data-casenumber');
                document.getElementById('reassignCaseNumber').value = caseNumber + ' (ID: ' + caseId + ')';
                document.getElementById('reassignForm').action = '<?= ROOTADMIN ?>/managecases/reassign/' + caseId;
            });
        }

        // Filter functionality
        const filterButtons = document.querySelectorAll('.filter-pill[data-filter]');
        const searchInput = document.getElementById('caseSearchInput');
        const rows = document.querySelectorAll('.custom-table tbody tr[data-filter-type]');
        let currentFilter = 'all';

        const applyFilters = () => {
            const searchText = (searchInput?.value || '').trim().toLowerCase();

            rows.forEach((row) => {
                const rowType = row.getAttribute('data-filter-type') || 'all';
                const rowSearch = row.getAttribute('data-search') || '';
                const typeMatches = currentFilter === 'all' || rowType === currentFilter;
                const searchMatches = searchText === '' || rowSearch.includes(searchText);
                row.style.display = (typeMatches && searchMatches) ? '' : 'none';
            });
        };

        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                currentFilter = button.getAttribute('data-filter') || 'all';
                filterButtons.forEach((btn) => btn.classList.remove('active'));
                button.classList.add('active');
                applyFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }
    })();
</script>
<?php renderadminFooter(); ?>