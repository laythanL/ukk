@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
<div class="max-w-4xl mx-auto px-6 lg:px-8 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Pengaturan Akun</h1>
        <p class="text-gray-600">Kelola informasi profil dan pengaturan keamanan akun Anda.</p>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="bg-gray-50 border border-gray-200 text-gray-900 px-6 py-4 rounded-lg flex items-center gap-3 mb-8">
            <i class="fa-solid fa-check text-green-600"></i>
            <span class="font-medium text-sm">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-gray-50 border border-gray-200 text-gray-900 px-6 py-4 rounded-lg flex items-center gap-3 mb-8">
            <i class="fa-solid fa-xmark text-red-600"></i>
            <span class="font-medium text-sm">{{ session('error') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-lg flex flex-col gap-2 mb-8">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span class="font-bold text-sm">Ada kesalahan pada input Anda:</span>
            </div>
            <ul class="list-disc pl-8 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        {{-- LEFT SIDE: Sidenav (Optional) --}}
        <div class="md:col-span-1 border-r border-gray-100 pr-4">
            <div class="flex flex-col gap-2">
                <a href="#" class="px-4 py-3 bg-gray-50 text-gray-900 rounded-lg font-medium border border-gray-200 flex items-center gap-3">
                    <i class="fa-regular fa-user text-gray-600"></i> Profil Saya
                </a>
                @if(auth()->user()->role == 'user')
                <a href="{{ route('order.history') }}" class="px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg font-medium transition-colors flex items-center gap-3">
                    <i class="fa-solid fa-clock-rotate-left text-gray-400"></i> Riwayat Pesanan
                </a>
                @endif
                <a href="/logout" class="px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg font-medium transition-colors flex items-center gap-3 mt-4">
                    <i class="fa-solid fa-arrow-right-from-bracket text-red-400"></i> Keluar
                </a>
            </div>
        </div>

        {{-- RIGHT SIDE: Forms --}}
        <div class="md:col-span-2 flex flex-col gap-10">
            
            {{-- Update Info Form --}}
            <section class="bg-white border border-gray-200 rounded-xl p-6 md:p-8">
                <div class="mb-6 border-b border-gray-100 pb-4">
                    <h2 class="text-xl font-bold text-gray-900 mb-1">Informasi Profil</h2>
                    <p class="text-sm text-gray-500">Perbarui nama dan alamat email akun Anda.</p>
                </div>
                
                <form action="{{ route('profile.update') }}" method="POST" class="flex flex-col gap-5">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all">
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Alamat Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all">
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-6 py-2.5 bg-gray-900 text-white font-medium rounded-lg hover:bg-black transition-colors">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </section>

            {{-- Update Password Form --}}
            <section class="bg-white border border-gray-200 rounded-xl p-6 md:p-8">
                <div class="mb-6 border-b border-gray-100 pb-4">
                    <h2 class="text-xl font-bold text-gray-900 mb-1">Ubah Password</h2>
                    <p class="text-sm text-gray-500">Pastikan akun Anda menggunakan password yang panjang agar tetap aman.</p>
                </div>
                
                <form action="{{ route('profile.password') }}" method="POST" class="flex flex-col gap-5">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1.5">Password Saat Ini</label>
                        <input type="password" name="current_password" id="current_password" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all">
                    </div>
                    
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password Baru</label>
                        <input type="password" name="password" id="password" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all">
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="px-6 py-2.5 bg-gray-900 text-white font-medium rounded-lg hover:bg-black transition-colors">
                            Perbarui Password
                        </button>
                    </div>
                </form>
            </section>

        </div>
    </div>

</div>
@endsection
