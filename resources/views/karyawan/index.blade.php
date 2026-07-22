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
                Data Karyawan
            </div>
            <a href="/karyawan/create" class="btn btn-primary">Tambah Karyawan</a>
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>

                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Jabatan</th>
                        <th>No Telpon</th>
                        <th>Email</th>
                        <th>Nama Perusahaan</th>
                        <th>Action</th>
                </thead>
                <tbody>
                    @foreach ($karyawan as $k)
                        <tr>
                            <td>1</td>
                            <td>{{ $k->nama }}</td>
                            <td>{{ $k->alamat }}</td>
                            <td>{{ $k->jabatan }}</td>
                            <td>{{ $k->no_telp }}</td>
                            <td>{{ $k->email }}</td>
                            <td>{{ $k->perusahaan->nama }}</td>
                            <td><a href="/karyawan/{{ $k->kode_karyawan }}" class="badge bg-info">Show</a>
                                <a href="/karyawan/{{ $k->kode_karyawan }}/edit" class="badge bg-warning">Edit</a>
                                <form action="/karyawan/{{ $k->kode_karyawan }}" method="POST" class="d-inline">
                                    @method('delete')
                                    @csrf
                                    <button class="badge bg-danger border-0"
                                        onclick="return confirm('Yakin Ingin Menghapus Data?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
