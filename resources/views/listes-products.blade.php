
@extends('default')
@section('title', 'Produits')
@section('contenu')
<h1 class="text-info text-center">Listes des produits</h1>
@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-striped">
    <tr>
        <th>id</th>
        <th>titre</th>
        <th>prix</th>
        <th>actions</th>
    </tr>
    @foreach ($prods as $product)
    <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->titre }}</td>
        <td>{{ $product->prix }}</td>
        <td>
            <a href="{{ route('product', $product->id) }}" class="btn btn-primary">details</a>
            <a href="{{ route('edit', $product->id) }}" class="btn btn-primary">modifier</a>
            <form action="{{ route('products.delite', $product->id) }}" method="post" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger">delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
