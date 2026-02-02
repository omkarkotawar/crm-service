<a href="<?= base_url('engineer/dashboard') ?>">← Back</a>

<h3>Ticket Details</h3>

<p><b>Service:</b> <?= esc($ticket['service'] ?? 'N/A') ?></p>
<p><b>Status:</b> <?= esc($ticket['status'] ?? 'N/A') ?></p>
<p><b>Customer Name:</b> <?= esc($ticket['customer_name'] ?? 'N/A') ?></p>
<p><b>Customer Phone:</b> <?= esc($ticket['customer_phone'] ?? 'N/A') ?></p>
<p><b>Customer Address:</b> <?= esc($ticket['customer_address'] ?? 'N/A') ?></p>
<p><b>Engineer:</b> <?= esc($ticket['engineer_name'] ?? 'Not Assigned') ?></p>

<hr>

<h4>Ticket Progress</h4>

<?php if (($ticket['status'] ?? '') === 'open'): ?>
    🟢 Ticket Created → Open
<?php elseif (($ticket['status'] ?? '') === 'in_progress'): ?>
    🟢 Ticket Created → 🟡 In Progress
<?php elseif (($ticket['status'] ?? '') === 'closed'): ?>
    🟢 Ticket Created → 🟡 In Progress → ✅ Closed
<?php else: ?>
    🟢 Ticket Created
<?php endif; ?>

<hr>

<?php if (
    session()->get('role') === 'engineer' &&
    session()->get('user_id') == ($ticket['engineer_id'] ?? null)
): ?>
<h4>Update Ticket Status</h4>

<form method="post" action="<?= base_url('engineer/tickets/update-status/' . $ticket['id']) ?>">
    <?= csrf_field() ?>

    <select name="status" required>
        <option value="open" <?= ($ticket['status'] === 'open') ? 'selected' : '' ?>>Open</option>
        <option value="in_progress" <?= ($ticket['status'] === 'in_progress') ? 'selected' : '' ?>>In Progress</option>
        <option value="closed" <?= ($ticket['status'] === 'closed') ? 'selected' : '' ?>>Closed</option>
    </select>

    <br><br>
    <button type="submit">Update Status</button>
</form>
<?php endif; ?>
