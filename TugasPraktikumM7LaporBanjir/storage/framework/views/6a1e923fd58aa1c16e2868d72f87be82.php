<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $__env->yieldContent('title', 'LaporBanjir'); ?> | BPBD Kabupaten Bandung</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: "Segoe UI", Arial, sans-serif; background: #f3f7fd; color: #172b4d; }
        a { text-decoration: none; color: inherit; }

        .app { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar { width: 230px; background: #fff; border-right: 1px solid #e3eaf5; padding: 18px 14px; display: flex; flex-direction: column; gap: 18px; }
        .brand { display: flex; align-items: center; gap: 10px; }
        .brand-logo { width: 38px; height: 38px; border-radius: 10px; background: #1a6ee8; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .brand h2 { font-size: 15px; }
        .brand small { font-size: 10px; color: #6b7a99; }
        .nav { display: flex; flex-direction: column; gap: 6px; }
        .nav a { padding: 10px 12px; border-radius: 8px; font-size: 13px; color: #44516e; }
        .nav a:hover { background: #eef4ff; }
        .nav a.active { background: #e3eeff; color: #1a6ee8; font-weight: 600; }
        .contact-box { margin-top: auto; background: #eaf2ff; border-radius: 10px; padding: 12px; font-size: 11px; line-height: 1.6; }
        .contact-box .tag { display: inline-block; background: #e53935; color: #fff; font-size: 9px; font-weight: 700; padding: 2px 6px; border-radius: 4px; margin-bottom: 4px; }

        /* Main */
        .main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .header { background: #fff; border-bottom: 1px solid #e3eaf5; padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 16px; }
        .header small { color: #6b7a99; font-size: 11px; }
        .content { flex: 1; padding: 26px 28px; }
        .footer { text-align: center; font-size: 11px; color: #6b7a99; padding: 16px; border-top: 1px solid #e3eaf5; background: #fff; }

        /* Panel & form */
        .panel { background: #fff; border-radius: 14px; padding: 26px; box-shadow: 0 2px 10px rgba(30, 70, 140, .07); max-width: 960px; margin: 0 auto; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; }
        .panel-heading { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
        .heading-icon { width: 42px; height: 42px; border-radius: 10px; background: #1a6ee8; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 19px; }
        .panel-heading h1 { font-size: 19px; }
        .panel-heading p { font-size: 12px; color: #6b7a99; }
        .illustration { margin-top: 14px; background: #eef4ff; border-radius: 12px; padding: 22px; text-align: center; }
        .big-icon { font-size: 44px; }
        .illustration h3 { margin: 6px 0; font-size: 14px; }
        .illustration p { font-size: 11px; color: #5b6a88; line-height: 1.6; }

        label { display: block; font-size: 12px; font-weight: 600; margin: 12px 0 5px; }
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #d5deee; border-radius: 8px; font-size: 13px; font-family: inherit; background: #fff; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #1a6ee8; box-shadow: 0 0 0 3px rgba(26, 110, 232, .15); }
        .hint { font-size: 11px; color: #6b7a99; }

        /* Buttons */
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; border: 1px solid transparent; font-size: 13px; font-weight: 600; cursor: pointer; font-family: inherit; }
        .btn-primary { background: #1a6ee8; color: #fff; }
        .btn-primary:hover { background: #1558bd; }
        .btn-light { background: #fff; border-color: #d5deee; color: #172b4d; }
        .btn-block { width: 100%; margin-top: 16px; }

        /* Alert (komponen x-alert) */
        .alert { padding: 12px 14px; border-radius: 8px; font-size: 12px; line-height: 1.6; margin-bottom: 14px; border: 1px solid; }
        .alert-info { background: #eef4ff; border-color: #cfe0ff; color: #1b4a9c; }
        .alert-success { background: #e8f8ee; border-color: #bfe8cc; color: #1c7a3f; }
        .alert-danger { background: #fdecec; border-color: #f6c5c5; color: #b3261e; }

        /* Konfirmasi */
        .success-header { text-align: center; margin-bottom: 20px; }
        .success-icon { width: 60px; height: 60px; margin: 0 auto 10px; border-radius: 50%; background: #e1f7e8; color: #1c9c4f; font-size: 28px; display: flex; align-items: center; justify-content: center; }
        .success-header h1 { font-size: 22px; color: #1a3a7a; }
        .success-header p { font-size: 12px; color: #6b7a99; margin-top: 4px; }
        .summary-grid { display: grid; grid-template-columns: 1.2fr 1fr; gap: 28px; margin: 14px 0; }
        .summary-section h3 { font-size: 14px; margin-bottom: 10px; }
        .summary-row { display: flex; justify-content: space-between; padding: 9px 0; border-bottom: 1px solid #edf1f8; font-size: 12px; }
        .summary-row span { color: #6b7a99; }
        .actions { text-align: center; margin-top: 18px; display: flex; gap: 10px; justify-content: center; }

        /* Status & kartu */
        .badge { display: inline-block; padding: 5px 12px; border-radius: 6px; font-size: 11px; font-weight: 700; letter-spacing: .4px; }
        .badge-waspada { background: #dff6e5; color: #1c7a3f; }
        .badge-siaga { background: #fff1d1; color: #a66a00; }
        .badge-awas { background: #fde0e0; color: #b3261e; }
        .saran { margin-top: 10px; padding: 10px 12px; border-radius: 8px; font-size: 12px; }
        .saran-waspada { background: #fff8e1; color: #8a6d00; }
        .saran-siaga { background: #fff1d1; color: #8a5a00; }
        .saran-awas { background: #fde8e8; color: #9c1d17; }
        .legend { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
        .card-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 14px; }
        .card-laporan { border: 1px solid #e3eaf5; border-radius: 12px; padding: 16px; background: #fff; }
        .card-head { display: flex; justify-content: space-between; align-items: flex-start; }
        .card-head h3 { font-size: 14px; }
        .card-head small { color: #6b7a99; font-size: 10px; }
        .card-height { font-size: 24px; font-weight: 700; color: #1a6ee8; }
        .card-height span { font-size: 11px; font-weight: 500; color: #6b7a99; }
        .card-lokasi { font-size: 12px; color: #44516e; margin: 8px 0 10px; }

        /* Tambahan Modul 6 (auth) */
        .nav form { margin: 0; }
        .nav button { width: 100%; text-align: left; padding: 10px 12px; border: 0; border-radius: 8px; background: none; font: inherit; font-size: 13px; color: #b3261e; cursor: pointer; }
        .nav button:hover { background: #fdecec; }
        .nav .nav-sep { height: 1px; background: #e3eaf5; margin: 6px 0; }
        .user-chip { font-size: 11px; color: #44516e; background: #eef4ff; padding: 5px 10px; border-radius: 999px; }
        label.check { display: flex; align-items: center; gap: 8px; font-weight: 500; margin-top: 12px; }
        label.check input { width: auto; }

        /* Tambahan Modul 7 (CRUD + upload foto) */
        textarea { resize: vertical; min-height: 84px; }
        input[type=file] { padding: 8px; background: #f8fbff; }
        .field-error { color: #b3261e; font-size: 11px; margin-top: 4px; }
        .is-invalid { border-color: #e53935 !important; }
        .panel-wide { max-width: 1100px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 14px; }
        .table-wrap { overflow-x: auto; }
        table.tabel { width: 100%; border-collapse: collapse; font-size: 12px; }
        table.tabel th { background: #eef4ff; color: #1b4a9c; text-align: left; padding: 10px; border-bottom: 1px solid #d5deee; white-space: nowrap; }
        table.tabel td { padding: 10px; border-bottom: 1px solid #edf1f8; vertical-align: middle; }
        table.tabel tr:hover td { background: #f8fbff; }
        .thumb { width: 64px; height: 64px; object-fit: cover; border-radius: 8px; border: 1px solid #d5deee; display: block; }
        .thumb-kosong { width: 64px; height: 64px; border-radius: 8px; border: 1px dashed #c4d0e6; color: #8a97b3; font-size: 9px; display: flex; align-items: center; justify-content: center; text-align: center; background: #f8fbff; }
        .foto-besar { max-width: 100%; max-height: 360px; border-radius: 10px; border: 1px solid #d5deee; display: block; }
        .aksi { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
        .aksi form { margin: 0; }
        .btn-sm { padding: 5px 10px; font-size: 11px; border-radius: 6px; }
        .btn-info { background: #e3f2fd; color: #0b5fa5; border-color: #bbdefb; }
        .btn-warning { background: #fff4d6; color: #8a5a00; border-color: #ffe29a; }
        .btn-danger { background: #fdecec; color: #b3261e; border-color: #f6c5c5; }
        .badge-status { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; }
        .status-menunggu { background: #fff1d1; color: #a66a00; }
        .status-diproses { background: #e3f2fd; color: #0b5fa5; }
        .status-selesai { background: #dff6e5; color: #1c7a3f; }
        .pagination { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 16px; }
        .pagination .page { padding: 6px 12px; border: 1px solid #d5deee; border-radius: 6px; font-size: 12px; background: #fff; color: #1a6ee8; }
        .pagination a.page:hover { background: #eef4ff; }
        .pagination .current { background: #1a6ee8; color: #fff; border-color: #1a6ee8; font-weight: 700; }
        .pagination .disabled { color: #9aa7c2; background: #f6f8fc; }
        .detail-grid { display: grid; grid-template-columns: 1.1fr 1fr; gap: 28px; }
        .btn-secondary { background: #fff; border-color: #d5deee; color: #172b4d; }

        @media (max-width: 800px) {
            .app { flex-direction: column; }
            .sidebar { width: 100%; }
            .form-grid, .summary-grid, .detail-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="app">
    
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-logo">🌊</div>
            <div>
                <h2>LaporBanjir</h2>
                <small>BPBD Kabupaten Bandung</small>
            </div>
        </div>

        <nav class="nav">
            <a href="<?php echo e(route('lapor.form')); ?>" class="<?php echo e(request()->routeIs('lapor.form', 'lapor.konfirmasi') ? 'active' : ''); ?>">📝 Lapor Banjir</a>

            <?php if(auth()->guard()->check()): ?>
                
                <a href="<?php echo e(route('laporan.index')); ?>" class="<?php echo e(request()->routeIs('laporan.*') ? 'active' : ''); ?>">📄 Daftar Laporan</a>
                <a href="<?php echo e(route('profil')); ?>" class="<?php echo e(request()->routeIs('profil') ? 'active' : ''); ?>">👤 Profil Petugas</a>
            <?php endif; ?>

            <a href="<?php echo e(route('tentang')); ?>" class="<?php echo e(request()->routeIs('tentang') ? 'active' : ''); ?>">ⓘ Tentang Aplikasi</a>

            <div class="nav-sep"></div>

            <?php if(auth()->guard()->check()): ?>
                
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit">🚪 Logout</button>
                </form>
            <?php else: ?>
                
                <a href="<?php echo e(route('login')); ?>" class="<?php echo e(request()->routeIs('login') ? 'active' : ''); ?>">🔐 Login</a>
                <a href="<?php echo e(route('register')); ?>" class="<?php echo e(request()->routeIs('register') ? 'active' : ''); ?>">🧑‍💼 Register</a>
            <?php endif; ?>
        </nav>

        <div class="contact-box">
            <span class="tag">DARURAT</span><br>
            <strong>Hubungi BPBD</strong><br>
            Hubungi petugas saat darurat
        </div>
    </aside>

    <div class="main">
        
        <header class="header">
            <div>
                <h1>Sistem Pelaporan Banjir</h1>
                <small>Kabupaten Bandung</small>
            </div>
            <div style="display:flex;gap:12px;align-items:center;">
                <?php if(auth()->guard()->check()): ?><span class="user-chip">👤 <?php echo e(Auth::user()->name); ?></span><?php endif; ?>
                <small><?php echo $__env->yieldContent('heading'); ?></small>
            </div>
        </header>

        <main class="content">
            <?php if(session('success')): ?>
                <div class="panel panel-wide" style="padding:0;box-shadow:none;background:none;margin-bottom:14px;">
                    <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert','data' => ['type' => 'success','title' => 'Berhasil']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'success','title' => 'Berhasil']); ?><?php echo e(session('success')); ?> <?php echo $__env->renderComponent(); ?>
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
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <footer class="footer">
            LaporBanjir &copy; <?php echo e(date('Y')); ?> · Sistem Pelaporan Banjir Kabupaten Bandung
        </footer>
    </div>
</div>
</body>
</html>
<?php /**PATH D:\PABW\TugasPraktikumM7LaporBanjir\TugasPraktikumM7LaporBanjir\resources\views/layouts/app.blade.php ENDPATH**/ ?>