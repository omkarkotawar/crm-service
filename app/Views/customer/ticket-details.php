<!DOCTYPE html>
<html>
<head>
    <title>Ticket Details</title>
</head>
<body>

<h3>Ticket Details</h3>

<p><strong>Service:</strong> <?= esc($ticket['service'] ?? 'N/A') ?></p>
<p><strong>Description:</strong> <?= esc($ticket['description'] ?? '') ?></p>
<p><strong>Status:</strong> <?= esc($ticket['status']) ?></p>

<hr>

<?php if ($ticket['status'] === 'closed'): ?>
    <a href="<?= site_url('customer/payment/' . $ticket['id']) ?>">
        <button>Pay Now</button>
    </a>
<?php endif; ?>

<br><br>

<a href="<?= site_url('customer/my-tickets') ?>">← Back</a>

</body>
</html>
