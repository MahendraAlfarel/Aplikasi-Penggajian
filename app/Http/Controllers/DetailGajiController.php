<?php

namespace App\Http\Controllers;

use App\Models\DetailGaji;
use App\Models\KeteranganGaji;
use App\Models\SlipGaji;
use Illuminate\Http\Request;

class DetailGajiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $detail_gaji = DetailGaji::with('keterangan_gaji', 'slip_gaji')->get();
        return view('detail_gaji.index', ['title' => 'Detail Gaji', 'detail_gaji' => $detail_gaji]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $keterangan_gaji = KeteranganGaji::all();
        $slip_gaji = SlipGaji::all();
        return view('detail_gaji.create', ['title' => 'Tambah Data Slip Gaji', 'keterangan_gaji' => $keterangan_gaji, 'slip_gaji' => $slip_gaji]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'no' => 'required',
            'no_ref' => 'required',
            'nominal' => 'required|numeric'
        ]);

        DetailGaji::create($validateData);

        return redirect('/detail_gaji')->with('success', 'Data Detail Gaji Berhasil Ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(DetailGaji $detail_gaji)
    {
        //
        // $slip_gaji = SlipGaji::with('karyawan')->get();
        return view('detail_gaji.show', ['title' => 'Detail Slip Gaji', 'detail_gaji' => $detail_gaji]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DetailGaji $detail_gaji)
    {
        $keterangan_gaji = KeteranganGaji::all();
        $slip_gaji = SlipGaji::all();
        return view('detail_gaji.edit', ['title' => 'Update Data Slip Gaji', 'detail_gaji' => $detail_gaji, 'keterangan_gaji' => $keterangan_gaji, 'slip_gaji' => $slip_gaji]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DetailGaji $detail_gaji)
    {
        $rules = [
            'no' => 'required|numeric',
            'no_ref' => 'required|numeric',
            'nominal' => 'required|numeric'
        ];

        $validateData = $request->validate($rules);

        DetailGaji::where('no', $detail_gaji->no)
            ->where('no_ref', $detail_gaji->no_ref)
            ->update($validateData);

        return redirect('/detail_gaji')->with('success', 'Data Slip Gaji Berhasil Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DetailGaji $detail_gaji)
    {
        DetailGaji::where('no', $detail_gaji->no)
            ->where('no_ref', $detail_gaji->no_ref)
            ->delete();

        return redirect('/detail_gaji')->with('success', 'Data Slip Gaji Berhasil Dihapus');
    }
}
