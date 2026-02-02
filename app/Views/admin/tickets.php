<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>

<!-- ✅ LOGOUT BUTTON -->
<div style="text-align: right; margin-bottom: 15px;">
    <a href="<?= base_url('logout') ?>" class="btn btn-danger">
        Logout
    </a>
</div>

<h2>Admin Tickets</h2>

<form method="get">
    <select name="status">
        <option value="">All Status</option>
    </select>

    <select name="engineer">
        <option value="">All Engineers</option>
    </select>

    <button type="submit">Filter</button>
</form>

<br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Description</th>
        <th>Status</th>
        <th>Engineer</th>
        <th>Action</th>
    </tr>

    <?php foreach ($tickets as $ticket): ?>
        <tr>
            <td><?= esc($ticket['id']) ?></td>
            <td><?= esc($ticket['customer']) ?></td>
            <td><?= esc($ticket['description']) ?></td>
            <td><?= esc($ticket['status']) ?></td>
            <td><?= esc($ticket['engineer'] ?? 'Not Assigned') ?></td>
            <td>
                <a href="<?= base_url('admin/assign-engineer/' . $ticket['id']) ?>">
                    Assign Engineer
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?= $this->endSection() ?>
