@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Daftar Produk</h1>

        <ul class="list-group">
            @foreach ($products as $product)
                <li class="list-group-item">
                    <strong>{{ $product->name }}</strong>
                    <div>{{ $product->description }}</div>
                    <div class="text-muted">Harga: ${{ number_format($product->price, 2) }}</div>
                </li>
            @endforeach
        </ul>
    </div>
@endsection

