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
    <!-- Top Navbar (from reference) -->
    <header class="top-navbar d-flex align-items-center justify-content-between px-3 px-lg-4">
        <div class="d-flex align-items-center gap-2">
            <button aria-controls="mobileSidebar" class="btn d-lg-none p-0 border-0 me-2"
                data-bs-target="#mobileSidebar" data-bs-toggle="offcanvas" type="button">
                <span class="material-symbols-outlined fs-2">menu</span>
            </button>
            <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">Forensic Registry</h2>
            <h2 class="h6 fw-bold mb-0 text-primary d-sm-none">Registry</h2>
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
        <div class="mx-auto" style="max-width: 1400px;">

            <!-- Header Section -->
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 mb-lg-5">
                <div>
                    <h1 class="display-5 fw-bold text-dark mb-2">Forensic Registry</h1>
                    <p class="text-muted" style="max-width: 600px;">Secure management of clinical examinations and
                        medical-legal documentation for GBV survivors across the Kenya support network.</p>
                </div>
                <div class="d-flex gap-2 mt-3 mt-sm-0">
                    <button class="btn btn-outline-secondary rounded-pill d-flex align-items-center gap-2 px-4 py-2">
                        <span class="material-symbols-outlined fs-6">filter_list</span>
                        Filter
                    </button>
                    <button class="btn btn-outline-secondary rounded-pill d-flex align-items-center gap-2 px-4 py-2">
                        <span class="material-symbols-outlined fs-6">download</span>
                        Export CSV
                    </button>
                </div>
            </div>

            <!-- Stats Bento Grid -->
            <div class="row g-4 mb-5">
                <!-- Compliance Overview - spans 2 cols on md+ -->
                <div class="col-md-6">
                    <div class="card border-0 h-100 p-3 p-lg-4"
                        style="border-radius: 0.75rem; background-color: #f8f9fa;">
                        <div>
                            <span class="small fw-semibold text-primary text-uppercase tracking-wide">Compliance
                                Overview</span>
                            <h3 class="display-6 fw-bold mt-2 mb-1">94.2%</h3>
                            <p class="small text-muted">Documentation Accuracy Rate</p>
                        </div>
                        <div class="mt-3">
                            <div class="bg-light rounded-pill overflow-hidden" style="height: 8px;">
                                <div class="bg-success h-100 rounded-pill"
                                    style="width: 94%; box-shadow: 0 0 8px rgba(25, 135, 84, 0.3);"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mb-3"
                            style="width: 40px; height: 40px;">
                            <span class="material-symbols-outlined text-primary">assignment_turned_in</span>
                        </div>
                        <p class="small text-muted fw-medium mb-1">Exams This Month</p>
                        <h3 class="h2 fw-bold mb-1">1,284</h3>
                        <p class="small text-success d-flex align-items-center gap-1 mb-0">
                            <span class="material-symbols-outlined fs-6">trending_up</span> +12% vs last month
                        </p>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mb-3"
                            style="width: 40px; height: 40px;">
                            <span class="material-symbols-outlined text-warning">pending_actions</span>
                        </div>
                        <p class="small text-muted fw-medium mb-1">Pending Reports</p>
                        <h3 class="h2 fw-bold mb-1">42</h3>
                        <p class="small text-muted mb-0">Requires review in &lt; 24h</p>
                    </div>
                </div>
            </div>

            <!-- Main Log Table Section -->
            <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                <div
                    class="card-header bg-white border-0 pt-4 pb-3 px-4 d-flex flex-wrap justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Forensic Examination Logs</h5>
                    <div class="d-flex gap-3 mt-2 mt-sm-0">
                        <div class="d-flex align-items-center gap-2">
                            <span class="bg-success rounded-circle" style="width: 10px; height: 10px;"></span>
                            <span class="small text-muted">Completed</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="bg-primary rounded-circle" style="width: 10px; height: 10px;"></span>
                            <span class="small text-muted">Processing</span>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="small text-uppercase text-muted" style="letter-spacing: 0.5px;">
                                <th class="ps-4 py-3 border-0 fw-semibold">Case ID</th>
                                <th class="px-3 py-3 border-0 fw-semibold">Patient ID</th>
                                <th class="px-3 py-3 border-0 fw-semibold">Exam Date</th>
                                <th class="px-3 py-3 border-0 fw-semibold">Examiner</th>
                                <th class="px-3 py-3 border-0 fw-semibold">Forensic Status</th>
                                <th class="pe-4 py-3 border-0 fw-semibold text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4 py-3 fw-semibold text-primary">#GBV-2023-4412</td>
                                <td class="px-3 py-3 text-muted">PA-882190</td>
                                <td class="px-3 py-3">Oct 24, 2023</td>
                                <td class="px-3 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-secondary bg-opacity-25 rounded-circle"
                                            style="width: 28px; height: 28px;"></div>
                                        <span class="small">Dr. M. Wanjiku</span>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <span
                                        class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-semibold">Verified</span>
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    <button class="btn btn-sm btn-link text-secondary p-1 border-0"><span
                                            class="material-symbols-outlined fs-6">visibility</span></button>
                                    <button class="btn btn-sm btn-link text-secondary p-1 border-0"><span
                                            class="material-symbols-outlined fs-6">print</span></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4 py-3 fw-semibold text-primary">#GBV-2023-4413</td>
                                <td class="px-3 py-3 text-muted">PA-912004</td>
                                <td class="px-3 py-3">Oct 24, 2023</td>
                                <td class="px-3 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-secondary bg-opacity-25 rounded-circle"
                                            style="width: 28px; height: 28px;"></div>
                                        <span class="small">Dr. J. Kamau</span>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <span
                                        class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-semibold">Pending
                                        Review</span>
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    <button class="btn btn-sm btn-link text-secondary p-1 border-0"><span
                                            class="material-symbols-outlined fs-6">visibility</span></button>
                                    <button class="btn btn-sm btn-link text-secondary p-1 border-0"><span
                                            class="material-symbols-outlined fs-6">edit</span></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4 py-3 fw-semibold text-primary">#GBV-2023-4415</td>
                                <td class="px-3 py-3 text-muted">PA-773211</td>
                                <td class="px-3 py-3">Oct 23, 2023</td>
                                <td class="px-3 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-secondary bg-opacity-25 rounded-circle"
                                            style="width: 28px; height: 28px;"></div>
                                        <span class="small">Dr. S. Omondi</span>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <span
                                        class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-semibold">Verified</span>
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    <button class="btn btn-sm btn-link text-secondary p-1 border-0"><span
                                            class="material-symbols-outlined fs-6">visibility</span></button>
                                    <button class="btn btn-sm btn-link text-secondary p-1 border-0"><span
                                            class="material-symbols-outlined fs-6">print</span></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4 py-3 fw-semibold text-primary">#GBV-2023-4418</td>
                                <td class="px-3 py-3 text-muted">PA-102293</td>
                                <td class="px-3 py-3">Oct 23, 2023</td>
                                <td class="px-3 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-secondary bg-opacity-25 rounded-circle"
                                            style="width: 28px; height: 28px;"></div>
                                        <span class="small">Dr. M. Wanjiku</span>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <span
                                        class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1 fw-semibold">Incomplete</span>
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    <button class="btn btn-sm btn-link text-secondary p-1 border-0"><span
                                            class="material-symbols-outlined fs-6">visibility</span></button>
                                    <button class="btn btn-sm btn-link text-secondary p-1 border-0"><span
                                            class="material-symbols-outlined fs-6">warning</span></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div
                    class="card-footer bg-white border-0 pt-3 pb-4 px-4 d-flex flex-wrap justify-content-between align-items-center">
                    <span class="small text-muted mb-2 mb-sm-0">Showing 1-4 of 1,284 records</span>
                    <div class="d-flex gap-1">
                        <button
                            class="btn btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 36px; height: 36px;"><span
                                class="material-symbols-outlined fs-6">chevron_left</span></button>
                        <button
                            class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center mx-1"
                            style="width: 36px; height: 36px;">1</button>
                        <button
                            class="btn btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 36px; height: 36px;">2</button>
                        <button
                            class="btn btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 36px; height: 36px;">3</button>
                        <button
                            class="btn btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 36px; height: 36px;"><span
                                class="material-symbols-outlined fs-6">chevron_right</span></button>
                    </div>
                </div>
            </div>

            <!-- Quick Action Contextual Cards -->
            <div class="row g-4 mt-2">
                <div class="col-md-6">
                    <div class="card border-0 text-white overflow-hidden position-relative"
                        style="border-radius: 1rem; background: linear-gradient(135deg, #0b5ed7 0%, #084298 100%);">
                        <div class="card-body p-4 p-lg-5 position-relative z-1">
                            <h5 class="card-title fw-bold mb-2">Upload Chain of Custody</h5>
                            <p class="card-text text-white-50 small mb-4" style="max-width: 280px;">Securely upload
                                forensic evidence documentation directly to the national database with end-to-end
                                encryption.</p>
                            <button
                                class="btn btn-light text-primary fw-semibold rounded-pill d-flex align-items-center gap-2 px-4 py-2">
                                <span class="material-symbols-outlined fs-6">cloud_upload</span>
                                Secure Upload
                            </button>
                        </div>
                        <span class="material-symbols-outlined position-absolute bottom-0 end-0 text-white opacity-10"
                            style="font-size: 180px; transform: translate(20px, 20px);">security</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem; background-color: #e9ecef;">
                        <div class="card-body p-4 p-lg-5">
                            <h5 class="card-title fw-bold text-dark mb-2">Medical Standards Wiki</h5>
                            <p class="card-text text-muted small mb-4" style="max-width: 280px;">Access the latest
                                guidelines for forensic photography and DNA sample preservation for GBV cases.</p>
                            <button
                                class="btn btn-link text-primary fw-semibold text-decoration-none p-0 d-flex align-items-center gap-1">
                                Browse Guidelines
                                <span class="material-symbols-outlined fs-6">arrow_forward</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<?php

rendercaseworkerFooter();
?>