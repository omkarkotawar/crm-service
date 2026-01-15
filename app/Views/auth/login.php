<!-- app/Views/auth/login.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>

  <style>
    body{
      font-family: Arial, sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 0;
    }
    .login-box{
      width: 380px;
      margin: 100px auto;
      padding: 22px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 14px rgba(0,0,0,0.10);
    }
    h2{
      text-align: center;
      margin: 0 0 14px 0;
      text-transform: capitalize;
      letter-spacing: 0.2px;
    }
    .msg{
      padding: 10px 12px;
      border-radius: 6px;
      font-size: 14px;
      margin: 12px 0;
      text-align: center;
      line-height: 1.3;
      white-space: pre-wrap;
      word-break: break-word;
    }
    .msg-error{
      color: #b3261e;
      background: #fde7e9;
      border: 1px solid #f6c2c6;
    }
    .msg-success{
      color: #0f5132;
      background: #d1e7dd;
      border: 1px solid #badbcc;
    }
    input{
      width: 100%;
      padding: 11px 12px;
      margin-top: 12px;
      box-sizing: border-box;
      border: 1px solid #dcdcdc;
      border-radius: 6px;
      outline: none;
      font-size: 14px;
    }
    input:focus{
      border-color: #007bff;
      box-shadow: 0 0 0 3px rgba(0,123,255,0.15);
    }
    button{
      width: 100%;
      padding: 11px 12px;
      margin-top: 14px;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 700;
      letter-spacing: 0.2px;
    }
    button:hover{
      background: #0069d9;
    }
    .hint{
      margin-top: 12px;
      font-size: 12px;
      color: #666;
      text-align: center;
      line-height: 1.35;
    }
    .small{
      font-size: 12px;
      color: #777;
      text-align: center;
      margin-top: 10px;
    }
    .links{
      margin-top: 14px;
      text-align: center;
      font-size: 13px;
    }
    .links a{
      color: #007bff;
      text-decoration: none;
      font-weight: 700;
    }
    .links a:hover{
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <div class="login-box">

    <?php if (!empty($debug)): ?>
      <div class="msg" style="background:#f5f5f5;border:1px solid #ddd;color:#333;text-align:left;">
        <b>DEBUG</b><br>
        <?= esc($debug) ?>
      </div>
    <?php endif; ?>

    <h2>Login</h2>

    <!-- Controller direct error (optional) -->
    <?php if (!empty($error)): ?>
      <div class="msg msg-error"><?= esc($error) ?></div>
    <?php endif; ?>

    <!-- Flash error -->
    <?php if (session()->getFlashdata('error')): ?>
      <div class="msg msg-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- Flash success -->
    <?php if (session()->getFlashdata('success')): ?>
      <div class="msg msg-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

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

      <div class="hint">
        If it returns to login: check baseURL port (8080/8081), DB name, and writable permissions (writable/session).
      </div>

      <div class="small">
        URL should be like: <b><?= esc(base_url('login')) ?></b>
      </div>

      <div class="links">
        <a href="<?= site_url('register') ?>">Create account</a>
      </div>
    </form>
  </div>
</body>
</html>