@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="flex items-center justify-center py-12 px-6">
    <div class="w-full max-w-md">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang</h1>
            <p class="text-gray-500">Silakan login untuk mengakses akun Anda.</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-8">
            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 transition-colors text-sm">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 transition-colors text-sm">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-gray-900 text-white font-medium py-3 rounded-lg hover:bg-black transition-colors text-sm">
                        Login Sekarang
                    </button>
                </div>
            </form>
        </div>

        <p class="text-center text-sm text-gray-500 mt-8">
            Belum punya akun? 
            <a href="{{ route('register_f') }}" class="font-medium text-gray-900 hover:underline">Daftar di sini</a>
        </p>

    </div>
</div>
@endsection
