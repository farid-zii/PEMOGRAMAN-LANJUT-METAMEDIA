<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BiodataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'name' => 'Fanda Alfaridzi',
            'nim'=> '255720120002',
            'age' => 23,
            'no_telp' => '0812681204888',
            'email' => 'fanda@example.com',
            'address' => 'Jln. Karet Belakang No. 1 RT 02 RW 10, Jakarta Selatan',
            'hobbies' => ['Reading', 'Traveling', 'Coding'],
            'asal' => [
                'city' => 'Padang',
                'province' => 'Sumatera Barat',
                'country' => 'Indonesia'
            ],
            'education' => [
                [
                    'level' => 'High School',
                    'institution' => 'SMA Negeri 15 Padang',
                    'year' => '2017-2020'
                ],
                [
                    'level' => 'Associate Degree',
                    'institution' => 'Politeknik Negeri Padang',
                    'field' => 'Management Informatics',
                    'year' => '2020-2023'
                ],
                [
                    'level' => 'Bachelor Degree',
                    'institution' => 'Universitas Metamedia',
                    'field' => 'Information Systems',
                    'year' => '2025-Now'
                ],
            ],
        ];
        return view('pages.tugas_p3.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
