<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">Customers </h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Customers</a></li>
                <li class="breadcrumb-item active" aria-current="page">customers data</li>
            </ol>
        </nav>
    </div>
    <div class="row">

        <div class="col-lg-12 grid-margin stretch-card">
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
                    <h4 class="card-title">Customers table</h4>

                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="<?php echo e(route('admin.customer.add')); ?>" class="btn btn-primary">Add new Customer</a>
                        </div>
                        <div class="d-flex justify-content-end">

                            <input type="text" placeholder=" search " class="form-control shadow-none"
                                id="searchInput">

                        </div>
                    </div>
                    </p>
                    <div class="table-responsive">
                        <table class="table table-dark text-center" id="myTable">
                            <thead>
                                <tr>
                                    <th> ID </th>
                                    <th>Name </th>
                                    <th> Contact Number </th>
                                    <th> Address </th>
                                    <th> Doctor Name </th>
                                    <th> Doctor Address </th>
                                    <th> Created At </th>

                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td> <?php echo $customer->id; ?> </td>
                                    <td> <?php echo $customer->name; ?> </td>
                                    <td> <?php echo $customer->contact_number; ?> </td>
                                    <td> <?php echo $customer->address; ?> </td>
                                    <td> <?php echo $customer->doctor_name; ?> </td>
                                    <td> <?php echo $customer->doctor_address; ?> </td>
                                    <td> <?php echo $customer->created_at; ?> </td>

                                    <td class="d-flex ">
                                        <form action="<?php echo e(route('admin.customer.delete')); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <input type="hidden" value="<?php echo e($customer->id); ?>" name="customer_id">
                                            <div class="btn btn-danger delete"> <i class="mdi mdi-trash-can f"></i>
                                            </div>
                                        </form>
                                        <a href="<?php echo e(route('admin.customer.edit', $customer->id)); ?>"
                                            class="btn btn-success mx-2"> <i class="mdi mdi-pencil"></i> </a>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        <?php echo e($customers->links('pagination::bootstrap-5')); ?>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.getElementById("searchInput").addEventListener("keyup", function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll("#myTable tr");

        for (let i = 1; i < rows.length; i++) {
            let column1 = rows[i].children[0].textContent.toLowerCase();
            let column2 = rows[i].children[1].textContent.toLowerCase();
            let column3 = rows[i].children[2].textContent.toLowerCase();
            let column4 = rows[i].children[3].textContent.toLowerCase();
            let column5 = rows[i].children[3].textContent.toLowerCase();

            if (
                column1.includes(filter) ||
                column2.includes(filter) ||
                column3.includes(filter) ||
                column4.includes(filter) ||
                column5.includes(filter)
            ) {
                rows[i].style.display = "";
            } else {
                rows[i].style.display = "none";
            }
        }
    });
</script>
<script>
    $(function(e) {
        $(document).on("click", '.delete', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            Swal.fire({
                title: '<h2 style="color:black;">Are you sure?</h2>',

                text: "Do you want to delete this customer?",
                icon: "warning",
                background: "rgb(255, 239, 169)", // 👈 change color here
                showCancelButton: true,
                confirmButtonText: "Yes",
                cancelButtonText: "No",
                confirmButtonColor: "#cd3535"
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        })
    })
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel related\laravel parmicy project\resources\views\admin\customers\list.blade.php ENDPATH**/ ?>