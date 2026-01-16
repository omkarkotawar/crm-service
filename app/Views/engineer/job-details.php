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
                    <h4>Job #<?= esc($ticket['id']) ?></h4>

<p><strong>Subject:</strong> <?= esc($ticket['subject']) ?></p>
<p><strong>Description:</strong> <?= esc($ticket['description']) ?></p>

<form method="post" action="<?= base_url('engineer/job-update') ?>">
    <?= csrf_field() ?>

    <input type="hidden" name="ticket_id" value="<?= $ticket['id'] ?>">

    <label>Status</label>
    <select name="status" class="form-control" required>
        <option <?= $ticket['status']=='Open'?'selected':'' ?>>Open</option>
        <option <?= $ticket['status']=='In Progress'?'selected':'' ?>>In Progress</option>
        <option <?= $ticket['status']=='Completed'?'selected':'' ?>>Completed</option>
    </select>

    <label class="mt-2">Work Remarks</label>
    <textarea name="remarks" class="form-control"><?= esc($ticket['engineer_remarks']) ?></textarea>

    <button class="btn btn-primary mt-3">Update Job</button>
</form>

<?= $this->endSection() ?>
                    </div>
                </div>
            </div>

        </div>

        <?= $this->include('partials/footer') ?>
    </div>

</div>

<?= $this->include('partials/customizer') ?>
<?= $this->include('partials/footer-scripts') ?>

</body>
</html>
