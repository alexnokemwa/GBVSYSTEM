<!-- Receive Walk-in Case Modal -->
<div class="modal fade" id="receiveCaseModal" tabindex="-1" aria-labelledby="receiveCaseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-police-blue text-white border-0 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined">add_moderator</span>
                    <h5 class="modal-title fw-bold" id="receiveCaseModalLabel">
                        <?= __('receive_walk_in_case', 'Receive Walk-in Case') ?>
                    </h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="<?= ROOTCASEWORKERS ?>/police/receive_walkin" method="POST">
                <div class="modal-body p-3 p-md-4" style="max-height: 65vh; overflow-y: auto;">
                    <p class="text-muted small mb-4">
                        <?= __('receive_walk_in_instruction', 'Use this form to initiate an official intake for a survivor who has walked into the police post. Locality data will be automatically assigned based on your current post.') ?>
                    </p>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="incident_type" class="form-label fw-bold small">
                                <?= __('incident_type', 'Incident Type') ?>
                            </label>
                            <select class="form-select" id="incident_type" name="incident_type" required>
                                <option value="" selected disabled>
                                    <?= __('select_type', 'Select incident type...') ?>
                                </option>
                                <option value="Physical Assault">
                                    <?= __('physical_assault', 'Physical Assault') ?>
                                </option>
                                <option value="Sexual Assault">
                                    <?= __('sexual_assault', 'Sexual Assault') ?>
                                </option>
                                <option value="Domestic Violence">
                                    <?= __('domestic_violence', 'Domestic Violence') ?>
                                </option>
                                <option value="Emotional Abuse">
                                    <?= __('emotional_abuse', 'Emotional Abuse') ?>
                                </option>
                                <option value="Other">
                                    <?= __('other', 'Other') ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="incident_date" class="form-label fw-bold small">
                                <?= __('incident_date', 'Incident Date') ?>
                            </label>
                            <input type="date" class="form-control" id="incident_date" name="incident_date" required
                                max="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-bold small">
                                <?= __('incident_description', 'Detailed Description') ?>
                            </label>
                            <textarea class="form-control" id="description" name="description" rows="4"
                                placeholder="<?= __('description_placeholder', 'Provide as much detail as possible about the incident...') ?>"
                                required></textarea>
                        </div>

                        <!-- Locality info (Read-only or Pre-filled) -->
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold border-bottom pb-2 mb-3">
                                <?= __('assigned_locality', 'Assigned Locality (Based on your Post)') ?>
                            </h6>
                            <div class="row g-2">
                                <div class="col-12 col-sm-6 col-lg-4">
                                    <div class="bg-light p-2 rounded border small">
                                        <span class="text-muted d-block"><?= __('county', 'County') ?>:</span>
                                        <span class="fw-bold"><?= esc($county ?? 'N/A') ?></span>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-lg-4">
                                    <div class="bg-light p-2 rounded border small">
                                        <span class="text-muted d-block"><?= __('ward', 'Ward') ?>:</span>
                                        <span class="fw-bold"><?= esc($ward ?? 'N/A') ?></span>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-4">
                                    <div class="bg-light p-2 rounded border small">
                                        <span class="text-muted d-block"><?= __('village', 'Village') ?>:</span>
                                        <span class="fw-bold"><?= esc($village ?? 'N/A') ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light-soft fw-bold px-4" data-bs-dismiss="modal">
                        <?= __('cancel', 'Cancel') ?>
                    </button>
                    <button type="submit" class="btn btn-primary fw-bold px-4"
                        style="background-color: #005dac; border-color: #005dac;">
                        <?= __('submit_intake', 'Submit Intake') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Refer Survivor to Partner Modal -->
