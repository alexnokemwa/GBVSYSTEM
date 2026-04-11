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
            <h2 class="h6 fw-bold mb-0 text-primary d-none d-sm-block">Network of Support</h2>
            <h2 class="h6 fw-bold mb-0 text-primary d-sm-none">Support Network</h2>
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-4">
            <div class="search-bar d-none d-md-flex align-items-center">
                <span class="material-symbols-outlined text-muted fs-5">search</span>
                <input class="form-control form-control-sm" placeholder="Search partners..." type="text" />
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
                <h1 class="display-5 fw-bold text-dark mb-2">Network of Support</h1>
                <p class="text-muted fs-5" style="max-width: 650px;">Connect with trusted medical, legal, and counseling
                    partners across Kenya dedicated to survivor safety and recovery.</p>
            </div>

            <!-- Bento Layout: Filters + Proximity Map -->
            <div class="row g-4 mb-5">
                <!-- Filter Section -->
                <div class="col-lg-4">
                    <div class="card border-0 h-100 shadow-sm p-3 p-lg-4" style="border-radius: 1rem;">
                        <h3 class="h6 fw-bold text-secondary mb-3 d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-primary fs-5">filter_list</span>
                            Category Filters
                        </h3>
                        <div class="d-flex flex-column gap-2">
                            <button
                                class="filter-btn active w-100 text-start d-flex justify-content-between align-items-center px-3 py-2 rounded-3 border-0 bg-primary text-white fw-semibold">
                                All Resources <span class="material-symbols-outlined fs-6">chevron_right</span>
                            </button>
                            <button
                                class="filter-btn w-100 text-start d-flex justify-content-between align-items-center px-3 py-2 rounded-3 border-0 bg-white text-secondary hover-bg-light">
                                Medical <span class="material-symbols-outlined fs-6">medical_services</span>
                            </button>
                            <button
                                class="filter-btn w-100 text-start d-flex justify-content-between align-items-center px-3 py-2 rounded-3 border-0 bg-white text-secondary hover-bg-light">
                                Counseling <span class="material-symbols-outlined fs-6">psychology</span>
                            </button>
                            <button
                                class="filter-btn w-100 text-start d-flex justify-content-between align-items-center px-3 py-2 rounded-3 border-0 bg-white text-secondary hover-bg-light">
                                Legal Aid <span class="material-symbols-outlined fs-6">gavel</span>
                            </button>
                            <button
                                class="filter-btn w-100 text-start d-flex justify-content-between align-items-center px-3 py-2 rounded-3 border-0 bg-white text-secondary hover-bg-light">
                                Law Enforcement <span class="material-symbols-outlined fs-6">local_police</span>
                            </button>
                        </div>
                        <div class="mt-4 p-3 bg-light rounded-3 mt-auto">
                            <p class="small fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined text-success fs-6">verified_user</span>
                                Verified Partners
                            </p>
                            <p class="small text-muted mb-0">All partners listed have undergone strict vetting protocols
                                for trauma-informed care.</p>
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
                                        style="letter-spacing: 0.5px;">Proximity Mapping</p>
                                    <h5 class="fw-bold text-primary mb-1">Nearby Services</h5>
                                    <p class="small text-muted mb-0">3 Medical centers and 5 Legal clinics found within
                                        10km of your current focal point.</p>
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
                    <h2 class="h3 fw-bold text-dark">Available Partners</h2>
                    <p class="text-muted mb-0">Showing 24 verified organizations</p>
                </div>
                <div class="d-flex gap-2 mt-2 mt-sm-0">
                    <button
                        class="btn btn-light border-0 shadow-sm d-flex align-items-center gap-1 px-3 py-2 rounded-3">
                        <span class="material-symbols-outlined fs-6">sort</span>
                        <span class="small fw-semibold">Distance</span>
                    </button>
                    <button
                        class="btn btn-light border-0 shadow-sm d-flex align-items-center gap-1 px-3 py-2 rounded-3">
                        <span class="material-symbols-outlined fs-6">grid_view</span>
                        <span class="small fw-semibold">Layout</span>
                    </button>
                </div>
            </div>

            <!-- Partner Grid -->
            <div class="row g-4">
                <!-- Partner Card 1 - Medical -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4 partner-card" style="border-radius: 1rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                                <span class="material-symbols-outlined text-primary">medical_services</span>
                            </div>
                            <span
                                class="badge bg-success-subtle text-success rounded-pill fw-semibold px-3 py-1 small">Medical</span>
                        </div>
                        <h5 class="fw-bold mb-1">Nairobi Sanctuary Health</h5>
                        <p class="small text-muted mb-3 d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-6">location_on</span> Westlands, Nairobi
                        </p>
                        <div class="d-flex flex-column gap-2 mb-4">
                            <div class="d-flex align-items-center gap-2 small text-secondary">
                                <span class="material-symbols-outlined fs-6">call</span> +254 700 000 000
                            </div>
                            <div class="d-flex align-items-center gap-2 small text-secondary">
                                <span class="material-symbols-outlined fs-6">schedule</span> 24/7 Response
                            </div>
                        </div>
                        <button class="btn btn-primary w-100 rounded-pill fw-semibold py-2 mt-auto">Refer
                            Survivor</button>
                    </div>
                </div>

                <!-- Partner Card 2 - Legal Aid -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4 partner-card" style="border-radius: 1rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                                <span class="material-symbols-outlined text-primary">gavel</span>
                            </div>
                            <span class="badge bg-info-subtle text-info rounded-pill fw-semibold px-3 py-1 small">Legal
                                Aid</span>
                        </div>
                        <h5 class="fw-bold mb-1">FIDA Kenya</h5>
                        <p class="small text-muted mb-3 d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-6">location_on</span> Kilimani, Nairobi
                        </p>
                        <div class="d-flex flex-column gap-2 mb-4">
                            <div class="d-flex align-items-center gap-2 small text-secondary">
                                <span class="material-symbols-outlined fs-6">call</span> +254 722 000 000
                            </div>
                            <div class="d-flex align-items-center gap-2 small text-secondary">
                                <span class="material-symbols-outlined fs-6">alternate_email</span> legal@fidakenya.org
                            </div>
                        </div>
                        <button class="btn btn-primary w-100 rounded-pill fw-semibold py-2 mt-auto">Refer
                            Survivor</button>
                    </div>
                </div>

                <!-- Partner Card 3 - Counseling -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4 partner-card" style="border-radius: 1rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                                <span class="material-symbols-outlined text-primary">psychology</span>
                            </div>
                            <span
                                class="badge bg-warning-subtle text-warning rounded-pill fw-semibold px-3 py-1 small">Counseling</span>
                        </div>
                        <h5 class="fw-bold mb-1">Hope Healing Center</h5>
                        <p class="small text-muted mb-3 d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-6">location_on</span> Ngong Road, Nairobi
                        </p>
                        <div class="d-flex flex-column gap-2 mb-4">
                            <div class="d-flex align-items-center gap-2 small text-secondary">
                                <span class="material-symbols-outlined fs-6">call</span> +254 711 000 000
                            </div>
                            <div class="d-flex align-items-center gap-2 small text-secondary">
                                <span class="material-symbols-outlined fs-6">verified</span> Trauma-Informed Certified
                            </div>
                        </div>
                        <button class="btn btn-primary w-100 rounded-pill fw-semibold py-2 mt-auto">Refer
                            Survivor</button>
                    </div>
                </div>

                <!-- Partner Card 4 - Law Enforcement -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4 partner-card" style="border-radius: 1rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                                <span class="material-symbols-outlined text-primary">local_police</span>
                            </div>
                            <span
                                class="badge bg-secondary-subtle text-secondary rounded-pill fw-semibold px-3 py-1 small">Law
                                Enforcement</span>
                        </div>
                        <h5 class="fw-bold mb-1">Gender Desk Unit</h5>
                        <p class="small text-muted mb-3 d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-6">location_on</span> Central Police, Nairobi
                        </p>
                        <div class="d-flex flex-column gap-2 mb-4">
                            <div class="d-flex align-items-center gap-2 small text-secondary">
                                <span class="material-symbols-outlined fs-6">call</span> 999 / 112 / 911
                            </div>
                            <div class="d-flex align-items-center gap-2 small text-secondary">
                                <span class="material-symbols-outlined fs-6">verified</span> Direct Referral Link
                            </div>
                        </div>
                        <button class="btn btn-primary w-100 rounded-pill fw-semibold py-2 mt-auto">Refer
                            Survivor</button>
                    </div>
                </div>

                <!-- Partner Card 5 - Shelter -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 p-3 p-lg-4 partner-card" style="border-radius: 1rem;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                                <span class="material-symbols-outlined text-primary">night_shelter</span>
                            </div>
                            <span
                                class="badge bg-success-subtle text-success rounded-pill fw-semibold px-3 py-1 small">Shelter</span>
                        </div>
                        <h5 class="fw-bold mb-1">Safe Harbor Kenya</h5>
                        <p class="small text-muted mb-3 d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-6">location_on</span> Confidential Location
                        </p>
                        <div class="d-flex flex-column gap-2 mb-4">
                            <div class="d-flex align-items-center gap-2 small text-secondary">
                                <span class="material-symbols-outlined fs-6">call</span> +254 788 000 000
                            </div>
                            <div class="d-flex align-items-center gap-2 small text-secondary">
                                <span class="material-symbols-outlined fs-6">diversity_1</span> Women & Children Only
                            </div>
                        </div>
                        <button class="btn btn-primary w-100 rounded-pill fw-semibold py-2 mt-auto">Refer
                            Survivor</button>
                    </div>
                </div>

                <!-- Trust Call-to-Action Card -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 p-4 text-center text-white position-relative overflow-hidden trust-cta-bg"
                        style="border-radius: 1rem;">
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-white opacity-10"
                            style="background: radial-gradient(circle at center, white, transparent); transform: scale(1.5);">
                        </div>
                        <div class="position-relative z-1">
                            <span class="material-symbols-outlined fs-1 mb-3"
                                style="font-variation-settings: 'FILL' 1;">add_moderator</span>
                            <h5 class="fw-bold mb-2">Partner with Us</h5>
                            <p class="small text-white-50 mb-4">Join our network of verified responders and help us
                                build a safer digital sanctuary for all.</p>
                            <button class="btn btn-light text-primary fw-semibold rounded-pill px-4 py-2">Apply to
                                Network</button>
                        </div>
                    </div>
                </div>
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
                                <h2 class="h3 fw-bold text-dark mb-3">Our Integrity Commitment</h2>
                                <p class="text-muted fs-6 mb-4">The Sanctuary Ethos ensures that every partner in our
                                    directory adheres to the highest standards of confidentiality, trauma-informed care,
                                    and survivor-centered response. If you encounter any issues with a partner, please
                                    report it immediately via the Guardian portal.</p>
                                <div class="d-flex flex-wrap gap-3">
                                    <div
                                        class="d-flex align-items-center gap-2 px-3 py-2 bg-white rounded-pill shadow-sm small fw-semibold text-secondary">
                                        <span class="material-symbols-outlined text-success fs-6">check_circle</span>
                                        Vetted Identity
                                    </div>
                                    <div
                                        class="d-flex align-items-center gap-2 px-3 py-2 bg-white rounded-pill shadow-sm small fw-semibold text-secondary">
                                        <span class="material-symbols-outlined text-success fs-6">check_circle</span>
                                        Privacy Compliant
                                    </div>
                                    <div
                                        class="d-flex align-items-center gap-2 px-3 py-2 bg-white rounded-pill shadow-sm small fw-semibold text-secondary">
                                        <span class="material-symbols-outlined text-success fs-6">check_circle</span>
                                        24/7 Monitoring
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


<?php

rendercaseworkerFooter();
?>