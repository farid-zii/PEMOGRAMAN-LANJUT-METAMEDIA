<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $datas = Buku::paginate(10);
        if($request->has('search')){
            $datas = Buku::where('isbn', 'like', '%' . $request->search . '%')
                          ->orWhere('judul', 'like', '%' . $request->search . '%')
                          ->paginate(20);
        } else {
            $datas = Buku::paginate(20);
        }
        return view('pages.buku.index', compact('datas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.buku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'isbn' => 'required|unique:bukus,isbn',
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'qty' => 'required|integer|min:0',
            'tahun_terbit' => 'required|digits:4|integer|min:1900|max:' . (date('Y')),
        ]);
        Buku::create($validate);
        return redirect()->route('buku.index')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Buku $buku)
    {
        return view('pages.buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buku $buku)
    {
        return view('pages.buku.edit', compact('buku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Buku $buku)
    {
        $validate = $request->validate([
            'isbn' => 'required|unique:bukus,isbn,' . $buku->id,
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'qty' => 'required|integer|min:0',
            'tahun_terbit' => 'required|digits:4|integer|min:1900|max:' . (date('Y')),
        ]);
        $buku->update($validate);
        return redirect()->route('buku.index')->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Data berhasil dihapus');
    }
}
