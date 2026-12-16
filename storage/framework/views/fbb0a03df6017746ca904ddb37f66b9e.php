<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Data Kamar Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            min-height: 100vh;
            background-color: #2a3042;
            color: #fff;
        }
        .sidebar a {
            color: #a6b0cf;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #1f2433;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="p-3 text-center fw-bold border-bottom border-secondary">
                <i class="bi bi-building"></i> SI UNPAM HOTEL
            </div>
            <div class="mt-3">
                <small class="px-3 text-uppercase text-secondary">Menu</small>
                <a href="<?php echo e(route('home')); ?>" target="_blank"><i class="bi bi-globe me-2"></i> Halaman Publik</a>
                <a href="<?php echo e(route('kamar.index')); ?>" class="active"><i class="bi bi-door-open me-2"></i> Data Kamar Hotel</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-0">
            <nav class="navbar navbar-light bg-white shadow-sm px-4">
                <span class="navbar-brand mb-0 h6 fw-bold">DASHBOARD PENGELOLAAN DATA</span>
                <div class="d-flex align-items-center gap-3">
                    <span class="small fw-semibold"><?php echo e(Auth::user()->name); ?> (2510117009)</span>
                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                    </form>
                </div>
            </nav>

            <div class="p-4">
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </div>

            <footer class="text-muted small px-4 py-3 border-top bg-white mt-4 d-flex justify-content-between">
                <span>2026 &copy; Prodi Sistem Informasi - Yohan Saputra (2510117009)</span>
                <span>Universitas Pamulang</span>
            </footer>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\Users\workp\crud_uas_2510117009\resources\views/layouts/app.blade.php ENDPATH**/ ?>