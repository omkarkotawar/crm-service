<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h1 {
            margin-bottom: 10px;
        }

        .nav {
            margin: 20px 0;
        }

        .nav a {
            display: inline-block;
            margin-right: 12px;
            margin-bottom: 10px;
            padding: 8px 14px;
            border: 1px solid #000;
            text-decoration: none;
            color: #000;
            font-weight: bold;
        }

        .nav a:hover {
            background: #f0f0f0;
        }

        .logout {
            margin-top: 10px;
        }
    </style>
</head>

<body>
<?= view('admin/layout/header') ?>

<h1>Admin Dashboard</h1>

<p>Welcome Admin (<?= esc(session()->get('role')) ?>)</p>

<?= view('admin/layout/footer') ?>
<div class="logout">
    <a href="<?= base_url('logout') ?>">Logout</a>
</div>

<hr>

<!-- ✅ ADMIN NAVIGATION BUTTONS -->
<div class="nav">
    <a href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
    <a href="<?= base_url('admin/customers') ?>">Customers</a>
    <a href="<?= base_url('admin/engineers') ?>">Engineers</a>
    <a href="<?= base_url('admin/tickets') ?>">Tickets</a>
    <a href="<?= base_url('admin/services') ?>">Services</a>
</div>

<p>This is Admin Dashboard (Dummy Data)</p>

</body>
</html>
