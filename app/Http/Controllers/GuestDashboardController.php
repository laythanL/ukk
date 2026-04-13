<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Kategori;
use Illuminate\Http\Request;

class GuestDashboardController extends Controller
{
    public function guest(Request $request) {
        $kategoris = Kategori::all();
        $query = Book::with('kategori')->latest();

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('penulis', 'like', '%' . $request->search . '%');
            });
        }

        $books = $query->get();
        return view('guest.index', compact('books','kategoris'));
    }

    public function detail($id)
    {

        $buku = Book::with('kategori')->findOrFail($id);

        return view('guest.detail', compact('buku'));

    }

        public function kategori($id)
    {
        $kategoris = Kategori::all();

        $books = Book::where('id_kategori',$id)->get();

        return view('guest.index', compact('books','kategoris'));
    }
}
