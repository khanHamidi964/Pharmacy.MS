

<?php $__env->startSection('content'); ?>
	<div class="content-wrapper">
		<div class="page-header">
			<h3 class="page-title"> Add New Supplier </h3>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?php echo e(route('admin.suppliers')); ?>">Suppliers</a></li>
					<li class="breadcrumb-item active" aria-current="page">add supplier</li>
				</ol>
			</nav>
		</div>
		<div class="row">
			<div class="col-md-12 grid-margin stretch-card">
				<div class="card">
					<div class="card-body">
						<form class="forms-sample" method="POST" action="<?php echo e(route('admin.supplier.store')); ?>">
							<?php echo csrf_field(); ?>
							<div class="form-group">
								<label for="supplier_name">Supplier Name <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="supplier_name" placeholder="Supplier name"
									name='supplier_name' value="<?php echo e(old('supplier_name')); ?>">
								<?php $__errorArgs = ['supplier_name'];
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
								<label for="supplier_email">Supplier Email <span class="text-danger"> *</span></label>
								<input type="email" class="form-control" id="supplier_email" placeholder="Supplier email"
									name='supplier_email' value="<?php echo e(old('supplier_email')); ?>">
								<?php $__errorArgs = ['supplier_email'];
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
								<label for="supplier_contact">Supplier Contact <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="supplier_contact" placeholder="Supplier contact"
									name='supplier_contact' value="<?php echo e(old('supplier_contact')); ?>">
								<?php $__errorArgs = ['supplier_contact'];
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
								<label for="supplier_address">Supplier Address</label>
								<input type="text" class="form-control" id="supplier_address" placeholder="Supplier address"
									name='supplier_address' value="<?php echo e(old('supplier_address')); ?>">
								<?php $__errorArgs = ['supplier_address'];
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

							<button type="submit" class="btn btn-primary mr-2">Add</button>
							<a class="btn btn-danger" href="<?php echo e(route('admin.suppliers')); ?>">Cancel</a>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel related\laravel parmicy project\resources\views\admin\suppliers\add.blade.php ENDPATH**/ ?>