@extends('layouts.app')

@section('title','Data Buku')

@section('content')

<div class="animate-fade-in">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-8 border-b border-gray-200 pb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                Data Buku
            </h1>
            <p class="text-gray-500 mt-2">Manajemen seluruh koleksi pustaka buku</p>
        </div>

        <a href="{{ route('tambah_B') }}" class="bg-gray-900 text-white px-5 py-2.5 rounded hover:bg-black transition-colors text-sm font-medium flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Tambah Buku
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
                        <th class="py-4 px-6 font-semibold w-16 text-center">No</th>
                        <th class="py-4 px-6 font-semibold">Buku & Info</th>
                        <th class="py-4 px-6 font-semibold">Tahun/ISBN</th>
                        <th class="py-4 px-6 font-semibold text-center">Stok</th>
                        <th class="py-4 px-6 font-semibold">Harga</th>
                        <th class="py-4 px-6 font-semibold text-center w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($books as $no => $b)
                    <tr class="hover:bg-gray-50 transition-colors">
                        
                        <td class="py-4 px-6 text-center text-gray-500 font-medium">
                            {{ $no + 1 }}
                        </td>
                        
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-4">
                                @if($b->cover_buku)
                                    <img src="{{ asset('cover/'.$b->cover_buku) }}" class="w-12 aspect-[3/4] object-cover rounded border border-gray-200">
                                @else
                                    <div class="w-12 aspect-[3/4] bg-gray-50 rounded border border-gray-200 flex items-center justify-center text-gray-400 text-xs">
                                        <i class="fa-solid fa-image"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-bold text-gray-900 text-base mb-0.5 max-w-[200px] truncate">{{ $b->judul }}</p>
                                    <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">{{ $b->kategori->name_kategori ?? '-' }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="py-4 px-6">
                            <p class="font-semibold text-gray-800">{{ $b->tahun_terbit }}</p>
                            <p class="text-xs text-gray-400">{{ $b->isbn }}</p>
                        </td>

                        <td class="py-4 px-6 text-center">
                            @if($b->stok > 10)
                                <span class="text-green-600 font-bold text-xs border border-green-200 bg-green-50 px-2 py-0.5 rounded">{{ $b->stok }} Pcs</span>
                            @elseif($b->stok > 0)
                                <span class="text-yellow-600 font-bold text-xs border border-yellow-200 bg-yellow-50 px-2 py-0.5 rounded">{{ $b->stok }} Pcs</span>
                            @else
                                <span class="text-gray-500 font-bold text-xs border border-gray-200 bg-gray-50 px-2 py-0.5 rounded">Habis</span>
                            @endif
                        </td>

                        <td class="py-4 px-6 font-semibold text-gray-900">
                            Rp {{ number_format($b->harga) }}
                        </td>

                        <td class="py-4 px-6 text-center">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('edit_B', $b->id) }}" class="text-gray-500 hover:text-gray-900 transition-colors font-medium border-b border-transparent hover:border-gray-900 pb-0.5">
                                    Edit
                                </a>
                                <span class="text-gray-300">|</span>
                                <form action="{{ route('hapus_B', $b->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus buku ini?')" class="text-gray-500 hover:text-red-600 transition-colors font-medium border-b border-transparent hover:border-red-600 pb-0.5">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mb-4 text-gray-400 border border-gray-200">
                                    <i class="fa-solid fa-book text-xl"></i>
                                </div>
                                <p class="font-medium">Belum ada data buku.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 text-xs text-gray-500 flex justify-between items-center">
            <span>Menampilkan total {{ count($books) }} buku</span>
        </div>
    </div>

</div>

@endsection
