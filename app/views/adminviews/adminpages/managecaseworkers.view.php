<?php
renderadminHeader();
?>
<?php
renderadminNav();
?>

<!-- Main Content -->
<div id="main-content">
    <!-- Top Navbar -->
    <?php
    renderadminTopnav();
    ?>
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <span class="text-primary text-uppercase fw-bold small"
                style="letter-spacing: 0.1em; font-size: 0.65rem;">Administrative Dashboard</span>
            <h2 class="fw-bold mt-1">Case Worker Management</h2>
        </div>
        <div class="d-flex gap-3">
            <button class="btn btn-light fw-semibold text-muted px-4 py-2 rounded-3 border-0">
                <span class="material-symbols-outlined me-1 fs-5">download</span> Export Report
            </button>
            <button class="btn btn-primary-custom">
                <span class="material-symbols-outlined me-1 fs-5">person_add</span> Add New Worker
            </button>
        </div>
    </div>
    <!-- Summary Stats Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card-stat">
                <p class="text-muted small fw-bold text-uppercase mb-2" style="letter-spacing: 0.05em;">Total Active
                    Workers</p>
                <div class="d-flex align-items-baseline gap-2">
                    <h3 class="fw-bold mb-0">142</h3>
                    <span class="text-success small fw-bold">+4% <span
                            class="material-symbols-outlined fs-6">trending_up</span></span>
                </div>
                <div class="progress mt-3">
                    <div class="progress-bar bg-primary" style="width: 70%"></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat">
                <p class="text-muted small fw-bold text-uppercase mb-2" style="letter-spacing: 0.05em;">Active Cases
                </p>
                <div class="d-flex align-items-baseline gap-2">
                    <h3 class="fw-bold mb-0">892</h3>
                    <span class="text-muted small">Live Load</span>
                </div>
                <div class="d-flex mt-3">
                    <img alt="User" class="rounded-circle border border-white"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBim9eo9ZzvRO2TX163RPAakxzxKEpnQHAdEXK9AQ2kPyC4ltuJyB5HGIf49ZbHsIs1Q0R6pKwS8MPuKuAkWl-5lha6-_CuRlk_VcBw7DOObwbRSK9exHbCcMjgccyWPthC-toYmlQqtfkwBqShExNW1GfsW52vaja4iG0xnlnzpTEpxeaXZw5r0eyCJoXQIBRdpOcHZQqE-hn9hWcJPXWLIEdY-tqrZi9zV6gNEoQtEXrWqQAR-UxoRaQNXcoG3NkoIyP563zlAgl2"
                        style="width: 24px; height: 24px; margin-right: -8px;" />
                    <img alt="User" class="rounded-circle border border-white"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCo1S1P6PG4yMZlFt87vgJfFt3o9KeqthjakeQTJGS0O4ps_pXdFeM-sCREUcnH_4ICqV51r9ywP9-1BtU0dgYJM7AiHQD1aT9s9tPMxDhK3hb6Qwex2mSuD5H-W7i-VLIWSIcp8z-sCGr_xRenkfWvkUEkCR-26VC0YH6G7TgdPTE78SYo7jFgJlRgJhLNsCUwpeHGyuSjyQ6oPtHpKCO4EzESclxDzf3GVhnRlSxZiDOORz3G0hyqbdpPfqCQm-ckhxToVQmzzp_F"
                        style="width: 24px; height: 24px; margin-right: -8px;" />
                    <div class="bg-light rounded-circle border border-white d-flex align-items-center justify-content-center text-muted fw-bold"
                        style="width: 24px; height: 24px; font-size: 8px;">+800</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat">
                <p class="text-muted small fw-bold text-uppercase mb-2" style="letter-spacing: 0.05em;">Regions
                    Covered</p>
                <div class="d-flex align-items-baseline gap-2">
                    <h3 class="fw-bold mb-0">18</h3>
                    <span class="text-muted small font-italic">Tri-State</span>
                </div>
                <div class="d-flex gap-1 mt-3">
                    <span class="badge-pill bg-primary-subtle text-primary">North</span>
                    <span class="badge-pill bg-primary-subtle text-primary">Central</span>
                    <span class="badge-pill bg-primary-subtle text-primary">Metro</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat" style="background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);">
                <p class="text-danger small fw-bold text-uppercase mb-2" style="letter-spacing: 0.05em;">Critical
                    Capacity</p>
                <div class="d-flex align-items-center gap-2">
                    <h3 class="fw-bold mb-0 text-danger">92%</h3>
                    <span class="material-symbols-outlined text-danger">warning</span>
                </div>
                <p class="small text-muted mt-2 mb-0" style="font-size: 0.65rem;">Immediate allocation required in
                    North sector.</p>
            </div>
        </div>
    </div>
    <!-- Table Section -->
    <section class="table-container mb-5">
        <div class="px-4 py-3 d-flex justify-content-between align-items-center border-bottom border-light">
            <h5 class="fw-bold mb-0">Workforce Directory</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-link text-muted p-1"><span
                        class="material-symbols-outlined">filter_list</span></button>
                <button class="btn btn-link text-muted p-1"><span class="material-symbols-outlined">sort</span></button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Case Worker</th>
                        <th>Region</th>
                        <th>Role</th>
                        <th>Current Workload</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="position-relative">
                                    <img alt="Worker" class="worker-avatar"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuD6i3IwXjm-Nd8d_5iGiaInC7k8zWqFIPnco1WT8ADZFEyn-ASAUG43oEUy4DPo3oaLOqyigdW_I0BKR7y9QzmUApKw0-CTIgWEYQ80rUHCGRr4owsiSWWwiLXACIQJ2U-JXwQoXg5hpuODc46-Bjh89L_ltUGlsPaF-zZ-D07zTOxRazXwpJUuXpiTzGHiKcgqLR87FfKzdNoIlguhlgU2qCZYxpBvjrfSZeYiC_Kof6D6xilQMkFN64OC5mMe4NO85G9Xil8oU7vg" />
                                    <span
                                        class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle"
                                        style="width: 10px; height: 10px;"></span>
                                </div>
                                <div>
                                    <div class="fw-bold small">Dr. Marcus Vance</div>
                                    <div class="text-muted" style="font-size: 0.65rem;">mvance@sanctuary.org</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="small fw-medium text-muted">Northwest Metro</span></td>
                        <td><span class="badge-pill">Clinical Lead</span></td>
                        <td style="width: 250px;">
                            <div class="d-flex justify-content-between small fw-bold mb-1" style="font-size: 0.65rem;">
                                <span>85%</span>
                                <span class="text-muted">17/20 Cases</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-primary" style="width: 85%"></div>
                            </div>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-link text-muted p-1"><span
                                    class="material-symbols-outlined fs-5">edit</span></button>
                            <button class="btn btn-link text-muted p-1"><span
                                    class="material-symbols-outlined fs-5">more_vert</span></button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="position-relative">
                                    <img alt="Worker" class="worker-avatar"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAOugRjc-qBjvs36oYHh6xUflOfBvFNhizgQcMAraJEAW3JX15-96LxsgJbLjyVvh30DYPUPieOPldnqFHdaYyD1vRjuAXrwcb8Ci3Pxa85258ptqYfE0PRQB0xucs7j46CmaE_5vO2w6Dk26zv9ACkk1we2ev2MVtFRBJAdsLOfuBS9Nkn9gHAskahCgKIzwJ1IKPhmf0T0F0AicB4g8P-dQicK1_1UmfrLvoY3-CDbMaoxbGFSh_lt4CVVqSPwh1TrFC4fMKQmOyh" />
                                    <span
                                        class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle"
                                        style="width: 10px; height: 10px;"></span>
                                </div>
                                <div>
                                    <div class="fw-bold small">Sarah Jenkins</div>
                                    <div class="text-muted" style="font-size: 0.65rem;">sjenkins@sanctuary.org</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="small fw-medium text-muted">South Sector</span></td>
                        <td><span class="badge-pill">Field Officer</span></td>
                        <td style="width: 250px;">
                            <div class="d-flex justify-content-between small fw-bold mb-1" style="font-size: 0.65rem;">
                                <span>45%</span>
                                <span class="text-muted">9/20 Cases</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: 45%"></div>
                            </div>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-link text-muted p-1"><span
                                    class="material-symbols-outlined fs-5">edit</span></button>
                            <button class="btn btn-link text-muted p-1"><span
                                    class="material-symbols-outlined fs-5">more_vert</span></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 bg-light d-flex justify-content-between align-items-center">
            <span class="small fw-bold text-muted">Showing 1-10 of 142 Case Workers</span>
            <div class="d-flex gap-3">
                <button class="btn btn-link btn-sm text-decoration-none fw-bold p-0">Previous</button>
                <button class="btn btn-link btn-sm text-decoration-none fw-bold p-0">Next</button>
            </div>
        </div>
    </section>
    <!-- Bottom Sections -->
    <div class="row g-4">
        <!-- Capacity Planning -->
        <div class="col-lg-7">
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <div class="d-flex justify-content-between mb-4">
                    <div>
                        <h5 class="fw-bold mb-1">Capacity Planning</h5>
                        <p class="text-muted small mb-0">Resource allocation across metropolitan zones</p>
                    </div>
                    <span class="badge bg-success-subtle text-success fw-bold small p-2 px-3 rounded-pill"
                        style="font-size: 10px;">LIVE FEED</span>
                </div>
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small fw-bold d-flex align-items-center gap-2">
                            <span class="rounded-circle bg-success" style="width: 8px; height: 8px;"></span> Optimal
                            Zones
                        </span>
                        <span class="text-muted small fw-bold">12 Active</span>
                    </div>
                    <div class="row gx-1">
                        <div class="col-3">
                            <div class="progress" style="height: 12px;">
                                <div class="progress-bar bg-success" style="width: 80%"></div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="progress" style="height: 12px;">
                                <div class="progress-bar bg-success" style="width: 65%"></div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="progress" style="height: 12px;">
                                <div class="progress-bar bg-success" style="width: 72%"></div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="progress" style="height: 12px;">
                                <div class="progress-bar bg-success" style="width: 45%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small fw-bold d-flex align-items-center gap-2">
                            <span class="rounded-circle bg-danger" style="width: 8px; height: 8px;"></span> Overload
                            Risks
                        </span>
                        <span class="text-danger small fw-bold">6 Regions Flagged</span>
                    </div>
                    <div class="row gx-1">
                        <div class="col-3">
                            <div class="progress" style="height: 12px;">
                                <div class="progress-bar bg-danger" style="width: 95%"></div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="progress" style="height: 12px;">
                                <div class="progress-bar bg-danger" style="width: 92%"></div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="progress" style="height: 12px;"></div>
                        </div>
                        <div class="col-3">
                            <div class="progress" style="height: 12px;"></div>
                        </div>
                    </div>
                </div>
                <div class="bg-primary-subtle p-3 rounded-4 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <span class="material-symbols-outlined text-primary">auto_awesome</span>
                        <div>
                            <p class="small fw-bold text-primary mb-0">Smart Redistribution Suggested</p>
                            <p class="text-muted mb-0" style="font-size: 10px;">Move 3 staff from South to North
                                Metro</p>
                        </div>
                    </div>
                    <button class="btn btn-primary btn-sm rounded-3 fw-bold px-3" style="font-size: 10px;">Apply
                        Now</button>
                </div>
            </div>
        </div>
        <!-- Security Protocols -->
        <div class="col-lg-5">
            <div class="security-section d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Security Protocols</h5>
                    <span class="material-symbols-outlined text-success">verified_user</span>
                </div>
                <div class="security-item">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="security-label">Data Encryption</span>
                        <span class="small fw-bold text-success" style="font-size: 10px;">ACTIVE</span>
                    </div>
                    <div class="small fw-medium">AES-256 Multi-layer active</div>
                </div>
                <div class="security-item">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="security-label">Last System Audit</span>
                        <span class="small fw-bold text-primary" style="font-size: 10px;">PASSED</span>
                    </div>
                    <div class="small fw-medium">Completed: 2 hours ago</div>
                </div>
                <div class="security-item">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="security-label">Active Sessions</span>
                        <span class="small fw-bold text-white-50" style="font-size: 10px;">142 USERS</span>
                    </div>
                    <div class="small fw-medium">All IDs verified via Biometric MFA</div>
                </div>
                <button class="btn btn-outline-light w-100 mt-auto py-2 rounded-3 border-secondary fw-bold"
                    style="font-size: 11px;">
                    Access Security Logs
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Floating Quick Exit -->
<button class="quick-exit-btn">
    <span class="material-symbols-outlined">logout</span>
    <span>QUICK EXIT</span>
</button>
<?=

    renderadminFooter();
?>
