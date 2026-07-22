<?php

namespace App\Http\Controllers;

// use App\Models\Perusahaan;

use App\Models\Perusahaan;
use Illuminate\Http\Request;

class PerusahaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perusahaan = Perusahaan::all();
        return view('perusahaan.index', ['title' => 'Perusahaan', 'perusahaan' => $perusahaan]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('perusahaan.create', ['title' => 'Tambah Data Perusahaan']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'nama' => 'required|max:255',
            'alamat' => 'required|max:255',
            'no_telp' => 'required|min:13|numeric',
            'email' => 'required|email:dns'
        ]);

        Perusahaan::create($validateData);

        return redirect('/perusahaan')->with('success', 'Data Perusahaan Berhasil Ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(Perusahaan $perusahaan)
    {
        //
        return view('perusahaan.show', ['title' => 'Detail Perusahaan', 'perusahaan' => $perusahaan]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Perusahaan $perusahaan)
    {
        return view('perusahaan.edit', ['title' => 'Update Data Perusahaan', 'perusahaan' => $perusahaan]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Perusahaan $perusahaan)
    {
        $rules = [
            'nama' => 'required|max:255',
            'alamat' => 'required',
            'no_telp' => 'required|min:13|numeric',
            'email' => 'required|email:dns'
        ];

        $validateData = $request->validate($rules);

        Perusahaan::where('id', $perusahaan->id)
            ->update($validateData);

        return redirect('/perusahaan')->with('success', 'Data Perusahaan Berhasil Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Perusahaan $perusahaan)
    {
        Perusahaan::destroy($perusahaan->id);

        return redirect('/perusahaan')->with('success', 'Data Perusahaan Berhasil Dihapus');
    }
}
