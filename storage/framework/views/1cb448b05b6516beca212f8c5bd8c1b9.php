<div class="my-2">
    <?php if(session()->has('error')): ?>
        <p class="text-center alert alert-danger"><?php echo e(session()->get('error')); ?></p>
    <?php endif; ?>
</div>
<?php /**PATH D:\Laravel related\laravel parmicy project\resources\views\admin\error.blade.php ENDPATH**/ ?>