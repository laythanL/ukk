<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Kategori;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function user(Request $request) {
        $kategoris = Kategori::all();
        $query = Book::with('kategori')->latest();

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('penulis', 'like', '%' . $request->search . '%');
            });
        }

        $books = $query->get();
        return view('user.dashboard-user', compact('books','kategoris'));
    }

      public function detailBook($id)
    {

        $buku = Book::with('kategori')->findOrFail($id);

        return view('user.detail-user', compact('buku'));

    }
        public function kategoriBook($id)
    {
        $kategoris = Kategori::all();

        $books = Book::where('id_kategori',$id)->get();

        return view('user.dashboard-user', compact('books','kategoris'));
    }
}
