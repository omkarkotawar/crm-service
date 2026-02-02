<h2>My Assigned Tickets</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Service</th>
        <th>Status</th>
        <th>Engineer</th>
        <th>Action</th>
    </tr>

    <?php if (!empty($tickets)): ?>
        <?php foreach ($tickets as $t): ?>
            <tr>
                <td><?= esc($t['id']) ?></td>

                <!-- CUSTOMER NAME (FIXED) -->
                <td><?= esc($t['customer_name'] ?? 'N/A') ?></td>

                <!-- SERVICE -->
                <td><?= esc($t['service'] ?? 'N/A') ?></td>

                <!-- STATUS -->
                <td><?= esc($t['status'] ?? 'N/A') ?></td>

                <!-- ENGINEER -->
                <td><?= esc($t['engineer_name'] ?? 'Not Assigned') ?></td>

                <td>
                    <a href="<?= site_url('engineer/tickets/view/' . $t['id']) ?>">
                        View
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6">No tickets assigned</td>
        </tr>
    <?php endif; ?>
</table>
