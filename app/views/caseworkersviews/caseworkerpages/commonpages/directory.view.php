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
                <?= __('network_of_support', 'Network of Support') ?> logged as <?= esc($user->full_name ?? '') ?></h2>
            <h2 class="h6 fw-bold mb-0 text-primary d-sm-none"><?= __('support_network', 'Support Network') ?></h2>
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-4">
            <div class="search-bar d-none d-md-flex align-items-center">
                <span class="material-symbols-outlined text-muted fs-5">search</span>
                <input class="form-control form-control-sm"
                    placeholder="<?= __('search_partners', 'Search partners...') ?>" type="text" />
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
            <div class="mb-4 mb-lg-5">
                <h1 class="display-5 fw-bold text-dark mb-2"><?= __('network_of_support', 'Network of Support') ?></h1>
                <p class="text-muted fs-5" style="max-width: 650px;">
                    <?= __('directory_intro', 'Connect with trusted medical, legal, and counseling partners across Kenya dedicated to survivor safety and recovery.') ?>
                </p>
            </div>

            <!-- Bento Layout: Filters + Proximity Map -->
            <div class="row g-4 mb-5">
                <!-- Filter Section -->
                <div class="col-lg-4">
                    <div class="card border-0 h-100 shadow-sm p-3 p-lg-4" style="border-radius: 1rem;">
                        <h3 class="h6 fw-bold text-secondary mb-3 d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-primary fs-5">filter_list</span>
                            <?= __('category_filters', 'Category Filters') ?>
                        </h3>
                        <div class="d-flex flex-column gap-2">
                            <button type="button"
                                class="filter-btn active w-100 text-start d-flex justify-content-between align-items-center px-3 py-2 rounded-3 border-0 bg-primary text-white fw-semibold"
                                data-filter="all">
                                <?= __('all_resources', 'All Resources') ?> <span
                                    class="material-symbols-outlined fs-6">chevron_right</span>
                            </button>
                            <button type="button"
                                class="filter-btn w-100 text-start d-flex justify-content-between align-items-center px-3 py-2 rounded-3 border-0 bg-white text-secondary hover-bg-light"
                                data-filter="hospital">
                                <?= __('medical', 'Medical') ?> <span
                                    class="material-symbols-outlined fs-6">medical_services</span>
                            </button>
                            <button type="button"
                                class="filter-btn w-100 text-start d-flex justify-content-between align-items-center px-3 py-2 rounded-3 border-0 bg-white text-secondary hover-bg-light"
                                data-filter="counseling">
                                <?= __('counseling', 'Counseling') ?> <span
                                    class="material-symbols-outlined fs-6">psychology</span>
                            </button>
                            <button type="button"
                                class="filter-btn w-100 text-start d-flex justify-content-between align-items-center px-3 py-2 rounded-3 border-0 bg-white text-secondary hover-bg-light"
                                data-filter="legal">
                                <?= __('legal_aid', 'Legal Aid') ?> <span
                                    class="material-symbols-outlined fs-6">gavel</span>
                            </button>
                            <button type="button"
                                class="filter-btn w-100 text-start d-flex justify-content-between align-items-center px-3 py-2 rounded-3 border-0 bg-white text-secondary hover-bg-light"
                                data-filter="police">
                                <?= __('law_enforcement', 'Law Enforcement') ?> <span
                                    class="material-symbols-outlined fs-6">local_police</span>
                            </button>
                        </div>
                        <div class="mt-4 p-3 bg-light rounded-3 mt-auto">
                            <p class="small fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined text-success fs-6">verified_user</span>
                                <?= __('verified_partners', 'Verified Partners') ?>
                            </p>
                            <p class="small text-muted mb-0">
                                <?= __('verified_partners_desc', 'All partners listed have undergone strict vetting protocols for trauma-informed care.') ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Proximity Mapping Section -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm overflow-hidden position-relative"
                        style="border-radius: 1rem; min-height: 380px;">
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-secondary" style="z-index: 0;">
                            <img class="w-100 h-100 object-fit-cover opacity-50 grayscale"
                                style="object-fit: cover; filter: grayscale(0.3);"
                                alt="Map of Nairobi with service locations"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAvrfumPUCkvaBoOv1xPbrAQh7KzQuF33BoVid6AHbTBhpO-ny3U7M_lDg6dtNfPct42rNQ-UY6OQ7xMaL-DJwd8iY1-qUHtxWW0lgGJOjVOIfSO76Bz2axXiRWthkcLDRzfcBpwk-mNk7inoiP8f-ajdYAcQAN3yxq2Ox2MDMvTgnFjrGGkFbNGUGcMSgtJcSLlwiAX6yLdTqHIYsAK6n-ONwzZCIWnXTFvU0tZoyjybzNoEOSnVBehjTzm30bZ6C6fCI0-L47SxEs" />
                        </div>
                        <div class="position-absolute top-0 start-0 w-100 h-100 p-3 p-lg-4 d-flex flex-column justify-content-between"
                            style="z-index: 2; pointer-events: none;">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="bg-white bg-opacity-90 backdrop-blur-sm p-3 rounded-3 shadow-sm"
                                    style="max-width: 280px; pointer-events: auto;">
                                    <p class="small fw-bold text-uppercase text-secondary mb-1"
                                        style="letter-spacing: 0.5px;">
                                        <?= __('proximity_mapping', 'Proximity Mapping') ?></p>
                                    <h5 class="fw-bold text-primary mb-1">
                                        <?= __('nearby_services', 'Nearby Services') ?>
                                    </h5>
                                    <p class="small text-muted mb-0">
                                        <?= __('nearby_services_desc', '3 Medical centers and 5 Legal clinics found within 10km of your current focal point.') ?>
                                    </p>
                                </div>
                                <div class="bg-primary text-white p-2 rounded-circle shadow-sm"
                                    style="pointer-events: auto; cursor: pointer;">
                                    <span class="material-symbols-outlined">my_location</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Available Partners Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="h3 fw-bold text-dark"><?= __('available_partners', 'Available Partners') ?></h2>
                    <p class="text-muted mb-0">
                        <?= sprintf(__('showing_verified_orgs', 'Showing %d verified organizations in your county'), count($organizations ?? [])) ?>
                    </p>
                </div>
                <div class="d-flex gap-2 mt-2 mt-sm-0">
                    <button
                        class="btn btn-light border-0 shadow-sm d-flex align-items-center gap-1 px-3 py-2 rounded-3">
                        <span class="material-symbols-outlined fs-6">sort</span>
                        <span class="small fw-semibold"><?= __('distance', 'Distance') ?></span>
                    </button>
                    <button
                        class="btn btn-light border-0 shadow-sm d-flex align-items-center gap-1 px-3 py-2 rounded-3">
                        <span class="material-symbols-outlined fs-6">grid_view</span>
                        <span class="small fw-semibold"><?= __('layout', 'Layout') ?></span>
                    </button>
                </div>
            </div>

            <!-- Partner Grid -->
            <div class="row g-4">
                <?php if (!empty($organizations)): ?>
                    <?php foreach ($organizations as $org): ?>
                        <?php
                        $orgTypeLower = strtolower($org->org_type ?? '');
                        $filterClass = 'all';
                        if (strpos($orgTypeLower, 'hospital') !== false || strpos($orgTypeLower, 'medical') !== false) {
                            $filterClass = 'hospital';
                        } elseif (strpos($orgTypeLower, 'counsel') !== false || strpos($orgTypeLower, 'community') !== false) {
                            $filterClass = 'counseling';
                        } elseif (strpos($orgTypeLower, 'legal') !== false || strpos($orgTypeLower, 'ngo') !== false) {
                            $filterClass = 'legal';
                        } elseif (strpos($orgTypeLower, 'police') !== false) {
                            $filterClass = 'police';
                        }
                        ?>
                        <div class="col-md-6 col-lg-4 partner-card" data-filter="<?= $filterClass ?>">
                            <div class="card border-0 shadow-sm h-100 p-3 p-lg-4" style="border-radius: 1rem;">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                                        <?php
                                        $icon = 'medical_services';
                                        $badgeColor = 'bg-success-subtle text-success';
                                        if (stripos($org->org_type, 'police') !== false) {
                                            $icon = 'local_police';
                                            $badgeColor = 'bg-secondary-subtle text-secondary';
                                        } elseif (stripos($org->org_type, 'legal') !== false || stripos($org->org_type, 'ngo') !== false) {
                                            $icon = 'gavel';
                                            $badgeColor = 'bg-info-subtle text-info';
                                        } elseif (stripos($org->org_type, 'counseling') !== false) {
                                            $icon = 'psychology';
                                            $badgeColor = 'bg-warning-subtle text-warning';
                                        }
                                        ?>
                                        <span class="material-symbols-outlined text-primary"><?= $icon ?></span>
                                    </div>
                                    <span
                                        class="badge <?= $badgeColor ?> rounded-pill fw-semibold px-3 py-1 small"><?= esc($org->org_type) ?></span>
                                </div>
                                <h5 class="fw-bold mb-1"><?= esc($org->org_name) ?></h5>
                                <p class="small text-muted mb-3 d-flex align-items-center gap-1">
                                    <span class="material-symbols-outlined fs-6">location_on</span> <?= esc($org->village) ?>,
                                    <?= esc($org->ward) ?>
                                </p>
                                <div class="d-flex flex-column gap-2 mb-4">
                                    <div class="d-flex align-items-center gap-2 small text-secondary">
                                        <span class="material-symbols-outlined fs-6">call</span>
                                        <?= esc($org->org_phone_number) ?>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 small text-secondary">
                                        <span class="material-symbols-outlined fs-6">alternate_email</span>
                                        <?= esc($org->org_email) ?>
                                    </div>
                                </div>
                                <button
                                    class="btn btn-primary w-100 rounded-pill fw-semibold py-2 mt-auto"
                                    onclick="referToOrganization('<?= esc($org->orgid ?? '') ?>', '<?= esc($org->org_name ?? '') ?>')"><?= __('refer_survivor', 'Refer Survivor') ?></button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">
                            <?= __('no_verified_partners', 'No verified partners found in your county yet.') ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Secondary CTA / Trust Section -->
            <div class="row mt-5 g-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm p-3 p-lg-4" style="border-radius: 1.5rem;">
                        <div class="row g-4 align-items-center">
                            <div class="col-md-4">
                                <div class="rounded-3 overflow-hidden shadow-sm">
                                    <img class="w-100 h-100 object-fit-cover"
                                        style="aspect-ratio: 1/1; object-fit: cover;"
                                        alt="Hands holding together in unity"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCR33Ax-qZOekEP-v3fMtGis7V4ZcbDMrh_0IQV4JwxLn4aFSunXEdRHr_F0gjnIxvpswbt1JK2CxaAK4Np7yDgc4QFpQcLP4BIKz3ARbQNzoPDypCO0fAApT5yI9-maxQ1W2VPPRuMf9SQ3gnHCUAT9X1Hlp-Xr_KFusabByTAh6v-jCcd6MUSbYlwoMHA9QdNb4KsvAPeR7hnz6z9Hwbnzobzdwpkj20jyhhd_OhbiIy_Q9uLEfTPUADgjg51ouVn4jBYThuP_M7u" />
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h2 class="h3 fw-bold text-dark">
                                    <?= __('our_integrity_commitment', 'Our Integrity Commitment') ?>
                                </h2>
                                <p class="text-muted fs-6 mb-4">
                                    <?= __('our_integrity_commitment_desc', 'GBV System Ethos ensures that every partner in our directory adheres to the highest standards of confidentiality, trauma-informed care, and survivor-centered response. If you encounter any issues with a partner, please report it immediately via the Guardian portal.') ?>
                                </p>
                                <div class="d-flex flex-wrap gap-3">
                                    <div
                                        class="d-flex align-items-center gap-2 px-3 py-2 bg-white rounded-pill shadow-sm small fw-semibold text-secondary">
                                        <span class="material-symbols-outlined text-success fs-6">check_circle</span>
                                        <?= __('vetted_identity', 'Vetted Identity') ?>
                                    </div>
                                    <div
                                        class="d-flex align-items-center gap-2 px-3 py-2 bg-white rounded-pill shadow-sm small fw-semibold text-secondary">
                                        <span class="material-symbols-outlined text-success fs-6">check_circle</span>
                                        <?= __('privacy_compliant', 'Privacy Compliant') ?>
                                    </div>
                                    <div
                                        class="d-flex align-items-center gap-2 px-3 py-2 bg-white rounded-pill shadow-sm small fw-semibold text-secondary">
                                        <span class="material-symbols-outlined text-success fs-6">check_circle</span>
                                        <?= __('monitoring_24_7', '24/7 Monitoring') ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>
