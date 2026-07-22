<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Perusahaan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $karyawan = Karyawan::with('perusahaan')->get();
        return view('karyawan.index', ['title' => 'Karyawan', 'karyawan' => $karyawan]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('karyawan.create', ['title' => 'Tambah Data Karyawan', 'perusahaan' => Perusahaan::all()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'nama' => 'required|max:255',
            'alamat' => 'required|max:255',
            'jabatan' => 'required|max:255',
            'no_telp' => 'required|min:13|numeric',
            'email' => 'required|email:dns',
            'no_rekening' => 'required|min:13|numeric',
            'rek_bank' => 'required|min:13|numeric',
            'perusahaan_id' => 'required'
        ]);

        Karyawan::create($validateData);

        return redirect('/karyawan')->with('success', 'Data Karyawan Berhasil Ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(Karyawan $karyawan)
    {
        //
        return view('karyawan.show', ['title' => 'Detail Karyawan', 'karyawan' => $karyawan]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Karyawan $karyawan)
    {

        return view('karyawan.edit', ['title' => 'Update Data Karyawan', 'karyawan' => $karyawan, 'perusahaan' => Perusahaan::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Karyawan $karyawan)
    {
        $rules = [
            'nama' => 'required|max:255',
            'alamat' => 'required|max:255',
            'jabatan' => 'required|max:255',
            'no_telp' => 'required|min:13|numeric',
            'email' => 'required|email:dns',
            'no_rekening' => 'required|min:13|numeric',
            'rek_bank' => 'required|min:13|numeric',
            'perusahaan_id' => 'required'
        ];

        $validateData = $request->validate($rules);

        Karyawan::where('kode_karyawan', $karyawan->kode_karyawan)
            ->update($validateData);

        return redirect('/karyawan')->with('success', 'Data Karyawan Berhasil Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Karyawan $karyawan)
    {
        Karyawan::destroy($karyawan->kode_karyawan);

        return redirect('/karyawan')->with('success', 'Data Karyawan Berhasil Dihapus');
    }
}
