<h2>Update Ticket</h2>

<p><strong>Ticket ID:</strong> <?= $ticket->id ?></p>
<p><strong>Description:</strong> <?= esc($ticket->description) ?></p>

<form method="post" action="<?= site_url('engineer/tickets/update/' . $ticket->id) ?>">

    <label>Status</label><br>
    <select name="status">
        <option value="open" <?= $ticket->status === 'open' ? 'selected' : '' ?>>Open</option>
        <option value="in_progress" <?= $ticket->status === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
        <option value="closed" <?= $ticket->status === 'closed' ? 'selected' : '' ?>>Closed</option>
    </select>
    <br><br>

    <label>Remarks</label><br>
    <textarea name="remarks" rows="4" cols="40"><?= esc($ticket->remarks ?? '') ?></textarea>
    <br><br>

    <button type="submit">Update Ticket</button>

</form>
