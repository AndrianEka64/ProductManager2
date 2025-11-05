<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function beranda(){
        $totalProduk = Product::count();
        $totalStok   = Product::sum('stok');
        return view('beranda', compact('totalProduk', 'totalStok'));
    }
}
