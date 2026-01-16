<?= $this->include('partials/html') ?>
<?= $this->extend('engineer/layout/main') ?>

<head>
    <?= view("partials/title-meta", ["title" => "Assign Job"]) ?>

    <!-- Datatables css -->
    <link href="/vendor/datatables/dataTables.bootstrap5.min.css" rel="stylesheet" />
    <link href="/vendor/datatables/responsive.bootstrap5.min.css" rel="stylesheet" />

    <?= $this->include('partials/head-css') ?>
</head>

<body>
<div class="wrapper">

    <div class="page-content">
        <div class="page-container">

            <!-- Page Header -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="header-title mb-0">Assign Jobs</h4>
                            <button class="btn btn-primary btn-sm">
                                <i class="ri-add-line"></i> New Job
                            </button>
                        </div>

                        <div class="card-body">

                            <!-- Stats -->
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <div class="card text-bg-primary">
                                        <div class="card-body">
                                            <h3 class="fw-bold">124</h3>
                                            <p class="mb-0">Total Jobs</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="card text-bg-warning">
                                        <div class="card-body">
                                            <h3 class="fw-bold">42</h3>
                                            <p class="mb-0">Pending</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="card text-bg-success">
                                        <div class="card-body">
                                            <h3 class="fw-bold">65</h3>
                                            <p class="mb-0">Completed</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="card text-bg-danger">
                                        <div class="card-body">
                                            <h3 class="fw-bold">17</h3>
                                            <p class="mb-0">Overdue</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Jobs Table -->
                            <table id="assign-job-table"
                                   class="table table-hover table-centered dt-responsive nowrap w-100">
                                <thead class="bg-light">
                                <tr>
                                    <th>Job ID</th>
                                    <th>Job Title</th>
                                    <th>Assigned To</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Start Date</th>
                                    <th>Due Date</th>
                                    <th>Action</th>
                                </tr>
                                </thead>

                                <tbody>
                                <tr>
                                    <td>#JB-101</td>
                                    <td>Website UI Fix</td>
                                    <td>Rahul Sharma</td>
                                    <td><span class="badge bg-danger">High</span></td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                    <td>01 Jan 2025</td>
                                    <td>05 Jan 2025</td>
                                    <td>
                                        <div class="dropdown">
                                            <a href="#" data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item">View</a>
                                                <a class="dropdown-item">Edit</a>
                                                <a class="dropdown-item text-danger">Cancel</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>#JB-102</td>
                                    <td>API Integration</td>
                                    <td>Anita Verma</td>
                                    <td><span class="badge bg-primary">Medium</span></td>
                                    <td><span class="badge bg-success">Completed</span></td>
                                    <td>28 Dec 2024</td>
                                    <td>02 Jan 2025</td>
                                    <td>
                                        <div class="dropdown">
                                            <a href="#" data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item">View</a>
                                                <a class="dropdown-item">Edit</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>

        </div>

        <?= $this->include('partials/footer') ?>
    </div>

</div>

<?= $this->include('partials/customizer') ?>
<?= $this->include('partials/footer-scripts') ?>

<!-- Datatables JS -->
<script src="/vendor/datatables/dataTables.min.js"></script>
<script src="/vendor/datatables/dataTables.bootstrap5.min.js"></script>
<script src="/vendor/datatables/dataTables.responsive.min.js"></script>
<script src="/vendor/datatables/responsive.bootstrap5.min.js"></script>

<script>
    $('#assign-job-table').DataTable({
        responsive: true,
        language: {
            paginate: {
                previous: "<i class='ri-arrow-left-s-line'></i>",
                next: "<i class='ri-arrow-right-s-line'></i>"
            }
        }
    });
</script>

</body>
</html>
