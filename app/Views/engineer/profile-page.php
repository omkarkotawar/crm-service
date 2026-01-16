<?= $this->include('partials/html') ?>
<?= $this->extend('engineer/layout/main') ?>

<head>
    <?= view('partials/title-meta', ['title' => 'Job Details']) ?>
    <?= $this->include('partials/head-css') ?>
</head>
<body>
<div class="wrapper">

    <!-- ============================= -->
    <!-- Page Content -->
    <!-- ============================= -->
    <div class="page-content">
        <div class="page-container">
    <!-- Page Title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">My Profile</h4>
            </div>
        </div>
    </div>

    <div class="row">

        <!-- Profile Card -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center">

                    <img src="<?= base_url('images/users/avatar-1.jpg') ?>"
                         class="rounded-circle avatar-lg img-thumbnail"
                         alt="profile-image">

                    <h4 class="mt-3 mb-1"><?= esc($engineer['name']) ?></h4>
                    <p class="text-muted"><?= esc($engineer['role']) ?></p>

                    <span class="badge bg-success"><?= esc($engineer['status']) ?></span>

                </div>
            </div>
        </div>

        <!-- Details Card -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">

                    <h5 class="mb-3">Profile Details</h5>

                    <div class="row mb-2">
                        <div class="col-md-4 fw-bold">Full Name</div>
                        <div class="col-md-8"><?= esc($engineer['name']) ?></div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-4 fw-bold">Email</div>
                        <div class="col-md-8"><?= esc($engineer['email']) ?></div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-4 fw-bold">Phone</div>
                        <div class="col-md-8"><?= esc($engineer['phone']) ?></div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-4 fw-bold">Role</div>
                        <div class="col-md-8"><?= esc($engineer['role']) ?></div>
                    </div>

                    <div class="mt-4">
                        <button class="btn btn-primary">
                            Edit Profile
                        </button>
                        <button class="btn btn-outline-secondary ms-2">
                            Change Password
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>

<?= $this->include('partials/customizer') ?>
<?= $this->include('partials/footer-scripts') ?>

</body>
</html>