<style>
    .refer-modal .modal-content,
    .inv-modal .modal-content {
        border-radius: 1.5rem;
        overflow: hidden;
    }

    .refer-modal .icon-box,
    .inv-modal .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
    }

    .refer-modal .icon-box {
        background-color: #96f592;
    }

    .inv-modal .icon-box {
        background-color: #e0e7ff;
    }

    .refer-modal .icon-box .material-symbols-outlined {
        color: #005313;
        font-size: 24px;
    }

    .inv-modal .icon-box .material-symbols-outlined {
        color: #4338ca;
        font-size: 24px;
    }

    .priority-btn-group,
    .priority-group {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .priority-btn {
        flex: 1;
        border: 2px solid transparent;
        border-radius: 2rem;
        padding: 0.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        background-color: #edeeef;
        transition: all 0.2s;
        font-size: 0.85rem;
    }

    .refer-modal .priority-btn.active {
        background-color: #96f592;
        border-color: #7edb7b;
    }

    .inv-modal .priority-btn.active {
        background-color: #e0e7ff;
        border-color: #a5b4fc;
    }

    .trust-note,
    .trust-badge {
        background-color: rgba(212, 227, 255, 0.4);
        border: 1px solid rgba(166, 200, 255, 0.2);
        border-radius: 1rem;
        padding: 1rem;
        display: flex;
        gap: 1rem;
    }
</style>

<div class="modal fade refer-modal" id="referCaseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header align-items-center bg-white border-bottom p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-box">
                        <span class="material-symbols-outlined">handshake</span>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">
                            <?= __('refer_survivor_to_partner', 'Refer Survivor to Partner') ?>
                        </h5>
                        <p class="mb-0 text-muted small fw-medium">
                            <?= __('initiate_collaborative_care', 'Securely initiate a collaborative care path') ?>
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= ROOTCASEWORKERS ?>/police/refer_case" method="POST">
                <input type="hidden" name="case_id" id="refer_case_id">
                <div class="modal-body p-4">
                    <div class="mb-4 d-none" id="general_case_selector">
                        <label
                            class="form-label fw-bold small text-uppercase"><?= __('select_case', 'Select Case to Refer') ?></label>
                        <select class="form-select border-0 bg-light rounded-3" id="manual_case_id"
                            onchange="document.getElementById('refer_case_id').value = this.value">
                            <option value="" selected disabled><?= __('select_case_placeholder', 'Choose a case...') ?>
                            </option>
                            <?php if (!empty($all_cases)): ?>
                                <?php foreach ($all_cases as $c): ?>
                                    <option value="<?= $c->caseid ?>"><?= esc($c->case_number) ?> -
                                        <?= esc($c->incident_type) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label
                                class="form-label fw-bold small text-uppercase"><?= __('select_partner', 'Select Partner') ?></label>
                            <select class="form-select border-0 bg-light rounded-3" name="receiving_org_id" required>
                                <option value="" selected disabled>
                                    <?= __('select_organization', 'Select organization...') ?>
                                </option>
                                <?php if (!empty($partners)): ?>
                                    <?php foreach ($partners as $partner): ?>
                                        <option value="<?= $partner->orgid ?>"><?= esc($partner->org_name) ?>
                                            (<?= esc($partner->org_type) ?>)</option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label fw-bold small text-uppercase"><?= __('referral_type', 'Referral Type') ?></label>
                            <select class="form-select border-0 bg-light rounded-3" name="referral_type" required>
                                <option value="Emergency Shelter"><?= __('emergency_shelter', 'Emergency Shelter') ?>
                                </option>
                                <option value="Counseling Services">
                                    <?= __('counseling_services', 'Counseling Services') ?>
                                </option>
                                <option value="Legal Consultation"><?= __('legal_consultation', 'Legal Consultation') ?>
                                </option>
                                <option value="Medical Support"><?= __('medical_support', 'Medical Support') ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label
                            class="form-label fw-bold small text-uppercase"><?= __('priority_level', 'Priority Level') ?></label>
                        <div class="priority-btn-group">
                            <input type="hidden" name="priority_level" id="refer_priority" value="Routine">
                            <button type="button" class="priority-btn active"
                                onclick="setPriority('Routine', this, 'refer')">Routine</button>
                            <button type="button" class="priority-btn"
                                onclick="setPriority('Urgent', this, 'refer')">Urgent</button>
                            <button type="button" class="priority-btn"
                                onclick="setPriority('Emergency', this, 'refer')">Emergency</button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label
                            class="form-label fw-bold small text-uppercase"><?= __('referral_notes', 'Referral Notes') ?></label>
                        <textarea class="form-control border-0 bg-light rounded-3" name="notes" rows="4"
                            placeholder="Briefly describe the context and specific needs..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 p-4">
                    <button type="button" class="btn btn-light"
                        data-bs-dismiss="modal"><?= __('cancel', 'Cancel') ?></button>
                    <button type="submit"
                        class="btn btn-primary fw-bold px-4 rounded-pill"><?= __('send_referral', 'Send Referral') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Start Investigation Modal -->
<div class="modal fade inv-modal" id="investigationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 550px;">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header align-items-center bg-white border-bottom p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-box">
                        <span class="material-symbols-outlined">clinical_notes</span>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0 text-dark">
                            <?= __('start_new_investigation', 'Start New Investigation') ?>
                        </h5>
                        <small class="fw-bold text-muted text-uppercase"
                            style="font-size: 0.65rem; letter-spacing: 0.05rem;">Establishing Secure Protocol</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= ROOTCASEWORKERS ?>/police/start_investigation" method="POST">
                <input type="hidden" name="case_id" id="inv_case_id">
                <div class="modal-body p-4">
                    <div class="mb-4 d-none" id="inv_general_case_selector">
                        <label
                            class="form-label fw-bold small text-uppercase"><?= __('select_case', 'Select Case') ?></label>
                        <select class="form-select border-0 bg-light rounded-3" id="inv_manual_case_id"
                            onchange="document.getElementById('inv_case_id').value = this.value">
                            <option value="" selected disabled><?= __('select_case_placeholder', 'Choose a case...') ?>
                            </option>
                            <?php if (!empty($new_cases)): ?>
                                <?php foreach ($new_cases as $c): ?>
                                    <option value="<?= $c->caseid ?>"><?= esc($c->case_number) ?> -
                                        <?= esc($c->incident_type) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label
                            class="form-label fw-bold small text-uppercase"><?= __('assign_lead_officer', 'Assign Lead Officer') ?></label>
                        <select class="form-select border-0 bg-light rounded-3" name="lead_officer_id" required>
                            <option value="" selected disabled><?= __('select_officer', 'Select lead officer...') ?>
                            </option>
                            <?php if (!empty($officers)): ?>
                                <?php foreach ($officers as $officer): ?>
                                    <option value="<?= $officer->caseworkerid ?>"><?= esc($officer->full_name) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label
                            class="form-label fw-bold small text-uppercase"><?= __('priority_level', 'Priority Level') ?></label>
                        <div class="priority-group">
                            <input type="hidden" name="priority_level" id="inv_priority" value="Standard">
                            <button type="button" class="priority-btn"
                                onclick="setPriority('Routine', this, 'inv')">Routine</button>
                            <button type="button" class="priority-btn active"
                                onclick="setPriority('Standard', this, 'inv')">Standard</button>
                            <button type="button" class="priority-btn"
                                onclick="setPriority('Urgent', this, 'inv')">Urgent</button>
                            <button type="button" class="priority-btn"
                                onclick="setPriority('Critical', this, 'inv')">Critical</button>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label
                            class="form-label fw-bold small text-uppercase"><?= __('initial_notes', 'Initial Investigation Notes') ?></label>
                        <textarea class="form-control border-0 bg-light rounded-3" name="investigation_notes" rows="4"
                            placeholder="Briefly describe the case scope and objectives..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 p-4">
                    <button type="submit" class="btn btn-primary fw-bold px-4 rounded-pill"
                        style="background-color: #002244; color: white; border: none;"><?= __('initialize_case', 'Initialize Case') ?></button>
                    <button type="button" class="btn btn-light"
                        data-bs-dismiss="modal"><?= __('cancel', 'Cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function setPriority(level, btn, type) {
        document.getElementById(type + '_priority').value = level;
        const groupSelector = type === 'refer' ? '.refer-modal .priority-btn' : '.inv-modal .priority-btn';
        document.querySelectorAll(groupSelector).forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }

    function openReferModal(caseId) {
        const selector = document.getElementById('general_case_selector');
        if (caseId) {
            document.getElementById('refer_case_id').value = caseId;
            selector.classList.add('d-none');
        } else {
            document.getElementById('refer_case_id').value = '';
            selector.classList.remove('d-none');
        }
        var myModal = new bootstrap.Modal(document.getElementById('referCaseModal'));
        myModal.show();
    }

    function openReceiveReferredModal(caseId, referralId) {
        document.getElementById('receive_case_id').value = caseId || '';
        document.getElementById('receive_referral_id').value = referralId || '';
        var myModal = new bootstrap.Modal(document.getElementById('receiveReferredCaseModal'));
        myModal.show();
    }

    function openInvestigationModal(caseId) {
        const selector = document.getElementById('inv_general_case_selector');
        if (caseId) {
            document.getElementById('inv_case_id').value = caseId;
            selector.classList.add('d-none');
        } else {
            document.getElementById('inv_case_id').value = '';
            selector.classList.remove('d-none');
        }
        var myModal = new bootstrap.Modal(document.getElementById('investigationModal'));
        myModal.show();
    }

    function getStatusPillClass(status) {
        const normalizedStatus = (status || '').trim().toLowerCase();

        if (['closed', 'resolved'].includes(normalizedStatus)) {
            return 'status-closed';
        }

        if (['in progress', 'under investigation', 'active'].includes(normalizedStatus)) {
            return 'status-in-progress';
        }

        return 'status-pending';
    }

    async function showCaseDetails(caseId) {
        // Show loading state or modal immediately
        const modalEl = document.getElementById('caseDetailsModal');
        const myModal = new bootstrap.Modal(modalEl);

        // Reset modal content
        document.getElementById('detail_case_number').innerText = 'Loading...';
        document.getElementById('detail_status_badge').innerHTML = '';
        document.getElementById('detail_timeline').innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>';

        myModal.show();

        try {
            const response = await fetch('<?= ROOTCASEWORKERS ?>/police/get_case_details/' + caseId);
            const data = await response.json();

            if (data.error) {
                alert(data.error);
                myModal.hide();
                return;
            }

            // Fill basic info
            const latestUpdate = data.latest_update || (data.updates && data.updates.length > 0 ? data.updates[0] : null);
            document.getElementById('detail_case_number').innerText = data.case_number;
            document.getElementById('detail_incident_type').innerText = data.incident_type;
            document.getElementById('detail_date').innerText = data.created_at_fmt;
            document.getElementById('detail_location').innerText = (data.village || '') + ', ' + (data.ward || '') + ', ' + (data.county || '') + ', ' + (data.latitude || '') + ', ' + (data.longitude || '');
            document.getElementById('detail_description').innerText = latestUpdate?.update_description || data.description || 'No description available.';

            const statusBadge = document.getElementById('detail_status_badge');
            if (latestUpdate?.status) {
                statusBadge.innerHTML = `<span class="status-pill ${getStatusPillClass(latestUpdate.status)}">${latestUpdate.status}</span>`;
            } else {
                statusBadge.innerHTML = '';
            }

            // Timeline
            let timelineHtml = '';
            if (data.updates && data.updates.length > 0) {
                data.updates.forEach(update => {
                    timelineHtml += `
                        <div class="timeline-item pb-3 position-relative ps-4 border-start">
                            <div class="timeline-dot position-absolute bg-primary rounded-circle" style="width: 12px; height: 12px; left: -6.5px; top: 5px;"></div>
                            <div class="fw-bold small mb-1">${update.status}</div>
                            <p class="small text-muted mb-1">${update.update_description}</p>
                            <small class="text-xs text-muted opacity-75">${new Date(update.created_at).toLocaleString()}</small>
                        </div>
                    `;
                });
            } else {
                timelineHtml = '<p class="small text-muted">No updates recorded yet.</p>';
            }
            document.getElementById('detail_timeline').innerHTML = timelineHtml;

        } catch (e) {
            console.error(e);
            alert('Failed to fetch case details.');
        }
    }

    function openManageModal(caseId) {
        document.getElementById('manage_case_id').value = caseId;
        var myModal = new bootstrap.Modal(document.getElementById('manageCaseModal'));
        myModal.show();
    }

    function filterCases(priority) {
        const rows = document.querySelectorAll('#newCasesTable tbody tr');
        rows.forEach(row => {
            if (priority === 'all') {
                row.style.display = '';
            } else {
                const priorityCell = row.querySelector('td:nth-child(5)'); // Assuming priority is 5th column
                if (priorityCell) {
                    const priorityText = priorityCell.textContent.trim();
                    if (priorityText === priority) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            }
        });
    }

    // Function to update active investigations stream
    async function updateActiveInvestigationsStream() {
        const activeRows = document.querySelectorAll('#activeInvestigationsTable tbody tr');
        if (activeRows.length === 0) return;

        for (const row of activeRows) {
            const caseId = row.querySelector('td:first-child').getAttribute('data-caseid');
            if (!caseId) continue;

            try {
                const response = await fetch('<?= ROOTCASEWORKERS ?>/police/get_case_updates/' + caseId);
                const data = await response.json();

                if (data.success && data.updates.length > 0) {
                    const latestUpdate = data.updates[0]; // Most recent update

                    // Update status
                    const statusCell = row.querySelector('td:nth-child(2) .status-pill');
                    if (statusCell) {
                        statusCell.textContent = latestUpdate.status;
                        statusCell.className = 'status-pill ' + getStatusPillClass(latestUpdate.status);
                    }

                    // Update latest update description
                    const updateCell = row.querySelector('td:nth-child(3)');
                    if (updateCell) {
                        const truncatedDesc = latestUpdate.update_description.length > 50
                            ? latestUpdate.update_description.substring(0, 50) + '...'
                            : latestUpdate.update_description;
                        updateCell.textContent = truncatedDesc;
                    }
                }
            } catch (error) {
                console.error('Error updating case:', caseId, error);
            }
        }
    }

    // Start the update stream when page loads
    document.addEventListener('DOMContentLoaded', function () {
        // Update every 30 seconds
        setInterval(updateActiveInvestigationsStream, 30000);
    });
</script>

<!-- Case Details Modal -->
<div class="modal fade" id="caseDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-light border-0 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">visibility</span>
                    <h5 class="modal-title fw-bold" id="detail_case_number">Case Details</h5>
                    <div id="detail_status_badge"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-7">
                        <section class="mb-4">
                            <h6 class="fw-bold text-uppercase small text-muted mb-3">Incident Information</h6>
                            <div class="card bg-light border-0 p-3">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label class="d-block small text-muted">Type</label>
                                        <span class="fw-bold" id="detail_incident_type">N/A</span>
                                    </div>
                                    <div class="col-6">
                                        <label class="d-block small text-muted">Date Reported</label>
                                        <span class="fw-bold small" id="detail_date">N/A</span>
                                    </div>
                                    <div class="col-12">
                                        <label class="d-block small text-muted">Location</label>
                                        <span class="fw-bold small" id="detail_location">N/A</span>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section>
                            <h6 class="fw-bold text-uppercase small text-muted mb-3">Description</h6>
                            <p class="small text-dark" id="detail_description"
                                style="white-space: pre-line; line-height: 1.6;"></p>
                        </section>
                    </div>
                    <div class="col-md-5">
                        <h6 class="fw-bold text-uppercase small text-muted mb-3">Case History</h6>
                        <div id="detail_timeline" class="ps-2">
                            <!-- Timeline items injected here -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary fw-bold px-4 rounded-pill"
                    data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Manage Case Modal -->
<div class="modal fade" id="manageCaseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-police-blue text-white border-0 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined">manage_accounts</span>
                    <h5 class="modal-title fw-bold">Manage Case</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="<?= ROOTCASEWORKERS ?>/police/update_case" method="POST">
                <input type="hidden" name="caseid" id="manage_case_id">
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Update Description</label>
                        <textarea class="form-control" name="update_description" rows="4"
                            placeholder="Describe the update..." required></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Status</label>
                        <select class="form-select" name="status">
                            <option value="Active">Active investigation</option>
                            <option value="Closed">Closed</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light-soft fw-bold px-4"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4">Update Case</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Receive Referred Case Modal -->
<div class="modal fade" id="receiveReferredCaseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header align-items-center bg-white border-bottom p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-box">
                        <span class="material-symbols-outlined">folder_open</span>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">
                            <?= __('receive_referred_case', 'Receive Referred Case') ?>
                        </h5>
                        <p class="mb-0 text-muted small fw-medium">
                            <?= __('confirm_case_receipt', 'Confirm and receive the referred case for action') ?>
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= $acceptReferralUrl ?? ROOTCASEWORKERS . '/hospital/accept_referral' ?>" method="POST">
                <input type="hidden" name="case_id" id="receive_case_id">
                <input type="hidden" name="referral_id" id="receive_referral_id">
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase"><?= __('initial_notes', 'Initial Notes') ?></label>
                        <textarea class="form-control border-0 bg-light rounded-3" name="notes" rows="4"
                            placeholder="<?= __('enter_initial_assessment', 'Enter your initial assessment notes...') ?>"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold py-2">
                        <span class="material-symbols-outlined me-2">check_circle</span>
                        <?= __('confirm_receive', 'Confirm & Receive') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>