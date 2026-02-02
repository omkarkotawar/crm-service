<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h2>Admin Dashboard</h2>

<p>Welcome Admin (<?= esc(session()->get('role')) ?>)</p>

<hr>

<ul>
    <li><a href="<?= base_url('admin/customers') ?>">Customers</a></li>
    <li><a href="<?= base_url('admin/engineers') ?>">Engineers</a></li>
    <li><a href="<?= base_url('admin/services') ?>">Services</a></li>

    <!-- ✅ THIS WAS FAILING BEFORE -->
    <li><a href="<?= base_url('admin/tickets') ?>">Tickets</a></li>
</ul>

<hr>

<a href="<?= base_url('logout') ?>">Logout</a>

</body>
</html>
