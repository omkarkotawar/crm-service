<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .login-box {
            width: 380px;
            margin: 100px auto;
            padding: 22px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 16px;
        }

        .msg {
            padding: 10px 12px;
            border-radius: 5px;
            font-size: 14px;
            margin-bottom: 12px;
            text-align: center;
        }

        .msg-error {
            color: #b32626;
            background: #fde7e9;
            border: 1px solid #f5c2c7;
        }

        .msg-success {
            color: #0f5132;
            background: #d1e7dd;
            border: 1px solid #badbcc;
        }

        input {
            width: 100%;
            padding: 11px 12px;
            margin-top: 12px;
            box-sizing: border-box;
            border: 1px solid #dcdcdc;
            border-radius: 6px;
            font-size: 14px;
        }

        input:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 3px rgba(0,123,255,0.15);
        }

        button {
            width: 100%;
            padding: 11px;
            margin-top: 14px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            letter-spacing: 0.3px;
        }

        button:hover {
            background: #0069d9;
        }

        .register {
            margin-top: 16px;
            text-align: center;
            font-size: 14px;
        }

        .register a {
            color: #007bff;
            font-weight: 600;
            text-decoration: none;
        }

        .register a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="login-box">

    <?php if (!empty($error)): ?>
        <div class="msg msg-error"><?= esc($error) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="msg msg-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="msg msg-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <h2>Login</h2>

    <form method="post" action="<?= site_url('login') ?>">
        <?= csrf_field() ?>

        <input
            type="email"
            name="email"
            placeholder="Enter Email"
            value="<?= old('email') ?>"
            required
            autocomplete="email"
        >

        <input
            type="password"
            name="password"
            placeholder="Enter Password"
            required
            autocomplete="current-password"
        >

        <button type="submit">Login</button>
    </form>

    <!-- ✅ CREATE ACCOUNT BUTTON -->
    <div class="register">
        Don’t have an account?<br>
        <a href="<?= site_url('register') ?>">Create Account</a>
    </div>

</div>

</body>
</html>
