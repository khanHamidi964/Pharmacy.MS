<?php $__env->startSection('content'); ?>
<div class="card col-lg-4 mx-auto">
      <?php if(session()->has('error')): ?>
        <div class="d-flex justify-content-end" id="">
          <div class="text-center alert alert-warning" id="message"><?php echo e(session()->get('error')); ?>

            <span class="text-danger"
              onclick="document.getElementById('message').style.display = 'none'; "
              style="cursor: pointer; margin-left:10px; font-size:18px" class="ml-4 "> X</span>
          </div>
        </div>
        <?php endif; ?>
    <div class="card-body px-5 py-5">
        <h3 class="card-title text-center mb-3">Login in Pharmacy.M.S</h3>
        <hr>

      
        <form method="POST" action="<?php echo e(route('check.login.user')); ?>">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label>Email *</label>
                <input type="text" class="form-control p_input" name="email" value="<?php echo e(old('email')); ?>">
            </div>
              <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="text-danger"> <?php echo e($message); ?> </div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
           
            <div class="form-group">
                <label>Password *</label>
                <input type="text" class="form-control p_input" name="password">
            </div>
              <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="text-danger"> <?php echo e($message); ?> </div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <div class="form-group d-flex align-items-center justify-content-between">
                <div class="form-check">
                    <label class="form-check-label">
                        <input type="checkbox" class="form-check-input"> Remember me </label>
                </div>
                <a href="<?php echo e(route('forgot.password')); ?>" class="forgot-pass">Forgot password</a>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary btn-block enter-btn">Login</button>
            </div>
            <div class="d-flex">
                <button class="btn btn-facebook mr-2 col">
                    <i class="mdi mdi-facebook"></i> Facebook </button>
                <button class="btn btn-google col">
                    <i class="mdi mdi-google-plus"></i> Google plus </button>
            </div>
            
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel related\laravel parmicy project\resources\views\auth\login.blade.php ENDPATH**/ ?>