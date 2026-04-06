@extends('layouts.app')

@section('title','Kategori')

@section('content')

<div class="animate-fade-in">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-8 border-b border-gray-200 pb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                Kategori
            </h1>
            <p class="text-gray-500 mt-2">Kelola kategori buku yang tersedia di perpustakaan</p>
        </div>

        <a href="{{ route('tambah_K') }}" class="bg-gray-900 text-white px-5 py-2.5 rounded hover:bg-black transition-colors text-sm font-medium flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Tambah Kategori
        </a>
    </div>

    {{-- SUCCESS ALERT --}}
    @if(session('success'))
    <div class="bg-gray-50 text-gray-900 px-6 py-4 rounded-lg mb-6 flex items-center gap-3 border border-gray-200">
        <i class="fa-solid fa-check text-green-600"></i>
        <span class="font-medium text-sm">{{ session('success') }}</span>
    </div>
    @endif

    {{-- TABLE SECTION --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-widest border-b border-gray-200">
                    <tr>
                        <th class="py-4 px-6 font-semibold w-24 text-center">No</th>
                        <th class="py-4 px-6 font-semibold">Nama Kategori</th>
                        <th class="py-4 px-6 font-semibold text-center w-48">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($kategori as $k)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-6 text-center text-gray-500 font-medium">
                            {{ $loop->iteration }}
                        </td>
                        <td class="py-4 px-6 font-semibold text-gray-900">
                            {{ $k->name_kategori }}
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('edit_K', $k->id) }}" class="text-gray-500 hover:text-gray-900 transition-colors font-medium border-b border-transparent hover:border-gray-900 pb-0.5">
                                    Edit
                                </a>
                                <span class="text-gray-300">|</span>
                                <form action="{{ route('hapus_K', $k->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus kategori ini?')" class="text-gray-500 hover:text-red-600 transition-colors font-medium border-b border-transparent hover:border-red-600 pb-0.5">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mb-4 text-gray-400 border border-gray-200">
                                    <i class="fa-regular fa-folder text-xl"></i>
                                </div>
                                <p class="font-medium">Belum ada data kategori.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 text-xs text-gray-500 flex justify-between items-center">
            <span>Menampilkan total {{ $kategori->count() ?? 0 }} kategori</span>
        </div>
    </div>

</div>

@endsection
