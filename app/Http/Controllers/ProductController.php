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
        $datas = Product::paginate(10);
        return view('pages.product.index',compact('datas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'nama_produk'=>'required|min:3',
            'harga'=>'required|numeric',
            'stok'=>'required|numeric',
        ]);

        Product::create($validate);

        return redirect()->route('product.index')->with('success','Data Produk Berhasil Ditambahkan');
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
    public function edit(Product $product)
    {
        return view('pages.product.edit',compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validate = $request->validate([
            'nama_produk'=>'required|min:3',
            'harga'=>'required|numeric',
            'stok'=>'required|numeric',
        ]);

        $product->update($validate);

        return redirect()->route('product.index')->with('success','Data Produk Berhasil Diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success','Data Product Berhasil Dihapus');
    }
}
