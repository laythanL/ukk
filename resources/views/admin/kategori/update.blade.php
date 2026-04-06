@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')

<div class="animate-fade-in">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-8 border-b border-gray-200 pb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                Edit Kategori
            </h1>
            <p class="text-gray-500 mt-2">Perbarui informasi kategori di sistem</p>
        </div>

        <a href="/kategori"
            class="bg-white text-gray-700 px-5 py-2.5 rounded hover:bg-gray-50 transition-colors text-sm font-medium flex items-center gap-2 border border-gray-200">
            <i class="fa-solid fa-arrow-left text-xs"></i>
            Kembali
        </a>
    </div>

    {{-- FORM CARD --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden max-w-2xl">

        <form action="{{ route('update_K', $kategori->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="p-6 md:p-8">
                {{-- INPUT --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">
                        Nama Kategori
                    </label>
                    <input type="text"
                        name="name_kategori"
                        placeholder="Masukkan nama kategori"
                        value="{{ $kategori->name_kategori }}"
                        class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow"
                        required>
                    @error('name_kategori')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- FOOTER ACTIONS --}}
            <div class="bg-gray-50 px-6 md:px-8 py-4 border-t border-gray-200 flex justify-end">
                <button type="submit"
                    class="bg-gray-900 text-white px-6 py-2.5 rounded hover:bg-black transition-colors text-sm font-medium flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk text-xs"></i>
                    Update Kategori
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
