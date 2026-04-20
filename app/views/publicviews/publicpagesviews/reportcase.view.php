<?php
/**
 * header  inclusion.
 */
renderpublicHeader();
?>
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<style>
    #map {
        height: 350px;
        border-radius: 12px;
        margin-bottom: 20px;
        border: 2px solid #e0e0e0;
    }

    .location-btn-group {
        margin-bottom: 15px;
    }
</style>
<?php
/**
 * nav  inclusion.
 */
renderpublicNav();
?>

<?php if (!empty($success_case_id)): ?>
    <!-- Success Modal Overlay -->
    <div class="modal fade show" tabindex="-1" style="display: block; background: rgba(0,0,0,0.6);" id="successModal"
        aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4 shadow-lg border-0" style="border-radius: 12px;"
                id="printableSuccessArea">
                <div class="modal-body">
                    <div class="mb-3">
                        <span class="material-symbols-outlined text-success" style="font-size: 64px;">check_circle</span>
                    </div>
                    <h2 class="fw-bold mb-3"><?= __('report_successful', 'Report Successful') ?></h2>
                    <p class="fs-5 text-dark mb-1">
                        <?= __('thank_you', 'Thank you') ?>, <strong><?= htmlspecialchars($reporter_name) ?></strong>.
                    </p>
                    <p class="text-muted mb-4"><?= __('case_logged_securely', 'Your case has been securely logged.') ?></p>

                    <div class="bg-light p-3 rounded-3 mb-4 border">
                        <span
                            class="d-block small text-muted text-uppercase fw-bold mb-1"><?= __('your_case_number', 'Your Case Number') ?></span>
                        <span class="fs-4 fw-bold text-primary"
                            style="letter-spacing: 1px;"><?= htmlspecialchars($success_case_id) ?></span>
                    </div>

                    <p class="small text-danger mb-4 mx-3">
                        <span class="fw-bold"><?= __('important', 'Important') ?>:</span>
                        <?= __('save_download_case_number', 'Please save or download this case number. You will need it to follow up on your case later.') ?>
                    </p>

                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <button type="button"
                            class="btn btn-outline-primary px-4 py-2 fw-bold d-flex align-items-center gap-2 no-print-btns"
                            onclick="window.print()">
                            <span class="material-symbols-outlined">download</span>
                            <?= __('print_record', 'Print Record') ?>
                        </button>

                        <?php
                        $ses = new \app\models\Session();
                        if ($ses->isLoggedIn()): ?>
                            <a href="<?= ROOT ?>/reportcase"
                                class="btn btn-primary px-4 py-2 fw-bold d-flex align-items-center gap-2 no-print-btns">
                                <span class="material-symbols-outlined">add</span>
                                <?= __('make_another_report', 'Make Another Report') ?>
                            </a>
                            <a href="<?= ROOT ?>/userloggedinhome"
                                class="btn btn-secondary px-4 py-2 fw-bold d-flex align-items-center gap-2 no-print-btns">
                                <span class="material-symbols-outlined">home</span> <?= __('return_home', 'Return to Home') ?>
                            </a>
                        <?php else: ?>
                            <a href="<?= ROOT ?>/reportcase"
                                class="btn btn-primary px-4 py-2 fw-bold d-flex align-items-center gap-2 no-print-btns">
                                <span class="material-symbols-outlined">add</span>
                                <?= __('make_another_report', 'Make Another Report') ?>
                            </a>
                            <a href="<?= ROOT ?>/userloggedinhome"
                                class="btn btn-secondary px-4 py-2 fw-bold d-flex align-items-center gap-2 no-print-btns">
                                <span class="material-symbols-outlined">home</span> <?= __('return_home', 'Return to Home') ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Print Styles - Optimized for single page */
        @media print {

            body>* {
                display: none !important;
            }

            #successModal {
                display: block !important;
                visibility: visible !important;
                background: transparent !important;
            }

            #successModal * {
                visibility: visible !important;
            }

            .no-print-btns,
            #successModal .no-print-btns {
                display: none !important;
                visibility: hidden !important;
            }

            #printableSuccessArea {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                max-width: 100%;
                margin: 0;
                padding: 20px;
                box-shadow: none !important;
                border: none !important;
                background: #ffffff;
                page-break-inside: avoid;
                break-inside: avoid;
                overflow: visible !important;
            }

            #successModal {
                position: static !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .no-print-btns,
            .modal-backdrop,
            header,
            footer,
            nav,
            .tab-container,
            main,
            .form-card {
                display: none !important;
            }

            html,
            body {
                height: auto;
                margin: 0;
                padding: 0;
            }

            .modal-content,
            .modal-body,
            .bg-light {
                page-break-inside: avoid;
                break-inside: avoid;
                page-break-after: avoid;
                page-break-before: avoid;
            }

            @page {
                size: auto;
                margin: 0.5cm;
            }

            .fs-4,
            .fs-5,
            h2 {
                page-break-after: avoid;
            }

            /* Page number footer */
            #printableSuccessArea::after {
                content: "Page " counter(page);
                position: fixed;
                right: 0.5cm;
                bottom: 0.5cm;
                font-size: 0.85rem;
                color: #444;
                background: transparent;
                padding: 0.25rem 0.5rem;
                z-index: 9999;
            }
        }

        @media screen {
            .no-print-btns {
                display: inline-flex;
            }
        }
    </style>
