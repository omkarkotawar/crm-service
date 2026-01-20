<?= $this->include('admin/layout/header') ?>
<?= $this->include('admin/layout/sidebar') ?>

<h1>Add Ticket</h1>

<form>
    <input type="text" placeholder="Ticket Title"><br><br>
    <textarea placeholder="Ticket Description"></textarea><br><br>
    <button type="submit">Save</button>
</form>

<br>
<a href="<?= base_url('admin/tickets') ?>">Back to Tickets</a>

<?= $this->include('admin/layout/footer') ?>
