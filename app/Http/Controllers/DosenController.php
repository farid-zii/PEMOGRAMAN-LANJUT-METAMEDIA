<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $dosens = Dosen::when($search, function ($query) use ($search) {
            $query->where('nama_lengkap', 'like', "%$search%")
                ->orWhere('nidn', 'like', "%$search%");
        })
        ->orderBy('nama_lengkap')
        ->paginate(1);

        return view('pages.dosen.index', compact('dosens'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.dosen.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nidn' => 'required|unique:dosens,nidn',
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required',
            'program_studi' => 'required',
            'no_hp' => 'required',
        ],[
            'nidn.required' => 'NIDN wajib diisi.',
            'nidn.unique' => 'NIDN sudah terdaftar.',
            'nama_lengkap.required' => 'Nama Lengkap wajib diisi.',
            'jenis_kelamin.required' => 'Jenis Kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis Kelamin tidak valid.',
            'alamat.required' => 'Alamat wajib diisi.',
            'program_studi.required' => 'Program Studi wajib diisi.',
            'no_hp.required' => 'No HP wajib diisi.',
            // '*.required' => ':attribute ini wajib diisi.'
        ]);

         $data = [
            'nidn' => $request->nidn,
            'nama_lengkap' => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
            'alamat' => $request->alamat,
            'program_studi' => $request->program_studi,
            'no_hp' => $request->no_hp,
        ];

        Dosen::create($data);

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dosen $dosen)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dosen $dosen)
    {
        return view('pages.dosen.edit', compact('dosen'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required',
            'program_studi' => 'required',
            'no_hp' => 'required',
        ],[
            'nama_lengkap.required' => 'Nama Lengkap wajib diisi.',
            'jenis_kelamin.required' => 'Jenis Kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis Kelamin tidak valid.',
            'alamat.required' => 'Alamat wajib diisi.',
            'program_studi.required' => 'Program Studi wajib diisi.',
            'no_hp.required' => 'No HP wajib diisi.',
        ]);

         $dosen->update([
            'nama_lengkap' => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
            'alamat' => $request->alamat,
            'program_studi' => $request->program_studi,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dosen $dosen)
    {
        $dosen->delete();

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil dihapus.');
    }
}
