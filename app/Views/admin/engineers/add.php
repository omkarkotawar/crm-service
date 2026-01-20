<h2><?= isset($engineer) ? 'Edit Engineer' : 'Add Engineer' ?></h2>

<?php if (session('errors')): ?>
    <ul style="color:red;">
        <?php foreach (session('errors') as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post"
      action="<?= isset($engineer)
          ? base_url('admin/engineers/update/' . $engineer['id'])
          : base_url('admin/engineers/store') ?>">

    <label>Name</label><br>
    <input type="text" name="name"
           value="<?= old('name', $engineer['name'] ?? '') ?>"><br><br>

    <label>Email</label><br>
    <input type="email" name="email"
           value="<?= old('email', $engineer['email'] ?? '') ?>"><br><br>

    <label>Phone</label><br>
    <input type="text" name="phone"
           value="<?= old('phone', $engineer['phone'] ?? '') ?>"><br><br>

    <label>Skill</label><br>
    <input type="text" name="skill"
           value="<?= old('skill', $engineer['skill'] ?? '') ?>"><br><br>

    <button type="submit">
        <?= isset($engineer) ? 'Update Engineer' : 'Save Engineer' ?>
    </button>
</form>
