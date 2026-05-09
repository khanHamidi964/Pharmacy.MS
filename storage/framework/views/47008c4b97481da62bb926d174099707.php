

<?php $__env->startSection('content'); ?>
	<div class="content-wrapper">
		<div class="page-header">
			<h3 class="page-title"> Edit Medicine Stock</h3>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?php echo e(route('admin.medicines')); ?>">Medicines Stock</a></li>
					<li class="breadcrumb-item active" aria-current="page">edit medicine stock</li>
				</ol>
			</nav>
		</div>
		<div class="row">
			<div class="col-md-12 grid-margin stretch-card">
				<div class="card">
					<div class="card-body">
						<form class="forms-sample" method="POST" action="<?php echo e(route('admin.medicine.stock.update')); ?>">
							<?php echo csrf_field(); ?>
							<input type="hidden" value="<?php echo e($medicine_stock->id); ?>" name="medicine_stock_id">
							<div class="form-group">
								<label for="medicine_idFor">Medicine Id <span class="text-danger"> *</span></label>
								<select name="medicine_id" id="" class="form-control">
									<option value="">Select the medicine</option>
									<?php $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<option value="<?php echo e($medicine->id); ?>"
											<?php if( $medicine_stock->medicine_id == $medicine->id): ?> selected <?php endif; ?>><?php echo e($medicine->name); ?></option>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</select>
								<?php $__errorArgs = ['medicine_id'];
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
								<label for="batch_id">Batch_id <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="batch_id" placeholder="Batch_id"
									name='batch_id' value="<?php echo e($medicine_stock->batch_id); ?>">
								<?php $__errorArgs = ['batch_id'];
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
								<label for="expiry_date">Expiry Date <span class="text-danger"> *</span></label>
								<input type="date" class="form-control" id="expiry_date" placeholder="Expiry date"
									name="expiry_date" value="<?php echo e($medicine_stock->expiry_date); ?>">
								<?php $__errorArgs = ['expiry_date'];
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
								<label for="quantity">Quantity <span class="text-danger"> *</span> </label>
								<input type="number" class="form-control" id="quantity" placeholder="Quantity"
									name="quantity" value="<?php echo e($medicine_stock->quantity); ?>">
								<?php $__errorArgs = ['quantity'];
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
								<label for="mrp">MRP <span class="text-danger"> *</span> </label>
								<input type="text" class="form-control" id="mrp" placeholder="mrp" name="mrp"
									value="<?php echo e($medicine_stock->mrp); ?>">
								<?php $__errorArgs = ['mrp'];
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
								<label for="rate">Rate <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="rate" placeholder="rate" name="rate"
									value="<?php echo e($medicine_stock->rate); ?>">
								<?php $__errorArgs = ['rate'];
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
							<a class="btn btn-danger" href="<?php echo e(route('admin.medicines')); ?>">Cancel</a>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel related\laravel parmicy project\resources\views\admin\medicine_stock\edit.blade.php ENDPATH**/ ?>