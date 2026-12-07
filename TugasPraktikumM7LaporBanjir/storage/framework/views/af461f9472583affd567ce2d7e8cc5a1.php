<?php $__env->startSection('title', 'Konfirmasi Laporan'); ?>
<?php $__env->startSection('heading', 'Konfirmasi Laporan'); ?>

<?php $__env->startSection('content'); ?>
<div class="success-header">
    <div class="success-icon">✓</div>
    <h1>Laporan Berhasil Dikirim!</h1>
    <p>Terima kasih atas laporan Anda. Data Anda telah tersimpan di database dan dapat dilihat kembali kapan saja.</p>
</div>

<div class="panel" style="max-width: 900px; margin: 0 auto;">
    <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert','data' => ['type' => 'info','title' => 'Laporan diterima']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'info','title' => 'Laporan diterima']); ?>
        Laporan dari <strong><?php echo e($laporan->nama_pelapor); ?></strong> telah diterima oleh sistem LaporBanjir dan berstatus <strong><?php echo e($laporan->status); ?></strong>.
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $attributes = $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $component = $__componentOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>

    <div class="summary-grid">
        <div class="summary-section">
            <h3>📋 Ringkasan Laporan</h3>
            <div class="summary-row"><span>Nama Pelapor</span><strong><?php echo e($laporan->nama_pelapor); ?></strong></div>
            <div class="summary-row"><span>Kecamatan</span><strong><?php echo e($laporan->kecamatan); ?></strong></div>
            <div class="summary-row"><span>Lokasi</span><strong><?php echo e($laporan->lokasi); ?></strong></div>
            <div class="summary-row"><span>Tinggi Air</span><strong><?php echo e($laporan->tinggi_air); ?> cm</strong></div>
            <div class="summary-row"><span>Tanggal Kejadian</span><strong><?php echo e($laporan->tanggal_kejadian->format('d/m/Y')); ?></strong></div>
            <div class="summary-row"><span>Status Penanganan</span><?php echo $__env->make('partials.status-penanganan', ['status' => $laporan->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
            <?php if($laporan->foto): ?>
                <div style="margin-top:12px;">
                    <span class="hint">Foto bukti yang Anda unggah:</span>
                    <img class="foto-besar" style="max-height:200px;margin-top:6px;" src="<?php echo e($laporan->foto_url); ?>" alt="Foto bukti banjir">
                </div>
            <?php endif; ?>
        </div>

        <div class="summary-section">
            <h3>ⓘ Status Genangan</h3>
            <?php echo $__env->make('partials.status-badge', ['tinggi' => $laporan->tinggi_air], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert','data' => ['type' => 'info','title' => 'Informasi']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'info','title' => 'Informasi']); ?>
        Laporan Anda sudah tersimpan permanen di database BPBD Kabupaten Bandung.
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $attributes = $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $component = $__componentOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
</div>

<div class="actions">
    <a href="<?php echo e(route('lapor.form')); ?>" class="btn btn-primary">📝 Kirim Laporan Lagi</a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\PABW\TugasPraktikumM7LaporBanjir\TugasPraktikumM7LaporBanjir\resources\views/laporan/konfirmasi.blade.php ENDPATH**/ ?>