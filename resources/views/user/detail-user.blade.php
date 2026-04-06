@extends('layouts.app')

@section('title', $buku->judul)

@section('content')
<div class="max-w-5xl mx-auto px-6 lg:px-8 py-10">

    {{-- Breadcrumb --}}
    <nav class="flex text-sm text-gray-500 mb-10" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-2">
            <li><a href="{{ route('dashboard-user') }}" class="hover:text-gray-900 transition-colors">Beranda</a></li>
            <li><span class="text-gray-300">/</span></li>
            <li><a href="{{ route('kategori_user', $buku->kategori->id ?? 1) }}" class="hover:text-gray-900 transition-colors">{{ $buku->kategori->name_kategori ?? 'Umum' }}</a></li>
            <li><span class="text-gray-300">/</span></li>
            <li class="text-gray-900 truncate max-w-[200px]">{{ $buku->judul }}</li>
        </ol>
    </nav>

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

    <div class="flex flex-col md:flex-row gap-12 lg:gap-20">
        
        {{-- LEFT: Cover --}}
        <div class="w-full md:w-1/3 shrink-0">
            <div class="w-full aspect-[3/4] bg-gray-100 rounded-xl border border-gray-200 overflow-hidden relative">
                @if($buku->cover_buku)
                    <img src="{{ asset('cover/'.$buku->cover_buku) }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                        <i class="fa-solid fa-book text-5xl"></i>
                    </div>
                @endif
            </div>
        </div>

        {{-- RIGHT: Detail Info --}}
        <div class="w-full md:w-2/3 flex flex-col pt-2">
            
            <div class="mb-6">
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest mb-2">{{ $buku->kategori->name_kategori ?? 'Umum' }}</p>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight mb-2">
                    {{ $buku->judul }}
                </h1>
                <p class="text-lg text-gray-600">{{ $buku->penulis }}</p>
            </div>

            <div class="mb-8">
                <p class="text-3xl font-bold text-gray-900">Rp {{ number_format($buku->harga, 0, ',', '.') }}</p>
            </div>

            {{-- SPECIFICATIONS GRID --}}
            <div class="grid grid-cols-2 gap-y-4 gap-x-8 mb-10 py-6 border-y border-gray-200">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Penerbit</p>
                    <p class="font-medium text-gray-900">{{ $buku->penerbit }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Tahun Rilis</p>
                    <p class="font-medium text-gray-900">{{ $buku->tahun_terbit }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">ISBN</p>
                    <p class="font-medium text-gray-900">{{ $buku->isbn }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Status Stok</p>
                    @if($buku->stok > 0)
                        <p class="font-medium text-gray-900">{{ $buku->stok }} Tersedia</p>
                    @else
                        <p class="font-medium text-gray-500">Habis</p>
                    @endif
                </div>
            </div>

            {{-- DESCRIPTION --}}
            <div class="mb-10">
                <h3 class="text-lg font-bold text-gray-900 mb-3 block">Sinopsis</h3>
                <p class="text-gray-600 leading-relaxed text-justify">
                    {{ $buku->deskripsi }}
                </p>
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="mt-auto">
                @if(auth()->check() && auth()->user()->role == 'user')
                    @if($buku->stok > 0)
                    <form action="{{ route('cart.add', $buku->id) }}" method="POST" class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                        @csrf
                        <div class="flex items-center justify-between border border-gray-300 rounded-lg overflow-hidden w-32 shrink-0 h-14">
                            <button type="button" onclick="let input = document.getElementById('qty'); if(input.value > 1) input.value--" class="px-4 py-3 bg-gray-50 hover:bg-gray-100 text-gray-600 transition-colors w-1/3 flex justify-center items-center text-lg h-full">-</button>
                            <input type="number" name="qty" id="qty" value="1" min="1" max="{{ $buku->stok }}" class="w-1/3 h-full text-center border-none p-0 text-gray-900 bg-transparent font-medium focus:ring-0 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                            <button type="button" onclick="let input = document.getElementById('qty'); if(input.value < {{ $buku->stok }}) input.value++" class="px-4 py-3 bg-gray-50 hover:bg-gray-100 text-gray-600 transition-colors w-1/3 flex justify-center items-center text-lg h-full">+</button>
                        </div>
                        <button type="submit" class="w-full sm:w-auto px-8 py-4 bg-gray-900 text-white font-medium rounded-lg hover:bg-black transition-colors flex items-center justify-center gap-2 h-14">
                            <i class="fa-solid fa-plus text-sm"></i>
                            Tambah ke Keranjang
                        </button>
                    </form>
                    @else
                    <button disabled class="w-full md:w-auto px-10 py-4 bg-gray-100 text-gray-400 font-medium rounded-lg cursor-not-allowed">
                        Stok Habis
                    </button>
                    @endif
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
