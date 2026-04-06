@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="flex items-center justify-center py-12 px-6">
    <div class="w-full max-w-md">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun</h1>
            <p class="text-gray-500">Daftarkan diri Anda untuk mulai meminjam buku.</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-8">
            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" id="name" name="name" placeholder="Masukkan nama Anda" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 transition-colors text-sm">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan email aktif Anda" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 transition-colors text-sm">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" id="password" name="password" placeholder="Buat password" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 transition-colors text-sm">
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">Alamat Tinggal</label>
                    <input type="text" id="alamat" name="alamat" placeholder="Masukkan alamat lengkap Anda" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 transition-colors text-sm">
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-gray-900 text-white font-medium py-3 rounded-lg hover:bg-black transition-colors text-sm">
                        Daftar Akun
                    </button>
                </div>
            </form>
        </div>

        <p class="text-center text-sm text-gray-500 mt-8">
            Sudah punya akun? 
            <a href="{{ route('login_f') }}" class="font-medium text-gray-900 hover:underline">Masuk di sini</a>
        </p>

    </div>
</div>
@endsection
