<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->has('search')){
            $datas = Pelanggan::where('nama', 'like', '%' . $request->search . '%')
                          ->orWhere('alamat', 'like', '%' . $request->search . '%')
                          ->paginate(20);
        } else {
            $datas = Pelanggan::paginate(20);
        }
        return view('pages.pelanggan.index',compact('datas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $today = now()->format('Ymd');

        $latest = Pelanggan::where('id_pel', 'like', "PEL-$today-%")
            ->orderBy('id_pel', 'desc')
            ->first();

        if ($latest) {
            $lastNumber = intval(substr($latest->id_pel, -5)) + 1;
        } else {
            $lastNumber = 1;
        }

        $newId = 'PEL-' . $today . '-' . str_pad($lastNumber, 5, '0', STR_PAD_LEFT);

        // dd($newId);
        return view('pages.pelanggan.create', compact('newId'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate(
            [
                'id_pel'=>'required',
                'nama'=>'required|min:3',
                'tgl_daftar'=>'required|date',
                'alamat'=>'required',
                'jenis'=>'required',
                'daya'=>'required'
            ]
        );

        Pelanggan::create($validate);

        return redirect()->route('pelanggan.index')->with('success','Data Pelanggan Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pelanggan $pelanggan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pelanggan $pelanggan)
    {
        return view('pages.pelanggan.edit',compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pelanggan $pelanggan)
    {
        $validate = $request->validate(
            [
                'nama'=>'required|min:3',
                'tgl_daftar'=>'required|date',
                'alamat'=>'required',
                'jenis'=>'required',
                'daya'=>'required'
            ]
        );

        $pelanggan->update($validate);

        return redirect()->route('pelanggan.index')->with('success','Data Pelanggan Berhasil Diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return back()->with('success','Data Pelanggan Berhasil Dihapus');
    }
}
