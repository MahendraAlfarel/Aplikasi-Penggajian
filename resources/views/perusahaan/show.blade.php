@extends('components.main')

@section('container')
    <h1 class="mt-4">Tables</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/home">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="/perusahaan">Perusahaan</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            Detail Perusahaan {{ $perusahaan->nama }}
        </div>
        <div class="card-body">
            ID Perusahaan : {{ $perusahaan->id }}<br>
            Nama Perusahaan : {{ $perusahaan->nama }}<br>
            Alamat Perusahaan : {{ $perusahaan->alamat }}<br>
            No Telpon Perusahaan : {{ $perusahaan->no_telp }}<br>
            Email Perusahaan : {{ $perusahaan->email }}<br>
        </div>
    </div>
@endsection
