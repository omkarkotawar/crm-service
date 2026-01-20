<h2>Customers List</h2>

<?php if (session()->getFlashdata('success')): ?>
    <p style="color:green;">
        <?= session()->getFlashdata('success') ?>
    </p>
<?php endif; ?>


<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Actions</th>
    </tr>

    <?php if (!empty($customers)): ?>
        <?php foreach ($customers as $customer): ?>
            <tr>
    <td><?= esc($customer['id']) ?></td>
    <td><?= esc($customer['name']) ?></td>
    <td><?= esc($customer['email']) ?></td>
    <td><?= esc($customer['phone']) ?></td>
    <td>View Only</td>
</tr>

        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">No customers found</td>
        </tr>
    <?php endif; ?>
</table>
