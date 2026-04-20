<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        <?= __('page_not_found', '404 - Page Not Found') ?> |
        <?= __('the_sanctuary', 'The Sanctuary') ?>
    </title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #e3f2fd;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-card {
            border: none;
            border-radius: 2rem;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.075);
            max-width: 600px;
            width: 100%;
        }

        .display-1-friendly {
            font-size: 6rem;
            font-weight: 800;
            color: rgba(0, 95, 172, 0.1);
            letter-spacing: -4px;
            line-height: 1;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .btn-xl {
            padding: 1rem 2rem;
            font-weight: 600;
            border-radius: 5rem;
        }

        .footer-badge {
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }
    </style>
</head>

<body class="p-3">
    <main class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="card error-card text-center p-4 p-md-5 mx-auto">
                    <div class="card-body">
                        <div class="display-1-friendly mb-2">404</div>
                        <h1 class="h2 fw-bold text-dark mb-4">
                            <?= __('page_not_found_title', 'Oops! Page Not Found') ?>
                        </h1>
                        <p class="text-muted fs-5 mb-5">
                            <?= __('page_not_found_desc', 'The page you are looking for might have been moved or deleted. Don\'t worry, we are still here to support you.') ?>
                        </p>
                        <!-- Primary Actions -->
                        <div class="d-grid d-sm-flex gap-3 justify-content-sm-center mb-5">
                            <a class="btn btn-success btn-xl d-flex align-items-center justify-content-center"
                                href="<?= ROOT ?>">
                                <span class="material-symbols-outlined me-2">home</span>
                                <?= __('go_back_home', 'Go Back to Homepage') ?>
                            </a>
                            <a class="btn btn-primary btn-xl d-flex align-items-center justify-content-center"
                                href="<?= ROOT ?>/reportcase">
                                <span class="material-symbols-outlined me-2">security</span>
                                <?= __('report_now_anon', 'Report Now (Anonymous)') ?>
                            </a>
                        </div>
                        <!-- Secondary Links -->
                        <hr class="my-4 opacity-10" />
                        <div class="row g-3">
                            <div class="col-12 col-sm-4">
                                <a class="text-decoration-none text-primary fw-medium d-flex align-items-center justify-content-center"
                                    href="<?= ROOT ?>/trackcase">
                                    <span class="material-symbols-outlined fs-5 me-2">analytics</span>
                                    <?= __('track_your_case', 'Track Your Case') ?>
                                </a>
                            </div>
                            <div class="col-12 col-sm-4">
                                <a class="text-decoration-none text-primary fw-medium d-flex align-items-center justify-content-center"
                                    href="<?= ROOT ?>/reportcase">
                                    <span class="material-symbols-outlined fs-5 me-2">add_moderator</span>
                                    <?= __('make_new_report', 'Make a New Report') ?>
                                </a>
                            </div>
                            <div class="col-12 col-sm-4">
                                <a class="text-decoration-none text-primary fw-medium d-flex align-items-center justify-content-center"
                                    href="<?= ROOT ?>/contactus">
                                    <span class="material-symbols-outlined fs-5 me-2">contact_support</span>
                                    <?= __('contact_support', 'Contact Support') ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Footer Trust Badge -->
                <footer class="mt-5 text-center text-secondary">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <span class="material-symbols-outlined text-success me-2"
                            style="font-variation-settings: 'FILL' 1;">verified_user</span>
                        <span class="footer-badge fw-bold">
                            <?= __('the_gbv_system', 'GBV Support Kenya') ?> -
                            <?= __('the_sanctuary', 'The Sanctuary') ?>
                        </span>
                    </div>
                    <p class="small opacity-75 mb-0">
                        <?= __('safety_priority', 'Your safety is our priority.') ?>
                        <?= __('encrypted_private_note', 'All communications are encrypted and private.') ?>
                    </p>
                </footer>
            </div>
        </div>
    </main>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>