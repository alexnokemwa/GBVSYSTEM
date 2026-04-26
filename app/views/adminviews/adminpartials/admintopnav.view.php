<?php
use app\models\Session;
$session = new Session();
?>
<header class="top-navbar d-flex align-items-center justify-content-between sticky-top">
    <div class="d-flex align-items-center gap-4">
        <button class="btn d-lg-none p-0 border-0 me-2" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#mobileAdminSidebar" aria-controls="mobileAdminSidebar">
            <span class="material-symbols-outlined fs-2">menu</span>
        </button>
        <h2 class="h6 fw-bold text-primary mb-0">GBV System Admin</h2>
        <div class="position-relative d-none d-md-block">
            <span class="material-symbols-outlined search-icon">search</span>
            <input class="search-input" placeholder="Search records..." type="text" />
        </div>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <!-- Language Switcher -->
        <div class="d-none d-md-flex align-items-center gap-3">
            <div class="dropdown">
                <button class="btn btn-outline-primary dropdown-toggle border-0" type="button"
                    data-bs-toggle="dropdown">
                    <span class="material-symbols-outlined align-middle">language</span>
                    <?= strtoupper($session->get('LANGUAGE', 'en')) ?>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="<?= ROOT ?>/language/set/en">English</a></li>
                    <li><a class="dropdown-item" href="<?= ROOT ?>/language/set/sw">Swahili</a></li>
                </ul>
            </div>
        </div>
        <button class="btn btn-link text-muted p-2"><span
                class="material-symbols-outlined">notifications</span></button>
        <button class="btn btn-link text-muted p-2"><span class="material-symbols-outlined">help</span></button>
        <button class="btn btn-link text-muted p-2"><span
                class="material-symbols-outlined">account_circle</span></button>
        <a href="<?= ROOTADMIN ?>/adminlogout" class="btn btn-link text-muted p-2" title="Logout">
            <span class="material-symbols-outlined">logout</span>
        </a>
    </div>
</header>