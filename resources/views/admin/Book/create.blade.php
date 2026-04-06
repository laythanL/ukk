@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')

<div class="animate-fade-in">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-8 border-b border-gray-200 pb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                Tambah Buku
            </h1>
            <p class="text-gray-500 mt-2">Tambahkan buku baru ke dalam koleksi pustaka</p>
        </div>

        <a href="/buku"
            class="bg-white text-gray-700 px-5 py-2.5 rounded hover:bg-gray-50 transition-colors text-sm font-medium flex items-center gap-2 border border-gray-200">
            <i class="fa-solid fa-arrow-left text-xs"></i>
            Kembali
        </a>
    </div>

    {{-- FORM CARD --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <form action="{{ route('store_B') }}" method="POST" enctype="multipart/form-data">
            @csrf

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
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            @foreach($kategoris as $k)
                            <option value="{{ $k->id }}">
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
                            placeholder="Masukkan judul buku"
                            value="{{ old('judul') }}"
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
                            placeholder="Masukkan nama penulis"
                            value="{{ old('penulis') }}"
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
                            placeholder="Masukkan nama penerbit"
                            value="{{ old('penerbit') }}"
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
                            placeholder="Contoh: 2024"
                            value="{{ old('tahun_terbit') }}"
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
                            placeholder="Masukkan ISBN buku"
                            value="{{ old('isbn') }}"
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
                            placeholder="Jumlah stok"
                            value="{{ old('stok') }}"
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
                            placeholder="Harga dalam Rupiah"
                            value="{{ old('harga') }}"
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
                            {{-- Preview Area --}}
                            <template x-if="imageUrl">
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg border border-gray-200 animate-fade-in">
                                    <img :src="imageUrl" class="w-20 aspect-[3/4] object-cover rounded shadow-sm border border-gray-200">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate" x-text="fileName"></p>
                                        <button type="button" @click="imageUrl = null; fileName = ''; $refs.fileInput.value = ''" 
                                            class="text-xs text-red-600 hover:text-red-700 mt-1 font-medium flex items-center gap-1">
                                            <i class="fa-solid fa-trash-can text-[10px]"></i> Hapus & Ganti
                                        </button>
                                    </div>
                                </div>
                            </template>

                            {{-- Upload Dropzone --}}
                            <label x-show="!imageUrl" 
                                class="flex flex-col items-center justify-center gap-3 bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg px-4 py-8 cursor-pointer hover:border-gray-900 hover:bg-white transition-all group">
                                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center border border-gray-200 group-hover:scale-110 transition-transform shadow-sm">
                                    <i class="fa-solid fa-cloud-arrow-up text-gray-400 group-hover:text-gray-900 text-lg"></i>
                                </div>
                                <div class="text-center">
                                    <span class="text-sm font-medium text-gray-900">Klik untuk upload cover buku</span>
                                    <p class="text-xs text-gray-500 mt-1">PNG, JPG atau JPEG (Maks. 2MB)</p>
                                </div>
                                <input type="file" name="cover_buku" x-ref="fileInput" class="hidden" accept="image/*"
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
                            placeholder="Tulis deskripsi buku..."
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow resize-none"
                            required>{{ old('deskripsi') }}</textarea>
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
                    <i class="fa-solid fa-plus text-xs"></i>
                    Simpan Buku
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
