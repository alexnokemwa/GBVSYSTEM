<?php
renderadminHeader();
?>
<?php
renderadminNav();
?>
<div id="main-content">
    <?php
    renderadminTopnav();
    ?>
    <div class="p-4 p-lg-5">
        <div class="row align-items-end mb-5 gy-4">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2" style="font-size: 12px; font-weight: 500;">
                        <li class="breadcrumb-item text-muted">Console</li>
                        <li aria-current="page" class="breadcrumb-item active text-primary">Notifications</li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black mb-2" style="font-weight: 900;">Notification Center</h1>
                <p class="text-muted mb-0" style="max-width: 680px;">Manage critical alerts, review system messages,
                    and coordinate platform-wide broadcasts from one shared command surface.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex gap-2 justify-content-lg-end align-items-center">
                    <span class="status-active small fw-bold d-inline-flex align-items-center">
                        <span class="status-dot"></span> System Online
                    </span>
                    <button class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary border-0"
                        style="background-color: #e7e8e9;">
                        <span class="material-symbols-outlined me-1" style="font-size: 20px;">download</span> Export
                        Feed
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-card primary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Active Alerts</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">18</h3>
                    <div class="text-danger small fw-bold">3 require immediate action</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card secondary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Broadcast Reach</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">1,248</h3>
                    <div class="text-muted small">Personnel reached today</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card tertiary">
                    <p class="text-uppercase text-muted fw-bold mb-1" style="font-size: 10px; letter-spacing: 1px;">
                        Messages Sent</p>
                    <h3 class="fw-black mb-3" style="font-weight: 900;">24</h3>
                    <div class="text-success small fw-bold">Last sent 14 minutes ago</div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-7">
                <div class="table-container shadow-sm">
                    <div class="table-inner">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mb-4">
                            <div class="d-flex p-1 bg-light rounded-pill" style="background-color: #f1f3f5 !important;">
                                <button class="filter-pill active">System Alerts</button>
                                <button class="filter-pill">Broadcasts</button>
                                <button class="filter-pill">Archived</button>
                            </div>
                            <div class="position-relative w-100" style="max-width: 320px;">
                                <span class="material-symbols-outlined search-icon">search</span>
                                <input class="form-control border-0 rounded-3 py-2 ps-5"
                                    placeholder="Search alerts or messages..." style="background-color: #f1f3f5; font-size: 14px;"
                                    type="text" />
                            </div>
                        </div>

                        <div class="alert-item d-flex align-items-start border-danger bg-white shadow-sm">
                            <div class="p-2 bg-danger-subtle rounded text-danger me-3">
                                <span class="material-symbols-outlined">warning</span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="fw-bold small text-dark">Emergency Response Required</div>
                                    <span class="badge badge-type bg-danger-subtle text-danger">Critical</span>
                                </div>
                                <div class="text-muted small mb-2">Incident #4922 reported in Area 4 requires immediate
                                    officer dispatch. High-risk situation flagged.</div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small fw-medium">2 minutes ago</span>
                                    <a class="text-decoration-none small fw-bold" href="#">Take Action</a>
                                </div>
                            </div>
                        </div>

                        <div class="alert-item d-flex align-items-start border-primary bg-white shadow-sm">
                            <div class="p-2 bg-primary-subtle rounded text-primary me-3">
                                <span class="material-symbols-outlined">dns</span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="fw-bold small text-dark">Server Synchronization Complete</div>
                                    <span class="badge badge-type badge-case-worker">System</span>
                                </div>
                                <div class="text-muted small mb-2">All district records have been mirrored to the
                                    national database for the 08:00 cycle.</div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small fw-medium">45 minutes ago</span>
                                    <a class="text-decoration-none small fw-bold" href="#">View Logs</a>
                                </div>
                            </div>
                        </div>

                        <div class="alert-item d-flex align-items-start border-success bg-white shadow-sm mb-0">
                            <div class="p-2 bg-success-subtle rounded text-success me-3">
                                <span class="material-symbols-outlined">campaign</span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="fw-bold small text-dark">Quarterly Policy Update</div>
                                    <span class="badge badge-type badge-survivor">Information</span>
                                </div>
                                <div class="text-muted small mb-2">The revised counselor-client confidentiality
                                    protocols for 2024 are now available for review.</div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small fw-medium">3 hours ago</span>
                                    <a class="text-decoration-none small fw-bold" href="#">Read Policy</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="summary-card-blue h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="material-symbols-outlined fs-2">podcasts</span>
                        <div>
                            <h4 class="fw-bold mb-0">Compose Broadcast</h4>
                            <p class="small opacity-75 mb-0">Send immediate updates to relevant personnel groups.</p>
                        </div>
                    </div>
                    <div class="card border-0 rounded-4 mt-4">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="form-label">Target Group</label>
                                <select class="form-select">
                                    <option>All District Officers</option>
                                    <option>Medical Support Team</option>
                                    <option>Legal Counsel Division</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <input class="form-control" placeholder="Enter broadcast headline" type="text" />
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Message Body</label>
                                <textarea class="form-control" placeholder="Type your broadcast message here..."
                                    rows="5"></textarea>
                            </div>
                            <div class="row g-2">
                                <div class="col-8">
                                    <button
                                        class="btn btn-primary w-100 py-3 rounded-3 fw-bold d-flex align-items-center justify-content-center gap-2">
                                        <span class="material-symbols-outlined fs-5">send</span> Send Broadcast
                                    </button>
                                </div>
                                <div class="col-4">
                                    <button class="btn btn-light w-100 py-3 rounded-3 fw-bold text-muted">Draft</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer
            class="mt-auto py-4 px-0 border-top border-light d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <div class="text-muted text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 1px;">© 2024 GBV
                Support Kenya - Notification Console</div>
            <div class="d-flex gap-4">
                <a class="text-decoration-none text-muted text-uppercase fw-bold" href="#"
                    style="font-size: 10px; letter-spacing: 1px;">Alert Policy</a>
                <a class="text-decoration-none text-muted text-uppercase fw-bold" href="#"
                    style="font-size: 10px; letter-spacing: 1px;">Broadcast History</a>
                <a class="text-decoration-none text-muted text-uppercase fw-bold" href="#"
                    style="font-size: 10px; letter-spacing: 1px;">Delivery Status</a>
            </div>
        </footer>
    </div>
</div>
<?php
renderadminFooter();
?>
