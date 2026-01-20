<!--<nav>
    <ul>
        <li><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
        <li><a href="<?= base_url('admin/customers') ?>">Customers</a></li>
        <li><a href="<?= base_url('admin/tickets') ?>">Tickets</a></li>
        <li><a href="<?= base_url('admin/engineers') ?>">Engineers</a></li>
        <li><a href="<?= base_url('admin/invoices') ?>">Services</a></li>
        <li><a href="<?= base_url('admin/reports') ?>">Reports</a></li>
    </ul>
</nav>-->
<?php $segment = service('uri')->getSegment(2); ?>

<ul>
    <li class="<?= $segment === 'dashboard' ? 'active' : '' ?>">
        <a href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
    </li>

    <li class="<?= $segment === 'customers' ? 'active' : '' ?>">
        <a href="<?= base_url('admin/customers') ?>">Customers</a>
    </li>

    <li class="<?= $segment === 'engineers' ? 'active' : '' ?>">
        <a href="<?= base_url('admin/engineers') ?>">Engineers</a>
    </li>

    <li class="<?= $segment === 'tickets' ? 'active' : '' ?>">
        <a href="<?= base_url('admin/tickets') ?>">Tickets</a>
    </li>

    <li class="<?= $segment === 'services' ? 'active' : '' ?>">
        <a href="<?= base_url('admin/services') ?>">Services</a>
    </li>
</ul>
<div style="padding:10px 15px; background:#f5f5f5; margin-bottom:10px;">
    Home / Admin
</div>
