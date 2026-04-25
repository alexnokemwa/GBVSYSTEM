<?php
renderadminHeader();
$summary = $summary ?? (object) [
    'total_organizations' => 0,
    'ngos' => 0,
    'medical_facilities' => 0,
    'counties_covered' => 0,
];
$organizations = $organizations ?? [];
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
                        <li aria-current="page" class="breadcrumb-item active text-primary">Partner Directory</li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black mb-2" style="font-weight: 900;">Partner Directory</h1>
                <p class="text-muted mb-0" style="max-width: 600px;">Oversee and manage your global network of certified
                    organizations and active safe house operations from a unified sanctuary.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex gap-2 justify-content-lg-end">
                    <a class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary border-0"
                        href="<?= ROOTADMIN ?>/manageorganization/exportorganizations" target="_blank"
                        style="background-color: #e7e8e9;">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">download</span> Export
                        List
                    </a>
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-lg border-0"
                        data-bs-target="#addOrgModal" data-bs-toggle="modal" type="button"
                        style="background: linear-gradient(to right, #005dac, #1976d2);">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">add</span> Register
                        Partner
                    </button>
                </div>
            </div>
        </div>
        <!-- Stats Grid -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card primary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Total Organizations</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;"><?= number_format(count($organizations)) ?></h3>
                    <div class="d-flex align-items-center text-success small fw-bold">
                        <span class="material-symbols-outlined me-1" style="font-size: 16px;">trending_up</span>
                        Live directory snapshot
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card secondary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        NGOs</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($summary->ngos ?? 0)) ?>
                    </h3>
                    <div class="text-muted small">Partner NGOs</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card tertiary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Medical Facilities</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">
                        <?= number_format((int) ($summary->medical_facilities ?? 0)) ?>
                    </h3>
                    <div class="text-muted small fw-bold">Healthcare partners</div>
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
                        <button class="filter-pill active" type="button" data-filter="all">All Types</button>
                        <button class="filter-pill" type="button" data-filter="ngo">NGOs</button>
                        <button class="filter-pill" type="button" data-filter="medical">Medical</button>
                    </div>
                    <div class="position-relative w-100" style="max-width: 320px;">
                        <span class="material-symbols-outlined search-icon">filter_list</span>
                        <input class="form-control border-0 rounded-3 py-2 ps-5" id="orgSearchInput"
                            placeholder="Filter by name or type..." style="background-color: #f1f3f5; font-size: 14px;"
                            type="text" />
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
                                <th class="ps-3">Organization</th>
                                <th>Type</th>
                                <th>Admin</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Date Registered</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($organizations)): ?>
                                <?php foreach ($organizations as $org): ?>
                                    <?php
                                    $type = (string) $org->org_type;
                                    $isMedical = stripos($type, 'hospital') !== false || stripos($type, 'medical') !== false || stripos($type, 'clinic') !== false;
                                    $filterType = $type === 'NGO' ? 'ngo' : ($isMedical ? 'medical' : 'other');
                                    ?>
                                    <tr data-filter-type="<?= $filterType ?>"
                                        data-search="<?= esc(strtolower((string) $org->org_name . ' ' . (string) $org->org_type . ' ' . (string) $org->admin_name)) ?>">
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-circle" style="background-color: #d4e3ff; color: #005dac;">
                                                    <?= esc(substr($org->org_name, 0, 1)) ?>
                                                </div>
                                                <div>
                                                    <div class="fw-bold mb-0"><?= esc($org->org_name) ?></div>
                                                    <div class="text-muted small"><?= esc($org->org_email) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span
                                                class="badge badge-type <?= $type === 'NGO' ? 'badge-case-worker' : 'badge-partner' ?>"><?= esc($org->org_type) ?></span>
                                        </td>
                                        <td class="fw-medium"><?= esc($org->admin_name) ?></td>
                                        <td class="text-muted small"><?= esc($org->county) ?>, <?= esc($org->ward) ?></td>
                                        <td>
                                            <?php
                                            $orgStatus = strtolower(trim($org->status ?? 'pending'));
                                            $statusBadge = match ($orgStatus) {
                                                'approved' => 'bg-success-subtle text-success',
                                                'suspended' => 'bg-danger-subtle text-danger',
                                                default => 'bg-warning-subtle text-warning'
                                            };
                                            $displayStatus = match ($orgStatus) {
                                                'approved' => 'Active',
                                                'suspended' => 'Suspended',
                                                default => 'Pending'
                                            };
                                            ?>
                                            <span class="badge <?= $statusBadge ?> rounded-pill px-3 py-1 fw-semibold">
                                                <?= $displayStatus ?>
                                            </span>
                                        </td>
                                        <td class="text-muted small fw-medium">
                                            <?= date('M d, Y', strtotime((string) $org->date_created)) ?>
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="d-flex justify-content-end gap-1">
                                                <?php if ($orgStatus === 'approved'): ?>
                                                    <a class="action-btn suspend"
                                                        href="<?= ROOTADMIN ?>/manageorganization/togglestatus?id=<?= (int) $org->orgid ?>"
                                                        title="Suspend Organization"
                                                        onclick="return confirm('Suspend this organization? All members will be logged out.');">
                                                        <span class="material-symbols-outlined">block</span>
                                                    </a>
                                                <?php elseif ($orgStatus === 'pending'): ?>
                                                    <a class="action-btn approve"
                                                        href="<?= ROOTADMIN ?>/manageorganization/togglestatus?id=<?= (int) $org->orgid ?>"
                                                        title="Approve Organization"
                                                        onclick="return confirm('Approve this organization? Members will be able to log in.');">
                                                        <span class="material-symbols-outlined">how_to_reg</span>
                                                    </a>
                                                <?php else: ?>
                                                    <a class="action-btn approve"
                                                        href="<?= ROOTADMIN ?>/manageorganization/togglestatus?id=<?= (int) $org->orgid ?>"
                                                        title="Activate Organization"
                                                        onclick="return confirm('Activate this organization?');">
                                                        <span class="material-symbols-outlined">check_circle</span>
                                                    </a>
                                                <?php endif; ?>
                                                <form
                                                    action="<?= ROOTADMIN ?>/manageorganization/delete/<?= (int) $org->orgid ?>"
                                                    method="post"
                                                    onsubmit="return confirm('Delete this organization permanently?');">
                                                    <button class="action-btn delete" title="Delete Organization" type="submit">
                                                        <span class="material-symbols-outlined">delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td class="ps-3 py-4 text-muted" colspan="7">No organizations have been registered yet.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div
                    class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-4 border-top border-light">
                    <p class="text-muted small fw-medium mb-0">Showing <?= count($organizations) ?>
                        organization<?= count($organizations) === 1 ? '' : 's' ?> in the current snapshot</p>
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
    <div class="modal fade" id="addOrgModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Register Partner Organization</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= ROOTADMIN ?>/manageorganization/addorganization" method="post">
                    <div class="modal-body pt-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Organization Name</label>
                                <input class="form-control" name="org_name" required type="text">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email</label>
                                <input class="form-control" name="org_email" required type="email">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Phone Number</label>
                                <input class="form-control" name="org_phone_number" required type="text"
                                    placeholder="+2547XXXXXXXX">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">ID/Registration Number</label>
                                <input class="form-control" name="org_idno" required type="text">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Organization Type</label>
                                <input class="form-control" name="org_type" required type="text"
                                    placeholder="e.g. NGO, Hospital, Medical Clinic">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Admin Name</label>
                                <input class="form-control" name="admin_name" required type="text">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">County</label>
                                <input class="form-control" name="county" required type="text">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Ward</label>
                                <input class="form-control" name="ward" required type="text">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Village</label>
                                <input class="form-control" name="village" required type="text">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button class="btn btn-light" data-bs-dismiss="modal" type="button">Cancel</button>
                        <button class="btn btn-primary" type="submit">Register Organization</button>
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
        const filterButtons = document.querySelectorAll('.filter-pill[data-filter]');
        const searchInput = document.getElementById('orgSearchInput');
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
<?=

    renderadminFooter();
?>