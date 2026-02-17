<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\Exception\InvalidRequestException;

class StripeController extends Controller
{
    public function createSession(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $payload = $request->all();
        // echo '<pre>';print_r($payload);echo '</pre>';

        if($payload){

            try {
                $sessionData = [];
                $data = $payload['data'];
                $metadata = $payload['metadata'];
                $sessionData['payment_method_types'] = ['card'];
                $sessionData['mode'] = 'payment';

                foreach($data as $item){
                    $sessionData['line_items'][] = [
                        'price_data' => [
                            'currency' => 'inr',
                            'product_data' => [
                                'name' => $item['product_name'],
                                'metadata' => [
                                    'product_id' => $item['product_id'],
                                ],
                            ],
                            'unit_amount' => $item['amount'] * 100,
                        ],
                        'quantity' => $item['quantity']
                    ];
                }

                $sessionData['metadata'] = [
                    'user_id' => $metadata['user_id']
                ];

                $sessionData['success_url'] = $payload['successURL'].'?session_id={CHECKOUT_SESSION_ID}';
                // $sessionData['success_url'] = 'http://127.0.0.1:8085/api/stripe/webhook';
                $sessionData['cancel_url'] = $payload['cancelURL'];
                    
                // echo '<pre>';print_r($sessionData);echo '</pre>';

                $session = Session::create($sessionData);

                // echo '<pre>';print_r($session);echo '</pre>';

                // header("HTTP/1.1 303 See Other");
                // header("Location: " . $session->url);

                return response()->json(['error' => false, 'id' => $session->id, 'url' => $session->url]);
                
            }
            catch(InvalidRequestException $e){
                return response()->json(['error' => 'true', 'message' => $e->getMessage()], 400);
            }
        }
        else{
            return response()->json(['error' => true, 'message' => 'Payment Failed']);
        }
    }
}
