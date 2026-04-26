<!-- Desktop Sidebar (Hidden on Mobile) -->
<aside id="sidebar" class="d-flex flex-column d-none d-lg-flex">
    <div class="p-4">
        <h1 class="h5 fw-black text-primary mb-0">Admin Console</h1>
        <small class="text-uppercase text-muted fw-bold ls-wider" style="font-size: 10px; letter-spacing: 1px;">GBV
            System</small>
    </div>
    <nav class="flex-grow-1 mt-3">
        <a class="nav-link" href="<?= ROOTADMIN ?>/adminhome">
            <span class="material-symbols-outlined">dashboard</span>
            Dashboard
        </a>
        <a class="nav-link" href="<?= ROOTADMIN ?>/manageusers">
            <span class="material-symbols-outlined">group</span>
            User Management
        </a>
        <a class="nav-link" href="<?= ROOTADMIN ?>/manageorganization">
            <span class="material-symbols-outlined">corporate_fare</span>
            Organizations
        </a>
        <a class="nav-link" href="<?= ROOTADMIN ?>/managecaseworkers">
            <span class="material-symbols-outlined">support_agent</span>
            Case Workers
        </a>
        <a class="nav-link" href="<?= ROOTADMIN ?>/managecases">
            <span class="material-symbols-outlined">folder_shared</span>
            Case Management
        </a>
        <a class="nav-link" href="<?= ROOTADMIN ?>/systemauditrail">
            <span class="material-symbols-outlined">history</span>
            Audit Trail
        </a>
        <a class="nav-link" href="<?= ROOTADMIN ?>/analytics">
            <span class="material-symbols-outlined">insights</span>
            Analytics
        </a>
        <a class="nav-link" href="<?= ROOTADMIN ?>/reports">
            <span class="material-symbols-outlined">assessment</span>
            Reports
        </a>
        <a class="nav-link" href="<?= ROOTADMIN ?>/notifications">
            <span class="material-symbols-outlined">notifications</span>
            Notifications
        </a>
        <a class="nav-link" href="<?= ROOTADMIN ?>/managesignupcodes">
            <span class="material-symbols-outlined">admin_panel_settings</span>
            Signup Codes
        </a>
        <a class="nav-link" href="<?= ROOTADMIN ?>/settings">
            <span class="material-symbols-outlined">settings</span>
            Settings
        </a>
    </nav>
    <div class="p-4 mt-auto">
        <div class="d-flex align-items-center p-3 bg-white rounded-4 border border-light">
            <img alt="Avatar" class="rounded-circle me-3" height="40"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCwqoeAKgJilv5_9kEBdKv-oz939kYtCfBIzjIL75XmzUR67ERRVBdD4SPFwdZTfwpp86MBC1iLnm9n6GbuM8fOB3hBMhTNJK9e073xiAEICgqEaljRtUYifpE0iHIxENHAVk60DeaG8lCS-ALtdaNBnNgZukSBEWCIQNvkRkF5D6TIGhefttzOYc8MgykDB36u6eqNCFSbEgaVCSCwzUI_MyrbKEGw0k4S2BFgiCQbznp_izpMluKEB9e9MZ9nXiQoSVRDsww8oPOV"
                width="40" />
            <div>
                <div class="fw-bold small text-dark">Kenya GBV HQ</div>
                <div class="text-muted" style="font-size: 10px;">System Administrator</div>
            </div>
        </div>
    </div>
</aside>

<!-- Offcanvas Sidebar for Mobile -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileAdminSidebar"
    aria-labelledby="mobileAdminSidebarLabel">
    <div class="offcanvas-header border-bottom">
        <div>
            <h5 class="offcanvas-title fw-black text-primary" id="mobileAdminSidebarLabel">Admin Console</h5>
            <small class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 1px;">GBV
                System</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <nav class="mt-2">
            <a class="nav-link" href="<?= ROOTADMIN ?>/adminhome">
                <span class="material-symbols-outlined">dashboard</span>
                Dashboard
            </a>
            <a class="nav-link" href="<?= ROOTADMIN ?>/manageusers">
                <span class="material-symbols-outlined">group</span>
                User Management
            </a>
            <a class="nav-link" href="<?= ROOTADMIN ?>/manageorganization">
                <span class="material-symbols-outlined">corporate_fare</span>
                Organizations
            </a>
            <a class="nav-link" href="<?= ROOTADMIN ?>/managecaseworkers">
                <span class="material-symbols-outlined">support_agent</span>
                Case Workers
            </a>
            <a class="nav-link" href="<?= ROOTADMIN ?>/managecases">
                <span class="material-symbols-outlined">folder_shared</span>
                Case Management
            </a>
            <a class="nav-link" href="<?= ROOTADMIN ?>/systemauditrail">
                <span class="material-symbols-outlined">history</span>
                Audit Trail
            </a>
            <a class="nav-link" href="<?= ROOTADMIN ?>/analytics">
                <span class="material-symbols-outlined">insights</span>
                Analytics
            </a>
            <a class="nav-link" href="<?= ROOTADMIN ?>/reports">
                <span class="material-symbols-outlined">assessment</span>
                Reports
            </a>
            <a class="nav-link" href="<?= ROOTADMIN ?>/notifications">
                <span class="material-symbols-outlined">notifications</span>
                Notifications
            </a>
            <a class="nav-link" href="<?= ROOTADMIN ?>/managesignupcodes">
                <span class="material-symbols-outlined">admin_panel_settings</span>
                Signup Codes
            </a>
            <a class="nav-link" href="<?= ROOTADMIN ?>/settings">
                <span class="material-symbols-outlined">settings</span>
                Settings
            </a>
        </nav>
        <div class="p-4 border-top mt-3">
            <div class="d-flex align-items-center p-3 bg-light rounded-4">
                <img alt="Avatar" class="rounded-circle me-3" height="40"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCwqoeAKgJilv5_9kEBdKv-oz939kYtCfBIzjIL75XmzUR67ERRVBdD4SPFwdZTfwpp86MBC1iLnm9n6GbuM8fOB3hBMhTNJK9e073xiAEICgqEaljRtUYifpE0iHIxENHAVk60DeaG8lCS-ALtdaNBnNgZukSBEWCIQNvkRkF5D6TIGhefttzOYc8MgykDB36u6eqNCFSbEgaVCSCwzUI_MyrbKEGw0k4S2BFgiCQbznp_izpMluKEB9e9MZ9nXiQoSVRDsww8oPOV"
                    width="40" />
                <div>
                    <div class="fw-bold small text-dark">Kenya GBV HQ</div>
                    <div class="text-muted" style="font-size: 10px;">System Administrator</div>
                </div>
            </div>
        </div>
    </div>
</div>