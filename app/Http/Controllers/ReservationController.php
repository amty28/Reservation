<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    // Show reservation form
    public function showReservationForm()
    {
        return view('reservation.form');
    }

    // Store reservation data
    public function storeReservation(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'room_type' => 'required|string',
            'check_in' => 'required|date',
            'check_out' => 'required|date',
            'amount' => 'required|numeric',
        ]);

        $reservation = Reservation::create([
            'name' => $request->name,
            'email' => $request->email,
            'room_type' => $request->room_type,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'amount' => $request->amount,
        ]);

        // Redirect to payment page after reservation
        return redirect()->route('payment.page', $reservation->id);
    }
}
