<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AstrologerCategory;
use App\Models\CourseCategory;
use App\Models\PujaCategory;
use App\Models\PujaSubCategory;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Helpers\StorageHelper;
use Illuminate\Support\Facades\Storage;
use DB;


class AstrologerCategoryController extends Controller
{
    public $limit = 15;
    public $paginationStart;
    public $path;
    public function addAstrolgerCategory()
    {
        return view('pages.astrologer-category-list');
    }


public function addAstrolgerCategoryApi(Request $req)
{
    try {
        //  Validate input
        $validator = Validator::make($req->all(), [
            'name' => 'required|unique:astrologer_categories',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->getMessageBag()->toArray(),
            ]);
        }

        //  Check if admin is logged in
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }

        //  Create category first (to get the ID)
        $astrologerCategory = AstrologerCategory::create([
            'name' => $req->name,
            'image' => '',
            'displayOrder' => null,
            'createdBy' => Auth()->user()->id,
            'modifiedBy' => Auth()->user()->id,
        ]);

        $path = null;

        //  Handle image upload like in blog
        if ($req->hasFile('image')) {
            $file = $req->file('image');
            $imageContent = file_get_contents($file->getRealPath());
            $extension = $file->getClientOriginalExtension() ?? 'png';
            $time = Carbon::now()->timestamp;

            //  Generate clean file name
            $imageName = 'astrologerCategory_' . $astrologerCategory->id . '_' . $time . '.' . $extension;

            try {
                //  Upload using same working StorageHelper pattern as blog
                $uploadedPath = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'astrologer_categories');

                if ($uploadedPath) {
                    $path = $uploadedPath;
                }
            } catch (Exception $ex) {
                return back()->with('error', 'Image upload failed: ' . $ex->getMessage());
            }
        }

        //  Save final image path
        if ($path) {
            $astrologerCategory->update([
                'image' => $path,
            ]);
        }

        //  Success response
        return redirect()->route('astrologerCategories')->with('message', 'Data added Successfully');

    } catch (Exception $e) {
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}


    public function getAstrolgerCategory(Request $request)
    {
        try {
            if (Auth::guard('web')->check()) {
                $page = $request->page ? $request->page : 1;
                $paginationStart = ($page - 1) * $this->limit;
                $categories = AstrologerCategory::query();
                $categoryCount = $categories->count();
                $categories->orderBy('id', 'DESC');
                $categories->skip($paginationStart);
                $categories->take($this->limit);
                $categories = $categories->get();
                $totalPages = ceil($categoryCount / $this->limit);
                $totalRecords = $categoryCount;
                $start = ($this->limit * ($page - 1)) + 1;
                $end = ($this->limit * ($page - 1)) + $this->limit < $totalRecords
                ? ($this->limit * ($page - 1)) + $this->limit : $totalRecords;
                return view(
                    'pages.astrologer-category-list',
                    compact('categories', 'totalPages', 'totalRecords', 'start', 'end', 'page'));
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
            return dd($e->getMessage());
        }
    }

    public function editAstrolgerCategory()
    {
        return view('pages.astrologer-category-list');
    }



public function editAstrolgerCategoryApi(Request $request)
{
    try {
        //  Check login
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }

        //  Find the astrologer category
        $astrologerCategory = AstrologerCategory::find($request->filed_id);
        if (!$astrologerCategory) {
            return back()->with('error', 'Astrologer category not found!');
        }

        //  Keep existing image if not changed
        $path = $astrologerCategory->image;

        //  Handle new image upload (same logic as blog)
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageContent = file_get_contents($file->getRealPath());
            $extension = $file->getClientOriginalExtension() ?? 'png';
            $time = Carbon::now()->timestamp;
            $imageName = "astrologerCategory_{$astrologerCategory->id}_{$time}.{$extension}";

            try {
                // Upload via StorageHelper
                $uploadedPath = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'astrologer_categories');
                if ($uploadedPath) {
                    $path = $uploadedPath;
                }
            } catch (Exception $ex) {
                return back()->with('error', 'Image upload failed: ' . $ex->getMessage());
            }
        }

        //  Update the record
        $astrologerCategory->update([
            'name' => $request->name,
            'image' => $path,
            'displayOrder' => null,
            'modifiedBy' => Auth()->user()->id,
        ]);

        //  Redirect with success message
        return redirect()->route('astrologerCategories')->with('message', 'Category updated successfully');

    } catch (Exception $e) {
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}



    public function astrologyCategoryStatus(Request $request)
    {
        return view('pages.astrologer-category-list');
    }

    public function astrologyCategoryStatusApi(Request $request)
    {
        try {
            $astrologerCategory = AstrologerCategory::find($request->status_id);
            if (Auth::guard('web')->check()) {
                $astrologerCategory->isActive = !$astrologerCategory->isActive;
                $astrologerCategory->update();
                return redirect()->route('astrologerCategories');
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
            return dd($e->getMessage());
        }
    }

    #--------------------------------------------------------------------------------------------------------------------------------

    public function pujaCategoryList(Request $request)
    {


        try {
            if (Auth::guard('web')->check()) {
                $page = $request->page ? $request->page : 1;
                $paginationStart = ($page - 1) * $this->limit;
                $categories = PujaCategory::query();
                $categoryCount = $categories->count();
                $categories->orderBy('id', 'DESC');
                $categories->skip($paginationStart);
                $categories->take($this->limit);
                $categories = $categories->get();
                $totalPages = ceil($categoryCount / $this->limit);
                $totalRecords = $categoryCount;
                $start = ($this->limit * ($page - 1)) + 1;
                $end = ($this->limit * ($page - 1)) + $this->limit < $totalRecords
                ? ($this->limit * ($page - 1)) + $this->limit : $totalRecords;
                return view(
                    'pages.puja-category',
                    compact('categories', 'totalPages', 'totalRecords', 'start', 'end', 'page'));
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
            return dd($e->getMessage());
        }

    }

    #-------------------------------------------------------------------------------------------------------------------------
    public function addPujaCategory(Request $req)
{
    try {
        //  Validate input
        $validator = Validator::make($req->all(), [
            'name' => 'required|unique:puja_categories',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->getMessageBag()->toArray(),
            ]);
        }

        //  Check login
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }

        //  Create Puja Category record first
        $pujaCategory = PujaCategory::create([
            'name' => $req->name,
            'image' => '',
            'displayOrder' => null,
            'createdBy' => Auth()->user()->id,
            'modifiedBy' => Auth()->user()->id,
        ]);

        $path = null;

        //  Handle image upload (StorageHelper-based logic)
        if ($req->hasFile('image')) {
            $file = $req->file('image');
            $imageContent = file_get_contents($file->getRealPath());
            $extension = $file->getClientOriginalExtension() ?? 'png';
            $time = Carbon::now()->timestamp;
            $imageName = "pujaCategory_{$pujaCategory->id}_{$time}.{$extension}";

            try {
                // Upload to configured active storage (Local / S3 / DigitalOcean)
                $uploadedPath = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'puja_categories');

                if ($uploadedPath) {
                    $path = $uploadedPath;
                }
            } catch (Exception $ex) {
                return back()->with('error', 'Image upload failed: ' . $ex->getMessage());
            }
        }

        //  Save final image path
        $pujaCategory->update([
            'image' => $path,
        ]);

        //  Success response
        return redirect()->route('puja-categories-list')->with('message', 'Data added Successfully');

    } catch (Exception $e) {
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}


    #----------------------------------------------------------------------------------------------------------------------------------
    public function editPujaCategory(Request $request)
{
    try {
        //  Check if admin is logged in
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }

        //  Find the existing Puja Category
        $pujaCategory = PujaCategory::find($request->filed_id);
        if (!$pujaCategory) {
            return back()->with('error', 'Puja Category not found!');
        }

        //  Keep old main image path by default
        $path = $pujaCategory->image;

        //  Handle single main image upload (Category Image)
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageContent = file_get_contents($file->getRealPath());
            $extension = $file->getClientOriginalExtension() ?? 'png';
            $time = Carbon::now()->timestamp;
            $imageName = "pujaCategory_{$pujaCategory->id}_{$time}.{$extension}";

            try {
                // Upload via helper
                $uploadedPath = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'puja_categories');

                if ($uploadedPath) {
                    // Delete old image if exists
                    if ($pujaCategory->image && Str::contains($pujaCategory->image, 'puja_categories/')) {
                        try {
                            $oldPath = str_replace(Storage::disk(config('filesystems.default'))->url(''), '', $pujaCategory->image);
                            Storage::disk(config('filesystems.default'))->delete($oldPath);
                        } catch (Exception $e) {
                            \Log::warning('Old category image delete failed: ' . $e->getMessage());
                        }
                    }
                    $path = $uploadedPath;
                }
            } catch (Exception $ex) {
                return back()->with('error', 'Main image upload failed: ' . $ex->getMessage());
            }
        }

        //  Handle multiple puja_images uploads
        $imagePaths = [];
        if ($request->hasFile('puja_images')) {
            foreach ($request->file('puja_images') as $file) {
                $imageContent = file_get_contents($file->getRealPath());
                $extension = $file->getClientOriginalExtension() ?? 'png';
                $imageName = 'puja_' . time() . rand(1000, 9999) . '.' . $extension;

                try {
                    $uploadedPath = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'puja_images');
                    if ($uploadedPath) {
                        $imagePaths[] = $uploadedPath;
                    }
                } catch (Exception $ex) {
                    return back()->with('error', 'Puja image upload failed: ' . $ex->getMessage());
                }
            }
        }

        //  Update category record
        $updateData = [
            'name' => $request->name,
            'image' => $path,
            'modifiedBy' => Auth()->user()->id,
        ];

        //  If puja_images uploaded, store them as JSON (if column exists)
        if (!empty($imagePaths)) {
            $updateData['puja_images'] = json_encode($imagePaths);
        }

        $pujaCategory->update($updateData);

        //  Redirect with success
        return redirect()->route('puja-categories-list')->with('message', 'Puja Category updated successfully with images');

    } catch (Exception $e) {
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}



    #-----------------------------------------------------------------------------------------------------------------------------------
    public function PujaCategoryStatus(Request $request)
    {
        try {
            $astrologerCategory = PujaCategory::find($request->status_id);
            if (Auth::guard('web')->check()) {
                $astrologerCategory->isActive = !$astrologerCategory->isActive;
                $astrologerCategory->update();
                return redirect()->route('puja-categories-list');
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
          return back()->with('error',$e->getMessage());
        }
    }

    #------------------------------------------------------------------------------------------------------------------------------------
    public function pujaSubCategories(Request $request)
    {
        try {
            if (Auth::guard('web')->check()) {
                $page = $request->page ? $request->page : 1;
                $paginationStart = ($page - 1) * $this->limit;


                $AllCategories= PujaCategory::all();

                // Query to join partnerCategory with partnerSubCategory
                $categories = PujaSubCategory::query()
                ->join('puja_categories', 'puja_categories.id', '=', 'puja_subcategories.category_id')
                ->select('puja_categories.name as category_name', 'puja_subcategories.*')
                ->orderBy('puja_categories.id', 'DESC')
                ->skip($paginationStart)
                ->take($this->limit)
                ->get();

                $categoryCount = PujaSubCategory::count();
                $totalPages = ceil($categoryCount / $this->limit);
                $totalRecords = $categoryCount;
                $start = ($this->limit * ($page - 1)) + 1;
                $end = min(($this->limit * ($page - 1)) + $this->limit, $totalRecords);

                return view('pages.puja-subcategory', compact('AllCategories','categories', 'totalPages', 'totalRecords', 'start', 'end', 'page'));
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
           return back()->with('error',$e->getMessage());
        }
    }
    #------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

public function addPujaSubCategory(Request $req)
{
    try {
        // ✅ Admin authentication check first
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }

        // ✅ Validate request
        $validator = Validator::make($req->all(), [
            'categoriesId' => 'required|exists:puja_categories,id',
            'name' => 'required|string|max:255|unique:puja_subcategories,name',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->getMessageBag()->toArray(),
            ]);
        }

        DB::beginTransaction();

        // ✅ Create subcategory (image will be updated later)
        $pujaSubCategory = PujaSubCategory::create([
            'category_id' => $req->categoriesId,
            'name'        => $req->name,
            'image'       => null,
        ]);

        $imagePath = null;

        // ✅ Image upload (if exists)
        if ($req->hasFile('image')) {

            $file = $req->file('image');
            $imageContent = file_get_contents($file->getRealPath());
            $extension = $file->getClientOriginalExtension() ?: 'png';

            $imageName = 'pujaSubCategory_' . $pujaSubCategory->id . '_' . time() . '.' . $extension;

            // Upload to active storage (Local / S3 / DO)
            $imagePath = StorageHelper::uploadToActiveStorage(
                $imageContent,
                $imageName,
                'puja_subcategories'
            );

            if (!$imagePath) {
                throw new Exception('Image upload failed');
            }

            $pujaSubCategory->update([
                'image' => $imagePath,
            ]);
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Puja Sub Category added successfully',
        ]);

    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong: ' . $e->getMessage(),
        ]);
        
    }
}


    #--------------------------------------------------------------------------------------------------------------------------------------------------------

    public function editPujaSubCategory(Request $request)
{
    try {
        //  Check admin login
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }

        //  Find the existing subcategory
        $pujaSubCategory = PujaSubCategory::find($request->filed_id);
        if (!$pujaSubCategory) {
            return back()->with('error', 'Puja Sub Category not found!');
        }

        //  Keep existing image by default
        $path = $pujaSubCategory->image;

        //  Handle new image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageContent = file_get_contents($file->getRealPath());
            $extension = $file->getClientOriginalExtension() ?? 'png';
            $time = Carbon::now()->timestamp;
            $imageName = "pujaSubCategory_{$pujaSubCategory->id}_{$time}.{$extension}";

            try {
                //  Upload new image
                $uploadedPath = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'puja_subcategories');

                if ($uploadedPath) {
                    //  Delete old image from storage if exists
                    if ($pujaSubCategory->image && Str::contains($pujaSubCategory->image, 'puja_subcategories/')) {
                        try {
                            $oldPath = str_replace(Storage::disk(config('filesystems.default'))->url(''), '', $pujaSubCategory->image);
                            Storage::disk(config('filesystems.default'))->delete($oldPath);
                        } catch (Exception $delEx) {
                            \Log::warning('Old subcategory image delete failed: ' . $delEx->getMessage());
                        }
                    }

                    $path = $uploadedPath;
                }
            } catch (Exception $ex) {
                return back()->with('error', 'Image upload failed: ' . $ex->getMessage());
            }
        }

        //  Update subcategory details
        $pujaSubCategory->update([
            'category_id' => $request->categoriesId,
            'name' => $request->name,
            'image' => $path,
        ]);

        //  Success message
        return redirect()->route('puja-subcategories-list')->with('message', 'Puja Sub Category updated successfully');

    } catch (Exception $e) {
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}


    #----------------------------------------------------------------------------------------------------------------------------------------------------------
    public function PujaSubCategoryStatus(Request $request)
    {

        try {
            $PujaSubCategory = PujaSubCategory::find($request->status_id);
            if (Auth::guard('web')->check()) {
                $PujaSubCategory->isActive = !$PujaSubCategory->isActive;
                $PujaSubCategory->update();
                return redirect()->route('puja-subcategories-list');
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
            return back()->with('error',$e->getMessage());
        }
    }
    #-----------------------------------------------------------------------------------------------------------------------------------------

     #--------------------------------------------------------------------------------------------------------------------------------

     public function courseCategoryList(Request $request)
     {


         try {
             if (Auth::guard('web')->check()) {
                 $page = $request->page ? $request->page : 1;
                 $paginationStart = ($page - 1) * $this->limit;
                 $categories = CourseCategory::query();
                 $categoryCount = $categories->count();
                 $categories->orderBy('id', 'DESC');
                 $categories->skip($paginationStart);
                 $categories->take($this->limit);
                 $categories = $categories->get();
                 $totalPages = ceil($categoryCount / $this->limit);
                 $totalRecords = $categoryCount;
                 $start = ($this->limit * ($page - 1)) + 1;
                 $end = ($this->limit * ($page - 1)) + $this->limit < $totalRecords
                 ? ($this->limit * ($page - 1)) + $this->limit : $totalRecords;
                 return view(
                     'pages.course-category',
                     compact('categories', 'totalPages', 'totalRecords', 'start', 'end', 'page'));
             } else {
                 return redirect('/admin/login');
             }
         } catch (Exception $e) {
             return back()->with('error',$e->getMessage());
         }

     }

     #-------------------------------------------------------------------------------------------------------------------------
     public function addCourseCategory(Request $req)
{
    try {
        //  Validate input
        $validator = Validator::make($req->all(), [
            'name' => 'required|unique:course_categories',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->getMessageBag()->toArray(),
            ]);
        }

        //  Check admin login
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }

        //  Create course category record first (to get ID)
        $courseCategory = CourseCategory::create([
            'name' => $req->name,
            'image' => '',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        $path = null;

        //  Handle image upload (same logic as puja and astrologer)
        if ($req->hasFile('image')) {
            $file = $req->file('image');
            $imageContent = file_get_contents($file->getRealPath());
            $extension = $file->getClientOriginalExtension() ?? 'png';
            $time = Carbon::now()->timestamp;
            $imageName = "courseCategory_{$courseCategory->id}_{$time}.{$extension}";

            try {
                // Upload using StorageHelper
                $uploadedPath = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'course_categories');

                if ($uploadedPath) {
                    $path = $uploadedPath;
                }
            } catch (Exception $ex) {
                return back()->with('error', 'Image upload failed: ' . $ex->getMessage());
            }
        }

        //  Save final image path
        $courseCategory->update([
            'image' => $path,
        ]);

        //  Success message
        return redirect()->route('course-categories-list')->with('message', 'Data added Successfully');

    } catch (Exception $e) {
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}


     #----------------------------------------------------------------------------------------------------------------------------------

    public function editCourseCategory(Request $request)
{
    try {
        //  Check admin login
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }

        //  Find existing course category
        $courseCategory = CourseCategory::find($request->filed_id);
        if (!$courseCategory) {
            return back()->with('error', 'Course Category not found!');
        }

        //  Keep old image path by default
        $path = $courseCategory->image;

        //  If a new image is uploaded
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageContent = file_get_contents($file->getRealPath());
            $extension = $file->getClientOriginalExtension() ?? 'png';
            $time = Carbon::now()->timestamp;
            $imageName = "courseCategory_{$courseCategory->id}_{$time}.{$extension}";

            try {
                //  Upload image to active storage (local/S3/DO)
                $uploadedPath = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'course_categories');

                if ($uploadedPath) {
                    //  Delete old image if exists
                    if ($courseCategory->image && Str::contains($courseCategory->image, 'course_categories/')) {
                        try {
                            $oldPath = str_replace(Storage::disk(config('filesystems.default'))->url(''), '', $courseCategory->image);
                            Storage::disk(config('filesystems.default'))->delete($oldPath);
                        } catch (Exception $delEx) {
                            \Log::warning('Old course category image delete failed: ' . $delEx->getMessage());
                        }
                    }

                    //  Save new image path
                    $path = $uploadedPath;
                }
            } catch (Exception $ex) {
                return back()->with('error', 'Image upload failed: ' . $ex->getMessage());
            }
        }

        //  Update category data
        $courseCategory->update([
            'name' => $request->name,
            'image' => $path,
            'updated_at' => Carbon::now(),
        ]);

        //  Success response
        return redirect()->route('course-categories-list')->with('message', 'Course Category updated successfully');

    } catch (Exception $e) {
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}


    #-----------------------------------------------------------------------------------------------------------------------------------
    public function CourseCategoryStatus(Request $request)
    {
        try {
            $astrologerCategory = CourseCategory::find($request->status_id);
            if (Auth::guard('web')->check()) {
                $astrologerCategory->isActive = !$astrologerCategory->isActive;
                $astrologerCategory->update();
                return redirect()->route('course-categories-list');
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
            return back()->with('error',$e->getMessage());
        }
    }

    #------------------------------------------------------------------------------------------------------------------------------------


}
