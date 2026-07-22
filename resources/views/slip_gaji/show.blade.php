@extends('components.main')

@section('container')
    <h1 class="mt-4">Tables</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/home">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="/slip_gaji">Slip Gaji</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            Detail Slip Gaji {{ $slip_gaji->no_ref }}
        </div>
        <div class="card-body">
            No Refrensi : {{ $slip_gaji->no_ref }}<br>
            Tanggal : {{ $slip_gaji->tgl }}<br>
            Total Gaji : {{ $slip_gaji->total_gaji }}<br>
            ID Karyawan : {{ $slip_gaji->karyawan->kode_karyawan }}<br>
            Nama Karyawan : {{ $slip_gaji->karyawan->nama }}<br>
        </div>
    </div>
@endsection
