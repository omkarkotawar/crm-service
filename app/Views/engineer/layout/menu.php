<!-- Menu -->
<?= $this->include('layout/sidebar') ?>
<?php if($title):?>
    <?php echo view("layout/topbar", array("title" => $title)) ?>
<?php else: ?>
    <?= $this->include('layout/topbar') ?>
<?php endif; ?>

<!-- @@include('./horizontal-nav.html') -->