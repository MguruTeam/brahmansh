<?php $__env->startSection('subhead'); ?>
    <title>Report & Block List</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
    <div class="loader"></div>
    <h2 class="intro-y text-lg font-medium mt-10"><?php echo e(ucfirst($professionTitle)); ?> Review</h2>
    <a href="javascript:;" data-tw-toggle="modal" data-tw-target="#add-review"class="btn btn-primary shadow-md  d-inline flex ml-auto"
    onclick="document.getElementById('add-data').reset();document.getElementById('thumb').style.display = 'none'" style="width: 10%" >Add
    Review</a>

    <!-- BEGIN: Data List -->
    <?php if($totalRecords > 0): ?>
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible withoutsearch">
            <table class="table table-report - mt-7" aria-label="reportBlock">
                <thead class="sticky-top">
                    <tr>
                        <th class="whitespace-nowrap">#</th>
                        <th class="whitespace-nowrap">USERPROFILE</th>
                        <th class="whitespace-nowrap">USERNAME</th>
                        <th class="text-center whitespace-nowrap"><?php echo e(ucwords($professionTitle)); ?></th>
                        <th class="text-center whitespace-nowrap">DATE</th>
                        <th class="text-center whitespace-nowrap">Review</th>
                        <th class=" whitespace-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $no = 0;
                    ?>
                    <?php $__currentLoopData = $reportBlocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reportBlock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="intro-x">
                            <td><?php echo e(++$no); ?></td>
                            <td>
                        <div class="flex">
                            <div class="w-10 h-10 image-fit zoom-in">
                                <img class="rounded-full cursor-pointer" 
                                     src="<?php echo e(Str::startsWith($reportBlock->profile, ['http://','https://']) ? $reportBlock->profile : '/' . $reportBlock->profile); ?>"
                                     onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                                     alt="Customer image"
                                     onclick="openImage('<?php echo e($reportBlock->profile); ?>')" />
                            </div>
                        </div>
                    </td>

                            <?php if(!empty($reportBlock->user_name)): ?>
                            <td>
                                <div class="whitespace-nowrap">
                                    <?php echo e($reportBlock->user_name ? $reportBlock->user_name : 'user'); ?></div>

                            </td>
                            <?php else: ?>
                            <td>
                                <div class=" whitespace-nowrap">
                                    <?php echo e($reportBlock->userName ? $reportBlock->userName : 'user'); ?></div>

                            </td>
                            <?php endif; ?>
                            <td class="text-center"><?php echo e($reportBlock->astrologerName); ?></td>
                            <td class="text-center"><?php echo e(date('d-m-Y', strtotime($reportBlock->created_at))); ?></td>
                            <td class="text-center"><?php echo e($reportBlock->review); ?></td>
                            <td class="text-center"> <a id="editbtn" href="javascript:;"
                                    onclick="delbtn(<?php echo e($reportBlock->id); ?>)" class="flex items-center text-danger"
                                    data-tw-target="#delete-confirmation-modal" data-tw-toggle="modal"><i
                                        data-lucide="trash-2" class="editbtn w-4 h-4 mr-1"></i>Delete</a></td>

                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <!-- Fullscreen Image Viewer -->
