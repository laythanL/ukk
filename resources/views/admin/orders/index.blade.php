@extends('layouts.app')

@section('title','Pesanan User')

@section('content')

<div class="animate-fade-in">

    {{-- HEADER --}}
    <div class="mb-8 border-b border-gray-200 pb-6">
        <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
            Manajemen Pesanan
        </h1>
        <p class="text-gray-500 mt-2">Daftar transaksi dan pembaruan status pemesanan pengguna</p>
    </div>

    {{-- SUCCESS ALERT --}}
    @if(session('success'))
    <div class="bg-gray-50 text-gray-900 px-6 py-4 rounded-lg mb-6 flex items-center gap-3 border border-gray-200">
        <i class="fa-solid fa-check text-green-600"></i>
        <span class="font-medium text-sm">{{ session('success') }}</span>
    </div>
    @endif
    @if(session('error'))
    <div class="bg-gray-50 text-gray-900 px-6 py-4 rounded-lg mb-6 flex items-center gap-3 border border-gray-200">
        <i class="fa-solid fa-xmark text-red-600"></i>
        <span class="font-medium text-sm">{{ session('error') }}</span>
    </div>
    @endif

    {{-- TABLE SECTION --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-widest border-b border-gray-200">
                    <tr>
                        <th class="py-4 px-6 font-semibold w-64">ID Pesanan & Waktu</th>
                        <th class="py-4 px-6 font-semibold">Pemesan</th>
                        <th class="py-4 px-6 font-semibold">Detail Buku</th>
                        <th class="py-4 px-6 font-semibold text-right w-40">Total Tagihan</th>
                        <th class="py-4 px-6 font-semibold text-center w-64">Status & Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 transition-colors">
                        
                        {{-- ORDER ID & DATE --}}
                        <td class="py-4 px-6 align-top">
                            <p class="font-bold text-gray-900 text-base mb-1 font-mono">#ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
                            <p class="text-xs text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </td>

                        {{-- CUSTOMER INFO --}}
                        <td class="py-4 px-6 align-top">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded border border-gray-200 bg-gray-50 flex items-center justify-center font-bold text-gray-600 text-xs shrink-0">
                                    {{ substr($order->user->name ?? '?', 0, 1) }}
                                </div>
                                <p class="font-medium text-gray-900">{{ $order->user->name ?? 'User Dihapus' }}</p>
                            </div>
                        </td>

                        {{-- ORDER ITEMS --}}
                        <td class="py-4 px-6 align-top">
                            <div class="space-y-3">
                                @foreach($order->items as $item)
                                <div class="flex items-start gap-3">
                                    <span class="font-bold text-gray-900 text-xs bg-gray-100 border border-gray-200 px-2 py-0.5 rounded">{{ $item->qty }}x</span>
                                    <p class="text-gray-600 text-sm line-clamp-2 leading-tight">
                                        {{ $item->book->judul ?? 'Buku Dihapus' }}
                                    </p>
                                </div>
                                @endforeach
                            </div>
                        </td>

                        {{-- TOTAL PRICE --}}
                        <td class="py-4 px-6 text-right align-top">
                            <p class="font-bold text-gray-900 text-base">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $order->items->sum('qty') }} buku</p>
                        </td>

                        {{-- STATUS FORM --}}
                        <td class="py-4 px-6 align-top">
                            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="max-w-xs mx-auto">
                                @csrf
                                @method('PUT')
                                
                                <div class="relative">
                                    <select name="status" onchange="this.form.submit()" class="w-full appearance-none bg-white border border-gray-200 text-gray-700 py-2 pl-3 pr-8 rounded font-medium focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900 cursor-pointer text-sm shadow-sm
                                        @if($order->status == 'pending') text-yellow-700 bg-yellow-50/50
                                        @elseif($order->status == 'processing') text-blue-700 bg-blue-50/50
                                        @elseif($order->status == 'completed') text-green-700 bg-green-50/50
                                        @elseif($order->status == 'cancelled') text-red-700 bg-red-50/50
                                        @endif
                                    ">
                                        <option value="pending" class="text-yellow-700" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="processing" class="text-blue-700" {{ $order->status == 'processing' ? 'selected' : '' }}>Diproses</option>
                                        <option value="completed" class="text-green-700" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                        <option value="cancelled" class="text-red-700" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                                        <i class="fa-solid fa-chevron-down text-xs"></i>
                                    </div>
                                </div>
                                <p class="text-[10px] text-gray-400 text-center mt-2">Pilih status untuk mengubah</p>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mb-4 text-gray-300 border border-gray-200">
                                    <i class="fa-solid fa-bag-shopping text-xl"></i>
                                </div>
                                <p class="font-medium text-gray-900 mb-1">Daftar kososng</p>
                                <p class="text-sm">Belum ada pesanan yang masuk dari pengguna.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 text-xs text-gray-500 flex justify-between items-center">
            <span>Menampilkan total {{ count($orders) }} transaksi</span>
        </div>
    </div>

</div>

@endsection
