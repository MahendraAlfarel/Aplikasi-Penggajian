@extends('components.main')

@section('container')
    <h1 class="mt-4">Tables</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/home">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="/keterangan_gaji">Keterangan Gaji</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            Detail Perusahaan {{ $keterangan_gaji->keterangan }}
        </div>
        <div class="card-body">
            No Keterangan Gaji : {{ $keterangan_gaji->no }}<br>
            Keterangan Gaji : {{ $keterangan_gaji->keterangan }}<br>
            Debit/Kredit : {{ $keterangan_gaji->debitkredit }}<br>
        </div>
    </div>
@endsection
