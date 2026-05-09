<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title"> Edit Medicine </h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('admin.medicines')); ?>">Medicines</a></li>
                <li class="breadcrumb-item active" aria-current="page">edit medicine</li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form class="forms-sample" method="POST" action="<?php echo e(route('admin.medicine.update')); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="medicine_id" value="<?php echo e($medicine->id); ?>">
                        <div class="form-group">
                            <label for="exampleInputUsername1">name <span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" id="exampleInputUsername1" placeholder="name"
                                name="name" value="<?php echo e($medicine->name); ?>">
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
                            <label for="Packing">Packing <span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" id="Packing" placeholder="Packing" name='packing'
                                value="<?php echo e($medicine->packing); ?>">
                            <?php $__errorArgs = ['packing'];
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
                            <label for="GenericName">Generic Name <span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" id="GenericName" placeholder="Generic Name"
                                name="generic_name" value="<?php echo e($medicine->generic_name); ?>">
                            <?php $__errorArgs = ['generic_name'];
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
                            <label for="SupplierName">Supplier Name <span class="text-danger"> *</span> <span
                                    class="text-danger">
                                    *</span></label>
                            <input type="text" class="form-control" id="SupplierName" placeholder="Doctor Name"
                                name="supplier_name" value="<?php echo e($medicine->supplier_name); ?>">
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

                        <button type="submit" class="btn btn-primary mr-2">Update</button>
                        <a class="btn btn-danger" href="<?php echo e(route('admin.medicines')); ?>">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel related\laravel parmicy project\resources\views\admin\medicines\edit.blade.php ENDPATH**/ ?>