<h2>Customer Raised Services</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Ticket ID</th>
        <th>Customer Name</th>
        <th>Service</th>
        <th>Description</th>
        <th>Status</th>
    </tr>

    <?php if (!empty($services)): ?>
        <?php foreach ($services as $s): ?>
            <tr>
                <td><?= esc($s['id']) ?></td>
                <td><?= esc($s['customer_name']) ?></td>
                <td><?= esc($s['service']) ?></td>
                <td><?= esc($s['description']) ?></td>
                <td><?= esc($s['status']) ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">No services raised yet</td>
        </tr>
    <?php endif; ?>
</table>

<br>
<a href="<?= base_url('admin/dashboard') ?>">← Back</a>
