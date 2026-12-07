<?php $__env->startSection('title', 'Daftar Laporan'); ?>
<?php $__env->startSection('heading', 'Daftar Laporan Banjir'); ?>

<?php $__env->startSection('content'); ?>
<div class="panel panel-wide">
    <div class="panel-heading">
        <div class="heading-icon">📄</div>
        <div>
            <h1>Daftar Laporan Banjir</h1>
            <p>Laporan yang masuk dari warga Kabupaten Bandung (terbaru di atas)</p>
        </div>
    </div>

    <div class="toolbar">
        <div class="legend" style="margin-bottom:0;">
            <span class="badge badge-waspada">WASPADA &lt; 30 cm</span>
            <span class="badge badge-siaga">SIAGA 30–70 cm</span>
            <span class="badge badge-awas">AWAS &gt; 70 cm</span>
        </div>
        <a href="<?php echo e(route('lapor.form')); ?>" class="btn btn-primary btn-sm">+ Laporan Baru (Form Warga)</a>
    </div>

    <div class="table-wrap">
        <table class="tabel">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Pelapor</th>
                    <th>Lokasi</th>
                    <th>Tinggi Air</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $daftarLaporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $laporan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($daftarLaporan->firstItem() + $loop->index); ?></td>
                        <td>
                            <?php if($laporan->foto): ?>
                                <a href="<?php echo e($laporan->foto_url); ?>" target="_blank">
                                    <img class="thumb" src="<?php echo e($laporan->foto_url); ?>" alt="Foto laporan <?php echo e($laporan->nama_pelapor); ?>">
                                </a>
                            <?php else: ?>
                                <div class="thumb-kosong">Tidak ada foto</div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?php echo e($laporan->nama_pelapor); ?></strong><br>
                            <small class="hint"><?php echo e($laporan->no_hp ?? '-'); ?></small>
                        </td>
                        <td><?php echo e($laporan->lokasi); ?>, Kec. <?php echo e($laporan->kecamatan); ?></td>
                        <td>
                            <strong><?php echo e($laporan->tinggi_air); ?> cm</strong><br>
                            <?php if($laporan->tinggi_air < 30): ?>
                                <span class="badge badge-waspada">WASPADA</span>
                            <?php elseif($laporan->tinggi_air <= 70): ?>
                                <span class="badge badge-siaga">SIAGA</span>
                            <?php else: ?>
                                <span class="badge badge-awas">AWAS</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($laporan->tanggal_kejadian->format('d/m/Y')); ?></td>
                        <td><?php echo $__env->make('partials.status-penanganan', ['status' => $laporan->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                        <td>
                            <div class="aksi">
                                <a href="<?php echo e(route('laporan.show', $laporan)); ?>" class="btn btn-sm btn-info">Lihat</a>
                                <a href="<?php echo e(route('laporan.edit', $laporan)); ?>" class="btn btn-sm btn-warning">Edit</a>
                                
                                <form action="<?php echo e(route('laporan.destroy', $laporan)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus laporan ini beserta fotonya?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" style="text-align:center;padding:22px;">Belum ada laporan banjir yang masuk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php echo e($daftarLaporan->links()); ?>


    <p class="hint" style="margin-top: 16px;">Total laporan: <?php echo e($daftarLaporan->total()); ?></p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\PABW\TugasPraktikumM7LaporBanjir\TugasPraktikumM7LaporBanjir\resources\views/laporan/daftar.blade.php ENDPATH**/ ?>