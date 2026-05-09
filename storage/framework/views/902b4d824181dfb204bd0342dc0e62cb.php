<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">Medicines </h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('admin.medicines')); ?>">Medicines</a></li>
                <li class="breadcrumb-item active" aria-current="page">medicines data</li>
            </ol>
        </nav>
    </div>
    <div class="row">

        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <?php if(session()->has('success')): ?>
                <div class="d-flex justify-content-end" id="">
                    <div class="text-center alert alert-success" id="message"><?php echo e(session()->get('success')); ?>

                        <span class="text-danger" onclick="document.getElementById('message').style.display = 'none'; "
                            style="cursor: pointer; margin-left:10px; font-size:18px" class="ml-4 "> X</span>
                    </div>
                </div>
                <?php endif; ?>
                <div class="card-body">
                    <h4 class="card-title">Medicines table</h4>

                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="<?php echo e(route('admin.medicine.add')); ?>" class="btn btn-primary">Add new medicine</a>
                        </div>
                        <div class="d-flex justify-content-end">
                            <form action="">
                                <input type="text" placeholder=" search " class="form-control shadow-none" id="searchInput">

                            </form>
                        </div>
                    </div>
                    </p>
                    <div class="table-responsive">
                        <table class="table table-dark text-center" id="myTable">
                            <thead>
                                <tr>
                                    <th> ID </th>
                                    <th>Name </th>
                                    <th>Packing </th>
                                    <th> Generic Name </th>
                                    <th> Supplier Name </th>
                                    <th> Created At </th>
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td> <?php echo $medicine->id; ?> </td>
                                    <td> <?php echo $medicine->name; ?> </td>
                                    <td> <?php echo $medicine->packing; ?> </td>
                                    <td> <?php echo $medicine->generic_name; ?> </td>
                                    <td> <?php echo $medicine->supplier_name; ?> </td>
                                    <td> <?php echo $medicine->created_at; ?> </td>

                                    <td class="d-flex ">
                                        <form action="<?php echo e(route('admin.medicine.delete')); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <input type="hidden" value="<?php echo e($medicine->id); ?>" name="medicine_id">
                                            <div class="btn btn-danger delete"> <i class="mdi mdi-trash-can f"></i>
                                            </div>
                                        </form>
                                        <a href="<?php echo e(route('admin.medicine.edit', $medicine->id)); ?>"
                                            class="btn btn-success mx-2"> <i class="mdi mdi-pencil"></i> </a>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </tbody>
                        </table>
                    </div>
                   
                </div>
            </div>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script>
    document.getElementById("searchInput").addEventListener("keyup", function () {
  let filter = this.value.toLowerCase();
  let rows = document.querySelectorAll("#myTable tr");

  for (let i = 1; i < rows.length; i++) {
    let name = rows[i].children[0].textContent.toLowerCase();
    let packing = rows[i].children[1].textContent.toLowerCase();
    let generic = rows[i].children[2].textContent.toLowerCase();
    let supplier = rows[i].children[3].textContent.toLowerCase();

    if (
      name.includes(filter) ||
      packing.includes(filter) ||
      generic.includes(filter) ||
      supplier.includes(filter)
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

            text: "Do you want to delete this Medicine?",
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

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel related\laravel parmicy project\resources\views/admin/medicines/list.blade.php ENDPATH**/ ?>