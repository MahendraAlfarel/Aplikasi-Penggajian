@extends('components.main')

@section('container')
    <h1 class="mt-4">Tables</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/home">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="/detail_gaji">Detail Gaji</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            Detail Gaji {{ $detail_gaji->no_ref }}
        </div>
        <div class="card-body">
            Keterangan : {{ $detail_gaji->no }}<br>
            No Refrensi : {{ $detail_gaji->no_ref }}<br>
            Nominal Gaji : {{ $detail_gaji->nominal }}<br>
        </div>
    </div>
@endsection
