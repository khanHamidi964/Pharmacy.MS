<?php $__env->startSection('content'); ?>

<div class="content-wrapper">
   
    <div class="row">
        <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <div class="d-flex align-items-center align-self-start">
                                <h3 class="mb-0">Customers</h3>
                                
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="icon icon-box-success ">
                                <span class=""> <i class="mdi mdi-account-multiple"></i> </span>
                            </div>
                        </div>
                    </div>
                    <h6 class="text-start "><?php echo e($customers); ?></h6>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <div class="d-flex align-items-center align-self-start">
                                <h3 class="mb-0">Medicines</h3>
                                
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="icon icon-box-warning ">
                                <span class=""> <i class="mdi mdi-medium"></i> </span>
                            </div>
                        </div>
                    </div>
                    <h6 class="text-start "><?php echo e($medicines); ?></h6>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <div class="d-flex align-items-center align-self-start">
                                <h3 class="mb-0">Medicines Stock</h3>
                                
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="icon icon-box-danger ">
                                <span class=""> <i class="mdi mdi-shopping"></i> </span>
                            </div>
                        </div>
                    </div>
                    <h6 class="text-start "><?php echo e($medicines_stock); ?></h6>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <div class="d-flex align-items-center align-self-start">
                                <h3 class="mb-0">Suppliers </h3>
                                
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="icon icon-box-primary ">
                                <span class=""> <i class="mdi mdi-account-multiple"></i> </span>
                            </div>
                        </div>
                    </div>
                    <h6 class="text-start "><?php echo e($suppliers); ?></h6>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <div class="d-flex align-items-center align-self-start">
                                <h3 class="mb-0">Invoices</h3>
                                
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="icon icon-box-info ">
                                <span class=""> <i class="mdi mdi-book-plus"></i> </span>
                            </div>
                        </div>
                    </div>
                    <h6 class="text-start "><?php echo e($invoices); ?></h6>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <div class="d-flex align-items-center align-self-start">
                                <h3 class="mb-0">Purchases</h3>
                                
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="icon icon-box-success ">
                                <span class=""> <i class="mdi mdi-currency-eur"></i> </span>
                            </div>
                        </div>
                    </div>
                    <h6 class="text-start "><?php echo e($purchases); ?></h6>
                </div>
            </div>
        </div>
       



       
    </div>
   
</div>

<!-- content-wrapper ends -->
<!-- partial:partials/_footer.html -->

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel related\laravel parmicy project\resources\views/admin/dashboard/list.blade.php ENDPATH**/ ?>