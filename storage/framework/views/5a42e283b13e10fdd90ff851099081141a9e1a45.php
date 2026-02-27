<?php $__env->startSection('content'); ?>
<div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
    <div class="kt-portlet">
        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
                <h3 class="kt-portlet__head-title">
                    Настройки антиминуса
                </h3>
            </div>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success text-center">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <form class="kt-form" method="POST" action="<?php echo e(route('admin.antiminus.save')); ?>">
            <?php echo csrf_field(); ?>
            <div class="kt-portlet__body">
                <div class="form-group row">
                    <label class="col-2 col-form-label">Bank Dice</label>
                    <div class="col-4">
                        <input type="text" class="form-control" name="bank_dice" value="<?php echo e($profit->bank_dice ?? 0); ?>">
                    </div>
                    <label class="col-2 col-form-label">Earn Dice</label>
                    <div class="col-4">
                        <input type="text" class="form-control" name="earn_dice" value="<?php echo e($profit->earn_dice ?? 0); ?>">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-2 col-form-label">Bank Mines</label>
                    <div class="col-4">
                        <input type="text" class="form-control" name="bank_mines" value="<?php echo e($profit->bank_mines ?? 0); ?>">
                    </div>
                    <label class="col-2 col-form-label">Earn Mines</label>
                    <div class="col-4">
                        <input type="text" class="form-control" name="earn_mines" value="<?php echo e($profit->earn_mines ?? 0); ?>">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-2 col-form-label">Bank Bubbles</label>
                    <div class="col-4">
                        <input type="text" class="form-control" name="bank_bubbles" value="<?php echo e($profit->bank_bubbles ?? 0); ?>">
                    </div>
                    <label class="col-2 col-form-label">Earn Bubbles</label>
                    <div class="col-4">
                        <input type="text" class="form-control" name="earn_bubbles" value="<?php echo e($profit->earn_bubbles ?? 0); ?>">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-2 col-form-label">Bank Wheel</label>
                    <div class="col-4">
                        <input type="text" class="form-control" name="bank_wheel" value="<?php echo e($profit->bank_wheel ?? 0); ?>">
                    </div>
                    <label class="col-2 col-form-label">Комиссия</label>
                    <div class="col-4">
                        <input type="text" class="form-control" name="comission" value="<?php echo e($profit->comission ?? 0); ?>">
                    </div>
                </div>
            </div>

            <div class="kt-portlet__foot">
                <div class="kt-form__actions">
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/casino1/resources/views/admin/antiminus.blade.php ENDPATH**/ ?>