<?php $__env->startSection("title", "Register Petugas"); ?>
<?php $__env->startSection("heading", "Register Petugas"); ?>

<?php $__env->startSection("content"); ?>
<div class="panel" style="max-width: 460px;">
    <div class="panel-heading">
        <div class="heading-icon">🧑‍💼</div>
        <div>
            <h1>Register Petugas</h1>
            <p>Buat akun untuk mengakses daftar laporan</p>
        </div>
    </div>

    <?php if($errors->any()): ?>
        <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert','data' => ['type' => 'danger','title' => 'Data belum valid']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'danger','title' => 'Data belum valid']); ?>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>• <?php echo e($error); ?></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
    <?php endif; ?>

    <form action="<?php echo e(route("register")); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <label for="name">Nama</label>
        <input type="text" id="name" name="name" value="<?php echo e(old("name")); ?>" placeholder="Nama lengkap petugas" required autofocus>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo e(old("email")); ?>" placeholder="petugas@contoh.go.id" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password">

        <label for="password_confirmation">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password">

        <button type="submit" class="btn btn-primary btn-block">Register</button>
    </form>

    <p class="hint" style="margin-top: 14px; text-align: center;">
        Sudah punya akun? <a href="<?php echo e(route("login")); ?>" style="color:#1a6ee8;font-weight:600;">Login</a>
    </p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\PABW\TugasPraktikumM7LaporBanjir\TugasPraktikumM7LaporBanjir\resources\views/auth/register.blade.php ENDPATH**/ ?>