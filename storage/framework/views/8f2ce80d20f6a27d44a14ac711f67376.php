<?php $__env->startSection('subhead'); ?>
    <title>Add Product</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
    <div class="grid grid-cols-11 gap-x-6 mt-5 pb-20">
        <div class="intro-y col-span-12 2xl:col-span-12">
            <div class="intro-y box">
                <div
                    class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                    <h2 class="font-medium text-base mr-auto">Add Product</h2>
                </div>
                <form action="<?php echo e(route('addProductApi')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div id="input" class="p-5">
                        <div class="preview">
                        <!-- Name and Amount Fields (each occupying col-span-6) -->
                        <div class="sm:grid grid-cols-12 gap-2">
                            <div class="col-span-6">
                                <label for="name" class="form-label">Name</label>
                                <input id="name" name="name" type="text" class="form-control"
                                    placeholder="Name" required onkeypress="return Validate(event);">
                            </div>

                            <div class="col-span-6">
                                <label for="productCategoryId" class="form-label">Product Category</label>
                                <select class="form-control" id="productCategoryId" name="productCategoryId" required>
                                    <option disabled selected value="">--Select Category--</option>
                                    <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category['id']); ?>"><?php echo e($category['name']); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <!-- Product Category and USD Amount (each occupying col-span-6) -->
                        <div class="sm:grid grid-cols-12 gap-2 mt-3">
                            <div class="col-span-6">
                                <label for="amount" class="form-label">Amount (INR)</label>
                                <input type="text" id="amount" name="amount" class="form-control"
                                    placeholder="Enter Amount In INR" required onkeydown="numbersOnly(event)">
                            </div>
                            <div class="col-span-6">
                                <label for="usd_amount" class="form-label">Amount (USD)</label>
                                <input type="text" id="usd_amount" name="usd_amount" class="form-control"
                                    placeholder="Enter Amount In USD" required onkeydown="numbersOnly(event)">
                            </div>
                        </div>

                        <!-- Features Field -->
                        <div class="mt-3">
                            <label for="features" class="form-label">Features</label>
                            <textarea onkeypress="return validateJavascript(event);" id="features" class="form-control"
                                name="features" placeholder="Features" minlength="10" required></textarea>
                        </div>

                        <!-- Product Image Upload -->
                        <div class="sm:grid grid-cols-2 gap-2 mt-3">
                            <div>
                                <label for="productImage" class="form-label">Product Image</label>
                                <img id="thumb" width="150px" alt="productImage" style="display:none" />
                                <input type="file" name="productImage" class="p-2" id="productImage"
                                    onchange="preview()" accept="image/*" required>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-5">
                            <button class="btn btn-primary shadow-md mr-2">Add Product</button>
                        </div>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script type="text/javascript">
        function preview() {
            document.getElementById("thumb").style.display = "block";
            thumb.src = URL.createObjectURL(event.target.files[0]);
        }

        function numbersOnly(e) {
            var keycode = e.keyCode;
            if ((keycode < 48 || keycode > 57) && (keycode < 96 || keycode > 105) && keycode !=
                9 && keycode != 8 && keycode != 37 && keycode != 38 && keycode != 39 && keycode != 40 && keycode != 46) {
                e.preventDefault();
            }
        }

        function Validate(event) {
            var regex = new RegExp("^[0-9-!@#$%&<>*?]");
            var key = String.fromCharCode(event.charCode ? event.which : event.charCode);
            if (regex.test(key)) {
                event.preventDefault();
                return false;
            }
        }

        function validateJavascript(event) {
            var regex = new RegExp("^[<>]");
            var key = String.fromCharCode(event.charCode ? event.which : event.charCode);
            if (regex.test(key)) {
                event.preventDefault();
                return false;
            }
        }

    </script>
    <?php echo app('Illuminate\Foundation\Vite')('resources/js/ckeditor-classic.js'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/1555706.cloudwaysapps.com/vvpqrrjugk/public_html/resources/views/pages/add-product.blade.php ENDPATH**/ ?>