<h3>Ticket Details</h3>

<p><b>Status:</b> <?= esc($ticket['status']) ?></p>

<p><b>Customer:</b>
    <?= $customer ? esc($customer['name']) : 'N/A' ?>
</p>

<p><b>Service:</b>
    <?= $service ? esc($service['service_name']) : 'N/A' ?>
</p>

<p><b>Assigned Engineer:</b>
    <?= $engineer ? esc($engineer['name']) : 'Not Assigned' ?>
</p>

<hr>

<form method="post" action="<?= base_url('admin/tickets/assign/' . $ticket['id']) ?>">

    <label>Assign Engineer</label>
    <select name="engineer_id">
        <option value="">-- Select Engineer --</option>

        <?php foreach ($engineers as $eng): ?>
            <option value="<?= $eng['id'] ?>"
                <?= ($ticket['engineer_id'] == $eng['id']) ? 'selected' : '' ?>>
                <?= esc($eng['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label>Status</label>
    <select name="status">
        <option value="Open" <?= $ticket['status'] == 'Open' ? 'selected' : '' ?>>Open</option>
        <option value="Assigned" <?= $ticket['status'] == 'Assigned' ? 'selected' : '' ?>>Assigned</option>
        <option value="In Progress" <?= $ticket['status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
        <option value="Closed" <?= $ticket['status'] == 'Closed' ? 'selected' : '' ?>>Closed</option>
    </select>

    <br><br>
    <button type="submit">Update Ticket</button>
</form>
