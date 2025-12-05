<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Product;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datas = Penjualan::with('product')->paginate(10);
        return view('pages.penjualan.index',compact('datas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::get();
        return view('pages.penjualan.create',compact('products'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'id_product' => 'required',
            'tanggal_penjualan'=>'date|required',
            'jumlah'=>'numeric|required'
        ]);

        $product = Product::findOrFail($request->id_product);
        $total_harga = $product->harga * $validate['jumlah'];

        // Check stok
        // dd($product->stok , (int) $request->jumlah );
        if( $product->stok < $request->jumlah ){
            return back()->with('failed','Stok Tidak Cukup!');
        }

        $product->decrement('stok',$request->jumlah);

        $validate['total_harga'] = $total_harga;

        Penjualan::create($validate);


        return redirect()->route('penjualan.index')->with('success','Data Penjualan Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Penjualan $penjualan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penjualan $penjualan)
    {
        $products = Product::get();
        return view('pages.penjualan.edit',compact('products','penjualan'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penjualan $penjualan)
    {
        $validate=$request->validate([
            'id_product'=>'required',
            'jumlah'=>'required|numeric',
            'tanggal_penjualan'=>'required|date'
        ]);

        // if($validate['id_product'] = $penjualan->id){

        // }

        //Mengurangkan stok product
        $product_new = Product::findOrFail($request->id_product);

        //cek stok product
        if($product_new->stok < $request->jumlah)
        {
            return back()->with('error','Stok Tidak Cukup!!');
        }

        $product_new->decrement('stok',$request->jumlah);
        $total_harga = $request->jumlah * $product_new->harga;

        //Kembalikan Stok ke stok Normal
        $product_old = Product::findOrFail($penjualan->id_product);
        $product_old->increment('stok',$penjualan->jumlah);

        $validate['total_harga'] = $total_harga;

        $penjualan->update($validate);


        return redirect()->route('penjualan.index')->with('success','success Data Penjualan Berhasil Ditambahkan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penjualan $penjualan)
    {
        $penjualan->delete();

        return back()->with('success','Data Berhasil Dihapus');
    }
}
