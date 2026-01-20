<h2>Engineer Tickets</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Description</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php foreach ($tickets as $ticket): ?>
        <tr>
            <td><?= $ticket['id'] ?></td>
            <td><?= esc($ticket['description']) ?></td>
            <td><?= esc($ticket['status']) ?></td>
            <td>
                <a href="<?= site_url('engineer/tickets/edit/' . $ticket['id']) ?>">
                    Update
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
