<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
    <div class="container mt-5">
        <div class="alert alert-info">
            <h1>School Dashboard</h1>
            <p>Welcome, <?= session('username') ?>!</p>
            <p>You are logged in as: <strong><?= session('role') ?></strong></p>
            <a href="<?= site_url('logout') ?>" class="btn btn-danger">Logout</a>
        </div>
    </div>
</body>
</html>