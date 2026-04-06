<nav class="fixed top-0 w-full z-50 transition-all duration-300 glass py-3 lg:py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">

        {{-- LOGO --}}
        <a href="{{ route('guest') }}" class="flex items-center gap-2 lg:gap-3 text-gray-900 group">
            <i class="fa-solid fa-book-open text-lg lg:text-xl group-hover:text-gray-600 transition-colors"></i>
            <span class="text-lg lg:text-xl font-bold tracking-tight">
                BookVerse
            </span>
        </a>

        {{-- CENTER SEARCH (Desktop) --}}
        {{-- <div class="hidden md:block flex-1 max-w-md lg:max-w-lg mx-6">
            <form action="{{ auth()->check() && auth()->user()->role == 'user' ? route('dashboard-user') : route('guest') }}" method="GET" class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 text-sm"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul buku atau penulis..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-full text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all">
            </form>
        </div> --}}

        {{-- RIGHT MENU & MOBILE TOGGLE --}}
        <div class="flex items-center gap-4 lg:gap-6">

            {{-- Desktop Actions --}}
            <div class="hidden md:flex items-center gap-6">
                @auth
                    @if(auth()->user()->role == 'user')
                        <a href="{{ route('order.history') }}" class="text-gray-600 hover:text-gray-900 transition-colors" title="Riwayat Pesanan">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </a>
                        <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-gray-900 transition-colors relative" title="Keranjang">
                            <i class="fa-solid fa-bag-shopping"></i>
                            @php
                                $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count();
                            @endphp
                            @if($cartCount > 0)
                                <span class="absolute -top-1.5 -right-1.5 bg-gray-900 text-white text-[10px] font-bold w-4 h-4 flex items-center justify-center rounded-full">{{ $cartCount }}</span>
                            @endif
                        </a>
                    @endif

                    {{-- User Dropdown Desktop --}}
                    <div x-data="{ dropdownOpen: false }" class="relative" @click.away="dropdownOpen = false">
                        <button @click="dropdownOpen = !dropdownOpen" class="flex items-center gap-2 focus:outline-none">
                            <div class="w-8 h-8 rounded bg-gray-100 border border-gray-200 flex items-center justify-center text-sm font-bold text-gray-900">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        </button>
                        <div x-show="dropdownOpen" x-transition class="absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-lg shadow-sm py-2 z-50">
                            <div class="px-4 py-2 border-b border-gray-50 mb-1">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</p>
                            </div>
                            @if(auth()->user()->role == 'admin')
                                <a href="{{ route('dashboard-admin') }}" class="block px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900">Dashboard Admin</a>
                            @else
                            <a href="{{ route('profile.index') }}" class="block px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900">Profil Saya</a>
                            @endif
                            <a href="/logout" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 mt-1 border-t border-gray-50">Logout</a>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login_f') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">Log In</a>
                    <a href="{{ route('register_f') }}" class="text-sm font-medium bg-gray-900 text-white px-5 py-2.5 rounded hover:bg-black transition-colors">Daftar</a>
                @endauth
            </div>

            {{-- Mobile Icons --}}
            <div class="flex md:hidden items-center gap-4">
                @auth
                    @if(auth()->user()->role == 'user')
                        <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-gray-900 transition-colors relative">
                            <i class="fa-solid fa-bag-shopping text-lg"></i>
                            @php
                                $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count();
                            @endphp
                            @if($cartCount > 0)
                                <span class="absolute -top-1.5 -right-1.5 bg-gray-900 text-white text-[10px] font-bold w-4 h-4 flex items-center justify-center rounded-full">{{ $cartCount }}</span>
                            @endif
                        </a>
                    @endif
                @endauth

                {{-- Hamburger Toggle --}}
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-600 hover:text-gray-900 focus:outline-none p-1">
                    <i class="fa-solid fa-bars text-xl" x-show="!mobileMenuOpen"></i>
                    <i class="fa-solid fa-xmark text-xl" x-show="mobileMenuOpen" x-cloak></i>
                </button>
            </div>
        </div>

    </div>

    {{-- MOBILE MENU DROPDOWN --}}
    <div x-show="mobileMenuOpen" x-transition.opacity class="md:hidden bg-white border-t border-gray-100 shadow-lg absolute top-full left-0 w-full" x-cloak>
        <div class="px-4 pt-4 pb-6 space-y-1 max-h-[80vh] overflow-y-auto">
            {{-- Mobile Search --}}
            <div class="mb-4">
                <form action="{{ auth()->check() && auth()->user()->role == 'user' ? route('dashboard-user') : route('guest') }}" method="GET" class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass text-gray-400 text-sm"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku..." class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-gray-900 focus:ring-1 focus:ring-gray-900">
                </form>
            </div>

            @if(auth()->check() && auth()->user()->role == 'user')
                <a href="{{ route('dashboard-user') }}" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Beranda</a>
            @else
                <a href="{{ route('guest') }}" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Beranda</a>
            @endif
            <a href="#koleksi" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Koleksi</a>

            @auth
                <div class="border-t border-gray-100 pt-4 mt-2">
                    <div class="px-3 py-2">
                        <p class="text-sm font-bold text-gray-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                    </div>
                    <a href="{{ route('profile.index') }}" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Profil Saya</a>
                    @if(auth()->user()->role == 'user')
                        <a href="{{ route('order.history') }}" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Riwayat Pesanan</a>
                    @endif
                    <a href="/logout" class="block px-3 py-3 rounded-md text-base font-medium text-red-600 hover:bg-red-50 mt-2">Logout</a>
                </div>
            @else
                <div class="border-t border-gray-100 pt-4 mt-2 flex flex-col gap-2 px-3">
                    <a href="{{ route('login_f') }}" class="block text-center w-full px-4 py-3 rounded-md text-base font-medium text-gray-700 border border-gray-300">Log In</a>
                    <a href="{{ route('register_f') }}" class="block text-center w-full px-4 py-3 rounded-md text-base font-medium bg-gray-900 text-white">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</nav>

{{-- Pre-load fix for x-cloak --}}
<style>
    [x-cloak] { display: none !important; }
</style>
