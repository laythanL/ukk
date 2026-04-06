@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')

<div class="animate-fade-in">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-8 border-b border-gray-200 pb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                Edit Buku
            </h1>
            <p class="text-gray-500 mt-2">Update informasi data buku di sistem</p>
        </div>

        <a href="/buku"
            class="bg-white text-gray-700 px-5 py-2.5 rounded hover:bg-gray-50 transition-colors text-sm font-medium flex items-center gap-2 border border-gray-200">
            <i class="fa-solid fa-arrow-left text-xs"></i>
            Kembali
        </a>
    </div>

    {{-- FORM CARD --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <form action="{{ route('update_B', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="p-6 md:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">

                    {{-- KATEGORI --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">
                            Kategori
                        </label>
                        <select name="id_kategori"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow appearance-none"
                            required>
                            @foreach($kategoris as $k)
                            <option value="{{ $k->id }}"
                                {{ $book->id_kategori == $k->id ? 'selected' : '' }}>
                                {{ $k->name_kategori }}
                            </option>
                            @endforeach
                        </select>
                        @error('id_kategori')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- JUDUL --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">
                            Judul Buku
                        </label>
                        <input type="text"
                            name="judul"
                            value="{{ $book->judul }}"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow"
                            required>
                        @error('judul')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PENULIS --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">
                            Penulis
                        </label>
                        <input type="text"
                            name="penulis"
                            value="{{ $book->penulis }}"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow"
                            required>
                        @error('penulis')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PENERBIT --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">
                            Penerbit
                        </label>
                        <input type="text"
                            name="penerbit"
                            value="{{ $book->penerbit }}"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow"
                            required>
                        @error('penerbit')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- TAHUN TERBIT --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">
                            Tahun Terbit
                        </label>
                        <input type="number"
                            name="tahun_terbit"
                            value="{{ $book->tahun_terbit }}"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow"
                            required>
                        @error('tahun_terbit')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ISBN --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">
                            ISBN
                        </label>
                        <input type="text"
                            name="isbn"
                            value="{{ $book->isbn }}"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow"
                            required>
                        @error('isbn')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- STOK --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">
                            Stok
                        </label>
                        <input type="number"
                            name="stok"
                            value="{{ $book->stok }}"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow"
                            required>
                        @error('stok')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- HARGA --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">
                            Harga
                        </label>
                        <input type="number"
                            name="harga"
                            value="{{ $book->harga }}"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow"
                            required>
                        @error('harga')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- COVER BUKU --}}
                    <div class="md:col-span-2" x-data="{ imageUrl: null, fileName: '' }">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">
                            Cover Buku
                        </label>

                        <div class="space-y-4">
                            {{-- Current or New Preview --}}
                            <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                                <div class="relative group">
                                    <template x-if="imageUrl">
                                        <img :src="imageUrl" class="w-24 aspect-[3/4] object-cover rounded shadow-sm border border-gray-200 animate-fade-in">
                                    </template>
                                    <template x-if="!imageUrl && '{{ $book->cover_buku }}'">
                                        <img src="{{ asset('cover/'.$book->cover_buku) }}" class="w-24 aspect-[3/4] object-cover rounded shadow-sm border border-gray-200">
                                    </template>
                                    <template x-if="!imageUrl && !'{{ $book->cover_buku }}'">
                                        <div class="w-24 aspect-[3/4] bg-gray-200 rounded flex items-center justify-center border border-gray-300">
                                            <i class="fa-solid fa-image text-gray-400 text-2xl"></i>
                                        </div>
                                    </template>
                                </div>
                                
                                <div class="flex-1 pt-1">
                                    <h4 class="text-sm font-bold text-gray-900" x-text="imageUrl ? 'Preview Cover Baru' : 'Cover Saat Ini'"></h4>
                                    <p class="text-xs text-gray-500 mt-1" x-text="imageUrl ? fileName : ( '{{ $book->cover_buku }}' ? '{{ $book->cover_buku }}' : 'Belum ada cover' )"></p>
                                    
                                    <label class="inline-flex items-center gap-2 mt-4 cursor-pointer bg-white border border-gray-200 text-gray-700 px-3 py-1.5 rounded text-xs font-bold hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-all shadow-sm">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                        Ganti Cover
                                        <input type="file" name="cover_buku" class="hidden" accept="image/*"
                                            @change="
                                                const file = $event.target.files[0];
                                                if (file) {
                                                    fileName = file.name;
                                                    const reader = new FileReader();
                                                    reader.onload = (e) => { imageUrl = e.target.result; };
                                                    reader.readAsDataURL(file);
                                                }
                                            ">
                                    </label>
                                    
                                    <template x-if="imageUrl">
                                        <button type="button" @click="imageUrl = null; fileName = ''" class="ml-2 text-xs text-red-600 hover:underline font-bold">
                                            Batal
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                        
                        @error('cover_buku')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">
                            Deskripsi
                        </label>
                        <textarea
                            name="deskripsi"
                            rows="4"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow resize-none"
                            required>{{ $book->deskripsi }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- FOOTER ACTIONS --}}
            <div class="bg-gray-50 px-6 md:px-8 py-4 border-t border-gray-200 flex justify-end">
                <button type="submit"
                    class="bg-gray-900 text-white px-6 py-2.5 rounded hover:bg-black transition-colors text-sm font-medium flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk text-xs"></i>
                    Update Buku
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
