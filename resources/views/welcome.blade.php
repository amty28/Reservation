@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="bg-indigo-600 text-white h-screen flex flex-col justify-center items-center text-center">
    <h1 class="text-4xl sm:text-4xl font-bold mb-4">Welcome to Sabang Resort Reservation System</h1>
    <p class="text-lg sm:text-2xl mb-8">Book your stay at our luxurious resort with just a few clicks.</p>
    
    <!-- Authentication Links -->
    @auth
        <div>
            <a href="{{ route('dashboard') }}" class="bg-indigo-800 hover:bg-indigo-700 text-white py-3 px-6 rounded-md text-xl">Go to Dashboard</a>
        </div>
    @else
        <div>
            <a href="{{ route('login') }}" class="bg-white hover:bg-gray-200 text-indigo-600 py-3 px-6 rounded-md text-xl mr-4">Login</a>
            <a href="{{ route('register') }}" class="bg-white hover:bg-gray-200 text-indigo-600 py-3 px-6 rounded-md text-xl">Register</a>
        </div>
    @endauth
</div>

<!-- About Section -->
<div class="bg-white py-20 px-6">
    <div class="max-w-7xl mx-auto text-center">
        <h2 class="text-3xl font-semibold text-gray-900 mb-4">Our Services</h2>
        <p class="text-lg text-gray-600 mb-8">We provide exceptional services to ensure your stay is comfortable and enjoyable.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div class="bg-indigo-50 p-6 rounded-lg shadow-md">
                <h3 class="text-2xl font-semibold text-indigo-600 mb-4">Luxurious Rooms</h3>
                <p class="text-gray-600">Our rooms are designed to provide maximum comfort with modern amenities.</p>
            </div>

            <!-- Service 2 -->
            <div class="bg-indigo-50 p-6 rounded-lg shadow-md">
                <h3 class="text-2xl font-semibold text-indigo-600 mb-4">Excellent Dining</h3>
                <p class="text-gray-600">Enjoy delicious meals prepared by our expert chefs in a stunning setting.</p>
            </div>

            <!-- Service 3 -->
            <div class="bg-indigo-50 p-6 rounded-lg shadow-md">
                <h3 class="text-2xl font-semibold text-indigo-600 mb-4">Spa and Wellness</h3>
                <p class="text-gray-600">Relax and rejuvenate with our luxury spa and wellness packages.</p>
            </div>
        </div>
    </div>
</div>

<!-- Footer Section -->
<footer class="bg-gray-800 text-white py-6">
    <div class="max-w-7xl mx-auto text-center">
        <p>&copy; {{ date('Y') }} Reservation System. All rights reserved.</p>
    </div>
</footer>
@endsection
