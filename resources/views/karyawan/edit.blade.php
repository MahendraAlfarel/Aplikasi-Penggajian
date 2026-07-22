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
            Form Tambah Data Karyawan
        </div>
        <div class="card-body">
            <form action="/karyawan/{{ $karyawan->kode_karyawan }}" method="POST">
                @method('PUT')
                @csrf
                {{-- <div class="form-group">
                    <label for="exampleInputEmail1">ID</label>
                    <input type="text" class="form-control" name="id">

                </div> --}}

                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" autofocus
                        value="{{ old('nama', $karyawan->nama) }}">
                    @error('nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <input type="text" class="form-control @error('alamat') is-invalid @enderror" name="alamat"
                        value="{{ old('alamat', $karyawan->alamat) }}">
                    @error('alamat')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jabatan">Jabatan</label>
                    <input type="text" class="form-control @error('jabatan') is-invalid @enderror" name="jabatan"
                        value="{{ old('jabatan', $karyawan->jabatan) }}">
                    @error('jabatan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="no_telp">No Telpon</label>
                    <input type="text" class="form-control @error('no_telp') is-invalid @enderror" name="no_telp"
                        value="{{ old('no_telp', $karyawan->no_telp) }}">
                    @error('no_telp')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                        value="{{ old('email', $karyawan->email) }}">
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="no_rekening">No Rekening</label>
                    <input type="number" class="form-control @error('no_rekening') is-invalid @enderror" name="no_rekening"
                        value="{{ old('no_rekening', $karyawan->no_rekening) }}">
                    @error('no_rekening')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="rek_bank">Rekening Bank</label>
                    <input type="number" class="form-control @error('rek_bank') is-invalid @enderror" name="rek_bank"
                        value="{{ old('rek_bank', $karyawan->rek_bank) }}">
                    @error('rek_bank')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="perusahaan" class="form-label">Category</label>
                    <select class="form-select" name="perusahaan_id">
                        @foreach ($perusahaan as $p)
                            @if (old('perusahaan_id', $karyawan->perusahaan_id) == $p->id)
                                <option value="{{ $p->id }}" selected>{{ $p->nama }}</option>
                            @else
                                <option value="{{ $p->id }}">{{ $p->nama }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary mt-2">Simpan</button>
            </form>
        </div>
    </div>
@endsection
