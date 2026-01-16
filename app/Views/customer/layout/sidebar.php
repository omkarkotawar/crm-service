
<!-- Sidenav Menu Start -->
<div class="sidenav-menu">

    <!-- Brand Logo -->
    <a href="index" class="logo">
        <span class="logo-light">
            <span class="logo-lg"><img src="<?= base_url('images/logo.png') ?>" alt="logo"></span>
            <span class="logo-sm"><img src="<?= base_url('images/logo-sm.png') ?>" alt="logo"></span>
        </span>

        <span class="logo-dark">
            <span class="logo-lg"><img src="<?= base_url('images/logo-dark.png') ?> alt="dark logo"></span>
            <span class="logo-sm"><img src="<?= base_url('images/logo-sm.png') ?>images/logo-sm.png" alt="small logo"></span>
        </span>

    </a>

    <!-- Sidebar Hover Menu Toggle Button -->
    <button class="button-sm-hover">
        <i class="ri-circle-line align-middle"></i>
    </button>

    <!-- Sidebar Menu Toggle Button -->
    <button class="sidenav-toggle-button">
        <i class="ri-menu-5-line fs-20"></i>
    </button>

    <!-- Full Sidebar Menu Close Button -->
    <button class="button-close-fullsidebar">
        <i class="ti ti-x align-middle"></i>
    </button>

    <div data-simplebar>

        <!-- User -->
        <div class="sidenav-user">
            <div class="dropdown-center text-center">
                <a class="topbar-link dropdown-toggle text-reset drop-arrow-none px-2" data-bs-toggle="dropdown"
                    type="button" aria-haspopup="false" aria-expanded="false">
                    <img src="<?= base_url('images/users/avatar-1.jpg') ?>" width="46" class="rounded-circle" alt="user-image">
                    <span class="d-flex gap-1 sidenav-user-name my-2">
                        <span>
                            <span class="mb-0 fw-semibold lh-base fs-15">Nowak Helme</span>
                            <p class="my-0 fs-13 text-muted">Customer</p>
                        </span>

                        <i class="ri-arrow-down-s-line d-block sidenav-user-arrow align-middle"></i>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <!-- item-->
                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0">Welcome !</h6>
                    </div>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item">
                        <i class="ri-account-circle-line me-1 fs-16 align-middle"></i>
                        <span class="align-middle">My Account</span>
                    </a>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item">
                        <i class="ri-wallet-3-line me-1 fs-16 align-middle"></i>
                        <span class="align-middle">Wallet : <span class="fw-semibold">$89.25k</span></span>
                    </a>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item">
                        <i class="ri-settings-2-line me-1 fs-16 align-middle"></i>
                        <span class="align-middle">Settings</span>
                    </a>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item">
                        <i class="ri-question-line me-1 fs-16 align-middle"></i>
                        <span class="align-middle">Support</span>
                    </a>

                    <div class="dropdown-divider"></div>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item">
                        <i class="ri-lock-line me-1 fs-16 align-middle"></i>
                        <span class="align-middle">Lock Screen</span>
                    </a>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item active fw-semibold text-danger">
                        <i class="ri-logout-box-line me-1 fs-16 align-middle"></i>
                        <span class="align-middle">Sign Out</span>
                    </a>
                </div>
            </div>
        </div>

        <!--- Sidenav Menu -->
        <ul class="side-nav">
            <li class="side-nav-item">
                <a href="<?= base_url('customer/dashboard') ?>" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-dashboard"></i></span>
                    <span class="menu-text"> Dashboard </span>
                </a>
            </li>
           <li class="side-nav-item">
    <a data-bs-toggle="collapse" href="#sidebarTickets" aria-expanded="false"
       aria-controls="sidebarTickets" class="side-nav-link">
        <span class="menu-icon"><i class="ri-ticket-line"></i></span>
        <span class="menu-text"> My Tickets </span>
        <span class="menu-arrow"></span>
    </a>

    <div class="collapse" id="sidebarTickets">
        <ul class="sub-menu">
            <li class="side-nav-item">
                <a href="<?= base_url('customer/my-tickets') ?>" class="side-nav-link">
                    <span class="menu-text">All Tickets</span>
                </a>
            </li>

            <li class="side-nav-item">
                <a href="<?= base_url('customer/my-tickets/1') ?>" class="side-nav-link">
                    <span class="menu-text">View Details</span>
                </a>
            </li>
        </ul>
    </div>
</li>

<!-- My Invoices -->
<li class="side-nav-item">
    <a data-bs-toggle="collapse" href="#sidebarInvoices" aria-expanded="false"
       aria-controls="sidebarInvoices" class="side-nav-link">
        <span class="menu-icon"><i class="ti ti-invoice"></i></span>
        <span class="menu-text"> My Invoices </span>
        <span class="menu-arrow"></span>
    </a>

    <div class="collapse" id="sidebarInvoices">
        <ul class="sub-menu">
            <li class="side-nav-item">
                <a href="<?= base_url('customer/my-invoices') ?>" class="side-nav-link">
                    <span class="menu-text">Invoices</span>
                </a>
            </li>
        </ul>
    </div>
</li>

            </ul>

        <!-- Help Box -->
        <div class="help-box text-center">
            <h5 class="fw-semibold fs-16">Unlimited Access</h5>
            <p class="mb-3 text-muted">Upgrade to plan to get access to unlimited reports</p>
            <a href="javascript: void(0);" class="btn btn-danger btn-sm">Upgrade</a>
        </div>

        <div class="clearfix"></div>
    </div>
</div>
<!-- Sidenav Menu End -->