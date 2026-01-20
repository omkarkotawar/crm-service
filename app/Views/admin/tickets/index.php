<h2>Admin Tickets</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Subject</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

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
