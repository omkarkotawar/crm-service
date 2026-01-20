<h2>Engineers List</h2>

<?php if (session()->getFlashdata('success')): ?>
    <p style="color:green;"><?= session()->getFlashdata('success') ?></p>
<?php endif; ?>


<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Skill</th>
    </tr>

    <?php if (!empty($engineers)): ?>
        <?php foreach ($engineers as $engineer): ?>
            <tr>
                <td><?= esc($engineer['id']) ?></td>
                <td><?= esc($engineer['name']) ?></td>
                <td><?= esc($engineer['email']) ?></td>
                <td><?= esc($engineer['phone']) ?></td>
                <td><?= esc($engineer['skill']) ?></td>
                
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="6">No engineers found</td></tr>
    <?php endif; ?>
</table>
