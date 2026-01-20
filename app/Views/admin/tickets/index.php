<<<<<<< HEAD
<h2>Admin Tickets</h2>
=======
<h2>Tickets Overview</h2>

<form method="get">
    <select name="status">
        <option value="">All Status</option>
        <?php foreach (['Open','Assigned','In Progress','Closed'] as $s): ?>
            <option value="<?= $s ?>" <?= request()->getGet('status') === $s ? 'selected' : '' ?>>
                <?= $s ?>
            </option>
        <?php endforeach; ?>
    </select>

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
>>>>>>> 4685dbcfd13f20c33c3f021fb4471712f02212c2

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Customer</th>
<<<<<<< HEAD
        <th>Subject</th>
=======
        <th>Service</th>
        <th>Engineer</th>
>>>>>>> 4685dbcfd13f20c33c3f021fb4471712f02212c2
        <th>Status</th>
        <th>Action</th>
    </tr>

<<<<<<< HEAD
    <?php foreach ($tickets as $ticket): ?>
    <tr>
        <td><?= $ticket->id ?></td>
        <td><?= esc($ticket->customer_name) ?></td>
        <td><?= esc($ticket->description) ?></td>
        <td><?= esc($ticket->status) ?></td>
    <td>
        <a href="<?= site_url('admin/tickets/assign/' . $ticket->id) ?>">
            Assign Engineer
        </a>
    </td>
</tr>
<?php endforeach; ?>
=======
    <?php if (empty($tickets)): ?>
        <tr><td colspan="6">No tickets found</td></tr>
    <?php else: ?>
        <?php foreach ($tickets as $t): ?>
            <tr>
                <td><?= $t['id'] ?></td>
                <td><?= esc($t['customer_name']) ?></td>
                <td><?= esc($t['service_name']) ?></td>
                <td><?= esc($t['engineer_name'] ?? 'Not Assigned') ?></td>
                <td><?= esc($t['status']) ?></td>
                <td>
                    <a href="<?= base_url('admin/tickets/view/'.$t['id']) ?>">View</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

<?php if (session()->getFlashdata('success')): ?>
    <p style="color:green;">
        <?= session()->getFlashdata('success') ?>
    </p>
<?php endif; ?>
>>>>>>> 4685dbcfd13f20c33c3f021fb4471712f02212c2
