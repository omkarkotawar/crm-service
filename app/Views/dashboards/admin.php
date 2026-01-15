<h1>Admin Dashboard</h1>
<p>Welcome <?= esc(session()->get('name')) ?> (<?= esc(session()->get('role')) ?>)</p>
<p><a href="<?= site_url('logout') ?>">Logout</a></p>