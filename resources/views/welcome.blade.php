<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])  <!-- Vite assets -->
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

<!-- Navigation Bar -->
<nav class="bg-blue-500 shadow-md">
    <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
        <div class="relative flex items-center justify-between h-16">
            <div class="absolute inset-y-0 left-0 flex items-center sm:hidden">
                <!-- Mobile menu button (optional) -->
            </div>
            <div class="flex items-center justify-between w-full">
                <div class="flex-shrink-0 text-white text-2xl">
                    {{ config('app.name', 'Laravel') }}
                </div>
                <div class="flex space-x-4">
                    <!-- Navigation Links -->
                    <a href="{{ route('company.search') }}" class="text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700">
                        Search Companies
                    </a>
                    <a href="{{ route('cart.index') }}" class="text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700">
                        Cart
                    </a>

                    <!-- User Authentication Links -->
                    @if (Auth::check())
                        <!-- If the user is logged in, show logout button -->
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700">
                                Logout ({{ Auth::user()->name }})
                            </button>
                        </form>
                    @else
                        <!-- If the user is not logged in, show login and register buttons -->
                        <a href="{{ route('login') }}" class="text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700">
                            Register
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="flex-grow">
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        @yield('content') <!-- The content of the page will be injected here -->
    </div>
</main>

<!-- Footer -->
<footer class="bg-blue-500 text-white py-4 mt-auto">
    <div class="max-w-7xl mx-auto text-center">
        <p>&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