<script>
    // Filter functionality
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.dataset.filter;
            
            // Update active button state
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('active', 'bg-primary', 'text-white');
                b.classList.add('bg-white', 'text-secondary');
            });
            this.classList.add('active', 'bg-primary', 'text-white');
            this.classList.remove('bg-white', 'text-secondary');
            
            // Filter partner cards
            document.querySelectorAll('.partner-card').forEach(card => {
                if (filter === 'all' || card.dataset.filter === filter) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
    
    // Refer to organization function
    function referToOrganization(orgId, orgName) {
        if (!orgId) {
            alert('Organization not found. Please try again.');
            return;
        }
        
        // Populate the partner dropdown and show the refer modal
        const selectPartner = document.querySelector('select[name="receiving_org_id"]');
        if (selectPartner) {
            // Find and select the organization
            Array.from(selectPartner.options).forEach(option => {
                if (option.value === orgId) {
                    option.selected = true;
                }
            });
            
            // Show case selector for existing case referrals
            const caseSelector = document.getElementById('general_case_selector');
            if (caseSelector) {
                caseSelector.classList.remove('d-none');
            }
            document.getElementById('refer_case_id').value = '';
            
            // Show the modal
            var myModal = new bootstrap.Modal(document.getElementById('referCaseModal'));
            myModal.show();
        } else {
            // Fallback: redirect if modal not found
            window.location.href = '<?= ROOTCASEWORKERS ?>/incidentreports?refer_org=' + orgId;
        }
    }
</script>

<?php
// Include modals
include('../app/views/caseworkersviews/caseworkerpartials/modals.view.php');
?>

<?php

rendercaseworkerFooter();
?>
