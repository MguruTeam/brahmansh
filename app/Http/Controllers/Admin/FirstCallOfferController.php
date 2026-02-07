<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FirstCallOfferController extends Controller
{
    public function index()
    {
        
        $offers = \DB::table('first_call_offers')->get(); 
        return view('pages.first_call_offer', compact('offers'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:first_call_offers,id',
            'price' => 'required|numeric',
            'minutes' => 'required|numeric',
            'astrologer_percent' => 'required|numeric|max:100',
            'admin_percent' => 'required|numeric|max:100',
        ]);
    
        // Seedha us specific ID ko update karega jo form se aayi hai
        \DB::table('first_call_offers')->where('id', $request->id)->update([
            'price' => $request->price,
            'minutes' => $request->minutes,
            'astrologer_percent' => $request->astrologer_percent,
            'admin_percent' => $request->admin_percent,
            'updated_at' => now(),
        ]);
    
        return redirect()->back()->with('success', 'Offer #' . $request->id . ' Updated Successfully!');
    }
}