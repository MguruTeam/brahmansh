<?php $__env->startSection('subhead'); ?>
    <title><?php echo e(ucfirst($professionTitle)); ?> Earning</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
    <?php
        $currency = DB::table('systemflag')->where('name', 'currencySymbol')->select('value')->first();
    ?>
    <div class="loader"></div>
    <h2 class="intro-y text-lg font-medium mt-10 d-inline"><?php echo e(ucfirst($professionTitle)); ?> Earning</h2>
    

    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                <form method="GET" action="<?php echo e(route('astrologerEarning')); ?>" id="searchForm">
                    <div class="flex justify-end items-center">
                        <!-- Month Dropdown -->
                        <div class="intro-y col-span-6 md:col-span-6">
                        <select name="astrologerId" id="astrologerId" class="select2">
                            <option value="">Select <?php echo e(ucfirst($professionTitle)); ?></option>
                            <?php $__currentLoopData = $astrologers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $astrologer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($astrologer->id); ?>" <?php echo e(request('astrologerId') == $astrologer->id ? 'selected' : ''); ?>>
                                    <?php echo e($astrologer->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                        <!-- Filter Button -->
                        <button style="display:inline-flex;top: 4px; position: relative;"
                        class="btn btn-primary mr-2 mb-2 ml-2"><i data-lucide="filter" class="deletebtn w-4 h-4 mr-2"></i>Apply</button>

                        <button type="button" id="clearButton" class="btn btn-secondary">
                            <i data-lucide="x"  class="w-4 h-4 mr-1"></i> Clear
                        </button>
                    </div>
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
                        <th class="text-center whitespace-nowrap"><?php echo e(ucwords($professionTitle)); ?></th>
                        <th class="text-center whitespace-nowrap">Total Earning</th>
                        <th class="text-center whitespace-nowrap">Chat Earning</th>
                        <th class="text-center whitespace-nowrap">Call Earning</th>
                        <th class="text-center whitespace-nowrap">Report Earning</th>
                        <th class="text-center whitespace-nowrap">Gift Earning</th>
                        <th class="text-center whitespace-nowrap">Puja Earning</th>
                        <th class="text-center whitespace-nowrap">Withdrawals</th>
                        <th class="text-center whitespace-nowrap">Balance Amount</th>
                        <th class="text-center whitespace-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody id="todo-list">
                    <?php
                        $no = 0;
                    ?>
                   <?php $__currentLoopData = $partnerWiseEarning; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $earning): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                   
                   <?php
                        $earning->chatEarning=convertusdtoinr( $earning->chatEarning,$earning->inr_usd_conversion_rate?:1);
                        $earning->callEarning=convertusdtoinr(  $earning->callEarning,$earning->inr_usd_conversion_rate?:1);
                        $earning->reportEarning=convertusdtoinr(  $earning->reportEarning,$earning->inr_usd_conversion_rate?:1);
                        $earning->giftEarning=convertusdtoinr(  $earning->giftEarning,$earning->inr_usd_conversion_rate?:1);
                        $earning->pujaEarning=convertusdtoinr(  $earning->pujaEarning,$earning->inr_usd_conversion_rate?:1);
                    ?>
                
                   <tr class="intro-x">
                       <td><?php echo e(($page - 1) * 15 + ++$no); ?></td>

                       <td class="text-center">
                           <?php echo e($earning->astrologerName); ?>

                       </td>
                       <td class="text-center"><?php echo e($currency->value); ?>

                           <?php if($earning->totalEarning): ?>
                              <?php echo e(number_format($earning->chatEarning + $earning->callEarning + $earning->reportEarning + $earning->giftEarning + $earning->pujaEarning,2)); ?>

                           <?php else: ?>
                               0
                           <?php endif; ?>
                       </td>
                       <td class="text-center">
                           <?php echo e($currency->value); ?>

                           <?php if($earning->chatEarning): ?>
                               <?php echo e(number_format($earning->chatEarning ,2)); ?>

                           <?php else: ?>
                               0
                           <?php endif; ?>
                       </td>
                       
                       <td class="text-center">
                           <?php echo e($currency->value); ?>

                           <?php if($earning->callEarning): ?>
                               <?php echo e(number_format($earning->callEarning,2)); ?>

                           <?php else: ?>
                               0
                           <?php endif; ?>
                       </td>
                       <td class="text-center">
                           <?php echo e($currency->value); ?>

                           <?php if($earning->reportEarning): ?>
                               <?php echo e(number_format($earning->reportEarning,2)); ?>

                           <?php else: ?>
                               0
                           <?php endif; ?>
                       </td>

                       <td class="text-center">
                           <?php echo e($currency->value); ?>

                           <?php if($earning->giftEarning): ?>
                               <?php echo e(number_format($earning->giftEarning,2)); ?>

                           <?php else: ?>
                               0
                           <?php endif; ?>
                       </td>
                          <td class="text-center">
                           <?php echo e($currency->value); ?>

                           <?php if($earning->pujaEarning): ?>
                               <?php echo e(number_format($earning->pujaEarning,2)); ?>

                           <?php else: ?>
                               0
                           <?php endif; ?>
                       </td>

                       <td class="text-center">
                           <?php echo e($currency->value); ?>

                           <?php if($earning->totalWithdrawal): ?>
                               <?php echo e(number_format($earning->totalWithdrawal,2)); ?>

                           <?php else: ?>
                               0
                           <?php endif; ?>
                       </td>
                       <td class="text-center">
                           <?php echo e($currency->value); ?>

                           <?php if($earning->totalbalance): ?>
                               <?php echo e(number_format($earning->totalbalance,2)); ?>

                           <?php else: ?>
                               0
                           <?php endif; ?>
                       </td>


                       <td class="table-report__action w-56">
                           <div class="flex justify-center items-center text-success">
                               <a id="editbtn"
                                   href="<?php echo e(route('earning-report', ['id' => $earning->astrologerId])); ?>"
                                   class="flex items-center mr-3 " data-tw-target="#edit-modal"
                                   data-tw-toggle="modal"><i data-lucide="eye"
                                       class="editbtn w-4 h-4 mr-1"></i>View</a>
                           </div>
                       </td>
                   </tr>
               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <!-- END: Data List -->
        <!-- BEGIN: Pagination -->
        <?php if($totalRecords > 0): ?>
        <div class="d-inline text-slate-500 pagecount">Showing <?php echo e($start); ?> to <?php echo e($end); ?> of <?php echo e($totalRecords); ?> entries</div>
    <?php endif; ?>
    <div class="d-inline intro-y col-span-12 addbtn">
        <nav class="w-full sm:w-auto sm:mr-auto">
            <ul class="pagination" id="pagination">
                <li class="page-item <?php echo e($page == 1 ? 'disabled' : ''); ?>">
                    <a class="page-link"
                        href="<?php echo e(route('astrologerEarning', ['page' => $page - 1])); ?>">
                        <i class="w-4 h-4" data-lucide="chevron-left"></i>
                    </a>
                </li>

                <?php
                    $showPages = 15; // Number of pages to show at a time
                    $halfShowPages = floor($showPages / 2);
                    $startPage = max(1, $page - $halfShowPages);
                    $endPage = min($startPage + $showPages - 1, $totalPages);
                ?>

                <?php if($startPage > 1): ?>
                    <li class="page-item">
                        <a class="page-link"
                            href="<?php echo e(route('astrologerEarning', ['page' => $page - 1])); ?>">1</a>
                    </li>
                    <?php if($startPage > 2): ?>
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>

                <?php for($i = $startPage; $i <= $endPage; $i++): ?>
                    <li class="page-item <?php echo e($page == $i ? 'active' : ''); ?>">
                        <a class="page-link"
                            href="<?php echo e(route('astrologerEarning', ['page' => $page - 1])); ?>"><?php echo e($i); ?></a>
                    </li>
                <?php endfor; ?>

                <?php if($endPage < $totalPages): ?>
                    <?php if($endPage < $totalPages - 1): ?>
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    <?php endif; ?>
                    <li class="page-item">
                        <a class="page-link"
                            href="<?php echo e(route('astrologerEarning', ['page' => $page - 1])); ?>"><?php echo e($totalPages); ?></a>
                    </li>
                <?php endif; ?>

                <li class="page-item <?php echo e($page == $totalPages ? 'disabled' : ''); ?>">
                    <a class="page-link"
                        href="<?php echo e(route('astrologerEarning', ['page' => $page - 1])); ?>">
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
    <!-- END: Pagination -->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"  ></script>
    

    <script type="text/javascript">
        var spinner = $('.loader');
        jQuery(function() {
            jQuery('.printpdf').click(function(e) {
                e.preventDefault();
                spinner.show();
                jQuery.ajax({
                    type: 'GET',
                    url: "<?php echo e(route('printPartnerWisePdf')); ?>",
                    data: "",
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function(data) {
                        if (jQuery.isEmptyObject(data.error)) {
                            var blob = new Blob([data]);
                            var link = document.createElement('a');
                            link.href = window.URL.createObjectURL(blob);
                            link.download = "partnerWiseEarning.pdf";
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
                    url: "<?php echo e(route('exportPartnerWiseCSV')); ?>",
                    data: "",
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function(data) {
                        if (jQuery.isEmptyObject(data.error)) {
                            var blob = new Blob([data]);
                            var link = document.createElement('a');
                            link.href = window.URL.createObjectURL(blob);
                            link.download = "partnerWiseEarning.csv";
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
        })
    </script>

<script>
    document.getElementById('clearButton').addEventListener('click', function () {
        const form = document.getElementById('searchForm');
        form.reset(); // Reset the form fields to their default values
        window.location.href = "<?php echo e(route('astrologerEarning')); ?>"; // Redirect to remove query parameters
    });

    $(document).ready(function() {
        jQuery('.select2').select2({
            allowClear: true,
            tags: true,
            tokenSeparators: [',', ' ']
        });
    });

</script>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/1555706.cloudwaysapps.com/vvpqrrjugk/public_html/resources/views/pages/astrologer-earning.blade.php ENDPATH**/ ?>