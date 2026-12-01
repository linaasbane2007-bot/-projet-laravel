@extends('default')

@section('contenu')
    <div class="container mt-4">
        <h1>Modifier produit</h1>
        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $product->id }}">
           <div class="mb-3">
             <label for="titre" class="form-label">Titre</label>
                <input type="text" name="titre" id="titre" class="form-control" value="{{ $product->titre }}">
            </div>
            <div class="mb-3">
                <label for="prix" class="form-label">Prix</label>
                <input type="number" name="prix" id="prix" class="form-control" value="{{ $product->prix }}">
            </div>

            <button type="submit" class="btn btn-primary">Modifier</button>
        </form>
    </div>
@endsection
