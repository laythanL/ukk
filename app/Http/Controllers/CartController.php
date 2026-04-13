<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::where('user_id', Auth::id())->with('book')->get();
        return view('user.cart', compact('carts'));
    }

    public function add(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $qty = $request->input('qty', 1);

        if ($book->stok < $qty) {
            return redirect()->back()->with('error', 'Stok buku tidak mencukupi!');
        }

        $cart = Cart::where('user_id', Auth::id())->where('book_id', $id)->first();

        if ($cart) {
            $newQty = $cart->qty + $qty;
            if ($newQty > $book->stok) {
                return redirect()->back()->with('error', 'Total di keranjang melebihi stok yang tersedia!');
            }
            $cart->update([
                'qty' => $newQty
            ]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'book_id' => $id,
                'qty' => $qty
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Buku berhasil ditambahkan ke keranjang!');
    }
    public function updateQty(Request $request, $id)
    {
        $cart = Cart::where('user_id', Auth::id())->where('id', $id)->first();
        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Barang tidak ditemukan'], 404);
        }

        $qty = $request->input('qty');
        $book = $cart->book;

        if ($qty < 1) {
             return response()->json(['success' => false, 'message' => 'Kuantitas tidak valid'], 400);
        }

        if ($book->stok < $qty) {
            return response()->json(['success' => false, 'message' => 'Stok buku tidak mencukupi!'], 400);
        }

        $cart->update(['qty' => $qty]);
        return response()->json(['success' => true, 'message' => 'Kuantitas diupdate']);
    }


    public function remove(Request $request, $id)
    {
        $cart = Cart::where('user_id', Auth::id())->where('id', $id)->firstOrFail();
        $cart->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Buku berhasil dihapus dari keranjang!']);
        }

        return redirect()->back()->with('success', 'Buku berhasil dihapus dari keranjang!');
    }
}
