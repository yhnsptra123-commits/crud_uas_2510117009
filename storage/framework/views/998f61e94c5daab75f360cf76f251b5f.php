

<?php $__env->startSection('content'); ?>
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Data Kamar Hotel</h5>
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('kamar.create')); ?>" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> Add Data
                </a>
                <a href="<?php echo e(route('kamar.pdf')); ?>" class="btn btn-secondary btn-sm">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tableKamar" class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>ID Kamar</th>
                        <th>Gambar</th>
                        <th>Tipe Kamar</th>
                        <th>Harga / Malam</th>
                        <th>Fasilitas</th>
                        <th>Status</th>
                        <th>Kapasitas</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $kamars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $kamar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td class="fw-bold"><?php echo e($kamar->id_kamar); ?></td>
                        <td>
                            <?php if($kamar->gambar): ?>
                                <img src="<?php echo e(asset('storage/' . $kamar->gambar)); ?>" alt="<?php echo e($kamar->tipe_kamar); ?>" width="75" height="55" class="rounded object-fit-cover border">
                            <?php else: ?>
                                <span class="badge bg-secondary">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($kamar->tipe_kamar); ?></td>
                        <td>Rp <?php echo e(number_format($kamar->harga_per_malam, 0, ',', '.')); ?></td>
                        <td><?php echo e(\Illuminate\Support\Str::limit($kamar->fasilitas, 45)); ?></td>
                        <td>
                            <?php if($kamar->status == 'Tersedia'): ?>
                                <span class="badge bg-success">Tersedia</span>
                            <?php elseif($kamar->status == 'Terisi'): ?>
                                <span class="badge bg-danger">Terisi</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Maintenance</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($kamar->kapasitas_orang); ?> Orang</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('kamar.show', $kamar->id_kamar)); ?>" class="btn btn-info btn-sm text-white">Detail</a>
                                <a href="<?php echo e(route('kamar.edit', $kamar->id_kamar)); ?>" class="btn btn-success btn-sm">Edit</a>
                                <form action="<?php echo e(route('kamar.destroy', $kamar->id_kamar)); ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus data kamar <?php echo e($kamar->id_kamar); ?>?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    $(document).ready(function() {
        $('#tableKamar').DataTable();
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\workp\crud_uas_2510117009\resources\views/backend/kamar/index.blade.php ENDPATH**/ ?>