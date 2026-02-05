<aside class="w-64 bg-indigo-700 text-white flex flex-col">
    <div class="p-6 text-xl font-bold">
        📦 Inventory Database
    </div>

    <nav class="flex-1 px-4 space-y-2">

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-4 py-2 rounded
           {{ request()->routeIs('dashboard') ? 'bg-indigo-600' : 'hover:bg-indigo-600' }}">
            Dashboard
        </a>

        <a href="{{ route('divisions.index') }}"
           class="flex items-center gap-3 px-4 py-2 rounded
           {{ request()->routeIs('divisions.*') ? 'bg-indigo-600' : 'hover:bg-indigo-600' }}">
            Divisions
        </a>

        <a href="{{ route('borrowings.index') }}"
           class="flex items-center gap-3 px-4 py-2 rounded
           {{ request()->routeIs('borrowings.*') ? 'bg-indigo-600' : 'hover:bg-indigo-600' }}">
            Borrowings
        </a>

    </nav>

    <div class="p-4 border-t border-indigo-600 text-sm">
        <div class="mb-2">
            👤 {{ auth()->user()->name }}  
