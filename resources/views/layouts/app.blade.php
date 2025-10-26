<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Reservation System</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.1.2/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <!-- Navbar: Only render if not on the welcome or register pages -->
    @unless(Request::is('register') || Request::is('login') || Request::is('/'))
    <nav class="bg-indigo-600 p-4">
        <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
            <div class="relative flex items-center justify-between h-16">
                <div class="absolute inset-y-0 left-0 flex items-center sm:hidden">
                    <button type="button" class="inline-flex items-center justify-center p-2 rounded-md text-white hover:text-gray-400 hover:bg-indigo-700 focus:outline-none focus:bg-indigo-700 focus:text-white transition duration-150 ease-in-out">
                        <span class="sr-only">Open main menu</span>
                        <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
                <div class="flex-1 flex items-center justify-center sm:items-stretch sm:justify-start">
                    <div class="flex-shrink-0 text-white text-xl">Reservation System</div>
                    <div class="hidden sm:block sm:ml-6">
                        <div class="flex space-x-4">
                            @auth
                                <a href="{{ route('dashboard') }}" class="text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700">Dashboard</a>
                                <a href="{{ route('reservations.index') }}" class="text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700">Reservations</a>
                                <a href="{{ route('logout') }}" class="text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700">Logout</a>
                            @else
                                <a href="{{ route('login') }}" class="text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700">Login</a>
                                <a href="{{ route('register') }}" class="text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700">Register</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    @endunless

    <!-- Main Content -->
    <div class="container mx-auto p-4">
        @yield('content')
    </div>
</body>

</html>
