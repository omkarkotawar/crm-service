<?= $this->extend('engineer/layout/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/html') ?>
<head>
    <?php echo view("partials/title-meta", array("title" => "Dashboard")) ?>
    
    <?= $this->include('partials/head-css') ?>
  
   
</head>
<div class="container-fluid" style="margin-left: 250px; margin-top:100px;">
    <h1 class="page-title">Engineer Dashboard</h1>
    <p>Welcome Engineer</p>
    
</div>
<?= $this->endSection() ?>




