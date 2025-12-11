<header class="navbar-custom d-flex justify-content-between align-items-center sticky-top">
    <div class="d-flex align-items-center">
        <button class="btn border-0 d-lg-none me-2" id="sidebarToggle">
            <i class="bi bi-list fs-2 text-dark"></i>
        </button>
        <h4 class="mb-0 fw-bold text-dark d-none d-sm-block">Dashboard</h4>
    </div>

    <div class="d-flex align-items-center gap-4">
        <div class="position-relative cursor-pointer">
            <i class="bi bi-bell fs-4 text-secondary"></i>
            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
        </div>

        <div class="dropdown">
            <a href="#" class="d-flex align-items-center gap-3 text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown">
                <div class="text-end d-none d-md-block line-height-sm">
                    <div class="fw-bold text-dark">Alexander Pierce</div>
                    <div class="text-muted small">Super Admin</div>
                </div>
                <img src="https://ui-avatars.com/api/?name=Alexander&background=3b82f6&color=fff&size=128" class="rounded-circle shadow-sm border border-2 border-white" width="45" height="45">
            </a>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom shadow-lg">
                <li><h6 class="dropdown-header text-uppercase small text-muted">Akun Saya</h6></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2 text-primary"></i> Profile</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2 text-primary"></i> Settings</a></li>
                <li><hr class="dropdown-divider my-2"></li>
                <li><a class="dropdown-item text-danger" href="/aksi/logout"><i class="bi bi-box-arrow-right me-2"></i> Sign Out</a></li>
            </ul>
        </div>
    </div>
</header>