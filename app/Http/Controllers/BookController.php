<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::with('kategori')->get();
        return view('admin.book.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.book.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    // dd($request->all());
         $request->validate([
            'id_kategori' => 'required',
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required',
            'isbn' => 'required',
            'deskripsi' => 'required',
            'stok' => 'required',
            'harga' => 'required',
            'cover_buku' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // upload cover
        $nama_file = null;

        if ($request->hasFile('cover_buku')) {

            $file = $request->file('cover_buku');

            $nama_file = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('cover'), $nama_file);
        }

        Book::create([
            'id_kategori' => $request->id_kategori,
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'isbn' => $request->isbn,
            'deskripsi' => $request->deskripsi,
            'cover_buku' => $nama_file,
            'stok' => $request->stok,
            'harga' => $request->harga

        ]);

        return redirect()->route("buku")->with('success', 'Buku berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $book = Book::findOrFail($id);

        $kategoris = Kategori::all();

        return view('admin.book.update',compact('book','kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'id_kategori' => 'required',
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required',
            'isbn' => 'required|unique:books,isbn,' . $id,
            'deskripsi' => 'required',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|integer|min:0',
            'cover_buku' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $nama_file = $book->cover_buku;
        if ($request->hasFile('cover_buku')) {
            $file = $request->file('cover_buku');
            $nama_file = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('cover'), $nama_file);
        }

        $book->update([
            'id_kategori' => $request->id_kategori,
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'isbn' => $request->isbn,
            'deskripsi' => $request->deskripsi,
            'cover_buku' => $nama_file,
            'stok' => $request->stok,
            'harga' => $request->harga

        ]);


        return redirect()->route('buku')->with('success','Buku berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $book = Book::findOrFail($id);

        $book->delete();

        return redirect()->route('buku')->with('success','Buku berhasil dihapus');
    }
}
