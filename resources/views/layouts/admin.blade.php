<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-indigo-700 text-white flex flex-col">
        <div class="p-6 text-xl font-bold">
            📦 Inventory Database
        </div>

        <nav class="flex-1 px-4 space-y-2">
            <a href="{{ route('dashboard') }}"
               class="block px-4 py-2 rounded hover:bg-indigo-600 transition">
                Dashboard
            </a>

            <a href="#"
               class="block px-4 py-2 rounded hover:bg-indigo-600 transition">
                Users
            </a>

            <a href="#"
               class="block px-4 py-2 rounded hover:bg-indigo-600 transition">
                Divisions
            </a>

            <a href="#"
               class="block px-4 py-2 rounded hover:bg-indigo-600 transition">
                Inventory
            </a>
<a href="{{ route('borrowings.index') }}" class="flex items-center gap-3 px-4 py-2 rounded {{ request()->routeIs('borrowings.*') ? 'bg-indigo-600' : 'hover:bg-indigo-600' }}"> 🔄 Borrowings </a>

        </nav>

        <div class="p-4 border-t border-indigo-600">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full bg-red-500 py-2 rounded hover:bg-red-600">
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
