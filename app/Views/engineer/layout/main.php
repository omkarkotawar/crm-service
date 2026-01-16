<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Engineer Panel</title>

    <!-- Adminto CSS -->
    <link href="<?= base_url('css/vendor.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('css/app.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('css/icons.min.css') ?>" rel="stylesheet">
</head>

<body>

<div class="wrapper">

    <?= $this->include('engineer/layout/topbar') ?>
    <?= $this->include('engineer/layout/sidebar') ?>

    <!-- CONTENT -->
    <div class="content-page">
        <div class="content container-fluid">
            <?= $this->renderSection('content') ?>
        </div>
    </div>

</div>

<!-- Adminto JS -->
<script src="<?= base_url('js/vendor.min.js') ?>"></script>
<script src="<?= base_url('js/app.min.js') ?>"></script>

</body>
</html>
