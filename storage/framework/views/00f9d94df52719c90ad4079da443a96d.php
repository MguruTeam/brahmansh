<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h2 class="text-center mb-4">Profile Boost History</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Chat Commission</th>
                    <th>Call Commission</th>
                    <th>Video Call Commission</th>
                    <th>Bootsted Date</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $profileBoostHistory['recordList']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($index + 1); ?></td>
                    <td><?php echo e($data['chat_commission']); ?>%</td>
                    <td><?php echo e($data['call_commission']); ?>%</td>
                    <td><?php echo e($data['video_call_commission']); ?>%</td>
                    <td><?php echo e(date('d M Y h:i A', strtotime($data['boosted_datetime']))); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5">No data found</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.astrologers.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/1555706.cloudwaysapps.com/vvpqrrjugk/public_html/resources/views/frontend/astrologers/pages/profile-boost.blade.php ENDPATH**/ ?>