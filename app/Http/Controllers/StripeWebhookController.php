<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;
use App\Models\Order;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent(
                $payload,
                $sigHeader,
                $secret
            );
        } catch (SignatureVerificationException $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        // ✅ Handle successful payment
        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;

            // echo '<pre>';
            // print_r($session);
            // echo '</pre>';

            // $userId = $session->metadata->user_id;
            // $paymentIntent = $session->payment_intent;

            // 👉 Save order/payment in DB
            $order = new Order;
            $order->saveOrder($session, $type='webhook');
        }

        return response('Webhook handled', 200);

        // return response()->json(['status' => 'success', 'data' => $paymentIntent]);
    }
}
