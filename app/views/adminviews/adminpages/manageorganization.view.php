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
<div id="main-content">
    <!-- Top Navbar -->
    <?php
    renderadminTopnav();
    ?>
    <!-- Page Content -->
    <div class="container-fluid p-4 p-md-5" style="max-width: 1600px;">
        <!-- Header -->
        <div class="row align-items-end mb-5 g-4">
            <div class="col-md-8">
                <h1 class="fw-extrabold display-6 mb-1">Partner Directory</h1>
                <p class="text-muted mb-0 lead fs-6" style="max-width: 700px;">Oversee and manage your global
                    network of certified organizations and active safe house operations from a unified sanctuary.
                </p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="d-flex gap-2 justify-content-md-end">
                    <button class="btn btn-light fw-bold px-4 py-2 rounded-3 border-0">Download Report</button>
                    <button
                        class="btn btn-success fw-bold px-4 py-2 rounded-3 shadow-sm d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">add_circle</span>
                        Register Partner
                    </button>
                </div>
            </div>
        </div>
        <!-- Bento Stats Grid -->
        <div class="row g-4 mb-5">
            <!-- Growth Card -->
            <div class="col-lg-6">
                <div class="card h-100 p-4 border-0 position-relative overflow-hidden">
                    <div class="position-relative z-1">
                        <small class="text-uppercase fw-bold text-muted ls-wide">Total Network Growth</small>
                        <h2 class="display-4 fw-black my-2"><?= number_format((int) ($summary->total_organizations ?? 0)) ?></h2>
                        <div class="badge-growth d-inline-flex align-items-center">
                            <span class="material-symbols-outlined fs-6 me-1">trending_up</span>
                            Registered organizations
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 end-0 opacity-10" style="width: 250px;">
                        <img alt="Growth" class="img-fluid"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDAF6NMFNFg8yFH8rQpQTHsXS3iRqbgWiS6FOZ-A9UmEVjM2huGKIMAfGpx26j6HcZh8QYSvOHs_htQcnWomGw-LqF5tx8yvuEyJexWkJKLNZgJxNcEg8wOSyKxnjlA4BDmOIQ8yn-N-4CBCvEu5TW37BRRrBT0STNTOiqyRyIT7t2tV7ptvWhtkR4hazT0O9xAaKUmSe8NRuR9cCaR1_sMMPIOUidZdgZTwxqXQprwxZ75FrqwzL0ppsz-be3JPzCcoP7Q7On_VYIN" />
                    </div>
                </div>
            </div>
            <!-- Status Column -->
            <div class="col-lg-3">
                <div class="card h-100 p-4 border-start border-4 border-primary">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center mb-4"
                        style="width: 48px; height: 48px;">
                        <span class="material-symbols-outlined">pending_actions</span>
                    </div>
                    <small class="text-uppercase fw-bold text-muted ls-wide">Awaiting Approval</small>
                    <h3 class="fw-extrabold mt-1"><?= number_format((int) ($summary->ngos ?? 0)) ?></h3>
                    <p class="small text-muted mt-2 mb-0">NGO partners on record</p>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card h-100 p-4 border-start border-4 border-success">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center mb-4"
                        style="width: 48px; height: 48px;">
                        <span class="material-symbols-outlined">home_health</span>
                    </div>
                    <small class="text-uppercase fw-bold text-muted ls-wide">Active Safe Houses</small>
                    <h3 class="fw-extrabold mt-1"><?= number_format((int) ($summary->medical_facilities ?? 0)) ?></h3>
                    <p class="small text-muted mt-2 mb-0">Medical facilities registered</p>
                </div>
            </div>
            <!-- Health Card -->
            <div class="col-12">
                <div class="card stat-card-blue p-4 border-0">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center g-3">
                        <div>
                            <small class="text-uppercase fw-bold opacity-75 ls-wide">Network Health</small>
                            <div class="d-flex align-items-center gap-4 mt-2">
                                <h2 class="fw-black mb-0"><?= number_format((int) ($summary->counties_covered ?? 0)) ?>
                                </h2>
                                <div class="flex-grow-1 bg-white bg-opacity-20 rounded-pill"
                                    style="height: 10px; min-width: 200px;">
                                    <div class="bg-white h-100 rounded-pill"
                                        style="width: <?= min(100, max(8, ((int) ($summary->counties_covered ?? 0)) * 10)) ?>%;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="small opacity-75 mb-0 mt-3 mt-md-0">Distinct counties currently represented in the
                            partner network.</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Directory Management -->
        <div class="table-container p-2">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center p-4 gap-3">
                <div class="d-flex align-items-center gap-2 overflow-auto w-100 w-md-auto pb-2 pb-md-0">
                    <span class="fw-bold text-muted small text-nowrap me-2">Filter By:</span>
                    <select class="form-select form-select-sm border-0 bg-light rounded-3 px-3 fw-medium"
                        style="width: auto;">
                        <option>All Types</option>
                        <option>NGO</option>
                    </select>
                    <select class="form-select form-select-sm border-0 bg-light rounded-3 px-3 fw-medium"
                        style="width: auto;">
                        <option>Status: All</option>
                        <option>Active</option>
                    </select>
                    <button class="btn btn-link text-muted p-0">
                        <span class="material-symbols-outlined fs-5">filter_list_off</span>
                    </button>
                </div>
                <div class="position-relative search-container w-100 w-md-auto" style="min-width: 280px;">
                    <span class="material-symbols-outlined fs-6">search</span>
                    <input class="form-control form-control-sm border-0 bg-light rounded-3 ps-5"
                        placeholder="Search directory..." type="text" />
                </div>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Organization Name</th>
                            <th>Type</th>
                            <th>Verification</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($organizations)): ?>
                            <?php foreach ($organizations as $organization): ?>
                                <?php
                                $type = (string) $organization->org_type;
                                $isMedical = stripos($type, 'hospital') !== false || stripos($type, 'medical') !== false || stripos($type, 'clinic') !== false;
                                $typeClass = $type === 'NGO' ? 'bg-primary bg-opacity-10 text-primary' : ($isMedical ? 'bg-success bg-opacity-10 text-success' : 'bg-light text-muted');
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="org-logo bg-light d-flex align-items-center justify-content-center">
                                                <span class="material-symbols-outlined text-muted">corporate_fare</span>
                                            </div>
                                            <div>
                                                <div class="fw-bold"><?= esc($organization->org_name) ?></div>
                                                <div class="small text-muted">Admin: <?= esc($organization->admin_name) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="status-pill <?= $typeClass ?>"><?= esc($type) ?></span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1 small fw-medium">
                                            <span class="material-symbols-outlined text-success fs-6">verified</span>
                                            <?= esc($organization->county) ?>, <?= esc($organization->ward) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2 small fw-bold">
                                            <div class="rounded-circle bg-success" style="width: 8px; height: 8px;"></div>
                                            Active
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <button class="btn btn-light btn-sm rounded-circle p-2">
                                            <span class="material-symbols-outlined fs-5">more_vert</span>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td class="py-4 text-muted" colspan="5">No organizations have been registered yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center p-4 border-top">
                <small class="text-muted mb-3 mb-sm-0">Showing <?= count($organizations) ?>
                    organization<?= count($organizations) === 1 ? '' : 's' ?> in the current snapshot</small>
                <nav>
                    <ul class="pagination pagination-sm mb-0 gap-1">
                        <li class="page-item"><a class="page-link border-0 bg-light rounded-3 p-2 d-flex" href="#"><span
                                    class="material-symbols-outlined fs-6">chevron_left</span></a></li>
                        <li class="page-item active"><a class="page-link border-0 rounded-3 px-3 fw-bold" href="#">1</a>
                        </li>
                        <li class="page-item"><a class="page-link border-0 bg-light rounded-3 px-3 fw-bold text-dark"
                                href="#">2</a>
                        </li>
                        <li class="page-item"><a class="page-link border-0 bg-light rounded-3 px-3 fw-bold text-dark"
                                href="#">3</a>
                        </li>
                        <li class="page-item"><a class="page-link border-0 bg-light rounded-3 p-2 d-flex" href="#"><span
                                    class="material-symbols-outlined fs-6">chevron_right</span></a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Floating Help Button -->
<button class="btn-help shadow-lg" title="Need Support?">
    <span class="material-symbols-outlined">help_outline</span>
</button>
<?=

    renderadminFooter();
?>
