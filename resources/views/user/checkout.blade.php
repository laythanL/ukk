@extends('layouts.app')

@section('title', 'Checkout Pembayaran')

@section('content')
<div class="max-w-6xl mx-auto px-6 lg:px-8 py-10">
    <div class="mb-8 border-b border-gray-200 pb-6">
        <h1 class="text-3xl font-bold text-gray-900">Checkout</h1>
        <p class="text-gray-500 mt-2">Lengkapi data diri dan pilih metode pembayaran.</p>
    </div>

    <form action="{{ route('checkout') }}" method="POST">
        @csrf
        <div class="flex flex-col lg:flex-row gap-12 items-start">
            
            {{-- DATA PEMBELI --}}
            <div class="w-full lg:w-2/3">
                <div class="bg-white border border-gray-200 rounded-xl p-8 mb-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Informasi Pengiriman</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="nama_pembeli" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" name="nama_pembeli" id="nama_pembeli" required value="{{ old('nama_pembeli', auth()->user()->name) }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-gray-900 focus:ring focus:ring-gray-900 focus:ring-opacity-20" placeholder="Masukkan nama lengkap Anda">
                            @error('nama_pembeli')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" id="email" required value="{{ old('email', auth()->user()->email) }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-gray-900 focus:ring focus:ring-gray-900 focus:ring-opacity-20" placeholder="Masukkan alamat email aktif">
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">Alamat Pengiriman Lengkap</label>
                        <textarea name="alamat" id="alamat" rows="4" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-gray-900 focus:ring focus:ring-gray-900 focus:ring-opacity-20" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota, Provinsi, Kode Pos">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-xl p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Metode Pembayaran</h2>

                    <div class="space-y-4">
                        <label class="flex items-center p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors {{ old('metode_pembayaran') == 'Transfer Bank' ? 'bg-gray-50 border-gray-900' : '' }}">
                            <input type="radio" name="metode_pembayaran" value="Transfer Bank" required class="w-5 h-5 text-gray-900 border-gray-300 focus:ring-gray-900" {{ old('metode_pembayaran') == 'Transfer Bank' ? 'checked' : '' }}>
                            <div class="ml-4 flex-1">
                                <p class="font-bold text-gray-900">Transfer Bank (Virtual Account)</p>
                                <p class="text-gray-500 text-sm">Pembayaran instan diproses otomatis</p>
                            </div>
                        </label>
                        
                        <label class="flex items-center p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors {{ old('metode_pembayaran') == 'COD' ? 'bg-gray-50 border-gray-900' : '' }}">
                            <input type="radio" name="metode_pembayaran" value="COD" required class="w-5 h-5 text-gray-900 border-gray-300 focus:ring-gray-900" {{ old('metode_pembayaran') == 'COD' ? 'checked' : '' }}>
                            <div class="ml-4 flex-1">
                                <p class="font-bold text-gray-900">COD (Bayar di Tempat)</p>
                                <p class="text-gray-500 text-sm">Bayar langsung saat pesanan tiba di tujuan</p>
                            </div>
                        </label>

                        @error('metode_pembayaran')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- SUMMARY PESANAN --}}
            <div class="w-full lg:w-1/3">
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-8 sticky top-28">
                    <h2 class="text-lg font-bold text-gray-900 mb-6 font-sans">Detail Pesanan</h2>
                    
                    <div class="space-y-4 mb-6">
                        @foreach($carts as $cart)
                        <div class="flex gap-4">
                            @if($cart->book->cover_buku)
                                <img src="{{ asset('cover/'.$cart->book->cover_buku) }}" alt="cover" class="w-16 h-20 object-cover rounded border border-gray-200">
                            @else
                                <div class="w-16 h-20 bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">
                                    <i class="fa-solid fa-image"></i>
                                </div>
                            @endif
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-900 text-sm leading-tight line-clamp-2">{{ $cart->book->judul }}</h3>
                                <p class="text-gray-500 text-sm mt-1">{{ $cart->qty }} x Rp {{ number_format($cart->book->harga, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="pt-6 mb-8">
                        <div class="flex flex-col border-t border-gray-200 pt-4">
                            <span class="text-xs text-gray-500 uppercase tracking-widest mb-1">Total Tagihan</span>
                            <span class="text-2xl font-bold text-gray-900">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-gray-900 text-white font-medium py-4 rounded-lg hover:bg-black transition-colors">
                        Buat Pesanan Sekarang
                    </button>
                    
                    <div class="mt-4 text-center">
                        <a href="{{ route('cart.index') }}" class="text-gray-500 hover:text-gray-900 font-medium animate-under text-sm underline underline-offset-4">
                            Kembali ke Keranjang
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection
