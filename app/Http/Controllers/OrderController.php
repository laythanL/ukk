<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkoutPage()
    {
        $carts = Cart::where('user_id', Auth::id())->with('book')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong!');
        }

        $total = 0;
        foreach($carts as $cart) {
            $total += $cart->qty * $cart->book->harga;
        }

        return view('user.checkout', compact('carts', 'total'));
    }
    public function checkout(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'alamat' => 'required|string',
            'metode_pembayaran' => 'required|string',
        ]);

        $carts = Cart::where('user_id', Auth::id())->with('book')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong!');
        }

        DB::beginTransaction();
        try {
            $totalPrice = 0;
            foreach ($carts as $cart) {
                // Check stock
                if ($cart->book->stok < $cart->qty) {
                    throw new \Exception('Stok buku tidak mencukupi untuk ' . $cart->book->judul);
                }
                $totalPrice += $cart->book->harga * $cart->qty;
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'total_price' => $totalPrice,
                'status' => 'pending', // pending
                'nama_pembeli' => $request->nama_pembeli,
                'email' => $request->email,
                'alamat' => $request->alamat,
                'metode_pembayaran' => $request->metode_pembayaran,
            ]);

            foreach ($carts as $cart) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $cart->book_id,
                    'qty' => $cart->qty,
                    'price' => $cart->book->harga
                ]);

                // Reduce stock
                $cart->book->decrement('stok', $cart->qty);
            }

            // Clear cart
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()->route('order.history')->with('success', 'Checkout berhasil! Silakan segera lakukan pembayaran.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function history()
    {
        $orders = Order::where('user_id', Auth::id())->with('items.book')->orderBy('created_at', 'desc')->get();
        return view('user.history', compact('orders'));
    }

    public function adminIndex()
    {
        $orders = Order::with(['user', 'items.book'])->orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return redirect()->route('admin.orders')->with('success', 'Status pesanan berhasil diperbarui!');
    }
}
