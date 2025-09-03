@extends('layout')

@section('content')
    <h2 class="mb-3">Daftar Pasien</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('pasien.create') }}" class="btn btn-primary mb-3">Tambah Pasien</a>

    <table class="table table-bordered table-striped">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>No. Rekam Medis</th>
            <th>Diagnosa</th>
            <th>Aksi</th>
        </tr>
        @foreach ($pasiens as $pasien)
        <tr>
            <td>{{ $pasien->id }}</td>
            <td>{{ $pasien->nama }}</td>
            <td>{{ $pasien->no_rekam_medis }}</td>
            <td>{{ $pasien->diagnosa }}</td>
            <td>
                <a href="{{ route('pasien.edit', $pasien->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('pasien.destroy', $pasien->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    {{ $pasiens->links() }}
@endsection
