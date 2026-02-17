<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use App\Models\{Order, OrderProducts};

class OrderController extends Controller
{
    public function index(Request $request){
        $orders = Order::with('user')->orderBy('id', 'DESC')->paginate(5);
        // dd($orders);
        // dd($orders->toSql());
        return view('admin.orders.index', compact('orders'));
    }
    
    public function confirm(Request $request){

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = StripeSession::retrieve($request->session_id);

        if ($session->payment_status !== 'paid') {
            return response()->json(['error' => true, 'message' => 'Payment not completed'], 400);
        }

        $order = new Order;
        $order->saveOrder($session);

        /*
        $status = strtolower($session->status);
        switch ($status) {
            case 'pending':
                $status = 'Pending';
                break;
            case 'complete':
                $status = 'Completed';
                break;
            case 'cancel':
                $status = 'Cancelled';
                break;
            default:
                $status = 'Pending';
                break;
        }
        
        $insert = [
            'user_id' => $session->metadata->user_id,
            'payment_id' => $session->payment_intent,
            'payment_status' => $session->payment_status,
            'order_status' => $status,
            'currency' => $session->currency,
            'payment_type' => $session->payment_method_types[0],
            'subtotal' => $session->amount_subtotal / 100,
            'total' => $session->amount_total / 100,
        ];

        
        $order = Order::firstOrCreate([
            'stripe_session_id' => $session->id
        ], $insert);

        $order_id = $order->id;
        
        $lineItems = StripeSession::allLineItems(
            $request->session_id,
            ['limit' => 100]
        );

        foreach ($lineItems->data as $item) {
            
            $product = \Stripe\Product::retrieve(
                $item->price->product
            );

            $productId = $product->metadata->product_id;
            $quantity = $item->quantity;
            $price = $item->price->unit_amount / 100;
            $total_amount = $item->amount_total / 100;

            $orderProducts = [
                'order_id' => $order_id,
                'product_id' => $productId,
                'name' => $item->description,
                'quantity' => $quantity,
                'amount' => $price,
                'total_amount' => $total_amount
            ];

            OrderProducts::firstOrCreate(
                [
                    'order_id'   => $order_id,
                    'product_id' => $productId,
                ],
                $orderProducts
            );
        }
        */

        return response()->json(['success' => true]);
    }

    public function placeOrder(Request $request){
        
        if($request->has('type')){

            // echo '<pre>';// print_r($request->all());// echo '</pre>';

            switch ($request->type) {
                case 'cod':
                    $this->confirmOrder($request);
                    return response()->json(['error'=>false, 'message'=>'Order placed successfully.']);
                default:
                    return response()->json(['error'=>true, 'message'=>'Your order has been failed. No payment method selected.']);
            }
        }
        else{
            return response()->json(['error'=>true, 'message'=>'Your order has been failed. No payment method selected.']);
        }
    }

    public function confirmOrder($orderData){

        switch ($orderData->type) {
            case 'cod':
                $payment_status = 'pending';
                $order_status = 'pending';
            break;
            default:
                $payment_status = 'paid';
                $order_status = 'complete';
            break;
        }

        $order_payload = [
            'user_id' => $orderData->user_id,
            'payment_status' => $payment_status,
            'order_status' => $order_status,
            'currency' => 'inr',
            'payment_type' => $orderData->type,
            'subtotal' => $orderData->subtotal,
            'total' => $orderData->total
        ];

        $order = Order::create($order_payload);
        $order_id = $order->id;

        foreach($orderData->data as $item){
            $orderProducts = [
                'order_id' => $order_id,
                'product_id' => $item['product_id'],
                'name' => $item['name'],
                'quantity' => $item['qty'],
                'amount' => $item['price'],
                'total_amount' => $item['qty'] * $item['price']
            ];

            // echo '<pre>';
            // print_r($orderProducts);
            // echo '</pre>';

            OrderProducts::firstOrCreate(
                [
                    'order_id'   => $order_id,
                    'product_id' => $item['product_id'],
                ],
                $orderProducts
            );
        }

        // echo '<pre>';
        // print_r($order);
        // echo '</pre>';

        return true;
    }

    public function updateOrder(Request $request)
    {
        if($request->order_id && $request->status){
            Order::where('id', $request->order_id)->update(['order_status'=>$request->status]);
            return response()->json(['error'=>false, 'message'=>'Order updated successfully.']);
        }
        else{
            return response()->json(['error'=>true, 'message'=>'Order update request failed!!']);
        }
    }
}
