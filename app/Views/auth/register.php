<!doctype html>
<html>
<body>
  <h2>Register</h2>

  <?php if (session()->getFlashdata('error')): ?>
    <p style="color:red;"><?= esc(session()->getFlashdata('error')) ?></p>
  <?php endif; ?>
<?php if (session()->getFlashdata('success')): ?>
  <p style="color:green;"><?= esc(session()->getFlashdata('success')) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <p style="color:red;"><?= esc($error) ?></p>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
  <p style="color:green;"><?= esc(session()->getFlashdata('success')) ?></p>
<?php endif; ?>

<?php if (isset($validation)): ?>
  <div style="color:red;">
    <?= $validation->listErrors() ?>
  </div>
<?php endif; ?>

  <form method="post" action="<?= site_url('register') ?>">
    <?= csrf_field() ?>
    <input name="name" placeholder="Name" required>
    <input name="email" type="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Password" required>

    <select name="role">
      <option value="customer">Customer</option>
      <option value="engineer">Engineer</option>
      <option value="admin">Admin</option>
    </select>

    <button type="submit">Create Account</button>
  </form>

  <p><a href="<?= site_url('login') ?>">Back to login</a></p>
</body>
</html>