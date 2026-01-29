<header class="w-full h-16 bg-white py-2 px-6 shadow-sm border-b border-gray-100 flex items-center justify-between">
    <!-- Mobile Hamburger -->
    <!-- Mobile Hamburger -->
    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>

    <div class="flex-1"></div>

    <div x-data="{ open: false }" class="relative">
        <button @click="open = !open" class="relative z-10 block h-10 w-10 text-xl font-bold rounded-full overflow-hidden border-2 border-gray-200 hover:border-bulog-500 focus:outline-none focus:border-bulog-500 bg-gray-100 text-bulog-700 items-center justify-center flex">
            <!-- Initials or Profile Pic -->
            {{ substr(auth()->user()->name, 0, 1) }}
        </button>
        <button x-show="open" @click="open = false" class="h-full w-full fixed inset-0 cursor-default"></button>
        
        <div x-show="open" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 z-20">
            <div class="px-4 py-2 border-b border-gray-100">
                <p class="text-sm text-gray-900 font-semibold">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                <p class="text-xs text-bulog-600 uppercase mt-1">Role: {{ auth()->user()->role }}</p>
            </div>
            
            <a href="#" class="block px-4 py-2 text-gray-800 hover:bg-bulog-800 hover:text-white">Profile</a>
            <a href="#" class="block px-4 py-2 text-gray-800 hover:bg-bulog-800 hover:text-white">Settings</a>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block w-full text-left px-4 py-2 text-gray-800 hover:bg-bulog-800 hover:text-white">
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>
