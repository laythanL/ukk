@extends('layouts.app')

@section('title','Dashboard Admin')

@section('content')
<div class="animate-fade-in">

    {{-- HEADER & CARDS --}}
    <div class="mb-10 border-b border-gray-200 pb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang, {{ auth()->user()->name }}</h1>
        <p class="text-gray-500">Berikut adalah ringkasan performa sistem BookVerse hari ini.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        
        {{-- KATEGORI CARD --}}
        <div class="bg-white rounded-xl p-6 border border-gray-200 flex items-center gap-6 group hover:border-gray-900 transition-colors">
            <div class="w-16 h-16 rounded bg-gray-50 border border-gray-200 text-gray-600 flex items-center justify-center text-2xl group-hover:bg-gray-900 group-hover:text-white transition-colors">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-widest mb-1">Total Kategori</p>
                <h2 class="text-3xl font-bold text-gray-900">{{ $totalKategori }}</h2>
            </div>
        </div>

        {{-- BUKU CARD --}}
        <div class="bg-white rounded-xl p-6 border border-gray-200 flex items-center gap-6 group hover:border-gray-900 transition-colors">
            <div class="w-16 h-16 rounded bg-gray-50 border border-gray-200 text-gray-600 flex items-center justify-center text-2xl group-hover:bg-gray-900 group-hover:text-white transition-colors">
                <i class="fa-solid fa-book"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-widest mb-1">Total Buku</p>
                <h2 class="text-3xl font-bold text-gray-900">{{ $totalBuku }}</h2>
            </div>
        </div>

        {{-- USER CARD --}}
        <div class="bg-white rounded-xl p-6 border border-gray-200 flex items-center gap-6 group hover:border-gray-900 transition-colors">
            <div class="w-16 h-16 rounded bg-gray-50 border border-gray-200 text-gray-600 flex items-center justify-center text-2xl group-hover:bg-gray-900 group-hover:text-white transition-colors">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-widest mb-1">Pengguna Terdaftar</p>
                <h2 class="text-3xl font-bold text-gray-900">{{ $totalUser }}</h2>
            </div>
        </div>

    </div>

    {{-- QUICK ACTIONS SECTION --}}
    <div>
        <h2 class="text-lg font-bold text-gray-900 mb-6 border-l-4 border-gray-900 pl-3">Aksi Cepat</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="/buku/create" class="bg-white p-6 rounded-xl border border-gray-200 flex flex-col gap-3 hover:bg-gray-50 transition-colors group">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded bg-gray-100 flex items-center justify-center text-gray-600">
                        <i class="fa-solid fa-plus"></i>
                    </div>
                    <h3 class="font-bold text-gray-900">Tambah Buku Baru</h3>
                </div>
                <p class="text-sm text-gray-500">Input data koleksi pustaka terbaru</p>
            </a>
            
            <a href="/kategori/create" class="bg-white p-6 rounded-xl border border-gray-200 flex flex-col gap-3 hover:bg-gray-50 transition-colors group">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded bg-gray-100 flex items-center justify-center text-gray-600">
                        <i class="fa-solid fa-folder-plus"></i>
                    </div>
                    <h3 class="font-bold text-gray-900">Buat Kategori Baru</h3>
                </div>
                <p class="text-sm text-gray-500">Organisasi dan strukturkan katalog buku</p>
            </a>
            
            <a href="/users/create" class="bg-white p-6 rounded-xl border border-gray-200 flex flex-col gap-3 hover:bg-gray-50 transition-colors group">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded bg-gray-100 flex items-center justify-center text-gray-600">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <h3 class="font-bold text-gray-900">Registrasi User</h3>
                </div>
                <p class="text-sm text-gray-500">Daftarkan pengguna atau staf baru ke sistem</p>
            </a>
        </div>
    </div>

</div>
@endsection
