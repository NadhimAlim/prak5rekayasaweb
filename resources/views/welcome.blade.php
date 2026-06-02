@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Praktikum Rekayasa Web</h1>
        <p class="text-muted">Pilih menu di bawah ini:</p>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('products.index') }}" class="btn btn-primary">Produk</a>
            <a href="{{ route('mahasiswas.index') }}" class="btn btn-success">Mahasiswa</a>
        </div>
    </div>
@endsection