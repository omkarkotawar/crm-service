<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>
</head>
<body>

<h2>Customer Dashboard</h2>

<p>
    Logged in as:
    <strong><?= esc(session()->get('email')) ?></strong>
    <br>
    Role:
    <strong><?= esc(session()->get('role')) ?></strong>
</p>

<hr>

<!-- My Tickets / Assign Ticket -->
<a href="<?= base_url('customer/my-tickets') ?>">
    <button type="button">My Tickets</button>
</a>

<br><br>

<!-- Logout Button (FIXED & VISIBLE) -->
<form action="<?= base_url('logout') ?>" method="get">
    <button type="submit"
            onclick="return confirm('Are you sure you want to logout?')">
        Logout
    </button>
</form>

<hr>

</body>
</html>
