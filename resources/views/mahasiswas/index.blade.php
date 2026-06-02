@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1>Daftar Mahasiswa</h1>
                <p class="text-muted">Manajemen data mahasiswa praktikum rekayasa web.</p>
            </div>
            <a href="{{ route('mahasiswas.create') }}" class="btn btn-primary">
                Tambah Mahasiswa
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Email</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswas as $mhs)
                            <tr>
                                <td>{{ $mhs->nama }}</td>
                                <td>{{ $mhs->nim }}</td>
                                <td>{{ $mhs->email }}</td>
                                <td class="text-center">
                                    <form action="{{ route('mahasiswas.destroy', $mhs->id) }}" method="POST" class="d-inline">
                                        <a href="{{ route('mahasiswas.edit', $mhs->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">Belum ada data mahasiswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection