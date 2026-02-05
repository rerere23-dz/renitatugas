<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-indigo-700 text-white flex flex-col shadow-lg">

        <!-- LOGO -->
        <div class="p-6 text-xl font-bold tracking-wide border-b border-indigo-600">
            📦 Inventory Database

        </div>

        <!-- MENU -->
        <nav class="flex-1 px-3 py-4 space-y-1 text-sm">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-2 rounded
               {{ request()->routeIs('dashboard') ? 'bg-indigo-600' : 'hover:bg-indigo-600' }}">
                <span>Dashboard</span>
            </a>

            <a href="{{ route('divisions.index') }}"
               class="flex items-center gap-3 px-4 py-2 rounded
               {{ request()->routeIs('divisions.*') ? 'bg-indigo-600' : 'hover:bg-indigo-600' }}">
                <span>Divisions</span>
            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-2 rounded hover:bg-indigo-600 opacity-70 cursor-not-allowed">
                <span>Inventories</span>
            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-2 rounded hover:bg-indigo-600 opacity-70 cursor-not-allowed">
                <span>Borrowing</span>
            </a>

        </nav>

        <!-- USER INFO + LOGOUT -->
        <div class="p-4 border-t border-indigo-600 text-sm">
            <div class="mb-3">
                <p class="font-semibold">{{ auth()->user()->name }}</p>
                <p class="text-indigo-200 text-xs">{{ auth()->user()->email }}</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="w-full bg-red-500 py-2 rounded hover:bg-red-600 transition">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- CONTENT -->
    <main class="flex-1 p-6">
        {{ $slot }}
    </main>

</div>
</body>
</html>
