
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
                            <i class="fa fa-chevron-right"></i> <a href="<?php echo e(route('front.astrologers.puja-list')); ?>"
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
                    <div class="text-left pb-md-4 pb-2">
                        <h1 class="h2 font-weight-bold colorblack">My Pujas</h1>
                        <p>Check your pujas from here.</p>
                    </div>

                    <div class="table-responsive" id="walletTransactionTable">
                        <div class="row pt-1 pb-3" id="historydate">
                            <div class="col-md-12 d-flex justify-content-between align-items-center">
                                <h3 class="font16 font-weight-bold mb-0">Puja List</h3>
                                <a href="<?php echo e(route('front.astrologers.create-puja')); ?>" class="btn btn-sm btn-report" title="Create Puja">
                                    Add Puja
                                </a>
                            </div>
                        </div>
                        
                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Puja Title</th>
                                        <th>Puja Image</th>
                                        <th>Puja Price</th>
                                        <th>Puja Place</th>
                                        <th>Puja Start Date</th>
                                        <th>Puja Duration</th>
                                        <th>Status</th>
                                        <th class="text-center">Action</th> 
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php $__currentLoopData = $pujas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $puja): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(!empty($puja)): ?>
                                            <tr>
                                                <td>
                                                    <?php echo e($puja->puja_title); ?>

                                                </td>
                                                <td>
                                                    <?php
                                                         $firstImage = $puja->puja_images[0] ?? null;
                                                    ?>
                                                   <img src="/<?php echo e($firstImage); ?>" alt="" height="40" width="35">
                                                </td>

                                                <td>
                                                   <?php echo e($currency->value); ?><?php echo e($puja->puja_price); ?>

                                                </td>

                                                <td>
                                                    <?php echo e($puja->puja_place); ?>

                                                </td>

                                                <td>
                                                    <?php echo e(date('d-m-Y h:i a', strtotime($puja->puja_start_datetime))); ?>

                                                </td>
                                                <td>
                                                    <?php echo e($puja->puja_duration); ?> mins
                                                </td>
                                                <td>
                                                    <?php echo e($puja->isAdminApproved); ?>

                                                </td>

                                               
                                                <td class="text-center">
                                                    <!-- Edit Icon -->
                                                    <?php if(\Carbon\Carbon::now()->lt(\Carbon\Carbon::parse($puja->puja_start_datetime)) && $puja->isAdminApproved=='Pending'): ?>
                                                    <a href="<?php echo e(route("front.astrologers.edit-puja",['id' => $puja->id])); ?>" class="btn btn-sm btn-primary mx-1" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                  
                                                    <?php endif; ?>
                                                    
                                                    <!-- Delete Icon (with confirmation) -->
                                                    <form action="<?php echo e(route('front.astrologers.delete-puja',['id' => $puja->id])); ?>" method="POST" style="display: inline;">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button type="submit" class="btn btn-sm btn-danger mx-1" title="Delete" 
                                                                onclick="return confirm('Are you sure you want to delete this puja?')">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                  
                                                </td>
                                              
                                            </tr>
                                        <?php endif; ?>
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
<?php echo $__env->make('frontend.astrologers.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/1555706.cloudwaysapps.com/vvpqrrjugk/public_html/resources/views/frontend/astrologers/pages/my-puja-list.blade.php ENDPATH**/ ?>