<?php $__env->startSection('title', 'Detail Laporan'); ?>
<?php $__env->startSection('heading', 'Detail Laporan'); ?>

<?php $__env->startSection('content'); ?>
<div class="panel">
    <div class="panel-heading">
        <div class="heading-icon">🔎</div>
        <div>
            <h1>Detail Laporan #<?php echo e($laporan->id); ?></h1>
            <p>Dikirim <?php echo e($laporan->created_at->format('d/m/Y H:i')); ?></p>
        </div>
    </div>

    <div class="detail-grid">
        <div>
            <div class="summary-row"><span>Nama Pelapor</span><strong><?php echo e($laporan->nama_pelapor); ?></strong></div>
            <div class="summary-row"><span>Nomor HP</span><strong><?php echo e($laporan->no_hp ?? '-'); ?></strong></div>
            <div class="summary-row"><span>Kecamatan</span><strong><?php echo e($laporan->kecamatan); ?></strong></div>
            <div class="summary-row"><span>Lokasi</span><strong><?php echo e($laporan->lokasi); ?></strong></div>
            <div class="summary-row"><span>Tinggi Air</span><strong><?php echo e($laporan->tinggi_air); ?> cm</strong></div>
            <div class="summary-row"><span>Tanggal Kejadian</span><strong><?php echo e($laporan->tanggal_kejadian->format('d/m/Y')); ?></strong></div>
            <div class="summary-row"><span>Status Penanganan</span><?php echo $__env->make('partials.status-penanganan', ['status' => $laporan->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
            <div class="summary-row" style="display:block;">
                <span>Keterangan</span>
                <p style="margin-top:6px;"><?php echo e($laporan->keterangan ?: '-'); ?></p>
            </div>

            <div style="margin-top:12px;">
                <?php echo $__env->make('partials.status-badge', ['tinggi' => $laporan->tinggi_air], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>

        <div>
            <h3 style="font-size:14px;margin-bottom:10px;">📷 Foto Bukti</h3>
            <?php if($laporan->foto): ?>
                <a href="<?php echo e($laporan->foto_url); ?>" target="_blank">
                    <img class="foto-besar" src="<?php echo e($laporan->foto_url); ?>" alt="Foto laporan <?php echo e($laporan->nama_pelapor); ?>">
                </a>
                <p class="hint" style="margin-top:6px;">Klik gambar untuk membuka ukuran penuh.</p>
            <?php else: ?>
                <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert','data' => ['type' => 'info']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'info']); ?>Laporan ini tidak memiliki foto. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $attributes = $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $component = $__componentOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="aksi" style="margin-top:20px;">
        <a href="<?php echo e(route('laporan.edit', $laporan)); ?>" class="btn btn-warning">Edit</a>
        <form action="<?php echo e(route('laporan.destroy', $laporan)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-danger"
                onclick="return confirm('Yakin ingin menghapus laporan ini beserta fotonya?')">Hapus</button>
        </form>
        <a href="<?php echo e(route('laporan.index')); ?>" class="btn btn-secondary">Kembali</a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\PABW\TugasPraktikumM7LaporBanjir\TugasPraktikumM7LaporBanjir\resources\views/laporan/show.blade.php ENDPATH**/ ?>