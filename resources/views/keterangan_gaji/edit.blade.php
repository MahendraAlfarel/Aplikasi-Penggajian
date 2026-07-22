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
            Form Edit Data Keterangan Gaji
        </div>
        <div class="card-body">
            <form action="/keterangan_gaji/{{ $keterangan_gaji->no }}" method="POST">
                @method('PUT')
                @csrf

                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <input type="text" class="form-control @error('keterangan') is-invalid @enderror" name="keterangan"
                        autofocus value="{{ old('keterangan', $keterangan_gaji->keterangan) }}">
                    @error('keterangan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="debitkredit">Debit/Kredit</label>
                    <input type="text" class="form-control @error('debitkredit') is-invalid @enderror" name="debitkredit"
                        value="{{ old('debitkredit', $keterangan_gaji->debitkredit) }}">
                    @error('debitkredit')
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
