

<?php $__env->startSection('subhead'); ?>
    <title>ContactUs List</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
    <div class="loader"></div>
    <h2 class="intro-y text-lg font-medium mt-10 d-inline">Chats Monitoring</h2>
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                <form method="GET" action="<?php echo e(route('chats.monitoring')); ?>" id="searchForm">
                    
                    <select name="astrologerId" id="astrologerId">
                        <option value="">-- Select <?php echo e(ucfirst($professionTitle)); ?> --</option>
                        <?php $__currentLoopData = $astrologers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $astrologer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($astrologer->id); ?>" <?php echo e(request('astrologerId') == $astrologer->id ? 'selected' : ''); ?>>
                                <?php echo e($astrologer->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <select name="userId" id="userId">
                        <option value="">-- Select User --</option>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($user->id); ?>" <?php echo e(request('userId') == $user->id ? 'selected' : ''); ?>>
                                <?php echo e($user->name); ?> (<?php echo e($user->contactNo); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <input type="date" name="date" id="date" value="<?php echo e(request('date')); ?>">

                   <button type="submit" class="btn btn-primary">
                        <i data-lucide="search"  class="w-4 h-4 mr-1"></i> Search
                    </button>
                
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
                        <!--<th class="whitespace-nowrap">Astro User Id</th>-->

                        <th class="whitespace-nowrap">Counsellor Name</th>
                        <!--<th class="whitespace-nowrap">User Id</th>-->
                        <th class="whitespace-nowrap">User Name</th>
                        <th class="whitespace-nowrap">Date</th>
                        <th class="whitespace-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody id="todo-list">
                    <?php
                        $no = 0;
                    ?>
                    <?php $__currentLoopData = $completedChats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $clist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="intro-x">
                            <td><?php echo e(($page - 1) * 15 + ++$no); ?></td>
                            <!--<td><?php echo e($clist->astroUserId); ?></td>-->

                            <td>
                                <div class="font-medium whitespace-nowrap">
                                    <?php echo e($clist->astrologerName ? $clist->astrologerName : $clist->contactNo); ?>

                                     <?php if(isset($astroDefaulterCounts[$clist->astroUserId])): ?>
                                        <!--<span class="badge bg-danger p-1  text-white rounded">-->
                                        <!--    <?php echo e($astroDefaulterCounts[$clist->astroUserId]); ?>-->
                                        <!--</span>-->
                                        <a href="<?php echo e(route('user.data.monitoring.id', ['id' => $clist->astroUserId])); ?>" class="badge bg-danger p-1 text-white rounded">
                                            <?php echo e($astroDefaulterCounts[$clist->astroUserId]); ?>

                                        </a>
                                    <?php else: ?>
                                        <span class="badge bg-success p-1 text-white rounded">0</span> 
                                    <?php endif; ?>
                                </div>
                            </td>
                            <!--<td><?php echo e($clist->userId); ?></td>-->

                            <td>
                                <div class="font-medium whitespace-nowrap">
                                    <?php echo e($clist->Username ? $clist->Username : $clist->contactNo); ?>

                                     <?php if(isset($userDefaulterCounts[$clist->userId])): ?>
                                        <!--<span class="badge bg-danger p-1 text-white rounded">-->
                                        <!--    <?php echo e($userDefaulterCounts[$clist->userId]); ?>-->
                                        <!--</span>-->
                                        <a href="<?php echo e(route('user.data.monitoring.id', ['id' => $clist->userId])); ?>" class="badge bg-danger p-1 text-white rounded">
                                            <?php echo e($userDefaulterCounts[$clist->userId]); ?>

                                        </a>
                                    <?php else: ?>
                                        <span class="badge bg-success p-1 text-white rounded">0</span> 
                                    <?php endif; ?>    
                                </div>
                            </td>
                             <td>
                                <div class="font-medium whitespace-nowrap">
                                    <?php echo e($clist->created_at ? date("d-m-Y h:i a" , strtotime($clist->created_at)) : '--'); ?></div>
                            </td>
                             <td>
                                <a class="flex items-center mr-3 text-success" href="userchats/<?php echo e($clist->chatId); ?>">
                                    <i data-lucide="eye" class="w-4 h-4 mr-1"></i>View
                                </a>
                               
                            </td>
                        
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
                        <a class="page-link" href="<?php echo e(route('chats.monitoring', ['page' => $page - 1])); ?>">
                            <i class="w-4 h-4" data-lucide="chevron-left"></i>
                        </a>
                    </li>
                    <?php for($i = 0; $i < $totalPages; $i++): ?>
                        <li class="page-item <?php echo e($page == $i + 1 ? 'active' : ''); ?> ">
                            <a class="page-link"
                                href="<?php echo e(route('chats.monitoring', ['page' => $i + 1])); ?>"><?php echo e($i + 1); ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo e($page == $totalPages ? 'disabled' : ''); ?>">
                        <a class="page-link" href="<?php echo e(route('chats.monitoring', ['page' => $page + 1])); ?>">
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
        })
    </script>
    
    <script>
    document.getElementById('clearButton').addEventListener('click', function () {
        const form = document.getElementById('searchForm');
        form.reset(); // Reset the form fields to their default values
        window.location.href = "<?php echo e(route('chats.monitoring')); ?>"; // Redirect to remove query parameters
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/1555706.cloudwaysapps.com/vvpqrrjugk/public_html/resources/views/pages/data-monitor/chats-monitoring.blade.php ENDPATH**/ ?>