
 <?= $this->extend('customer/layout/main') ?>
<?= $this->section('content') ?>

<h4>Ticket #<?= esc($ticket['id']) ?></h4>

<p><strong>Subject:</strong> <?= esc($ticket['subject']) ?></p>
<p><strong>Status:</strong> <?= esc($ticket['status']) ?></p>
<p><strong>Description:</strong> <?= esc($ticket['description']) ?></p>

<?php if (!empty($ticket['engineer_remarks'])): ?>
    <hr>
    <h6>Engineer Remarks</h6>
    <p><?= esc($ticket['engineer_remarks']) ?></p>
<?php endif; ?>

<?= $this->endSection() ?>
