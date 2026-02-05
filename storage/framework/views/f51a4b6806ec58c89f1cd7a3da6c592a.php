<style>
    .puja-brodcast-btn {
    background: gold;
    box-shadow: 0 2px 3px #ffd70080;
    font-size: 15px;
    font-weight: 600;
    border-radius: 40px;
    padding: 2px 20px;
    margin: 0 5px;
    white-space: nowrap;
    position: relative;
    color: black;
}
.blinking-text {
    font-size: 12px;
    top: -7px;
    right: -5px;
    position: absolute;
    animation: blink 1s step-start infinite;
    color: #ff0000;
}

@keyframes blink {
    50% {
        opacity: 0;
    }
}
@media (min-width: 1199px) {
    .container {
        max-width: 1300px !important;
    }
}
.inpage table td {
    white-space: unset !important;
}
</style>
<?php $__env->startSection('content'); ?>
<div class="pt-1 pb-1 bg-red d-none d-md-block astroway-breadcrumb">
    <div class="container">
        <div class="row afterLoginDisplay">
            <div class="col-md-12 d-flex align-items-center">
                <span style="text-transform: capitalize; ">
                    <span class="text-white breadcrumbs">
                        <a href="<?php echo e(route('front.astrologerindex')); ?>" style="color:white;text-decoration:none">
                            <i class="fa fa-home font-18"></i>
                        </a>
                        <i class="fa fa-chevron-right"></i> <a href="<?php echo e(route('front.getAstrologerChat')); ?>"
                            style="color:white;text-decoration:none">My Puja List</a>
                    </span>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <div class="inpage">
                <div class="table-responsive" id="walletTransactionTable">
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="text-center">User Name</th>
                                    <th class="text-center" style="width:22% !important;">Puja Name</th>
                                    <th class="text-center">Puja Earning</th>
                                    <th class="text-center">Package Details</th>
                                     <th class="text-center">Puja Broadcast Link</th>
                                     <th class="text-center">Puja Date</th>
                                     <th class="text-center">Puja Duration</th>
                                </tr>
                            </thead>
                            <tbody>
                           <?php if($astrologerPujaList->isEmpty()): ?>
                                    <tr>
                                        <td class="text-center" colspan="6">
                                            <p>No Puja Found</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                <?php $__currentLoopData = $astrologerPujaList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pujadata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(!empty($pujadata)): ?>
                                        <tr>
                                            <td class="text-center">
                                                <div>
                                                    <p><?php echo e($pujadata->address_name ?? '--'); ?></p>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div>
                                                    <span><?php echo e($pujadata->puja_name); ?></span>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span>(+) <?php echo e($currency->value); ?><?php echo e(number_format($pujadata->astrologerCommission,2)); ?></span>
                                            </td>
                                            <td class="text-center" style="cursor:pointer;">
                                                <a class="color-red" data-toggle="modal" data-target="#packageDetailsModal"
                                                    data-package="<?php echo e(json_encode($pujadata->package)); ?>">
                                                    <?php echo e(($pujadata->package->title) ?? '---'); ?>

                                                </a>
                                            </td>
                                            <td class="text-center"><?php echo $pujadata->Pujabroadcast(astroauthcheck()['astrologerId']); ?></td>
                                             <td class="text-center">
                                                 <?php
                                                    // Assuming $pujadata->puja_start_datetime and $pujadata->puja_end_datetime are in the format 'Y-m-d H:i:s'
                                                    $startDateTime = \Carbon\Carbon::parse($pujadata->puja_start_datetime);
                                                    $endDateTime = \Carbon\Carbon::parse($pujadata->puja_end_datetime);
                                                ?>
                                                <?php echo e($startDateTime->format('d M Y H:i')); ?>

                                            </td>
                                            <td class="text-center"><?php echo e($pujadata->puja_duration); ?> mins</td>

                                        </tr>
                                        <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="packageDetailsModal" tabindex="-1" role="dialog" aria-labelledby="packageDetailsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="packageDetailsModalLabel">Package Details</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Package details will be injected here -->
                <div id="packageDetailsContent" class="p-3"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
$(document).ready(function() {
    $('a[data-toggle="modal"]').click(function() {

        var packageData = $(this).data('package');

        var content = '<p><strong>Package Name :</strong>'  + packageData.title + '</p>';
        content += '<p><strong>Price:</strong> <?php echo e($currency->value); ?>  '  + packageData.package_price + '</p>';
        content += '<p><strong>For:</strong> '  + packageData.person + ' persons</p>';
        content += '<p><strong>Description:</strong></p><ul>';

        // Loop through the description array and add items to the list
        packageData.description.forEach(function(desc) {
            content += '<li>' + desc + '</li>';
        });

        content += '</ul>';

        // Inject the content into the modal
        $('#packageDetailsContent').html(content);
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.astrologers.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/1555706.cloudwaysapps.com/vvpqrrjugk/public_html/resources/views/frontend/astrologers/pages/puja-list.blade.php ENDPATH**/ ?>