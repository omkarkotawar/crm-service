<h2>Assign Engineer</h2>

<p><strong>Ticket ID:</strong> <?= $ticket['id'] ?></p>
<p><strong>Description:</strong> <?= esc($ticket['description']) ?></p>

<form method="post" action="<?= site_url('admin/tickets/assign/'.$ticket['id']) ?>">
    <label>Select Engineer</label><br><br>

    <select name="engineer_id" required>
        <option value="">-- Select Engineer --</option>
        <?php foreach ($engineers as $eng): ?>
            <option value="<?= $eng['id'] ?>">
                <?= esc($eng['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>
    <button type="submit">Assign</button>
</form>

<br>
<a href="<?= site_url('admin/tickets') ?>">← Back to Tickets</a>
