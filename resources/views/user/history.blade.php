@extends('layouts.app')

@section('title', 'History Order')

@section('content')
<div class="max-w-5xl mx-auto px-6 lg:px-8 py-10">
    
    <div class="mb-10 pb-6 border-b border-gray-200">
        <h1 class="text-3xl font-bold text-gray-900">Riwayat Pembelian</h1>
        <p class="text-gray-500 mt-2">Daftar transaksi yang pernah Anda lakukan.</p>
    </div>

    @if(session('success'))
        <div class="bg-gray-50 border border-gray-200 text-gray-900 px-6 py-4 rounded-lg flex items-center gap-3 mb-8">
            <i class="fa-solid fa-check text-green-600"></i>
            <span class="font-medium text-sm">{{ session('success') }}</span>
        </div>
    @endif

    @if($orders->count() > 0)
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="border border-gray-200 rounded-xl overflow-hidden bg-white">
                    
                    {{-- Order Header --}}
                    <div class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between border-b border-gray-200 gap-4">
                        <div class="flex items-center gap-6 text-sm">
                            <div>
                                <span class="text-gray-500 uppercase tracking-widest text-xs font-semibold">TGL</span>
                                <p class="text-gray-900 font-medium">{{ $order->created_at->format('d M Y') }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500 uppercase tracking-widest text-xs font-semibold">INV</span>
                                <p class="text-gray-900 font-medium font-mono">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
                            </div>
                        </div>
                        
                        <div>
                            @if($order->status == 'pending')
                                <span class="inline-block px-3 py-1 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded text-xs font-semibold uppercase tracking-wider">
                                    Menunggu
                                </span>
                            @elseif($order->status == 'processing')
                                <span class="inline-block px-3 py-1 bg-blue-50 text-blue-700 border border-blue-200 rounded text-xs font-semibold uppercase tracking-wider">
                                    Diproses
                                </span>
                            @elseif($order->status == 'completed')
                                <span class="inline-block px-3 py-1 bg-green-50 text-green-700 border border-green-200 rounded text-xs font-semibold uppercase tracking-wider">
                                    Selesai
                                </span>
                            @elseif($order->status == 'cancelled')
                                <span class="inline-block px-3 py-1 bg-red-50 text-red-700 border border-red-200 rounded text-xs font-semibold uppercase tracking-wider">
                                    Dibatalkan
                                </span>
                            @else
                                <span class="inline-block px-3 py-1 bg-gray-100 text-gray-700 border border-gray-200 rounded text-xs font-semibold uppercase tracking-wider">
                                    {{ $order->status }}
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    {{-- Order Items --}}
                    <div class="p-6 divide-y divide-gray-100">
                        @foreach($order->items as $item)
                        <div class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                            @if($item->book->cover_buku)
                                <img src="{{ asset('cover/'.$item->book->cover_buku) }}" alt="cover" class="w-16 aspect-[3/4] object-cover border border-gray-200 rounded">
                            @else
                                <div class="w-16 aspect-[3/4] bg-gray-100 border border-gray-200 rounded flex items-center justify-center">
                                    <i class="fa-solid fa-book text-gray-300"></i>
                                </div>
                            @endif
                            
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-900 mb-1">{{ $item->book->judul ?? 'Buku Tidak Diketahui' }}</h3>
                                <p class="text-sm text-gray-500">
                                    {{ $item->qty }} item &times; Rp {{ number_format($item->price, 0, ',', '.') }}
                                </p>
                            </div>
                            
                            <div class="sm:text-right w-full sm:w-auto mt-2 sm:mt-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-gray-100">
                                <p class="font-bold text-gray-900">
                                    Rp {{ number_format($item->qty * $item->price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    {{-- Order Footer --}}
                    <div class="px-6 py-4 bg-gray-50 flex flex-col md:flex-row justify-end items-center border-t border-gray-200 gap-4">
                        <div class="text-center md:text-right">
                            <span class="text-xs text-gray-500 uppercase tracking-widest font-semibold mr-4">Total Akhir:</span>
                            <span class="text-xl font-bold text-gray-900">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="border border-gray-200 border-dashed rounded-2xl py-24 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-300">
                <i class="fa-solid fa-file-invoice text-3xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-3 font-sans">Belum Ada Riwayat</h2>
            <p class="text-gray-500 mb-8">Anda belum pernah melakukan transaksi sekalipun.</p>
            <a href="{{ route('dashboard-user') }}" class="inline-block bg-white border border-gray-200 text-gray-900 font-semibold px-8 py-3 rounded-lg hover:bg-gray-50 transition-colors">
                Mulai Belanja
            </a>
        </div>
    @endif
</div>
@endsection
