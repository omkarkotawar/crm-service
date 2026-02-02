<h2>Tickets Overview</h2>

<!-- LOGOUT -->
<div style="margin-bottom:15px;">
    <a href="<?= base_url('logout') ?>"
       onclick="return confirm('Are you sure you want to logout?');">
        <button type="button">Logout</button>
    </a>
</div>

<?php
// SAFETY DEFAULTS
$tickets      = $tickets ?? [];
$engineers    = $engineers ?? [];
$status       = $status ?? 'all';
$engineer_id  = $engineer_id ?? 'all';
?>

<!-- FILTER FORM -->
<form method="get" action="<?= site_url('admin/tickets') ?>" style="margin-bottom:15px;">

    <!-- STATUS FILTER -->
    <select name="status">
        <option value="all" <?= ($status === 'all') ? 'selected' : '' ?>>All Status</option>
        <?php
        $statuses = [
            'open',
            'in_progress',
            'repair_completed',
            'payment_pending',
            'payment_submitted',
            'closed'
        ];
        foreach ($statuses as $s):
        ?>
            <option value="<?= $s ?>" <?= ($status === $s) ? 'selected' : '' ?>>
                <?= ucwords(str_replace('_', ' ', $s)) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <!-- ENGINEER FILTER -->
    <select name="engineer_id">
        <option value="all" <?= ($engineer_id === 'all') ? 'selected' : '' ?>>
            All Engineers
        </option>
        <?php foreach ($engineers as $e): ?>
            <option value="<?= $e['id'] ?>"
                <?= ($engineer_id == $e['id']) ? 'selected' : '' ?>>
                <?= esc($e['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Filter</button>
</form>

<!-- TICKETS TABLE -->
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
            <td><?= esc($t['customer_name'] ?? 'N/A') ?></td>
            <td><?= esc($t['service'] ?? 'N/A') ?></td>

            <!-- STATUS COLUMN -->
            <td>
                <?php
                if ($t['status'] === 'closed'):
                    echo '<strong style="color:green;">PAID & CLOSED</strong>';
                elseif ($t['status'] === 'payment_submitted'):
                    echo '<span style="color:orange;">Payment Submitted</span>';
                elseif ($t['status'] === 'payment_pending'):
                    echo '<span style="color:red;">Payment Pending</span>';
                else:
                    echo esc(ucwords(str_replace('_', ' ', $t['status'])));
                endif;
                ?>
            </td>

            <td><?= esc($t['engineer_name'] ?? 'Not Assigned') ?></td>

            <!-- ACTION -->
            <td>
                <a href="<?= site_url('admin/tickets/view/' . $t['id']) ?>">
                    View
                </a>

                <?php if (in_array($t['status'], ['payment_pending', 'payment_submitted'])): ?>
                    |
                    <a href="<?= site_url('admin/tickets/view/' . $t['id']) ?>"
                       style="color:green;font-weight:bold;">
                        Payment
                    </a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="6">No tickets found.</td>
    </tr>
<?php endif; ?>
</table>
