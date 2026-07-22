<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\SlipGaji;
use Illuminate\Http\Request;

class SlipGajiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $slip_gaji = SlipGaji::with('karyawan')->get();
        return view('slip_gaji.index', ['title' => 'Slip Gaji', 'slip_gaji' => $slip_gaji]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $karyawan = Karyawan::all();
        return view('slip_gaji.create', ['title' => 'Tambah Data Slip Gaji', 'karyawan' => $karyawan]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'tgl' => 'required|date',
            'total_gaji' => 'required|numeric',
            'karyawan_id' => 'required',
        ]);

        SlipGaji::create($validateData);

        return redirect('/slip_gaji')->with('success', 'Data Slip Gaji Berhasil Ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(SlipGaji $slip_gaji)
    {
        //
        // $slip_gaji = SlipGaji::with('karyawan')->get();
        return view('slip_gaji.show', ['title' => 'Detail Slip Gaji', 'slip_gaji' => $slip_gaji]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SlipGaji $slip_gaji)
    {

        return view('slip_gaji.edit', ['title' => 'Update Data Slip Gaji', 'slip_gaji' => $slip_gaji, 'karyawan' => Karyawan::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SlipGaji $slip_gaji)
    {
        $rules = [
            'tgl' => 'required|date',
            'total_gaji' => 'required|numeric',
            'karyawan_id' => 'required',
        ];

        $validateData = $request->validate($rules);

        SlipGaji::where('no_ref', $slip_gaji->no_ref)
            ->update($validateData);

        return redirect('/slip_gaji')->with('success', 'Data Slip Gaji Berhasil Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SlipGaji $slip_gaji)
    {
        SlipGaji::destroy($slip_gaji->no_ref);

        return redirect('/slip_gaji')->with('success', 'Data Slip Gaji Berhasil Dihapus');
    }
}