<?php endif; ?>

<main class="container py-5" style="max-width: 900px;">
    <!-- Header -->
    <header class="mb-5 text-center text-md-start">
        <h1 class="display-5 fw-black text-primary mb-3"><?= __('report_gbv', 'Report Gender-Based Violence') ?></h1>
        <p class="fs-5 text-on-surface-variant fw-medium">
            <?= __('report_hero_desc', 'Your safety is our priority. Please provide as much detail as you feel comfortable sharing.') ?>
            <span
                class="text-secondary fw-bold"><?= __('report_confidential', 'Your report is completely confidential.') ?></span>
        </p>
    </header>
    <!-- Reporting Mode Tabs -->
    <div class="tab-container d-flex mb-5">
        <button onclick="window.location.href='<?= ROOT ?>/reportcase'"
            class="tab-btn active d-flex align-items-center justify-content-center gap-2">
            <span class="material-symbols-outlined">visibility_off</span>
            <?= __('report_anonymously', 'Report Anonymously') ?>
        </button>
        <button onclick="window.location.href='<?= ROOT ?>/login'"
            class="tab-btn d-flex align-items-center justify-content-center gap-2">
            <span class="material-symbols-outlined">person</span>
            <?= __('report_as_registered', 'Report as Registered User') ?>
        </button>
    </div>
    <!-- Form Canvas -->
    <div class="form-card">
        <div class="form-content">
            <!-- Progress -->
            <div class="mb-5">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span id="dynamic-step-text" class="small fw-bold text-secondary text-uppercase tracking-wider">
                        <?= sprintf(__('step_x_of_y', 'Step %d of %d: %s'), 1, 3, __('step_incident_details', 'Incident Details')) ?>
                    </span>
                    <span id="dynamic-progress-text"
                        class="small fw-bold text-muted"><?= sprintf(__('percent_complete', '%d%% Complete'), 5) ?></span>
                </div>
                <div class="progress-bar-custom">
                    <div id="dynamic-progress-fill" class="progress-fill" style="width: 5%"></div>
                </div>
            </div>
            <!-- report form data -->
            <form method="post" enctype="multipart/form-data">
                <!-- Section 1: Incident Details -->
                <section class=" mb-5">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="icon-box">
                            <span class="material-symbols-outlined">info</span>
                        </div>
                        <h2 class="h5 fw-bold mb-0"><?= __('step_incident_details', 'Incident Details') ?></h2>
                    </div>
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between mb-1">
                                <label class="form-label mb-0"><?= __('incident_type', 'Incident Type') ?></label>
                                <a class="text-decoration-underline small text-primary"
                                    href="#"><?= __('why_ask_this', 'Why we ask this?') ?></a>
                            </div>
                            <select class="form-select" id="incidentTypeinput" name="incident_type" required>
                                <option value="" disabled <?= old_value('incident_type') == '' ? 'selected' : '' ?>>
                                    <?= __('select_incident_type', 'Select type of incident') ?>
                                </option>
                                <option value="Emotional/Psychological Abuse"
                                    <?= old_value('incident_type') == 'Emotional/Psychological Abuse' ? 'selected' : '' ?>>
                                    <?= __('emotional_abuse', 'Emotional/Psychological Abuse') ?>
                                </option>
                                <option value="Sexual Harassment" <?= old_value('incident_type') == 'Sexual Harassment' ? 'selected' : '' ?>>
                                    <?= __('sexual_harassment', 'Sexual Harassment') ?>
                                </option>
                                <option value="Economic Abuse" <?= old_value('incident_type') == 'Economic Abuse' ? 'selected' : '' ?>>
                                    <?= __('economic_abuse', 'Economic Abuse') ?>
                                </option>
                            </select>
                            <div class="text-danger" id="incidentTypeError">
                                <?= $reportcase->getError('incident_type') ?>
                            </div>
                            <div class="invalid-feedback">Please select a incident type</div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between mb-1">
                                <label class="form-label mb-0"><?= __('date_of_incident', 'Date of Incident') ?></label>
                                <a class="text-decoration-underline small text-primary"
                                    href="#"><?= __('why_ask_this', 'Why we ask this?') ?></a>
                            </div>
                            <input value="<?= old_value('incident_date') ?>" name="incident_date"
                                class="form-control form-control-custom" id="dateofincidentinput"
                                placeholder="<?= __('date_of_incident_placeholder', 'Date of Incident') ?>" type="date"
                                max="<?= date('Y-m-d'); ?>" />
                            <div class="text-danger"> <?= $reportcase->getError('incident_date') ?></div>
                            <div class="invalid-feedback">Please enter the date of the incident</div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label
                            class="form-label mb-2"><?= __('description_happened', 'Description of what happened') ?></label>
                        <textarea name="description" id="descriptioninput"
                            class="form-control textarea-custom shadow-none"
                            placeholder="<?= __('share_as_much', 'Share as much as you can. Your story is safe with us.') ?>"
                            rows="5"><?= old_value('description') ?></textarea>
                        <div class="text-danger"> <?= $reportcase->getError('description') ?></div>
                        <div class="invalid-feedback">Please provide a description of the incident</div>
                    </div>
                </section>
                <!-- Section 2: Location -->
                <section class="mb-5">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="icon-box">
                            <span class="material-symbols-outlined">location_on</span>
                        </div>
                        <h2 class="h5 fw-bold mb-0"><?= __('step_incident_location', 'Incident Location') ?></h2>
                    </div>

                    <div class="location-btn-group">
                        <button type="button" class="btn btn-outline-primary d-flex align-items-center gap-2 mb-3"
                            id="btn-get-location">
                            <span class="material-symbols-outlined">my_location</span>
                            <?= __('capture_location_gps', 'Capture My Exact Location (GPS)') ?>
                        </button>
                    </div>

                    <div id="map"></div>

                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">

                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label-custom"><?= __('county', 'County') ?></label>
                            <select class="form-select" id="countyinput" name="county" required>
                                <option value="" disabled <?= old_value('county') == '' ? 'selected' : '' ?>>
                                    <?= __('select_county', 'Select County') ?>
                                </option>
                                <option value="Nairobi" <?= old_value('county') == 'Nairobi' ? 'selected' : '' ?>>Nairobi
                                </option>
                                <option value="Mombasa" <?= old_value('county') == 'Mombasa' ? 'selected' : '' ?>>Mombasa
                                </option>
                                <option value="Kisumu" <?= old_value('county') == 'Kisumu' ? 'selected' : '' ?>>Kisumu
                                </option>
                            </select>
                            <div class="text-danger" id="countyError">
                                <?= $reportcase->getError('county') ?>
                            </div>
                            <div class="invalid-feedback">Please select a county</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-custom"><?= __('ward', 'Ward') ?></label>
                            <select class="form-select" id="wardinput" name="ward" required>
                                <option value="" disabled <?= old_value('ward') == '' ? 'selected' : '' ?>>
                                    <?= __('select_ward', 'Select Ward') ?>
                                </option>
                                <option value="Nairobi" <?= old_value('ward') == 'Nairobi' ? 'selected' : '' ?>>Nairobi
                                </option>
                                <option value="Mombasa" <?= old_value('ward') == 'Mombasa' ? 'selected' : '' ?>>Mombasa
                                </option>
                                <option value="Kisumu" <?= old_value('ward') == 'Kisumu' ? 'selected' : '' ?>>Kisumu
                                </option>
                            </select>
                            <div class="text-danger" id="wardError">
                                <?= $reportcase->getError('ward') ?>
                            </div>
                            <div class="invalid-feedback">Please select a ward</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><?= __('village_street', 'Village/Street') ?></label>
                            <input value="<?= old_value('village') ?>" name="village" id="villageinput"
                                class="form-control form-control-custom shadow-none"
                                placeholder="<?= __('enter_village', 'Enter Village') ?>" type="text" />
                            <div class="text-danger" id="villageError">
                                <?= $reportcase->getError('village') ?>
                            </div>
                            <div class="invalid-feedback">Please enter the village or street</div>
                        </div>
                    </div>
                </section>
                <!-- Section 3: Evidence -->
                <section class="mb-5">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="icon-box">
                            <span class="material-symbols-outlined">attach_file</span>
                        </div>
                        <h2 class="h5 fw-bold mb-0"><?= __('evidence_optional', 'Evidence (Optional)') ?></h2>
                    </div>

                    <div class="upload-area position-relative">
                        <label class="w-100" style="cursor: pointer;">
                            <input value="<?= old_value('evidence_file_path') ?>" type="file" id="evidence_file_path"
                                name="evidence_file_path[]" class="form-control stretched-link d-none"
                                onchange="handleEvidenceFiles(this.files)"
                                accept="image/jpeg,image/png,application/pdf,audio/mpeg,audio/wav" multiple>

                            <!-- Upload Placeholder -->
                            <div id="upload-placeholder" class="text-center py-5 border border-dashed rounded-3">
                                <div class="upload-icon mb-3">
                                    <span class="material-symbols-outlined fs-2">cloud_upload</span>
                                </div>
                                <p class="fw-bold mb-1">
                                    <?= __('upload_placeholder_title', 'Upload Photos, Documents, or Audio Files') ?>
                                </p>
                                <p class="text-muted small">
                                    <?= __('drag_drop_browse', 'Drag and drop or click to browse') ?>
                                </p>
                                <p class="text-muted small mt-2">
                                    <?= __('upload_formats_limit', 'JPG, JPEG, PNG, PDF, MP3, WAV • Maximum 10MB per file') ?>
                                </p>
                            </div>
                        </label>

                        <!-- Preview Container -->
                        <div id="evidence-preview-container" class="mt-4 row g-3"></div>
                    </div>

                    <!-- Error Message -->
                    <div class="text-danger mt-2" id="evidenceError">
                        <?= $reportcase->getError('evidence_file_path') ?? '' ?>
                    </div>

                    <p class="small text-muted mt-3">
                        <?= __('upload_multiple_note', '<strong>Note:</strong> You can upload multiple files. Images will show previews. Suggested image size: 600px × 450px.') ?>
                    </p>
                </section>
                <!-- Footer Action -->
                <div
                    class="pt-5 border-top d-flex flex-column flex-md-row align-items-center justify-content-between gap-4">
                    <div class="d-flex align-items-center gap-3" style="max-width: 350px;">
                        <div class="bg-success-subtle p-3 rounded-circle text-success">
                            <span class="material-symbols-outlined">verified_user</span>
                        </div>
                        <p class="small text-muted mb-0">
                            <?= __('security_note', 'Your data is encrypted and handled by trained professionals. We never share your identity without your explicit consent.') ?>
                        </p>
                    </div>
                    <button class="submit-btn d-flex align-items-center gap-2" type="submit">
                        <?= __('submit_report', 'Submit Report') ?>
                        <span class="material-symbols-outlined">send</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Supportive Resources -->
    <div class="row g-4 mt-5">
        <div class="col-md-6">
            <div class="resource-card-primary d-flex gap-4">
                <span class="material-symbols-outlined text-primary fs-2">call</span>
                <div>
                    <h3 class="h6 fw-bold mb-1"><?= __('immediate_danger', 'Immediate Danger?') ?></h3>
                    <p class="small text-dark opacity-75 mb-3">
                        <?= __('danger_desc', 'Call the National GBV Helpline 1195. Available 24/7, toll-free.') ?>
                    </p>
                    <a class="btn btn-primary rounded-pill px-4 py-1 small fw-bold"
                        href="tel:1195"><?= __('call_now', 'Call Now') ?></a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="resource-card-secondary d-flex gap-4">
                <span class="material-symbols-outlined text-success fs-2">shield</span>
                <div>
                    <h3 class="h6 fw-bold mb-1"><?= __('stay_safe_online', 'Stay Safe Online') ?></h3>
                    <p class="small text-dark opacity-75 mb-3">
                        <?= __('emergency_exit_desc', 'Use the "Emergency Exit" button to quickly leave this page if needed.') ?>
                    </p>
                    <button class="btn btn-success rounded-pill px-4 py-1 small fw-bold"
                        onclick="emergencyExit()"><?= __('emergency_exit_btn', 'Emergency Exit') ?></button>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    let evidenceFiles = [];   // Store files for form submission if needed

    // --- Map and Geolocation ---
    let map, marker;
    const defaultLat = -1.286389; // Nairobi default
    const defaultLng = 36.817223;

    function initMap() {
        map = L.map('map').setView([defaultLat, defaultLng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Click to place marker
        map.on('click', function (e) {
            updateMarker(e.latlng.lat, e.latlng.lng);
        });
    }

    function updateMarker(lat, lng) {
        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            marker.on('dragend', function (e) {
                const position = marker.getLatLng();
                updateInputs(position.lat, position.lng);
            });
        }
        updateInputs(lat, lng);
        map.setView([lat, lng]);
    }

    function updateInputs(lat, lng) {
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;

        // Update progress since location is being set
        if (typeof window.updateProgress === 'function') {
            window.updateProgress();
        }
    }

    document.getElementById('btn-get-location').addEventListener('click', function () {
        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> <?= __('capturing', 'Capturing...') ?>';

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    updateMarker(lat, lng);
                    map.setZoom(17);
                    btn.disabled = false;
                    btn.innerHTML = '<span class="material-symbols-outlined">my_location</span> <?= __('location_captured', 'Location Captured') ?>';
                    btn.classList.replace('btn-outline-primary', 'btn-success');
                },
                (error) => {
                    console.error("Error capturing location:", error);
                    alert("<?= __('location_error_manual', 'Unable to retrieve your location. Please select it manually on the map.') ?>");
                    btn.disabled = false;
                    btn.innerHTML = '<span class="material-symbols-outlined">my_location</span> <?= __('retry_capture', 'Retry Capture') ?>';
                },
                { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
            );
        } else {
            alert("<?= __('geolocation_not_supported', 'Geolocation is not supported by your browser.') ?>");
            btn.disabled = false;
        }
    });

    document.addEventListener("DOMContentLoaded", function () {
        initMap();
    });

    function handleEvidenceFiles(files) {
        const container = document.getElementById('evidence-preview-container');

        for (let file of files) {
            // Optional: limit file size (e.g., 10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert(`File "${file.name}" is too large. Maximum 10MB allowed.`);
                continue;
            }

            const fileId = 'file-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9);

            const div = document.createElement('div');
            div.className = 'col-md-4 col-sm-6';
            div.id = fileId;

            let previewHTML = '';

            if (file.type.startsWith('image/')) {
                previewHTML = `
                <div class="position-relative">
                    <img src="#" alt="${file.name}" class="img-thumbnail w-100" 
                         style="height: 180px; object-fit: cover;" id="img-${fileId}">
                    <button type="button" onclick="removeEvidenceFile('${fileId}')" 
                            class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2">
                        ×
                    </button>
                </div>
                <p class="small text-truncate mt-2 mb-0">${file.name}</p>
            `;
            } else {
                // For PDF, Audio, etc.
                const icon = file.type.includes('pdf') ? 'picture_as_pdf' : 'audio_file';
                previewHTML = `
                <div class="position-relative border rounded-3 p-3 text-center" style="height: 180px;">
                    <span class="material-symbols-outlined fs-1 text-muted">${icon}</span>
                    <button type="button" onclick="removeEvidenceFile('${fileId}')" 
                            class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2">
                        ×
                    </button>
                </div>
                <p class="small text-truncate mt-2 mb-0">${file.name}</p>
            `;
            }

            div.innerHTML = previewHTML;
            container.appendChild(div);

            // If image → show preview
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const img = document.getElementById(`img-${fileId}`);
                    if (img) img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }

            // Store file (useful if you want to submit via AJAX)
            evidenceFiles.push({ id: fileId, file: file });
        }

        if (typeof window.updateProgress === 'function') {
            window.updateProgress();
        }
    }

    function removeEvidenceFile(fileId) {
        const element = document.getElementById(fileId);
        if (element) element.remove();

        // Remove from our array if you're using AJAX
        evidenceFiles = evidenceFiles.filter(item => item.id !== fileId);

        // Update the native file input to actually remove the file from form submission
        const fileInput = document.getElementById('evidence_file_path');
        const dt = new DataTransfer();
        evidenceFiles.forEach(item => dt.items.add(item.file));
        fileInput.files = dt.files;

        if (typeof window.updateProgress === 'function') {
            window.updateProgress();
        }
    }

    // --- Drag and Drop functionality ---
    document.addEventListener("DOMContentLoaded", function () {
        const dropZone = document.getElementById('upload-placeholder');
        const fileInput = document.getElementById('evidence_file_path');

        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        // Highlight drop zone when item is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.classList.add('bg-light', 'border-primary'), false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.classList.remove('bg-light', 'border-primary'), false);
        });

        // Handle dropped files
        dropZone.addEventListener('drop', function (e) {
            let dt = e.dataTransfer;
            let files = dt.files;

            if (files.length > 0) {
                // Combine existing files with newly dragged files using DataTransfer
                const dataTransfer = new DataTransfer();

                // Add any existing stored files first
                evidenceFiles.forEach(item => dataTransfer.items.add(item.file));

                // Then add new files from drag
                for (let i = 0; i < files.length; i++) {
                    dataTransfer.items.add(files[i]);
                }

                // Assign combined files back to the native input
                fileInput.files = dataTransfer.files;

                // Call the existing handler to generate previews
                handleEvidenceFiles(files);
            }
        }, false);
    });

    // --- Dynamic Form Progress Tracker ---
    document.addEventListener("DOMContentLoaded", function () {
        const formFields = [
            document.getElementById('incidentTypeinput'),
            document.getElementById('dateofincidentinput'),
            document.getElementById('descriptioninput'),
            document.getElementById('countyinput'),
            document.getElementById('wardinput'),
            document.getElementById('villageinput')
        ];

        const progressBarText = document.getElementById('dynamic-progress-text');
        const progressBarFill = document.getElementById('dynamic-progress-fill');
        const stepText = document.getElementById('dynamic-step-text');

        window.updateProgress = function () {
            let filledCount = 0;
            let step1Count = 0; // type, date, description
            let step2Count = 0; // county, ward, village
            let step3Count = 0; // evidence

            if (formFields[0] && formFields[0].value.trim() !== '') { filledCount++; step1Count++; }
            if (formFields[1] && formFields[1].value.trim() !== '') { filledCount++; step1Count++; }
            if (formFields[2] && formFields[2].value.trim() !== '') { filledCount++; step1Count++; }

            if (formFields[3] && formFields[3].value.trim() !== '') { filledCount++; step2Count++; }
            if (formFields[4] && formFields[4].value.trim() !== '') { filledCount++; step2Count++; }
            if (formFields[5] && formFields[5].value.trim() !== '') { filledCount++; step2Count++; }

            // Evidence check directly hitting the internal array
            if (typeof evidenceFiles !== 'undefined' && evidenceFiles.length > 0) {
                filledCount++;
                step3Count++;
            }

            // Total is out of 7 factors including evidence
            let percentage = Math.round((filledCount / 7) * 100);
            if (percentage === 0) percentage = 5; // Start baseline 

            if (progressBarFill) progressBarFill.style.width = percentage + '%';
            if (progressBarText) progressBarText.textContent = percentage + '% <?= __('complete', 'Complete') ?>';

            if (stepText) {
                const stepXofY = "<?= __('step_x_of_y', 'Step %d of %d: %s') ?>";
                const step1Name = "<?= __('step_incident_details', 'Incident Details') ?>";
                const step2Name = "<?= __('step_incident_location', 'Incident Location') ?>";
                const step3Name = "<?= __('step_evidence', 'Evidence') ?>";

                if (step1Count < 3) {
                    stepText.textContent = stepXofY.replace('%d', '1').replace('%d', '3').replace('%s', step1Name);
                } else if (step2Count < 3) {
                    stepText.textContent = stepXofY.replace('%d', '2').replace('%d', '3').replace('%s', step2Name);
                } else {
                    stepText.textContent = stepXofY.replace('%d', '3').replace('%d', '3').replace('%s', step3Name);
                }
            }
        };

        // Listen whenever user types or selects
        formFields.forEach(field => {
            if (field) {
                field.addEventListener('input', window.updateProgress);
                field.addEventListener('change', window.updateProgress);
            }
        });

        // Populate initially on page load incase of old_value recovery
        window.updateProgress();
    });
</script>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<?php
/**
 *footer inclusion.
 */
renderpublicFooter();
?>