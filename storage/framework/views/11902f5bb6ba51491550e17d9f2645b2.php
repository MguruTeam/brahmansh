<?php $__env->startSection('subhead'); ?>
    <title>Course Order List</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
<style>
    span.select2-dropdown.select2-dropdown--below {
        height: 105px;
        overflow-y: auto;
    }
</style>
    <div class="loader"></div>
    <h2 class="intro-y text-lg font-medium mt-10 d-inline">Course Order List</h2>
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
            </div>

            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-auto">
                <form action="<?php echo e(route('courseOrderList')); ?>" method="GET" enctype="multipart/form-data" id="filterForm">
                    <!-- From Date -->
                    <label for="from_date" class="font-bold">From :</label>
                    <input type="date" name="from_date" value="<?php echo e($from_date ?? ''); ?>" class="form-control w-56 box mr-2">

                    <!-- To Date -->
                    <label for="to_date" class="font-bold">To :</label>
                    <input type="date" name="to_date" value="<?php echo e($to_date ?? ''); ?>" class="form-control w-56 box mr-2">

                    <button class="btn btn-primary shadow-md mr-2">Filter</button>
                    <button type="button" id="clearButton" class="btn btn-secondary">
                        <i data-lucide="x"  class="w-4 h-4 mr-1"></i> Clear
                    </button>
                </form>
              </div>
        </div>
    </div>
    <?php if($totalRecords > 0): ?>
        <!-- BEGIN: Data List -->
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible list-table">
            <table class="table table-report mt-2" aria-label="customer-list">
                <thead class="sticky-top">
                    <tr>
                        <th class="whitespace-nowrap">#</th>
                        <th class="whitespace-nowrap">Astrologer </th>
                        <th class="text-center whitespace-nowrap">Course Name</th>
                        
                        
                        <th class="text-center whitespace-nowrap">Total Amount</th>
                        <th class="text-center whitespace-nowrap">Completion Status</th>
                        <th class="text-center whitespace-nowrap">Date</th>


                    </tr>
                </thead>
                <tbody id="todo-list">
                    <?php
                        $no = 0;
                    ?>
                        <?php $__currentLoopData = $courseOrderlist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="intro-x">
                                <td><?php echo e(($page - 1) * 15 + ++$no); ?></td>
                                <td class="text-center">
                                <div class="flex items-center">

                                            <div class="image-fit zoom-in" style="height:2.3rem;width:2.3rem;">

                                                <?php if(@$order->astrologer->profileImage!=null): ?>
                                                <img class="rounded-full" src="/<?php echo e(@$order->astrologer->profileImage); ?>"
                                                    onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                                                    alt="image" />
                                                <?php else: ?>
                                                 <img class="rounded-full" src="/build/assets/images/person.png"
                                                    onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                                                    alt="image" />

                                                <?php endif; ?>
                                            </div>
                                            <div class="ml-4">
                                                <div class="font-medium"><?php echo e($order->astrologer->name??'---'); ?></div>
                                            </div>
                                        </div>
                                </td>
                                <td class="text-center"><?php echo e($order->course->name); ?></td>
                                
                                
                                <td class="text-center"><?php echo e($currency->value); ?> <?php echo e(number_format($order->course_total_price,2)); ?></td>
                                <td class="text-center"><?php echo e($order->course_completion_status); ?></td>
                                <td class="text-center"><?php echo e(date("d-m-Y h:i a" , strtotime($order->created_at))); ?></td>

                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <!-- END: Data List -->
        <!-- BEGIN: Pagination -->
        <?php if($totalRecords > 0): ?>
            <div class="d-inline text-slate-500 pagecount">Showing <?php echo e($start); ?> to <?php echo e($end); ?> of
                <?php echo e($totalRecords); ?> entries</div>
        <?php endif; ?>
        <div class="d-inline intro-y col-span-12 addbtn ">
            <nav class="w-full sm:w-auto sm:mr-auto">
                <ul class="pagination" id="pagination">
                    <li class="page-item <?php echo e($page == 1 ? 'disabled' : ''); ?>">
                        <a class="page-link" href="<?php echo e(route('courseOrderList', ['page' => $page - 1])); ?>">
                            <i class="w-4 h-4" data-lucide="chevron-left"></i>
                        </a>
                    </li>
                    <?php for($i = 0; $i < $totalPages; $i++): ?>
                        <li class="page-item <?php echo e($page == $i + 1 ? 'active' : ''); ?> ">
                            <a class="page-link"
                                href="<?php echo e(route('courseOrderList', ['page' => $i + 1])); ?>"><?php echo e($i + 1); ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo e($page == $totalPages ? 'disabled' : ''); ?>">
                        <a class="page-link" href="<?php echo e(route('courseOrderList', ['page' => $page + 1])); ?>">
                            <i class="w-4 h-4" data-lucide="chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php else: ?>
        <div class="intro-y" style="height:100%">
            <div style="display:flex;align-items:center;height:100%;">
                <div style="margin:auto">
                    <img src="/build/assets/images/nodata.png" style="height:290px" alt="noData">
                    <h3 class="text-center">No Data Available</h3>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>

    <script>
        $(window).on('load', function() {
            $('.loader').hide();
        });
        document.getElementById('clearButton').addEventListener('click', function () {
        const form = document.getElementById('filterForm');
        form.reset(); // Reset the form fields to their default values
        window.location.href = "<?php echo e(route('courseOrderList')); ?>"; // Redirect to remove query parameters
    });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/1555706.cloudwaysapps.com/vvpqrrjugk/public_html/resources/views/pages/course-order-list.blade.php ENDPATH**/ ?>