@extends('components.main')

@section('container')
    <h1 class="mt-4">Tables</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/home">Dashboard</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>

    @if (session()->has('success'))
        <div class="alert alert-success col-lg-8" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div><i class="fas fa-table me-1"></i>
                Data Keterangan Gaji
            </div>
            <a href="/keterangan_gaji/create" class="btn btn-primary">Tambah Keterangan Gaji</a>
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Keterangan</th>
                        <th>Debit/Kredit</th>
                        <th>Action</th>
                </thead>
                <tbody>
                    @foreach ($keterangan_gaji as $kg)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $kg->keterangan }}</td>
                            <td>{{ $kg->debitkredit }}</td>
                            <td><a href="/keterangan_gaji/{{ $kg->no }}" class="badge bg-info">Show</a>
                                <a href="/keterangan_gaji/{{ $kg->no }}/edit" class="badge bg-warning">Edit</a>
                                <form action="/keterangan_gaji/{{ $kg->no }}" method="POST" class="d-inline">
                                    @method('delete')
                                    @csrf
                                    <button class="badge bg-danger border-0"
                                        onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
