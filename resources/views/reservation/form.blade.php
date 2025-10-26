@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto p-6 bg-white shadow-md rounded-lg">
    <h2 class="text-2xl font-bold text-center mb-6">Make a Reservation</h2>

    <form method="POST" action="{{ route('reservation.store') }}">
        @csrf

        <div class="mb-4">
            <label for="name" class="block text-sm">Full Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm @error('name') border-red-500 @enderror">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm">Email Address</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm @error('email') border-red-500 @enderror">
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label for="room_type" class="block text-sm">Room Type</label>
            <select name="room_type" id="room_type" required class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm">
                <option value="single">Single</option>
                <option value="double">Double</option>
                <option value="suite">Suite</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="check_in" class="block text-sm">Check-in Date</label>
            <input type="date" name="check_in" id="check_in" required class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm">
        </div>

        <div class="mb-4">
            <label for="check_out" class="block text-sm">Check-out Date</label>
            <input type="date" name="check_out" id="check_out" required class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm">
        </div>

        <div class="mb-4">
            <label for="amount" class="block text-sm">Total Amount</label>
            <input type="number" name="amount" id="amount" value="1000" required class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm">
        </div>

        <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Reserve Now</button>
    </form>
</div>
@endsection
