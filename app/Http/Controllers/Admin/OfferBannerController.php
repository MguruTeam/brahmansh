<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class OfferBannerController extends Controller
{
    // Admin Panel Page Load karne ke liye
    public function index()
    {
        // Hamesha ID 1 wala banner hi uthayenge
        $banner = DB::table('offer_banners')->where('id', 1)->first();
        return view('pages.offer_banner', compact('banner'));
    }

    // Banner Update karne ka Logic
    public function update(Request $request)
    {
        $request->validate([
            'banner_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        try {
            if ($request->hasFile('banner_image')) {
                // 1. Purana Banner check karein aur delete karein taaki storage full na ho
                $oldBanner = DB::table('offer_banners')->where('id', 1)->first();
                if ($oldBanner && $oldBanner->banner_image) {
                    $oldPath = public_path('storage/' . $oldBanner->banner_image);
                    if (File::exists($oldPath)) {
                        File::delete($oldPath);
                    }
                }

                // 2. Naya Banner Upload karein
                $image = $request->file('banner_image');
                $imageName = 'banner_' . time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('storage'), $imageName);

                // 3. Database me Update ya Insert karein (Single Row Logic)
                DB::table('offer_banners')->updateOrInsert(
                    ['id' => 1],
                    [
                        'banner_image' => $imageName,
                        'updated_at' => now()
                    ]
                );

                return redirect()->back()->with('success', 'Offer Banner Updated Successfully!');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    // Flutter App ke liye API
    public function getBanner()
    {
        try {
            $banner = DB::table('offer_banners')->where('id', 1)->first();

            if ($banner) {
                return response()->json([
                    'status' => true,
                    'message' => 'Banner fetched successfully',
                    'image_url' => url('public/storage/' . $banner->banner_image)
                ], 200);
            }

            return response()->json([
                'status' => false,
                'message' => 'No banner found'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}