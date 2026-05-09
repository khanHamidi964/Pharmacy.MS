<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title"> Edit Customer </h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('admin.customers')); ?>">Customers</a></li>
                <li class="breadcrumb-item active" aria-current="page">edit customer</li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form class="forms-sample" method="POST" action="<?php echo e(route('admin.customer.update')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <label for="exampleInputUsername1">name <span class="text-danger"> *</span></label>
                            <input type="hidden" name="customer_id" value="<?php echo e($customer->id); ?>">
                            <input type="text" class="form-control" id="exampleInputUsername1" placeholder="name"
                                name="name" value="<?php echo e($customer->name); ?>">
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
                            <label for="exampleInputEmail1">Contact Number <span class="text-danger"> *</span></label>
                            <input type="number" class="form-control" id="exampleInputEmail1"
                                placeholder="Contact number" name="contact_number" value="<?php echo e($customer->contact_number); ?>">
                            <?php $__errorArgs = ['contact_number'];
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
                            <label for="exampleInputAddress">Address</label>
                            <input type="text" class="form-control" id="exampleInputAddress" placeholder="Address"
                                name='address' value="<?php echo e($customer->address); ?>">
                        </div>

                        <div class="form-group">
                            <label for="exampleInputConfirmDname">Doctor Name <span class="text-danger">
                                    *</span></label>
                            <input type="text" class="form-control" id="exampleInputConfirmDname"
                                placeholder="Doctor Name" name="doctor_name" value="<?php echo e($customer->doctor_name); ?>">
                            <?php $__errorArgs = ['doctor_name'];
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
                            <label for="exampleInputConfirmDAddress">Doctor Address </label>
                            <input type="text" class="form-control" id="exampleInputConfirmDAddress"
                                placeholder="Doctor Address" name="doctor_address" value="<?php echo e($customer->doctor_address); ?>">
                        </div>



                        <button type="submit" class="btn btn-primary mr-2">Update</button>
                        <a class="btn btn-danger" href="<?php echo e(route('admin.customers')); ?>">Cancel</a>
                    </form>
                </div>
            </div>
        </div>


    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel related\laravel parmicy project\resources\views/admin/customers/edit.blade.php ENDPATH**/ ?>