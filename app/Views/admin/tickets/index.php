<h2>Admin Tickets</h2>

<form method="get">
    <!-- Status Filter -->
    <select name="status">
        <option value="">All Status</option>
        <?php foreach (['Open','Assigned','In Progress','Closed'] as $s): ?>
            <option value="<?= $s ?>" <?= request()->getGet('status') === $s ? 'selected' : '' ?>>
                <?= $s ?>
            </option>
        <?php endforeach; ?>
    </select>

    <!-- Engineer Filter -->
    <select name="engineer_id">
        <option value="">All Engineers</option>
        <?php foreach ($engineers as $eng): ?>
            <option value="<?= $eng['id'] ?>"
                <?= request()->getGet('engineer_id') == $eng['id'] ? 'selected' : '' ?>>
                <?= esc($eng['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Filter</button>
</form>

<br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Description</th>
        <th>Status</th>
        <th>Engineer</th>
        <th>Action</th>
    </tr>

    <?php if (empty($tickets)): ?>
        <tr>
            <td colspan="6">No tickets found</td>
        </tr>
    <?php else: ?>
        <?php foreach ($tickets as $ticket): ?>
            <tr>
                <td><?= $ticket['id'] ?></td>
                <td><?= esc($ticket['customer_name']) ?></td>
                <td><?= esc($ticket['description']) ?></td>
                <td><?= esc($ticket['status']) ?></td>
                <td><?= esc($ticket['engineer_name'] ?? 'Not Assigned') ?></td>
                <td>
                    <a href="<?= site_url('admin/tickets/assign/'.$ticket['id']) ?>">
                        Assign Engineer
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>
