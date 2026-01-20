<h2>Services List</h2>

<?php if (session()->getFlashdata('success')): ?>
    <p style="color:green;"><?= session()->getFlashdata('success') ?></p>
<?php endif; ?>


<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Service Name</th>
        <th>Description</th>
    </tr>

    <?php if (!empty($services)): ?>
        <?php foreach ($services as $service): ?>
            <tr>
                <td><?= esc($service['id']) ?></td>
                <td><?= esc($service['service_name']) ?></td>
                <td><?= esc($service['description']) ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="4">No services found</td></tr>
    <?php endif; ?>
</table>