<div class="image-overlay" id="imageOverlay">
                <img src="your-image.jpg" id="popupImage" alt="Full Screen Image">
                <span class="closebtn" id="closeBtn">&times;</span>
            </div>
            <script>
            const overlay = document.getElementById('imageOverlay');
            const closeBtn = document.getElementById('closeBtn');
            function openImage(src) {
                document.getElementById('popupImage').src = src;
                overlay.classList.add('active');
            }
            closeBtn.addEventListener('click', () => {
                overlay.classList.remove('active');
            });
            overlay.addEventListener('click', (e) => {
                if(e.target === overlay) {
                    overlay.classList.remove('active');
                }
            });
            </script>
        <!-- END: Data List -->
        <!-- BEGIN: Pagination -->
        <div class="d-inline text-slate-500 pagecount">Showing <?php echo e($start); ?> to <?php echo e($end); ?> of
            <?php echo e($totalRecords); ?> entries</div>
        <div class="d-inline addbtn intro-y col-span-12">
            <nav class="w-full sm:w-auto sm:mr-auto">
                <ul class="pagination">
                    <li class="page-item <?php echo e($page == 1 ? 'disabled' : ''); ?>">
                        <a class="page-link" href="<?php echo e(route('astrologerReview', ['page' => $page - 1])); ?>">
                            <i class="w-4 h-4" data-lucide="chevron-left"></i>
                        </a>
                    </li>
                    <?php for($i = 0; $i < $totalPages; $i++): ?>
                        <li class="page-item <?php echo e($page == $i + 1 ? 'active' : ''); ?> ">
                            <a class="page-link"
                                href="<?php echo e(route('astrologerReview', ['page' => $i + 1])); ?>"><?php echo e($i + 1); ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo e($page == $totalPages ? 'disabled' : ''); ?>">
                        <a class="page-link" href="<?php echo e(route('astrologerReview', ['page' => $page + 1])); ?>">
                            <i class="w-4 h-4" data-lucide="chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php else: ?>
        <div class="intro-y mt-5" style="height:100%">
            <div style="display:flex;align-items:center;height:100%;">
                <div style="margin:auto">
                    <img src="/build/assets/images/nodata.png" style="height:290px" alt="noImage">
                    <h3 class="text-center">No Data Available</h3>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <!-- END: Pagination -->
    </div>
    <div id="delete-confirmation-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <div class="p-5 text-center">
                        <i data-lucide="x-circle" class="w-16 h-16 text-danger mx-auto mt-3"></i>

                        <div class="text-3xl mt-5">Are you sure?</div>
                        <div class="text-slate-500 mt-2">Do you really want to delete these records? <br>This process
                            cannot be undone.</div>
                    </div>

                    <form action="<?php echo e(route('deleteReview')); ?> " method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <input type="hidden" id="del_id" name="del_id">
                        <div class="px-5 pb-8 text-center">
                            <button type="button" data-tw-dismiss="modal"
                                class="btn btn-outline-secondary w-24 mr-1">Cancel</button>
                            <button class="btn btn-danger w-24"><?php echo method_field('DELETE'); ?>Delete</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


     <!--Add Review-->
     <div id="add-review" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto">Add Review</h2>
                </div>
                <form id="add-data" method="POST" action="<?php echo e(route('addReviewfromAdmin')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div id="input" class="p-5">
                        <div class="preview">
                            <div class="mt-3">
                                <div class="sm:grid grid-cols gap-2">
                                    <div class="input">
                                        <div>
                                            <label for="review" class="form-label">Review Message</label>
                                            <input type="text" name="review" id="review" class="form-control"
                                                placeholder="review" onkeypress="return Validate(event);" required>
                                            <div class="text-danger print-name-error-msg mb-2" style="display:none">
                                                <ul></ul>
                                            </div>
                                        </div>
                                    </div>

                                     <div class="input">
                                        <div>
                                            <label for="rating" class="form-label">Review Star (Out of 5)</label>
                                            <input type="number" name="rating" id="rating" class="form-control"
                                                placeholder="Rating" onkeypress="return Validate(event);" required>
                                            <div class="text-danger print-name-error-msg mb-2" style="display:none">
                                                <ul></ul>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="input mt-2 sm:mt-0">
                                        <label id="userId" class="form-label">User</label>
                                        <input type="text" name="user_name" id="user_name" class="form-control"
                                        placeholder="User Name" onkeypress="return Validate(event);" required>
                                        <div class="text-danger print-astrologerId-error-msg mb-2" style="display:none">
                                            <ul></ul>
                                        </div>

                                      <div class="input mt-2 sm:mt-0">
                                        <label id="astrologerId" class="form-label"><?php echo e(ucwords($professionTitle)); ?></label>
                                        <select data-placeholder="Search User" class="form-control" id="astrologerId"
                                            name="astrologerId" value="astrologerId" required>
                                            <?php $__currentLoopData = $astrologer; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $astro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option id="astrologerId" value=<?php echo e($astro->id); ?>>
                                                    <?php echo e($astro->name); ?>-<?php echo e($astro->contactNo); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <div class="text-danger print-astrologerId-error-msg mb-2" style="display:none">
                                            <ul></ul>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="mt-5"><button class="btn btn-submit btn-primary shadow-md mr-2">Add Review</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script>
        $(window).on('load', function() {
            $('.loader').hide();
        });

        function delbtn($id) {
            $('#del_id').val($id);
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/1555706.cloudwaysapps.com/vvpqrrjugk/public_html/resources/views/pages/reportBlock.blade.php ENDPATH**/ ?>