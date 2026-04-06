<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
        protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'deskripsi',
        'cover_buku',
        'stok',
        'harga',
        'id_kategori',
    ];

     public function kategori()
    {

        return $this->belongsTo(Kategori::class, 'id_kategori');

    }
}
