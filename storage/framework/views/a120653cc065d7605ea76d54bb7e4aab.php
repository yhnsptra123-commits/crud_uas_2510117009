<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Data Kamar Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body>

<div class="login-card p-4">
    <h3 class="text-center text-primary fw-bold mb-1">Login</h3>
    <p class="text-center text-muted small mb-4">Pengelolaan Data Kamar Hotel</p>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger py-2 small">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('login.post')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" placeholder="Masukkan email" required autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 fw-semibold">Login</button>
    </form>

    <div class="text-center mt-3">
        <a href="<?php echo e(route('home')); ?>" class="text-decoration-none small">&larr; Kembali ke Halaman Depan</a>
        <div class="text-muted small mt-2">Rekayasa Web | SI UNPAM</div>
    </div>
</div>

</body>
</html><?php /**PATH C:\Users\workp\crud_uas_2510117009\resources\views/auth/login.blade.php ENDPATH**/ ?>