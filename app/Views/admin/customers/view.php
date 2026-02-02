<h2>Customer Details</h2>

<?php
// SAFETY DEFAULTS
$customer = $customer ?? [];
$tickets  = $tickets ?? [];
?>

<p><strong>Name:</strong> <?= esc($customer['name'] ?? 'N/A') ?></p>
<p><strong>Email:</strong> <?= esc($customer['email'] ?? 'N/A') ?></p>

<hr>

<h3>Customer Tickets</h3>

<?php if (empty($tickets)): ?>
    <p>No tickets raised by this customer.</p>
<?php else: ?>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Service</th>
        <th>Status</th>
        <th>Engineer</th>
        <th>Payment</th>
        <th>Action</th>
    </tr>

    <?php foreach ($tickets as $t): ?>
        <tr>
            <td><?= esc($t['id']) ?></td>

            <td><?= esc($t['service'] ?? 'N/A') ?></td>

            <td><?= esc($t['status'] ?? 'N/A') ?></td>

            <td>
                <?= esc($t['engineer_name'] ?? 'Not Assigned') ?>
            </td>

            <!-- PAYMENT STATUS (SAFE) -->
            <td>
                <?php if (!empty($t['payment_status'])): ?>
                    <?= esc(strtoupper($t['payment_status'])) ?>
                <?php else: ?>
                    N/A
                <?php endif; ?>
            </td>

            <td>
                <a href="<?= site_url('admin/tickets/view/' . $t['id']) ?>">
                    View
                </a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<?php endif; ?>

<hr>

<a href="<?= site_url('admin/customers') ?>">&larr; Back to Customers</a>

