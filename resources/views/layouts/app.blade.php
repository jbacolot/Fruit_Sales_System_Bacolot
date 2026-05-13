<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white shadow-lg">

        <div class="p-5 border-b">
            <h1 class="text-xl font-bold text-pink-600">
                FRUIT SALES SYSTEM
            </h1>
        </div>

        <nav class="p-4 space-y-2">

            <a href="{{ route('fruits.index') }}"
               class="flex items-center gap-2 p-3 rounded-lg hover:bg-pink-100 transition">
                <span>Fruits</span>
            </a>

            <a href="{{ route('reports.index') }}"
               class="flex items-center gap-2 p-3 rounded-lg hover:bg-pink-100 transition">
                <span>Reports</span>
            </a>

        </nav>

    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col">

        <!-- TOPBAR -->
        <header class="bg-white shadow px-6 py-4 flex justify-between items-center">

            <div class="text-gray-600">
                Welcome, <span class="font-semibold">{{ Auth::user()->name }}</span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                    Logout
                </button>
            </form>

        </header>

        <!-- PAGE CONTENT -->
        <main class="flex-1 p-6">
            {{ $slot }}
        </main>

    </div>

</div>

</body>
</html>