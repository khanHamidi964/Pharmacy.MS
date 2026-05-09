

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
  <div class="page-header">
    <h3 class="page-title">Purchases </h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.purchases')); ?>">Purchases</a></li>
        <li class="breadcrumb-item active" aria-current="page">Parchases data</li>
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
          <h4 class="card-title">Purchases table</h4>
          <div class="d-flex justify-content-between">
            <div>
              <a href="<?php echo e(route('admin.purchase.add')); ?>" class="btn btn-primary">Add new purchase</a>
            </div>
            <div class="d-flex justify-content-end">
              <form action="">
                <input type="text" placeholder=" search " class="form-control shadow-none"
                  id="searchInput">
              </form>
            </div>
          </div>
          </p>
          <div class="table-responsive">
            <table class="table table-dark text-center" id="myTable">
              <thead>
                <tr>
                  <th> ID </th>
                  <th> Supplier Name </th>
                  <th> Invoice Id</th>
                  <th> Voucher Number </th>
                  <th> Purchase Date </th>
                  <th> Total Amount </th>
                  <th> Payment Status </th>
                  <th> Created At </th>
                  <th> Action </th>
                </tr>
              </thead>
              <tbody>
                <?php $__currentLoopData = $purchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $purchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td> <?php echo $purchase->id; ?> </td>
                  <td> <?php echo $purchase->supplierName->supplier_name; ?> </td>
                  <td> <?php echo $purchase->invoice_id; ?> </td>
                  <td> <?php echo $purchase->voucher_number; ?> </td>
                  <td> <?php echo $purchase->purchase_date; ?> </td>
                  <td> <?php echo $purchase->total_amount; ?> </td>
                  <td> <?php if($purchase->payment_status ==1): ?>
                    <span class="bg-primary p-2 text-white mx-2 text-center justify-content-center d-flex">Pandding</span>
                    <?php elseif($purchase->payment_status == 2): ?>
                    <span class="bg-success p-2 text-white mx-2 text-center justify-content-center d-flex">
                       Accept
                    </span>
                    <?php elseif($purchase->payment_status ==3): ?>
                    <span class="bg-danger p-2 text-white mx-2 text-center justify-content-center d-flex" >Concel</span>
                  <?php endif; ?> </td>
                  <td> <?php echo $purchase->created_at; ?> </td>

                  <td class="d-flex ">
                    <form action="<?php echo e(route('admin.purchase.delete')); ?>" method="POST">
                      <?php echo csrf_field(); ?>
                      <?php echo method_field('DELETE'); ?>
                      <input type="hidden" value="<?php echo e($purchase->id); ?>" name="purchase_id">
                      <div class="btn btn-danger delete"> <i class="mdi mdi-trash-can f"></i>
                      </div>
                    </form>
                    <a href="<?php echo e(route('admin.purchase.edit', $purchase->id)); ?>"
                      class="btn btn-success mx-2"> <i class="mdi mdi-pencil"></i> </a>
                  </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

              </tbody>
            </table>
          </div>
          <div class="mt-4">
            <?php echo e($purchases->links('pagination::bootstrap-5')); ?>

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
            let column6 = rows[i].children[3].textContent.toLowerCase();
            let column7 = rows[i].children[3].textContent.toLowerCase();

            if (
                column1.includes(filter) ||
                column2.includes(filter) ||
                column3.includes(filter) ||
                column4.includes(filter) ||
                column5.includes(filter) ||
                column6.includes(filter) ||
                column7.includes(filter) 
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
        title: '<h2 style="color:white;">Are you sure?</h2>',
        text: "Do you want to delete this purchase?",
        icon: "warning",
        background: "gray", // 👈 change color here
        showCancelButton: true,
        confirmButtonText: "Yes",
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
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel related\laravel parmicy project\resources\views\admin\purchases\list.blade.php ENDPATH**/ ?>