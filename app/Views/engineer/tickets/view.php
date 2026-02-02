<a href="<?= site_url('engineer/tickets') ?>">← Back</a>

<h3>Ticket Details</h3>

<p><strong>Service:</strong> <?= esc($ticket['service'] ?? 'N/A') ?></p>
<p><strong>Status:</strong> <?= esc($ticket['status'] ?? 'N/A') ?></p>
<p><strong>Customer:</strong> <?= esc($ticket['customer_name'] ?? 'N/A') ?></p>
<p><strong>Engineer:</strong> <?= esc($ticket['engineer_name'] ?? 'Not Assigned') ?></p>

<hr>

<h4>Update Ticket Status</h4>

<form method="post" action="<?= site_url('engineer/tickets/update-status/' . $ticket['id']) ?>">
    <?= csrf_field() ?>

    <label>Status</label><br>
    <select name="status" required>
        <option value="open" <?= $ticket['status'] === 'open' ? 'selected' : '' ?>>Open</option>
        <option value="in_progress" <?= $ticket['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
        <option value="closed" <?= $ticket['status'] === 'closed' ? 'selected' : '' ?>>Completed</option>
    </select>

    <br><br>

    <label>Work Remarks</label><br>
    <textarea name="remarks" rows="4" cols="40"></textarea>

    <br><br>

    <button type="submit">Update Status</button>
</form>
