<?php
renderadminHeader();
?>
<?php
renderadminNav();
?>



<!-- Content Area -->
<div id="main-content">
    <!-- Top Navbar -->
    <?php
    renderadminTopnav();
    ?>
    <!-- Header Section -->
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="fw-bold mb-1">Case Management</h2>
            <p class="text-muted small fw-medium mb-0">Monitoring and coordinating 1,284 ongoing sanctuary
                protocols.</p>
        </div>
        <div class="col-auto d-flex gap-2">
            <button class="btn btn-secondary rounded-xl px-4 py-2 fw-bold d-flex align-items-center gap-2">
                <span class="material-symbols-outlined fs-6">add</span> New Case
            </button>
            <button
                class="btn btn-outline-secondary bg-white border-light text-dark rounded-xl px-4 py-2 fw-bold d-flex align-items-center gap-2">
                <span class="material-symbols-outlined fs-6">download</span> Export
            </button>
        </div>
    </div>
    <!-- Dashboard Stats -->
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card stat-card-primary border-0 rounded-xl h-100 p-4 shadow-sm">
                <div class="card-body">
                    <span class="text-uppercase fw-bold small opacity-75 d-block mb-2"
                        style="letter-spacing: 1px;">Enterprise Capacity</span>
                    <h3 class="display-4 fw-bolder mb-3">1,284</h3>
                    <p class="mb-4 opacity-75">Active cases across all sanctuary sectors. Currently at 84%
                        capacity utilization.</p>
                    <div class="d-flex gap-3">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3 flex-fill">
                            <small class="d-block opacity-75 mb-1">Priority High</small>
                            <span class="h4 fw-bold">142</span>
                        </div>
                        <div class="bg-white bg-opacity-10 rounded-3 p-3 flex-fill">
                            <small class="d-block opacity-75 mb-1">Pending Reviews</small>
                            <span class="h4 fw-bold">56</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 rounded-xl h-100 p-3 shadow-sm">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0">Recent Updates</h6>
                    <a class="small text-decoration-none fw-bold text-primary" href="#">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush border-0">
                        <div class="list-group-item border-0 d-flex gap-3 px-0 py-3">
                            <div class="avatar-circle bg-success bg-opacity-10 text-success">
                                <span class="material-symbols-outlined fs-6">check_circle</span>
                            </div>
                            <div class="lh-sm">
                                <div class="fw-bold small">Case #8821 Closed</div>
                                <small class="text-muted d-block mt-1">Final report validated by Senior Lead
                                    Sarah J.</small>
                                <small class="text-muted opacity-50 fw-bold" style="font-size: 10px;">12 mins
                                    ago</small>
                            </div>
                        </div>
                        <div class="list-group-item border-0 d-flex gap-3 px-0 py-3">
                            <div class="avatar-circle bg-primary bg-opacity-10 text-primary">
                                <span class="material-symbols-outlined fs-6">person_add</span>
                            </div>
                            <div class="lh-sm">
                                <div class="fw-bold small">New Intake: John D.</div>
                                <small class="text-muted d-block mt-1">Assigned to Worker: Marcus V. (West
                                    Wing)</small>
                                <small class="text-muted opacity-50 fw-bold" style="font-size: 10px;">45 mins
                                    ago</small>
                            </div>
                        </div>
                        <div class="list-group-item border-0 d-flex gap-3 px-0 pt-3">
                            <div class="avatar-circle bg-danger bg-opacity-10 text-danger">
                                <span class="material-symbols-outlined fs-6">warning</span>
                            </div>
                            <div class="lh-sm">
                                <div class="fw-bold small">Incident Log #404</div>
                                <small class="text-muted d-block mt-1">Unscheduled maintenance required in
                                    Sector 4.</small>
                                <small class="text-muted opacity-50 fw-bold" style="font-size: 10px;">2 hours
                                    ago</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Filters & Table -->
    <div class="p-4 bg-light bg-opacity-50 rounded-xl mb-4 border shadow-inner">
        <div class="row align-items-center g-3 mb-4">
            <div class="col-xl-auto">
                <div class="bg-secondary bg-opacity-10 p-1 rounded-3 d-inline-flex gap-1 filter-tabs">
                    <button class="btn active">All Cases</button>
                    <button class="btn">Transfers</button>
                    <button class="btn">Archived</button>
                </div>
            </div>
            <div class="col-xl">
                <div class="row g-2 justify-content-xl-end">
                    <div class="col-md-3">
                        <select class="form-select form-select-sm fw-bold border-0 bg-white rounded-3 py-2">
                            <option>All Counties</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select form-select-sm fw-bold border-0 bg-white rounded-3 py-2">
                            <option>All Statuses</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select form-select-sm fw-bold border-0 bg-white rounded-3 py-2">
                            <option>Worker: Any</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-container">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Case ID</th>
                        <th>Assigned Worker</th>
                        <th>Status</th>
                        <th>County</th>
                        <th>Last Update</th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-bold text-primary">CS-9921</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle bg-primary bg-opacity-10 text-primary">MV</div>
                                <span class="fw-medium">Marcus Valerius</span>
                            </div>
                        </td>
                        <td><span class="status-badge bg-active">Active</span></td>
                        <td class="text-muted fw-medium">West County</td>
                        <td class="text-muted">Today, 09:42 AM</td>
                        <td class="text-end">
                            <button class="btn btn-link text-muted p-0"><span
                                    class="material-symbols-outlined">more_vert</span></button>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">CS-9844</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle bg-danger bg-opacity-10 text-danger">SJ</div>
                                <span class="fw-medium">Sarah Jenkins</span>
                            </div>
                        </td>
                        <td><span class="status-badge bg-pending">Pending Approval</span></td>
                        <td class="text-muted fw-medium">East River</td>
                        <td class="text-muted">Yesterday, 04:15 PM</td>
                        <td class="text-end">
                            <button class="btn btn-link text-muted p-0"><span
                                    class="material-symbols-outlined">more_vert</span></button>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">CS-9712</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle bg-light text-muted">AK</div>
                                <span class="fw-medium">Avery Klein</span>
                            </div>
                        </td>
                        <td><span class="status-badge bg-closed">Closed</span></td>
                        <td class="text-muted fw-medium">North Highlands</td>
                        <td class="text-muted">Oct 12, 2023</td>
                        <td class="text-end">
                            <button class="btn btn-link text-muted p-0"><span
                                    class="material-symbols-outlined">more_vert</span></button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="p-3 bg-white border-top d-flex justify-content-between align-items-center">
                <small class="text-muted fw-medium">Showing <b>1-10</b> of <b>1,284</b> cases</small>
                <nav aria-label="Table pagination">
                    <ul class="pagination pagination-sm mb-0 gap-1">
                        <li class="page-item"><a class="page-link rounded border-0" href="#"><span
                                    class="material-symbols-outlined fs-6">chevron_left</span></a></li>
                        <li class="page-item active"><a class="page-link rounded border-0 fw-bold px-3 bg-primary"
                                href="#">1</a></li>
                        <li class="page-item"><a class="page-link rounded border-0 fw-bold px-3 text-dark"
                                href="#">2</a></li>
                        <li class="page-item"><a class="page-link rounded border-0 fw-bold px-3 text-dark"
                                href="#">3</a></li>
                        <li class="page-item"><a class="page-link rounded border-0" href="#"><span
                                    class="material-symbols-outlined fs-6">chevron_right</span></a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <!-- Info Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card border-0 rounded-xl p-4 shadow-sm h-100 flex-row align-items-center gap-4">
                <div class="avatar-circle bg-primary bg-opacity-10 text-primary" style="width: 64px; height: 64px;">
                    <span class="material-symbols-outlined fs-1"
                        style="font-variation-settings: 'FILL' 1;">encrypted</span>
                </div>
                <div>
                    <h6 class="fw-bold mb-1">Secure Data Custody</h6>
                    <p class="small text-muted mb-2">End-to-end AES-256 encryption active for all case records
                        and partner communications.</p>
                    <div class="d-flex align-items-center gap-2">
                        <span class="bg-success rounded-circle" style="width: 8px; height: 8px;"></span>
                        <span class="text-success fw-bold text-uppercase"
                            style="font-size: 9px; letter-spacing: 1px;">System Verified</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 rounded-xl p-4 shadow-sm h-100 flex-row align-items-center gap-4">
                <div class="avatar-circle bg-success bg-opacity-10 text-success" style="width: 64px; height: 64px;">
                    <span class="material-symbols-outlined fs-1"
                        style="font-variation-settings: 'FILL' 1;">upload_file</span>
                </div>
                <div>
                    <h6 class="fw-bold mb-1">Bulk Import Records</h6>
                    <p class="small text-muted mb-2">Batch process legacy data from CSV or XML. Automatic field
                        mapping and conflict resolution.</p>
                    <button class="btn btn-link p-0 text-primary small fw-bold text-decoration-none">Start New
                        Batch Import</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer -->
    <footer class="mt-5 pt-4 border-top text-muted d-flex flex-wrap justify-content-between align-items-center gap-3">
        <p class="small mb-0 fw-medium">© 2024 The Sanctuary. Professional Case Management Environment. All
            Rights Reserved.</p>
        <div class="d-flex align-items-center gap-4">
            <small class="bg-light border px-2 py-1 rounded font-monospace" style="font-size: 10px;">Session ID:
                49B-201-9X7</small>
            <div class="d-flex gap-3">
                <a class="small text-muted text-decoration-none" href="#">Privacy Policy</a>
                <a class="small text-muted text-decoration-none" href="#">Audit Logs</a>
            </div>
        </div>
    </footer>
</div>

<?=

    renderadminFooter();
?>
