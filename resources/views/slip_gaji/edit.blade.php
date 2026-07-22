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
            Form Tambah Data Slip Gaji
        </div>
        <div class="card-body">
            <form action="/slip_gaji/{{ $slip_gaji->no_ref }}" method="POST">
                @method('PUT')
                @csrf

                <div class="form-group">
                    <label for="tgl">Tanggal</label>
                    <input type="date" class="form-control @error('tgl') is-invalid @enderror" name="tgl" autofocus
                        value="{{ old('tgl', $slip_gaji->tgl) }}">
                    @error('tgl')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="total_gaji">Total Gaji</label>
                    <input type="text" class="form-control @error('total_gaji') is-invalid @enderror" name="total_gaji"
                        value="{{ old('total_gaji', $slip_gaji->total_gaji) }}">
                    @error('total_gaji')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="karyawan" class="form-label">Karyawan</label>
                    <select class="form-select" name="karyawan_id">
                        @foreach ($karyawan as $k)
                            @if (old('karyawan_id', $slip_gaji->karyawan_id) == $k->kode_karyawan)
                                <option value="{{ $k->kode_karyawan }}" selected>{{ $k->nama }}</option>
                            @else
                                <option value="{{ $k->kode_karyawan }}">{{ $k->nama }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary mt-2">Simpan</button>
            </form>
        </div>
    </div>
@endsection
