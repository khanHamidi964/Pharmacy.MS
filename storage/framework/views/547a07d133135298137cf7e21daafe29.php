

<?php $__env->startSection('content'); ?>
	<div class="content-wrapper">
		<div class="page-header">
			<h3 class="page-title"> Edit Purchase </h3>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?php echo e(route('admin.purchases')); ?>">Purchases</a></li>
					<li class="breadcrumb-item active" aria-current="page">edit Purchase</li>
				</ol>
			</nav>
		</div>
		<div class="row">
			<div class="col-md-12 grid-margin stretch-card">
				<div class="card">
					<div class="card-body">
						<form class="forms-sample" method="POST" action="<?php echo e(route('admin.purchase.update')); ?>">
							<?php echo csrf_field(); ?>
              <input type="hidden" name="purchase_id" value="<?php echo e($purchase->id); ?>">
              <div class="form-group">
								<label for="supplierSelect">Supplier Name <span class="text-danger"> *</span></label>
								<select name="supplier_id" id="supplierSelect" class="form-control">
                  <option value="">Select the supplier</option>
                  <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($supplier->id); ?>" <?php if($supplier->id == $purchase->supplier_id): ?>
                      selected
                    <?php endif; ?> ><?php echo e($supplier->supplier_name); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
								<?php $__errorArgs = ['supplier_id'];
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
								<label for="invoiceSelect">Invoice Name <span class="text-danger"> *</span></label>
								<select name="invoice_id" id="invoiceSelect" class="form-control">
                  <option value="">Select the id</option>
                  <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($invoice->id); ?>" 
                      <?php if($invoice->id == $purchase->invoice_id): ?>
                        selected
                      <?php endif; ?>  ><?php echo e($invoice->id); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
								<?php $__errorArgs = ['invoice_id'];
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
								<label for="voucher_number">Voucher number <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="voucher_number" placeholder="Voucher number"
									name='voucher_number' value="<?php echo e($purchase->voucher_number); ?>">
								<?php $__errorArgs = ['voucher_number'];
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
								<label for="purchase_date">Purchase Date <span class="text-danger"> *</span></label>
								<input type="date" class="form-control" id="purchase_date" placeholder="invlice date"
									name='purchase_date' value="<?php echo e($purchase->purchase_date); ?>">
								<?php $__errorArgs = ['purchase_date'];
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
									name='total_amount' value="<?php echo e($purchase->total_amount); ?>">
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
								<label for="payment_status">Payment status <span class="text-danger"> *</span></label>
                    <select name="payment_status" id="" class="form-control">
                      <option value="1" <?php if($purchase->payment_status == '1'): ?> selected <?php endif; ?>>Pandding</option>
                      <option value="2" <?php if($purchase->payment_status == '2'): ?> selected <?php endif; ?>>Accept</option>
                      <option value="3" <?php if($purchase->payment_status == '3'): ?> selected <?php endif; ?>>Concel</option>
                    </select>
								<?php $__errorArgs = ['payment_status'];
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

							<button type="submit" class="btn btn-primary mr-2">update</button>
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
    $('#supplierSelect').select2({
        placeholder: "Search supplier...",
        allowClear: true
    });
     $('#invoiceSelect').select2({
        placeholder: "Search invoice...",
        allowClear: true
    });
});
</script>


<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel related\laravel parmicy project\resources\views\admin\purchases\edit.blade.php ENDPATH**/ ?>