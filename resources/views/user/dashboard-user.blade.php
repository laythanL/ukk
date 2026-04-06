@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<div class="max-w-7xl mx-auto px-6 lg:px-8">

    {{-- HERO SECTION Minimalist --}}
    <div class="bg-gray-50 rounded-2xl p-10 md:p-16 mb-16 border border-gray-200">
        <div class="max-w-2xl">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight mb-6">
                Eksplorasi Dunia<br>
                Lewat Kata-kata.
            </h1>
            <p class="text-gray-600 text-lg mb-8">
                Temukan koleksi buku pilihan dengan pengalaman membaca yang lebih modern dan minimalis.
            </p>
            <a href="#koleksi" class="inline-block bg-gray-900 text-white font-medium px-8 py-3 rounded-lg hover:bg-black transition-colors">
                Lihat Koleksi
            </a>
        </div>
    </div>

    {{-- KATEGORI --}}
    <div class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900 border-l-4 border-gray-900 pl-3">Kategori</h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach($kategoris as $k)
            <a href="{{ route('kategori_user', $k->id) }}"
                class="bg-white border border-gray-200 p-6 rounded-xl hover:border-gray-900 transition-colors flex flex-col items-center justify-center text-center group">
                <i class="fa-solid fa-folder text-gray-400 text-2xl mb-3 group-hover:text-gray-900 transition-colors"></i>
                <h3 class="text-sm font-semibold text-gray-700 group-hover:text-gray-900">{{ $k->name_kategori }}</h3>
            </a>
            @endforeach
        </div>
    </div>

    {{-- SEMUA BUKU --}}
    <div id="koleksi" class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900 border-l-4 border-gray-900 pl-3">Koleksi Terbaru</h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
            @foreach($books as $b)
            <a href="{{ route('detail_user', $b->id) }}"
               class="group flex flex-col items-start">
                
                {{-- COVER --}}
                <div class="w-full aspect-[3/4] bg-gray-100 rounded-lg overflow-hidden mb-4 relative border border-gray-200">
                    @if($b->stok == 0)
                    <div class="absolute inset-0 bg-white/70 backdrop-blur-sm z-10 flex items-center justify-center">
                        <span class="text-gray-900 font-bold text-sm tracking-widest px-3 py-1 bg-white border border-gray-200 rounded">HABIS</span>
                    </div>
                    @endif
                    
                    @if($b->cover_buku)
                        <img src="{{ asset('cover/'.$b->cover_buku) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-300">
                            <i class="fa-solid fa-image text-4xl"></i>
                        </div>
                    @endif
                </div>

                {{-- CONTENT --}}
                <div class="w-full">
                    <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">{{ $b->kategori->name_kategori ?? 'Umum' }}</p>
                    <h2 class="text-base font-semibold text-gray-900 leading-snug line-clamp-2 mb-1 group-hover:underline decoration-2 underline-offset-2">
                        {{ $b->judul }}
                    </h2>
                    <p class="text-sm text-gray-500 mb-2">{{ $b->penulis }}</p>
                    <div class="flex items-center justify-between">
                        <p class="text-gray-900 font-bold">Rp {{ number_format($b->harga, 0, ',', '.') }}</p>
                        <div class="text-gray-400 group-hover:text-gray-900 transition-colors">
                            <i class="fa-solid fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>

</div>
@endsection
