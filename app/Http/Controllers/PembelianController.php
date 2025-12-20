<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Product;
use Illuminate\Http\Request;

class PembelianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datas = Pembelian::with('product')->paginate(10);
        return view('pages.pembelian.index',compact('datas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::get();
        return view('pages.pembelian.create',compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'id_product'=>'required',
            'tgl_beli'=>'required|date',
            'harga_beli'=>'required|numeric',
            'jumlah_beli'=>'required|numeric',
            // 'total'=>'required|numeric',
        ]);

        $validate['total']=$request->harga_beli * $request->jumlah_beli;


        Pembelian::create($validate);

        //Tambah Stok Product
        $product = Product::find($request->id_product);
        $product->increment('stok',$request->jumlah_beli);

        return redirect()->route('pembelian.index')->with('success','Data Pembelian Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pembelian $pembelian)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pembelian $pembelian)
    {
        return view('pages.pembelian.edit',compact('pembelian'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pembelian $pembelian)
    {
        $validate = $request->validate([
            'id_product'=>'required',
            'tgl_beli'=>'required|date',
            'harga_beli'=>'required|numeric',
            'jumlah_beli'=>'required|numeric',
            // 'total'=>'required|numeric',
        ]);

        //Mengembalikan Stok ke normal
        $product_old= Product::find($pembelian->id_product);
        $product_old->decrement('stok',$pembelian->jumlah_beli);


        $validate['total']=$request->harga_beli * $request->jumlah_beli;
        $pembelian->update($validate);

        //
        $product_new= Product::find(id: $request->id_product);
        $product_new->increment('stok',$request->jumlah_beli);

        return redirect()->route('pembelian.index')->with('success Data Pembelian Berhasil Diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pembelian $pembelian)
    {
        $pembelian->delete();

        return back()->with('success','Data Berhasil Dihapus');
    }
}
