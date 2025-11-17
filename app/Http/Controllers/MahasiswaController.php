<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.latihan_p5.create_mahasiswa');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.tugas_p4.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'alamat' => 'required',
            'matakuliah' => 'required|array|min:1',
            'matakuliah.*.nama' => 'required',
            'matakuliah.*.sks' => 'required|numeric',
            'matakuliah.*.hari' => 'required',
            'matakuliah.*.jam' => 'required',
        ]);

        return view('pages.tugas_p4.result', [
            'nim' => $validated['nim'],
            'nama' => $validated['nama'],
            'alamat' => $validated['alamat'],
            'matakuliah' => $validated['matakuliah']
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        //
    }
}
