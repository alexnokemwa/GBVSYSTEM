<?php

use app\models\Session;

$session = new Session();
?>
<nav class="navbar navbar-expand-lg fixed-top shadow-sm">
    <div class="container">
        <a class="navbar-brand brand-logo" href="#"><?= __('brand_name', 'GBV SYSTEM') ?></a>
        <button class="navbar-toggler" data-bs-target="#navbarNav" data-bs-toggle="collapse" type="button">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">

            <div class="align-items-end d-flex ms-auto gap-3">
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle border-0" type="button"
                        data-bs-toggle="dropdown">
                        <span class="material-symbols-outlined align-middle">language</span>
                        <?= strtoupper($session->get('LANGUAGE', 'en')) ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= ROOTCASEWORKERS ?>/language/set/en">English</a></li>
                        <li><a class="dropdown-item" href="<?= ROOTCASEWORKERS ?>/language/set/sw">Swahili</a></li>
                    </ul>
                </div>
                <a class="nav-link text-primary fw-bold" href="<?= ROOTCASEWORKERS ?>/caseworkersignin">Staff Login</a>
            </div>
        </div>
    </div>
</nav>