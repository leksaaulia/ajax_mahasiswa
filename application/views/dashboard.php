<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">CI3 Authentication</span>
        <a href="<?= site_url('logout'); ?>" class="btn btn-light btn-sm">
            Logout
        </a>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body p-4">
            <h2>Selamat Datang, <?= html_escape($nama); ?>!</h2>
            <p>Anda berhasil login ke sistem.</p>
            <hr>
            <p><strong>Nama:</strong> <?= html_escape($nama); ?></p>
            <p><strong>Email:</strong> <?= html_escape($email); ?></p>
        </div>
    </div>
</div>

</body>
</html>