<?php
renderadminHeader();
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
                        <h2 class="display-4 fw-black my-2">1,284</h2>
                        <div class="badge-growth d-inline-flex align-items-center">
                            <span class="material-symbols-outlined fs-6 me-1">trending_up</span>
                            +12.4% this quarter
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
                    <h3 class="fw-extrabold mt-1">42</h3>
                    <p class="small text-muted mt-2 mb-0">Requires verification</p>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card h-100 p-4 border-start border-4 border-success">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center mb-4"
                        style="width: 48px; height: 48px;">
                        <span class="material-symbols-outlined">home_health</span>
                    </div>
                    <small class="text-uppercase fw-bold text-muted ls-wide">Active Safe Houses</small>
                    <h3 class="fw-extrabold mt-1">916</h3>
                    <p class="small text-muted mt-2 mb-0">Currently operational</p>
                </div>
            </div>
            <!-- Health Card -->
            <div class="col-12">
                <div class="card stat-card-blue p-4 border-0">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center g-3">
                        <div>
                            <small class="text-uppercase fw-bold opacity-75 ls-wide">Network Health</small>
                            <div class="d-flex align-items-center gap-4 mt-2">
                                <h2 class="fw-black mb-0">98.2%</h2>
                                <div class="flex-grow-1 bg-white bg-opacity-20 rounded-pill"
                                    style="height: 10px; min-width: 200px;">
                                    <div class="bg-white h-100 rounded-pill" style="width: 98%;"></div>
                                </div>
                            </div>
                        </div>
                        <p class="small opacity-75 mb-0 mt-3 mt-md-0">Operational stability across all global
                            regions.</p>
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
                        <!-- Row 1 -->
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img alt="Logo" class="org-logo bg-primary-subtle"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDZw1mYIno7zDbbTOA8pO6g_taGA6J3soWOqFdFXeRu8WIVLxjRwMon1nhf7JN8Rcp_P-Xo1J1RNsQVbTg2eP5v_JVHCUDIs6Ir4ULoQ1_9XnsljLP6EBUEvc_jYv5im4feuU-QJHhDdRVexUXGCPySZmXu9Oi1_2GZookUAupYJ03CrV0-Ms3xmWOVeBT01yh3YHeRiq82VCpgOT_WNLL9RxDzYxdGQIyG0pb-XzTjpalo_63CdiKr56A-N3CxMlpBOk4C3aVF2h3q" />
                                    <div>
                                        <div class="fw-bold">Beacon Hope International</div>
                                        <div class="small text-muted">ID: BH-2093-AF</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status-pill bg-primary bg-opacity-10 text-primary">NGO</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-1 small fw-medium">
                                    <span class="material-symbols-outlined text-success fs-6">verified</span>
                                    Tier 1 Certified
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
                        <!-- Row 2 -->
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="org-logo bg-light d-flex align-items-center justify-content-center">
                                        <span class="material-symbols-outlined text-muted">apartment</span>
                                    </div>
                                    <div>
                                        <div class="fw-bold">North Star Logistics</div>
                                        <div class="small text-muted">ID: NS-4421-EU</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status-pill bg-light text-muted">Corporate Sponsor</span></td>
                            <td><span class="small text-muted fst-italic">Documentation Pending</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-2 small fw-bold text-muted">
                                    <div class="rounded-circle bg-secondary-subtle" style="width: 8px; height: 8px;">
                                    </div>
                                    Pending Approval
                                </div>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-light btn-sm rounded-circle p-2">
                                    <span class="material-symbols-outlined fs-5">more_vert</span>
                                </button>
                            </td>
                        </tr>
                        <!-- Row 3 -->
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img alt="Logo" class="org-logo bg-danger-subtle"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAnIBrweTKX8Y0s3CznRbF0UUxI74TW5R9XcB1B4H14q7SMi9cXCLy_5y1L-Wr8m-8I5pFfrvYDELxDTDO1QI7qslZ6Pjs5vr2gw9TKz8Qo-kF7Vk8kHhQHQ5HJkDyp1zQ-kvoB46ttxK4D1I317983y1HkFmep3ip1DoqWNQGN9OX5CnfqFX7FSvWm3Ftf25xnPeCRBfatKBER7JfnSQjT1jtuuxt27J6lXv5kRHNHVnQhx0lZemq37p202KQgwmfYUht-PYjwrRCd" />
                                    <div>
                                        <div class="fw-bold">Saint Jude Relief Clinic</div>
                                        <div class="small text-muted">ID: SJ-1102-NA</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status-pill bg-success bg-opacity-10 text-success">Medical
                                    Facility</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-1 small fw-medium">
                                    <span class="material-symbols-outlined text-success fs-6">verified</span>
                                    Fully Compliant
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
                        <!-- Row 4 -->
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="org-logo bg-light d-flex align-items-center justify-content-center">
                                        <span class="material-symbols-outlined text-muted">cottage</span>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Unity Housing Group</div>
                                        <div class="small text-muted">ID: UH-8821-SA</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status-pill bg-light text-muted">Shelter Provider</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-1 small fw-bold text-danger">
                                    <span class="material-symbols-outlined fs-6">warning</span>
                                    Audit Required
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2 small fw-bold text-danger">
                                    <div class="rounded-circle bg-danger" style="width: 8px; height: 8px;"></div>
                                    Suspended
                                </div>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-light btn-sm rounded-circle p-2">
                                    <span class="material-symbols-outlined fs-5">more_vert</span>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center p-4 border-top">
                <small class="text-muted mb-3 mb-sm-0">Showing 1 to 4 of 1,284 entries</small>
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
