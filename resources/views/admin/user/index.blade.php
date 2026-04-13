@extends('layouts.app')

@section('title','Data User')

@section('content')

<div class="animate-fade-in">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-8 border-b border-gray-200 pb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                Manajemen User
            </h1>
            <p class="text-gray-500 mt-2">Mengatur data akun pengguna dan aksesibilitas</p>
        </div>

        <a href="{{ route('tambah_U') }}" class="bg-gray-900 text-white px-5 py-2.5 rounded hover:bg-black transition-colors text-sm font-medium flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Tambah User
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
                        <th class="py-4 px-6 font-semibold">Profil User</th>
                        <th class="py-4 px-6 font-semibold">Alamat</th>
                        <th class="py-4 px-6 font-semibold text-center">Role</th>
                        <th class="py-4 px-6 font-semibold text-center w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($users as $no => $u)
                    <tr class="hover:bg-gray-50 transition-colors border-l-2 {{ $u->role == 'admin' ? 'border-gray-900' : 'border-transparent' }}">
                        
                        <td class="py-4 px-6 text-center text-gray-500 font-medium">
                            {{ $no + 1 }}
                        </td>
                        
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded bg-gray-100 border border-gray-200 flex items-center justify-center font-bold text-gray-600">
                                    {{ substr($u->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900 text-base mb-0.5">{{ $u->name }}</p>
                                    <p class="text-xs text-gray-500 tracking-wide">{{ $u->email }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="py-4 px-6">
                            <p class="text-gray-600 line-clamp-2 max-w-[250px]">{{ $u->alamat ?? '-' }}</p>
                        </td>

                        <td class="py-4 px-6 text-center">
                            @if($u->role == 'admin')
                                <span class="bg-gray-900 text-white font-semibold px-2 py-0.5 rounded text-xs uppercase tracking-widest">Admin</span>
                            @else
                                <span class="bg-transparent border border-gray-300 text-gray-600 font-semibold px-2 py-0.5 rounded text-xs uppercase tracking-widest">User</span>
                            @endif
                        </td>

                        <td class="py-4 px-6 text-center">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('edit_U', $u->id) }}" class="text-gray-500 hover:text-gray-900 transition-colors font-medium border-b border-transparent hover:border-gray-900 pb-0.5">
                                    Edit
                                </a>
                                @if(auth()->id() !== $u->id)
                                    <span class="text-gray-300">|</span>
                                    <form action="{{ route('hapus_U', $u->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus user ini?')" class="text-gray-500 hover:text-red-600 transition-colors font-medium border-b border-transparent hover:border-red-600 pb-0.5">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-12 h-12 bg-gray-50 border border-gray-200 rounded-full flex items-center justify-center mb-4 text-gray-400">
                                    <i class="fa-regular fa-user text-xl"></i>
                                </div>
                                <p class="font-medium">Belum ada data user.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 text-xs text-gray-500 flex justify-between items-center">
            <span>Menampilkan total {{ count($users) }} akun terdaftar</span>
        </div>
    </div>

</div>

@endsection
