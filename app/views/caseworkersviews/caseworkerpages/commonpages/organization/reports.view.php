<?php
rendercaseworkerHeader();
?>
<?php
renderorganizationNav();
?>
<!-- Main Content Area -->
<main class="main-content">
    <!-- Top Navbar -->
    <header class="top-navbar d-flex align-items-center justify-content-between px-3 px-lg-4">
        <div class="d-flex align-items-center gap-2">
            <button aria-controls="mobileSidebar" class="btn d-lg-none p-0 border-0 me-2"
                data-bs-target="#mobileSidebar" data-bs-toggle="offcanvas" type="button">
                <span class="material-symbols-outlined fs-2">menu</span>
            </button>
            <div>
                <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">
                    <?= esc($org_name ?? __('caseworker_reports', 'Reports')) ?>
                    <span class="text-muted fw-medium">| <?= __('caseworker_reports', 'Reports') ?></span>
                </h2>
                <h2 class="h6 fw-bold mb-0 text-primary d-sm-none">
                    <?= esc($org_name ?? __('reports_short', 'Reports')) ?>
                </h2>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-4">
            <div class="search-bar d-none d-md-flex align-items-center">
                <span class="material-symbols-outlined text-muted fs-5">search</span>
                <input class="form-control form-control-sm" id="reportSearchInput"
                    placeholder="<?= __('search_reports', 'Search reports...') ?>" type="text"
                    oninput="filterReportsTable()" />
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
                    <h1 class="display-5 fw-bold text-dark mb-2">
                        <?= __('caseworker_reports', 'Reports') ?>
                    </h1>
                    <p class="text-muted" style="max-width: 600px;">
                        <?= __('reports_desc', 'Generate, view, and export comprehensive reports on case activities, team performance, and organizational impact metrics.') ?>
                    </p>
                </div>
                <div class="d-flex gap-2 mt-3 mt-sm-0">
                    <button class="btn btn-outline-secondary rounded-pill d-flex align-items-center gap-2 px-4 py-2"
                        onclick="exportCSV()">
                        <span class="material-symbols-outlined fs-6">download</span>
                        <?= __('export_csv', 'Export CSV') ?>
                    </button>
                    <button class="btn btn-primary rounded-pill d-flex align-items-center gap-2 px-4 py-2 shadow-sm"
                        onclick="generateFullReport()">
                        <span class="material-symbols-outlined fs-6">description</span>
                        <?= __('generate_report', 'Generate Report') ?>
                    </button>
                </div>
            </div>

            <!-- Report Stats -->
            <div class="row g-4 mb-5">
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-primary">summarize</span>
                            </div>
                            <span
                                class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 small fw-bold"><?= __('total', 'Total') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('total_reports', 'Total Reports') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0" id="statTotalReports"><?= $total_reports ?? 0 ?>
                        </h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-success bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-success">check_circle</span>
                            </div>
                            <span
                                class="badge bg-success-subtle text-success rounded-pill px-2 py-1 small fw-bold"><?= __('completed', 'Completed') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('completed_reports', 'Completed') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= $completed_reports ?? 0 ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-warning bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-warning">pending</span>
                            </div>
                            <span
                                class="badge bg-warning-subtle text-warning rounded-pill px-2 py-1 small fw-bold"><?= __('draft', 'Draft') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('draft_reports', 'Draft Reports') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= $draft_reports ?? 0 ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 0.75rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-info bg-opacity-10 rounded-3 p-2">
                                <span class="material-symbols-outlined text-info">campaign</span>
                            </div>
                            <span
                                class="badge bg-info-subtle text-info rounded-pill px-2 py-1 small fw-bold"><?= __('this_month', 'This Month') ?></span>
                        </div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            <?= __('reports_this_month', 'Reports This Month') ?>
                        </p>
                        <h2 class="display-5 fw-bold text-dark mb-0"><?= $reports_this_month ?? 0 ?></h2>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 1rem;">
                <div class="card-body p-4">
                    <form method="GET" action="" class="row g-3 align-items-end" id="reportFilterForm">
                        <!-- Date Range -->
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">
                                <span class="material-symbols-outlined fs-6 align-middle me-1">calendar_today</span>
                                <?= __('date_from', 'Date From') ?>
                            </label>
                            <input type="date" class="form-control form-control-sm" name="date_from" id="dateFrom"
                                value="<?= esc($date_from ?? '') ?>" />
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small fw-semibold text-muted mb-1">
                                <span class="material-symbols-outlined fs-6 align-middle me-1">calendar_month</span>
                                <?= __('date_to', 'Date To') ?>
                            </label>
                            <input type="date" class="form-control form-control-sm" name="date_to" id="dateTo"
                                value="<?= esc($date_to ?? '') ?>" />
                        </div>

                        <!-- Status Filter -->
                        <div class="col-12 col-sm-6 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">
                                <span class="material-symbols-outlined fs-6 align-middle me-1">flag</span>
                                <?= __('status', 'Status') ?>
                            </label>
                            <select class="form-select form-select-sm" name="status" id="filterStatus">
                                <option value=""><?= __('all_statuses', 'All Statuses') ?></option>
                                <option value="completed" <?= ($filter_status ?? '') === 'completed' ? 'selected' : '' ?>>
                                    <?= __('completed', 'Completed') ?>
                                </option>
                                <option value="draft" <?= ($filter_status ?? '') === 'draft' ? 'selected' : '' ?>>
                                    <?= __('draft', 'Draft') ?>
                                </option>
                                <option value="in_progress" <?= ($filter_status ?? '') === 'in_progress' ? 'selected' : '' ?>>
                                    <?= __('in_progress', 'In Progress') ?>
                                </option>
                            </select>
                        </div>

                        <!-- Type Filter -->
                        <div class="col-12 col-sm-6 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">
                                <span class="material-symbols-outlined fs-6 align-middle me-1">category</span>
                                <?= __('type', 'Type') ?>
                            </label>
                            <select class="form-select form-select-sm" name="type" id="filterType">
                                <option value=""><?= __('all_types', 'All Types') ?></option>
                                <option value="physical" <?= ($filter_type ?? '') === 'physical' ? 'selected' : '' ?>>
                                    <?= __('physical', 'Physical') ?>
                                </option>
                                <option value="emotional" <?= ($filter_type ?? '') === 'emotional' ? 'selected' : '' ?>>
                                    <?= __('emotional', 'Emotional') ?>
                                </option>
                                <option value="sexual" <?= ($filter_type ?? '') === 'sexual' ? 'selected' : '' ?>>
                                    <?= __('sexual', 'Sexual') ?>
                                </option>
                                <option value="financial" <?= ($filter_type ?? '') === 'financial' ? 'selected' : '' ?>>
                                    <?= __('financial', 'Financial') ?>
                                </option>
                            </select>
                        </div>

                        <!-- Caseworker Filter -->
                        <div class="col-12 col-sm-6 col-md-2">
                            <label class="form-label small fw-semibold text-muted mb-1">
                                <span class="material-symbols-outlined fs-6 align-middle me-1">person</span>
                                <?= __('caseworker', 'Caseworker') ?>
                            </label>
                            <select class="form-select form-select-sm" name="caseworker" id="filterCaseworker">
                                <option value=""><?= __('all_caseworkers', 'All Caseworkers') ?></option>
                                <?php if (!empty($caseworkers)): ?>
                                    <?php foreach ($caseworkers as $cw): ?>
                                        <option value="<?= $cw->caseworkerid ?>" <?= ($filter_caseworker ?? '') == $cw->caseworkerid ? 'selected' : '' ?>>
                                            <?= esc($cw->full_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- Action Buttons -->
                        <div class="col-12 col-md-2 d-flex gap-2">
                            <button type="submit"
                                class="btn btn-primary btn-sm rounded-pill flex-fill d-flex align-items-center justify-content-center gap-1">
                                <span class="material-symbols-outlined fs-6">search</span>
                                <?= __('filter', 'Filter') ?>
                            </button>
                            <a href="<?= ROOTCASEWORKERS ?>/reports"
                                class="btn btn-outline-secondary btn-sm rounded-pill flex-fill d-flex align-items-center justify-content-center gap-1">
                                <span class="material-symbols-outlined fs-6">clear</span>
                                <?= __('clear', 'Clear') ?>
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Reports Table -->
            <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                <div
                    class="card-header bg-white border-0 pt-4 pb-3 px-4 d-flex flex-wrap justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">
                        <?= __('reports_list', 'Reports List') ?>
                        <span class="text-muted fw-normal small ms-2" id="resultCount">
                            (<?= count($reports ?? []) ?> <?= __('results', 'results') ?>)
                        </span>
                    </h5>
                    <div class="d-flex gap-2 mt-2 mt-sm-0">
                        <div class="dropdown">
                            <button
                                class="btn btn-light border rounded-pill d-flex align-items-center gap-2 px-3 py-1 small fw-semibold"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="material-symbols-outlined fs-6">filter_list</span>
                                <?= __('quick_filter', 'Quick Filter') ?>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"
                                        onclick="quickFilter('all'); return false;"><?= __('all', 'All') ?></a></li>
                                <li><a class="dropdown-item" href="#"
                                        onclick="quickFilter('completed'); return false;"><?= __('completed', 'Completed') ?></a>
                                </li>
                                <li><a class="dropdown-item" href="#"
                                        onclick="quickFilter('draft'); return false;"><?= __('draft', 'Draft') ?></a>
                                </li>
                                <li><a class="dropdown-item" href="#"
                                        onclick="quickFilter('in_progress'); return false;"><?= __('in_progress', 'In Progress') ?></a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="#"
                                        onclick="quickFilter('this_week'); return false;"><?= __('this_week', 'This Week') ?></a>
                                </li>
                                <li><a class="dropdown-item" href="#"
                                        onclick="quickFilter('this_month'); return false;"><?= __('this_month', 'This Month') ?></a>
                                </li>
                                <li><a class="dropdown-item" href="#"
                                        onclick="quickFilter('this_quarter'); return false;"><?= __('this_quarter', 'This Quarter') ?></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="reportsTable">
                        <thead class="bg-light">
                            <tr class="small text-uppercase text-muted" style="letter-spacing: 0.5px;">
                                <th class="ps-4 py-3 border-0 fw-semibold"><?= __('report_title', 'Report Title') ?>
                                </th>
                                <th class="px-3 py-3 border-0 fw-semibold"><?= __('type', 'Type') ?></th>
                                <th class="px-3 py-3 border-0 fw-semibold"><?= __('created_by', 'Created By') ?></th>
                                <th class="px-3 py-3 border-0 fw-semibold"><?= __('date', 'Date') ?></th>
                                <th class="px-3 py-3 border-0 fw-semibold"><?= __('status', 'Status') ?></th>
                                <th class="pe-4 py-3 border-0 fw-semibold text-end"><?= __('actions', 'Actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($reports)): ?>
                                <?php foreach ($reports as $report): ?>
                                    <?php
                                    $status = strtolower(trim($report->status ?? 'draft'));
                                    $statusBadge = match (true) {
                                        in_array($status, ['closed', 'resolved', 'verified']) => 'bg-success-subtle text-success',
                                        in_array($status, ['in progress', 'under investigation', 'active', 'under review']) => 'bg-primary-subtle text-primary',
                                        default => 'bg-warning-subtle text-warning'
                                    };
                                    $statusKey = in_array($status, ['closed', 'resolved', 'verified']) ? 'completed' : (in_array($status, ['pending', 'draft']) ? 'draft' : 'in_progress');
                                    ?>
                                    <tr data-status="<?= $statusKey ?>"
                                        data-type="<?= strtolower($report->incident_type ?? '') ?>"
                                        data-date="<?= $report->incident_date ?? '' ?>">
                                        <td class="ps-4 py-3 fw-medium"><?= esc($report->title ?? 'Untitled Report') ?></td>
                                        <td class="px-3 py-3">
                                            <span
                                                class="badge bg-light text-secondary rounded-pill px-3 py-1 small fw-semibold">
                                                <?= esc($report->report_type ?? 'General') ?>
                                            </span>
                                        </td>
                                        <td class="px-3 py-3 small text-muted"><?= esc($report->created_by_name ?? 'N/A') ?>
                                        </td>
                                        <td class="px-3 py-3 small text-muted">
                                            <?= !empty($report->incident_date) ? date("M d, Y", strtotime($report->incident_date)) : 'N/A' ?>
                                        </td>
                                        <td class="px-3 py-3">
                                            <span class="badge <?= $statusBadge ?> rounded-pill px-3 py-1 fw-semibold">
                                                <?= esc(ucfirst($report->status ?? 'Draft')) ?>
                                            </span>
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <button class="btn btn-sm btn-link text-secondary p-1 border-0"
                                                title="<?= __('view_report', 'View Report') ?>">
                                                <span class="material-symbols-outlined fs-6">visibility</span>
                                            </button>
                                            <button class="btn btn-sm btn-link text-secondary p-1 border-0"
                                                title="<?= __('download', 'Download') ?>">
                                                <span class="material-symbols-outlined fs-6">download</span>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted small">
                                        <div class="py-4">
                                            <span
                                                class="material-symbols-outlined fs-1 text-muted d-block mb-2">description</span>
                                            <?php if (!empty($date_from) || !empty($date_to) || !empty($filter_status) || !empty($filter_type)): ?>
                                                <?= __('no_reports_filter', 'No reports match your filter criteria. Try adjusting your filters.') ?>
                                            <?php else: ?>
                                                <?= __('no_reports', 'No reports generated yet. Click "Generate Report" to create your first report.') ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div
                    class="card-footer bg-white border-0 pt-3 pb-4 px-4 d-flex justify-content-between align-items-center">
                    <span class="small text-muted">
                        <?= sprintf(__('showing_reports', 'Showing %d reports'), count($reports ?? [])) ?>
                    </span>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary" onclick="exportCSV()">
                            <span class="material-symbols-outlined fs-6 align-middle">download</span>
                            <?= __('export_csv', 'Export CSV') ?>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<script>
    /**
     * Quick filter by status or date range
     */
    function quickFilter(filter) {
        if (filter === 'all') {
            document.getElementById('filterStatus').value = '';
            document.getElementById('dateFrom').value = '';
            document.getElementById('dateTo').value = '';
            document.getElementById('reportFilterForm').submit();
            return;
        }

        // Status filters
        const statusFilters = ['completed', 'draft', 'in_progress'];
        if (statusFilters.includes(filter)) {
            document.getElementById('filterStatus').value = filter;
            document.getElementById('reportFilterForm').submit();
            return;
        }

        // Date range filters
        const today = new Date();
        let dateFrom = '';
        let dateTo = formatDate(today);

        switch (filter) {
            case 'this_week':
                const weekStart = new Date(today);
                weekStart.setDate(today.getDate() - today.getDay());
                dateFrom = formatDate(weekStart);
                break;
            case 'this_month':
                dateFrom = formatDate(new Date(today.getFullYear(), today.getMonth(), 1));
                break;
            case 'this_quarter':
                const quarterStartMonth = Math.floor(today.getMonth() / 3) * 3;
                dateFrom = formatDate(new Date(today.getFullYear(), quarterStartMonth, 1));
                break;
        }

        document.getElementById('dateFrom').value = dateFrom;
        document.getElementById('dateTo').value = dateTo;
        document.getElementById('filterStatus').value = '';
        document.getElementById('reportFilterForm').submit();
    }

    function formatDate(date) {
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        return y + '-' + m + '-' + d;
    }

    /**
     * Client-side search filtering on the table
     */
    function filterReportsTable() {
        const input = document.getElementById('reportSearchInput');
        const filter = input.value.toLowerCase();
        const rows = document.querySelectorAll('#reportsTable tbody tr[data-status]');
        let visibleCount = 0;

        rows.forEach((row) => {
            const text = row.textContent.toLowerCase();
            if (text.includes(filter)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Update result count
        const resultCountEl = document.getElementById('resultCount');
        if (resultCountEl) {
            resultCountEl.textContent = '(' + visibleCount + ' results)';
        }
    }

    /**
     * Export visible table rows to CSV
     */
    function exportCSV() {
        const rows = document.querySelectorAll('#reportsTable tbody tr');
        let csv = 'Report Title,Type,Created By,Date,Status\n';

        rows.forEach((row) => {
            if (row.style.display === 'none') return;
            const cells = row.querySelectorAll('td');
            if (cells.length < 5) return;

            const title = cells[0].textContent.trim();
            const type = cells[1].textContent.trim();
            const createdBy = cells[2].textContent.trim();
            const date = cells[3].textContent.trim();
            const status = cells[4].textContent.trim();

            csv += `"${title}","${type}","${createdBy}","${date}","${status}"\n`;
        });

        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', 'reports_export_' + new Date().toISOString().slice(0, 10) + '.csv');
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    function generateFullReport() {
        alert('Full report generation coming soon.');
    }
</script>

<?php
rendercaseworkerFooter();
?>