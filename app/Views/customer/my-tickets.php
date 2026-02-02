<!DOCTYPE html>
<html>
<head>
    <title>My Tickets</title>
</head>
<body>

<h2>Customer Dashboard</h2>

<p>
    Logged in as:
    <strong><?= esc(session()->get('email')) ?></strong><br>
    Role:
    <strong><?= esc(session()->get('role')) ?></strong>
</p>

<!-- LOGOUT -->
<form action="<?= base_url('logout') ?>" method="get" style="margin-bottom:20px;">
    <button type="submit"
        onclick="return confirm('Are you sure you want to logout?')">
        Logout
    </button>
</form>

<hr>

<!-- RAISE TICKET -->
<h3>Raise a Ticket</h3>

<form method="post" action="<?= base_url('customer/my-tickets') ?>">
    <label>Service</label><br>
    <input type="text" name="service" required><br><br>

    <label>Description</label><br>
    <textarea name="description" required></textarea><br><br>

    <button type="submit">Submit Ticket</button>
</form>

<hr>

<!-- MY TICKETS -->
<h3>My Tickets</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Service</th>
        <th>Description</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php if (!empty($tickets)): ?>
        <?php foreach ($tickets as $t): ?>
            <tr>
                <td><?= esc($t['id']) ?></td>
                <td><?= esc($t['service'] ?? 'N/A') ?></td>
                <td><?= esc($t['description'] ?? '') ?></td>
                <td><?= esc($t['status']) ?></td>

                <td>
                    <a href="<?= site_url('customer/my-tickets/view/' . $t['id']) ?>">
                        View
                    </a>

                    <?php if ($t['status'] === 'closed'): ?>
                        <br>
                        <a href="<?= site_url('customer/payment/' . $t['id']) ?>"
                           style="color:green;font-weight:bold;">
                            Pay Now
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">No tickets found.</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>
