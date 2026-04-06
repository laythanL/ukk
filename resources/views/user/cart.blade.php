@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-5xl mx-auto px-6 lg:px-8 py-10">
    
    <div class="mb-8 border-b border-gray-200 pb-6">
        <h1 class="text-3xl font-bold text-gray-900">Keranjang Belanja</h1>
        <p class="text-gray-500 mt-2">Daftar buku yang akan Anda beli.</p>
    </div>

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

    @if($carts->count() > 0)
        <div class="flex flex-col lg:flex-row gap-12 items-start">
            
            {{-- CART ITEMS CATALOG --}}
            <div class="w-full lg:w-2/3">
                <div class="grid grid-cols-12 gap-4 pb-4 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-widest hidden sm:grid">
                    <div class="col-span-6">Buku</div>
                    <div class="col-span-2 text-right">Harga</div>
                    <div class="col-span-2 text-center">Jumlah</div>
                    <div class="col-span-2 text-right">Aksi</div>
                </div>

                <div class="divide-y divide-gray-100">
                    @php $total = 0; @endphp
                    @foreach($carts as $cart)
                    @php $subtotal = $cart->book->harga * $cart->qty; $total += $subtotal; @endphp
                    <div class="py-6 grid grid-cols-1 sm:grid-cols-12 gap-6 items-center">
                        
                        {{-- Book Info --}}
                        <div class="col-span-1 sm:col-span-6 flex items-start gap-4">
                            @if($cart->book->cover_buku)
                                <img src="{{ asset('cover/'.$cart->book->cover_buku) }}" alt="cover" class="w-20 aspect-[3/4] object-cover rounded shadow-sm border border-gray-200">
                            @else
                                <div class="w-20 aspect-[3/4] bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">
                                    <i class="fa-solid fa-image text-xl"></i>
                                </div>
                            @endif
                            <div>
                                <h3 class="font-bold text-gray-900 text-base leading-tight mb-1">{{ $cart->book->judul }}</h3>
                                <p class="text-gray-500 text-sm mb-2">{{ $cart->book->penulis }}</p>
                                <span class="text-xs text-gray-500 border border-gray-200 px-2 py-1 rounded">
                                    Stok: {{ $cart->book->stok }}
                                </span>
                            </div>
                        </div>

                        {{-- Price --}}
                        <div class="col-span-1 sm:col-span-2 text-gray-900 font-semibold sm:text-right">
                            <span class="sm:hidden text-gray-500 font-normal mr-2">Harga:</span>
                            Rp {{ number_format($cart->book->harga, 0, ',', '.') }}
                        </div>

                        {{-- Quantity --}}
                        <div class="col-span-1 sm:col-span-2 flex items-center sm:justify-center">
                            <span class="sm:hidden text-gray-500 font-normal mr-2">Jumlah:</span>
                            <div class="bg-gray-50 px-4 py-2 rounded font-medium text-gray-900 border border-gray-200 text-sm">
                                {{ $cart->qty }}
                            </div>
                        </div>

                        {{-- Action --}}
                        <div class="col-span-1 sm:col-span-2 flex justify-start sm:justify-end">
                            <form action="{{ route('cart.remove', $cart->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-gray-400 hover:text-red-600 font-medium transition-colors border-b border-transparent hover:border-red-600 pb-0.5">
                                    Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                    @endforeach
                </div>
            </div>
            
            {{-- SUMMARY CHECKOUT --}}
            <div class="w-full lg:w-1/3">
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-8 sticky top-28">
                    <h2 class="text-lg font-bold text-gray-900 mb-6 font-sans">Ringkasan Pembayaran</h2>
                    
                    <div class="space-y-4 mb-6 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Total Barang</span>
                            <span class="font-medium text-gray-900">{{ $carts->sum('qty') }} item</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Biaya Layanan</span>
                            <span class="font-medium text-gray-900">Rp 0</span>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-6 mb-8">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 uppercase tracking-widest mb-1">Total Tagihan</span>
                            <span class="text-2xl font-bold text-gray-900">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    
                    <form action="{{ route('checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-gray-900 text-white font-medium py-4 rounded-lg hover:bg-black transition-colors">
                            Bayar Sekarang
                        </button>
                    </form>
                    <div class="mt-4 text-center">
                        <a href="{{ route('dashboard-user') }}" class="text-gray-500 hover:text-gray-900 font-medium animate-under text-sm underline underline-offset-4">
                            Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="border border-gray-200 border-dashed rounded-2xl py-24 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-300">
                <i class="fa-solid fa-bag-shopping text-3xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-3 block font-sans">Keranjang Masih Kosong</h2>
            <p class="text-gray-500 mb-8 max-w-sm mx-auto">Anda belum menambahkan buku apapun. Mari temukan buku menarik hari ini.</p>
            <a href="{{ route('dashboard-user') }}" class="inline-block bg-white border border-gray-200 text-gray-900 font-semibold px-8 py-3 rounded-lg hover:bg-gray-50 transition-colors">
                Jelajahi Katalog
            </a>
        </div>
    @endif
</div>
@endsection
