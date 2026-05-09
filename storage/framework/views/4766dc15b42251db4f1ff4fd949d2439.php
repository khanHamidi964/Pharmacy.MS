

<?php $__env->startSection('content'); ?>
	<div class="content-wrapper">
		<div class="page-header">
			<h3 class="page-title"> Update Account </h3>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
					<li class="breadcrumb-item active" aria-current="page">Account</li>
				</ol>
			</nav>
		</div>
		<div class="row">
			<div class="col-md-12 grid-margin stretch-card">
				<div class="card">
           <?php if(session()->has('success')): ?>
        <div class="d-flex justify-content-end" id="">
          <div class="text-center alert alert-success" id="message"><?php echo e(session()->get('success')); ?>

            <span class="text-danger"
              onclick="document.getElementById('message').style.display = 'none'; "
              style="cursor: pointer; margin-left:10px; font-size:18px" class="ml-4 "> X</span>
          </div>
        </div>
        <?php endif; ?>
					<div class="card-body">

						<form class="forms-sample" method="POST" action="<?php echo e(route('admin.change.account')); ?>" enctype="multipart/form-data">
							<div class="form-group">
                <?php echo csrf_field(); ?>
								<label for="name">Name <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="name" placeholder="Name"
									name='name' value="<?php echo e(Auth::user()->name); ?>">
								<?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
									<p class="text-danger"><?php echo e($message); ?></p>
								<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
							</div>
							
							<div class="form-group">
								<label for="email">Email <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="email" placeholder="Total Amount"
									name='email' value="<?php echo e(Auth::user()->email); ?>">
								<?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
									<p class="text-danger"><?php echo e($message); ?></p>
								<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
							</div>
              <div class="form-group">
								<label for="profile">Profile <span class="text-danger"> *</span></label>
								<input type="file" class="form-control" id="profile" placeholder="Total Amount"
									name='profile' >
								<?php $__errorArgs = ['profile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
									<p class="text-danger"><?php echo e($message); ?></p>
								<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

								
								
								<div class="mt-2">
									<img src="<?php echo e(asset('storage/profile/' . Auth::user()->profile)); ?>" alt="" width="200px">
								</div>
								
							</div>
              

							<button type="submit" class="btn btn-primary mr-2">Update</button>
							<a class="btn btn-danger" href="<?php echo e(route('admin.dashboard')); ?>">Cancel</a>
						</form>
					</div>
				</div>
			</div>
		</div>

    	<div class="row">
			<div class="col-md-12 grid-margin stretch-card">
				<div class="card">
           <?php if(session()->has('message')): ?>
        <div class="d-flex justify-content-end" id="">
          <div class="text-center alert alert-warning" id="message"><?php echo e(session()->get('message')); ?>

            <span class="text-danger"
              onclick="document.getElementById('message').style.display = 'none'; "
              style="cursor: pointer; margin-left:10px; font-size:18px" class="ml-4 "> X</span>
          </div>
        </div>
        <?php endif; ?>
					<div class="card-body">
						<form class="forms-sample" method="POST" action="<?php echo e(route('admin.user.change.password')); ?>">
							<div class="form-group">
                <?php echo csrf_field(); ?>
								<label for="current_password">Current Password <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="current_password" placeholder="Enter Current Password"
									name='current_password' value="<?php echo e(old('current_password')); ?>">
								<?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
									<p class="text-danger"><?php echo e($message); ?></p>
								<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
							</div>
							
							<div class="form-group">
								<label for="password">New Password <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="password" placeholder="Enter New Password"
									name='password' value="<?php echo e(old('password')); ?>">
								<?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
									<p class="text-danger"><?php echo e($message); ?></p>
								<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
							</div>
              <div class="form-group">
								<label for="confirm_password">Confirm Password <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="confirm_password" placeholder="Enter Confirm Passwore"
									name='password_confirmation' value="<?php echo e(old('confirm_password')); ?>">
								<?php $__errorArgs = ['confirm_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
									<p class="text-danger"><?php echo e($message); ?></p>
								<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
							</div>
              

							<button type="submit" class="btn btn-primary mr-2">Update</button>
							<a class="btn btn-danger" href="<?php echo e(route('admin.dashboard')); ?>">Cancel</a>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>



<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel related\laravel parmicy project\resources\views\admin\profile\account.blade.php ENDPATH**/ ?>