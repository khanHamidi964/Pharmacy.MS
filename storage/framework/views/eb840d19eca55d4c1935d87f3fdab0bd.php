

<?php $__env->startSection('content'); ?>
	<div class="content-wrapper">
		<div class="page-header">
			<h3 class="page-title"> Edit Invoice </h3>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?php echo e(route('admin.invoices')); ?>">Invoices</a></li>
					<li class="breadcrumb-item active" aria-current="page">edit invoice</li>
				</ol>
			</nav>
		</div>
		<div class="row">
			<div class="col-md-12 grid-margin stretch-card">
				<div class="card">
					<div class="card-body">
						<form class="forms-sample" method="POST" action="<?php echo e(route('admin.invoice.update')); ?>">
							<?php echo csrf_field(); ?>
              <input type="hidden" value="<?php echo e($invoice->id); ?>" name="invoice_id">
              <div class="form-group">
								<label for="customer_id">Customer Name <span class="text-danger"> *</span></label>
								<select name="customer_id" id="customerSelect" class="form-control">
                  <option value="">Select the custoemr</option>
                  <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($customer->id); ?>" <?php if($customer->id == $invoice->customer_id): ?> selected <?php endif; ?>   ><?php echo e($customer->name); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
								<?php $__errorArgs = ['customer_id'];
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
								<label for="net_total">Net Total <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="net_total" placeholder="Net Total"
									name='net_total' value=" <?php echo e($invoice->net_total); ?> ">
								<?php $__errorArgs = ['net_total'];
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
								<label for="invoice_date">Invoice Date <span class="text-danger"> *</span></label>
								<input type="date" class="form-control" id="invoice_date" placeholder="invlice date"
									name='invoice_date' value="<?php echo e($invoice->invoice_date); ?>">
								<?php $__errorArgs = ['invoice_date'];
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
								<label for="total_amount">Total Amount <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="total_amount" placeholder="Total Amount"
									name='total_amount' value="<?php echo e($invoice->total_amount); ?>">
								<?php $__errorArgs = ['total_amount'];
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
								<label for="total_discount">Total discount <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="total_discount" placeholder="Total Discount"
									name='total_discount' value="<?php echo e($invoice->total_discount); ?>">
								<?php $__errorArgs = ['total_discount'];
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
							<a class="btn btn-danger" href="<?php echo e(route('admin.invoices')); ?>">Cancel</a>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>
$(document).ready(function() {
    $('#customerSelect').select2({
        placeholder: "Search customer...",
        allowClear: true
    });
});
</script>


<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel related\laravel parmicy project\resources\views\admin\invoices\edit.blade.php ENDPATH**/ ?>