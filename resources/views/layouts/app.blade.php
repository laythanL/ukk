<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <title>@yield('title') - BookVerse</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-900 font-sans antialiased selection:bg-gray-900 selection:text-white">

@if(auth()->check() && auth()->user()->role == 'admin')
    <div x-data="{ sidebarOpen: false }" class="flex h-screen bg-white overflow-hidden">
        
        @include('components.sidebar')

        {{-- CONTENT AREA --}}
        <div class="flex-1 flex flex-col min-h-screen overflow-hidden bg-white">
            <!-- Mobile Header (Admin) -->
            <header class="md:hidden bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between z-10">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-book-open text-gray-900"></i>
                    <span class="text-lg font-bold text-gray-900 tracking-tight">BookVerse.</span>
                </div>
                <button @click="sidebarOpen = true" class="text-gray-500 hover:text-gray-900 focus:outline-none">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </header>
            
            <main class="flex-1 overflow-y-auto w-full">
                <div class="p-4 sm:p-8 md:p-12 animate-fade-in w-full max-w-[1400px] mx-auto">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
@else
    <div x-data="{ mobileMenuOpen: false }">
        @include('components.navbar')

        <main class="min-h-screen pt-20 pb-12 animate-fade-in w-full overflow-x-hidden">
            @yield('content')
        </main>
    </div>
@endif

</body>
</html>
