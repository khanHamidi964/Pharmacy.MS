<?php


$logo_name = App\Models\LogoName::get()->first();


?>


<?php $__env->startSection('content'); ?>
<div class="card col-lg-4 mx-auto">
    <?php echo $__env->make('admin.error', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="card-body px-5 py-5">
        <div class="d-flex justify-content-center">
            <img src="<?php echo e(asset('storage/logo/' . $logo_name->logo)); ?>" alt="" width="150px">
        </div>
        <h3 class="card-title text-center mb-3">Forgot Password</h3>
        <hr>
        <form method="POST" action="<?php echo e(route('forgot.password.reset')); ?>">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label>Email *</label>
                <input type="text" class="form-control p_input" name="email" value="<?php echo e(old('email')); ?>">
            </div>

            <div class="form-group  align-items-center justify-content-between">

                Login? <a href="<?php echo e(route('user.login')); ?>" class="forgot-pass">Login Account </a>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary btn-block enter-btn">forgot</button>
            </div>


        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel related\laravel parmicy project\resources\views/auth/forgot.blade.php ENDPATH**/ ?>