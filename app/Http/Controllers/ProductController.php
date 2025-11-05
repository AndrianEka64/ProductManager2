<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Product::all();
         return view('dashboard',compact('product'));  
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Product::create([
            'nama_produk'=>$request->nama,
            'deskripsi_produk'=>$request->deskripsi,
            'harga'=>$request->harga,
            'stok'=>$request->stok,
        ]);
        return redirect('/dashboard');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
         $product = Product::findOrFail($id);
        return view('/edit',compact('product'));   
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        $product->nama_produk = $request->nama;
        $product->deskripsi_produk = $request->deskripsi;
        $product->harga = $request->harga;
        $product->stok = $request->stok;
        $product->save();
        return redirect('/dashboard');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Product::find($id)->delete();
        return redirect('/dashboard');
    }
}
