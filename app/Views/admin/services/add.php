<h2><?= isset($service) ? 'Edit Service' : 'Add Service' ?></h2>

<?php if (session('errors')): ?>
    <ul style="color:red;">
        <?php foreach (session('errors') as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post"
      action="<?= isset($service)
          ? base_url('admin/services/update/' . $service['id'])
          : base_url('admin/services/store') ?>">

    <label>Service Name</label><br>
    <input type="text" name="service_name"
           value="<?= old('service_name', $service['service_name'] ?? '') ?>"><br><br>

    <label>Description</label><br>
    <textarea name="description"><?= old('description', $service['description'] ?? '') ?></textarea><br><br>

    <button type="submit">
        <?= isset($service) ? 'Update Service' : 'Save Service' ?>
    </button>
</form>
