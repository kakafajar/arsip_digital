<div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-50" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-50" x-transition:leave-end="opacity-0" class="fixed inset-0 z-20 bg-black md:hidden"></div>

<aside 
    class="fixed inset-y-0 left-0 z-30 bg-white border-r border-gray-200 transition-all duration-300 ease-in-out overflow-hidden md:static"
    :class="{
        'translate-x-0 w-64': sidebarOpen,
        '-translate-x-full w-64': !sidebarOpen && window.innerWidth < 768,
        'w-0': !sidebarOpen && window.innerWidth >= 768,
        'w-64': sidebarOpen && window.innerWidth >= 768
    }"
>
    <div class="w-64 h-full overflow-y-auto">
        <div class="flex items-center justify-center h-16 bg-white border-b border-gray-100">
            <a href="{{ route('dashboard') }}" class="text-bulog-700 text-2xl font-bold uppercase tracking-wider flex items-center gap-2">
                <!-- Icon -->
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            E-Arsip
        </a>
    </div>
    <nav class="text-white text-base font-semibold pt-3 space-y-1">
        
        <a href="{{ route('dashboard') }}" class="flex items-center active-nav-link text-gray-600 py-3 pl-6 nav-item hover:bg-gray-50 hover:text-green-500 {{ request()->routeIs('dashboard') ? 'bg-green-50 border-l-4 border-green-500 text-green-600' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            Dashboard
        </a>

        <!-- Surat Masuk (Admin & Staff) -->

        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex items-center w-full text-gray-600 py-3 pl-6 nav-item hover:bg-gray-50 hover:text-green-500 focus:outline-none">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                Surat Masuk
                <svg :class="{'rotate-180': open}" class="w-4 h-4 ml-auto mr-4 transition-transform transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div x-show="open" class="bg-gray-50" style="display: none;">
                <a href="{{ route('surat-masuk.index', ['jenis' => 'internal']) }}" class="block py-2 pl-14 text-sm hover:text-green-500 text-gray-600 hover:bg-gray-100">Internal</a>
                <a href="{{ route('surat-masuk.index', ['jenis' => 'eksternal']) }}" class="block py-2 pl-14 text-sm hover:text-green-500 text-gray-600 hover:bg-gray-100">Eksternal</a>
            </div>
        </div>


        <!-- Surat Keluar (Admin & Staff) -->

        <a href="{{ route('surat-keluar.index') }}" class="flex items-center text-gray-600 py-3 pl-6 nav-item hover:bg-gray-50 hover:text-green-500">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
            Surat Keluar
        </a>

        <!-- Arsip & Laporan (All or Admin/Pimpinan?) -->
        <a href="{{ route('arsip.index') }}" class="flex items-center text-gray-600 py-3 pl-6 nav-item hover:bg-gray-50 hover:text-green-500">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
            Arsip Surat
        </a>
        
        <a href="#" class="flex items-center text-gray-600 py-3 pl-6 nav-item hover:bg-gray-50 hover:text-green-500">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Laporan
        </a>

        <!-- Manajemen User (Admin Only) -->

        <a href="#" class="flex items-center text-gray-600 py-3 pl-6 nav-item hover:bg-gray-50 hover:text-green-500">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            Manajemen User
        </a>
        <a href="#" class="flex items-center text-gray-600 py-3 pl-6 nav-item hover:bg-gray-50 hover:text-green-500">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            Pengaturan
        </a>


    </nav>
    </div>
</aside>
