<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4">Lupa Password</h3>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= $this->session->flashdata('error'); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('reset_link')): ?>
                        <div class="alert alert-success">
                            Link reset password:
                            <a href="<?= $this->session->flashdata('reset_link'); ?>">
                                Klik di sini
                            </a>
                        </div>
                    <?php endif; ?>

                    <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                    <?= form_open('forgot-password'); ?>

                    <div class="mb-3">
                        <label>Email terdaftar</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Kirim Link Reset
                    </button>

                    <?= form_close(); ?>

                    <p class="text-center mt-3">
                        <a href="<?= site_url('login'); ?>">Kembali ke Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>