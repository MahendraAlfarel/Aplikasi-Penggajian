@extends('components.main')

@section('container')
    <h1 class="mt-4">Tables</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/home">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="/karyawan">Karyawan</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            Detail Perusahaan {{ $karyawan->nama }}
        </div>
        <div class="card-body">
            ID Karyawan : {{ $karyawan->id }}<br>
            Nama Karyawan : {{ $karyawan->nama }}<br>
            Alamat Karyawan : {{ $karyawan->alamat }}<br>
            Alamat Karyawan : {{ $karyawan->jabatan }}<br>
            No Telpon Karyawan : {{ $karyawan->no_telp }}<br>
            Email Karyawan : {{ $karyawan->email }}<br>
            Email Karyawan : {{ $karyawan->no_rekening }}<br>
            Email Karyawan : {{ $karyawan->rek_bank }}<br>
        </div>
    </div>
@endsection
