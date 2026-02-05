<?php $__env->startSection('subhead'); ?>
    <title>Earning Report</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
    <?php
        $currency = DB::table('systemflag')
            ->where('name', 'currencySymbol')
            ->select('value')
            ->first();
    ?>

    <div class="loader"></div>
    <h2 class="intro-y text-lg font-medium mt-10 d-inline">Earning Report</h2>
    <?php if($totalRecords > 0): ?>
        <a class="btn btn-primary shadow-md mr-2 d-inline mt-10 addbtn printpdf">PDF</a>
        <a class="btn btn-primary shadow-md mr-2 d-inline mt-10 addbtn downloadcsv">CSV</a>
    <?php endif; ?>

    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                <form action="<?php echo e(route('earning-report',['id' => request()->id])); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="w-56 relative text-slate-500" style="display:inline-block">
                        <input type="hidden" name="id" value="<?php echo e(request()->id); ?>">
                        <input value="<?php echo e($searchString); ?>" type="text" class="form-control w-56 box pr-10" placeholder="Search..." id="searchString" name="searchString">
                        <?php if(!$searchString): ?>
                            <i class="w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0" data-lucide="search"></i>
                        <?php else: ?>
                            <a href="<?php echo e(route('earning-report',['id' => request()->id])); ?>"><i class="w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0" data-lucide="x"></i></a>
                        <?php endif; ?>
                    </div>
                    <button class="btn btn-primary shadow-md mr-2">Search</button>
                </form>
            </div>

            <div class="w-50 sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                <form action="<?php echo e(route('earning-report' ,['id' => request()->id])); ?>" method="GET" id="dropdownForm">
                    <input type="hidden" name="id" value="<?php echo e(request()->id); ?>">
                <select name="orderType" id="orderType" class="form-control  box mr-2 ml-5">
                    <option value="">Order Type</option>
                    <option value="chat" <?php echo e(request('orderType') == 'chat' ? 'selected' : ''); ?>>Chat</option>
                    <option value="call" <?php echo e(request('orderType') == 'call' ? 'selected' : ''); ?>>Call</option>
                    <option value="puja" <?php echo e(request('orderType') == 'puja' ? 'selected' : ''); ?>>Puja</option>
                    <option value="course" <?php echo e(request('orderType') == 'course' ? 'selected' : ''); ?>>Course</option>
                    <option value="report" <?php echo e(request('orderType') == 'report' ? 'selected' : ''); ?>>Report</option>
                    <option value="gift" <?php echo e(request('orderType') == 'gift' ? 'selected' : ''); ?>>Gift</option>
                </select>
            </form>
        </div>

            <!-- Separate Date Range Filter Form -->
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-auto">
                <form action="<?php echo e(route('earning-report',['id' => request()->id])); ?>" method="GET" enctype="multipart/form-data" id="filterForm">
                    <!-- From Date -->
                    <input type="hidden" name="id" value="<?php echo e(request()->id); ?>">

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


    <div class="grid grid-cols-12 gap-6">

        <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
            </div>
        </div>
    </div>
    <!-- BEGIN: Data List -->
    <?php if($totalRecords > 0): ?>
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible withoutsearch">
            <table class="table table-report -mt-2" aria-label="earning">
                <thead class="sticky-top">
                    <tr>
                        <th class="whitespace-nowrap">#</th>
                        <th class="text-center whitespace-nowrap">User</th>
                        <th class="text-center whitespace-nowrap">Order Type</th>
                        <th class="text-center whitespace-nowrap">Order Amount</th>
                        <th class="text-center whitespace-nowrap">Total Min</th>
                        <th class="text-center whitespace-nowrap">Charge</th>
                        <th class="text-center whitespace-nowrap">Order Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $no = 0;
                    ?>
                    <?php $__currentLoopData = $astrologerEarning; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $earning): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <tr class="intro-x">
                            <td><?php echo e(($page - 1) * 15 + ++$no); ?></td>

                            <td class="text-center">
                                <?php echo e($earning->userName); ?>

                            </td>
                            <td class="text-center"><?php echo e($earning->orderType); ?></td>

                            <?php if($earning->orderType=='course'): ?>
                            <td class="text-center">
                               (-) <?php echo e($currency->value); ?><?php echo e(number_format($earning->totalPayable,2)); ?>

                            </td>
                            <?php else: ?>
                            <td class="text-center">
                              (+) <?php echo e($currency->value); ?><?php echo e(number_format($earning->totalPayable,2)); ?>

                            </td>
                            <?php endif; ?>


                            <td class="text-center">
                                <?php echo e($earning->totalMin??'--'); ?>

                            </td>
                            <?php if($earning->orderType=='report' || $earning->orderType=='puja' || $earning->orderType=='course'): ?>
                            <td class="text-center">
                                <?php echo e($currency->value); ?><?php echo e(number_format($earning->totalPayable,2)??'--'); ?>

                            </td>
                            <?php else: ?>
                            <td class="text-center">
                                <?php echo e($currency->value); ?><?php echo e(number_format($earning->charge,2)??'--'); ?>

                            </td>
                            <?php endif; ?>

                            <td class="text-center">
                                <?php echo e(date('d-m-Y', strtotime($earning->created_at)) ? date('d-m-Y h:i a', strtotime($earning->created_at)) : '--'); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div class="d-inline text-slate-500 pagecount">Showing <?php echo e($start); ?> to <?php echo e($end); ?> of
            <?php echo e($totalRecords); ?> entries</div>
        <div class="d-inline addbtn intro-y col-span-12">
            <nav class="w-full sm:w-auto sm:mr-auto">
                <ul class="pagination">
                    <li class="page-item <?php echo e($page == 1 ? 'disabled' : ''); ?>">
                        <a class="page-link"
                            href="<?php echo e(route('earning-report', ['page' => $page - 1, 'id' => request()->id])); ?>">
                            <i class="w-4 h-4" data-lucide="chevron-left"></i>
                        </a>
                    </li>
                    <?php for($i = 0; $i < $totalPages; $i++): ?>
                        <li class="page-item <?php echo e($page == $i + 1 ? 'active' : ''); ?> ">
                            <a class="page-link"
                                href="<?php echo e(route('earning-report', ['page' => $i + 1, 'id' => request()->id])); ?>"><?php echo e($i + 1); ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo e($page == $totalPages ? 'disabled' : ''); ?>">
                        <a class="page-link"
                            href="<?php echo e(route('earning-report', ['page' => $page + 1, 'id' => request()->id])); ?>">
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
                    <img src="/build/assets/images/nodata.png" style="height:290px" alt="noData">
                    <h3 class="text-center">No Data Available</h3>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <!-- BEGIN: Delete Confirmation Modal -->
    <!-- END: Delete Confirmation Modal -->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"  ></script>
    <script type="text/javascript">
        var spinner = $('.loader');
        var id = "<?php echo e(Js::from($astrologerId)); ?>";
        jQuery(function() {
            jQuery('.printpdf').click(function(e) {
                e.preventDefault();
                spinner.show();
                jQuery.ajax({
                    type: 'GET',
                    url: "<?php echo e(route('printAstrologerEarning')); ?>",
                    data: {
                        "id": id
                    },
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function(data) {
                        if (jQuery.isEmptyObject(data.error)) {
                            var blob = new Blob([data]);
                            var link = document.createElement('a');
                            link.href = window.URL.createObjectURL(blob);
                            link.download = "astrologerEarning.pdf";
                            link.click();
                            spinner.hide();
                        } else {
                            spinner.hide();
                        }
                    }
                });
            });
            jQuery('.downloadcsv').click(function(e) {
                e.preventDefault();
                spinner.show();
                jQuery.ajax({
                    type: 'GET',
                    url: "<?php echo e(route('exportAstrologerEarningCSV')); ?>",
                    data: {
                        "id": id
                    },
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function(data) {
                        if (jQuery.isEmptyObject(data.error)) {
                            var blob = new Blob([data]);
                            var link = document.createElement('a');
                            link.href = window.URL.createObjectURL(blob);
                            link.download = "astrologerEarning.csv";
                            link.click();
                            spinner.hide();
                        } else {
                            spinner.hide();
                        }
                    }
                });
            });
        });
    </script>
    <script>
        $(window).on('load', function() {
            $('.loader').hide();
        });
        document.getElementById('clearButton').addEventListener('click', function () {
        const form = document.getElementById('filterForm');
        form.reset(); // Reset the form fields to their default values
        window.location.href = "<?php echo e(route('earning-report',['id' => request()->id])); ?>"; // Redirect to remove query parameters
    });

    document.getElementById('orderType').addEventListener('change', function() {
        document.getElementById('dropdownForm').submit();

    });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/1555706.cloudwaysapps.com/vvpqrrjugk/public_html/resources/views/pages/earning.blade.php ENDPATH**/ ?>