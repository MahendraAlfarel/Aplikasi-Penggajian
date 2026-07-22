<?php

namespace App\Http\Controllers;

use App\Models\KeteranganGaji;
use Illuminate\Http\Request;

class KeteranganGajiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $keterangan_gaji = KeteranganGaji::all();
        return view('keterangan_gaji.index', ['title' => 'Keterangan Gaji', 'keterangan_gaji' => $keterangan_gaji]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('keterangan_gaji.create', ['title' => 'Tambah Data Keterangan Gaji']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'keterangan' => 'required|max:255',
            'debitkredit' => 'required|max:255'
        ]);

        KeteranganGaji::create($validateData);

        return redirect('/keterangan_gaji')->with('success', 'Data Keterangan Gaji Berhasil Ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(KeteranganGaji $keterangan_gaji)
    {
        //
        return view('keterangan_gaji.show', ['title' => 'Detail Keterangan Gaji', 'keterangan_gaji' => $keterangan_gaji]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KeteranganGaji $keterangan_gaji)
    {

        return view('keterangan_gaji.edit', ['title' => 'Update Data Keterangan Gaji', 'keterangan_gaji' => $keterangan_gaji]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KeteranganGaji $keterangan_gaji)
    {
        $rules = [
            'keterangan' => 'required|max:255',
            'debitkredit' => 'required|max:255'
        ];

        $validateData = $request->validate($rules);

        KeteranganGaji::where('no', $keterangan_gaji->no)
            ->update($validateData);

        return redirect('/keterangan_gaji')->with('success', 'Data Keterangan Gaji Berhasil Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KeteranganGaji $keterangan_gaji)
    {
        KeteranganGaji::destroy($keterangan_gaji->keterangan_gaji);

        return redirect('/keterangan_gaji')->with('success', 'Data Keterangan Gaji Berhasil Dihapus');
    }
}
