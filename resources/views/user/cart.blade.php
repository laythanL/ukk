@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-6xl mx-auto px-6 lg:px-8 py-10">
    
    <div class="mb-8 border-b border-gray-200 pb-6">
        <h1 class="text-3xl font-bold text-gray-900">Keranjang Belanja</h1>
        <p class="text-gray-500 mt-2">Daftar buku yang akan Anda beli.</p>
    </div>

    @if(session('success'))
        <div class="bg-gray-50 border border-gray-200 text-gray-900 px-6 py-4 rounded-lg flex items-center gap-3 mb-8">
            <i class="fa-solid fa-check text-green-600"></i>
            <span class="font-medium text-sm">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-gray-50 border border-gray-200 text-gray-900 px-6 py-4 rounded-lg flex items-center gap-3 mb-8">
            <i class="fa-solid fa-xmark text-red-600"></i>
            <span class="font-medium text-sm">{{ session('error') }}</span>
        </div>
    @endif

    @if($carts->count() > 0)
        <div class="flex flex-col lg:flex-row gap-12 items-start" id="cart-container">
            
            {{-- CART ITEMS CATALOG --}}
            <div class="w-full lg:w-2/3">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[600px] border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100 text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em]">
                                <th class="pb-4 text-left font-bold">Buku</th>
                                <th class="pb-4 text-right font-bold">Harga</th>
                                <th class="pb-4 text-center font-bold">Jumlah</th>
                                <th class="pb-4 text-right font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cart-items" class="divide-y divide-gray-50">
                            @php $total = 0; $totalItems = 0; @endphp
                            @foreach($carts as $cart)
                            @php 
                                $subtotal = $cart->book->harga * $cart->qty; 
                                $total += $subtotal; 
                                $totalItems += $cart->qty;
                            @endphp
                            <tr class="cart-item group transition-colors hover:bg-gray-50/50" data-id="{{ $cart->id }}" data-price="{{ $cart->book->harga }}" data-stok="{{ $cart->book->stok }}">
                                {{-- Book Info --}}
                                <td class="py-6 pr-4">
                                    <div class="flex items-center gap-5">
                                        <div class="relative shrink-0">
                                            @if($cart->book->cover_buku)
                                                <img src="{{ asset('cover/'.$cart->book->cover_buku) }}" alt="cover" class="w-16 aspect-[3/4] object-cover rounded-lg shadow-sm border border-gray-100 transition-transform group-hover:scale-[1.02]">
                                            @else
                                                <div class="w-16 aspect-[3/4] bg-gray-50 rounded-lg border border-gray-100 flex items-center justify-center text-gray-300">
                                                    <i class="fa-solid fa-image text-xl"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <h3 class="font-bold text-gray-900 text-base leading-none mb-1.5 truncate">{{ $cart->book->judul }}</h3>
                                            <p class="text-gray-500 text-sm mb-2 truncate">{{ $cart->book->penulis }}</p>
                                            <div class="flex items-center gap-2">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-500 uppercase tracking-tight">
                                                    Stok: <span class="item-stok ml-1 text-gray-900">{{ $cart->book->stok }}</span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Price --}}
                                <td class="py-6 text-right align-middle px-4">
                                    <span class="text-gray-900 font-bold text-base leading-none inline-block min-w-[100px]">Rp {{ number_format($cart->book->harga, 0, ',', '.') }}</span>
                                </td>

                                {{-- Quantity --}}
                                <td class="py-6 text-center align-middle px-4">
                                    <div class="inline-flex items-center border border-gray-200 rounded-xl overflow-hidden h-10 bg-white shadow-sm transition-all focus-within:ring-2 focus-within:ring-gray-100">
                                        <button type="button" onclick="changeQty('{{ $cart->id }}', -1)" class="w-9 h-full flex items-center justify-center bg-gray-50 hover:bg-gray-100 text-gray-500 transition-colors active:bg-gray-200">
                                            <i class="fa-solid fa-minus text-[10px]"></i>
                                        </button>
                                        <input type="number" id="qty-{{ $cart->id }}" value="{{ $cart->qty }}" min="1" max="{{ $cart->book->stok }}" readonly class="w-11 h-full text-center border-none p-0 text-sm text-gray-900 bg-transparent font-bold focus:ring-0 [&::-webkit-inner-spin-button]:appearance-none">
                                        <button type="button" onclick="changeQty('{{ $cart->id }}', 1)" class="w-9 h-full flex items-center justify-center bg-gray-50 hover:bg-gray-100 text-gray-500 transition-colors active:bg-gray-200">
                                            <i class="fa-solid fa-plus text-[10px]"></i>
                                        </button>
                                    </div>
                                </td>

                                {{-- Action --}}
                                <td class="py-6 text-right align-middle">
                                    <button type="button" onclick="removeCart('{{ $cart->id }}')" class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-gray-400 hover:text-red-500 hover:bg-red-50 transition-all duration-200">
                                        <i class="fa-solid fa-trash-can text-base"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            {{-- SUMMARY CHECKOUT --}}
            <div class="w-full lg:w-1/3">
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-8 sticky top-28">
                    <h2 class="text-lg font-bold text-gray-900 mb-6 font-sans">Ringkasan Pembayaran</h2>
                    
                    <div class="space-y-4 mb-6 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Total Barang</span>
                            <span class="font-medium text-gray-900" id="total-items-badge">{{ $totalItems }} item</span>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-6 mb-8">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 uppercase tracking-widest mb-1">Total Tagihan</span>
                            <span class="text-2xl font-bold text-gray-900" id="total-price-badge">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    
                    <a href="{{ route('checkout.page') }}" id="btn-checkout" class="w-full flex justify-center bg-gray-900 text-white font-medium py-4 rounded-lg hover:bg-black transition-colors">
                        Lanjut ke Pembayaran
                    </a>
                    
                    <div class="mt-4 text-center">
                        <a href="{{ route('dashboard-user') }}" class="text-gray-500 hover:text-gray-900 font-medium animate-under text-sm underline underline-offset-4">
                            Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div id="empty-state" class="hidden border border-gray-200 border-dashed rounded-2xl py-24 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-300">
                <i class="fa-solid fa-bag-shopping text-3xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-3 block font-sans">Keranjang Masih Kosong</h2>
            <p class="text-gray-500 mb-8 max-w-sm mx-auto">Anda belum menambahkan buku apapun. Mari temukan buku menarik hari ini.</p>
            <a href="{{ route('dashboard-user') }}" class="inline-block bg-white border border-gray-200 text-gray-900 font-semibold px-8 py-3 rounded-lg hover:bg-gray-50 transition-colors">
                Jelajahi Katalog
            </a>
        </div>

    @else
        <div class="border border-gray-200 border-dashed rounded-2xl py-24 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-300">
                <i class="fa-solid fa-bag-shopping text-3xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-3 block font-sans">Keranjang Masih Kosong</h2>
            <p class="text-gray-500 mb-8 max-w-sm mx-auto">Anda belum menambahkan buku apapun. Mari temukan buku menarik hari ini.</p>
            <a href="{{ route('dashboard-user') }}" class="inline-block bg-white border border-gray-200 text-gray-900 font-semibold px-8 py-3 rounded-lg hover:bg-gray-50 transition-colors">
                Jelajahi Katalog
            </a>
        </div>
    @endif
