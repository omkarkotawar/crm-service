<h2>Assign Engineer</h2>

<p><strong>Ticket ID:</strong> <?= $ticket->id ?></p>
<p><strong>Status:</strong> <?= esc($ticket->status) ?></p>

<form method="post" action="<?= site_url('admin/tickets/assign/' . $ticket->id) ?>">
    <?= csrf_field() ?>

    <label for="engineer_id">Select Engineer:</label>
    <br><br>

    <select name="engineer_id" required>
        <option value="">-- Select Engineer --</option>
        <?php foreach ($engineers as $engineer): ?>
            <option value="<?= $engineer->id ?>">
                <?= esc($engineer->name) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <button type="submit">Assign Engineer</button>
</form>
