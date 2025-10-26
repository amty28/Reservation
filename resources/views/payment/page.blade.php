@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto p-6 bg-white shadow-md rounded-lg">
    <h2 class="text-2xl font-bold text-center mb-4">Complete Your Payment</h2>
    <p>Reservation for: {{ $reservation->name }}</p>
    <p>Total Amount: ₱{{ number_format($reservation->amount, 2) }}</p>

    <form action="{{ route('payment.checkout', $reservation->id) }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="payment_method" class="block text-sm">Choose Payment Method:</label>
            <select name="payment_method" id="payment_method" class="mt-1 block w-full p-2 border rounded">
                <option value="paymongo">PayMongo</option>
                <option value="gcash">GCash</option>
            </select>
        </div>

        <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white rounded hover:bg-indigo-700">
            Proceed to Payment
        </button>
    </form>
</div>
@endsection
