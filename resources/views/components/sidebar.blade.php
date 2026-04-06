{{-- SIDEBAR OVERLAY --}}
<div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 bg-gray-900/50 z-40 md:hidden" @click="sidebarOpen = false"></div>

{{-- SIDEBAR --}}
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="w-64 bg-gray-50 border-r border-gray-200 fixed inset-y-0 left-0 flex flex-col z-50 transition-transform duration-300 md:translate-x-0 md:static md:w-64 shrink-0 shadow-xl md:shadow-none">

    {{-- LOGO --}}
    <div class="py-6 px-6 flex items-center justify-between border-b border-gray-200/50">
        <div class="flex items-center gap-3">
            <i class="fa-solid fa-book-open text-gray-900"></i>
            <span class="text-lg font-bold text-gray-900 tracking-tight">
                BookVerse Admin.
            </span>
        </div>
        <button @click="sidebarOpen = false" class="md:hidden text-gray-500 hover:text-gray-900">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>
    </div>

    {{-- MENU --}}
    <div class="px-4 flex-1 overflow-y-auto pt-6 pb-6 space-y-1">
        <p class="px-3 text-[11px] font-semibold text-gray-400 uppercase tracking-widest mb-3">Overview</p>

        <a href="{{ route('dashboard-admin') }}"
            class="{{ request()->is('admin') ? 'bg-white border border-gray-200 shadow-sm text-gray-900' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900 border border-transparent' }} flex items-center px-3 py-2 rounded-lg gap-3 text-sm font-medium transition-colors">
            <i class="fa-solid fa-chart-line w-4"></i>
            <span>Dashboard</span>
        </a>

        <a href="/orders"
            class="{{ request()->is('orders*') ? 'bg-white border border-gray-200 shadow-sm text-gray-900' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900 border border-transparent' }} flex items-center px-3 py-2 rounded-lg gap-3 text-sm font-medium transition-colors mt-1">
            <i class="fa-solid fa-bag-shopping w-4"></i>
            <span>Pesanan</span>
        </a>

        <p class="px-3 text-[11px] font-semibold text-gray-400 uppercase tracking-widest mb-3 mt-8">Katalog</p>

        <a href="/kategori"
            class="{{ request()->is('kategori*') ? 'bg-white border border-gray-200 shadow-sm text-gray-900' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900 border border-transparent' }} flex items-center px-3 py-2 rounded-lg gap-3 text-sm font-medium transition-colors">
            <i class="fa-regular fa-folder w-4"></i>
            <span>Kategori</span>
        </a>

        <a href="/buku"
            class="{{ request()->is('buku*') ? 'bg-white border border-gray-200 shadow-sm text-gray-900' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900 border border-transparent' }} flex items-center px-3 py-2 rounded-lg gap-3 text-sm font-medium transition-colors mt-1">
            <i class="fa-solid fa-book w-4"></i>
            <span>Daftar Buku</span>
        </a>

        <p class="px-3 text-[11px] font-semibold text-gray-400 uppercase tracking-widest mb-3 mt-8">Sistem</p>

        <a href="/users"
            class="{{ request()->is('users*') ? 'bg-white border border-gray-200 shadow-sm text-gray-900' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900 border border-transparent' }} flex items-center px-3 py-2 rounded-lg gap-3 text-sm font-medium transition-colors">
            <i class="fa-regular fa-user w-4"></i>
            <span>User</span>
        </a>
    </div>

    {{-- USER PROFILE MINI & LOGOUT --}}
    <div class="p-4 border-t border-gray-200/50">
        <div class="flex items-center gap-3 px-3 py-2 mb-2">
            <div class="w-8 h-8 rounded bg-gray-200 flex items-center justify-center text-gray-700 font-bold text-sm shrink-0">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500 truncate">Administrator</p>
            </div>
        </div>
        <a href="/logout"
            class="flex items-center px-3 py-2 gap-3 rounded-lg text-sm text-gray-600 hover:text-red-600 hover:bg-red-50 transition-colors font-medium">
            <i class="fa-solid fa-arrow-right-from-bracket w-4"></i>
            <span>Keluar</span>
        </a>
    </div>

</aside>
