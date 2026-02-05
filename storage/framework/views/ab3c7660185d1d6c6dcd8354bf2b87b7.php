

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h2 class="text-center mb-4">📅 My Appointments</h2>

    
    <div class="text-center mb-3">
        <a href="javascript:void(0)" class="btn btn-outline-secondary filter-btn" data-status="All">All</a>
        <a href="javascript:void(0)" class="btn btn-outline-danger filter-btn" data-status="Rejected">Rejected</a>
        <a href="javascript:void(0)" class="btn btn-outline-success filter-btn" data-status="Completed">Completed</a>
        <a href="javascript:void(0)" class="btn btn-outline-warning filter-btn" data-status="Pending">Missed </a>
    </div>

    
    <?php $__currentLoopData = ['success', 'error', 'warning', 'info']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(session($msg)): ?>
            <div class="alert alert-<?php echo e($msg); ?> alert-dismissible fade show text-center" role="alert">
                <?php echo e(session($msg)); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php if($appointments->count() > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center" id="appointmentsTable">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Astrologer</th>
                        <th>Status</th>
                        <th>Call Type</th>
                        <th>Schedule Date</th>
                        <th>Schedule Time</th>
                        <th>Call Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr data-status="<?php echo e($appointment->callStatus); ?>">
                            <td><?php echo e($index + 1); ?></td>
                            <td>
                                <img src="<?php echo e($appointment->profileImage ?? '/build/assets/images/person.png'); ?>" 
                                     class="rounded-circle me-2" 
                                     width="40" height="40" 
                                     alt="Astrologer">
                                <?php echo e($appointment->astrologerName); ?>

                            </td>
                            <td>
                                <span class="badge 
                                    <?php if($appointment->callStatus == 'Pending'): ?> bg-warning 
                                    <?php elseif($appointment->callStatus == 'Completed'): ?> bg-success 
                                    <?php elseif($appointment->callStatus == 'Rejected'): ?> bg-danger 
                                    <?php elseif($appointment->IsSchedule == 1): ?> bg-info 
                                    <?php else: ?> bg-secondary <?php endif; ?>">
                                    <?php echo e($appointment->IsSchedule == 1 ? 'Scheduled' : $appointment->callStatus); ?>

                                </span>
                            </td>
                            <td><?php echo e($appointment->call_type == 10 ? 'Audio Call' : 'Video Call'); ?></td>
                            <td><?php echo e($appointment->schedule_date ?? '-'); ?></td>
                            <td><?php echo e($appointment->schedule_time ?? '-'); ?></td>
                            <td><?php echo e($appointment->callStatus ?? '-'); ?></td>
                            <td>
                                <form action="<?php echo e(route('appointment.delete', $appointment->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-danger">Cancel</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            No appointments found.
        </div>
    <?php endif; ?>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.filter-btn');
    const rows = document.querySelectorAll('#appointmentsTable tbody tr');

    buttons.forEach(btn => {
        btn.addEventListener('click', function() {
            const status = this.dataset.status;

            rows.forEach(row => {
                if (status === 'All' || row.dataset.status === status) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.astrologers.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/1555706.cloudwaysapps.com/vvpqrrjugk/public_html/resources/views/frontend/astrologers/pages/astro-appointments.blade.php ENDPATH**/ ?>