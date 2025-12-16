<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe;
use Illuminate\view\view;
class StripePaymentController extends Controller
{
    public function index()
    {
        return view('stripe');
    }

    public function stripeCheckout(Request $request)
    {   
        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
        
        $redirectUrl = route('stripe.checkout.success'). '? session_id={CHECKOUT_SESSION_ID}';

        $response = $stripe->checkout->sessions->create([
            'success_url' =>  $redirectUrl,
            // 'customers_email' => auth()->user()->email,
            'customer_email' => 'akansha@gmail.com',
            'payment_method_types' => ['link','card'],
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $request->product,
                        ],
                        // 'unit_amount' => $request->price,
                        'unit_amount' => 100 * $request->price,
                    ],
                    'quantity' => 1,
                ],
            ],
            'mode' => 'payment',
            'allow_promotion_codes' => true,
        ]);
        return redirect($response['url']);
    }


    public function stripeCheckoutSuccess(Request $request)
    {
        // $session_id = $request->get('session_id');

        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

        $session = $stripe->checkout->sessions->retrieve($request->session_id);
        return redirect()->route('stripe')->with('success', 'Payment successful!');
        // return view('stripe-success', compact('session'));
    }
}
