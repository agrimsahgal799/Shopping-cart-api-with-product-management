<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\OrderProducts;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'payment_id',
        'payment_status',
        'order_status',
        'currency',
        'payment_type',
        'subtotal',
        'total',
        'stripe_session_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function saveOrder($session, $type = null)
    {
        $session_id = $session->id;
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
            'type' => $type            
        ];

        $order = $this->firstOrCreate([
            'stripe_session_id' => $session_id
        ], $insert);

        $order_id = $order->id;

        $this->saveOrderProducts($session_id, $order_id);

        return true;
    }

    public function saveOrderProducts($session_id, $order_id)
    {
        $lineItems = StripeSession::allLineItems(
            $session_id,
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

        return true;
    }
}
