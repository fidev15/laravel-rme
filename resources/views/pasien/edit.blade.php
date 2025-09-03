@extends('layout')

@section('content')
    <h2>Edit Pasien</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pasien.update', $pasien->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $pasien->nama }}">
        </div>

        <div class="mb-3">
            <label>No. Rekam Medis</label>
            <input type="text" name="no_rekam_medis" class="form-control" value="{{ $pasien->no_rekam_medis }}">
        </div>

        <div class="mb-3">
            <label>Diagnosa</label>
            <input type="text" name="diagnosa" class="form-control" value="{{ $pasien->diagnosa }}">
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('pasien.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
