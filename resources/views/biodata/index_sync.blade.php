@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Daftar Biodata (Synchronous CRUD)</h2>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tombol Tambah --}}
    <a href="{{ route('biodata.sync.create') }}" class="btn btn-primary mb-3">Tambah Biodata Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($biodatas as $biodata)
                <tr>
                    <td>{{ $biodata->nama }}</td>
                    <td>{{ $biodata->tempat_lahir }}</td>
                    <td>{{ $biodata->tanggal_lahir }}</td>
                    <td>
                        {{-- Tombol Edit --}}
                        <a href="{{ route('biodata.sync.edit', $biodata->id) }}" class="btn btn-sm btn-warning me-2">
                            Edit
                        </a>

                        {{-- Tombol Hapus (Menggunakan Form Klasik DELETE) --}}
                        <form action="{{ route('biodata.sync.destroy', $biodata->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini? Aksi ini akan me-refresh halaman.')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data biodata.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection