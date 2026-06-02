@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1>Daftar Mahasiswa</h1>
                <p class="text-muted">Manajemen data mahasiswa praktikum rekayasa web.</p>
            </div>
            <a href="{{ route('mahasiswas.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Mahasiswa
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="px-4 py-3">Nama</th>
                                <th class="py-3">NIM</th>
                                <th class="py-3">Email</th>
                                <th class="text-center py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mahasiswas as $mhs)
                                <tr>
                                    <td class="px-4 align-middle font-weight-bold">{{ $mhs->nama }}</td>
                                    <td class="align-middle">{{ $mhs->nim }}</td>
                                    <td class="align-middle">{{ $mhs->email }}</td>
                                    <td class="text-center align-middle">
                                        <form action="{{ route('mahasiswas.destroy', $mhs->id) }}" method="POST" class="d-inline">
                                            <a href="{{ route('mahasiswas.edit', $mhs->id) }}" class="btn btn-sm btn-warning text-white mr-1">
                                                Edit
                                            </a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        Belum ada data mahasiswa. Klik tombol Tambah Mahasiswa untuk mengisi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection