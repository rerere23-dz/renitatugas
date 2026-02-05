<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- LEFT -->
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <div class="w-9 h-9 bg-indigo-600 text-white rounded-lg flex items-center justify-center font-bold">
                        R
                    </div>
                    <span class="font-semibold text-gray-700 hidden sm:block">
                        RenitaApp
                    </span>
                </a>

                <!-- Menu -->
                <div class="hidden sm:flex gap-6">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-2 text-sm font-medium
                       {{ request()->routeIs('dashboard') ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-gray-600 hover:text-indigo-600' }}">
                        🏠 Dashboard
                    </a>

                    <a href="#"
                       class="flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-indigo-600">
                        👥 Users
                    </a>

                    <a href="#"
                       class="flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-indigo-600">
                        📊 Reports
                    </a>
                </div>
            </div>

            <!-- RIGHT -->
            @auth
            <div class="hidden sm:flex sm:items-center">
                <div x-data="{ openUser:false }" class="relative">
                    <button @click="openUser = !openUser"
                        class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-100 transition">
                        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}"
                             class="w-8 h-8 rounded-full">
                        <span class="text-sm text-gray-700">{{ Auth::user()->name }}</span>
                        ⌄
                    </button>

                    <!-- Dropdown -->
                    <div x-show="openUser"
                         @click.outside="openUser=false"
                         x-transition
                         class="absolute right-0 mt-2 w-44 bg-white rounded-xl shadow-lg overflow-hidden">
                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-2 text-sm hover:bg-gray-100">
                            👤 Profile
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full text-left px-4 py-2 text-sm hover:bg-red-50 text-red-600">
                                🚪 Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endauth

            <!-- MOBILE BUTTON -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open"
                    class="p-2 rounded-md text-gray-600 hover:bg-gray-100">
                    ☰
                </button>
            </div>
        </div>
    </div>

    <!-- MOBILE MENU -->
    <div x-show="open" x-transition class="sm:hidden bg-white border-t">
        <a href="{{ route('dashboard') }}" class="block px-4 py-3 hover:bg-gray-100">
            🏠 Dashboard
        </a>
        <a href="#" class="block px-4 py-3 hover:bg-gray-100">
            👥 Users
        </a>
        <a href="#" class="block px-4 py-3 hover:bg-gray-100">
            📊 Reports
        </a>

        <form method="POST" action="{{ route('logout') }}" class="border-t">
            @csrf
            <button class="w-full text-left px-4 py-3 text-red-600 hover:bg-red-50">
                🚪 Logout
            </button>
        </form>
    </div>
</nav>
