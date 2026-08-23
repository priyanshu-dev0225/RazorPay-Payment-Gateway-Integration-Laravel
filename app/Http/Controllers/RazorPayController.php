<?php

namespace App\Http\Controllers;
use Razorpay\Api\Api;

use Illuminate\Http\Request;

class RazorPayController extends Controller
{
    public function PayAmountUsingRazorpay(Request $request){
        $amount =  $request->input('amount');
        // echo "Payment Amount: " . $amount;  

        $api = new API(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        $orderData = [
            'receipt' => 'order_'.rand(1000,9999),
            'amount' => $amount * 100,
            'currency' => 'INR',
            'payment_capture'=> 1
        ];

        $order = $api->order->create($orderData);
        // echo $order['id'];

        return view('payment',['orderId' => $order['id'], 'amount'=>$amount * 100]);
    }

    public function PaymentVerification(Request $request){
        $pay_id = $request->payid;
        $order_id = $request->orderid;
        $sign = $request->sign;

         $api = new API(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

         try{

            $attr = [
                'razorpay_payment_id' => $pay_id,
                'razorpay_order_id' => $order_id,
                'razorpay_signature' => $sign
            ];

            $api->utility->verifyPaymentSignature($attr);
            echo "Payment Succefull: ".$pay_id;

            // Payment Succefull: pay_TTIekeyezEJclo output like this.
            // update oredr table after this.... 

         }catch (\Exception $e){
              echo "Payment Verification Failed.";
         }

    }
}