</div>

<script>
    const formatIDR = (number) => {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number).replace('Rp', 'Rp ').replace(',00', '');
    }

    const recalculateTotal = () => {
        let total = 0;
        let totalItems = 0;
        const items = document.querySelectorAll('.cart-item');
        
        items.forEach(item => {
            const id = item.dataset.id;
            const price = parseInt(item.dataset.price);
            const qty = parseInt(document.getElementById(`qty-${id}`).value);
            total += price * qty;
            totalItems += qty;
        });

        document.getElementById('total-items-badge').innerText = `${totalItems} item`;
        document.getElementById('total-price-badge').innerText = formatIDR(total);

        if (items.length === 0) {
            document.getElementById('cart-container').style.display = 'none';
            document.getElementById('empty-state').classList.remove('hidden');
        }
    }

    const changeQty = async (id, delta) => {
        const input = document.getElementById(`qty-${id}`);
        let currentQty = parseInt(input.value);
        const itemRow = document.querySelector(`.cart-item[data-id="${id}"]`);
        const maxStok = parseInt(itemRow.dataset.stok);

        let newQty = currentQty + delta;
        if (newQty < 1) newQty = 1;
        if (newQty > maxStok) newQty = maxStok;

        if (newQty === currentQty) return;

        input.value = newQty;
        recalculateTotal();

        try {
            const response = await fetch("{{ url('/user/cart/update') }}/" + id, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ qty: newQty })
            });
            const data = await response.json();
            if (!data.success) {
                // revert if failed
                input.value = currentQty;
                recalculateTotal();
                alert(data.message || 'Gagal mengubah jumlah');
            }
        } catch (err) {
            input.value = currentQty;
            recalculateTotal();
            console.error(err);
        }
    }

    const removeCart = async (id) => {
        if (!confirm('Apakah Anda yakin ingin menghapus buku ini dari keranjang?')) return;

        const itemRow = document.querySelector(`.cart-item[data-id="${id}"]`);
        
        try {
            const response = await fetch("{{ url('/user/cart/remove') }}/" + id, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            
            const data = await response.json();
            if (data.success) {
                itemRow.remove();
                recalculateTotal();
            } else {
                alert(data.message || 'Gagal menghapus item');
            }
        } catch (err) {
            console.error(err);
            alert('Gagal menghapus item');
        }
    }
</script>
@endsection
