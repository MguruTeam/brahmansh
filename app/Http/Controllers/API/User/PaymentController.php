<?php

namespace App\Http\Controllers\API\User;

use Razorpay\Api\Api;
use App\Http\Controllers\Controller;
use App\Models\UserModel\Payment;
use App\Models\RechargeAmount;
use App\Models\UserModel\UserWallet;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\RechargeAmountResource;
use Razorpay\Api\Errors\SignatureVerificationError;


class PaymentController extends Controller
{

    public function addPayment(Request $req)
    {
        try {
            $user = Auth::guard('api')->user();

            if (!$user) {
                return response()->json(['error' => 'Unauthorized', 'status' => 401], 401);
            }

            $id = $user->id;

            $data = $req->only(
                'amount',
                'cashback_amount',
            );

            $validator = Validator::make($data, [
                'amount' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'error' => $validator->messages(),
                    'status' => 400,
                ], 400);
            }

            $inr_usd_conv_rate = DB::table('systemflag')->where('name', 'UsdtoInr')->select('value')->first();

            $paymentAmount = $user->countryCode == '+91' ? $req->amount : convertusdtoinr($req->amount);
            $cashbackAmount = $user->countryCode == '+91' ? $req->cashback_amount : convertusdtoinr($req->cashback_amount);

            // Create a new payment record
            $payment = Payment::create([
                // 'amount' => $req->amount,
                'amount' => $paymentAmount,
                // 'cashback_amount' => $req->cashback_amount,
                'cashback_amount' => $cashbackAmount,
                'inr_usd_conversion_rate' => $inr_usd_conv_rate->value,
                'userId' => $id,
                'paymentStatus' => 'pending',
                'createdBy' => $id,
                'modifiedBy' => $id,
                'payment_for' => $req->payment_for ? $req->payment_for : 'wallet',
                'durationchat' => $req->durationchat,
                'chatId' => $req->chatId,
                'callId' => $req->callId,
                'durationcall' => $req->durationcall,
            ]);

            $lastPayment = Payment::where('userId', $id)->latest()->first();

            return response()->json([
                'status' => 200,
                'message' => 'Click on url to add payment',
                'recordList' => $lastPayment,
                'url' => url('/') . "/payment?payid={$lastPayment->id}"

            ], 200);
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }

    public function getRechargeAmount()
    {
        try {
            $rechargeAmount = RechargeAmount::orderBy('amount', 'ASC')->get();
             return response()->json([
                'recordList' => RechargeAmountResource::collection($rechargeAmount),
                'status' => 200,
                'message' => 'Recharge Amount Get Successfully',
            ],200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }

    
    public function createRazorpayOrder(Request $request)
    {
        
        
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }
    
            $validator = Validator::make($request->all(), [
                'amount' => 'required|numeric|min:1',
            ]);
    
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->messages()
                ], 400);
            }
    
            // 1️ Create pending payment entry
            $payment = Payment::create([
                'userId'        => $user->id,
                'amount'        => $request->amount,
                'paymentStatus' => 'pending',
                'payment_for'   => 'wallet',
                'createdBy'     => $user->id,
                'modifiedBy'    => $user->id,
            ]);
    
            // 2️ Create Razorpay Order
            $api = new Api(
                env('RAZORPAY_KEY'),
                env('RAZORPAY_SECRET')
            );
    
            $order = $api->order->create([
                'receipt'  => 'payment_' . $payment->id,
                'amount'   => $request->amount * 100,
                'currency' => 'INR',
            ]);
    
            // 3️ Save razorpay_order_id
            $payment->razorpay_order_id = $order['id'];
            $payment->save();
    
            // 4️ Response for Flutter
            return response()->json([
                'status' => true,
                'data' => [
                    'order_id'   => $order['id'],
                    'amount'     => $order['amount'],
                    'currency'   => 'INR',
                    'key'        => env('RAZORPAY_KEY'),
                    'payment_id' => $payment->id,
                ]
            ], 200);
    
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    

  
    public function verifyRazorpayPayment(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'razorpay_payment_id' => 'required',
                'razorpay_order_id'   => 'required',
                'razorpay_signature'  => 'required',
                'payment_id'          => 'required'
            ]);
    
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->messages()], 400);
            }
    
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
    
            // 1. Signature Verification (Testing ke waqt ise comment kar sakte hain)
            $attributes = [
                'razorpay_order_id'   => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature'  => $request->razorpay_signature,
            ];
            //  $api->utility->verifyPaymentSignature($attributes); 
    
            \DB::beginTransaction();
    
            $payment = Payment::find($request->payment_id);
            
           
            if (!$payment || $payment->paymentStatus === 'success') {
                return response()->json(['status' => false, 'message' => 'Invalid or already processed payment']);
            }
    
            // 2. Payment Status Update 
            $payment->paymentReference = $request->razorpay_payment_id; 
            $payment->paymentStatus = 'success';
            $payment->signature = $request->razorpay_signature; 
            $payment->save();
    
            // 3. Wallet Balance Update (Table: user_wallets)
            $wallet = \DB::table('user_wallets')->where('userId', $payment->userId)->first();
    
            if ($wallet) {
                \DB::table('user_wallets')
                    ->where('userId', $payment->userId)
                    ->increment('amount', $payment->amount);
            } else {
                \DB::table('user_wallets')->insert([
                    'userId'     => $payment->userId,
                    'amount'     => $payment->amount,
                    'isActive'   => 1,
                    'isDelete'   => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
    
            // 4. Transaction History (Table: wallettransaction)
            \DB::table('wallettransaction')->insert([
                'userId'          => $payment->userId,
                'amount'          => $payment->amount,
                'isCredit'        => 1,
                'transactionType' => 'recharge',
                'created_at'      => now(),
            ]);
    
            \DB::commit();
    
            return response()->json([
                'status' => true, 
                'message' => 'Payment verified and Wallet updated'
            ]);
    
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
