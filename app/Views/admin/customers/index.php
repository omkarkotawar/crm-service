<h2>Customers List</h2>

<?php
// SAFE DEFAULTS
$customers = $customers ?? [];
$count     = $count ?? count($customers);
?>

<p><strong>Total Customers:</strong> <?= esc($count) ?></p>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
    </tr>

    <?php if (!empty($customers)): ?>
        <?php foreach ($customers as $c): ?>
            <tr>
                <td><?= esc($c['id']) ?></td>
                <td><?= esc($c['name'] ?? 'N/A') ?></td>
                <td><?= esc($c['email'] ?? 'N/A') ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="3">No customers found.</td>
        </tr>
    <?php endif; ?>
</table>

<br>
<a href="<?= base_url('admin/dashboard') ?>">← Back to Dashboard</a>
