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
            <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">
                <?= __('forensic_registry', 'Forensic Registry') ?> logged as <?= esc($user->full_name ?? '') ?>
            </h2>
            <h2 class="h6 fw-bold mb-0 text-primary d-sm-none"><?= __('registry_short', 'Registry') ?></h2>
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-4">
            <div class="search-bar d-none d-md-flex align-items-center">
                <span class="material-symbols-outlined text-muted fs-5">search</span>
                <input class="form-control form-control-sm"
                    placeholder="<?= __('search_case_id', 'Search case ID...') ?>" type="text" />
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
                    <h1 class="display-5 fw-bold text-dark mb-2"><?= __('forensic_registry', 'Forensic Registry') ?>
                    </h1>
                    <p class="text-muted" style="max-width: 600px;">
                        <?= __('forensic_registry_desc', 'Secure management of clinical examinations and medical-legal documentation for GBV survivors across the Kenya support network.') ?>
                    </p>
                </div>
                <div class="d-flex gap-2 mt-3 mt-sm-0">
                    <button class="btn btn-outline-secondary rounded-pill d-flex align-items-center gap-2 px-4 py-2">
                        <span class="material-symbols-outlined fs-6">filter_list</span>
                        <?= __('filter', 'Filter') ?>
                    </button>
                    <button class="btn btn-outline-secondary rounded-pill d-flex align-items-center gap-2 px-4 py-2">
                        <span class="material-symbols-outlined fs-6">download</span>
                        <?= __('export_csv', 'Export CSV') ?>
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
                            <span
                                class="small fw-semibold text-primary text-uppercase tracking-wide"><?= __('compliance_overview', 'Compliance Overview') ?></span>
                            <h3 class="display-6 fw-bold mt-2 mb-1"><?= $stats['compliance'] ?? 0 ?>%</h3>
                            <p class="small text-muted">
                                <?= __('documentation_accuracy_rate', 'Documentation Accuracy Rate') ?>
                            </p>
                        </div>
                        <div class="mt-3">
                            <div class="bg-light rounded-pill overflow-hidden" style="height: 8px;">
                                <div class="bg-success h-100 rounded-pill"
                                    style="width: <?= $stats['compliance'] ?? 0 ?>%; box-shadow: 0 0 8px rgba(25, 135, 84, 0.3);">
                                </div>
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
                        <p class="small text-muted fw-medium mb-1"><?= __('exams_this_month', 'Exams This Month') ?></p>
                        <h3 class="h2 fw-bold mb-1"><?= number_format($stats['exams_this_month'] ?? 0) ?></h3>
                        <p class="small text-success d-flex align-items-center gap-1 mb-0">
                            <span class="material-symbols-outlined fs-6">trending_up</span>
                            <?= __('local_activity', 'Local Activity') ?>
                        </p>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mb-3"
                            style="width: 40px; height: 40px;">
                            <span class="material-symbols-outlined text-warning">pending_actions</span>
                        </div>
                        <p class="small text-muted fw-medium mb-1"><?= __('pending_reports', 'Pending Reports') ?></p>
                        <h3 class="h2 fw-bold mb-1"><?= $stats['pending'] ?? 0 ?></h3>
                        <p class="small text-muted mb-0">
                            <?= __('requires_review_from_your_area', 'Requires review from your area') ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Main Log Table Section -->
            <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                <div
                    class="card-header bg-white border-0 pt-4 pb-3 px-4 d-flex flex-wrap justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><?= __('forensic_examination_logs', 'Forensic Examination Logs') ?></h5>
                    <div class="d-flex gap-3 mt-2 mt-sm-0">
                        <div class="d-flex align-items-center gap-2">
                            <span class="bg-success rounded-circle" style="width: 10px; height: 10px;"></span>
                            <span class="small text-muted"><?= __('completed', 'Completed') ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="bg-primary rounded-circle" style="width: 10px; height: 10px;"></span>
                            <span class="small text-muted"><?= __('processing', 'Processing') ?></span>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="small text-uppercase text-muted" style="letter-spacing: 0.5px;">
                                <th class="ps-4 py-3 border-0 fw-semibold"><?= __('case_id', 'Case ID') ?></th>
                                <th class="px-3 py-3 border-0 fw-semibold"><?= __('patient_id', 'Patient ID') ?></th>
                                <th class="px-3 py-3 border-0 fw-semibold"><?= __('exam_date', 'Exam Date') ?></th>
                                <th class="px-3 py-3 border-0 fw-semibold"><?= __('examiner', 'Examiner') ?></th>
                                <th class="px-3 py-3 border-0 fw-semibold">
                                    <?= __('forensic_status', 'Forensic Status') ?>
                                </th>
                                <th class="pe-4 py-3 border-0 fw-semibold text-end"><?= __('actions', 'Actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($cases)): ?>
                                <?php foreach ($cases as $case): ?>
                                    <tr>
                                        <td class="ps-4 py-3 fw-semibold text-primary"><?= esc($case->case_number) ?></td>
                                        <td class="px-3 py-3 text-muted">USER-<?= esc($case->userid ?? 'ANON') ?></td>
                                        <td class="px-3 py-3 small"><?= date("M d, Y", strtotime($case->incident_date)) ?></td>
                                        <td class="px-3 py-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="bg-secondary bg-opacity-25 rounded-circle"
                                                    style="width: 28px; height: 28px;"></div>
                                                <span class="small">Pending Assign</span>
                                            </div>
                                        </td>
                                        <td class="px-3 py-3">
                                            <?php
                                            $statusClass = 'bg-primary-subtle text-primary';
                                            if ($case->status == 'Resolved' || $case->status == 'Verified') {
                                                $statusClass = 'bg-success-subtle text-success';
                                            } elseif ($case->status == 'Incomplete' || $case->status == 'Rejected') {
                                                $statusClass = 'bg-danger-subtle text-danger';
                                            }
                                            ?>
                                            <span
                                                class="badge <?= $statusClass ?> rounded-pill px-3 py-1 fw-semibold"><?= esc($case->status) ?></span>
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <button class="btn btn-sm btn-link text-secondary p-1 border-0"
                                                onclick="showCaseDetails('<?= esc($case->caseid) ?>')"><span
                                                    class="material-symbols-outlined fs-6">visibility</span></button>
                                            <button class="btn btn-sm btn-link text-secondary p-1 border-0"
                                                onclick="window.open('<?= ROOTCASEWORKERS ?>/medicallogs/print/<?= esc($case->caseid) ?>', '_blank')"><span
                                                    class="material-symbols-outlined fs-6">print</span></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted small">
                                        <?= __('no_forensic_logs_found', 'No forensic logs found in your locality.') ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div
                    class="card-footer bg-white border-0 pt-3 pb-4 px-4 d-flex flex-wrap justify-content-between align-items-center">
                    <span
                        class="small text-muted mb-2 mb-sm-0"><?= sprintf(__('showing_records_in_locality', 'Showing %d records in your locality'), count($cases ?? [])) ?></span>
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
                            <h5 class="card-title fw-bold mb-2">
                                <?= __('upload_chain_of_custody', 'Upload Chain of Custody') ?>
                            </h5>
                            <p class="card-text text-white-50 small mb-4" style="max-width: 280px;">
                                <?= __('upload_chain_of_custody_desc', 'Securely upload forensic evidence documentation directly to the national database with end-to-end encryption.') ?>
                            </p>
                            <button
                                class="btn btn-light text-primary fw-semibold rounded-pill d-flex align-items-center gap-2 px-4 py-2">
                                <span class="material-symbols-outlined fs-6">cloud_upload</span>
                                <?= __('secure_upload', 'Secure Upload') ?>
                            </button>
                        </div>
                        <span class="material-symbols-outlined position-absolute bottom-0 end-0 text-white opacity-10"
                            style="font-size: 180px; transform: translate(20px, 20px);">security</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem; background-color: #e9ecef;">
                        <div class="card-body p-4 p-lg-5">
                            <h5 class="card-title fw-bold text-dark mb-2">
                                <?= __('medical_standards_wiki', 'Medical Standards Wiki') ?>
                            </h5>
                            <p class="card-text text-muted small mb-4" style="max-width: 280px;">
                                <?= __('medical_standards_wiki_desc', 'Access the latest guidelines for forensic photography and DNA sample preservation for GBV cases.') ?>
                            </p>
                            <button
                                class="btn btn-link text-primary fw-semibold text-decoration-none p-0 d-flex align-items-center gap-1">
                                <?= __('browse_guidelines', 'Browse Guidelines') ?>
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