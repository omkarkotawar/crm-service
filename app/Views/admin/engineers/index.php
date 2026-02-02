
<h2>Engineers Dashboard</h2>


<div style="
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-bottom:1px solid #000;
">
    <a href="<?= base_url('logout') ?>"
       style="padding:6px 12px; border:1px solid #000; text-decoration:none;">
        Logout
    </a>
</div>



<?php if (!empty($engineers)) : ?>
<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
    </tr>

    <?php foreach ($engineers as $engineer) : ?>
        <tr>
            <td><?= esc($engineer['id'] ?? $engineer->id) ?></td>
            <td><?= esc($engineer['name'] ?? $engineer->name) ?></td>
            <td><?= esc($engineer['email'] ?? $engineer->email) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>

<hr>

<h2>My Assigned Tickets</h2>

<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Service</th>
        <th>Status</th>
        <th>Assigned Engineer</th>
        <th>Action</th>
    </tr>

    <?php if (!empty($tickets)) : ?>
        <?php foreach ($tickets as $ticket) : ?>
            <tr>
                <td><?= esc($ticket['id']) ?></td>
                <td><?= esc($ticket['customer_name'] ?? 'N/A') ?></td>
                <td><?= esc($ticket['service']) ?></td>
                <td><?= esc($ticket['status']) ?></td>
                 <td><?= esc(session()->get('name') ?? 'Engineer') ?></td>
                <td>
                    <a href="<?= base_url('engineer/tickets/view/'.$ticket['id']) ?>">
                        View
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else : ?>
        <tr>
            <td colspan="6">No tickets assigned.</td>
        </tr>
    <?php endif; ?>
</table>
