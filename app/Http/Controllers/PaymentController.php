<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use PayMongo\PaymentIntent; // For PayMongo integration, if you're using PayMongo

class PaymentController extends Controller
{
    // Show payment page (reservation details and payment form)
    public function showPaymentPage($reservationId)
    {
        $reservation = Reservation::findOrFail($reservationId);
        return view('payment.page', compact('reservation'));
    }

    // Process payment logic (PayMongo or GCash API)
    public function processPayment(Request $request, $reservationId)
    {
        $reservation = Reservation::findOrFail($reservationId);

        // 1. Validate the incoming request data
        $request->validate([
            'payment_method' => 'required|string', // E.g., "gcash" or "paymongo"
        ]);

        // 2. Process the payment depending on the method selected
        if ($request->payment_method == 'paymongo') {
            // Call PayMongo API to create a payment intent
            $paymentIntent = $this->createPayMongoPaymentIntent($reservation);

            // Redirect to the PayMongo payment page (or handle payment UI)
            return redirect($paymentIntent->url); // assuming PayMongo returns a URL to complete payment
        } 
        elseif ($request->payment_method == 'gcash') {
            // Call GCash API to initiate payment (handle accordingly)
            $gcashResponse = $this->createGCashPayment($reservation);

            // Handle GCash response, e.g., redirect user to GCash payment page
            return redirect($gcashResponse['payment_url']);
        }

        return redirect()->route('payment.failed');
    }

    // Handle PayMongo payment intent creation
    private function createPayMongoPaymentIntent($reservation)
    {
        // Using PayMongo SDK (make sure you've installed the necessary package)
        // Example of creating a payment intent:
        $paymentIntent = \Paymongo\PaymentIntent::create([
            'amount' => $reservation->amount * 100, // PayMongo accepts amount in cents
            'currency' => 'PHP',
            'payment_method_types' => ['gcash'],
        ]);

        return $paymentIntent;
    }

    // Handle GCash payment API call (example logic)
    private function createGCashPayment($reservation)
    {
        // Example GCash API call (you need to replace this with actual GCash API integration)
        // Here we just mock the response with a payment URL.
        return [
            'payment_url' => 'https://gcash.com/payment-link', // GCash payment URL
        ];
    }

    // Handle the success response after payment (could be a redirect to this URL)
    public function paymentSuccess()
    {
        return view('payment.success');
    }

    // Handle the failed payment (could be a redirect to this URL)
    public function paymentFailed()
    {
        return view('payment.failed');
    }
}
