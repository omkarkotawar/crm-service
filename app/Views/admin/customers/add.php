<h2><?= isset($customer) ? 'Edit Customer' : 'Add Customer' ?></h2>

<?php if (session('errors')): ?>
    <ul style="color:red;">
        <?php foreach (session('errors') as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post"
      action="<?= isset($customer)
          ? base_url('admin/customers/update/'.$customer['id'])
          : base_url('admin/customers/store') ?>">

    <label>Name</label><br>
    <input type="text" name="name"
           value="<?= old('name', $customer['name'] ?? '') ?>" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email"
           value="<?= old('email', $customer['email'] ?? '') ?>" required><br><br>

    <label>Phone</label><br>
    <input type="text" name="phone"
           value="<?= old('phone', $customer['phone'] ?? '') ?>"><br><br>

    <label>Address</label><br>
    <textarea name="address"><?= old('address', $customer['address'] ?? '') ?></textarea><br><br>

    <button type="submit">
        <?= isset($customer) ? 'Update Customer' : 'Save Customer' ?>
    </button>
</form>
