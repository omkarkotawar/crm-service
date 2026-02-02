<a href="<?= site_url('admin/tickets') ?>">← Back</a>

<h2>Ticket Details</h2>

<?php
// SAFETY DEFAULTS (DO NOT REMOVE)
$ticket    = $ticket ?? [];
$engineers = $engineers ?? [];
$payment   = $payment ?? null;
?>

<p><b>Service:</b> <?= esc($ticket['service'] ?? 'N/A') ?></p>
<p><b>Status:</b> <?= esc($ticket['status'] ?? 'N/A') ?></p>
<p><b>Customer:</b> <?= esc($ticket['customer_name'] ?? 'N/A') ?></p>
<p><b>Engineer:</b> <?= esc($ticket['engineer_name'] ?? 'Not Assigned') ?></p>

<hr>

<!-- ================= ADMIN : ASSIGN ENGINEER ================= -->
<?php if (session()->get('role') === 'admin'): ?>
<h3>Assign Engineer</h3>

<form method="post" action="<?= site_url('admin/tickets/assign/' . $ticket['id']) ?>">
    <?= csrf_field() ?>

    <select name="engineer_id" required>
        <option value="">-- Select Engineer --</option>

        <?php foreach ($engineers as $e): ?>
            <option value="<?= $e['id'] ?>"
                <?= ($ticket['engineer_id'] ?? '') == $e['id'] ? 'selected' : '' ?>>
                <?= esc($e['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>
    <button type="submit">Assign Engineer</button>
</form>
<hr>
<?php endif; ?>


<!-- ================= ENGINEER : UPDATE STATUS ================= -->
<?php if (
    session()->get('role') === 'engineer'
    && session()->get('user_id') == ($ticket['engineer_id'] ?? null)
): ?>

<h3>Update Ticket Status</h3>

<form method="post" action="<?= site_url('engineer/tickets/update-status/' . $ticket['id']) ?>">
    <?= csrf_field() ?>

    <select name="status" required>
        <option value="open" <?= $ticket['status']=='open' ? 'selected':'' ?>>Open</option>
        <option value="in_progress" <?= $ticket['status']=='in_progress' ? 'selected':'' ?>>In Progress</option>
        <option value="repair_completed" <?= $ticket['status']=='repair_completed' ? 'selected':'' ?>>Repair Completed</option>
        <option value="closed" <?= $ticket['status']=='closed' ? 'selected':'' ?>>Closed</option>
    </select>

    <br><br>
    <button type="submit">Update Status</button>
</form>
<hr>
<?php endif; ?>


<!-- ================= ADMIN : MARK PAYMENT PENDING ================= -->
<?php if (
    session()->get('role') === 'admin'
    && ($ticket['status'] ?? '') === 'repair_completed'
): ?>

<h3>Payment Action</h3>

<form method="post" action="<?= site_url('admin/tickets/payment-pending/' . $ticket['id']) ?>">
    <?= csrf_field() ?>
    <button type="submit">Mark Payment Pending</button>
</form>

<hr>
<?php endif; ?>


<!-- ================= ADMIN : PAYMENT DETAILS ================= -->
<?php if (session()->get('role') === 'admin' && !empty($payment)): ?>

<h3>Payment Details</h3>

<p>
    <b>Amount:</b>
    <?= esc($payment['amount']) ?>
</p>

<p>
    <b>Method:</b>
    <?= esc(strtoupper($payment['payment_method'])) ?>
</p>

<p>
    <b>Status:</b>
    <?= esc(strtoupper($payment['status'])) ?>
</p>

<?php if (!empty($payment['proof'])): ?>
    <p>
        <b>Proof:</b>
        <a href="<?= base_url('uploads/payments/' . $payment['proof']) ?>"
           target="_blank">
            View Proof
        </a>
    </p>
<?php endif; ?>

<?php if ($payment['status'] === 'pending'): ?>
    <a href="<?= site_url('admin/payment/verify/' . $payment['id']) ?>">✅ Verify</a>
    &nbsp; | &nbsp;
    <a href="<?= site_url('admin/payment/reject/' . $payment['id']) ?>">❌ Reject</a>
<?php endif; ?>

<hr>
<?php endif; ?>

