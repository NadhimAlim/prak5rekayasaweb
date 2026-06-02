@extends('layouts.app')
@section('content')
    <h1>Daftar Produk</h1>
    <ul>
        @foreach ($products as $product)
            <li>
                <h2>{{ $product->name }}</h2>
                <p>{{ $product->description }}</p>
                <p>Harga: {{ $product->price }}</p>
            </li>
        @endforeach
    
    </ul>
@endsection