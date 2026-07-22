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
            Form Tambah Data Detail Gaji
        </div>
        <div class="card-body">
            <form action="/detail_gaji/{{ $detail_gaji->no_ref }}" method="POST">
                @method('PUT')
                @csrf

                <div class="mb-3">
                    <label for="no" class="form-label">Nomor Keterangan Gaji</label>
                    <select class="form-select @error('no') is-invalid @enderror" name="no">
                        <option value="">-- Pilih Keterangan --</option>
                        @foreach ($keterangan_gaji as $kg)
                            @if (old('no', $detail_gaji->no) == $kg->no)
                                <option value="{{ $kg->no }}" selected>{{ $kg->no }} - {{ $kg->keterangan }}
                                </option>
                            @else
                                <option value="{{ $kg->no }}">{{ $kg->no }} - {{ $kg->keterangan }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="no_ref" class="form-label">No Refrensi</label>
                    <select class="form-select @error('no_ref') is-invalid @enderror" name="no_ref">
                        <option value="">-- Pilih No Refrensi --</option>
                        @foreach ($slip_gaji as $sg)
                            @if (old('no_ref', $detail_gaji->no_ref) == $sg->no_ref)
                                <option value="{{ $sg->no_ref }}" selected>{{ $sg->no_ref }} -
                                    {{ $sg->karyawan->nama }}
                                </option>
                            @else
                                <option value="{{ $sg->no_ref }}">{{ $sg->no_ref }} - {{ $sg->karyawan->nama }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="nominal">Nominal</label>
                    <input type="text" class="form-control @error('nominal') is-invalid @enderror" name="nominal"
                        value="{{ old('nominal', $detail_gaji->nominal) }}">
                    @error('nominal')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary mt-2">Simpan</button>
            </form>
        </div>
    </div>
@endsection
