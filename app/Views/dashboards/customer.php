<!-- app/Views/dashboards/customer.php -->
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Dashboard</title>
  <style>
    body{font-family: Arial, sans-serif;background:#f4f6f8;margin:0;padding:0;}
    .wrap{max-width:900px;margin:40px auto;background:#fff;border-radius:10px;box-shadow:0 0 14px rgba(0,0,0,.08);padding:20px;}
    h2{margin:0 0 10px;}
    .meta{color:#666;font-size:14px;margin-bottom:14px;}
    .card{border:1px solid #eee;border-radius:10px;padding:14px;background:#fafafa;margin-top:12px;}
    a.btn{display:inline-block;margin-top:12px;padding:10px 14px;background:#007bff;color:#fff;border-radius:8px;text-decoration:none;font-weight:700;}
    a.btn:hover{background:#0069d9;}
  </style>
</head>
<body>
  <div class="wrap">
    <h2>Customer Dashboard</h2>
    <div class="meta">
      Logged in as: <b><?= esc(session()->get('email') ?? 'unknown') ?></b>
      | Role: <b><?= esc(session()->get('role') ?? 'customer') ?></b>
    </div>

    <div class="card">
      Dashboard loaded successfully.
    </div>

    <a class="btn" href="<?= site_url('logout') ?>">Logout</a>
  </div>
</body>
</html>