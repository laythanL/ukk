<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
      protected $fillable = [
        'name_kategori',
    ];

    public function books()
    {

        return $this->hasMany(Book::class, 'id_kategori');

    }
}
