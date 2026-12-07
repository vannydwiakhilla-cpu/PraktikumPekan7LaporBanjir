<?php $__env->startSection("title", "Login Petugas"); ?>
<?php $__env->startSection("heading", "Login Petugas"); ?>

<?php $__env->startSection("content"); ?>
<div class="panel" style="max-width: 460px;">
    <div class="panel-heading">
        <div class="heading-icon">🔐</div>
        <div>
            <h1>Login Petugas</h1>
            <p>Masuk untuk mengelola laporan banjir</p>
        </div>
    </div>

    <?php if($errors->any()): ?>
        <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert','data' => ['type' => 'danger','title' => 'Login gagal']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'danger','title' => 'Login gagal']); ?>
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

    <form action="<?php echo e(route("login")); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo e(old("email")); ?>" placeholder="petugas@contoh.go.id" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">

        <label class="check"><input type="checkbox" name="remember" value="1"> Remember Me</label>

        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>

    <p class="hint" style="margin-top: 14px; text-align: center;">
        Belum punya akun? <a href="<?php echo e(route("register")); ?>" style="color:#1a6ee8;font-weight:600;">Register</a>
    </p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\PABW\TugasPraktikumM7LaporBanjir\TugasPraktikumM7LaporBanjir\resources\views/auth/login.blade.php ENDPATH**/ ?>