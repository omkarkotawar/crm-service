<h2>Register</h2>

<?php if (session()->getFlashdata('error')): ?>
    <p style="color:red"><?= session()->getFlashdata('error') ?></p>
<?php endif; ?>

<?php if (isset($validation)): ?>
    <div style="color:red">
        <?= $validation->listErrors() ?>
    </div>
<?php endif; ?>

<form method="post" action="<?= site_url('register') ?>">

    <input
        type="text"
        name="name"
        placeholder="Name"
        value="<?= old('name') ?>"
        required
    >

    <input
        type="email"
        name="email"
        placeholder="Email"
        value="<?= old('email') ?>"
        required
    >

    <input
        type="text"
        name="phone"
        placeholder="Phone Number"
        value="<?= old('phone') ?>"
        required
    >

    <input
        type="text"
        name="address"
        placeholder="Address"
        value="<?= old('address') ?>"
        required
    >

    <input
        type="password"
        name="password"
        placeholder="Password"
        required
    >

    <select name="role" required>
        <option value="customer" <?= old('role') === 'customer' ? 'selected' : '' ?>>
            Customer
        </option>
        <option value="engineer" <?= old('role') === 'engineer' ? 'selected' : '' ?>>
            Engineer
        </option>
    </select>

    <br><br>

    <button type="submit">Create Account</button>
</form>

<br>
<a href="<?= site_url('login') ?>">Back to login</a>
