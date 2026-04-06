<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function count(){
    $totalKategori = Kategori::count();
    $totalBuku = Book::count();
    $totalUser = User::count();

    return view('admin.dashboard-admin', compact(
        'totalKategori',
        'totalBuku',
        'totalUser'
    ));
    }
}
