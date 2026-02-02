<h3>Make Payment</h3>

<?php if (session()->getFlashdata('error')): ?>
    <p style="color:red;">
        <?= session()->getFlashdata('error') ?>
    </p>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
    <p style="color:green;">
        <?= session()->getFlashdata('success') ?>
    </p>
<?php endif; ?>

<form method="post"
      action="<?= site_url('customer/payment/submit') ?>"
      enctype="multipart/form-data">

    <?= csrf_field() ?>

    <input type="hidden" name="ticket_id" value="<?= esc($ticket_id) ?>">

    <label>Amount</label><br>
    <input type="number" name="amount" required><br><br>

    <label>Payment Method</label><br>
    <select name="payment_method" required>
        <option value="">-- Select --</option>
        <option value="upi">UPI</option>
        <option value="cash">Cash</option>
        <option value="bank_transfer">Bank Transfer</option>
    </select><br><br>

    <label>Transaction Reference (optional)</label><br>
    <input type="text" name="transaction_ref"><br><br>

    <label>Upload Proof</label><br>
    <input type="file" name="proof" required><br><br>

    <button type="submit">Submit Payment</button>
</form>

<br>
<a href="<?= site_url('customer/my-tickets') ?>">← Back</a>
