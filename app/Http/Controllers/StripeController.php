<?php

namespace App\Http\Controllers;

use Stripe\Stripe;
use Illuminate\Http\Request;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StripeCheckoutRequest;

class StripeController extends Controller
{
    public function checkout(StripeCheckoutRequest $request)
    {
        $validated = $request->validated();

        Stripe::setApiKey(config('stripe.sk'));

        $lineItem =                 [
            'price_data' => [
                'currency' => 'usd',
                'product_data' => [
                    'name' => 'Room Booking #'. $validated['room_id'],
                ],
                'unit_amount' => (int)($validated['price'] * 100)
            ],
            'quantity' => 1,
        ];

        $session = Session::create([
            'payment_method_types' => ['card'],
            'customer_email' => 'justin@gmail.com',
            'line_items' =>[$lineItem],
            'mode' => 'payment',
            'success_url' => config('app.frontend_url') . '/checkout/success?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => config('app.frontend_url') . '/checkout/cancelled?session_id={CHECKOUT_SESSION_ID}',
        ]);

        // booking not yet paid
        // Booking Created

        return response()->json([
            'stripe_checkout_url' => $session->url,
            'session_id' => $session->id
        ]);
    }

    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {

        }

        Stripe::setApiKey(config('stripe.sk'));

        try {
            $session = Session::retrieve($sessionId);

            if ($session) {
                // Booking Updated update paid_at, status
            }

        } catch(\Throwable $e) {
            return response()->json(['error' => 'Stripe error', 'message' => $e->getMessage()], 500);
        }

        return response()->json([
            'message' => 'Payment not completed'
        ]);
    }
}
